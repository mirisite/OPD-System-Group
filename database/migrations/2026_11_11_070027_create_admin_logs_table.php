
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_logs', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('admin_id');
            $table->string('admin_username', 50);
            $table->string('action', 100);
            $table->string('page', 100);
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index('admin_id', 'idx_admin_id');
            $table->index('action', 'idx_action');
            $table->index('page', 'idx_page');
            $table->index('created_at', 'idx_created_at');

            $table->foreign('admin_id', 'fk_admin_logs_admin')
                ->references('id')
                ->on('admins')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_logs');
    }
};
