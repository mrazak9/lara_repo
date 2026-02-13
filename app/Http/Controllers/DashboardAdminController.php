<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ItemActivityLog;
use App\Models\Subject;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardAdminController extends Controller
{
    public function users(): View
    {
        return view('dashboard.admin.users', [
            'users' => User::query()->orderBy('name')->paginate(20),
        ]);
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:super_admin,admin_perpus,editor,reviewer,depositor'],
        ]);

        $user->update([
            'role' => UserRole::from($validated['role']),
        ]);

        return back()->with('status', 'Role user berhasil diperbarui.');
    }

    public function units(): View
    {
        return view('dashboard.admin.units', [
            'units' => Unit::query()->orderBy('name')->paginate(20),
        ]);
    }

    public function storeUnit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:units,name'],
        ]);

        Unit::query()->create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name'], Unit::class, 'slug', 'unit'),
        ]);

        return back()->with('status', 'Unit berhasil ditambahkan.');
    }

    public function updateUnit(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:units,name,' . $unit->id],
        ]);

        $unit->update([
            'name' => $validated['name'],
        ]);

        return back()->with('status', 'Unit berhasil diperbarui.');
    }

    public function destroyUnit(Unit $unit): RedirectResponse
    {
        if ($unit->items()->exists()) {
            return back()->withErrors(['unit' => 'Unit tidak dapat dihapus karena sudah dipakai pada item.']);
        }

        $unit->delete();

        return back()->with('status', 'Unit berhasil dihapus.');
    }

    public function subjects(): View
    {
        return view('dashboard.admin.subjects', [
            'subjects' => Subject::query()->orderBy('term')->paginate(20),
        ]);
    }

    public function storeSubject(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'term' => ['required', 'string', 'max:255', 'unique:subjects,term'],
            'scheme' => ['nullable', 'string', 'max:64'],
        ]);

        Subject::query()->create([
            'term' => $validated['term'],
            'scheme' => $validated['scheme'] ?: 'local',
            'slug' => $this->generateUniqueSlug($validated['term'], Subject::class, 'slug', 'subject'),
        ]);

        return back()->with('status', 'Subject berhasil ditambahkan.');
    }

    public function updateSubject(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'term' => ['required', 'string', 'max:255', 'unique:subjects,term,' . $subject->id],
            'scheme' => ['nullable', 'string', 'max:64'],
        ]);

        $subject->update([
            'term' => $validated['term'],
            'scheme' => $validated['scheme'] ?: 'local',
        ]);

        return back()->with('status', 'Subject berhasil diperbarui.');
    }

    public function destroySubject(Subject $subject): RedirectResponse
    {
        if ($subject->items()->exists()) {
            return back()->withErrors(['subject' => 'Subject tidak dapat dihapus karena sudah dipakai pada item.']);
        }

        $subject->delete();

        return back()->with('status', 'Subject berhasil dihapus.');
    }

    public function auditLogs(Request $request): View
    {
        $query = ItemActivityLog::query()->with(['item', 'actor']);

        if ($request->filled('action')) {
            $query->where('action', (string) $request->query('action'));
        }

        if ($request->filled('actor_email')) {
            $email = (string) $request->query('actor_email');
            $query->whereHas('actor', fn ($q) => $q->where('email', 'ILIKE', '%' . $email . '%'));
        }

        if ($request->filled('item_slug')) {
            $slug = (string) $request->query('item_slug');
            $query->whereHas('item', fn ($q) => $q->where('slug', 'ILIKE', '%' . $slug . '%'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', (string) $request->query('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', (string) $request->query('date_to'));
        }

        return view('dashboard.admin.audit-logs', [
            'logs' => $query->orderByDesc('created_at')->paginate(30)->withQueryString(),
            'filters' => [
                'action' => (string) $request->query('action', ''),
                'actor_email' => (string) $request->query('actor_email', ''),
                'item_slug' => (string) $request->query('item_slug', ''),
                'date_from' => (string) $request->query('date_from', ''),
                'date_to' => (string) $request->query('date_to', ''),
            ],
        ]);
    }

    private function generateUniqueSlug(string $value, string $modelClass, string $field, string $fallback): string
    {
        $base = Str::slug($value);
        $slug = $base !== '' ? $base : $fallback;
        $counter = 2;

        while ($modelClass::query()->where($field, $slug)->exists()) {
            $slug = ($base !== '' ? $base : $fallback) . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

