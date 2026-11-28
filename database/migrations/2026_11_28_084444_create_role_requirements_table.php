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
        Schema::create('role_requirements', function (Blueprint $table) {
            $table->id('role_requirement_id');

            $table->unsignedBigInteger('post_id')->nullable();

            $table->string('required_role');
            $table->string('required_skill');
            $table->enum('slot_status', ['Open', 'Filled', 'Closed'])->default('Open');
            $table->boolean('portfolio_requirement')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('post_id')->references('post_id')->on('posts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_requirements');
    }
};
