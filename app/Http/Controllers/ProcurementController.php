<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequisition;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProcurementController extends Controller
{
    /**
     * Display a listing of personal requisitions for staff.
     */
    public function requisitions()
    {
        $requisitions = PurchaseRequisition::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('procurement.requisitions.index', compact('requisitions'));
    }

    /**
     * Show the form for creating a new requisition.
     */
    public function createRequisition()
    {
        return view('procurement.requisitions.create');
    }

    /**
     * Store a newly created requisition in storage.
     */
    public function storeRequisition(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'priority' => 'required|in:low,medium,high,emergency',
            'notes' => 'nullable|string|max:1000',
        ]);

        PurchaseRequisition::create([
            'user_id' => Auth::id(),
            'item_name' => $request->item_name,
            'quantity' => $request->quantity,
            'priority' => $request->priority,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        return redirect()->route('procurement.requisitions.index')
            ->with('success', 'Requisition submitted successfully!');
    }

    /**
     * Admin view of all requisitions.
     */
    public function manageRequisitions()
    {
        $requisitions = PurchaseRequisition::with('user')
            ->latest()
            ->paginate(15);
            
        return view('procurement.requisitions.manage', compact('requisitions'));
    }

    /**
     * Approve or reject a requisition.
     */
    public function updateRequisitionStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $requisition = PurchaseRequisition::findOrFail($id);
        $requisition->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Requisition status updated to ' . $request->status);
    }

    /**
     * Display a listing of purchase orders (Admin).
     */
    public function indexOrders()
    {
        $orders = PurchaseOrder::with(['supplier', 'creator'])
            ->latest()
            ->paginate(15);
            
        return view('procurement.orders.index', compact('orders'));
    }

    /**
     * Create a Purchase Order (Draft).
     */
    public function createOrder()
    {
        $suppliers = User::where('role', 'supplier')->get();
        $approvedRequisitions = PurchaseRequisition::where('status', 'approved')
            ->whereDoesntHave('orderItem')
            ->get();
            
        return view('procurement.orders.create', compact('suppliers', 'approvedRequisitions'));
    }

    /**
     * Store a newly created purchase order.
     */
    public function storeOrder(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:users,id',
            'expected_delivery_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.requisition_id' => 'nullable|exists:purchase_requisitions,id',
            'items.*.item_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Generate unique order number
        $orderNumber = 'PO-' . date('Ymd') . '-' . str_pad(PurchaseOrder::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);

        // Calculate total
        $totalAmount = collect($request->items)->sum(function ($item) {
            return $item['quantity'] * $item['unit_price'];
        });

        // Create order
        $order = PurchaseOrder::create([
            'order_number' => $orderNumber,
            'supplier_id' => $request->supplier_id,
            'total_amount' => $totalAmount,
            'status' => 'draft',
            'expected_delivery_date' => $request->expected_delivery_date,
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        // Create order items
        foreach ($request->items as $item) {
            $subtotal = $item['quantity'] * $item['unit_price'];
            
            PurchaseOrderItem::create([
                'purchase_order_id' => $order->id,
                'requisition_id' => $item['requisition_id'] ?? null,
                'item_name' => $item['item_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $subtotal,
            ]);

            // Mark requisition as ordered if linked
            if (!empty($item['requisition_id'])) {
                PurchaseRequisition::where('id', $item['requisition_id'])->update(['status' => 'ordered']);
            }
        }

        return redirect()->route('procurement.orders.index')
            ->with('success', 'Purchase Order ' . $orderNumber . ' created successfully!');
    }

    /**
     * Update order status (for supplier portal and admin).
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:sent,processing,shipped,delivered,cancelled',
        ]);

        $order = PurchaseOrder::findOrFail($id);
        $order->update(['status' => $request->status]);

        // If delivered, update inventory
        if ($request->status === 'delivered') {
            foreach ($order->items as $item) {
                $inventoryItem = \App\Models\InventoryItem::where('item_name', $item->item_name)->first();
                
                if ($inventoryItem) {
                    $inventoryItem->increment('quantity', $item->quantity);
                } else {
                    // Create new inventory item if doesn't exist
                    \App\Models\InventoryItem::create([
                        'item_name' => $item->item_name,
                        'item_code' => 'AUTO-' . strtoupper(Str::random(6)),
                        'quantity' => $item->quantity,
                        'unit_of_measure' => 'units',
                        'minimum_stock_level' => 10,
                        'unit_price' => $item->unit_price,
                        'category' => 'General',
                    ]);
                }
            }
        }

        return back()->with('success', 'Order status updated to ' . $request->status);
    }
}
