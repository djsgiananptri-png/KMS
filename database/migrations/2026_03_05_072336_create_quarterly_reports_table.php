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
        Schema::create('quarterly_reports', function (Blueprint $table) {
            $table->id();
            $table->string('project_title');
            $table->string('project_leader');
            $table->text('highlights')->nullable();
            $table->text('originality')->nullable();
            $table->text('problems')->nullable();
            $table->text('solutions')->nullable();
            $table->string('prepared_by')->nullable();
            $table->date('date')->nullable();
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quarterly_reports');
    }
};