<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // If project_type is an enum, we may need to alter it.
            // If it's a string, this is enough.
            $table->string('impact_category')->nullable()->after('project_type');
            $table->boolean('allow_anonymous')->default(false)->after('impact_category');
            $table->boolean('public_donor_feed')->default(true)->after('allow_anonymous');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['impact_category', 'allow_anonymous', 'public_donor_feed']);
        });
    }
};