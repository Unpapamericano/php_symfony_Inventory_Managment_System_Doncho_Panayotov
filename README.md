# PHP inventory domain model for Symfony

How do a product, a stock record and an order relate in an inventory system? This PHP example models those three records and exercises them with fictional data. It is the first source release of Doncho Panayotov's Symfony inventory project.

| Entity | Data represented | Source |
| --- | --- | --- |
| Product | Name, unit price and stock count | [Product.php](src/Entity/Product.php) |
| Inventory | Product reference, quantity and storage location | [Inventory.php](src/Entity/Inventory.php) |
| Order | Product and customer references, quantity and order status | [Order.php](src/Entity/Order.php) |

## Run the example

With PHP CLI installed, run the following command from the repository root.

```sh
php tests/domain_smoke.php
```

The example creates a fictional product, assigns stock to a shelf and creates an order. It checks each value in memory and exits with a failure if an expectation changes. Updating an order does not automatically decrement inventory in this version.

## Integration scope

The entity annotations describe a possible Doctrine mapping. This release covers the PHP objects. Persistence, database migrations, authenticated routes and transaction handling are future integration work. Price is represented as a float in the PHP interface. A financial application would need an explicit currency and rounding policy.

[Engineering portfolio](https://github.com/Unpapamericano/engineering-portfolio)

## Reconcile a shelf count

A warehouse analyst has a book balance of 20 units. Two shelves contain 11 and 7 units. The [reconciliation service](src/Service/StockReconciliation.php) returns `-2`, the observed quantity minus the book balance. It requires a count for one product and rejects duplicate shelf locations. A shelf counted at zero is valid. An absent count is incomplete evidence.

Run `php tests/reconciliation.php` to repeat the example and the negative cases. The function only reports differences. A stock adjustment would require a separately authorized transaction. This pattern also applies to ETL reconciliation before publishing an inventory report. [PHP type declarations](https://www.php.net/manual/en/language.types.declarations.php)
