
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfer_credits', function (Blueprint $table) {
            $table->id('transfer_credit_id');

            $table->foreignId('transfer_id')
                ->constrained('transfer_credentials', 'transfer_id')
                ->restrictOnDelete();

            $table->foreignId('equivalent_subject_id')
                ->constrained('subjects', 'subject_id')
                ->restrictOnDelete();

            $table->string('previous_subject');
            $table->decimal('credited_units', 5, 2);
            $table->string('status')->default('Proposed');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfer_credits');
    }
};
