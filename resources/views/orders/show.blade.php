@extends('layouts.app')

@section('content')
<div class="container">

<h2>Order Detail</h2>

<p>Customer: {{ $order->customer->name }}</p>

<table class="table">
<tr>
<th>Product</th>
<th>Amount</th>
<th>Qty</th>
<th>Total</th>
</tr>

@foreach($order->items as $item)
<tr>
<td>{{ $item->product_name }}</td>
<td>{{ $item->amount }}</td>
<td>{{ $item->quantity }}</td>
<td>{{ $item->total }}</td>
</tr>
@endforeach

</table>

<h4>Total: {{ $order->grand_total }}</h4>

</div>
@endsection