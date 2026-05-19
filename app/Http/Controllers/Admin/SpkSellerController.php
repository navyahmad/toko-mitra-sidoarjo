<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class SpkSellerController extends Controller
{
    private const AHP_MATRICES = [
        'normal' => [
            [1,   3,   2,   4  ],
            [1/3, 1,   1/2, 2  ],
            [1/2, 2,   1,   3  ],
            [1/4, 1/2, 1/3, 1  ],
        ],
        'ramadhan' => [
            [1,   2,   2,   1/2],
            [1/2, 1,   1,   1/3],
            [1/2, 1,   1,   1/3],
            [2,   3,   3,   1  ],
        ],
        'holiday' => [
            [1,   2,   3,   2  ],
            [1/2, 1,   2,   1  ],
            [1/3, 1/2, 1,   1/2],
            [1/2, 1,   2,   1  ],
        ],
    ];

    private const CRITERIA_LABELS = [
        'profit_margin'   => 'Margin Keuntungan',
        'demand_score'    => 'Estimasi Permintaan',
        'production_ease' => 'Kemudahan Produksi',
        'shelf_life'      => 'Ketahanan Simpan',
    ];

    // Form spk penjual
    public function index()
    {
        return view('admin.spk_seller.index');
    }

    // Proses ahp saw
    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'season'          => ['required', 'in:normal,ramadhan,holiday'],
            'budget'          => ['required', 'in:high,medium,low'],
            'scarce_material' => ['required', 'in:none,ikan_bandeng,udang,tepung'],
        ]);

        $ahpMatrix  = self::AHP_MATRICES[$validated['season']];
        $ahpWeights = $this->calculateAhpWeights($ahpMatrix);
        $cr         = $this->calculateConsistencyRatio($ahpMatrix, $ahpWeights);

        $products = Product::where('is_active', true)
            ->select('id', 'name', 'image', 'price', 'stock', 'profit_margin',
                     'production_difficulty', 'shelf_life_days', 'is_stock_surplus',
                     'is_material_expensive', 'contains_seafood', 'contains_fish',
                     'rating_count', 'rating_avg', 'category_id')
            ->with('category:id,name')
            ->get();

        if ($products->isEmpty()) {
            return redirect()->route('admin.spk.index')
                ->with('error', 'Belum ada produk aktif untuk dianalisis.');
        }

        $matrix = $this->buildSellerMatrix($products, $validated);

        $normalized = $this->normalizeMatrix($matrix);

        $scores = $this->calculateScores($normalized, $ahpWeights);

        arsort($scores);

        $rankings = [];
        $rank = 1;
        foreach ($scores as $productId => $score) {
            $product    = $products->firstWhere('id', $productId);
            $label      = $this->getProductionLabel($rank, count($products));
            $rankings[] = [
                'rank'       => $rank,
                'product'    => $product,
                'score'      => round($score, 4),
                'score_pct'  => round($score * 100, 1),
                'label'      => $label,
                'row_values' => $matrix[$productId],
                'row_norm'   => $normalized[$productId],
            ];
            $rank++;
        }

        $metadata = [
            'season'          => $validated['season'],
            'budget'          => $validated['budget'],
            'scarce_material' => $validated['scarce_material'],
            'ahp_weights'     => $ahpWeights,
            'ahp_matrix'      => $ahpMatrix,
            'consistency_ratio' => round($cr, 4),
            'criteria_labels' => self::CRITERIA_LABELS,
            'criteria'        => array_keys(self::CRITERIA_LABELS),
        ];

        return view('admin.spk_seller.result', compact('rankings', 'metadata'));
    }

    // Bobot ahp
    private function calculateAhpWeights(array $matrix): array
    {
        $n        = count($matrix);
        $colSums  = array_fill(0, $n, 0);
        $weights  = [];

        foreach ($matrix as $row) {
            foreach ($row as $j => $val) {
                $colSums[$j] += $val;
            }
        }

        foreach ($matrix as $i => $row) {
            $rowSum = 0;
            foreach ($row as $j => $val) {
                $rowSum += ($colSums[$j] > 0) ? $val / $colSums[$j] : 0;
            }
            $weights[$i] = round($rowSum / $n, 6);
        }

        return $weights;
    }

    // Consistency ratio ahp
    private function calculateConsistencyRatio(array $matrix, array $weights): float
    {
        $n          = count($matrix);
        $lambdaMax  = 0;

        foreach ($matrix as $i => $row) {
            $weightedSum = 0;
            foreach ($row as $j => $val) {
                $weightedSum += $val * $weights[$j];
            }
            if ($weights[$i] > 0) {
                $lambdaMax += $weightedSum / $weights[$i];
            }
        }

        $lambdaMax /= $n;
        $ci = ($lambdaMax - $n) / ($n - 1);

        $ri = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
        $riN = $ri[$n] ?? 1.12;

        return $riN > 0 ? $ci / $riN : 0;
    }

    // Matriks keputusan saw
    private function buildSellerMatrix($products, array $params): array
    {
        $matrix = [];

        $difficultyMap = ['mudah' => 5, 'sedang' => 3, 'sulit' => 1];

        foreach ($products as $product) {

            $profitScore = match(true) {
                $product->profit_margin >= 40 => 5,
                $product->profit_margin >= 30 => 4,
                $product->profit_margin >= 20 => 3,
                $product->profit_margin >= 10 => 2,
                default                       => 1,
            };

            $totalSold = \App\Models\OrderItem::where('product_id', $product->id)
                ->whereHas('order', function($q) {
                    $q->where('status', 'completed')->orWhere('status', 'paid');
                })
                ->sum('quantity');

            $demandScore = match(true) {
                $totalSold >= 50 => 5,
                $totalSold >= 30 => 4,
                $totalSold >= 15 => 3,
                $totalSold >= 5  => 2,
                default          => 1,
            };

            if ($params['season'] === 'ramadhan' && ($product->contains_seafood || $product->contains_fish)) {
                $demandScore = min(5, $demandScore + 1);
            }

            $easeScore = $difficultyMap[$product->production_difficulty] ?? 3;

            if ($params['budget'] === 'low' && $product->is_material_expensive) {
                $easeScore = max(1, $easeScore - 2);
            }

            if ($params['scarce_material'] === 'ikan_bandeng' && $product->contains_fish) {
                $easeScore = max(1, $easeScore - 2);
            }
            if ($params['scarce_material'] === 'udang' && $product->contains_seafood) {
                $easeScore = max(1, $easeScore - 2);
            }

            $shelfScore = match(true) {
                $product->shelf_life_days >= 30 => 5,
                $product->shelf_life_days >= 14 => 4,
                $product->shelf_life_days >= 7  => 3,
                $product->shelf_life_days >= 3  => 2,
                default                          => 1,
            };

            $matrix[$product->id] = [
                'profit_margin'   => $profitScore,
                'demand_score'    => $demandScore,
                'production_ease' => $easeScore,
                'shelf_life'      => $shelfScore,
            ];
        }

        return $matrix;
    }

    // Normalisasi matriks saw
    private function normalizeMatrix(array $matrix): array
    {
        $criteria  = array_keys(self::CRITERIA_LABELS);
        $maxValues = [];

        foreach ($criteria as $c) {
            $maxValues[$c] = max(array_column($matrix, $c)) ?: 1;
        }

        $normalized = [];
        foreach ($matrix as $productId => $values) {
            foreach ($criteria as $c) {
                $normalized[$productId][$c] = round($values[$c] / $maxValues[$c], 4);
            }
        }

        return $normalized;
    }

    // Skor akhir saw
    private function calculateScores(array $normalized, array $ahpWeights): array
    {
        $criteriaKeys = array_keys(self::CRITERIA_LABELS);
        $scores       = [];

        foreach ($normalized as $productId => $values) {
            $score = 0;
            foreach ($criteriaKeys as $idx => $criterion) {
                $score += ($ahpWeights[$idx] ?? 0) * ($values[$criterion] ?? 0);
            }
            $scores[$productId] = round($score, 6);
        }

        return $scores;
    }

    // Label rekomendasi ranking
    private function getProductionLabel(int $rank, int $total): array
    {
        $topQuarter = max(1, (int) ceil($total * 0.25));
        $midThird   = max(1, (int) ceil($total * 0.50));

        return match(true) {
            $rank <= $topQuarter => [
                'text'  => 'FOKUS UTAMA',
                'color' => 'green',
                'icon'  => 'fa-rocket',
                'desc'  => 'Prioritaskan produksi produk ini bulan ini.',
            ],
            $rank <= $midThird => [
                'text'  => 'PRODUKSI NORMAL',
                'color' => 'blue',
                'icon'  => 'fa-industry',
                'desc'  => 'Pertahankan volume produksi seperti biasa.',
            ],
            $rank <= (int) ceil($total * 0.75) => [
                'text'  => 'PERTIMBANGKAN PROMO',
                'color' => 'yellow',
                'icon'  => 'fa-tag',
                'desc'  => 'Dorong permintaan dengan diskon atau bundling.',
            ],
            default => [
                'text'  => 'EVALUASI ULANG',
                'color' => 'red',
                'icon'  => 'fa-circle-exclamation',
                'desc'  => 'Tinjau ulang biaya produksi atau hentikan sementara.',
            ],
        };
    }
}
