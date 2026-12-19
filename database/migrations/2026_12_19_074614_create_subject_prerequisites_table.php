
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_prerequisites', function (Blueprint $table) {
            $table->id('prerequisite_id');

            $table->foreignId('subject_id')
                ->constrained('subjects', 'subject_id')
                ->restrictOnDelete();

            $table->foreignId('prerequisite_subject_id')
                ->constrained('subjects', 'subject_id')
                ->restrictOnDelete();

            $table->decimal('minimum_grade', 5, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_prerequisites');
    }
};
