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
        Schema::create('responses', function (Blueprint $table) {
            $table->id('response_id');

            $table->unsignedBigInteger('post_id')->nullable();
            $table->unsignedBigInteger('role_requirement_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->date('response_date');
            $table->enum('status', ['Pending', 'Accepted', 'Rejected'])->default('Pending');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('post_id')->references('post_id')->on('posts');
            $table->foreign('role_requirement_id')->references('role_requirement_id')->on('role_requirements');
            $table->foreign('user_id')->references('user_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responses');
    }
};
