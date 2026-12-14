
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Patient relationship
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            // Optional appointment relationship
            $table->foreignId('appointment_id')
                ->nullable()
                ->constrained('appointments')
                ->cascadeOnDelete();

            // Notification content
            $table->string('title', 255);
            $table->text('message');

            // Notification type
            $table->enum('type', [
                'appointment_status',
                'appointment_created',
                'appointment_cancelled',
                'appointment_rescheduled',
                'reminder',
                'general'
            ])->default('general');

            // Read status
            $table->boolean('is_read')->default(false);

            // Timestamps
            $table->timestamp('created_at')->useCurrent();

            $table->timestamp('updated_at')
                ->useCurrent()
                ->useCurrentOnUpdate();

            // Indexes from original SQL
            $table->index('patient_id', 'idx_patient_id');
            $table->index('appointment_id', 'idx_appointment_id');
            $table->index('is_read', 'idx_is_read');
            $table->index('created_at', 'idx_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
