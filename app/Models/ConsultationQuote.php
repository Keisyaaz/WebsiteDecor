<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ConsultationQuote extends Model
{
    protected $fillable = [
        'consultation_id',
        'proposal_number',
        'amount',
        'notes',
        'status',
        'items',
        'revision_notes',
        'design_image',
    ];

    protected static function resolveRevisionNumber(int $consultationId): ?string
    {
        $firstQuote = self::where('consultation_id', $consultationId)
            ->whereNotNull('proposal_number')
            ->orderBy('id')
            ->first();

        if (!$firstQuote || !$firstQuote->proposal_number) {
            return null;
        }

        $baseNumber = explode('-REV', (string) $firstQuote->proposal_number)[0];
        $existingCount = self::where('consultation_id', $consultationId)
            ->whereNotNull('proposal_number')
            ->count();

        $revIndex = max(1, $existingCount);
        $candidate = "{$baseNumber}-REV{$revIndex}";

        while (self::where('proposal_number', $candidate)->exists()) {
            $revIndex++;
            $candidate = "{$baseNumber}-REV{$revIndex}";
        }

        return $candidate;
    }

    public static function previewNextProposalNumber(?CarbonInterface $date = null, ?int $consultationId = null): string
    {
        if ($consultationId) {
            $revNumber = self::resolveRevisionNumber($consultationId);
            if ($revNumber !== null) {
                return $revNumber;
            }
        }

        $dt = $date ?? now();
        $year = $dt->format('Y');
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $monthRoman = $romans[(int) $dt->format('n')] ?? 'I';

        $maxSeq = self::where('proposal_number', 'like', "%/RAB/DECOR/%/{$year}%")
            ->pluck('proposal_number')
            ->map(fn($num) => (int) explode('/', (string) $num)[0])
            ->max() ?? 0;

        $nextSeq = str_pad((string) ((int) $maxSeq + 1), 4, '0', STR_PAD_LEFT);

        return "{$nextSeq}/RAB/DECOR/{$monthRoman}/{$year}";
    }

    public static function generateProposalNumber(?CarbonInterface $date = null, ?int $consultationId = null): string
    {
        $dt = $date ?? now();
        $year = $dt->format('Y');
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $monthRoman = $romans[(int) $dt->format('n')] ?? 'I';

        return DB::transaction(function () use ($year, $monthRoman, $consultationId) {
            if ($consultationId) {
                $revNumber = self::resolveRevisionNumber($consultationId);
                if ($revNumber !== null) {
                    return $revNumber;
                }
            }

            $maxSeq = self::where('proposal_number', 'like', "%/RAB/DECOR/%/{$year}%")
                ->lockForUpdate()
                ->pluck('proposal_number')
                ->map(fn($num) => (int) explode('/', (string) $num)[0])
                ->max() ?? 0;

            $nextSeq = str_pad((string) ((int) $maxSeq + 1), 4, '0', STR_PAD_LEFT);

            return "{$nextSeq}/RAB/DECOR/{$monthRoman}/{$year}";
        });
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }
}
