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
    Schema::create('caterer_profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('business_name');
        $table->string('profile_picture')->nullable(); // Added
        $table->string('location');
        $table->string('specialty');
        $table->decimal('price_per_guest', 10, 2)->default(0); // Added
        $table->string('dti_permit')->nullable(); // Added
        $table->string('sanitary_permit')->nullable(); // Added
        $table->string('status')->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caterer_profiles');
    }
};