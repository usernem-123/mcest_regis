
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('colleges', function (Blueprint $table) {
            $table->renameColumn('id', 'college_id');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->renameColumn('id', 'department_id');
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->renameColumn('department_id', 'id');
        });

        Schema::table('colleges', function (Blueprint $table) {
            $table->renameColumn('college_id', 'id');
        });
    }
};
