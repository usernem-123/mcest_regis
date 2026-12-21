
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clearance_details', function (Blueprint $table) {
            $table->id('clearance_detail_id');

            $table->foreignId('clearance_id')
                ->constrained('clearances', 'clearance_id')
                ->restrictOnDelete();

            $table->foreignId('office_id')
                ->constrained('offices', 'office_id')
                ->restrictOnDelete();

            $table->string('status')->default('Pending');
            $table->date('clearance_date')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clearance_details');
    }
};
