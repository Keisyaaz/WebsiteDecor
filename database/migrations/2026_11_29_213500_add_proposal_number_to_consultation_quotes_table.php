<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('consultation_quotes', 'proposal_number')) {
            Schema::table('consultation_quotes', function (Blueprint $table) {
                $table->string('proposal_number', 40)->nullable()->unique()->after('consultation_id');
            });
        }

        // Backfill data lama dengan urutan global per tahun (0001/RAB/DECOR/{ROMAN}/{YYYY})
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        $quotes = DB::table('consultation_quotes')
            ->whereNull('proposal_number')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['id', 'created_at']);

        $countersByYear = [];

        foreach ($quotes as $quote) {
            $dt = $quote->created_at ? Carbon::parse($quote->created_at) : now();
            $year = $dt->format('Y');
            $monthRoman = $romans[(int) $dt->format('n')] ?? 'I';

            if (!isset($countersByYear[$year])) {
                $existingMax = DB::table('consultation_quotes')
                    ->where('proposal_number', 'like', "%/RAB/DECOR/%/{$year}")
                    ->pluck('proposal_number')
                    ->map(fn($num) => (int) explode('/', (string) $num)[0])
                    ->max() ?? 0;
                $countersByYear[$year] = (int) $existingMax;
            }

            $countersByYear[$year]++;
            $seq = str_pad((string) $countersByYear[$year], 4, '0', STR_PAD_LEFT);
            $proposalNumber = "{$seq}/RAB/DECOR/{$monthRoman}/{$year}";

            DB::table('consultation_quotes')
                ->where('id', $quote->id)
                ->update(['proposal_number' => $proposalNumber]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('consultation_quotes', 'proposal_number')) {
            Schema::table('consultation_quotes', function (Blueprint $table) {
                $table->dropUnique(['proposal_number']);
                $table->dropColumn('proposal_number');
            });
        }
    }
};
