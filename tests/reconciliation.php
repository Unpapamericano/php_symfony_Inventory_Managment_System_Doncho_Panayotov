<?php

declare(strict_types=1);

use App\Entity\Inventory;
use App\Service\StockReconciliation;

require __DIR__ . '/../src/Entity/Inventory.php';
require __DIR__ . '/../src/Service/StockReconciliation.php';

function shelf(string $location, int $quantity, int $product = 1): Inventory
{
    return (new Inventory())->setLocation($location)->setProductId($product)->setQuantity($quantity);
}

foreach ([18 => 0, 20 => -2, 15 => 3] as $balance => $expected) {
    $variance = StockReconciliation::variance(1, $balance, shelf('A', 11), shelf('B', 7));
    if ($variance !== $expected) {
        throw new RuntimeException("Unexpected variance for book balance $balance");
    }
}
foreach ([[], [shelf('A', 2), shelf(' A ', 3)], [shelf('B', 1, 2)], [shelf('B', -1)], [shelf('', 0)]] as $invalid) {
    try {
        StockReconciliation::variance(1, 0, ...$invalid);
    } catch (InvalidArgumentException $expected) {
        continue;
    }
    throw new RuntimeException('An invalid count was accepted.');
}
echo "Three variance cases and five invalid count cases passed.\n";
