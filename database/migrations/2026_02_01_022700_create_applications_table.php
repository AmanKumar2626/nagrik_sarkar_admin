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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('citizen_id')
                ->constrained('citizens')
                ->cascadeOnDelete();

            $table->foreignId('state_id')->constrained();
            $table->foreignId('district_id')->constrained();
            $table->foreignId('block_id')->constrained();
            $table->foreignId('gp_id')
            ->constrained('grampanchayat')->constrained();
            $table->string('title');
            $table->string('reference_no')->unique();

            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            $table->text('description');
            $table->string('document_path')->nullable();
            $table->enum('priority', ['low','medium','high'])
                  ->default('medium');
            $table->enum('status', [
                'submitted',
                'in_review',
                'assigned',
                'resolved',
                'rejected',
                'closed'
            ])->default('submitted');
            $table->foreignId('assigned_to')
                  ->nullable()
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
