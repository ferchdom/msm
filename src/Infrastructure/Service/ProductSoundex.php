<?php

namespace App\Infrastructure\Service;

use Ds\Map;
use Ds\Set;
use InvalidArgumentException;

/**
 * Servicio avanzado para búsqueda fonética y semántica de productos médicos en español.
 *
 * Implementa un sistema híbrido que combina algoritmos fonéticos (Soundex/Metaphone español)
 * con análisis semántico de componentes médicos, ingredientes activos y dosificaciones
 * para búsquedas tolerantes a errores en nomenclatura farmacéutica.
 *
 * Características principales:
 * - Indexación multidimensional (fonética, componentes, ingredientes, dosificación)
 * - Extracción automática de principios activos y dosificaciones
 * - Sistema de ponderación médica inteligente
 * - Búsqueda por similitud mejorada con múltiples algoritmos
 * - Caching automático de índices con detección de cambios
 * - Umbrales configurables de similitud
 *
 * @final
 *
 * @example
 * $resultados = ProductSoundex::soundex(
 *     "paracetamol 500mg tabletas",
 *     [1 => "Paracetamol 500 mg Tabletas", 2 => "Ibuprofeno 400mg"],
 *     60.0
 * );
 *
 * @version 1.0.0
 */
final class ProductSoundex
{
    /**
     * Palabras irrelevantes para ignorar en el procesamiento de texto médico.
     *
     * @var array<string>
     */
    private const array STOP_WORDS = [
        'para', 'de', 'la', 'al', 'el', 'en', 'y', 'o',
        'tableta', 'capsula', 'comprimido', 'fuerte',
        'incontinencia', 'oral', 'liquido', 'polvo', 'inyectable'
    ];

    /**
     * Unidades de medida médicas para reconocimiento y ponderación especial.
     *
     * @var array<string>
     */
    private const array MEDICAL_UNITS = [
        'mg', 'ml', 'ui', 'mcg', 'g', 'mg/ml', 'ui/ml', 'mcg/ml'
    ];

    /**
     * Formas de administración farmacéutica para ponderación reducida.
     *
     * @var array<string>
     */
    private const array ADMINISTRATION_FORMS = [
        'jeringa', 'prellenada', 'amp', 'fco', 'cartucho', 'aplicador'
    ];

    /**
     * Mapeo de caracteres para el algoritmo Soundex adaptado al español.
     *
     * @var array<string, string>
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
     *
     * @var array<string, string>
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

    private static ?Map $productsMap = null;

    private static ?Map $normalizedIndex = null;

    private static ?Map $soundexIndex = null;

    private static ?Map $metaphoneIndex = null;

    private static ?Map $wordIndex = null;

    private static ?Map $componentIndex = null;

    private static bool $initialized = false;

    private static ?string $cacheHash = null;

    /**
     * Busca productos similares usando algoritmos fonéticos y análisis semántico médico.
     *
     * @param string $query Texto de búsqueda (nombre de producto médico)
     * @param array $productsMap Mapa de productos [id => nombre_producto]
     * @param float $similarityThreshold Umbral de similitud mínimo (0-100), por defecto 50.0
     * @param bool $forceReindex Forzar reindexación completa
     *
     * @return array<array{
     *     id: mixed,
     *     product: string,
     *     similarity: float,
     *     similarity_basic: float,
     *     similarity_levenshtein: float,
     *     component_match: float,
     *     soundex: string,
     *     metaphone: string,
     *     levenshtein: int,
     *     normalized: string
     * }> Resultados ordenados por similitud descendente
     *
     * @throws InvalidArgumentException Sí el mapa de productos está vacío en la primera llamada
     *
     * @example
     * $resultados = ProductSoundex::soundex(
     *     "amoxicilina 500mg",
     *     [1 => "Amoxicilina 500 mg Cápsulas", 2 => "Amoxicilina 250mg/5ml"],
     *     60.0
     * );
     */
    public static function soundex(
        string $query,
        array $productsMap = [],
        float $similarityThreshold = 50.0,
        bool $forceReindex = false
    ): array {
        $needsReindex = $forceReindex ||
            !self::$initialized ||
            (!empty($productsMap) && self::hasProductsChanged($productsMap));

        if ($needsReindex && !empty($productsMap)) {
            self::initialize($productsMap);
        } elseif (!self::$initialized) {
            throw new InvalidArgumentException('Product map must be provided on first call');
        }

        $normalizedQuery = self::normalizeMedicalText($query);
        $results = self::findBestMatches($normalizedQuery, $query, $similarityThreshold);

        return $results->toArray();
    }

    /**
     * Limpia todos los índices y cachés en memoria.
     *
     * Útil para testing, liberación de memoria o reinicio del estado.
     *
     * @return void
     */
    public static function clearCache(): void
    {
        self::$productsMap = null;
        self::$normalizedIndex = null;
        self::$soundexIndex = null;
        self::$metaphoneIndex = null;
        self::$wordIndex = null;
        self::$componentIndex = null;
        self::$cacheHash = null;
        self::$initialized = false;
    }

    /**
     * Obtiene estadísticas detalladas de los índices actuales.
     *
     * @return array{
     *     status: string,
     *     total_products?: int,
     *     soundex_keys?: int,
     *     metaphone_keys?: int,
     *     word_keys?: int,
     *     component_keys?: int,
     *     cache_hash?: string|null
     * } Estado y métricas de los índices
     */
    public static function getIndexStats(): array
    {
        if (!self::$initialized) {
            return ['status' => 'not_initialized'];
        }

        return [
            'status' => 'initialized',
            'total_products' => self::$productsMap?->count() ?? 0,
            'soundex_keys' => self::$soundexIndex?->count() ?? 0,
            'metaphone_keys' => self::$metaphoneIndex?->count() ?? 0,
            'word_keys' => self::$wordIndex?->count() ?? 0,
            'component_keys' => self::$componentIndex?->count() ?? 0,
            'cache_hash' => self::$cacheHash
        ];
    }

    /**
     * Verifica si el mapa de productos ha cambiado comparando hashes.
     *
     * @param array $productsMap Nuevo mapa de productos
     * @return bool True si hay cambios detectados
     */
    private static function hasProductsChanged(array $productsMap): bool
    {
        $newHash = self::calculateProductsHash($productsMap);
        return self::$cacheHash === null || self::$cacheHash !== $newHash;
    }

    /**
     * Calcula hash único para detectar cambios en el mapa de productos.
     *
     * @param array $productsMap Mapa de productos
     * @return string Hash MD5 del contenido
     */
    private static function calculateProductsHash(array $productsMap): string
    {
        $keys = array_keys($productsMap);
        sort($keys);
        return md5(implode('|', $keys) . '|' . count($productsMap));
    }

    /**
     * Inicializa todos los índices de búsqueda con el mapa de productos proporcionado.
     *
     * Crea índices para:
     * - Soundex en español
     * - Metaphone en español
     * - Palabras clave
     * - Componentes médicos
     * - Ingredientes activos
     * - Dosificaciones
     *
     * @param array $productsMap Mapa de productos [id => nombre]
     * @throws InvalidArgumentException Si el mapa está vacío
     */
    private static function initialize(array $productsMap = []): void
    {
        if (!empty($productsMap)) {
            self::$productsMap = new Map($productsMap);
            self::$cacheHash = self::calculateProductsHash($productsMap);
        }

        if (self::$productsMap === null || self::$productsMap->isEmpty()) {
            throw new InvalidArgumentException('Product map must be provided and non-empty');
        }

        self::$normalizedIndex = new Map();
        self::$soundexIndex = new Map();
        self::$metaphoneIndex = new Map();
        self::$wordIndex = new Map();
        self::$componentIndex = new Map();

        foreach (self::$productsMap as $key => $product) {
            $normalized = self::normalizeMedicalText($product);
            $soundex = self::spanishSoundex($normalized);
            $metaphone = self::spanishMetaphone($normalized);
            $components = self::extractMedicalComponents($product);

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

            if (!self::$soundexIndex->hasKey($soundex)) {
                self::$soundexIndex->put($soundex, new Set());
            }
            self::$soundexIndex->get($soundex)->add($key);

            if (!self::$metaphoneIndex->hasKey($metaphone)) {
                self::$metaphoneIndex->put($metaphone, new Set());
            }
            self::$metaphoneIndex->get($metaphone)->add($key);

            $words = explode(' ', $normalized);
            foreach ($words as $word) {
                if (mb_strlen($word) > 2 && !in_array($word, self::STOP_WORDS)) {
                    if (!self::$wordIndex->hasKey($word)) {
                        self::$wordIndex->put($word, new Set());
                    }
                    self::$wordIndex->get($word)->add($key);
                }
            }

            foreach ($components as $component) {
                if (!self::$componentIndex->hasKey($component)) {
                    self::$componentIndex->put($component, new Set());
                }
                self::$componentIndex->get($component)->add($key);
            }
        }

        self::$initialized = true;
    }

    /**
     * Normaliza texto médico eliminando caracteres irrelevantes, stop words y estandarizando formato.
     *
     * @param string $text Texto médico a normalizar
     * @return string Texto normalizado en minúsculas y sin caracteres extraños
     */
    private static function normalizeMedicalText(string $text): string
    {
        $text = mb_strtolower(trim($text));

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
     * Extrae ingredientes activos del texto del producto.
     *
     * Identifica palabras largas que probablemente sean principios activos,
     * excluyendo unidades médicas, números y formas de administración.
     *
     * @param string $product Nombre del producto médico
     * @return array<string> Lista de ingredientes activos detectados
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
     * Extrae componentes médicos relevantes del producto.
     *
     * Incluye tanto ingredientes como dosificaciones detectadas.
     *
     * @param string $product Nombre del producto médico
     * @return array<string> Componentes médicos únicos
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
     * Extrae específicamente las dosificaciones del producto médico.
     *
     * @param string $product Nombre del producto médico
     * @return array<string> Dosificaciones detectadas en formato estandarizado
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
     * Implementación del algoritmo Soundex adaptado al español.
     *
     * @param string $text Texto a convertir
     * @return string Código Soundex de 6 caracteres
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
     *
     * Aplica sustituciones específicas del español antes de usar Metaphone estándar.
     *
     * @param string $text Texto a convertir
     * @return string Código Metaphone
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
     * Encuentra los mejores matches evaluando todos los productos disponibles.
     *
     * @param string $normalizedQuery Consulta normalizada
     * @param string $originalQuery Consulta original
     * @param float $threshold Umbral de similitud mínimo
     * @return Map Resultados ordenados por similitud
     */
    private static function findBestMatches(string $normalizedQuery, string $originalQuery, float $threshold): Map
    {
        $results = new Map();
        $queryIngredients = self::extractActiveIngredients($originalQuery);
        $queryDosages = self::extractDosages($originalQuery);
        $queryComponents = self::extractMedicalComponents($originalQuery);

        // Fallback: si no se detectan ingredientes, usar palabras largas como candidatos
        if (empty($queryIngredients)) {
            $words = explode(' ', $normalizedQuery);
            foreach ($words as $word) {
                if (mb_strlen($word) > 4 && !in_array($word, self::MEDICAL_UNITS) && !is_numeric($word)) {
                    $queryIngredients[] = $word;
                }
            }
        }

        foreach (self::$normalizedIndex as $key => $productData) {
            $productComponents = $productData['components'];

            $similarity = 0.0;
            similar_text($normalizedQuery, $productData['normalized'], $similarity);

            $levenshteinDist = levenshtein($normalizedQuery, $productData['normalized']);
            $queryLength = mb_strlen($normalizedQuery);
            $productLength = mb_strlen($productData['normalized']);
            $maxLength = max($queryLength, $productLength);
            $levenshteinSimilarity = $maxLength > 0 ? (1 - $levenshteinDist / $maxLength) * 100 : 0;

            $componentMatch = self::calculateComponentMatch($queryComponents, $productComponents);

            $improvedScore = self::calculateImprovedScore(
                $originalQuery,
                $queryIngredients,
                $queryDosages,
                $productData,
                $similarity,
                $levenshteinSimilarity,
                $componentMatch
            );

            if ($improvedScore >= $threshold) {
                $results->put($key, [
                    'id' => $key,
                    'product' => $productData['product'],
                    'similarity' => round($improvedScore, 2),
                    'similarity_basic' => round($similarity, 2),
                    'similarity_levenshtein' => round($levenshteinSimilarity, 2),
                    'component_match' => round($componentMatch, 2),
                    'soundex' => $productData['soundex'],
                    'metaphone' => $productData['metaphone'],
                    'levenshtein' => $levenshteinDist,
                    'normalized' => $productData['normalized']
                ]);
            }
        }

        $sortedResults = $results->sorted(function($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });

        return new Map($sortedResults->toArray());
    }

    /**
     * Calcula el score de similitud mejorado usando múltiples dimensiones.
     *
     * Combina:
     * - Similitud de ingredientes activos (40%)
     * - Coincidencia de dosificación (20%)
     * - Métricas tradicionales de texto (40%)
     * - Bonus/penalizaciones por características específicas
     *
     * @param string $originalQuery Consulta original
     * @param array $queryIngredients Ingredientes activos de la consulta
     * @param array $queryDosages Dosificaciones de la consulta
     * @param array $productData Datos del producto evaluado
     * @param float $basicSimilarity Similitud básica por similar_text
     * @param float $levenshteinSimilarity Similitud por Levenshtein
     * @param float $componentMatch Coincidencia de componentes
     * @return float Score final entre 0-100
     */
    private static function calculateImprovedScore(
        string $originalQuery,
        array $queryIngredients,
        array $queryDosages,
        array $productData,
        float $basicSimilarity,
        float $levenshteinSimilarity,
        float $componentMatch
    ): float {
        // 1. Score de ingredientes (40% peso)
        $ingredientScore = self::calculateIngredientScore($queryIngredients, $productData['active_ingredients']);

        // 2. Score de dosificación (20% peso)
        $dosageScore = self::calculateDosageScore($queryDosages, $productData['dosages']);

        // 3. Score tradicional (40% peso)
        $traditionalScore = ($basicSimilarity * 0.4) + ($levenshteinSimilarity * 0.3) + ($componentMatch * 0.3);

        // 4. Combinación ponderada
        $finalScore = ($ingredientScore * 0.4) + ($dosageScore * 0.2) + ($traditionalScore * 0.4);

        // 5. Ajustes por características específicas
        $bonusPenalty = self::calculateBonusPenalty($originalQuery, $productData['product']);
        $finalScore += $bonusPenalty;

        return max(0, min(100, $finalScore));
    }

    /**
     * Calcula el score de coincidencia de ingredientes activos.
     *
     * @param array $queryIngredients Ingredientes de la consulta
     * @param array $productIngredients Ingredientes del producto
     * @return float Score de 0-100
     */
    private static function calculateIngredientScore(array $queryIngredients, array $productIngredients): float
    {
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
     * Calcula el score de coincidencia de dosificaciones.
     *
     * @param array $queryDosages Dosificaciones de la consulta
     * @param array $productDosages Dosificaciones del producto
     * @return float Score de 0-100
     */
    private static function calculateDosageScore(array $queryDosages, array $productDosages): float
    {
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
     * Calcula el porcentaje de coincidencias entre componentes médicos.
     *
     * @param array $queryComponents Componentes de la consulta
     * @param array $productComponents Componentes del producto
     * @return float Porcentaje de match (0-100)
     */
    private static function calculateComponentMatch(array $queryComponents, array $productComponents): float
    {
        if (empty($queryComponents)) {
            return 0.0;
        }

        $matches = 0;
        foreach ($queryComponents as $qComp) {
            foreach ($productComponents as $pComp) {
                if ($qComp === $pComp || similar_text($qComp, $pComp) > 80) {
                    $matches++;
                    break;
                }
            }
        }

        return ($matches / count($queryComponents)) * 100;
    }

    /**
     * Calcula ajustes por bonus/penalizaciones basados en características específicas.
     *
     * Bonus por:
     * - Ingrediente principal exacto (+15)
     *
     * Penalizaciones por:
     * - Ingredientes extra no solicitados (-5 por cada uno)
     *
     * @param string $query Consulta original
     * @param string $product Producto evaluado
     * @return float Ajuste total a aplicar al score
     */
    private static function calculateBonusPenalty(string $query, string $product): float
    {
        $adjustment = 0.0;

        $queryMain = self::extractMainIngredient($query);
        $productMain = self::extractMainIngredient($product);

        if ($queryMain && $productMain && $queryMain === $productMain) {
            $adjustment += 15.0;
        }

        $queryIngredients = self::extractActiveIngredients($query);
        $productIngredients = self::extractActiveIngredients($product);

        if (count($productIngredients) > count($queryIngredients)) {
            $extraIngredients = count($productIngredients) - count($queryIngredients);
            $adjustment -= $extraIngredients * 5.0;
        }

        return $adjustment;
    }

    /**
     * Extrae el ingrediente principal (primero detectado) de un texto médico.
     *
     * @param string $text Texto del producto
     * @return string|null Ingrediente principal o null si no se detecta
     */
    private static function extractMainIngredient(string $text): ?string
    {
        $ingredients = self::extractActiveIngredients($text);
        return !empty($ingredients) ? $ingredients[0] : null;
    }
}
