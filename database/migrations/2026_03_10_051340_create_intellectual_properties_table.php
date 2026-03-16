<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('intellectual_properties', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // Patent, UM, TM, ID, Copyright
            $table->string('title');
            $table->string('owner')->nullable();
            $table->string('registration_number')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('intellectual_properties');
    }
};