<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private function summary(): array
    {
        $stats = [
            'total' => Order::count(),
            'new' => Order::withStatus('new')->count(),
            'delivered' => Order::withStatus('delivered')->count(),
            'confirmed_value' => Order::query()
                ->where(fn ($query) => $query->withStatus('confirmed')
                    ->orWhere(fn ($query) => $query->withStatus('shipping')))
                ->sum('total'),
            'realized_revenue' => Order::withStatus('delivered')->sum('total'),
        ];
        $statusCounts = ['all' => $stats['total']];
        foreach (array_keys(Order::STATUSES) as $status) {
            $statusCounts[$status] = Order::withStatus($status)->count();
        }

        $readyToPack = [];
        foreach (Order::withStatus('confirmed')->get(['quantities']) as $order) {
            foreach ($order->quantities ?? [] as $color => $quantity) {
                $quantity = max(0, (int) $quantity);
                if ($quantity > 0) {
                    $readyToPack[$color] = ($readyToPack[$color] ?? 0) + $quantity;
                }
            }
        }

        return [
            'stats' => $stats,
            'statusCounts' => $statusCounts,
            'readyToPack' => $readyToPack,
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['all', ...array_keys(Order::STATUSES)])],
            'search' => ['nullable', 'string', 'max:120'],
        ]);
        $activeStatus = $filters['status'] ?? 'all';
        $search = trim($filters['search'] ?? '');

        $ordersQuery = Order::query()->latest();
        if ($activeStatus !== 'all') {
            $ordersQuery->withStatus($activeStatus);
        }
        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('city_address', 'like', "%{$search}%");

                $phoneDigits = preg_replace('/\D+/', '', $search) ?? '';
                if ($phoneDigits !== '') {
                    $query->orWhereRaw(
                        "REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', '') LIKE ?",
                        ["%{$phoneDigits}%"],
                    );
                }
            });
        }

        $orders = $ordersQuery->paginate(25)->withQueryString();

        return view('dashboard', [
            ...$this->summary(),
            'orders' => $orders,
            'activeStatus' => $activeStatus,
            'search' => $search,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->manualOrderRules());
        $quantity = collect($validated['quantities'])->sum();
        abort_if($quantity < 1, 422, 'Select at least one product.');

        $order = Order::create([
            ...$validated,
            'quantity' => $quantity,
        ]);

        return response()->json([
            'message' => 'Order created.',
            'order' => $order,
            'summary' => $this->summary(),
        ], 201);
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate($this->manualOrderRules());
        $quantity = collect($validated['quantities'])->sum();
        abort_if($quantity < 1, 422, 'Select at least one product.');

        $order->update([
            ...$validated,
            'quantity' => $quantity,
        ]);

        return response()->json([
            'message' => 'Order updated.',
            'order' => $order->fresh(),
            'summary' => $this->summary(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->update($validated);

        return response()->json([
            'message' => 'Status updated',
            'status' => $order->status,
            'summary' => $this->summary(),
        ]);
    }

    public function updateNote(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update($validated);

        return response()->json(['message' => 'Note saved.']);
    }

    public function destroy(Order $order): JsonResponse
    {
        $order->delete();

        return response()->json([
            'message' => 'Order deleted.',
            'summary' => $this->summary(),
        ]);
    }

    private function manualOrderRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'city_address' => ['required', 'string', 'max:255'],
            'quantities' => ['required', 'array:Black,Pink,Mint Green,Navy Blue,Silver,Gray'],
            'quantities.*' => ['required', 'integer', 'min:0', 'max:10'],
            'total' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
