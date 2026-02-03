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
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('HEAD_OF_FAMILY_NAME');
            $table->string('ID_NUM');
            $table->string('GENDER')->nullable();
            $table->date('DATE_OF_BIRTH')->nullable();
            $table->string('PHONE_NUMBER');
            $table->string('EMAIL')->nullable();
            $table->foreignId('camp_id')->constrained()->onDelete('cascade');
            $table->string('ADDRESS')->nullable();
            $table->string('NUMBER_OF_MEMBERS');
            $table->string('MARITAL_STATUS')->nullable();
            $table->string('WIFE_NAME')->nullable();
            $table->string('WIFE_ID_NUM')->nullable();
            $table->string('BENFICIARY_STATUS');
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
        Schema::dropIfExists('beneficiaries');
    }
};
