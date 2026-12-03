<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0496_record', function (Blueprint $table) {
            $table->id();
            $table->string('member_code');
            $table->unsignedInteger('points_balance')->default(0);
            $table->date('joined_on')->nullable();
            $table->decimal('trip_cost', 12, 2)->default(0);
            $table->boolean('delivered')->default(false);
            $table->string('reference_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0496_record');
    }
};
