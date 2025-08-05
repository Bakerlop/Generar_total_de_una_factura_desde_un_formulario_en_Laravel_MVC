<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $validated = $request->validate([
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|numeric|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0'
        ]);


        $cliente = $request->input('cliente');
        $producto = $request->input('producto');
        $cantidad = $request->input('cantidad');
        $precio = $request->input('precio');
        $iva = $request->input('iva', 12); // Si no se ingresa, usar 12%


        $subtotal = $cantidad * $precio;
        $valor_iva = $subtotal * ($iva / 100);
        $total = $subtotal + $valor_iva;


        $resultado = [
            'cliente' => $cliente,
            'producto' => $producto,
            'cantidad' => $cantidad,
            'precio' => $precio,
            'subtotal' => $subtotal,
            'iva' => $iva,
            'valor_iva' => $valor_iva,
            'total' => $total
        ];

        return view('factura', compact('resultado'));
    }
}
