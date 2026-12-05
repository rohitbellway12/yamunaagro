<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('rebates', 'transaction_id')) {
            Schema::table('rebates', function (Blueprint $table) {
                $table->unsignedInteger('transaction_id')->nullable()->after('purchase_line_id')->index();
            });
        }

        DB::table('rebates')
            ->join('purchase_lines', 'rebates.purchase_line_id', '=', 'purchase_lines.id')
            ->whereNull('rebates.transaction_id')
            ->update(['rebates.transaction_id' => DB::raw('purchase_lines.transaction_id')]);
    }


    public function down()
    {
        if (Schema::hasColumn('rebates', 'transaction_id')) {
            Schema::table('rebates', function (Blueprint $table) {
                $table->dropIndex(['transaction_id']);
                $table->dropColumn('transaction_id');
            });
        }
    }
};