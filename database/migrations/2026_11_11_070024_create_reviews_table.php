
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Related appointment
            $table->foreignId('appointment_id')
                ->constrained('appointments')
                ->cascadeOnDelete();

            // Patient who submitted the review
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            // Doctor being reviewed
            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->cascadeOnDelete();

            // Review details
            $table->integer('rating')
                ->comment('Rating from 1 to 5 stars');

            $table->text('comment')->nullable();

            // Review visibility
            $table->boolean('is_visible')->default(true);

            // Timestamps
            $table->timestamp('created_at')->useCurrent();

            $table->timestamp('updated_at')
                ->useCurrent()
                ->useCurrentOnUpdate();

            // Only one review per appointment
            $table->unique(
                'appointment_id',
                'unique_appointment_review'
            );

            // Indexes
            $table->index('patient_id', 'idx_patient_id');
            $table->index('doctor_id', 'idx_doctor_id');
            $table->index('rating', 'idx_rating');
            $table->index('created_at', 'idx_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
