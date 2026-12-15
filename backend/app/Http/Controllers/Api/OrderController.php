<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Order::latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^(?:0?6)(?: ?\d{2}){4}$/D'],
            'city_address' => ['required', 'string', 'max:255'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['integer', 'min:0', 'max:10'],
        ]);

        $quantity = collect($validated['quantities'])->sum();
        abort_if($quantity < 1, 422, 'اختار على الأقل منتوج واحد.');

        $order = Order::create([
            ...$validated,
            'quantity' => $quantity,
            'total' => $this->getTotalPrice($quantity),
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'تم تسجيل الطلب بنجاح',
            'order' => $order,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Order::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::statusInputValues())],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        $order->update($validated);

        return response()->json($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Order::findOrFail($id)->delete();

        return response()->json(['message' => 'تم حذف الطلب']);
    }

    private function getTotalPrice(int $quantity): int
    {
        if ($quantity <= 1) {
            return $quantity * 119;
        }

        return 230 + (($quantity - 2) * 120);
    }
}
