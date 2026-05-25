<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['customer', 'service'])->latest()->get();
        $customers = Customer::where('status', 'active')->get();
        $services  = Service::where('status', 'active')->get();

        return view('subscriptions.index', compact('subscriptions', 'customers', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id'  => 'required|exists:services,id',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after:start_date',
            'status'      => 'required|in:active,inactive,trial,isolir,dismantle',
        ]);

        Subscription::create($validated);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription added successfully.');
    }

    public function updateStatus(Request $request, Subscription $subscription)
    {
        $request->validate(['status' => 'required|in:active,inactive,trial,isolir,dismantle']);
        $subscription->update(['status' => $request->status]);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription status updated.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }
}
