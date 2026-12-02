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
        Schema::table('projects', function (Blueprint $table) {
            $table->decimal('unit_price', 12, 2)->nullable()->after('public_donor_feed');
            $table->unsignedInteger('total_units')->nullable()->after('unit_price');
            $table->unsignedInteger('units_sold')->default(0)->after('total_units');
            $table->string('investment_category')->nullable()->after('units_sold');
            $table->date('maturity_date')->nullable()->after('investment_category');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['unit_price', 'total_units', 'units_sold', 'investment_category', 'maturity_date']);
        });
    }
};
