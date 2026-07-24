# Basha App — scaffold

## Laravel (`/laravel`)

Run migrations in order (they're timestamped, so `php artisan migrate` handles it):

1. `branches` — multi-branch support from day one
2. `users` +role/branch/pin_code — server/kitchen/cashier/admin roles, PIN for quick tablet login
3. `categories`, `quality_grades` — Beef/Lamb/... and Premium/Regular/Economy
4. `products` — type: raw / prepared / menu; unit_type: kg / piece / plate / bundle
5. `product_prices` — price per (product, quality_grade) pair — grades priced independently, not by multiplier
6. `orders` — order_number, status pipeline, estimated vs final total
7. `order_items` — target_qty vs actual_qty, station (butcher/kitchen), item_status
8. `weight_confirmations` — audit trail every time a butcher confirms a weight, with variance %
9. `payments` — method, amount, reference (Telebirr/CBE transaction ref)

`app/Events/OrderPlaced.php` and `OrderStatusChanged.php` show the broadcast shape —
add `WeightConfirmed` and `PaymentReceived` the same way as you build out the controllers.

`routes/channels.php` scopes every channel by role + branch, so a kitchen tablet
can never accidentally listen to another branch's orders.

Install Reverb next: `php artisan install:broadcasting` then `php artisan reverb:start`.

## Flutter (`/flutter`)

One codebase, three flavors — `main_server.dart`, `main_kitchen.dart`, `main_cashier.dart`.
Each sets `FlavorConfig` before `runApp()` so shared widgets can branch on role/device
without duplicating the whole app.

- `core/api/api_client.dart` — one Dio wrapper, all three flavors use the same instance shape
- `core/websocket/socket_service.dart` — reconnect-on-drop stub; swap in `laravel_echo` +
  `pusher_channels_flutter` for the real Reverb connection
- `core/models/order.dart` — shared Order/OrderItem models
- `features/server|kitchen|cashier/screens/` — the three role UIs from the earlier mockup

## Next steps

1. `php artisan migrate` on a fresh Laravel 11 app, then build the Order/Product Eloquent models + controllers
2. Wire `ApiClient` + `SocketService` into Riverpod providers per flavor
3. Add Hive-based offline queue to the server flavor for spotty-wifi order submission
4. Add the `claimed_by` nullable column to `order_items` later if you move to per-staff kitchen tablets
