@extends('layouts.app')

@section('content')
<div class="container">

<h2>Orders</h2>

<a href="{{ route('orders.create') }}" class="btn btn-primary">Create</a>

<table class="table mt-3">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Total</th>
<th>Action</th>
</tr>

@foreach($orders as $o)
<tr>
<td>{{ $o->id }}</td>
<td>{{ $o->customer->name }}</td>
<td>{{ $o->grand_total }}</td>
<td><a href="{{ route('orders.show',$o->id) }}">View</a></td>
</tr>
@endforeach

</table>
</div>
@endsection