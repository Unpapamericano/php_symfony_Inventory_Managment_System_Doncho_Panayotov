<?php

declare(strict_types=1);

use App\Entity\Inventory;
use App\Entity\Order;
use App\Entity\Product;

require __DIR__ . '/../src/Entity/Product.php';
require __DIR__ . '/../src/Entity/Inventory.php';
require __DIR__ . '/../src/Entity/Order.php';

function expectValue($expected, $actual, string $field): void
{
    if ($expected !== $actual) {
        throw new RuntimeException("Unexpected value for " . $field);
    }
}

$product = (new Product())->setName('Sample carton')->setPrice(12.50)->setStock(18);
$stock = (new Inventory())->setProductId(1)->setQuantity(18)->setLocation('Shelf A');
$order = (new Order())->setProductId(1)->setCustomerId(2)->setQuantity(3)->setStatus('draft');

expectValue('Sample carton', $product->getName(), 'product name');
expectValue(12.50, $product->getPrice(), 'unit price');
expectValue(18, $product->getStock(), 'stock');
expectValue(1, $stock->getProductId(), 'stock product');
expectValue(18, $stock->getQuantity(), 'shelf quantity');
expectValue('Shelf A', $stock->getLocation(), 'location');
expectValue(1, $order->getProductId(), 'order product');
expectValue(2, $order->getCustomerId(), 'customer');
expectValue(3, $order->getQuantity(), 'order quantity');
expectValue('draft', $order->getStatus(), 'order status');
echo "Product, inventory and order checks passed.\n";
