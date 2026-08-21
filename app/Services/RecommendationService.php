<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RecommendationRule;
use Illuminate\Support\Facades\DB;

class RecommendationService
{
    public function generateRules(int $restaurantId): void
    {
        $orders = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->with('items.menuItem')
            ->get();

        $transactions = $orders->map(function ($order) {
            return $order->items->pluck('menu_item_id')->unique()->values()->toArray();
        })->filter(function ($transaction) {
            return count($transaction) >= 2;
        })->values()->toArray();

        if (count($transactions) < 5) {
            return;
        }

        RecommendationRule::where('restaurant_id', $restaurantId)->delete();

        $menuItems = MenuItem::where('restaurant_id', $restaurantId)->pluck('id')->toArray();
        $supportThreshold = 0.05;
        $confidenceThreshold = 0.3;

        for ($length = 2; $length <= 3; $length++) {
            $itemSets = $this->getCombinations($menuItems, $length);

            foreach ($itemSets as $itemSet) {
                $support = $this->calculateSupport($transactions, $itemSet);

                if ($support < $supportThreshold) {
                    continue;
                }

                for ($i = 0; $i < $length; $i++) {
                    $antecedent = array_values(array_diff($itemSet, [$itemSet[$i]]));
                    $consequent = [$itemSet[$i]];

                    $confidence = $this->calculateConfidence($transactions, $antecedent, $consequent);

                    if ($confidence < $confidenceThreshold) {
                        continue;
                    }

                    $supportConsequent = $this->calculateSupport($transactions, $consequent);
                    $lift = $this->calculateLift($confidence, $supportConsequent);

                    if ($lift < 1) {
                        continue;
                    }

                    RecommendationRule::create([
                        'restaurant_id' => $restaurantId,
                        'antecedent_items' => $antecedent,
                        'consequent_items' => $consequent,
                        'support' => $support,
                        'confidence' => $confidence,
                        'lift' => $lift,
                    ]);
                }
            }
        }
    }

    public function getFrequentlyOrderedTogether(int $restaurantId, int $menuItemId, int $limit = 5): array
    {
        $rules = RecommendationRule::where('restaurant_id', $restaurantId)
            ->whereJsonContains('antecedent_items', $menuItemId)
            ->orderByDesc('confidence')
            ->limit($limit)
            ->get();

        $recommendations = [];

        foreach ($rules as $rule) {
            foreach ($rule->consequent_items as $itemId) {
                if ($itemId === $menuItemId) {
                    continue;
                }

                $item = MenuItem::find($itemId);
                if ($item) {
                    $recommendations[] = [
                        'menu_item' => $item,
                        'confidence' => $rule->confidence,
                        'lift' => $rule->lift,
                    ];
                }
            }
        }

        return collect($recommendations)
            ->sortByDesc('confidence')
            ->values()
            ->toArray();
    }

    public function getPopularItems(int $restaurantId, int $limit = 10)
    {
        return MenuItem::where('restaurant_id', $restaurantId)
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->limit($limit)
            ->get();
    }

    public function getRecommendedAddons(int $restaurantId, array $cartItems): array
    {
        $cartItemIds = collect($cartItems)->pluck('menu_item_id')->toArray();

        $recommendations = collect();

        foreach ($cartItemIds as $itemId) {
            $items = $this->getFrequentlyOrderedTogether($restaurantId, $itemId, 3);
            $recommendations = $recommendations->merge($items);
        }

        return $recommendations
            ->reject(function ($rec) use ($cartItemIds) {
                return in_array($rec['menu_item']->id, $cartItemIds);
            })
            ->sortByDesc('confidence')
            ->unique('menu_item.id')
            ->values()
            ->toArray();
    }

    public function calculateSupport(array $transactions, array $itemSet): float
    {
        if (count($transactions) === 0) {
            return 0;
        }

        $count = 0;

        foreach ($transactions as $transaction) {
            if (empty(array_diff($itemSet, $transaction))) {
                $count++;
            }
        }

        return $count / count($transactions);
    }

    public function calculateConfidence(array $transactions, array $antecedent, array $consequent): float
    {
        $antecedentCount = 0;
        $unionCount = 0;
        $union = array_merge($antecedent, $consequent);

        foreach ($transactions as $transaction) {
            if (empty(array_diff($antecedent, $transaction))) {
                $antecedentCount++;
                if (empty(array_diff($union, $transaction))) {
                    $unionCount++;
                }
            }
        }

        return $antecedentCount > 0 ? $unionCount / $antecedentCount : 0;
    }

    public function calculateLift(float $confidence, float $supportConsequent): float
    {
        return $supportConsequent > 0 ? $confidence / $supportConsequent : 0;
    }

    public function cosineSimilarity(array $vectorA, array $vectorB): float
    {
        $intersection = array_intersect_key($vectorA, $vectorB);

        if (empty($intersection)) {
            return 0;
        }

        $dotProduct = 0;
        foreach ($intersection as $key => $value) {
            $dotProduct += $value * $vectorB[$key];
        }

        $magnitudeA = 0;
        foreach ($vectorA as $value) {
            $magnitudeA += $value * $value;
        }
        $magnitudeA = sqrt($magnitudeA);

        $magnitudeB = 0;
        foreach ($vectorB as $value) {
            $magnitudeB += $value * $value;
        }
        $magnitudeB = sqrt($magnitudeB);

        if ($magnitudeA == 0 || $magnitudeB == 0) {
            return 0;
        }

        return $dotProduct / ($magnitudeA * $magnitudeB);
    }

    protected function getCombinations(array $items, int $length): array
    {
        $results = [];

        if ($length === 1) {
            return array_map(fn($item) => [$item], $items);
        }

        for ($i = 0; $i < count($items); $i++) {
            $rest = array_slice($items, $i + 1);
            $combos = $this->getCombinations($rest, $length - 1);

            foreach ($combos as $combo) {
                $results[] = array_merge([$items[$i]], $combo);
            }
        }

        return $results;
    }
}
