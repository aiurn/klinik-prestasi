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
        Schema::create('posts', function (Blueprint $table) {
            $table->id('post_id');

            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('competition_id')->nullable();

            $table->integer('quota');
            $table->integer('filled_quota')->default(0);
            $table->date('deadline');
            $table->date('post_date');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('profile_id')->references('profile_id')->on('profiles');
            $table->foreign('competition_id')->references('competition_id')->on('competitions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
