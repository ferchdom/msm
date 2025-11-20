<?php

namespace App\Application\Product\Service;

final class ConcentrationNormalizer
{
    public static function normalizeConcentration(string $expression): ?array
    {
        $expression = strtolower(trim($expression));

        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:ui|iu)\s*\/\s*(\d+(?:\.\d+)?)\s*ml/', $expression, $matches)) {
            $totalUnits = (float)$matches[1];
            $totalVolume = (float)$matches[2];

            if ($totalVolume > 0) {
                $concentrationPerML = $totalUnits / $totalVolume;
                return [
                    'original' => $expression,
                    'normalized' => round($concentrationPerML, 2) . 'ui/ml',
                    'concentration_ui_ml' => round($concentrationPerML, 2),
                    'total_units' => $totalUnits,
                    'total_volume_ml' => $totalVolume,
                    'type' => 'complex_concentration'
                ];
            }
        }

        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:ui|iu)\s*\/\s*ml/', $expression, $matches)) {
            return [
                'original' => $expression,
                'normalized' => $matches[1] . 'ui/ml',
                'concentration_ui_ml' => (float)$matches[1],
                'total_units' => null,
                'total_volume_ml' => null,
                'type' => 'simple_concentration'
            ];
        }

        return null;
    }

    public static function compareConcentrations(?array $conc1, ?array $conc2, float $tolerancePercent = 10.0): string
    {
        if (!$conc1 || !$conc2) return 'unknown';

        if ($conc1['normalized'] === $conc2['normalized']) return 'exact';

        if ($conc1['concentration_ui_ml'] && $conc2['concentration_ui_ml']) {
            $diff = abs($conc1['concentration_ui_ml'] - $conc2['concentration_ui_ml']);
            $avg = ($conc1['concentration_ui_ml'] + $conc2['concentration_ui_ml']) / 2;
            $percentDiff = ($diff / $avg) * 100;

            if ($percentDiff <= $tolerancePercent) return 'similar';
        }

        return 'different';
    }
}
