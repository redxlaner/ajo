<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('beneficiary_name')->nullable()->after('title');
            $table->string('external_url')->nullable()->after('beneficiary_name');
            $table->text('why_ajo')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['beneficiary_name', 'external_url', 'why_ajo']);
        });
    }
};