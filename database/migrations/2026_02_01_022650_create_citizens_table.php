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

     Schema::create('citizens', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('phone')->unique();
            $table->string('password');

            $table->string('email')->nullable();
            $table->string('aadhaar', 12)->nullable()->unique();
            $table->enum('gender', ['male','female','other'])->nullable();
            $table->date('dob')->nullable();

            $table->foreignId('state_id')->constrained()->cascadeOnDelete();
            $table->foreignId('district_id')->constrained()->cascadeOnDelete();
            $table->foreignId('block_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gp_id')
                  ->constrained('grampanchayat')
                  ->cascadeOnDelete();

            $table->string('village')->nullable();
            $table->string('pincode', 6)->nullable();
            $table->text('address')->nullable();

            $table->boolean('is_verified')->default(false);
            $table->string('citizen_code')->unique()->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citizens');
    }
};
