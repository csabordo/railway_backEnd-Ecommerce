<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();

        // Customer info (optional if you will add users later)
        $table->string('customer_name')->nullable();
        $table->string('customer_email')->nullable();
        $table->string('customer_phone')->nullable();
        $table->string('customer_address')->nullable();

        // Order summary
        $table->decimal('total_amount', 10, 2)->default(0);
        $table->string('status')->default('pending'); // pending, paid, shipped, completed, cancelled

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('orders');
}

};
