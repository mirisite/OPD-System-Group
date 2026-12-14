<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    private function patientId()
    {
        if (
            !session('logged_in') ||
            session('user_type') !== 'patient' ||
            !session('user_id')
        ) {
            return null;
        }

        return session('user_id');
    }

    public function index()
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        // Get patient information
        $patient = DB::table('patients')
            ->where('id', $patientId)
            ->first();

        // Get completed appointments and their existing reviews
        $completedAppointments = DB::table('appointments as a')
            ->join('doctors as d', 'a.doctor_id', '=', 'd.id')
            ->join('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->leftJoin('reviews as r', 'a.id', '=', 'r.appointment_id')
            ->where('a.patient_id', $patientId)
            ->where('a.status', 'completed')
            ->select(
                'a.*',
                'd.first_name as doctor_first_name',
                'd.last_name as doctor_last_name',
                'dc.category_name',
                'r.id as review_id',
                'r.rating as review_rating',
                'r.comment as review_comment'
            )
            ->orderByDesc('a.appointment_date')
            ->orderByDesc('a.created_at')
            ->get();

        // Get all reviews submitted by this patient
        $allReviews = DB::table('reviews as r')
            ->join('appointments as a', 'r.appointment_id', '=', 'a.id')
            ->join('doctors as d', 'r.doctor_id', '=', 'd.id')
            ->join('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->where('r.patient_id', $patientId)
            ->select(
                'r.*',
                'a.appointment_date',
                'a.appointment_type',
                'd.first_name as doctor_first_name',
                'd.last_name as doctor_last_name',
                'dc.category_name'
            )
            ->orderByDesc('r.created_at')
            ->get();

        return view('patients.reviews', compact(
            'patient',
            'completedAppointments',
            'allReviews'
        ));
    }

    public function store(Request $request)
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        $validated = $request->validate([
            'appointment_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        // Make sure the appointment belongs to this patient
        // and has already been completed.
        $appointment = DB::table('appointments')
            ->where('id', $validated['appointment_id'])
            ->where('patient_id', $patientId)
            ->where('status', 'completed')
            ->first();

        if (!$appointment) {
            return back()->with('error',
                'Invalid appointment or appointment is not completed.');
        }

        $existingReview = DB::table('reviews')
            ->where('appointment_id', $appointment->id)
            ->first();

        $reviewData = [
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'updated_at' => now(),
        ];

        if ($existingReview) {
            // Update the existing review, only if it belongs to this patient.
            $updated = DB::table('reviews')
                ->where('appointment_id', $appointment->id)
                ->where('patient_id', $patientId)
                ->update($reviewData);

            if (!$updated) {
                return back()->with('error',
                    'Unable to update this review. Please try again.');
            }

            return redirect()->route('patient.reviews')
                ->with('message', 'Review updated successfully!');
        }

        // Insert a new review
        DB::table('reviews')->insert([
            'appointment_id' => $appointment->id,
            'patient_id' => $patientId,
            'doctor_id' => $appointment->doctor_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('patient.reviews')
            ->with('message',
                'Review submitted successfully! Thank you for your feedback.');
    }
}
