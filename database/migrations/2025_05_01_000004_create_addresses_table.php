<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('address_type')->default('shipping'); // shipping, billing
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('street_address', 255);
            $table->string('apartment_suite')->nullable();
            $table->string('city', 100);
            $table->string('state_province', 100);
            $table->string('postal_code', 20);
            $table->string('country', 100);
            $table->string('phone', 20)->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('address_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
