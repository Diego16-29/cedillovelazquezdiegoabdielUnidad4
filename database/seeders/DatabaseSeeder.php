<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\InventarioMovimiento;
use App\Models\Producto;
use App\Models\Role;
use App\Models\User;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $rolAdmin = Role::updateOrCreate(
            ['slug' => Role::SLUG_ADMIN],
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Control total de usuarios, configuración, catálogo, inventario, ventas y reportes.',
            ]
        );

        $rolEmpleado = Role::updateOrCreate(
            ['slug' => Role::SLUG_EMPLEADO],
            [
                'nombre' => 'Empleado',
                'descripcion' => 'Operación diaria de clientes, catálogo de productos, inventario, ventas y consulta de reportes.',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@sige.com'],
            [
                'role_id' => $rolAdmin->id,
                'name' => 'Diego Abdiel Cedillo Velázquez',
                'telefono' => '5512345678',
                'activo' => true,
                'password' => Hash::make('Admin1234*'),
                'email_verified_at' => now(),
            ]
        );

        $empleadoVentas = User::updateOrCreate(
            ['email' => 'empleado@sige.com'],
            [
                'role_id' => $rolEmpleado->id,
                'name' => 'Laura Sofía Méndez',
                'telefono' => '5587654321',
                'activo' => true,
                'password' => Hash::make('Empleado1234*'),
                'email_verified_at' => now(),
            ]
        );

        $empleadoAlmacen = User::updateOrCreate(
            ['email' => 'almacen@sige.com'],
            [
                'role_id' => $rolEmpleado->id,
                'name' => 'Carlos Eduardo Ramírez',
                'telefono' => '5544332211',
                'activo' => true,
                'password' => Hash::make('Empleado1234*'),
                'email_verified_at' => now(),
            ]
        );

        $categoriasData = [
            ['nombre' => 'Cómputo y Laptops', 'descripcion' => 'Equipos portátiles, estaciones de trabajo y desktops empresariales.'],
            ['nombre' => 'Monitores y Periféricos', 'descripcion' => 'Monitores profesionales, teclados mecánicos, ratones y docks USB-C.'],
            ['nombre' => 'Redes y Conectividad', 'descripcion' => 'Switches administrables, routers empresariales y puntos de acceso Wi-Fi 6.'],
            ['nombre' => 'Almacenamiento y Servidores', 'descripcion' => 'Unidades SSD NVMe, discos NAS y servidores en torre o rack.'],
            ['nombre' => 'Mobiliario y Ergonomía', 'descripcion' => 'Sillas ergonómicas, soportes de monitor y escritorios elevables.'],
        ];

        $categorias = [];
        foreach ($categoriasData as $cat) {
            $categorias[$cat['nombre']] = Categoria::updateOrCreate(
                ['nombre' => $cat['nombre']],
                ['descripcion' => $cat['descripcion'], 'activo' => true]
            );
        }

        $productosData = [
            [
                'categoria' => 'Cómputo y Laptops',
                'sku' => 'LAP-PRO-001',
                'nombre' => 'Laptop Empresarial ThinkBook 14 Gen 6',
                'descripcion' => 'Procesador Intel Core i7, 16GB RAM DDR5, 512GB SSD NVMe, Pantalla 14" FHD IPS.',
                'precio_compra' => 14500.00,
                'precio_venta' => 18990.00,
                'existencias' => 15,
                'stock_minimo' => 5,
            ],
            [
                'categoria' => 'Cómputo y Laptops',
                'sku' => 'LAP-ULT-002',
                'nombre' => 'Ultrabook Dell Latitude 5440',
                'descripcion' => 'Intel Core i5 vPro, 16GB RAM, 512GB SSD, Windows 11 Pro.',
                'precio_compra' => 16200.00,
                'precio_venta' => 21450.00,
                'existencias' => 3,
                'stock_minimo' => 5,
            ],
            [
                'categoria' => 'Monitores y Periféricos',
                'sku' => 'MON-4K-003',
                'nombre' => 'Monitor UltraSharp 27" 4K USB-C Hub',
                'descripcion' => 'Panel IPS UHD 3840x2160, 99% sRGB, carga USB-C de 90W.',
                'precio_compra' => 7800.00,
                'precio_venta' => 10490.00,
                'existencias' => 22,
                'stock_minimo' => 6,
            ],
            [
                'categoria' => 'Monitores y Periféricos',
                'sku' => 'PER-MX-004',
                'nombre' => 'Kit Teclado y Mouse Inalámbrico MX Pro',
                'descripcion' => 'Combo inalámbrico recargable Bluetooth / Logi Bolt con retroiluminación inteligente.',
                'precio_compra' => 2400.00,
                'precio_venta' => 3490.00,
                'existencias' => 4,
                'stock_minimo' => 8,
            ],
            [
                'categoria' => 'Redes y Conectividad',
                'sku' => 'RED-SW-005',
                'nombre' => 'Switch Gigabit PoE+ Administrable 24 Puertos',
                'descripcion' => 'Switch L2+ con 24 puertos Gigabit PoE+ (250W) y 4 ranuras SFP.',
                'precio_compra' => 4900.00,
                'precio_venta' => 6850.00,
                'existencias' => 12,
                'stock_minimo' => 4,
            ],
            [
                'categoria' => 'Redes y Conectividad',
                'sku' => 'RED-AP-006',
                'nombre' => 'Access Point Empresarial Wi-Fi 6 Dual Band',
                'descripcion' => 'Punto de acceso AX3000 con soporte Mesh, VLAN y alimentación PoE.',
                'precio_compra' => 2100.00,
                'precio_venta' => 2990.00,
                'existencias' => 2,
                'stock_minimo' => 6,
            ],
            [
                'categoria' => 'Almacenamiento y Servidores',
                'sku' => 'ALM-SSD-007',
                'nombre' => 'Unidad SSD NVMe PCIe 4.0 2TB',
                'descripcion' => 'Velocidad de lectura de hasta 7300 MB/s con disipador térmico.',
                'precio_compra' => 2350.00,
                'precio_venta' => 3290.00,
                'existencias' => 30,
                'stock_minimo' => 10,
            ],
            [
                'categoria' => 'Mobiliario y Ergonomía',
                'sku' => 'MOB-SIL-008',
                'nombre' => 'Silla Ejecutiva Ergonómica Mesh Soporte Lumbar',
                'descripcion' => 'Respaldo de malla transpirable, descansabrazos 4D y pistón clase 4.',
                'precio_compra' => 3600.00,
                'precio_venta' => 5250.00,
                'existencias' => 9,
                'stock_minimo' => 4,
            ],
        ];

        $productos = [];
        foreach ($productosData as $item) {
            $producto = Producto::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'categoria_id' => $categorias[$item['categoria']]->id,
                    'nombre' => $item['nombre'],
                    'descripcion' => $item['descripcion'],
                    'precio_compra' => $item['precio_compra'],
                    'precio_venta' => $item['precio_venta'],
                    'existencias' => $item['existencias'],
                    'stock_minimo' => $item['stock_minimo'],
                    'activo' => true,
                ]
            );
            $productos[$item['sku']] = $producto;

            if ($producto->movimientosInventario()->count() === 0) {
                InventarioMovimiento::create([
                    'producto_id' => $producto->id,
                    'user_id' => $empleadoAlmacen->id,
                    'tipo_movimiento' => InventarioMovimiento::TIPO_ENTRADA,
                    'cantidad' => $item['existencias'],
                    'existencia_anterior' => 0,
                    'existencia_nueva' => $item['existencias'],
                    'motivo' => 'Carga de inventario inicial de apertura',
                    'fecha' => now()->subDays(15),
                ]);
            }
        }

        $clientesData = [
            [
                'nombre' => 'Alejandro',
                'apellidos' => 'Torres Villaseñor',
                'email' => 'alejandro.torres@grupovanguardia.mx',
                'telefono' => '5531204981',
                'direccion' => 'Av. Paseo de la Reforma 412, Piso 8, Cuauhtémoc, CDMX',
                'fecha_registro' => now()->subDays(45)->format('Y-m-d'),
            ],
            [
                'nombre' => 'Mariana',
                'apellidos' => 'Gómez Santillán',
                'email' => 'mgomez@innovasolutions.com.mx',
                'telefono' => '3319827364',
                'direccion' => 'Av. Vallarta 2440, Col. Arcos Vallarta, Guadalajara, Jal.',
                'fecha_registro' => now()->subDays(32)->format('Y-m-d'),
            ],
            [
                'nombre' => 'Roberto Carlos',
                'apellidos' => 'Herrera Domínguez',
                'email' => 'rherrera@logisticadelnorte.mx',
                'telefono' => '8183920192',
                'direccion' => 'Calz. del Valle 350, San Pedro Garza García, N.L.',
                'fecha_registro' => now()->subDays(20)->format('Y-m-d'),
            ],
            [
                'nombre' => 'Fernanda',
                'apellidos' => 'Castillo Mondragón',
                'email' => 'fcastillo@consultoriafractal.mx',
                'telefono' => '5578123904',
                'direccion' => 'Av. Insurgentes Sur 1602, Crédito Constructor, CDMX',
                'fecha_registro' => now()->subDays(10)->format('Y-m-d'),
            ],
            [
                'nombre' => 'Jorge Luis',
                'apellidos' => 'Navarro Beltrán',
                'email' => 'jnavarro@arquitecturaydiseno.mx',
                'telefono' => '2224567890',
                'direccion' => 'Blvd. Atlixcáyotl 1499, Reserva Territorial Atlixcáyotl, Puebla',
                'fecha_registro' => now()->subDays(4)->format('Y-m-d'),
            ],
        ];

        $clientes = [];
        foreach ($clientesData as $cli) {
            $clientes[] = Cliente::updateOrCreate(
                ['email' => $cli['email']],
                array_merge($cli, ['activo' => true])
            );
        }

        if (Venta::count() === 0) {
            $ventasDemo = [
                [
                    'folio' => 'VTA-202611-0001',
                    'cliente' => $clientes[0],
                    'usuario' => $admin,
                    'metodo_pago' => 'transferencia',
                    'fecha_venta' => now()->subDays(6),
                    'notas' => 'Equipamiento de sala de juntas y dirección.',
                    'items' => [
                        ['producto' => $productos['LAP-PRO-001'], 'cantidad' => 2],
                        ['producto' => $productos['MON-4K-003'], 'cantidad' => 2],
                    ],
                ],
                [
                    'folio' => 'VTA-202611-0002',
                    'cliente' => $clientes[1],
                    'usuario' => $empleadoVentas,
                    'metodo_pago' => 'tarjeta',
                    'fecha_venta' => now()->subDays(3),
                    'notas' => 'Renovación de infraestructura de red.',
                    'items' => [
                        ['producto' => $productos['RED-SW-005'], 'cantidad' => 1],
                        ['producto' => $productos['RED-AP-006'], 'cantidad' => 3],
                    ],
                ],
                [
                    'folio' => 'VTA-202611-0003',
                    'cliente' => $clientes[2],
                    'usuario' => $empleadoVentas,
                    'metodo_pago' => 'transferencia',
                    'fecha_venta' => now()->subDay(),
                    'notas' => 'Actualización de estaciones de trabajo.',
                    'items' => [
                        ['producto' => $productos['ALM-SSD-007'], 'cantidad' => 4],
                        ['producto' => $productos['PER-MX-004'], 'cantidad' => 3],
                    ],
                ],
                [
                    'folio' => 'VTA-202611-0004',
                    'cliente' => $clientes[3],
                    'usuario' => $admin,
                    'metodo_pago' => 'efectivo',
                    'fecha_venta' => now()->subHours(2),
                    'notas' => 'Venta de mostrador entregada hoy.',
                    'items' => [
                        ['producto' => $productos['MOB-SIL-008'], 'cantidad' => 2],
                        ['producto' => $productos['MON-4K-003'], 'cantidad' => 1],
                    ],
                ],
            ];

            foreach ($ventasDemo as $vData) {
                $subtotal = 0;
                foreach ($vData['items'] as $item) {
                    $subtotal += $item['producto']->precio_venta * $item['cantidad'];
                }
                $impuestos = round($subtotal * 0.16, 2);
                $total = round($subtotal + $impuestos, 2);

                $venta = Venta::create([
                    'folio' => $vData['folio'],
                    'cliente_id' => $vData['cliente']->id,
                    'user_id' => $vData['usuario']->id,
                    'subtotal' => $subtotal,
                    'impuestos' => $impuestos,
                    'total' => $total,
                    'metodo_pago' => $vData['metodo_pago'],
                    'estado' => 'completada',
                    'notas' => $vData['notas'],
                    'fecha_venta' => $vData['fecha_venta'],
                ]);

                foreach ($vData['items'] as $item) {
                    $prod = $item['producto'];
                    $cant = $item['cantidad'];
                    VentaDetalle::create([
                        'venta_id' => $venta->id,
                        'producto_id' => $prod->id,
                        'cantidad' => $cant,
                        'precio_unitario' => $prod->precio_venta,
                        'subtotal' => round($prod->precio_venta * $cant, 2),
                    ]);
                }
            }
        }
    }
}
