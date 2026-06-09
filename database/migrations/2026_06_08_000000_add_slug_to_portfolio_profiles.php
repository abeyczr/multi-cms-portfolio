<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('portfolio_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('portfolio_profiles', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('full_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('portfolio_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('portfolio_profiles', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
