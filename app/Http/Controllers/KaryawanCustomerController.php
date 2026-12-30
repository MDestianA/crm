<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KaryawanCustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('customer_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('staff.customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('staff.customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'type' => ['required', 'in:Company,Individual'],
            'status' => ['required', 'in:Prospect,Active,Inactive'],
        ]);

        Customer::createWithGeneratedCode([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return to_route('karyawan.customers.index')->with('status', __('Customer created successfully.'));
    }

    public function show(Customer $customer): View
    {
        return view('staff.customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('staff.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'type' => ['required', 'in:Company,Individual'],
            'status' => ['required', 'in:Prospect,Active,Inactive'],
        ]);

        $customer->update($validated);

        return to_route('karyawan.customers.index')->with('status', __('Customer updated successfully.'));
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return to_route('karyawan.customers.index')->with('status', __('Customer deleted successfully.'));
    }
}