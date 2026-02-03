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
        Schema::table('camp_project', function (Blueprint $table) {
            $table->integer('QUANTITY')->default(0)
              ->after('project_id'); // الكمية المخصصة لهذا المخيم
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('camp_project', function (Blueprint $table) {
            //
        });
    }
};
