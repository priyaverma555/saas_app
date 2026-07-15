<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('tenant.tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tenant.tasks.create', [
            'statuses' => Task::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();

        Task::create($data);

        return redirect()
            ->route('tenant.tasks.index', ['tenant' => $request->route('tenant')])
            ->with('success', 'Task created successfully.');
    }

    public function show(Request $request, string $tenant, Task $task): View
    {
        $this->authorizeTask($task);

        return view('tenant.tasks.show', compact('task'));
    }

    public function edit(Request $request, string $tenant, Task $task): View
    {
        $this->authorizeTask($task);

        return view('tenant.tasks.edit', [
            'task' => $task,
            'statuses' => Task::STATUSES,
        ]);
    }

    public function update(Request $request, string $tenant, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $task->update($this->validated($request));

        return redirect()
            ->route('tenant.tasks.index', ['tenant' => $tenant])
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Request $request, string $tenant, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $task->delete();

        return redirect()
            ->route('tenant.tasks.index', ['tenant' => $tenant])
            ->with('success', 'Task deleted successfully.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(array_keys(Task::STATUSES))],
        ]);
    }

    protected function authorizeTask(Task $task): void
    {
        abort_unless($task->user_id === Auth::id(), 403);
    }
}
