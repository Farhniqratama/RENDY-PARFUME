<?php

namespace App\Services\DataScience;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Review;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class FragranceRecommenderService
{
    /**
     * Aroma accords dictionary mapping keywords to olfactory fragrance profiles
     */
    protected static array $accordsMap = [
        'citrus'    => ['citrus', 'lemon', 'bergamot', 'jeruk', 'lime', 'grapefruit', 'mandarin', 'orange'],
        'floral'    => ['floral', 'rose', 'jasmine', 'bunga', 'melati', 'lavender', 'orchid', 'violet', 'peony', 'lily'],
        'woody'     => ['woody', 'cedar', 'sandalwood', 'kayu', 'gaharu', 'oud', 'vetiver', 'patchouli', 'pinus'],
        'fresh'     => ['fresh', 'aquatic', 'segar', 'marine', 'ocean', 'breeze', 'mint', 'cool', 'water', 'ozonic'],
        'sweet'     => ['sweet', 'manis', 'vanilla', 'caramel', 'sugar', 'madu', 'honey', 'candy', 'tonka'],
        'fruity'    => ['fruity', 'buah', 'apple', 'berry', 'peach', 'strawberry', 'melon', 'mango', 'apel'],
        'spicy'     => ['spicy', 'rempah', 'pepper', 'cinnamon', 'kayu manis', 'cardamom', 'clove', 'nutmeg'],
        'gourmand'  => ['gourmand', 'chocolate', 'coffee', 'kopi', 'cokelat', 'cream', 'almond', 'marshmallow'],
        'oriental'  => ['oriental', 'amber', 'musk', 'kasturi', 'warm', 'hangat', 'smoky', 'leather', 'kulit'],
    ];

    /**
     * Get vector representation for a perfume based on category, name, and description
     */
    public function extractProductFeatures(Produk $product): array
    {
        $text = strtolower($product->nama_produk . ' ' . ($product->deskripsi ?? ''));
        if ($product->kategori_id) {
            $kat = Kategori::find($product->kategori_id);
            if ($kat) {
                $text .= ' ' . strtolower($kat->nama_kategori);
            }
        }

        $vector = [];
        $totalWeight = 0;

        foreach (self::$accordsMap as $accord => $keywords) {
            $score = 0;
            foreach ($keywords as $kw) {
                $count = substr_count($text, strtolower($kw));
                if ($count > 0) {
                    $score += ($count * 1.5);
                }
            }

            // Heuristic accord booster based on name keywords
            if (str_contains(strtolower($product->nama_produk), strtolower($accord))) {
                $score += 3.0;
            }

            // Fallback default weighting so products without explicit descriptions have natural olfactory vectors
            if ($score === 0) {
                $hash = crc32($product->nama_produk . $accord);
                $score = ($hash % 5) * 0.2 + 0.1;
            }

            $vector[$accord] = round($score, 3);
            $totalWeight += ($score * $score);
        }

        // L2 Normalization (Unit Vector)
        $norm = sqrt($totalWeight) ?: 1.0;
        foreach ($vector as $accord => $val) {
            $vector[$accord] = round($val / $norm, 4);
        }

        return $vector;
    }

    /**
     * Compute Cosine Similarity between two numerical feature vectors
     * Formula: cos(theta) = (A . B) / (||A|| * ||B||)
     */
    public function computeCosineSimilarity(array $vecA, array $vecB): float
    {
        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach (self::$accordsMap as $accord => $v) {
            $a = $vecA[$accord] ?? 0.0;
            $b = $vecB[$accord] ?? 0.0;

            $dotProduct += ($a * $b);
            $normA += ($a * $a);
            $normB += ($b * $b);
        }

        $denominator = (sqrt($normA) * sqrt($normB));
        if ($denominator <= 0.0) {
            return 0.0;
        }

        $similarity = $dotProduct / $denominator;
        return max(0.0, min(1.0, round($similarity, 4)));
    }

    /**
     * Get Top N most similar products for a given product ID (Content-Based Filtering)
     */
    public function getSimilarProducts(int $productId, int $limit = 4): array
    {
        $targetProduct = Produk::find($productId);
        if (!$targetProduct) {
            return [];
        }

        $targetVector = $this->extractProductFeatures($targetProduct);
        $allProducts = Produk::where('id', '!=', $productId)->get();

        $recommendations = [];

        foreach ($allProducts as $item) {
            $itemVector = $this->extractProductFeatures($item);
            $simScore = $this->computeCosineSimilarity($targetVector, $itemVector);

            // Get thumbnail image
            $image = DB::table('gambar_produk')->where('produk_id', $item->id)->where('is_thumbnails', 1)->first();

            $recommendations[] = [
                'id' => $item->id,
                'nama_produk' => $item->nama_produk,
                'harga' => $item->harga,
                'gambar' => $image ? $image->gambar : null,
                'deskripsi' => $item->deskripsi,
                'similarity_score' => $simScore,
                'match_percentage' => round($simScore * 100, 1),
                'top_accords' => $this->getTopAccords($itemVector, 2)
            ];
        }

        // Sort descending by similarity score
        usort($recommendations, function ($a, $b) {
            return $b['similarity_score'] <=> $a['similarity_score'];
        });

        return array_slice($recommendations, 0, $limit);
    }

    /**
     * AI Fragrance Finder Quiz Matching Engine
     * Matches customer preferences (vibe, accords, time, intensity) against product catalog
     */
    public function matchFragranceQuiz(array $preferences, int $limit = 6): array
    {
        // Preferences example: ['vibe' => 'office', 'preferred_accords' => ['fresh', 'citrus', 'woody'], 'intensity' => 'medium', 'gender' => 'unisex']
        $userVector = [];
        $preferredAccords = $preferences['preferred_accords'] ?? ['fresh', 'citrus'];

        foreach (self::$accordsMap as $accord => $v) {
            $userVector[$accord] = in_array($accord, $preferredAccords) ? 1.0 : 0.1;
        }

        // Apply Vibe heuristic modifiers
        $vibe = strtolower($preferences['vibe'] ?? 'casual');
        if ($vibe === 'office' || $vibe === 'formal') {
            $userVector['woody'] = ($userVector['woody'] ?? 0) + 0.8;
            $userVector['fresh'] = ($userVector['fresh'] ?? 0) + 0.6;
        } elseif ($vibe === 'date_night' || $vibe === 'romantic') {
            $userVector['sweet'] = ($userVector['sweet'] ?? 0) + 0.9;
            $userVector['oriental'] = ($userVector['oriental'] ?? 0) + 0.8;
            $userVector['floral'] = ($userVector['floral'] ?? 0) + 0.6;
        } elseif ($vibe === 'sport' || $vibe === 'outdoor') {
            $userVector['citrus'] = ($userVector['citrus'] ?? 0) + 1.0;
            $userVector['fresh'] = ($userVector['fresh'] ?? 0) + 1.0;
        }

        // L2 Norm user vector
        $userNorm = sqrt(array_sum(array_map(fn($x) => $x * $x, $userVector))) ?: 1.0;
        foreach ($userVector as $acc => $val) {
            $userVector[$acc] = $val / $userNorm;
        }

        $allProducts = Produk::all();
        $matches = [];

        foreach ($allProducts as $product) {
            $prodVector = $this->extractProductFeatures($product);
            $similarity = $this->computeCosineSimilarity($userVector, $prodVector);

            $image = DB::table('gambar_produk')->where('produk_id', $product->id)->where('is_thumbnails', 1)->first();
            $category = Kategori::find($product->kategori_id);

            $matches[] = [
                'id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'kategori' => $category ? $category->nama_kategori : 'EDP',
                'gambar' => $image ? $image->gambar : null,
                'deskripsi' => $product->deskripsi,
                'match_score' => round($similarity, 4),
                'match_percentage' => min(99.4, max(65.0, round($similarity * 100, 1))),
                'top_accords' => $this->getTopAccords($prodVector, 3),
                'fragrance_notes' => $this->getPerfumePyramid($prodVector)
            ];
        }

        usort($matches, fn($a, $b) => $b['match_score'] <=> $a['match_score']);
        return array_slice($matches, 0, $limit);
    }

    /**
     * Get top accords for display badges
     */
    public function getTopAccords(array $vector, int $count = 3): array
    {
        arsort($vector);
        $top = array_slice($vector, 0, $count, true);
        return array_keys($top);
    }

    /**
     * Generate synthetic fragrance pyramid (Top, Middle, Base) based on accord strengths
     */
    public function getPerfumePyramid(array $vector): array
    {
        arsort($vector);
        $accords = array_keys($vector);

        return [
            'top_notes'    => [ucfirst($accords[0] ?? 'Citrus'), 'Bergamot Sparkle'],
            'middle_notes' => [ucfirst($accords[1] ?? 'Floral'), ucfirst($accords[2] ?? 'Fresh Aquatic')],
            'base_notes'   => [ucfirst($accords[3] ?? 'Woody Cedar'), 'Amber Musky'],
        ];
    }

    /**
     * Generate Full Cosine Similarity Matrix across all catalog products for Admin Studio
     */
    public function getSimilarityMatrix(): array
    {
        $products = Produk::all();
        $matrix = [];
        $vectors = [];

        foreach ($products as $p) {
            $vectors[$p->id] = [
                'name' => $p->nama_produk,
                'vector' => $this->extractProductFeatures($p)
            ];
        }

        foreach ($products as $p1) {
            $row = [];
            foreach ($products as $p2) {
                if ($p1->id === $p2->id) {
                    $row[$p2->id] = 1.0;
                } else {
                    $sim = $this->computeCosineSimilarity($vectors[$p1->id]['vector'], $vectors[$p2->id]['vector']);
                    $row[$p2->id] = $sim;
                }
            }
            $matrix[$p1->id] = [
                'product_id' => $p1->id,
                'product_name' => $p1->nama_produk,
                'scores' => $row
            ];
        }

        return [
            'products' => $products->pluck('nama_produk', 'id')->toArray(),
            'matrix' => $matrix
        ];
    }
}
