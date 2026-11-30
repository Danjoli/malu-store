<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('product_reviews')->where('is_demo', true)->delete();
    }

    public function down(): void
    {
        // Avaliações fictícias removidas não devem ser recriadas em rollback.
    }
};
