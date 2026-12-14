<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PatientProfileController extends Controller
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

        return (int) session('user_id');
    }

    public function index()
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page')
                ->with('error', 'Please login first.');
        }

        $patient = DB::table('patients')
            ->where('id', $patientId)
            ->first();

        if (!$patient) {
            session()->invalidate();
            session()->regenerateToken();

            return redirect()->route('custom.login.page')
                ->with('error', 'Patient account not found.');
        }

        return view('patients.profile', compact('patient'));
    }

    public function updateProfilePicture(Request $request)
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first.'
            ], 401);
        }

        $patient = DB::table('patients')
            ->where('id', $patientId)
            ->first();

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient account not found.'
            ], 404);
        }

        $request->validate([
            'profile_picture' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,gif',
                'max:5120'
            ]
        ]);

        $directory = public_path('uploads/profile_pictures');

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file = $request->file('profile_picture');
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'profile_' . $patientId . '.' . $extension;

        // Remove the previous profile image.
        foreach (['jpg', 'jpeg', 'png', 'gif'] as $oldExtension) {
            $oldFile = $directory . '/profile_' . $patientId . '.' . $oldExtension;

            if (File::exists($oldFile)) {
                File::delete($oldFile);
            }
        }

        $file->move($directory, $filename);

        DB::table('patients')
            ->where('id', $patientId)
            ->update([
                'profile_picture' => $filename
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Profile picture updated successfully!',
            'preview_url' => asset('uploads/profile_pictures/' . $filename)
                . '?v=' . time()
        ]);
    }
}
