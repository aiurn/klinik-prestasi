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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id('team_member_id');

            $table->unsignedBigInteger('team_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            
            $table->string('team_role')->nullable();
            $table->enum('status', ['Active', 'Exited'])->default('Active');
            $table->dateTime('joined_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('team_id')->references('team_id')->on('teams');
            $table->foreign('profile_id')->references('profile_id')->on('profiles');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
