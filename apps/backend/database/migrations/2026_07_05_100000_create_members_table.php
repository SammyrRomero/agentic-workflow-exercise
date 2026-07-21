<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_number', 50)->unique();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->date('birthdate');
            $table->string('gender', 20);
            $table->string('civil_status', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('contact_number', 30)->nullable();
            $table->dateTime('date_registered')->default(now());
            $table->string('status', 20)->default('active');
            $table->softDeletes();
            $table->timestamps();

            $table->index('member_number');
            $table->index('first_name');
            $table->index('last_name');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
