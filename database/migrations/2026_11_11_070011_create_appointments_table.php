
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {

            $table->id();

            // 1. Patient and doctor relationships
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->cascadeOnDelete();

            // 2. Appointment details
            $table->date('appointment_date');
            $table->time('appointment_time');

            $table->enum('appointment_type', [
                'consultation',
                'follow_up',
                'emergency',
                'routine_checkup',
                'specialist_visit'
            ])->default('consultation');

            $table->text('reason')->nullable();
            $table->text('symptoms')->nullable();

            // 3. Appointment status
            $table->enum('status', [
                'pending',
                'confirmed',
                'completed',
                'cancelled',
                'no_show',
                'rescheduled',
                'reschedule_pending'
            ])->default('pending');

            // 4. Appointment notes
            $table->text('notes')->nullable();

            // 5. Doctor's diagnosis and treatment
            $table->text('diagnostics')
                ->nullable()
                ->comment('Doctor diagnosis/findings for this appointment');

            $table->text('treatment')
                ->nullable()
                ->comment('Doctor treatment plan or prescription notes');

            // 6. Completion document
            $table->string('completion_document', 255)
                ->nullable()
                ->comment('Path to uploaded completion document');

            // 7. Medical documents
            $table->string('medical_record', 255)
                ->nullable()
                ->comment('Path to uploaded medical record document');

            $table->string('medical_prescription', 255)
                ->nullable()
                ->comment('Path to uploaded medical prescription document');

            // 8. Reschedule approval tracking
            $table->enum('reschedule_requested_by', [
                'patient',
                'doctor'
            ])->nullable();

            $table->boolean('reschedule_pending_approval')
                ->default(false);

            $table->enum('reschedule_approved_by', [
                'patient',
                'doctor'
            ])->nullable();

            $table->timestamp('reschedule_approved_at')->nullable();

            $table->enum('reschedule_rejected_by', [
                'patient',
                'doctor'
            ])->nullable();

            $table->timestamp('reschedule_rejected_at')->nullable();

            $table->text('reschedule_rejection_reason')->nullable();

            // 9. Previous appointment schedule
            $table->date('rescheduled_from_date')->nullable();
            $table->time('rescheduled_from_time')->nullable();

            // 10. Reschedule completion details
            $table->unsignedBigInteger('rescheduled_by')->nullable();
            $table->timestamp('rescheduled_at')->nullable();
            $table->text('reschedule_reason')->nullable();

            // 11. Timestamps
            $table->timestamps();

            // 12. Appointment constraints
            $table->unique(
                ['doctor_id', 'appointment_date', 'appointment_time'],
                'unique_appointment'
            );

            // 13. Indexes
            $table->index('patient_id', 'idx_appointments_patient');
            $table->index('doctor_id', 'idx_appointments_doctor');
            $table->index('appointment_date', 'idx_appointments_date');
            $table->index('status', 'idx_appointments_status');

            $table->index(
                ['appointment_date', 'appointment_time'],
                'idx_appointments_datetime'
            );

            $table->index(
                ['reschedule_pending_approval', 'reschedule_requested_by'],
                'idx_reschedule_approval'
            );

            $table->index(
                'completion_document',
                'idx_completion_document'
            );

            $table->index('medical_record', 'idx_medical_record');
            $table->index('medical_prescription', 'idx_medical_prescription');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
