<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('visits')
            ->select('ip_hash', 'visit_date', DB::raw('MIN(id) as keep_id'))
            ->groupBy('ip_hash', 'visit_date')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            $query = DB::table('visits')
                ->where('id', '!=', $duplicate->keep_id)
                ->where('visit_date', $duplicate->visit_date);

            if ($duplicate->ip_hash === null) {
                $query->whereNull('ip_hash');
            } else {
                $query->where('ip_hash', $duplicate->ip_hash);
            }

            $query->delete();
        }

        Schema::table('visits', function (Blueprint $table): void {
            $table->unique(['ip_hash', 'visit_date'], 'visits_ip_date_unique');
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table): void {
            $table->dropUnique('visits_ip_date_unique');
        });
    }
};
