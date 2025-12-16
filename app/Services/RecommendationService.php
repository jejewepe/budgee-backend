<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Hitung preferensi kategori user dari histori order
     * output: ['mie' => 0.3, 'beras' => 0.5, etc]
     */
    public function getUserCategoryPreference(int $userId): array
    {
        
        if (!$userId) return [];
        $orders = Order::with('items')->where('user_id', $userId)->get();

        if ($orders->isEmpty()) return [];

        $categoryCount = [];
        $totalItems = 0;

        foreach ($orders as $order) {
            // safety: cek relasi items ada/ga
            if (!$order->items || $order->items->isEmpty()) {
                continue;
            }
            foreach ($order->items as $item) {
                // safety: cek qty ada/ga
                if (!isset($item->qty) || $item->qty <= 0) {
                    continue;
                }
                // safety: cek product_id ada/ga
                if (!isset($item->product_id)) {
                    continue;
                }
                // product_id to category_id (sementara hardcoded / map)
                $cat = $this->mapProductToCategory($item->product_id);

                if (!$cat) continue;

                $categoryCount[$cat] = ($categoryCount[$cat] ?? 0) + $item->qty;
                $totalItems += $item->qty;
            }
        }
        
        if ($totalItems === 0) return [];

        // normalisasi ke range 0–0.5
        $preference = [];
        foreach ($categoryCount as $cat => $count) {
            $preference[$cat] = round(($count / $totalItems) * 1.5, 2);
        }

        return $preference;
    }

    /**
     * Gabungkan base weight + preferensi user
     */
    public function applyPersonalizedWeights(array $baseWeights, array $userPreference): array
    {
        $final = [];

        foreach ($baseWeights as $cat => $weight) {
            $boost = $userPreference[$cat] ?? 0;
            $final[$cat] = round($weight + $boost, 2);
        }

        return $final;
    }

    /**
     * Dummy mapper (sementara)
     * Idealnya: product trus category dari DB
     */
    private function mapProductToCategory(int $productId): ?string
    {
        // SEMENTARA: hardcode mapping
        $map = [
            1 => 'mie',
            2 => 'beras',
            3 => 'telur',
            4 => 'gula',
            5 => 'ayam',
            6 => 'sapi',
        ];

        return $map[$productId] ?? null;
    }
}
