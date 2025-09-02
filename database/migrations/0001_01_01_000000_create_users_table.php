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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Full name
            $table->string('username')->unique(); // Unique username
            $table->string('email')->unique(); // Unique email
            $table->string('password')->nullable();
             // Role ENUM
            $table->enum('role', ['admin', 'agent', 'excos', 'driver', 'enforcer'])->notnull();

            $table->string('phone_number')->nullable();
            $table->enum('gender', ['Male', 'Female'])->nullable();
            $table->string('passport')->nullable();
            $table->string('id_document')->nullable();

            // Optional fields
            $table->string('avatar')->default('/fallback-avatar.jpg');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
