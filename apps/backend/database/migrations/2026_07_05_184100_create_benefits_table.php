<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('benefits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('benefit_type_id')->constrained()->restrictOnDelete();
            $table->decimal('benefit_value', 10, 2)->nullable();
            $table->date('release_date');
            $table->text('remarks')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('member_id');
            $table->index('benefit_type_id');
            $table->index('release_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benefits');
    }
};
