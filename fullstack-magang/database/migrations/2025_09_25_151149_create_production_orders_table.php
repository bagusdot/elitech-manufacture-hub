<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->string('product');  // Nama produk
            $table->integer('quantity');  // Jumlah produksi
            $table->string('status')->default('pending');  // Status produksi, default 'pending'
            $table->timestamps();  // Menyimpan waktu pembuatan dan update
        });
    }

    public function down()
    {
        Schema::dropIfExists('production_orders');
    }
}
