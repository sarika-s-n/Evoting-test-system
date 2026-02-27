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
        Schema::create('voter_registrations', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // links to users table
            $table->string('full_name');
            $table->date('dob');
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('address');
            $table->string('phone')->nullable();
            $table->string('gov_id')->unique();
            $table->string('constituency')->nullable();
            $table->string('photo')->nullable(); 
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voter_registrations');
    }
};
