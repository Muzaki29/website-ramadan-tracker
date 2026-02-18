<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTilawahLogRequest;
use App\Http\Requests\UpdateTilawahLogRequest;
use App\Models\TilawahLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TilawahLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = TilawahLog::where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->paginate(10);

        return \view('tilawah-logs.index', [
            'logs' => $logs,
        ]);
    }

    public function store(StoreTilawahLogRequest $request): RedirectResponse
    {
        $data = $request->validated();

        TilawahLog::create([
            'user_id' => $request->user()->id,
            'date' => \now()->toDateString(),
            'surah' => $data['surah'] ?? null,
            'pages' => $data['pages'],
        ]);

        return \redirect()
            ->route('tilawah-logs.index')
            ->with('success', 'Log tilawah berhasil ditambahkan.');
    }

    public function create(): View
    {
        return \view('tilawah-logs.create');
    }

    public function update(UpdateTilawahLogRequest $request, TilawahLog $tilawahLog): RedirectResponse
    {
        if ($tilawahLog->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        $tilawahLog->update($request->validated());

        return \redirect()
            ->route('tilawah-logs.index')
            ->with('success', 'Log tilawah berhasil diperbarui.');
    }

    public function edit(Request $request, TilawahLog $tilawahLog): View
    {
        if ($tilawahLog->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        return \view('tilawah-logs.edit', [
            'log' => $tilawahLog,
        ]);
    }

    public function destroy(Request $request, TilawahLog $tilawahLog): RedirectResponse
    {
        if ($tilawahLog->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        $tilawahLog->delete();

        return \redirect()
            ->route('tilawah-logs.index')
            ->with('success', 'Log tilawah berhasil dihapus.');
    }

    public function show(Request $request, TilawahLog $tilawahLog): RedirectResponse
    {
        if ($tilawahLog->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        return \redirect()->route('tilawah-logs.edit', $tilawahLog);
    }
}
