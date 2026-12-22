<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
            $table->index('payment_method_id');
            $table->index(['user_id', 'status']);
            $table->index(['status', 'created_at']);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('carts_products', function (Blueprint $table) {
            $table->unique(['cart_id', 'product_id']);
            $table->index('product_id');
        });

        Schema::table('orders_products', function (Blueprint $table) {
            $table->unique(['order_id', 'product_id']);
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['payment_method_id']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['status', 'created_at']);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        Schema::table('carts_products', function (Blueprint $table) {
            $table->dropUnique(['cart_id', 'product_id']);
            $table->dropIndex(['product_id']);
        });

        Schema::table('orders_products', function (Blueprint $table) {
            $table->dropUnique(['order_id', 'product_id']);
            $table->dropIndex(['product_id']);
        });
    }
};
