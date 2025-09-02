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
        Schema::create('drivers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('nin')->unique();
        $table->string('license_number')->unique();
        $table->string('state')->nullable();
        $table->string('lga')->nullable();
        $table->string('park')->nullable();
        $table->string('chapter')->nullable();
        $table->string('car_make');
        $table->string('car_type');
        $table->string('car_year');
        $table->string('car_brand');
        $table->unsignedBigInteger('agent_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('unique_driver_id')->unique();
        $table->timestamps();
    });

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
