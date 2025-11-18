@extends('layouts.main_template')

@section('title', 'Carrito de Compras')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4" style="color: var(--color-principal);">🛒 Tu Carrito</h2>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 0.8rem 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 0.8rem 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    @if(count($cart) > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse: collapse; background: #fff; border-radius:12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                <thead style="background: var(--color-principal); color:white;">
                    <tr>
                        <th style="padding: 12px; text-align:left;">Producto</th>
                        <th style="padding: 12px;">Precio</th>
                        <th style="padding: 12px;">Cantidad</th>
                        <th style="padding: 12px;">Subtotal</th>
                        <th style="padding: 12px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $item)
                        @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                        <tr style="border-bottom:1px solid #eee;">
                            <td style="padding:10px;">{{ $item['name'] }}</td>
                            <td style="padding:10px; text-align:center;">${{ number_format($item['price'], 2) }}</td>
                            <td style="padding:10px; text-align:center;">
                                <form action="{{ route('carrito.actualizar', $item['id']) }}" method="POST" style="display:flex; gap:5px; justify-content:center;">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width:60px; padding:4px; border-radius:6px; border:1px solid #ccc;">
                                    <button style="background: var(--color-secundario); color:#222; border:none; border-radius:6px; padding:4px 8px; cursor:pointer; font-weight:500;">Actualizar</button>
                                </form>
                            </td>
                            <td style="padding:10px; text-align:center;">${{ number_format($subtotal, 2) }}</td>
                            <td style="padding:10px; text-align:center;">
                                <form action="{{ route('carrito.eliminar', $item['id']) }}" method="POST">
                                    @csrf
                                    <button style="background:#e63946; color:white; border:none; border-radius:6px; padding:5px 10px; cursor:pointer;">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align:right; padding:12px; font-size:1.1rem;">Total:</th>
                        <th style="padding:12px; text-align:center; font-size:1.1rem;">${{ number_format($total, 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <form action="{{ route('carrito.checkout') }}" method="POST" style="margin-top:1rem; text-align:right;">
            @csrf
            <button style="background: var(--color-principal); color:white; padding:0.8rem 1.5rem; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Proceder a Pagar</button>
        </form>
    @else
        <p style="text-align:center; font-size:1.1rem; margin-top:2rem;">Tu carrito está vacío 😿</p>
    @endif
</div>
@endsection
