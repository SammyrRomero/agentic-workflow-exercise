<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('payment_month');
            $table->smallInteger('payment_year');
            $table->string('receipt_number', 100);
            $table->decimal('amount', 10, 2);
            $table->foreignId('recorded_by')->constrained('users');
            $table->dateTime('recorded_at');
            $table->timestamps();

            $table->unique(['member_id', 'payment_month', 'payment_year'], 'payments_member_month_year_unique');
            $table->index('payment_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
