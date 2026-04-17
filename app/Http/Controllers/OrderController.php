<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->with('customer')->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_name' => 'required|array|min:1',
            'product_name.*' => 'required|string',
            'amount.*' => 'required|numeric|min:1',
            'quantity.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, &$order) {
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'user_id' => auth()->id(),
                'grand_total' => 0,
            ]);

            $grandTotal = 0;
            foreach ($request->product_name as $key => $value) {
                $total = $request->amount[$key] * $request->quantity[$key];
                $grandTotal += $total;
                $order->items()->create([
                    'product_name' => $value,
                    'amount' => $request->amount[$key],
                    'quantity' => $request->quantity[$key],
                    'total' => $total,
                ]);
            }

            $order->update(['grand_total' => $grandTotal]);
        });
        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::where('id', $id)->where('user_id', auth()->id())->with(['items', 'customer'])->firstOrFail();
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
