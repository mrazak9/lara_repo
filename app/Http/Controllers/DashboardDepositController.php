<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowState;
use App\Models\File;
use App\Models\Item;
use App\Models\ItemActivityLog;
use App\Models\Person;
use App\Models\Subject;
use App\Models\Unit;
use App\Support\ItemWorkflow;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DashboardDepositController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $items = Item::query()
            ->where('owner_user_id', $user?->id)
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('dashboard.deposits.index', [
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        return view('dashboard.deposits.create', [
            'units' => Unit::query()->orderBy('name')->get(),
            'defaultYear' => now()->year,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'abstract' => ['nullable', 'string'],
            'issued_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'unit_id' => ['nullable', 'uuid', 'exists:units,id'],
            'language' => ['nullable', 'string', 'max:16'],
        ]);

        $issuedAt = isset($validated['issued_year'])
            ? sprintf('%d-01-01', (int) $validated['issued_year'])
            : null;

        $item = Item::query()->create([
            'slug' => str($validated['title'])->slug() . '-' . str()->lower(str()->random(6)),
            'title' => $validated['title'],
            'abstract' => $validated['abstract'] ?? null,
            'issued_at' => $issuedAt,
            'language' => $validated['language'] ?? 'id',
            'metadata_jsonb' => ['keywords' => [], 'rights' => 'restricted'],
            'unit_id' => $validated['unit_id'] ?? null,
            'owner_user_id' => $request->user()?->id,
            'workflow_state' => WorkflowState::Draft,
            'status' => 'draft',
            'visibility' => 'private',
            'is_slug_locked' => false,
        ]);

        $this->logActivity($item, $request, 'deposit_created', null, WorkflowState::Draft, [
            'title' => $item->title,
        ]);

        return redirect()
            ->route('dashboard.deposits.wizard.people', $item->id)
            ->with('status', 'Draft deposit berhasil dibuat.');
    }

    public function show(Request $request, Item $item): View
    {
        $this->ensureOwner($request, $item);

        return view('dashboard.deposits.show', [
            'item' => $item->load('unit'),
            'units' => Unit::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $this->ensureOwner($request, $item);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:items,slug,' . $item->id],
            'abstract' => ['nullable', 'string'],
            'issued_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'unit_id' => ['nullable', 'uuid', 'exists:units,id'],
            'language' => ['nullable', 'string', 'max:16'],
        ]);

        $previousState = $item->workflow_state;

        $payload = [
            'title' => $validated['title'],
            'abstract' => $validated['abstract'] ?? null,
            'issued_at' => isset($validated['issued_year']) ? sprintf('%d-01-01', (int) $validated['issued_year']) : null,
            'unit_id' => $validated['unit_id'] ?? null,
            'language' => $validated['language'] ?? 'id',
        ];

        if (! $item->is_slug_locked && ! empty($validated['slug'])) {
            $payload['slug'] = $validated['slug'];
        }

        $item->update($payload);

        $this->logActivity($item, $request, 'metadata_edited', $previousState, $item->workflow_state, [
            'title' => $item->title,
        ]);

        return back()->with('status', 'Draft berhasil diperbarui.');
    }

    public function submit(Request $request, Item $item): RedirectResponse
    {
        $this->ensureOwner($request, $item);

        $from = $item->workflow_state ?? WorkflowState::Draft;
        $to = WorkflowState::Submitted;

        if (! ItemWorkflow::canTransition($from, $to)) {
            return back()->withErrors([
                'workflow' => 'State saat ini tidak dapat disubmit.',
            ]);
        }

        if (! $this->isReadyForSubmit($item)) {
            return back()->withErrors([
                'workflow' => 'Checklist wizard belum lengkap. Lengkapi metadata, author, subject, dan file primary.',
            ]);
        }

        $item->update([
            'workflow_state' => $to,
            'submitted_at' => now(),
            'status' => 'draft',
            'visibility' => 'private',
        ]);

        $this->logActivity($item, $request, 'submitted', $from, $to);

        return back()->with('status', 'Deposit berhasil disubmit untuk review.');
    }

    public function wizardPeople(Request $request, Item $item): View
    {
        $this->ensureOwner($request, $item);
        $item->load('people');

        $authors = $item->people->where('pivot.role', 'author')->sortBy('pivot.order')->pluck('name')->implode("\n");
        $advisors = $item->people->where('pivot.role', 'advisor')->sortBy('pivot.order')->pluck('name')->implode("\n");

        return view('dashboard.deposits.wizard.people', [
            'item' => $item,
            'authors' => $authors,
            'advisors' => $advisors,
        ]);
    }

    public function storeWizardPeople(Request $request, Item $item): RedirectResponse
    {
        $this->ensureOwner($request, $item);

        $validated = $request->validate([
            'authors' => ['required', 'string'],
            'advisors' => ['nullable', 'string'],
        ]);

        $authorNames = $this->parseLines($validated['authors']);
        $advisorNames = $this->parseLines($validated['advisors'] ?? '');

        $this->syncPeopleByRole($item, $authorNames, 'author');
        $this->syncPeopleByRole($item, $advisorNames, 'advisor');

        $this->logActivity($item, $request, 'people_updated', $item->workflow_state, $item->workflow_state, [
            'author_count' => count($authorNames),
            'advisor_count' => count($advisorNames),
        ]);

        return redirect()
            ->route('dashboard.deposits.wizard.subjects', $item->id)
            ->with('status', 'Data people berhasil disimpan.');
    }

    public function wizardSubjects(Request $request, Item $item): View
    {
        $this->ensureOwner($request, $item);
        $item->load('subjects');

        $subjects = $item->subjects->pluck('term')->implode("\n");
        $keywords = collect($item->metadata_jsonb['keywords'] ?? [])->filter(fn ($k) => is_string($k))->implode(', ');

        return view('dashboard.deposits.wizard.subjects', [
            'item' => $item,
            'subjects' => $subjects,
            'keywords' => $keywords,
        ]);
    }

    public function storeWizardSubjects(Request $request, Item $item): RedirectResponse
    {
        $this->ensureOwner($request, $item);

        $validated = $request->validate([
            'subjects' => ['required', 'string'],
            'keywords' => ['nullable', 'string'],
        ]);

        $subjectTerms = $this->parseLines($validated['subjects']);
        $subjectIds = [];

        foreach ($subjectTerms as $term) {
            $subjectIds[] = $this->firstOrCreateSubject($term)->id;
        }

        $item->subjects()->sync($subjectIds);

        $metadata = $item->metadata_jsonb ?? [];
        $metadata['keywords'] = $this->parseCommaSeparated($validated['keywords'] ?? '');
        $item->update(['metadata_jsonb' => $metadata]);

        $this->logActivity($item, $request, 'subjects_updated', $item->workflow_state, $item->workflow_state, [
            'subject_count' => count($subjectTerms),
            'keyword_count' => count($metadata['keywords']),
        ]);

        return redirect()
            ->route('dashboard.deposits.wizard.files', $item->id)
            ->with('status', 'Subjects & keywords berhasil disimpan.');
    }

    public function wizardFiles(Request $request, Item $item): View
    {
        $this->ensureOwner($request, $item);

        return view('dashboard.deposits.wizard.files', [
            'item' => $item->load('files'),
        ]);
    }

    public function storeWizardFile(Request $request, Item $item): RedirectResponse
    {
        $this->ensureOwner($request, $item);

        $validated = $request->validate([
            'uploaded_file' => ['required', 'file', 'mimes:pdf', 'max:30720'],
            'label' => ['required', 'string', 'max:64'],
            'access' => ['required', 'in:open,embargo'],
            'embargo_until' => ['nullable', 'date', 'required_if:access,embargo'],
        ]);

        /** @var UploadedFile $uploadedFile */
        $uploadedFile = $validated['uploaded_file'];
        $storedPath = $uploadedFile->storeAs(
            'items/' . $item->slug,
            now()->format('YmdHis') . '_' . Str::slug(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.pdf',
            'local'
        );

        if (($validated['label'] ?? '') === 'primary') {
            $item->files()->where('label', 'primary')->update(['label' => 'attachment']);
        }

        File::query()->create([
            'item_id' => $item->id,
            'path' => $storedPath,
            'mime' => $uploadedFile->getClientMimeType() ?: 'application/pdf',
            'size' => $uploadedFile->getSize() ?: 0,
            'checksum' => hash_file('sha256', $uploadedFile->getRealPath()),
            'access' => $validated['access'],
            'embargo_until' => $validated['embargo_until'] ?? null,
            'label' => $validated['label'],
        ]);

        $this->logActivity($item, $request, 'file_uploaded', $item->workflow_state, $item->workflow_state, [
            'label' => $validated['label'],
            'access' => $validated['access'],
        ]);

        return back()->with('status', 'File berhasil diunggah.');
    }

    public function destroyWizardFile(Request $request, Item $item, File $file): RedirectResponse
    {
        $this->ensureOwner($request, $item);

        if ($file->item_id !== $item->id) {
            abort(404);
        }

        if (Storage::disk('local')->exists($file->path)) {
            Storage::disk('local')->delete($file->path);
        }

        $label = $file->label;
        $file->delete();

        $this->logActivity($item, $request, 'file_deleted', $item->workflow_state, $item->workflow_state, [
            'label' => $label,
        ]);

        return back()->with('status', 'File berhasil dihapus.');
    }

    public function updateWizardFile(Request $request, Item $item, File $file): RedirectResponse
    {
        $this->ensureOwner($request, $item);

        if ($file->item_id !== $item->id) {
            abort(404);
        }

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:64'],
            'access' => ['required', 'in:open,embargo'],
            'embargo_until' => ['nullable', 'date', 'required_if:access,embargo'],
        ]);

        $previousAccess = $file->access;
        $previousEmbargoUntil = $file->embargo_until?->format('Y-m-d');

        if (($validated['label'] ?? '') === 'primary') {
            $item->files()->where('label', 'primary')->where('id', '!=', $file->id)->update(['label' => 'attachment']);
        }

        $file->update([
            'label' => $validated['label'],
            'access' => $validated['access'],
            'embargo_until' => $validated['access'] === 'embargo' ? ($validated['embargo_until'] ?? null) : null,
        ]);

        $newAccess = $file->access;
        $newEmbargoUntil = $file->embargo_until?->format('Y-m-d');

        if ($previousAccess !== $newAccess || $previousEmbargoUntil !== $newEmbargoUntil) {
            $this->logActivity($item, $request, 'embargo_changed', $item->workflow_state, $item->workflow_state, [
                'file_id' => $file->id,
                'from_access' => $previousAccess,
                'to_access' => $newAccess,
                'from_embargo_until' => $previousEmbargoUntil,
                'to_embargo_until' => $newEmbargoUntil,
            ]);
        } else {
            $this->logActivity($item, $request, 'file_metadata_edited', $item->workflow_state, $item->workflow_state, [
                'file_id' => $file->id,
                'label' => $file->label,
            ]);
        }

        return back()->with('status', 'Metadata file berhasil diperbarui.');
    }

    public function wizardReview(Request $request, Item $item): View
    {
        $this->ensureOwner($request, $item);
        $item->load(['unit', 'people', 'subjects', 'files']);

        return view('dashboard.deposits.wizard.review', [
            'item' => $item,
            'isReadyForSubmit' => $this->isReadyForSubmit($item),
        ]);
    }

    private function ensureOwner(Request $request, Item $item): void
    {
        if ((string) $item->owner_user_id !== (string) $request->user()?->id) {
            abort(403);
        }
    }

    private function logActivity(
        Item $item,
        Request $request,
        string $action,
        ?WorkflowState $previousState,
        ?WorkflowState $newState,
        array $payload = []
    ): void {
        ItemActivityLog::query()->create([
            'item_id' => $item->id,
            'actor_user_id' => $request->user()?->id,
            'action' => $action,
            'previous_state' => $previousState?->value,
            'new_state' => $newState?->value,
            'payload_jsonb' => $payload,
        ]);
    }

    /**
     * @return list<string>
     */
    private function parseLines(string $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];

        return array_values(array_filter(array_map(static fn ($line) => trim($line), $lines), static fn ($line) => $line !== ''));
    }

    /**
     * @return list<string>
     */
    private function parseCommaSeparated(string $value): array
    {
        $parts = explode(',', $value);

        return array_values(array_filter(array_map(static fn ($part) => trim($part), $parts), static fn ($part) => $part !== ''));
    }

    /**
     * @param  list<string>  $names
     */
    private function syncPeopleByRole(Item $item, array $names, string $role): void
    {
        $item->people()->wherePivot('role', $role)->detach();

        foreach ($names as $index => $name) {
            $person = $this->firstOrCreatePerson($name);
            $item->people()->attach($person->id, [
                'role' => $role,
                'order' => $index + 1,
            ]);
        }
    }

    private function firstOrCreatePerson(string $name): Person
    {
        $existing = Person::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($name)])
            ->first();

        if ($existing) {
            return $existing;
        }

        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'person';
        $counter = 2;

        while (Person::query()->where('slug', $slug)->exists()) {
            $slug = ($baseSlug !== '' ? $baseSlug : 'person') . '-' . $counter;
            $counter++;
        }

        return Person::query()->create([
            'name' => $name,
            'slug' => $slug,
            'identifiers' => null,
        ]);
    }

    private function firstOrCreateSubject(string $term): Subject
    {
        $existing = Subject::query()
            ->whereRaw('LOWER(term) = ?', [Str::lower($term)])
            ->first();

        if ($existing) {
            return $existing;
        }

        $baseSlug = Str::slug($term);
        $slug = $baseSlug !== '' ? $baseSlug : 'subject';
        $counter = 2;

        while (Subject::query()->where('slug', $slug)->exists()) {
            $slug = ($baseSlug !== '' ? $baseSlug : 'subject') . '-' . $counter;
            $counter++;
        }

        return Subject::query()->create([
            'term' => $term,
            'slug' => $slug,
            'scheme' => 'local',
        ]);
    }

    private function isReadyForSubmit(Item $item): bool
    {
        $item->loadMissing(['people', 'subjects', 'files']);

        $hasPrimaryFile = $item->files->contains(fn ($file) => $file->label === 'primary');
        $hasAuthor = $item->people->contains(fn ($person) => $person->pivot?->role === 'author');
        $hasSubject = $item->subjects->isNotEmpty();
        $hasMetadata = filled($item->title) && filled($item->abstract) && filled($item->unit_id);

        return $hasMetadata && $hasAuthor && $hasSubject && $hasPrimaryFile;
    }
}
