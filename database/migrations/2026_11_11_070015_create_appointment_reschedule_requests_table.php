
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_reschedule_requests', function (Blueprint $table) {
            $table->id();

            // Related appointment
            $table->foreignId('appointment_id')
                ->constrained('appointments')
                ->cascadeOnDelete();

            // Request details
            $table->enum('requested_by', ['patient', 'doctor']);
            $table->unsignedBigInteger('requested_by_id');

            $table->date('new_date');
            $table->time('new_time');
            $table->text('reason');

            $table->timestamp('requested_at')->useCurrent();

            // Request status
            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            // Approval details
            $table->enum('approved_by', ['patient', 'doctor'])->nullable();
            $table->unsignedBigInteger('approved_by_id')->nullable();
            $table->timestamp('approved_at')->nullable();

            // Rejection details
            $table->enum('rejected_by', ['patient', 'doctor'])->nullable();
            $table->unsignedBigInteger('rejected_by_id')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // Indexes
            $table->index(
                ['appointment_id', 'status'],
                'idx_appointment_request'
            );

            $table->index(
                ['requested_by', 'requested_by_id'],
                'idx_requested_by'
            );

            $table->index('status', 'idx_status');

            $table->comment(
                'Tracks reschedule requests and their approval status'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_reschedule_requests');
    }
};
