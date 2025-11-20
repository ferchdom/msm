<?php

namespace App\Application\Product\Service;

use Ds\Map;
use Ds\Set;
use InvalidArgumentException;

/**
 * Sistema avanzado de homologación de productos médicos con análisis semántico,
 * desglose estructural y normalización inteligente de concentraciones.
 *
 * Implementa un sistema híbrido que combina múltiples estrategias:
 * - Árbol de regex para desglose estructural
 * - Normalización inteligente de concentraciones
 * - Análisis fonético mejorado (Soundex/Metaphone español)
 * - Matching semántico de componentes médicos
 * - Sistema de puntuación adaptativo automático
 * - Manejo especial de combinaciones con formato INGREDIENTE1/INGREDIENTE2
 */
final class EnhancedProductHomologation
{
    /**
     * Palabras irrelevantes para ignorar en el procesamiento de texto médico.
     */
    private const array STOP_WORDS = [
        'para', 'de', 'la', 'al', 'el', 'en', 'y', 'o', 'con',
        'tableta', 'capsula', 'comprimido', 'fuerte', 'oral',
        'liquido', 'polvo', 'inyectable', 'solucion', 'liberacion', 'prolongada'
    ];

    /**
     * Unidades de medida médicas para reconocimiento y ponderación especial.
     */
    private const array MEDICAL_UNITS = [
        'mg', 'ml', 'ui', 'mcg', 'g', 'mg/ml', 'ui/ml', 'mcg/ml'
    ];

    /**
     * Formas de administración farmacéutica para ponderación reducida.
     */
    private const array ADMINISTRATION_FORMS = [
        'jeringa', 'prellenada', 'amp', 'fco', 'cartucho', 'aplicador', 'pluma', 'vial'
    ];

    /**
     * Mapeo de caracteres para el algoritmo Soundex adaptado al español.
     */
    private const array SOUNDEX_MAP = [
        'b' => '1', 'p' => '1', 'v' => '1', 'f' => '1',
        'c' => '2', 'g' => '2', 'j' => '2', 'k' => '2',
        'q' => '2', 's' => '2', 'x' => '2', 'z' => '2',
        'd' => '3', 't' => '3',
        'l' => '4',
        'm' => '5', 'n' => '5', 'ñ' => '5',
        'r' => '6'
    ];

    /**
     * Sustituciones fonéticas para adaptar Metaphone al español.
     */
    private const array METAPHONE_SUBSTITUTIONS = [
        '/c([ei])/' => 's',
        '/qu/' => 'k',
        '/gu([ei])/' => 'g',
        '/gü/' => 'g',
        '/ll/' => 'y',
        '/ch/' => 'x',
        '/ñ/' => 'n',
        '/z/' => 's',
        '/x/' => 'ks'
    ];

    /**
     * Umbrales automáticos adaptativos basados en tipo de producto.
     */
    private const array ADAPTIVE_THRESHOLDS = [
        'insulin' => 75.0,
        'combination' => 70.0,
        'simple' => 65.0,
        'default' => 60.0
    ];

    /**
     * Regex avanzado para desglose estructural de productos médicos.
     */
    private const array MEDICAL_REGEX_PATTERNS = [
        'insulin_concentration' => '/(insulina\s+[a-z]+)\s+(\d+(?:\.\d+)?)\s*(?:ui|iu)\s*\/\s*(\d+(?:\.\d+)?)\s*ml/xi',
        'combination_drug' => '/([a-z]+(?:\s+[a-z]+)*?)\s+(\d+(?:\.\d+)?\s*(?:mg|mcg))(?:\s*\+\s*([a-z]+(?:\s+[a-z]+)*?)\s+(\d+(?:\.\d+)?\s*(?:mg|mcg)))?/xi',
        'simple_dosage' => '/([a-z]+(?:\s+[a-z]+)*?)\s+(\d+(?:\.\d+)?)\s*(mg|mcg|g|ui|ml)\s*(?:de\s+liberación\s+prolongada)?/xi',
        'complex_presentation' => '/(.+?)\s+(\d+(?:\.\d+)?\s*(?:mg|mcg|ui))(?:\s*\/\s*(\d+(?:\.\d+)?\s*ml))?.*?(?:jeringa|amp|fco|cartucho)/xi',
        'slash_combination' => '/^([a-z]+)\/([a-z]+)\s+(.+)$/xi'
    ];

    private static ?Map $productsMap = null;
    private static ?Map $normalizedIndex = null;
    private static ?Map $soundexIndex = null;
    private static ?Map $metaphoneIndex = null;
    private static ?Map $wordIndex = null;
    private static ?Map $componentIndex = null;
    private static ?Map $structuralIndex = null;
    private static ?Map $concentrationIndex = null;
    private static ?Map $insulinTypeIndex = null;
    private static bool $initialized = false;
    private static ?string $cacheHash = null;

    /**
     * Busca productos similares con estrategias mejoradas y umbrales automáticos.
     */
    public function match(
        string $query,
        array  $productsMap = [],
        bool   $forceReindex = false
    ): array
    {
        $needsReindex = $forceReindex || !self::$initialized ||
            (!empty($productsMap) && self::hasProductsChanged($productsMap));

        if ($needsReindex && !empty($productsMap)) {
            self::initializeEnhanced($productsMap);
        } elseif (!self::$initialized) {
            throw new InvalidArgumentException('Product map must be provided on first call');
        }

        $queryAnalysis = self::analyzeMedicalQuery($query);
        $adaptiveThreshold = self::calculateAdaptiveThreshold($queryAnalysis);
        $results = self::findEnhancedMatches($queryAnalysis, $adaptiveThreshold);

        return $results->toArray();
    }

    /**
     * Verifica si el mapa de productos ha cambiado comparando hashes.
     */
    private static function hasProductsChanged(array $productsMap): bool
    {
        $newHash = self::calculateProductsHash($productsMap);
        return self::$cacheHash === null || self::$cacheHash !== $newHash;
    }

    /**
     * Calcula hash único para detectar cambios en el mapa de productos.
     */
    private static function calculateProductsHash(array $productsMap): string
    {
        $keys = array_keys($productsMap);
        sort($keys);
        return md5(implode('|', $keys) . '|' . count($productsMap));
    }

    /**
     * Inicialización mejorada con índices adicionales.
     */
    private static function initializeEnhanced(array $productsMap): void
    {
        self::$productsMap = new Map($productsMap);
        self::$cacheHash = self::calculateProductsHash($productsMap);

        if (self::$productsMap->isEmpty()) {
            throw new InvalidArgumentException('Product map must be provided and non-empty');
        }

        // Inicializar todos los índices
        self::$normalizedIndex = new Map();
        self::$soundexIndex = new Map();
        self::$metaphoneIndex = new Map();
        self::$wordIndex = new Map();
        self::$componentIndex = new Map();
        self::$structuralIndex = new Map();
        self::$concentrationIndex = new Map();
        self::$insulinTypeIndex = new Map();

        foreach (self::$productsMap as $key => $product) {
            $normalized = self::normalizeMedicalText($product);
            $soundex = self::spanishSoundex($normalized);
            $metaphone = self::spanishMetaphone($normalized);
            $components = self::extractMedicalComponents($product);
            $structuralAnalysis = self::analyzeProductStructure($product);
            $concentrationData = self::analyzeConcentrations($product);

            // Índice normalizado
            self::$normalizedIndex->put($key, [
                'product' => $product,
                'normalized' => $normalized,
                'soundex' => $soundex,
                'metaphone' => $metaphone,
                'components' => $components,
                'tokens' => explode(' ', $normalized),
                'active_ingredients' => self::extractActiveIngredients($product),
                'dosages' => self::extractDosages($product)
            ]);

            // Índices fonéticos
            if (!self::$soundexIndex->hasKey($soundex)) {
                self::$soundexIndex->put($soundex, new Set());
            }
            self::$soundexIndex->get($soundex)->add($key);

            if (!self::$metaphoneIndex->hasKey($metaphone)) {
                self::$metaphoneIndex->put($metaphone, new Set());
            }
            self::$metaphoneIndex->get($metaphone)->add($key);

            // Índice de palabras
            $words = explode(' ', $normalized);
            foreach ($words as $word) {
                if (mb_strlen($word) > 2 && !in_array($word, self::STOP_WORDS)) {
                    if (!self::$wordIndex->hasKey($word)) {
                        self::$wordIndex->put($word, new Set());
                    }
                    self::$wordIndex->get($word)->add($key);
                }
            }

            // Índice de componentes
            foreach ($components as $component) {
                if (!self::$componentIndex->hasKey($component)) {
                    self::$componentIndex->put($component, new Set());
                }
                self::$componentIndex->get($component)->add($key);
            }

            // Índices estructurales
            self::$structuralIndex->put($key, $structuralAnalysis);

            // Índice de concentración
            if ($concentrationData['normalized_concentration']) {
                $concKey = $concentrationData['normalized_concentration'];
                if (!self::$concentrationIndex->hasKey($concKey)) {
                    self::$concentrationIndex->put($concKey, new Set());
                }
                self::$concentrationIndex->get($concKey)->add($key);
            }

            // Índice de tipo de insulina
            if ($structuralAnalysis['is_insulin'] && $structuralAnalysis['insulin_type']) {
                $insulinKey = $structuralAnalysis['insulin_type'];
                if (!self::$insulinTypeIndex->hasKey($insulinKey)) {
                    self::$insulinTypeIndex->put($insulinKey, new Set());
                }
                self::$insulinTypeIndex->get($insulinKey)->add($key);
            }
        }

        self::$initialized = true;
    }

    /**
     * Normaliza texto médico eliminando caracteres irrelevantes.
     * Maneja especialmente combinaciones con formato INGREDIENTE1/INGREDIENTE2.
     */
    private static function normalizeMedicalText(string $text): string
    {
        $text = mb_strtolower(trim($text));

        // Manejar combinaciones con formato INGREDIENTE1/INGREDIENTE2
        $text = self::normalizeSlashCombinations($text);

        $replacements = [
            '/[^a-z0-9\sáéíóúñ\/\.\+\-]/' => ' ',
            '/\s+/' => ' ',
            '/\b(' . implode('|', self::STOP_WORDS) . ')\b/' => ' '
        ];

        $text = preg_replace(array_keys($replacements), array_values($replacements), $text);

        $words = array_filter(explode(' ', trim($text)));
        $filteredWords = [];

        foreach ($words as $word) {
            if (mb_strlen($word) > 1 || is_numeric($word) || in_array($word, self::MEDICAL_UNITS)) {
                $filteredWords[] = $word;
            }
        }

        return implode(' ', $filteredWords);
    }

    /**
     * Normaliza combinaciones con formato INGREDIENTE1/INGREDIENTE2 a INGREDIENTE1 + INGREDIENTE2.
     */
    private static function normalizeSlashCombinations(string $text): string
    {
        // Patrón para formato EMPAGLIFLOZINA/METFORMINA 12.5/850MG
        if (preg_match('/^([a-z]+)\/([a-z]+)\s+([\d\.]+)\/([\d\.]+)\s*(mg|mcg)/i', $text, $matches)) {
            $ingredient1 = $matches[1];
            $ingredient2 = $matches[2];
            $dose1 = $matches[3];
            $dose2 = $matches[4];
            $unit = $matches[5];

            return "{$ingredient1} {$dose1}{$unit} + {$ingredient2} {$dose2}{$unit}";
        }

        // Patrón para formato EMPAGLIFLOZINA/METFORMINA sin dosificación específica
        if (preg_match('/^([a-z]+)\/([a-z]+)/i', $text, $matches)) {
            $ingredient1 = $matches[1];
            $ingredient2 = $matches[2];
            return "{$ingredient1} + {$ingredient2}";
        }

        return $text;
    }

    /**
     * Implementación del algoritmo Soundex adaptado al español.
     */
    private static function spanishSoundex(string $text): string
    {
        $text = mb_strtolower($text);
        $soundex = '';
        $previous = null;

        for ($i = 0; $i < mb_strlen($text); $i++) {
            $char = mb_substr($text, $i, 1);

            if (isset(self::SOUNDEX_MAP[$char])) {
                if (self::SOUNDEX_MAP[$char] !== $previous) {
                    $soundex .= self::SOUNDEX_MAP[$char];
                    $previous = self::SOUNDEX_MAP[$char];
                }
            } elseif (!in_array($char, ['a', 'e', 'i', 'o', 'u', 'h', 'w', 'y'])) {
                $previous = null;
            }
        }

        return substr($soundex . '000000', 0, 6);
    }

    /**
     * Implementación del algoritmo Metaphone adaptado al español.
     */
    private static function spanishMetaphone(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace(
            array_keys(self::METAPHONE_SUBSTITUTIONS),
            array_values(self::METAPHONE_SUBSTITUTIONS),
            $text
        );

        return metaphone($text);
    }

    /**
     * Extrae componentes médicos relevantes del producto.
     */
    private static function extractMedicalComponents(string $product): array
    {
        $normalized = self::normalizeMedicalText($product);
        $components = [];

        $words = explode(' ', $normalized);
        foreach ($words as $word) {
            if (mb_strlen($word) > 4 &&
                !in_array($word, self::STOP_WORDS) &&
                !in_array($word, self::MEDICAL_UNITS) &&
                !in_array($word, self::ADMINISTRATION_FORMS) &&
                !is_numeric($word)) {
                $components[] = $word;
            }
        }

        if (preg_match_all('/(\d+(?:\.\d+)?)\s*(mg|ml|ui|mcg|g)/i', $normalized, $matches)) {
            foreach ($matches[0] as $dose) {
                $components[] = str_replace(' ', '', $dose);
            }
        }

        return array_unique($components);
    }

    /**
     * Análisis estructural avanzado del producto.
     */
    private static function analyzeProductStructure(string $product): array
    {
        $normalized = self::normalizeMedicalText($product);

        $analysis = [
            'original' => $product,
            'normalized' => $normalized,
            'is_insulin' => false,
            'insulin_type' => null,
            'is_combination' => false,
            'active_components' => [],
            'concentration_data' => [],
            'presentation_type' => self::extractPresentationType($product),
            'structural_tokens' => []
        ];

        // Detección de insulinas
        if (preg_match('/insulina\s+([a-z]+)/i', $normalized, $matches)) {
            $analysis['is_insulin'] = true;
            $analysis['insulin_type'] = strtolower($matches[1]);
        }

        // Análisis de combinaciones
        if (strpos($normalized, '+') !== false || strpos($product, '/') !== false) {
            $analysis['is_combination'] = true;
            $analysis['active_components'] = self::extractCombinationComponents($product);
        } else {
            $analysis['active_components'] = self::extractSingleComponent($product);
        }

        // Análisis de concentración
        $analysis['concentration_data'] = self::analyzeConcentrations($product);

        // Tokens estructurales
        $analysis['structural_tokens'] = self::extractStructuralTokens($product);

        return $analysis;
    }

    /**
     * Extrae tipo de presentación.
     */
    private static function extractPresentationType(string $product): string
    {
        $normalized = self::normalizeMedicalText($product);

        if (strpos($normalized, 'jeringa') !== false) return 'syringe';
        if (strpos($normalized, 'tableta') !== false) return 'tablet';
        if (strpos($normalized, 'inyectable') !== false) return 'injectable';
        if (strpos($normalized, 'capsula') !== false) return 'capsule';
        if (strpos($normalized, 'liquido') !== false) return 'liquid';
        if (strpos($normalized, 'polvo') !== false) return 'powder';

        return 'unknown';
    }

    /**
     * Extrae componentes de productos combinados.
     */
    private static function extractCombinationComponents(string $product): array
    {
        $components = [];
        $normalized = self::normalizeMedicalText($product);

        // Dividir por el separador de combinación (tanto + como / normalizados)
        $parts = preg_split('/\s*\+\s*/', $normalized);

        foreach ($parts as $part) {
            if (preg_match('/([a-z][a-z\s]+?)\s+(\d+(?:\.\d+)?\s*(?:mg|mcg|ui|ml))/i', trim($part), $matches)) {
                $components[] = [
                    'active_ingredient' => trim($matches[1]),
                    'dosage' => trim($matches[2]),
                    'normalized' => trim($matches[1]) . ' ' . trim($matches[2])
                ];
            } elseif (preg_match('/^([a-z]+)$/i', trim($part), $matches) && mb_strlen($matches[1]) > 4) {
                // Solo el ingrediente sin dosificación
                $components[] = [
                    'active_ingredient' => trim($matches[1]),
                    'dosage' => '',
                    'normalized' => trim($matches[1])
                ];
            }
        }

        return $components;
    }

    /**
     * Extrae componente único.
     */
    private static function extractSingleComponent(string $product): array
    {
        $normalized = self::normalizeMedicalText($product);

        if (preg_match('/([a-z][a-z\s]+?)\s+(\d+(?:\.\d+)?\s*(?:mg|mcg|ui|ml))/i', $normalized, $matches)) {
            return [[
                'active_ingredient' => trim($matches[1]),
                'dosage' => trim($matches[2]),
                'normalized' => trim($matches[1]) . ' ' . trim($matches[2])
            ]];
        }

        return [];
    }

    /**
     * Análisis inteligente de concentraciones.
     */
    private static function analyzeConcentrations(string $product): array
    {
        $normalized = self::normalizeMedicalText($product);
        $concentrationData = [
            'original_expression' => '',
            'normalized_concentration' => null,
            'concentration_ui_ml' => null,
            'total_units' => null,
            'total_volume_ml' => null
        ];

        // Patrón para concentraciones complejas: 450UI/1.5ML
        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:ui|iu)\s*\/\s*(\d+(?:\.\d+)?)\s*ml/i', $normalized, $matches)) {
            $totalUnits = (float)$matches[1];
            $totalVolume = (float)$matches[2];

            $concentrationData['original_expression'] = $matches[0];
            $concentrationData['total_units'] = $totalUnits;
            $concentrationData['total_volume_ml'] = $totalVolume;

            if ($totalVolume > 0) {
                $concentrationUIml = $totalUnits / $totalVolume;
                $concentrationData['concentration_ui_ml'] = round($concentrationUIml, 2);
                $concentrationData['normalized_concentration'] = round($concentrationUIml, 2) . 'ui/ml';
            }
        } // Patrón para concentraciones simples: 100UI/ML
        elseif (preg_match('/(\d+(?:\.\d+)?)\s*(?:ui|iu)\s*\/\s*ml/i', $normalized, $matches)) {
            $concentrationData['concentration_ui_ml'] = (float)$matches[1];
            $concentrationData['normalized_concentration'] = $matches[1] . 'ui/ml';
        }

        return $concentrationData;
    }

    /**
     * Extrae tokens estructurales para matching avanzado.
     */
    private static function extractStructuralTokens(string $product): array
    {
        $tokens = [];
        $normalized = self::normalizeMedicalText($product);

        // Extraer principios activos principales
        preg_match_all('/\b([a-z]{4,}(?:\s+[a-z]{4,})*)(?=\s+\d)/i', $normalized, $ingredientMatches);
        foreach ($ingredientMatches[1] as $ingredient) {
            $tokens[] = 'ingredient:' . trim($ingredient);
        }

        // Extraer dosificaciones
        preg_match_all('/(\d+(?:\.\d+)?)\s*(mg|mcg|ui|ml|g)/i', $normalized, $dosageMatches);
        foreach ($dosageMatches[0] as $dosage) {
            $tokens[] = 'dosage:' . str_replace(' ', '', $dosage);
        }

        // Extraer tipo de presentación
        $presentation = self::extractPresentationType($product);
        if ($presentation) {
            $tokens[] = 'presentation:' . $presentation;
        }

        return $tokens;
    }

    /**
     * Extrae ingredientes activos del texto del producto.
     */
    private static function extractActiveIngredients(string $product): array
    {
        $normalized = self::normalizeMedicalText($product);
        $ingredients = [];

        $words = explode(' ', $normalized);
        foreach ($words as $word) {
            if (mb_strlen($word) > 5 &&
                !in_array($word, self::STOP_WORDS) &&
                !in_array($word, self::MEDICAL_UNITS) &&
                !in_array($word, self::ADMINISTRATION_FORMS) &&
                !is_numeric($word) &&
                !preg_match('/\d/', $word)) {
                $ingredients[] = $word;
            }
        }

        return array_unique($ingredients);
    }

    /**
     * Extrae específicamente las dosificaciones del producto médico.
     */
    private static function extractDosages(string $product): array
    {
        $normalized = self::normalizeMedicalText($product);
        $dosages = [];

        if (preg_match_all('/(\d+(?:\.\d+)?)\s*(mg|ml|ui|mcg|g)/i', $normalized, $matches)) {
            foreach ($matches[0] as $dose) {
                $dosages[] = str_replace(' ', '', $dose);
            }
        }

        return $dosages;
    }

    /**
     * Análisis completo de la consulta.
     */
    private static function analyzeMedicalQuery(string $query): array
    {
        $analysis = self::analyzeProductStructure($query);

        // Análisis adicional específico para consultas
        $analysis['query_type'] = self::determineQueryType($query);
        $analysis['concentration_match_required'] = $analysis['is_insulin'];
        $analysis['priority_components'] = self::extractPriorityComponents($query);

        return $analysis;
    }

    /**
     * Determina el tipo de consulta para estrategias específicas.
     */
    private static function determineQueryType(string $query): string
    {
        $normalized = self::normalizeMedicalText($query);

        if (strpos($normalized, 'insulina') !== false) return 'insulin';
        if (strpos($normalized, '+') !== false || strpos($query, '/') !== false) return 'combination';
        if (preg_match('/\d+\s*(?:ui|iu)\s*\/\s*\d+\s*ml/i', $normalized)) return 'complex_concentration';

        return 'simple';
    }

    /**
     * Extrae componentes prioritarios para matching.
     */
    private static function extractPriorityComponents(string $query): array
    {
        $analysis = self::analyzeProductStructure($query);
        $priority = [];

        foreach ($analysis['active_components'] as $component) {
            $priority[] = $component['normalized'];
        }

        // Para insulinas, la concentración es prioritaria
        if ($analysis['is_insulin'] && $analysis['concentration_data']['normalized_concentration']) {
            $priority[] = $analysis['concentration_data']['normalized_concentration'];
        }

        return $priority;
    }

    /**
     * Calcula umbral adaptativo basado en el tipo de producto.
     */
    private static function calculateAdaptiveThreshold(array $queryAnalysis): float
    {
        $queryType = $queryAnalysis['query_type'];

        return self::ADAPTIVE_THRESHOLDS[$queryType] ?? self::ADAPTIVE_THRESHOLDS['default'];
    }

    /**
     * Búsqueda mejorada de coincidencias.
     */
    private static function findEnhancedMatches(array $queryAnalysis, float $threshold): Map
    {
        $results = new Map();

        foreach (self::$structuralIndex as $productId => $productAnalysis) {
            $matchScore = self::calculateEnhancedMatchScore($queryAnalysis, $productAnalysis);

            if ($matchScore >= $threshold) {
                $basicData = self::$normalizedIndex->get($productId);

                $results->put($productId, [
                    'id' => $productId,
                    'product' => $basicData['product'],
                    'similarity' => round($matchScore, 2),
                    'match_type' => self::determineMatchType($queryAnalysis, $productAnalysis),
                    'concentration_match' => self::checkConcentrationMatch(
                        $queryAnalysis['concentration_data'],
                        $productAnalysis['concentration_data']
                    ),
                    'component_match' => self::checkComponentMatch(
                        $queryAnalysis['active_components'],
                        $productAnalysis['active_components']
                    ),
                    'structural_analysis' => $productAnalysis
                ]);
            }
        }

        return $results->sorted(function ($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });
    }

    /**
     * Calcula score de matching mejorado.
     */
    private static function calculateEnhancedMatchScore(array $query, array $product): float
    {
        $scores = [];

        // 1. Coincidencia de principios activos (30%)
        $ingredientScore = self::calculateIngredientMatchScore($query, $product);
        $scores[] = $ingredientScore * 0.3;

        // 2. Coincidencia de concentración (25% - crítico para insulinas)
        $concentrationScore = self::calculateConcentrationMatchScore($query, $product);
        $scores[] = $concentrationScore * 0.25;

        // 3. Coincidencia estructural (20%)
        $structuralScore = self::calculateStructuralMatchScore($query, $product);
        $scores[] = $structuralScore * 0.2;

        // 4. Coincidencia de dosificación (15%)
        $dosageScore = self::calculateDosageMatchScore($query, $product);
        $scores[] = $dosageScore * 0.15;

        // 5. Coincidencia de presentación (10%)
        $presentationScore = self::calculatePresentationMatchScore($query, $product);
        $scores[] = $presentationScore * 0.1;

        $totalScore = array_sum($scores);

        // Bonus por matches exactos en componentes críticos
        $bonus = self::calculateCriticalMatchBonus($query, $product);
        $totalScore = min(100, $totalScore + $bonus);

        return max(0, min(100, $totalScore));
    }

    /**
     * Cálculo de coincidencia de ingredientes activos.
     */
    private static function calculateIngredientMatchScore(array $query, array $product): float
    {
        $queryIngredients = array_map(function ($comp) {
            return $comp['active_ingredient'];
        }, $query['active_components']);

        $productIngredients = array_map(function ($comp) {
            return $comp['active_ingredient'];
        }, $product['active_components']);

        if (empty($queryIngredients)) {
            return 50.0;
        }

        $matches = 0;
        foreach ($queryIngredients as $qIngredient) {
            foreach ($productIngredients as $pIngredient) {
                if ($qIngredient === $pIngredient) {
                    $matches++;
                    break;
                } elseif (similar_text($qIngredient, $pIngredient) > 85) {
                    $matches += 0.8;
                    break;
                }
            }
        }

        return ($matches / count($queryIngredients)) * 100;
    }

    /**
     * Cálculo de coincidencia de concentración especializado.
     */
    private static function calculateConcentrationMatchScore(array $query, array $product): float
    {
        $queryConc = $query['concentration_data'];
        $productConc = $product['concentration_data'];

        // Si no hay datos de concentración, score neutral
        if (!$queryConc['normalized_concentration'] || !$productConc['normalized_concentration']) {
            return 50.0;
        }

        // Coincidencia exacta
        if ($queryConc['normalized_concentration'] === $productConc['normalized_concentration']) {
            return 100.0;
        }

        // Para insulinas, comparar concentración UI/ML
        if ($query['is_insulin'] && $product['is_insulin']) {
            if ($queryConc['concentration_ui_ml'] && $productConc['concentration_ui_ml']) {
                $diff = abs($queryConc['concentration_ui_ml'] - $productConc['concentration_ui_ml']);
                $tolerance = $queryConc['concentration_ui_ml'] * 0.1; // 10% de tolerancia

                if ($diff <= $tolerance) {
                    return 90.0; // Coincidencia dentro de tolerancia
                }
            }
        }

        // Coincidencia parcial
        if (strpos($productConc['normalized_concentration'], $queryConc['normalized_concentration']) !== false ||
            strpos($queryConc['normalized_concentration'], $productConc['normalized_concentration']) !== false) {
            return 75.0;
        }

        return 0.0;
    }

    /**
     * Cálculo de coincidencia estructural.
     */
    private static function calculateStructuralMatchScore(array $query, array $product): float
    {
        $score = 0.0;

        // Coincidencia de tipo de producto
        if ($query['is_insulin'] === $product['is_insulin']) {
            $score += 30.0;
        }

        if ($query['is_combination'] === $product['is_combination']) {
            $score += 20.0;
        }

        // Coincidencia de tipo de presentación
        if ($query['presentation_type'] === $product['presentation_type']) {
            $score += 25.0;
        }

        // Coincidencia de tokens estructurales
        $commonTokens = array_intersect($query['structural_tokens'], $product['structural_tokens']);
        $tokenScore = (count($commonTokens) / max(1, count($query['structural_tokens']))) * 25.0;
        $score += $tokenScore;

        return min(100, $score);
    }

    /**
     * Cálculo de coincidencia de dosificación.
     */
    private static function calculateDosageMatchScore(array $query, array $product): float
    {
        $queryDosages = array_map(function ($comp) {
            return $comp['dosage'];
        }, $query['active_components']);

        $productDosages = array_map(function ($comp) {
            return $comp['dosage'];
        }, $product['active_components']);

        if (empty($queryDosages)) {
            return 50.0;
        }

        $matches = 0;
        foreach ($queryDosages as $qDosage) {
            foreach ($productDosages as $pDosage) {
                if ($qDosage === $pDosage) {
                    $matches++;
                    break;
                }
            }
        }

        return ($matches / count($queryDosages)) * 100;
    }

    /**
     * Cálculo de coincidencia de presentación.
     */
    private static function calculatePresentationMatchScore(array $query, array $product): float
    {
        if ($query['presentation_type'] === $product['presentation_type']) {
            return 100.0;
        }

        // Presentaciones compatibles
        $compatiblePresentations = [
            'syringe' => ['injectable'],
            'injectable' => ['syringe', 'liquid'],
            'liquid' => ['injectable'],
            'tablet' => ['capsule'],
            'capsule' => ['tablet']
        ];

        $queryPresentation = $query['presentation_type'];
        $productPresentation = $product['presentation_type'];

        if (isset($compatiblePresentations[$queryPresentation]) &&
            in_array($productPresentation, $compatiblePresentations[$queryPresentation])) {
            return 75.0;
        }

        return 0.0;
    }

    /**
     * Calcula bonus por matches críticos.
     */
    private static function calculateCriticalMatchBonus(array $query, array $product): float
    {
        $bonus = 0.0;

        // Bonus por ingrediente principal exacto
        $queryMain = !empty($query['active_components']) ? $query['active_components'][0]['active_ingredient'] : null;
        $productMain = !empty($product['active_components']) ? $product['active_components'][0]['active_ingredient'] : null;

        if ($queryMain && $productMain && $queryMain === $productMain) {
            $bonus += 15.0;
        }

        // Bonus para insulinas con mismo tipo
        if ($query['is_insulin'] && $product['is_insulin'] &&
            $query['insulin_type'] === $product['insulin_type']) {
            $bonus += 20.0;
        }

        // Penalización por ingredientes extra no solicitados
        $queryIngCount = count($query['active_components']);
        $productIngCount = count($product['active_components']);

        if ($productIngCount > $queryIngCount) {
            $extraIngredients = $productIngCount - $queryIngCount;
            $bonus -= $extraIngredients * 5.0;
        }

        return $bonus;
    }

    /**
     * Determina el tipo de match para categorización.
     */
    private static function determineMatchType(array $query, array $product): string
    {
        if ($query['is_insulin'] && $product['is_insulin']) {
            $concMatch = self::checkConcentrationMatch($query['concentration_data'], $product['concentration_data']);
            if ($concMatch === 'exact') return 'insulin_exact_concentration';
            if ($concMatch === 'similar') return 'insulin_similar_concentration';
            return 'insulin_type_match';
        }

        $componentMatch = self::checkComponentMatch($query['active_components'], $product['active_components']);
        if ($componentMatch >= 90) return 'exact_components';
        if ($componentMatch >= 70) return 'similar_components';

        return 'partial_match';
    }

    /**
     * Verifica coincidencia de concentración.
     */
    private static function checkConcentrationMatch(array $queryConc, array $productConc): string
    {
        if (!$queryConc['normalized_concentration'] || !$productConc['normalized_concentration']) {
            return 'unknown';
        }

        if ($queryConc['normalized_concentration'] === $productConc['normalized_concentration']) {
            return 'exact';
        }

        if ($queryConc['concentration_ui_ml'] && $productConc['concentration_ui_ml']) {
            $diff = abs($queryConc['concentration_ui_ml'] - $productConc['concentration_ui_ml']);
            $tolerance = $queryConc['concentration_ui_ml'] * 0.1;

            if ($diff <= $tolerance) {
                return 'similar';
            }
        }

        return 'different';
    }

    /**
     * Verifica coincidencia de componentes.
     */
    private static function checkComponentMatch(array $queryComponents, array $productComponents): float
    {
        if (empty($queryComponents)) {
            return 0.0;
        }

        $matches = 0;
        foreach ($queryComponents as $qComp) {
            foreach ($productComponents as $pComp) {
                if ($qComp['normalized'] === $pComp['normalized']) {
                    $matches++;
                    break;
                } elseif (similar_text($qComp['normalized'], $pComp['normalized']) > 80) {
                    $matches += 0.8;
                    break;
                }
            }
        }

        return ($matches / count($queryComponents)) * 100;
    }
}
