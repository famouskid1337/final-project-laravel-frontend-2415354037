<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|string|unique:customers,customer_id|max:50',
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:customers,email',
            'address'     => 'required|string|max:255',
            'status'      => 'required|in:active,inactive',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer added successfully.');
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_id' => 'required|string|unique:customers,customer_id,' . $customer->id . '|max:50',
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:customers,email,' . $customer->id,
            'address'     => 'required|string|max:255',
            'status'      => 'required|in:active,inactive',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function updateStatus(Request $request, Customer $customer)
    {
        $request->validate(['status' => 'required|in:active,inactive']);
        $customer->update(['status' => $request->status]);

        return redirect()->route('customers.index')
            ->with('success', 'Customer status updated.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
