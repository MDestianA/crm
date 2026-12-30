<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KaryawanContactsController extends Controller
{
    public function index(Request $request): View
    {
        $contacts = Contact::query()
            ->with('customer')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($customerQuery) => $customerQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('staff.contacts.index', compact('contacts'));
    }

    public function create(): View
    {
        return view('staff.contacts.create', ['customers' => Customer::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);

        $validated['is_primary'] = $request->boolean('is_primary');
        Contact::create($validated);

        return to_route('karyawan.contacts.index')->with('status', __('Contact created successfully.'));
    }

    public function show(Contact $contact): View
    {
        return view('staff.contacts.show', ['contact' => $contact->load('customer')]);
    }

    public function edit(Contact $contact): View
    {
        return view('staff.contacts.edit', [
            'contact' => $contact,
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['sometimes', 'boolean'],
        ]);

        $validated['is_primary'] = $request->boolean('is_primary');
        $contact->update($validated);

        return to_route('karyawan.contacts.index')->with('status', __('Contact updated successfully.'));
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return to_route('karyawan.contacts.index')->with('status', __('Contact deleted successfully.'));
    }

}