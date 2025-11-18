@extends('layouts.main_template')

@section('title', 'Datos de la Tarjeta')

@section('content')
<div class="container text-center" style="max-width: 600px; margin: 2rem auto; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">

    <h2 style="color: var(--color-principal);">💳 Ingresar Datos de la Tarjeta</h2>
    <p>Total a pagar: <strong style="font-size: 1.5rem;">${{ number_format($order->total, 2) }}</strong></p>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Mensajes de sesión --}}
    @if(session('error'))
        <div class="alert alert-danger mb-3">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Formulario para ingresar los datos de la tarjeta --}}
    <form method="POST" action="{{ route('orders.process', $order->id) }}">
        @csrf

        <div class="mb-3 text-left">
            <label for="card_number" class="font-weight-bold">Número de Tarjeta</label>
            <input type="text" id="card_number" name="card_number" class="form-control" 
                   placeholder="1234567812345678" required pattern="\d{16}" title="Debe ser 16 dígitos sin espacios">
        </div>

        <div class="mb-3 text-left">
            <label for="card_name" class="font-weight-bold">Nombre en la Tarjeta</label>
            <input type="text" id="card_name" name="card_name" class="form-control" 
                   placeholder="Nombre del titular" required maxlength="255">
        </div>

        <div class="mb-3 text-left">
            <label for="expiry_date" class="font-weight-bold">Fecha de Expiración</label>
            <input type="text" id="expiry_date" name="expiry_date" class="form-control" 
                   placeholder="MM/YY" required pattern="(0[1-9]|1[0-2])\/\d{2}" title="Formato MM/YY">
        </div>

        <div class="mb-3 text-left">
            <label for="cvv" class="font-weight-bold">CVV</label>
            <input type="text" id="cvv" name="cvv" class="form-control" 
                   placeholder="123" required pattern="\d{3}" title="Debe ser 3 dígitos">
        </div>

        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-success px-4 py-2 font-weight-bold">Procesar Pago</button>
            <a href="{{ route('orders.payment', $order->id) }}" 
               class="btn btn-outline-primary ml-3 px-4 py-2 font-weight-bold">Cancelar</a>
        </div>
    </form>
</div>
@endsection
