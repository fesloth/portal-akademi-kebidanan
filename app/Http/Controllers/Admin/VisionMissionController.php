<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateVisionMissionRequest;
use App\Models\VisionMission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

/**
 * Pengelolaan visi, misi, dan nilai institusi (satu data utama).
 */
class VisionMissionController extends Controller
{
    public function edit(): View
    {
        $visionMission = VisionMission::current() ?? new VisionMission([
            'vision' => '',
            'missions' => [],
            'core_values' => [],
        ]);

        return view('admin.visi-misi', [
            'visionMission' => [
                'vision' => $visionMission->vision ?? '',
                'missions' => array_values($visionMission->missions ?? []),
                'values' => array_values($visionMission->core_values ?? []),
            ],
        ]);
    }

    public function update(UpdateVisionMissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $missions = array_values(array_filter(
            array_map(static fn ($m) => trim((string) $m), $validated['missions']),
            static fn (string $m) => $m !== ''
        ));

        $coreValues = array_values(array_filter(
            array_map(static fn ($value) => [
                'title' => trim((string) ($value['title'] ?? '')),
                'description' => trim((string) ($value['description'] ?? '')),
            ], $validated['core_values'] ?? []),
            static fn (array $value) => $value['title'] !== '' && $value['description'] !== ''
        ));

        $visionMission = VisionMission::query()->orderBy('id')->first() ?? new VisionMission();

        try {
            $visionMission->fill([
                'vision' => $validated['vision'],
                'missions' => $missions,
                'core_values' => $coreValues,
            ]);
            $visionMission->save();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan visi dan misi. Silakan coba lagi.');
        }

        return redirect()->route('admin.visi-misi')->with('success', 'Visi dan misi berhasil diperbarui.');
    }
}
