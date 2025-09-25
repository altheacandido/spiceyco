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
        Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_number')->unique();
        $table->string('customer_name');
        $table->string('customer_email');
        $table->string('product_name');
        $table->unsignedInteger('quantity')->default(1);
        $table->decimal('price', 12, 2);
        $table->decimal('total', 12, 2);
        $table->enum('status', [
            'Pending','Processing','Paid','Shipped','Delivered','Cancelled','Refunded'
        ])->default('Pending');
        $table->softDeletes(); 
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
