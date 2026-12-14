
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_availability', function (Blueprint $table) {
            $table->id();

            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->cascadeOnDelete();

            $table->enum('day_of_week', [
                'monday',
                'tuesday',
                'wednesday',
                'thursday',
                'friday',
                'saturday',
                'sunday'
            ]);

            $table->time('start_time');
            $table->time('end_time');

            $table->boolean('is_available')->default(true);

            // Maximum patients per day
            $table->integer('patients_per_day')
                ->default(10)
                ->comment('Maximum number of patients the doctor can accommodate per day');

            $table->timestamps();

            // Constraints
            $table->unique(
                ['doctor_id', 'day_of_week'],
                'unique_doctor_day'
            );

            // Indexes
            $table->index('doctor_id', 'idx_doctor_availability_doctor');
            $table->index('day_of_week', 'idx_doctor_availability_day');
            $table->index('is_available', 'idx_doctor_availability_available');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_availability');
    }
};
