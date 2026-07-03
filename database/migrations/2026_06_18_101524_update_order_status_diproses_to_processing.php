<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('orders')
            ->where('status', 'diproses')
            ->update(['status' => 'processing']);
    }

    public function down(): void
    {
        DB::table('orders')
            ->where('status', 'processing')
            ->update(['status' => 'diproses']);
    }
};
