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
        Schema::create('brainstormings', function (Blueprint $table) {
            $table->unsignedBigInteger('mentoring_request_id')->primary();
            $table->text('topics');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('mentoring_request_id')->references('mentoring_request_id')->on('mentoring_requests');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brainstormings');
    }
};
