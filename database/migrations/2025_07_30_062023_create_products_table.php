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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("admin_id");
            $table->string("name");
            $table->text("description");
            $table->decimal("price",10,2);
            $table->integer("stock_qty");
            $table->unsignedBigInteger("category_id");
            $table->text("img_url");
            $table->timestamps();
            $table->foreign("admin_id")->references("id")->on('admins')->onDelete('cascade');
            $table->foreign("category_id")->references("id")->on('categories_product')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
