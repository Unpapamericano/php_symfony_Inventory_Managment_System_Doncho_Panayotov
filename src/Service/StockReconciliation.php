<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Inventory;
use InvalidArgumentException;

final class StockReconciliation
{
    /** Positive variance means more units were counted than recorded. */
    public static function variance(int $productId, int $bookUnits, Inventory ...$counts): int
    {
        if ($productId < 1 || $bookUnits < 0 || !$counts) {
            throw new InvalidArgumentException('Supply a product, a nonnegative book balance and at least one shelf count.');
        }

        $observed = 0;
        $locations = [];
        foreach ($counts as $count) {
            $location = trim($count->getLocation() ?? '');
            $quantity = $count->getQuantity();
            if ($count->getProductId() !== $productId || $quantity === null || $quantity < 0 || $location === '') {
                throw new InvalidArgumentException('Each count requires the selected product, a location and nonnegative units.');
            }
            if (isset($locations[$location])) {
                throw new InvalidArgumentException('A shelf appears twice in the same count.');
            }
            $locations[$location] = true;
            $observed += $quantity;
        }

        return $observed - $bookUnits;
    }
}
