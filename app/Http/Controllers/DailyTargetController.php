<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDailyTargetRequest;
use App\Http\Requests\UpdateDailyTargetRequest;
use App\Models\DailyTarget;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use function abort;
use function now;
use function redirect;
use function view;

class DailyTargetController extends Controller
{
    public function index(Request $request): View
    {
        $targets = DailyTarget::where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->orderBy('title')
            ->paginate(10);

        return \view('daily-targets.index', [
            'targets' => $targets,
        ]);
    }

    public function store(StoreDailyTargetRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DailyTarget::create([
            'user_id' => $request->user()->id,
            'date' => \now()->toDateString(),
            'title' => $data['title'],
            'amount' => $data['amount'],
            'completed' => 0,
            'unit' => $data['unit'],
        ]);

        return \redirect()
            ->route('daily-targets.index')
            ->with('success', 'Target harian berhasil ditambahkan.');
    }

    public function create(): View
    {
        return \view('daily-targets.create');
    }

    public function update(UpdateDailyTargetRequest $request, DailyTarget $dailyTarget): RedirectResponse
    {
        if ($dailyTarget->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        $dailyTarget->update($request->validated());

        return \redirect()
            ->route('daily-targets.index')
            ->with('success', 'Target harian berhasil diperbarui.');
    }

    public function edit(Request $request, DailyTarget $dailyTarget): View
    {
        if ($dailyTarget->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        return \view('daily-targets.edit', [
            'target' => $dailyTarget,
        ]);
    }

    public function destroy(Request $request, DailyTarget $dailyTarget): RedirectResponse
    {
        if ($dailyTarget->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        $dailyTarget->delete();

        return \redirect()
            ->route('daily-targets.index')
            ->with('success', 'Target harian berhasil dihapus.');
    }

    public function show(Request $request, DailyTarget $dailyTarget): RedirectResponse
    {
        if ($dailyTarget->getAttribute('user_id') !== $request->user()->id) {
            \abort(403);
        }

        return \redirect()->route('daily-targets.edit', $dailyTarget);
    }
}
