<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $query = DB::table('sales as s')
                ->join('sellers as se', 'se.id', '=', 's.seller_id')
                ->join('clients as c', 'c.id', '=', 's.client_id')
                ->join('companies as co', 'co.id', '=', 'se.company_id')
                ->join('addresses as a', 'a.id', '=', 'c.address_id')
                ->join('users as u', 'u.id', '=', 'se.user_id')
                ->join('users as u2', 'u2.id', '=', 'c.user_id')
                ->selectRaw("
                    co.name as company,
                    u.name as seller,
                    u2.name as client,
                    a.city as city,
                    a.state as state,
                    s.sold_at,
                    s.status,
                    s.total_amount,
                    round(s.total_amount * co.comssion_rate / 100) as commission
                ")->toSql();
        DB::statement("CREATE MATERIALIZED VIEW sales_commission_view AS $query");
    }

    public function down(): void
    {
        DB::statement("DROP MATERIALIZED VIEW IF EXISTS sales_commission_view");
    }
};
