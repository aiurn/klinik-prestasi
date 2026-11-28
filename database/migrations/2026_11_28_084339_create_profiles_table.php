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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id('profile_id');

            $table->unsignedBigInteger('user_id')->unique();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->unsignedBigInteger('faculty_id')->nullable();
            $table->unsignedBigInteger('major_id')->nullable();

            $table->string('code', 15)->unique();
            $table->string('nim', 20)->unique();
            $table->text('portfolio')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('user_id')->on('users');
            $table->foreign('batch_id')->references('batch_id')->on('batches');
            $table->foreign('faculty_id')->references('faculty_id')->on('faculties');
            $table->foreign('major_id')->references('major_id')->on('majors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
