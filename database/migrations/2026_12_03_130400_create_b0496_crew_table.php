<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0496_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->string('role_title');
            $table->unsignedInteger('hours_week')->default(0);
            $table->boolean('active_crew')->default(false);
            $table->string('skill_name');
            $table->string('badge_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0496_crew');
    }
};
