@extends('layouts.main_template')

@section('title', 'Detalles de la Orden')

@section('content')
<div class="container text-center" style="max-width: 600px; margin: 2rem auto; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">

    <h2 style="color: var(--color-principal);">🎉 ¡Gracias por tu compra!</h2>
    <p style="font-size: 1.2rem; margin-top: 1rem;">Tu orden está en camino. Aquí están los detalles:</p>

    <div style="text-align: left; margin-top: 1.5rem;">
        <p><strong>Número de Orden:</strong> #{{ $order->id }}</p>
        <p><strong>Cliente:</strong> {{ $order->user->name }}</p>
        <p><strong>Total Pagado:</strong> ${{ number_format($order->total, 2) }}</p>
        <p><strong>Método de Pago:</strong> Tarjeta</p>
        <p><strong>Estado:</strong> {{ $order->status }}</p>
        <p><strong>Fecha de Pago:</strong> 
            {{ $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y H:i') : 'Pendiente' }}
        </p>
    </div>

    <h3 style="margin-top: 2rem; color: var(--color-principal);">Productos</h3>
    <ul style="list-style: none; padding: 0;">
        @foreach ($order->items as $item)
            <li style="margin-bottom: 0.5rem;">
                {{ $item->product->name }} - {{ $item->quantity }} x ${{ number_format($item->price, 2) }}
            </li>
        @endforeach
    </ul>

    <div style="margin-top: 2rem;">
        <a href="{{ route('home') }}" class="btn btn-success" 
           style="padding: 0.8rem 1.5rem; font-weight: bold;">Volver al Inicio</a>
    </div>

</div>
@endsection
