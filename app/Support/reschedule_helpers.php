<?php
/**
 * Reschedule workflow without stored procedures (shared hosting often denies EXECUTE on routines).
 * Logic mirrors reschedule_approval_setup.sql procedures.
 */

/**
 * @param mysqli $conn
 * @param 'patient'|'doctor' $requested_by
 * @return array{success:bool, request_id?:int, error?:string}
 */
function requestAppointmentReschedulePhp(
    mysqli $conn,
    int $appointment_id,
    string $requested_by,
    int $requested_by_id,
    string $new_date,
    string $new_time,
    string $reason
): array {
    if (!in_array($requested_by, ['patient', 'doctor'], true)) {
        return ['success' => false, 'error' => 'Invalid request type.'];
    }

    $conn->begin_transaction();
    try {
        $q = $conn->prepare(
            'SELECT status, patient_id, doctor_id FROM appointments WHERE id = ? FOR UPDATE'
        );
        $q->bind_param('i', $appointment_id);
        $q->execute();
        $row = $q->get_result()->fetch_assoc();
        if (!$row) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Appointment not found.'];
        }

        $current_status = $row['status'];
        $current_patient_id = (int) $row['patient_id'];
        $current_doctor_id = (int) $row['doctor_id'];

        if (!in_array($current_status, ['pending', 'confirmed', 'rescheduled'], true)) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Appointment cannot be rescheduled in current status.'];
        }
        if ($requested_by === 'patient' && $requested_by_id !== $current_patient_id) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Not authorized.'];
        }
        if ($requested_by === 'doctor' && $requested_by_id !== $current_doctor_id) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Not authorized.'];
        }

        $slot = $conn->prepare(
            'SELECT 1 FROM appointments
             WHERE doctor_id = ?
             AND appointment_date = ?
             AND appointment_time = ?
             AND id != ?
             AND status IN (\'pending\', \'confirmed\', \'rescheduled\')
             LIMIT 1'
        );
        $slot->bind_param('issi', $current_doctor_id, $new_date, $new_time, $appointment_id);
        $slot->execute();
        if ($slot->get_result()->fetch_row()) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Time slot not available.'];
        }

        $ins = $conn->prepare(
            'INSERT INTO appointment_reschedule_requests (
                appointment_id, requested_by, requested_by_id, new_date, new_time, reason
            ) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ins->bind_param(
            'isisss',
            $appointment_id,
            $requested_by,
            $requested_by_id,
            $new_date,
            $new_time,
            $reason
        );
        if (!$ins->execute()) {
            throw new RuntimeException($conn->error);
        }
        $request_id = (int) $conn->insert_id;

        $upd = $conn->prepare(
            'UPDATE appointments SET
                status = \'reschedule_pending\',
                reschedule_requested_by = ?,
                reschedule_pending_approval = 1
             WHERE id = ?'
        );
        $upd->bind_param('si', $requested_by, $appointment_id);
        if (!$upd->execute()) {
            throw new RuntimeException($conn->error);
        }

        $conn->commit();
        return ['success' => true, 'request_id' => $request_id];
    } catch (Throwable $e) {
        $conn->rollback();
        return ['success' => false, 'error' => 'Could not submit reschedule request. Please try again.'];
    }
}

/**
 * @param 'patient'|'doctor' $approved_by
 * @return array{success:bool, error?:string}
 */
function approveRescheduleRequestPhp(
    mysqli $conn,
    int $request_id,
    string $approved_by,
    int $approved_by_id
): array {
    if (!in_array($approved_by, ['patient', 'doctor'], true)) {
        return ['success' => false, 'error' => 'Invalid approver type.'];
    }

    $conn->begin_transaction();
    try {
        $q = $conn->prepare(
            'SELECT arr.appointment_id, arr.new_date, arr.new_time, arr.reason, arr.requested_by,
                    a.appointment_date, a.appointment_time
             FROM appointment_reschedule_requests arr
             INNER JOIN appointments a ON arr.appointment_id = a.id
             WHERE arr.id = ? AND arr.status = \'pending\' FOR UPDATE'
        );
        $q->bind_param('i', $request_id);
        $q->execute();
        $req = $q->get_result()->fetch_assoc();
        if (!$req) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Reschedule request not found or already processed.'];
        }

        $requested_by_val = $req['requested_by'];
        if (
            ($approved_by === 'patient' && $requested_by_val !== 'doctor') ||
            ($approved_by === 'doctor' && $requested_by_val !== 'patient')
        ) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Not authorized to approve this request.'];
        }

        $appointment_id_val = (int) $req['appointment_id'];
        $new_date_val = $req['new_date'];
        $new_time_val = $req['new_time'];
        $reason_val = $req['reason'];
        $current_date_val = $req['appointment_date'];
        $current_time_val = $req['appointment_time'];

        $u1 = $conn->prepare(
            'UPDATE appointment_reschedule_requests SET
                status = \'approved\',
                approved_by = ?,
                approved_by_id = ?,
                approved_at = NOW()
             WHERE id = ?'
        );
        $u1->bind_param('sii', $approved_by, $approved_by_id, $request_id);
        if (!$u1->execute()) {
            throw new RuntimeException($conn->error);
        }

        $u2 = $conn->prepare(
            'UPDATE appointments SET
                appointment_date = ?,
                appointment_time = ?,
                status = \'rescheduled\',
                rescheduled_from_date = ?,
                rescheduled_from_time = ?,
                rescheduled_by = ?,
                rescheduled_at = NOW(),
                reschedule_reason = ?,
                reschedule_requested_by = ?,
                reschedule_pending_approval = 0,
                reschedule_approved_by = ?,
                reschedule_approved_at = NOW(),
                notes = CONCAT(IFNULL(notes, \'\'), \'\n\nRescheduled on \', NOW(), \': \', ?)
             WHERE id = ?'
        );
        $u2->bind_param(
            'ssssissssi',
            $new_date_val,
            $new_time_val,
            $current_date_val,
            $current_time_val,
            $approved_by_id,
            $reason_val,
            $requested_by_val,
            $approved_by,
            $reason_val,
            $appointment_id_val
        );
        if (!$u2->execute()) {
            throw new RuntimeException($conn->error);
        }

        $hist = $conn->prepare(
            'INSERT INTO appointment_reschedule_history
                (appointment_id, old_date, old_time, new_date, new_time, rescheduled_by, reschedule_reason)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $hist->bind_param(
            'issssis',
            $appointment_id_val,
            $current_date_val,
            $current_time_val,
            $new_date_val,
            $new_time_val,
            $approved_by_id,
            $reason_val
        );
        if (!$hist->execute()) {
            throw new RuntimeException($conn->error);
        }

        $conn->commit();
        return ['success' => true];
    } catch (Throwable $e) {
        $conn->rollback();
        return ['success' => false, 'error' => 'Could not approve reschedule request.'];
    }
}

/**
 * @param 'patient'|'doctor' $rejected_by
 * @return array{success:bool, error?:string}
 */
function rejectRescheduleRequestPhp(
    mysqli $conn,
    int $request_id,
    string $rejected_by,
    int $rejected_by_id,
    string $rejection_reason
): array {
    if (!in_array($rejected_by, ['patient', 'doctor'], true)) {
        return ['success' => false, 'error' => 'Invalid rejector type.'];
    }

    $conn->begin_transaction();
    try {
        $q = $conn->prepare(
            'SELECT arr.appointment_id, arr.requested_by, a.status AS appointment_status
             FROM appointment_reschedule_requests arr
             INNER JOIN appointments a ON arr.appointment_id = a.id
             WHERE arr.id = ? AND arr.status = \'pending\' FOR UPDATE'
        );
        $q->bind_param('i', $request_id);
        $q->execute();
        $req = $q->get_result()->fetch_assoc();
        if (!$req) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Reschedule request not found or already processed.'];
        }

        $requested_by_val = $req['requested_by'];
        if (
            ($rejected_by === 'patient' && $requested_by_val !== 'doctor') ||
            ($rejected_by === 'doctor' && $requested_by_val !== 'patient')
        ) {
            $conn->rollback();
            return ['success' => false, 'error' => 'Not authorized to reject this request.'];
        }

        $appointment_id_val = (int) $req['appointment_id'];
        $original_status = $req['appointment_status'];

        $u1 = $conn->prepare(
            'UPDATE appointment_reschedule_requests SET
                status = \'rejected\',
                rejected_by = ?,
                rejected_by_id = ?,
                rejected_at = NOW(),
                rejection_reason = ?
             WHERE id = ?'
        );
        $u1->bind_param('sisi', $rejected_by, $rejected_by_id, $rejection_reason, $request_id);
        if (!$u1->execute()) {
            throw new RuntimeException($conn->error);
        }

        $u2 = $conn->prepare(
            'UPDATE appointments SET
                status = ?,
                reschedule_requested_by = NULL,
                reschedule_pending_approval = 0,
                reschedule_rejected_by = ?,
                reschedule_rejected_at = NOW(),
                reschedule_rejection_reason = ?,
                notes = CONCAT(IFNULL(notes, \'\'), \'\n\nReschedule rejected on \', NOW(), \': \', ?)
             WHERE id = ?'
        );
        $u2->bind_param(
            'ssssi',
            $original_status,
            $rejected_by,
            $rejection_reason,
            $rejection_reason,
            $appointment_id_val
        );
        if (!$u2->execute()) {
            throw new RuntimeException($conn->error);
        }

        $conn->commit();
        return ['success' => true];
    } catch (Throwable $e) {
        $conn->rollback();
        return ['success' => false, 'error' => 'Could not reject reschedule request.'];
    }
}
