<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Service;
use App\Services\PricingService;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateWeightRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected PricingService $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function index(Request $request)
    {
        $query = Order::with(['customer', 'service', 'createdBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('no_hp', 'like', "%{$request->search}%");
            });
        }

        $orders = $query->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $services = Service::all();
        return view('orders.create', compact('services'));
    }

    public function store(StoreOrderRequest $request)
    {
        $customer = Customer::findOrFail($request->customer_id);
        $service = Service::findOrFail($request->service_id);

        $pricing = $this->pricingService->calculateTotal(
            $service,
            $customer,
            $request->berat_input,
            $request->jumlah
        );

        $estimasiSelesai = $request->estimasi_selesai
            ?: now()->addHours($service->estimasi_durasi_jam);

        $order = Order::create([
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'jenis_layanan' => $service->jenis,
            'berat_input' => $request->berat_input,
            'jumlah' => $request->jumlah,
            'catatan' => $request->catatan,
            'subtotal' => $pricing['subtotal'],
            'diskon' => $pricing['diskon'],
            'total' => $pricing['total'],
            'status' => 'baru',
            'status_pembayaran' => 'belum',
            'estimasi_selesai' => $estimasiSelesai,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', __('Pesanan berhasil disimpan'));
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'service', 'createdBy', 'customer.orders']);
        $activities = $order->activities()->with('causer')->latest()->get();

        return view('orders.show', compact('order', 'activities'));
    }

    public function updateWeight(UpdateWeightRequest $request, Order $order)
    {
        $service = $order->service;
        $customer = $order->customer;

        $order->berat_aktual = $request->berat_aktual;

        $pricing = $this->pricingService->calculateTotal(
            $service,
            $customer,
            $request->berat_aktual,
            $order->jumlah
        );

        $order->subtotal = $pricing['subtotal'];
        $order->diskon = $pricing['diskon'];
        $order->total = $pricing['total'];
        $order->save();

        return back()->with('success', __('Berat aktual diperbarui'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $order->status = $request->status;
        $order->save();

        return back()->with('success', __('Status pesanan diperbarui'));
    }

    public function print(Order $order)
    {
        $order->load(['customer', 'service']);
        return view('orders.receipt', compact('order'));
    }

    public function print58(Order $order)
    {
        $order->load(['customer', 'service']);
        return view('orders.receipt-58', compact('order'));
    }
}
