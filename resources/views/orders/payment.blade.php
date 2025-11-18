@extends('layouts.main_template')

@section('title', 'Pago del Pedido')

@section('content')
<div class="container text-center" style="max-width: 600px; margin: 2rem auto; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="color: var(--color-principal);">💳 Pago del Pedido #{{ $order->id }}</h2>
    <p>Total a pagar: <strong style="font-size: 1.5rem;">${{ number_format($order->total, 2) }}</strong></p>

    {{-- Mensaje de éxito o error --}}
    @if (session('success'))
        <div style="color: green; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="color: red; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Formulario para confirmar el método de pago --}}
    <form method="POST" action="{{ route('orders.card', $order->id) }}">
        @csrf
        <div class="mb-3">
            <label for="payment_method" style="font-weight: bold; color: var(--color-texto);">Método de pago:</label>
            <select name="payment_method" id="payment_method" class="form-select text-center" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;">
                <option value="tarjeta" selected>Tarjeta</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success" style="padding: 0.8rem 1.5rem; font-weight: bold;">Continuar</button>
        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn" style="margin-left: 1rem; padding: 0.8rem 1.5rem; border: 1px solid var(--color-principal); border-radius: 8px; text-decoration: none; color: var(--color-principal); font-weight: bold;">Cancelar</a>
    </form>
</div>
@endsection