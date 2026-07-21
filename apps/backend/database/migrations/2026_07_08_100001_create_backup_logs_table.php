<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->string('filename', 255);
            $table->text('file_path');
            $table->bigInteger('file_size')->nullable();
            $table->string('type', 20)->default('backup');
            $table->string('status', 20);
            $table->foreignId('initiated_by')->constrained('users')->cascadeOnDelete();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('initiated_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_logs');
    }
};
