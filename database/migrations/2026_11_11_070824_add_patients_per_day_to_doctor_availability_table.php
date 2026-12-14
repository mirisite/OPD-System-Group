
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_availability', function (Blueprint $table) {
            $table->integer('patients_per_day')
                ->default(10)
                ->after('is_available');
        });
    }

    public function down(): void
    {
        Schema::table('doctor_availability', function (Blueprint $table) {
            $table->dropColumn('patients_per_day');
        });
    }
};
