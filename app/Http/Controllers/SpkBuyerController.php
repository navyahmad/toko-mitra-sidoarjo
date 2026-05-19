<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SpkBuyerController extends Controller
{
    // Bobot kriteria saw
    private const WEIGHTS = [
        'serving_size'  => 0.35,
        'taste_level'   => 0.30,
        'sugar_level'   => 0.20,
        'salt_level'    => 0.15,
    ];

    // Halaman form rekomendasi
    public function index()
    {
        return view('spk.buyer.index');
    }

    // Proses algoritma saw
    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'portion' => ['required', 'in:1,3,5'],
            'taste'   => ['required', 'in:1,3,5'],
            'health'  => ['required', 'in:none,low_sugar,low_salt'],
        ]);

        $userPortion = (int) $validated['portion'];
        $userTaste   = (int) $validated['taste'];

        $products = Product::where('is_active', true)
            ->select('id', 'name', 'slug', 'image', 'price', 'rating_avg',
                     'serving_size', 'taste_level', 'sugar_level', 'salt_level', 'category_id')
            ->with('category:id,name')
            ->get();

        if ($products->isEmpty()) {
            return redirect()->route('spk_buyer.index')
                ->with('error', 'Belum ada produk tersedia untuk direkomendasikan.');
        }

        $matrix = $this->buildDecisionMatrix($products, $userPortion, $userTaste, $validated['health']);

        $normalized = $this->normalizeMatrix($matrix);

        $scores = $this->calculateFinalScores($normalized);

        arsort($scores);
        $topIds  = array_slice(array_keys($scores), 0, 5);

        $results = [];
        foreach ($topIds as $rank => $productId) {
            $product = $products->firstWhere('id', $productId);
            $results[] = [
                'rank'         => $rank + 1,
                'product'      => $product,
                'score'        => round($scores[$productId], 4),
                'score_pct'    => round($scores[$productId] * 100, 1),
                'row_values'   => $matrix[$productId],
                'row_norm'     => $normalized[$productId],
            ];
        }

        $metadata = [
            'input'   => $validated,
            'weights' => self::WEIGHTS,
            'criteria'=> ['serving_size', 'taste_level', 'sugar_level', 'salt_level'],
            'total_products_evaluated' => $products->count(),
        ];

        return view('spk.buyer.result', compact('results', 'metadata'));
    }

    // Matriks keputusan
    private function buildDecisionMatrix($products, int $userPortion, int $userTaste, string $health): array
    {
        $matrix = [];

        foreach ($products as $product) {
            $portionDiff  = abs($product->serving_size - $userPortion);
            $portionScore = max(1, 5 - $portionDiff);

            $tasteDiff    = abs(($product->taste_level ?? 3) - $userTaste);
            $tasteScore   = max(1, 5 - $tasteDiff);

            if ($health === 'low_sugar') {
                $sugarScore = match($product->sugar_level) {
                    'rendah' => 5, 'sedang' => 3, 'tinggi' => 1, default => 3,
                };
            } else {
                $sugarScore = 3;
            }

            if ($health === 'low_salt') {
                $saltScore = match($product->salt_level) {
                    'rendah' => 5, 'sedang' => 3, 'tinggi' => 1, default => 3,
                };
            } else {
                $saltScore = 3;
            }

            $matrix[$product->id] = [
                'serving_size' => $portionScore,
                'taste_level'  => $tasteScore,
                'sugar_level'  => $sugarScore,
                'salt_level'   => $saltScore,
            ];
        }

        return $matrix;
    }

    // Normalisasi matriks
    private function normalizeMatrix(array $matrix): array
    {
        $criteria = array_keys(self::WEIGHTS);
        $maxValues = [];

        foreach ($criteria as $criterion) {
            $maxValues[$criterion] = max(array_column($matrix, $criterion));
        }

        $normalized = [];
        foreach ($matrix as $productId => $values) {
            foreach ($criteria as $criterion) {
                $max = $maxValues[$criterion] ?: 1;
                $normalized[$productId][$criterion] = round($values[$criterion] / $max, 4);
            }
        }

        return $normalized;
    }

    // Skor akhir saw
    private function calculateFinalScores(array $normalized): array
    {
        $scores = [];

        foreach ($normalized as $productId => $values) {
            $score = 0;
            foreach (self::WEIGHTS as $criterion => $weight) {
                $score += $weight * ($values[$criterion] ?? 0);
            }
            $scores[$productId] = round($score, 6);
        }

        return $scores;
    }
}
