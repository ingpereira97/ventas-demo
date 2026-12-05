<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cobro;
use App\Models\EgresoCaja;
use App\Models\Producto;
use Carbon\Carbon;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // IMPORTANTE: Asegúrate de agregar (Request $request) dentro de los paréntesis
    public function index(Request $request)
    {
        $hoy = Carbon::today();
        $mesActual = Carbon::now()->month;
        $anioActual = Carbon::now()->year;

        // Leemos el rango de la URL. Si no hay nada, por defecto será 7
        $rango = $request->get('rango', 7); 

        // ==========================================
        // 1. KPIs (Tarjetas de arriba) - QUEDA IGUAL
        // ==========================================
        $recaudadoHoy = Cobro::whereDate('created_at', $hoy)->sum('monto_aplicado');
        $recaudadoMes = Cobro::whereMonth('created_at', $mesActual)
                             ->whereYear('created_at', $anioActual)
                             ->sum('monto_aplicado');
        $gastosMes = EgresoCaja::whereMonth('created_at', $mesActual)
                               ->whereYear('created_at', $anioActual)
                               ->sum('monto');
        $alertasStock = Producto::where('stock', '<=', 5)->count(); 

        // ==========================================
        // 2. DATOS PARA EL GRÁFICO DE LÍNEAS (AHORA DINÁMICO)
        // ==========================================
        $fechasSemana = collect();
        $ingresosSemana = collect();

        // En lugar de '6', usamos '$rango - 1' para ir hacia atrás los días que elijamos
        for ($i = $rango - 1; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i);
            $fechasSemana->push($fecha->format('d/m')); 
            
            $totalDia = Cobro::whereDate('created_at', $fecha)->sum('monto_aplicado');
            $ingresosSemana->push($totalDia);
        }

        // ==========================================
        // 3. DATOS PARA EL GRÁFICO DE TORTA - QUEDA IGUAL
        // ==========================================
        $metodosPago = Cobro::select('metodo_pago', 
            DB::raw('SUM(monto_aplicado) as total'))
            ->whereMonth('created_at', $mesActual)
            ->whereYear('created_at', $anioActual)
            ->groupBy('metodo_pago')
            ->get();

        $nombresMetodos = $metodosPago->pluck('metodo_pago')->map(function($item) { 
            return ucfirst($item); 
        });
        $totalesMetodos = $metodosPago->pluck('total');

        // ==========================================
        // 4. TABLAS INFERIORES - QUEDA IGUAL
        // ==========================================
        $ultimasVentas = Venta::with('cliente')->orderBy('created_at', 'desc')->take(5)->get();
        $productosBajoStock = Producto::where('stock', '<=', 5)->orderBy('stock', 'asc')->take(5)->get();

        // IMPORTANTE: Agregamos '$rango' al compact para enviarlo a la vista
        return view('home', compact(
            'recaudadoHoy', 'recaudadoMes', 'gastosMes', 'alertasStock',
            'fechasSemana', 'ingresosSemana', 'nombresMetodos', 'totalesMetodos',
            'ultimasVentas', 'productosBajoStock', 'rango'
        ));
    }

    // 🔥 FUNCIÓN PARA AJAX
    public function chartData(Request $request)
    {
        $rango = $request->get('rango', 7);
        $fechasSemana = collect();
        $ingresosSemana = collect();

        for ($i = $rango - 1; $i >= 0; $i--) {
            $fecha = \Carbon\Carbon::today()->subDays($i);
            $fechasSemana->push($fecha->format('d/m')); 
            
            $totalDia = \App\Models\Cobro::whereDate('created_at', $fecha)->sum('monto_aplicado');
            $ingresosSemana->push($totalDia);
        }

        // Devolvemos los datos crudos en formato JSON
        return response()->json([
            'fechas' => $fechasSemana,
            'ingresos' => $ingresosSemana
        ]);
    }
}