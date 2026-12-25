<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id('log_id');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('log_type');
            $table->string('action');
            $table->text('description')->nullable();

            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id')->nullable();

            $table->string('status');
            $table->jsonb('metadata')->nullable();

            $table->string('ip_address', 45)->nullable();
            
            $table->timestamp('created_at')->useCurrent();

            $table->index(['log_type', 'created_at']);
            $table->index(['subject_type','subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_logs');
    }
};
