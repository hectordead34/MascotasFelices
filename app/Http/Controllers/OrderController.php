<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->orderBy('created_at', 'desc')->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = \App\Models\User::all();
        $products = Product::all();
        return view('orders.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::findOrFail($request->product_id);
            $total = $request->quantity * $request->unit_price;

            $order = Order::create([
                'user_id'        => $request->user_id,
                'total'          => $total,
                'status'         => 'Pendiente',
                'payment_method' => null,
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'price'      => $request->unit_price,
                'quantity'   => $request->quantity,
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Venta registrada correctamente.');
    }

    public function show(Order $order)
    {
        // Verifica que el usuario autenticado sea el propietario de la orden
        if (Auth::id() !== $order->user_id) {
            abort(403, 'No tienes permiso para ver esta orden.');
        }

        $order->load(['user', 'items.product']);
        return view('orders.show', compact('order'));
    }

    public function payment(Order $order)
    {
        // Verifica que el usuario autenticado sea el propietario de la orden
        if (Auth::id() !== $order->user_id) {
            abort(403, 'No tienes permiso para acceder a esta orden.');
        }

        // Solo se permite el método de pago con tarjeta
        $methods = [
            'tarjeta' => 'Tarjeta (prueba)',
        ];

        return view('orders.payment', compact('order', 'methods'));
    }

    public function card(Request $request, Order $order)
{
    if (Auth::id() !== $order->user_id) {
        abort(403, 'No tienes permiso para acceder a esta orden.');
    }

    // SOLO validar cuando el request venga de un POST (desde payment.blade)
    if ($request->isMethod('post') && $request->payment_method !== 'tarjeta') {
        return redirect()->route('orders.payment', $order->id)
                         ->with('error', 'Solo se permite el pago con tarjeta.');
    }

    return view('orders.card', compact('order'));
}


    public function process(Request $request, Order $order)
    {
        // Verifica que el usuario autenticado sea el propietario de la orden
        if (Auth::id() !== $order->user_id) {
            abort(403, 'No tienes permiso para acceder a esta orden.');
        }

        $request->validate([
            'card_number' => 'required|digits:16',
            'card_name' => 'required|string|max:255',
            'expiry_date' => 'required|date_format:m/y',
            'cvv' => 'required|digits:3',
        ]);

        // Procesar el pago (simulado)
        $order->payment_method = 'tarjeta';
        $order->status = 'En camino';
        $order->paid_at = now();
        $order->save();

        // Redirigir a la vista del ticket
        return redirect()->route('orders.ticket', $order->id)
                         ->with('success', 'Pago realizado correctamente.');
    }

    public function ticket(Order $order)
    {
        // Verifica que el usuario autenticado sea el propietario de la orden
        if (Auth::id() !== $order->user_id) {
            abort(403, 'No tienes permiso para acceder a esta orden.');
        }

        $order->load(['user', 'items.product']); // Carga los datos relacionados
        return view('orders.ticket', compact('order'));
    }

    public function track($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('orders.track', compact('order'));
    }
}