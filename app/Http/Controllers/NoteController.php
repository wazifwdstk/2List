<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = $request->user()->notes()
            ->with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->q . '%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)
                    ->orWhere('content', 'like', $term));
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->category))
            ->orderByDesc('is_pinned')
            ->latest('updated_at')
            ->paginate(9)
            ->withQueryString();

        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('notes.index', compact('notes', 'categories'));
    }

    public function create(Request $request)
    {
        return view('notes.create', [
            'note' => new Note(),
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['is_pinned'] = $request->boolean('is_pinned');

        $request->user()->notes()->create($data);

        return redirect()->route('notes.index')->with('success', 'Note created.');
    }

    public function show(Note $note)
    {
        $this->authorizeOwner($note);

        return view('notes.show', compact('note'));
    }

    public function edit(Request $request, Note $note)
    {
        $this->authorizeOwner($note);

        return view('notes.edit', [
            'note' => $note,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $this->authorizeOwner($note);

        $data = $this->validated($request);
        $data['is_pinned'] = $request->boolean('is_pinned');

        $note->update($data);

        return redirect()->route('notes.index')->with('success', 'Note updated.');
    }

    public function destroy(Note $note)
    {
        $this->authorizeOwner($note);

        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note deleted.');
    }

    public function togglePin(Note $note)
    {
        $this->authorizeOwner($note);

        $note->update(['is_pinned' => ! $note->is_pinned]);

        return back();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
        ]);
    }

    private function authorizeOwner(Note $note): void
    {
        abort_if($note->user_id !== auth()->id(), 403);
    }
}
