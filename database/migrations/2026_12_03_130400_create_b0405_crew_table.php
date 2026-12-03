<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0405_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->date('hired_on')->nullable();
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->boolean('overtime_ok')->default(false);
            $table->string('emergency_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0405_crew');
    }
};
