<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateInstitutionProfileRequest;
use App\Models\InstitutionProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

/**
 * Pengelolaan profil institusi (satu data utama).
 */
class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profil', [
            'profile' => InstitutionProfile::current(),
        ]);
    }

    public function update(UpdateInstitutionProfileRequest $request): RedirectResponse
    {
        $profile = InstitutionProfile::query()->orderBy('id')->first() ?? new InstitutionProfile();

        try {
            $profile->fill($request->validated());
            $profile->save();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan profil institusi. Silakan coba lagi.');
        }

        return redirect()->route('admin.profil')->with('success', 'Profil institusi berhasil diperbarui.');
    }
}
