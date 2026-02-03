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
        Schema::create('camps', function (Blueprint $table) {
            $table->id();
             $table->string('CAMP_NAME');
             $table->string('CAMP_REPRESENTATOR');
             $table->string('CAMP_REPRESENTATOR_PHONE');
             $table->string('SECOND_CAMP_REPRESENTATOR_PHONE')->nullable();
             $table->string('CAMP_ADRESS');
             $table->string('CAMP_LOCATION')->nullable();
             $table->string('NOTES')->nullable();
             $table->string('CREATED_BY')->nullable();
             $table->string('UPDATED_BY')->nullable();
             $table->string('IS_HIDDEN')->nullable();
             $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camps');
    }
};
