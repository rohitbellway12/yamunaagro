<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('broker_payment_transactions')) {
            Schema::create('broker_payment_transactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('broker_payment_id');
                $table->unsignedInteger('transaction_id');
                $table->decimal('allocated_amount', 22, 4)->default(0);
                $table->timestamps();

                $table->index('broker_payment_id', 'bpt_payment_idx');
                $table->index('transaction_id', 'bpt_transaction_idx');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('broker_payment_transactions');
    }
};
