
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clearances', function (Blueprint $table) {
            $table->id('clearance_id');

            $table->foreignId('student_id')
                ->constrained('students', 'student_id')
                ->restrictOnDelete();

            $table->foreignId('semester_id')
                ->constrained('semesters', 'semester_id')
                ->restrictOnDelete();

            $table->string('clearance_type');
            $table->string('overall_status')->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clearances');
    }
};
