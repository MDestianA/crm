<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\User;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{

    public function index(Request $request): View
    {
        $notes = Note::query()
            ->with(['customer', 'user'])
            ->when($request->user()->role === 'Staff', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.notess.index', compact('notes'));
    }


    public function create(): View
    {
        return view('pages.notess.create', [
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;

        Note::create($validated);

        return to_route('notes.index')
            ->with('status', __('Note created successfully.'));
    }


    public function show(Note $note): View
    {
        return view('pages.notess.show', ['note' => $note->load(['customer', 'user'])]);
    }

    public function edit(Note $note): View
    {
        return view('pages.notess.edit', [
            'note' => $note,
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

            $note->update($validated);
        

        return to_route('notes.index')->with('status', __('Note updated successfully.'));
    }

    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return to_route('notes.index')->with('status', __('Note deleted successfully.'));
    }
}
