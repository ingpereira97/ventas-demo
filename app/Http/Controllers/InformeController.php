<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Caja;
use App\Models\Cobro;
use App\Models\EgresoCaja;
use App\Models\Cliente;





class InformeController extends Controller
{
    public function index()
    {
        return view('informes.index');
    }

public function compras(Request $request)
    {
        $desde = $request->desde;
        $hasta = $request->hasta;

        $compras = Compra::when($desde, function ($query) use ($desde) {
                $query->whereDate('created_at', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('created_at', '<=', $hasta);
            })
            ->with('proveedor')
            ->get();

        // Total general de todas las compras
        $total = $compras->sum('total');

        // Desglose inteligente (ignorando mayúsculas y errores de tipeo)
        $totalEfectivo = $compras->filter(function ($compra) {
            return strtolower($compra->metodo_pago) === 'efectivo';
        })->sum('total');

        $totalTransferencia = $compras->filter(function ($compra) {
            $metodo = strtolower($compra->metodo_pago);
            return in_array($metodo, ['transferencia', 'trasnferencia', 'tarjeta']);
        })->sum('total');

        $totalCredito = $compras->filter(function ($compra) {
            return strtolower($compra->metodo_pago) === 'credito';
        })->sum('total');

        return view('informes.compras', compact(
            'compras', 'desde', 'hasta', 'total', 
            'totalEfectivo', 'totalTransferencia', 'totalCredito'
        ));
    }

    public function ventas(Request $request)
    {
        $desde = $request->desde;
        $hasta = $request->hasta;

        $ventas = Venta::when($desde, function ($query) use ($desde) {
                $query->whereDate('created_at', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('created_at', '<=', $hasta);
            })
            ->with('cliente', 'productos', 'cobros') // relaciones de venta
            ->get();

         // 🔥 TOTALES POR ESTADO
        $totalPagadas = $ventas->where('estado', 'pagado')->sum('total');
        $totalPendientes = $ventas->where('estado', 'pendiente')->sum('total');
        $totalAnuladas = $ventas->where('estado', 'anulada')->sum('total');

        // 🔥 TOTAL GENERAL
        $total = $ventas->sum('total');

        return view('informes.ventas', compact(
            'ventas',
            'desde',
            'hasta',
            'total',
            'totalPagadas',
            'totalPendientes',
            'totalAnuladas'
        ));
    }
    
 // Informe de Productos
    public function productos()
    {
        $productos = Producto::all(); // Trae todos los productos
        return view('informes.productos', compact('productos'));
    }


    // Informe de Caja
    public function caja(Request $request)
    {
        $desde = $request->desde;
        $hasta = $request->hasta;

        // COBROS (dinero real)
        $cobros = Cobro::whereHas('venta', function ($q) {
            $q->where('estado', '!=', 'anulada'); 
        })
        ->when($desde, function ($query) use ($desde) {
            $query->whereDate('created_at', '>=', $desde);
        })
        ->when($hasta, function ($query) use ($hasta) {
            $query->whereDate('created_at', '<=', $hasta);
        })
        ->with('venta.cliente')
        ->get();

       // EGRESOS (Solo gastos manuales)
        $egresos = EgresoCaja::when($desde, function ($query) use ($desde) {
                $query->whereDate('created_at', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('created_at', '<=', $hasta);
            })
            // 🔥 EVITAR DUPLICADOS: Ignorar egresos generados automáticamente por compras
            ->where('descripcion', 'NOT LIKE', 'Compra de productos - Compra #%')
            ->where('descripcion', 'NOT LIKE', 'Compra según Fact.%')
            ->get();

        // COMPRAS
        $compras = Compra::when($desde, function ($query) use ($desde) {
                $query->whereDate('created_at', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('created_at', '<=', $hasta);
            })
            ->with('proveedor')
            ->get();

       // --- TOTALES GENERALES ---
        $totalVentas = $cobros->sum('monto_aplicado');       
        $totalEgresos = $egresos->sum('monto');
        $totalCompras = $compras->sum('total');
        
        $balance = $totalVentas - ($totalEgresos + $totalCompras);

        // --- DESGLOSE DE COBROS (IGNORANDO MAYÚSCULAS Y ERRORES DE TIPEO) ---
        
        $cobrosEfectivo = $cobros->filter(function ($cobro) {
            // strtolower convierte "Efectivo" a "efectivo"
            return strtolower($cobro->metodo_pago) === 'efectivo';
        })->sum('monto_aplicado');

        $cobrosBanco = $cobros->filter(function ($cobro) {
            $metodo = strtolower($cobro->metodo_pago);
            // Buscamos ambas formas por si se guardó como "Trasnferencia" o "Transferencia"
            return in_array($metodo, ['transferencia', 'trasnferencia', 'tarjeta']);
        })->sum('monto_aplicado');


        // --- DESGLOSE DE COMPRAS ---
        
        $comprasEfectivo = $compras->filter(function ($compra) {
            return strtolower($compra->metodo_pago) === 'efectivo';
        })->sum('total');

        $comprasBanco = $compras->filter(function ($compra) {
            $metodo = strtolower($compra->metodo_pago);
            return in_array($metodo, ['transferencia', 'trasnferencia', 'tarjeta', 'credito']);
        })->sum('total');


        // 🔥 EFECTIVO REAL EN CAJA (Lo que debe haber en la gaveta)
        // (Cobros en efectivo) - (Egresos de caja + Compras en Efectivo)
        $efectivoEnCaja = $cobrosEfectivo - ($totalEgresos + $comprasEfectivo);

        return view('informes.caja', compact(
            'cobros',
            'egresos',
            'compras',
            'desde',
            'hasta',
            'totalVentas',
            'totalEgresos',
            'totalCompras',
            'balance',
            'cobrosEfectivo',
            'cobrosBanco',
            'comprasEfectivo',
            'comprasBanco',
            'efectivoEnCaja'
        ));
    }

    


    public function clientes(Request $request)
    {
        $buscar = $request->buscar;

        $clientes = Cliente::with('ventas')
            ->when($buscar, function($q) use ($buscar) {
                $q->where('nombre', 'like', "%$buscar%");
            })
            ->get();

        foreach ($clientes as $cliente) {
            $cliente->deuda = $cliente->ventas
                ->where('estado', 'pendiente')
                ->sum('saldo');
        }

        return view('informes.clientes', compact('clientes', 'buscar'));
    }

    public function masVendidos(Request $request)
    {
        $desde = $request->desde;
        $hasta = $request->hasta;

        // 1. Traer las ventas válidas (no anuladas) con sus productos
        $ventas = Venta::where('estado', '!=', 'anulada')
            ->when($desde, function ($query) use ($desde) {
                $query->whereDate('created_at', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('created_at', '<=', $hasta);
            })
            ->with('productos') 
            ->get();

        // 2. Agrupar y sumar las cantidades de cada producto
        $productosVendidos = collect();

        foreach ($ventas as $venta) {
            foreach ($venta->productos as $producto) {
                
                // Nota: Asegúrate de que 'cantidad' y 'subtotal' sean los nombres correctos en tu tabla pivot.
                $cantidad = $producto->pivot->cantidad ?? 1;
                $subtotal = $producto->pivot->subtotal ?? ($cantidad * $producto->precio);

                if ($productosVendidos->has($producto->id)) {
                    // Si ya existe, sumamos la cantidad y el total
                    $item = $productosVendidos->get($producto->id);
                    $item['cantidad'] += $cantidad;
                    $item['total'] += $subtotal;
                    $productosVendidos->put($producto->id, $item);
                } else {
                    // Si no existe, lo agregamos a la lista
                    $productosVendidos->put($producto->id, [
                        'id' => $producto->id,
                        'nombre' => $producto->nombre,
                        'tipo' => $producto->tipo ?? 'unidad', // Para saber si es peso o unidad
                        'cantidad' => $cantidad,
                        'total' => $subtotal,
                    ]);
                }
            }
        }

        // 3. Ordenar de mayor a menor según la cantidad vendida
        $ranking = $productosVendidos->sortByDesc('cantidad')->values();

        return view('informes.mas_vendidos', compact('ranking', 'desde', 'hasta'));
    }

    public function cobros(Request $request)
    {
        $desde = $request->desde;
        $hasta = $request->hasta;

        // Traemos todos los cobros (cuyas ventas no estén anuladas) filtrados por fecha
        $cobros = \App\Models\Cobro::whereHas('venta', function ($query) {
                $query->where('estado', '!=', 'anulada');
            })
            ->when($desde, function ($query) use ($desde) {
                $query->whereDate('created_at', '>=', $desde);
            })
            ->when($hasta, function ($query) use ($hasta) {
                $query->whereDate('created_at', '<=', $hasta);
            })
            ->with('venta.cliente')
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculamos los totales iniciales
        $totalGeneral = $cobros->sum('monto_aplicado');
        
        $totalEfectivo = $cobros->filter(function ($cobro) {
            return strtolower($cobro->metodo_pago) === 'efectivo';
        })->sum('monto_aplicado');

        $totalBanco = $cobros->filter(function ($cobro) {
            return strtolower($cobro->metodo_pago) !== 'efectivo'; // Todo lo que no sea efectivo (Transferencia, Tarjeta, etc)
        })->sum('monto_aplicado');

        return view('informes.cobros', compact(
            'cobros', 'desde', 'hasta', 'totalGeneral', 'totalEfectivo', 'totalBanco'
        ));
    }

    public function delivery(Request $request)
    {
        $filtroTipo = $request->get('tipo', 'rango'); // 'dia', 'mes', 'rango'
        $fechaDia = $request->get('fecha', \Carbon\Carbon::today()->format('Y-m-d'));
        $mes = $request->get('mes', \Carbon\Carbon::now()->format('Y-m'));
        $desde = $request->get('desde');
        $hasta = $request->get('hasta');

        $query = \App\Models\Venta::with('cliente')
            ->where('costo_delivery', '>', 0);

        if ($filtroTipo === 'dia' && $fechaDia) {
            $query->whereDate('created_at', $fechaDia);
        } elseif ($filtroTipo === 'mes' && $mes) {
            [$anio, $mesNum] = explode('-', $mes);
            $query->whereYear('created_at', $anio)
                ->whereMonth('created_at', $mesNum);
        } else {
            if ($desde) {
                $query->whereDate('created_at', '>=', $desde);
            }
            if ($hasta) {
                $query->whereDate('created_at', '<=', $hasta);
            }
        }

        $entregas = $query->orderBy('created_at', 'desc')->get();

        $totalDelivery = $entregas->sum('costo_delivery');
        $totalVentasConDelivery = $entregas->sum('total');
        $totalSinDelivery = max(0, $totalVentasConDelivery - $totalDelivery);
        $cantidadEntregas = $entregas->count();
        $promedioDelivery = $cantidadEntregas > 0 ? round($totalDelivery / $cantidadEntregas) : 0;

        return view('informes.delivery', compact(
            'entregas',
            'totalDelivery',
            'totalVentasConDelivery',
            'totalSinDelivery',
            'cantidadEntregas',
            'promedioDelivery',
            'filtroTipo',
            'fechaDia',
            'mes',
            'desde',
            'hasta'
        ));
    }
}
