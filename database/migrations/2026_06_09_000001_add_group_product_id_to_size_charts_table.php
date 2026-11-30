<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddGroupProductIdToSizeChartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('size_charts', function (Blueprint $table) {
            $table->unsignedBigInteger('group_product_id')->nullable()->after('category_id');
        });

        // A size chart may now be attached to a bundle product instead of a category.
        DB::statement('ALTER TABLE `size_charts` MODIFY `category_id` INT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('size_charts', function (Blueprint $table) {
            $table->dropColumn('group_product_id');
        });

        DB::statement('ALTER TABLE `size_charts` MODIFY `category_id` INT NOT NULL');
    }
}