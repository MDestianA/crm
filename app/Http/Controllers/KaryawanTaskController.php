<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class KaryawanTaskController extends Controller
{
   public function index(Request $request): View
{
    $tasks = Task::query()
        ->with(['customer', 'assignee'])

        // Staff hanya melihat task miliknya
        ->when(
            Auth::user()->role === 'Staff',
            function ($query) {
               $query->where('assigned_to',Auth::id());
            }
        )

        ->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->string('search')->trim()->toString();

            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        })

        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('staff.task.index', compact('tasks'));
}

    public function create(): View
    {
        $users = User::query()->orderBy('name');

        if (Auth::user()->role === 'Staff') {
            $users->whereKey(Auth::id());
        }

        return view('staff.task.create', [
            'customers' => Customer::orderBy('name')->get(),
            'users' => $users->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedTask($request);

        if ($request->user()->role === 'Staff') {
            $validated['assigned_to'] = $request->user()->id;
        }

        $validated['created_by'] = $request->user()->id;
        Task::create($validated);

        return to_route('karyawan.tasks.index')->with('status', __('Task created successfully.'));
    }

    public function show(Task $task): View
    {
        $task->load(['customer', 'assignee', 'creator']);

        return view('staff.task.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        return view('staff.task.edit', [
            'task' => $task,
            'customers' => Customer::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->update($this->validatedTask($request));

        return to_route('karyawan.tasks.index')->with('status', __('Task updated successfully.'));
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return to_route('karyawan.tasks.index')->with('status', __('Task deleted successfully.'));
    }

    private function validatedTask(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'assigned_to' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:Low,Medium,High'],
            'status' => ['required', 'in:Pending,In Progress,Completed'],
        ]);
    }
}
