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
        Schema::create('test_user', function (Blueprint $table) {
            $table->id();//this means auto incrementing primary key
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->timestamps();
            $table->integer('phone')->nullable();   
            $table->string('password');
            $table->string('confirm_password');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('test_user');
    }
};
