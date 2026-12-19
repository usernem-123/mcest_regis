
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_records', function (Blueprint $table) {
            $table->id('academic_record_id');

            $table->foreignId('student_id')
                ->constrained('students', 'student_id')
                ->restrictOnDelete();

            $table->foreignId('subject_id')
                ->constrained('subjects', 'subject_id')
                ->restrictOnDelete();

            $table->foreignId('semester_id')
                ->constrained('semesters', 'semester_id')
                ->restrictOnDelete();

            $table->decimal('final_grade', 5, 2)->nullable();
            $table->string('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_records');
    }
};
