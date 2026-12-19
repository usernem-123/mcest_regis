
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_subjects', function (Blueprint $table) {
            $table->id('curriculum_subject_id');

            $table->foreignId('curriculum_id')
                ->constrained('curricula', 'curriculum_id')
                ->restrictOnDelete();

            $table->foreignId('subject_id')
                ->constrained('subjects', 'subject_id')
                ->restrictOnDelete();

            $table->integer('year_level');
            $table->integer('semester_no');
            $table->string('subject_type');
            $table->boolean('is_required')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_subjects');
    }
};
