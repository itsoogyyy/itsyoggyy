<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->timestamp('risk_sms_sent_at')->nullable()->after('phone');
            $table->string('risk_sms_status')->default('Not sent')->after('risk_sms_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['phone', 'risk_sms_sent_at', 'risk_sms_status']);
        });
    }
};
