<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('orders');

        if ($request->filled('search')) {
            $query->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('no_hp', 'like', "%{$request->search}%");
        }

        $customers = $query->latest()->paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request)
    {
        Customer::create($request->validated());
        return redirect()->route('customers.index')
            ->with('success', __('Pelanggan disimpan'));
    }

    public function show(Customer $customer)
    {
        $customer->load(['orders' => function ($q) {
            $q->with('service')->latest()->limit(50);
        }]);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());
        return redirect()->route('customers.index')
            ->with('success', __('Pelanggan diperbarui'));
    }

    public function toggleMember(Customer $customer)
    {
        $customer->status_member = $customer->status_member === 'member' ? 'non_member' : 'member';
        $customer->save();
        return back()->with('success', __('Status member diperbarui'));
    }

    public function search(Request $request)
    {
        $customers = Customer::where('no_hp', 'like', "%{$request->q}%")
            ->orWhere('nama', 'like', "%{$request->q}%")
            ->limit(10)
            ->get();

        return response()->json($customers);
    }

    public function searchByPhone(Request $request)
    {
        $customer = Customer::where('no_hp', $request->no_hp)->first();
        return response()->json($customer);
    }
}
