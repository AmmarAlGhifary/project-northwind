<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatus;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Shipper;
use App\Models\Product;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    public function index(Request $request) {
        $query = Order::with(['customer', 'employee', 'shipper', 'orderStatus']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function($q) use ($search) {

                $q->whereHas('customer', function($subQ) use ($search) {
                    $subQ->where('company', 'like', "%{$search}%")
                         ->orWhere('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                })

                ->orWhereHas('employee', function($subQ) use ($search) {
                    $subQ->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }
        $orders = $query->orderBy('id', 'desc')->paginate(10);
        $orders->appends(['search' => $request->search]);

        return view('orders.index', compact('orders'));

    }

    public function create() {
        $customers = Customer::all();
        $employees = Employee::all();
        $shippers = Shipper::all();

        return view('orders.create', compact('customers', 'employees', 'shippers'));
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'employee', 'shipper', 'orderDetails.product'])
        ->findOrFail($id);


        $products = Product::all();
        // $products = Product::all();

        return view('orders.show', compact('order', 'products'));
    }

    public function export(){
        return Excel::download(new OrdersExport, 'data-orders-northwind.xlsx');
    }

    public function store(Request $request)  {
        $request->validate([
            'customer_id' => 'required',
            'employee_id' => 'required',
            'order_date'  => 'required|date|before_or_equal:today',
            'shipper_id'  => 'required',
        ],
        [
            'order_date.before_or_equal' => 'Tanggal order tidak boleh lebih dari hari ini.',
            ]
        );

        $exists = Order::where('customer_id', $request->customer_id)
        ->where('employee_id', $request->employee_id)
        ->where('order_date', $request->order_date)
        ->where('shipper_id', $request->shipper_id)
        ->exists();

        if ($exists) {
            return back()
            ->withInput()
            ->withErrors(['duplicate' => 'Data order ini sudah ada di database!']);
        }

        Order::create([
            'customer_id' => $request->customer_id,
            'employee_id' => $request->employee_id,
            'order_date'  => $request->order_date,
            'shipper_id'  => $request->shipper_id,
            'status_id' => 0
        ]);



        return redirect()->route('orders.index')->with('success', 'Order berhasil ditambahkan!');
    }

    public function storeDetail(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        OrderDetail::create([
            'order_id'   => $id,
            'product_id' => $product->id,
            'quantity'   => $request->quantity,
            'unit_price' => $product->list_price,
            'discount'   => 0
        ]);

        return redirect()->route('orders.show', $id)->with('success', 'Produk berhasil ditambahkan!');
    }

    // 1. Show the Edit Form
    public function edit($id)
    {
        $order = Order::findOrFail($id);

        // Fetch all data for dropdowns
        $customers = Customer::all();
        $employees = Employee::all();
        $shippers  = Shipper::all();
        $statuses  = OrderStatus::all(); // <--- Needed for Status dropdown

        return view('orders.edit', compact('order', 'customers', 'employees', 'shippers', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_id' => 'required',
            'employee_id' => 'required',
            'order_date'  => 'required|date',
            'shipper_id'  => 'required',
            'status_id'   => 'required',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'customer_id' => $request->customer_id,
            'employee_id' => $request->employee_id,
            'order_date'  => $request->order_date,
            'shipper_id'  => $request->shipper_id,
            'status_id'   => $request->status_id,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        OrderDetail::where('order_id', $id)->delete();

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus!');
    }
}
