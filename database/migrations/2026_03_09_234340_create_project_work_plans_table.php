<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_work_plans', function (Blueprint $table) {
            $table->id();

            $table->string('program');
            $table->string('project_title');

            $table->text('objectives')->nullable();
            $table->text('activities')->nullable();
            $table->text('target')->nullable();
            $table->text('accomplishments')->nullable();

            $table->boolean('jan')->default(false);
            $table->boolean('feb')->default(false);
            $table->boolean('mar')->default(false);
            $table->boolean('apr')->default(false);
            $table->boolean('may')->default(false);
            $table->boolean('jun')->default(false);
            $table->boolean('jul')->default(false);
            $table->boolean('aug')->default(false);
            $table->boolean('sep')->default(false);
            $table->boolean('oct')->default(false);
            $table->boolean('nov')->default(false);
            $table->boolean('dec')->default(false);

            $table->string('publications')->nullable();
            $table->string('patents')->nullable();
            $table->string('products')->nullable();
            $table->string('people_services')->nullable();
            $table->string('partnerships')->nullable();
            $table->string('policy')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_work_plans');
    }
};