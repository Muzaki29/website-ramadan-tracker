<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use function abort;
use function now;
use function redirect;
use function view;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $notes = Note::where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->paginate(10);

        return \view('notes.index', [
            'notes' => $notes,
        ]);
    }

    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Note::create([
            'user_id' => $request->user()->id,
            'date' => \now()->toDateString(),
            'content' => $data['content'],
        ]);

        return \redirect()
            ->route('notes.index')
            ->with('success', 'Catatan berhasil ditambahkan.');
    }

    public function create(): View
    {
        return \view('notes.create');
    }

    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        if ($note->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        $note->update($request->validated());

        return \redirect()
            ->route('notes.index')
            ->with('success', 'Catatan berhasil diperbarui.');
    }

    public function edit(Request $request, Note $note): View
    {
        if ($note->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        return \view('notes.edit', [
            'note' => $note,
        ]);
    }

    public function destroy(Request $request, Note $note): RedirectResponse
    {
        if ($note->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        $note->delete();

        return \redirect()
            ->route('notes.index')
            ->with('success', 'Catatan berhasil dihapus.');
    }

    public function show(Request $request, Note $note): RedirectResponse
    {
        if ($note->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        return \redirect()->route('notes.edit', $note);
    }
}
