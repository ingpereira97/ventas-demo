<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\EgresoCaja;
use App\Models\Venta;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Cobro;

class CajaController extends Controller
{
    public function index()
    {
        $caja = Caja::where('user_id', auth()->id())
                    ->where('estado', 'abierta')
                    ->first();

        $ultimaCaja = Caja::where('user_id', auth()->id())
                    ->where('estado', 'cerrada')
                    ->latest('fecha_cierre')
                    ->first();

        $totalVentas = 0;
        $totalEfectivo = 0;
        $totalEgresos = 0;
        $totalCompras = 0;
        $saldoActual = 0;

        if ($caja) {
            // Traemos todos los cobros de esta caja
           // 🔥 SOLUCIÓN: Buscamos el dinero que entró desde que se abrió esta caja, sin importar la fecha de la venta
            $cobros = Cobro::whereHas('venta', function ($q) {
                $q->where('estado', '!=', 'anulada');
            })
            ->where('created_at', '>=', $caja->fecha_apertura)
            ->get();
;
            // Total general (Efectivo + Transferencias)
            $totalVentas = $cobros->sum('monto_aplicado');

            // 🔥 FILTRO INTELIGENTE: Solo sumamos lo pagado en Efectivo
            $totalEfectivo = $cobros->filter(function ($cobro) {
                return strtolower($cobro->metodo_pago) === 'efectivo';
            })->sum('monto_aplicado');

            $totalEgresos = $caja->egresos()->sum('monto');

            $totalCompras = $caja->egresos()
                ->where('descripcion', 'like', 'Compra%')
                ->sum('monto');

            // 🔥 El saldo actual solo toma en cuenta el EFECTIVO
            $saldoActual = $caja->monto_inicial + $totalEfectivo - $totalEgresos;
        }

        return view('caja.index', compact(
            'caja',
            'ultimaCaja',
            'totalVentas',
            'totalEfectivo',
            'totalEgresos',
            'totalCompras',
            'saldoActual'
        ));
    }

    public function abrir(Request $request)
    {
        $request->validate([
            'monto_inicial' => 'required|numeric|min:0'
        ]);

        $existe = Caja::where('user_id', auth()->id())
                    ->where('estado', 'abierta')
                    ->exists();

        if ($existe) {
            return back()->with('error', 'Ya tienes una caja abierta.');
        }

        Caja::create([
            'user_id' => auth()->id(),
            'monto_inicial' => $request->monto_inicial,
            'total_ventas' => 0,
            'total_compras' => 0,            
            'total_egresos' => 0,
            'fecha_apertura' => now(),
            'estado' => 'abierta'
        ]);

        return redirect()->route('caja.index')->with('success', 'Caja abierta correctamente.');
    }

    public function agregarEgreso(Request $request)
    {
        $request->validate([
            'descripcion' => 'required',
            'monto' => 'required|numeric|min:1'
        ]);

        $caja = Caja::where('user_id', auth()->id())
                    ->where('estado', 'abierta')
                    ->first();

        if (!$caja) {
            return back()->with('error', 'No hay caja abierta.');
        }

        EgresoCaja::create([
            'caja_id' => $caja->id,
            'descripcion' => $request->descripcion,
            'monto' => $request->monto
        ]);

        $caja->increment('total_egresos', $request->monto);

        return back()->with('success', 'Egreso registrado.');
    }

    ///////////////////////////////////////////////////////////////////////////////
    public function cerrar(Request $request)
    {
        $request->validate([
            'monto_cierre' => 'required|numeric|min:0'
        ]);

        $caja = Caja::where('user_id', auth()->id())
                    ->where('estado', 'abierta')
                    ->first();

        if (!$caja) {
            return back()->with('error', 'No hay caja abierta.');
        }

        // 🔥 CALCULAMOS EL EFECTIVO REAL PARA EL CIERRE
       // 🔥 CALCULAMOS EL EFECTIVO REAL DEL TURNO
        $cobros = Cobro::whereHas('venta', function ($q) {
            $q->where('estado', '!=', 'anulada');
        })
        ->where('created_at', '>=', $caja->fecha_apertura)
        ->get();

        $totalEfectivo = $cobros->filter(function ($cobro) {
            return strtolower($cobro->metodo_pago) === 'efectivo';
        })->sum('monto_aplicado');

        // Solo sumamos el efectivo al monto inicial para saber cuánto debe haber
        $esperado = $caja->monto_inicial + $totalEfectivo - $caja->total_egresos;
        $diferencia = $request->monto_cierre - $esperado;

        $caja->update([
            'monto_cierre' => $request->monto_cierre,
            'diferencia' => $diferencia,
            'fecha_cierre' => now(),
            'estado' => 'cerrada'
        ]);

        return redirect()->route('caja.show', $caja->id);
    }

    ///////////////////////////////////////////////////////////////////////////

    public function show(Caja $caja)
    {
        // 🔥 SOLUCIÓN: Historial exacto de lo que entró en ese turno específico
        $cobros = Cobro::whereHas('venta', function ($q) {
            $q->where('estado', '!=', 'anulada'); 
        })
        ->where('created_at', '>=', $caja->fecha_apertura)
        ->when($caja->fecha_cierre, function ($q) use ($caja) {
            return $q->where('created_at', '<=', $caja->fecha_cierre);
        })
        ->with('venta.cliente')
        ->get();

        $egresos = $caja->egresos()->get();
         
        // 🔥 DESGLOSE INTELIGENTE
        $totalVentas = $cobros->sum('monto_aplicado'); // Todo lo que ingresó
        
        $totalEfectivo = $cobros->filter(function ($cobro) {
            return strtolower($cobro->metodo_pago) === 'efectivo';
        })->sum('monto_aplicado');

        $totalTransferencia = $cobros->filter(function ($cobro) {
            return in_array(strtolower($cobro->metodo_pago), ['transferencia', 'trasnferencia', 'tarjeta']);
        })->sum('monto_aplicado');

        $totalEgresos = $egresos->sum('monto');
        
        $totalCompras = $egresos->filter(function ($egreso) {
            return str_contains($egreso->descripcion, 'Compra');
        })->sum('monto');
        
        // 🔥 El esperado (Arqueo) solo toma el EFECTIVO
        $totalEsperado = $caja->monto_inicial + $totalEfectivo - $totalEgresos;
        
        $diferencia = $caja->monto_cierre - $totalEsperado;

        return view('caja.informe', compact(
            'caja',
            'cobros',
            'egresos',
            'totalVentas',
            'totalEfectivo',
            'totalTransferencia',
            'totalEgresos',
            'totalCompras',
            'totalEsperado',
            'diferencia'
        ));
    }
}