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
        Schema::create('mentoring_requests', function (Blueprint $table) {
            $table->id('mentoring_request_id');

            $table->unsignedBigInteger('team_id')->nullable();
            $table->unsignedBigInteger('mentor_id')->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();

            $table->date('deadline');
            $table->string('competition_stage', 100);
            $table->enum('mentoring_status', ['Diajukan', 'Sedang dicarikan mentor', 'Closed'])->default('Diajukan');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('team_id')->references('team_id')->on('teams');
            $table->foreign('mentor_id')->references('mentor_id')->on('mentors');
            $table->foreign('batch_id')->references('batch_id')->on('batches');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentoring_requests');
    }
};
