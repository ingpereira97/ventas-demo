<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Cobro;
use App\Models\Caja;
use Illuminate\Http\Request;

class CobroController extends Controller
{
    public function create(Venta $venta)
    {
        return view('cobros.create', compact('venta'));
    }

    public function store(Request $request)
    {
        // =========================================================
        // 🔥 1. CANDADO DE CAJA: Esto DEBE ir antes que cualquier cosa
        // =========================================================
        $caja = \App\Models\Caja::where('user_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        // Si la caja NO existe, expulsamos al usuario inmediatamente
        if (!$caja) {
            return redirect()->route('caja.index')
                ->with('error', 'La caja está cerrada. Debes abrir un turno antes de cobrar.');
        }

        // 🔥 3. NUEVO CANDADO DE FECHA: ¿La caja es de ayer o de días anteriores?
        // Comparamos si la fecha de apertura es estrictamente menor al día de hoy
        $fechaApertura = \Carbon\Carbon::parse($caja->fecha_apertura)->startOfDay();
        $hoy = \Carbon\Carbon::today();

        if ($fechaApertura->lessThan($hoy)) {
            return redirect()->route('caja.index')
                             ->with('error', ' ATENCIÓN: Tienes una caja abierta del día ' . $fechaApertura->format('d/m/Y') . '. Por seguridad contable, debes CERRAR esa caja antes de poder registrar ventas el día de hoy.');
        }

        // =========================================================
        // 4. Si pasa el candado, continuamos con el cobro normal
        // =========================================================
        
        $request->validate([
            'venta_id' => 'required|exists:ventas,id',
            'metodo_pago' => 'required|string|max:50',
            'monto_pagado' => 'required|numeric|min:0',
        ]);
        
        // 🔎 Buscar venta
        $venta = Venta::findOrFail($request->venta_id);

        // 💰 saldo antes
        $saldoAnterior = $venta->saldo;
        
        // 🔥 MONTO REAL A APLICAR (CLAVE)
        if ($request->monto_pagado >= $saldoAnterior) {
            $montoAplicado = $saldoAnterior; // paga todo
        } else {
            $montoAplicado = $request->monto_pagado; // cuota
        }

        // 🔄 vuelto
        $vuelto = max(0, $request->monto_pagado - $saldoAnterior);

        // 💾 guardar cobro
        Cobro::create([
            'venta_id' => $venta->id,
            'monto_pagado' => $request->monto_pagado,
            'monto_aplicado' => $montoAplicado, // 🔥 ESTA ES LA CLAVE
            'metodo_pago' => $request->metodo_pago,
        ]);

        // 🔄 actualizar saldo
        $venta->saldo = $saldoAnterior - $montoAplicado;

        // 🔄 estado
        if ($venta->saldo <= 0) {
            $venta->saldo = 0;
            $venta->estado = 'pagado';
        } else {
            $venta->estado = 'pendiente';
        }

        $venta->save();

        // 🔥 SUMAR A CAJA (Como ya comprobamos arriba que existe, no necesitamos el 'if' aquí)
        // NOTA: Con los cambios recientes que hicimos en tu CajaController (donde la caja lee los Cobros solos), 
        // ya no hace falta que uses 'total_ventas'. Pero lo dejamos para no romper nada de tu lógica interna.
        $caja->increment('total_ventas', $montoAplicado);

        // 🔁 redirect
        return redirect()
            ->route('ventas.show', $venta->id)
            ->with([
                'success' => 'Pago registrado correctamente.',
                'vuelto' => $vuelto
            ]);
    }

        public function index()
    {
        // Obtener todos los cobros, puedes personalizar esto según tus necesidades (filtrar, paginar, etc.)
        $cobros = Cobro::whereHas('venta', function ($q) {
            $q->where('estado', '!=', 'anulada'); // 🔥 CLAVE
        })
        ->with('venta.cliente')
        ->latest()
        ->get();

        return view('cobros.index', compact('cobros'));
    }

}

