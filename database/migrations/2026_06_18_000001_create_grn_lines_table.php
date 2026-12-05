<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGrnLinesTable extends Migration
{
    public function up()
    {
        Schema::create('grn_lines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('grn_id');
            $table->unsignedInteger('purchase_id');
            $table->unsignedInteger('purchase_line_id');
            $table->unsignedInteger('product_id')->nullable();
            $table->unsignedInteger('variation_id')->nullable();
            $table->decimal('received_weight', 22, 4)->default(0);
            $table->timestamps();

            $table->index('grn_id');
            $table->index('purchase_id');
            $table->index('purchase_line_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('grn_lines');
    }
}
