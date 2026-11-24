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
    Schema::create('scholarships', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('provider');
        $table->text('description');
        $table->text('requirements');
        $table->text('benefits');
        $table->string('education_level');
        $table->date('deadline');
        $table->string('status')->default('open');
        $table->string('registration_link');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
