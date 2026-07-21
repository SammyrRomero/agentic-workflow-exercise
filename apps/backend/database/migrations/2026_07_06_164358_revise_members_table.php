<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('psca_number', 50)->nullable()->unique()->after('id');
            $table->string('osca_number', 50)->nullable()->unique()->after('psca_number');
            $table->date('osca_date_issued')->nullable()->after('osca_number');
        });

        DB::statement('UPDATE members SET psca_number = member_number');

        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex(['member_number']);
            $table->dropUnique(['member_number']);
        });

        Schema::table('members', function (Blueprint $table) {
            $table->string('psca_number', 50)->nullable(false)->change();
            $table->dropColumn('member_number');
            $table->index('psca_number');
            $table->index('osca_number');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex(['psca_number']);
            $table->dropIndex(['osca_number']);
            $table->dropUnique(['psca_number']);
            $table->dropUnique(['osca_number']);
            $table->dropColumn(['psca_number', 'osca_number', 'osca_date_issued']);
        });
    }
};
