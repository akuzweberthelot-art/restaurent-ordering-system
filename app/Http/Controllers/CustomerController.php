<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index', ['customers' => Customer::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
        ]);

        Customer::create($data);

        return $this->respondWithAlert('success', 'Customer added successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', ['customer' => $customer]);
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
        ]);

        $customer->update($data);

        return $this->respondWithAlert('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->orders()->each(function ($order) {
            $order->details()->delete();
            $order->delete();
        });
        $customer->delete();

        return $this->respondWithAlert('success', 'Customer deleted successfully.');
    }
}
