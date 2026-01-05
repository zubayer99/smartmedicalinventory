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
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->index('item_name');
            $table->index('category');
            $table->index('item_code');
            $table->index('quantity'); // For low stock queries
        });

        Schema::table('stock_transactions', function (Blueprint $table) {
            $table->index('created_at');
            $table->index('transaction_type');
            $table->index('inventory_item_id');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->index('is_read');
            $table->index('created_at');
            $table->index('severity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropIndex(['item_name']);
            $table->dropIndex(['category']);
            $table->dropIndex(['item_code']);
            $table->dropIndex(['quantity']);
        });

        Schema::table('stock_transactions', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['transaction_type']);
            $table->dropIndex(['inventory_item_id']);
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->dropIndex(['is_read']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['severity']);
        });
    }
};
