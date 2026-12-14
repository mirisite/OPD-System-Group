
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_codes', function (Blueprint $table) {
            $table->id();

            $table->string('email', 255);

            $table->enum('user_type', ['patient', 'doctor']);

            $table->string('code', 6);

            $table->unsignedBigInteger('user_id');

            $table->timestamp('created_at')->useCurrent();

            $table->timestamp('expires_at')->nullable();

            $table->boolean('used')->default(false);

            $table->timestamp('used_at')->nullable();

            $table->index(['email', 'code'], 'idx_email_code');

            $table->index('expires_at', 'idx_expires');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_codes');
    }
};
