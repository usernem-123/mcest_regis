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
        Schema::create('transfer_credentials', function (Blueprint $table) {
            $table->id('transfer_id');

            $table->foreignId('student_id')
                ->constrained('students','student_id')
                ->restrictOnDelete();

            $table->string('previous_school');
            $table->string('previous_program');
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_credentials');
    }
};
