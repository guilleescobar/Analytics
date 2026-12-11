<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Analytic;
use App\Models\Category;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@tienda.test'],
            [
                'name' => 'Administrador',
                'password' => 'password',
                'is_admin' => true,
            ]
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'cliente@tienda.test'],
            [
                'name' => 'Lucía García',
                'password' => 'password',
                'is_admin' => false,
            ]
        );

        $categoriesData = [
            ['name' => 'Electrónica', 'slug' => 'electronica', 'description' => 'Dispositivos inteligentes, audio y accesorios tecnológicos.'],
            ['name' => 'Hogar y Cocina', 'slug' => 'hogar-y-cocina', 'description' => 'Artículos prácticos y de diseño para tu hogar.'],
            ['name' => 'Moda y Accesorios', 'slug' => 'moda-y-accesorios', 'description' => 'Prendas esenciales y complementos diarios.'],
            ['name' => 'Deportes', 'slug' => 'deportes', 'description' => 'Equipamiento deportivo y entrenamiento en casa.'],
            ['name' => 'Libros y Papelería', 'slug' => 'libros-y-papeleria', 'description' => 'Lecturas recomendadas y material de oficina.'],
        ];

        $categories = collect($categoriesData)->mapWithKeys(function (array $data): array {
            $category = Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            return [$data['slug'] => $category];
        });

        $productsData = [
            ['category' => 'electronica', 'name' => 'Auriculares Inalámbricos Studio', 'price' => 129.90, 'stock' => 24, 'description' => 'Cancelación activa de ruido, 35 horas de batería y sonido de alta fidelidad con carga rápida USB-C.'],
            ['category' => 'electronica', 'name' => 'Teclado Mecánico Compacto 75%', 'price' => 89.50, 'stock' => 15, 'description' => 'Switches táctiles silenciosos, retroiluminación blanca regulable y conexión Bluetooth o cable.'],
            ['category' => 'electronica', 'name' => 'Monitor Portátil Full HD 15.6"', 'price' => 179.00, 'stock' => 8, 'description' => 'Panel IPS antirreflejos ultradelgado con funda magnética y doble puerto USB-C.'],
            ['category' => 'electronica', 'name' => 'Cargador GaN 65W Multipuerto', 'price' => 39.99, 'stock' => 42, 'description' => 'Tres puertos de carga rápida simultánea para portátil, tablet y teléfono en tamaño bolsillo.'],
            ['category' => 'hogar-y-cocina', 'name' => 'Cafetera Italiana de Acero', 'price' => 34.50, 'stock' => 30, 'description' => 'Apta para inducción y gas, capacidad para 6 tazas con mango ergonómico termoaislante.'],
            ['category' => 'hogar-y-cocina', 'name' => 'Lámpara de Escritorio LED Minimal', 'price' => 45.00, 'stock' => 18, 'description' => 'Temperatura de color ajustable entre cálida y fría con control táctil y puerto USB integrado.'],
            ['category' => 'hogar-y-cocina', 'name' => 'Set de Tarros Herméticos (4 uds)', 'price' => 26.90, 'stock' => 0, 'description' => 'Vidrio borosilicato con tapa de bambú y cierre hermético de silicona para despensa.'],
            ['category' => 'moda-y-accesorios', 'name' => 'Mochila Urbana Impermeable 20L', 'price' => 64.00, 'stock' => 21, 'description' => 'Compartimento acolchado para portátil de hasta 16 pulgadas y tejido reciclado repelente al agua.'],
            ['category' => 'moda-y-accesorios', 'name' => 'Gafas de Sol Polarizadas Clásicas', 'price' => 49.90, 'stock' => 35, 'description' => 'Montura ligera de acetato con protección UV400 y estuche rígido incluido.'],
            ['category' => 'moda-y-accesorios', 'name' => 'Cartera Minimalista RFID', 'price' => 29.00, 'stock' => 50, 'description' => 'Piel sintética de alta resistencia con bloqueo RFID y capacidad para 8 tarjetas.'],
            ['category' => 'deportes', 'name' => 'Esterilla de Yoga Antideslizante 6mm', 'price' => 32.00, 'stock' => 27, 'description' => 'Material TPE ecológico de doble capa con correa de transporte incluida.'],
            ['category' => 'deportes', 'name' => 'Botella Térmica Acero Inoxidable 750ml', 'price' => 24.50, 'stock' => 60, 'description' => 'Mantiene bebidas frías 24h y calientes 12h. Libre de BPA y tapa antifugas.'],
            ['category' => 'deportes', 'name' => 'Juego de Bandas Elásticas Pro', 'price' => 19.95, 'stock' => 40, 'description' => 'Cinco niveles de resistencia progresiva para fuerza, movilidad y rehabilitación.'],
            ['category' => 'libros-y-papeleria', 'name' => 'Cuaderno Punteado Tapa Dura A5', 'price' => 16.50, 'stock' => 75, 'description' => '192 páginas de papel marfil de 120 g/m² ideal para bullet journal y bocetos.'],
            ['category' => 'libros-y-papeleria', 'name' => 'Arquitectura Limpia en Aplicaciones Web', 'price' => 38.00, 'stock' => 14, 'description' => 'Guía práctica sobre diseño modular, pruebas automatizadas y observabilidad en producción.'],
            ['category' => 'libros-y-papeleria', 'name' => 'Pluma Estilográfica Edición Estudio', 'price' => 42.00, 'stock' => 11, 'description' => 'Plumín de acero fino con convertidor recargable y cuerpo metálico equilibrado.'],
        ];

        $products = collect($productsData)->map(function (array $item) use ($categories): Product {
            $slug = Str::slug($item['name']);

            return Product::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_active' => true,
                ]
            );
        });

        if (Order::query()->count() === 0) {
            $statuses = [OrderStatus::Delivered, OrderStatus::Shipped, OrderStatus::Processing, OrderStatus::Pending];
            foreach ($statuses as $index => $status) {
                $selected = $products->slice($index * 2, 2);
                $total = $selected->sum(fn (Product $p): float => (float) $p->price);

                $order = Order::query()->create([
                    'user_id' => $customer->id,
                    'order_number' => 'ORD-DEMO-00'.($index + 1),
                    'status' => $status,
                    'total' => $total,
                    'shipping_address' => 'Calle Gran Vía '.(12 + $index * 5),
                    'shipping_city' => 'Madrid',
                    'shipping_postal_code' => '28013',
                    'notes' => 'Pedido de demostración',
                ]);

                foreach ($selected as $product) {
                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $product->price,
                        'quantity' => 1,
                        'subtotal' => $product->price,
                    ]);
                }
            }
        }

        if (Analytic::query()->count() === 0) {
            foreach ($products->take(8) as $idx => $product) {
                $views = 8 - $idx;
                for ($i = 0; $i < $views; $i++) {
                    Analytic::query()->create([
                        'key' => Analytic::KEY_PRODUCT_VIEWED,
                        'user_id' => $i % 2 === 0 ? $customer->id : null,
                        'product_id' => $product->id,
                        'metadata' => ['source' => 'catalog'],
                    ]);
                }

                if ($idx < 5) {
                    Analytic::query()->create([
                        'key' => Analytic::KEY_PRODUCT_ADDED_TO_CART,
                        'user_id' => $customer->id,
                        'product_id' => $product->id,
                        'metadata' => ['quantity' => 1],
                    ]);
                }

                if ($idx < 3) {
                    Analytic::query()->create([
                        'key' => Analytic::KEY_CHECKOUT_STARTED,
                        'user_id' => $customer->id,
                        'product_id' => $product->id,
                    ]);
                    Analytic::query()->create([
                        'key' => Analytic::KEY_PRODUCT_PURCHASED,
                        'user_id' => $customer->id,
                        'product_id' => $product->id,
                        'metadata' => ['quantity' => 1, 'unit_price' => (float) $product->price],
                    ]);
                }
            }

            Analytic::query()->create([
                'key' => Analytic::KEY_CATALOG_SEARCH,
                'user_id' => $customer->id,
                'metadata' => ['query' => 'auriculares', 'results_count' => 1],
            ]);
            Analytic::query()->create([
                'key' => Analytic::KEY_USER_REGISTERED,
                'user_id' => $customer->id,
            ]);
            Analytic::query()->create([
                'key' => Analytic::KEY_ORDER_COMPLETED,
                'user_id' => $customer->id,
                'order_id' => Order::query()->first()?->id,
            ]);
        }

        if (ExceptionRecord::query()->count() === 0) {
            ExceptionRecord::query()->create([
                'user_id' => $customer->id,
                'exception_class' => 'RuntimeException',
                'message' => 'Stock insuficiente al intentar añadir 100 unidades de Monitor Portátil.',
                'code' => '422',
                'file' => 'app/Http/Controllers/CartController.php',
                'line' => 42,
                'trace' => "#0 CartController->store()\n#1 Router->dispatch()",
                'url' => '/cart/items',
                'method' => 'POST',
                'context' => ['product_id' => $products->get(2)?->id],
            ]);
        }
    }
}
