<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{

    public function index(Request $request): View
    {
        $activities = Activity::query()
            ->with(['contact', 'customer', 'user'])
            ->when($request->user()->role === 'Staff', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('type', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('activity_at', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('contact', function ($contactQuery) use ($search) {
                            $contactQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.activities.index', compact('activities'));
    }


    public function create(): View
    {
        return view('pages.activities.create', [
            'customers' => Customer::orderBy('name')->get(),
            'contacts' => Contact::orderBy('name')->get(),
        ]);
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'contact_id' => ['nullable', 'exists:contacts,id'],
            'type' => ['required', 'in:Call,Meeting,Email'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'activity_at' => ['required', 'date'],
        ]);

        $validated['user_id'] = $request->user()->id;

        Activity::create($validated);

        return to_route('activities.index')
            ->with('status', __('Activity created successfully.'));
    }


    public function show(Activity $activity): View
    {
        return view('pages.activities.show', ['activity' => $activity->load(['customer', 'contact', 'user'])]);
    }

    public function edit(Activity $activity): View
    {
        return view('pages.activities.edit', [
            'activity' => $activity,
            'customers' => Customer::orderBy('name')->get(),
            'contacts' => Contact::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'contact_id' => ['nullable', 'exists:contacts,id'],
            'type' => ['required', 'in:Call,Meeting,Email'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'activity_at' => ['required', 'date'],
        ]);

            $activity->update($validated);
        

        return to_route('activities.index')->with('status', __('Activity updated successfully.'));
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return to_route('activities.index')->with('status', __('Activity deleted successfully.'));
    }
}
