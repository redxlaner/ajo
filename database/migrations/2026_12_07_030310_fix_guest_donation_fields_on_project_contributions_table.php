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
        Schema::table('project_contributions', function (Blueprint $table) {
            // Make user_id nullable (safe even if already nullable)
            $table->unsignedBigInteger('user_id')->nullable()->change();

            // Add only columns that do not exist
            if (!Schema::hasColumn('project_contributions', 'donor_name')) {
                $table->string('donor_name')->nullable();
            }
            if (!Schema::hasColumn('project_contributions', 'donor_email')) {
                $table->string('donor_email')->nullable();
            }
            if (!Schema::hasColumn('project_contributions', 'donor_phone')) {
                $table->string('donor_phone')->nullable();
            }
            if (!Schema::hasColumn('project_contributions', 'is_anonymous')) {
                $table->boolean('is_anonymous')->default(false);
            }
            if (!Schema::hasColumn('project_contributions', 'message')) {
                $table->text('message')->nullable();
            }
        });
    }

    public function down(): void
    {
        // optional – leave empty or drop only what you added
    }
};
