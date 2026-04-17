@extends('layouts.app')

@section('content')
<div class="container">

<h2>Create Order</h2>

<form method="POST" action="{{ route('orders.store') }}">
@csrf

<select name="customer_id" id="customerDropdown" class="form-control mb-3" required>
    <option value="">Select Customer</option>
</select>

<table class="table" id="itemsTable">
<thead>
<tr>
<th>Product Name</th>
<th>Amount (price per unit)</th>
<th>Quantity (QTY)</th>
<th>Total Amount (Amount × Quantity)</th>
<th><button type="button" id="addRow">+</button></th>
</tr>
</thead>

<tbody>
<tr>
<td><input name="product_name[]" class="form-control"></td>
<td><input name="amount[]" class="form-control amount"></td>
<td><input name="quantity[]" class="form-control qty"></td>
<td><input name="total[]" class="form-control total" readonly></td>
<td><button type="button" class="remove">X</button></td>
</tr>
</tbody>
</table>

<h4>Grand Total: <span id="grandTotal">0</span></h4>
<input type="hidden" name="grand_total" id="grandTotalInput">

<button class="btn btn-success">Submit</button>

</form>
</div>
@endsection

<script>
fetch('/api/customers')
.then(res => res.json())
.then(data => {
    let dropdown = document.getElementById('customerDropdown');
    dropdown.innerHTML = '<option>Select Customer</option>';

    data.forEach(c => {
        dropdown.innerHTML += `<option value="${c.id}">${c.name}</option>`;
    });
});

document.addEventListener('DOMContentLoaded', function () {
    function calculate() {
        let grand = 0;

        document.querySelectorAll('#itemsTable tbody tr').forEach(row => {
            let amount = row.querySelector('.amount').value || 0;
            let qty = row.querySelector('.qty').value || 0;
            let total = amount * qty;

            row.querySelector('.total').value = total;
            grand += total;
        });

        document.getElementById('grandTotal').innerText = grand;
        document.getElementById('grandTotalInput').value = grand;
    }

    document.getElementById('addRow').addEventListener('click', function () {
        let tbody = document.querySelector('#itemsTable tbody');
        let row = document.querySelector('#itemsTable tbody tr').cloneNode(true);
        row.querySelectorAll('input').forEach(i => i.value = '');
        tbody.appendChild(row);
        calculate();
    });

    document.querySelector('#itemsTable').addEventListener('click', function (e) {
        if (e.target.classList.contains('remove')) {
            let rows = document.querySelectorAll('#itemsTable tbody tr');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
                calculate();
            }
        }
    });

    document.querySelector('#itemsTable').addEventListener('input', function (e) {
        if (e.target.classList.contains('amount') || e.target.classList.contains('qty')) {
            calculate();
        }
    });
});
</script>