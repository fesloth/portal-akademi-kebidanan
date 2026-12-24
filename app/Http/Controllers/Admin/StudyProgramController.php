<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * CRUD program studi pada panel admin.
 */
class StudyProgramController extends Controller
{
    use ManagesUploads;

    private const PER_PAGE = 6;

    private const IMAGE_DIR = 'program-studi';

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = StudyProgram::query();
        if ($search !== '') {
            $query->whereLike('name', '%'.$search.'%');
        }

        return view('admin.program-studi', [
            'programs' => $query->orderBy('id')->paginate(self::PER_PAGE)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.program-studi-form', [
            'item' => new StudyProgram(['level' => StudyProgram::LEVELS[0]]),
            'levels' => StudyProgram::LEVELS,
        ]);
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $this->storeUploadedImage($request->file('image'), self::IMAGE_DIR);
                if ($newImage === null) {
                    return back()->withInput()->with('error', $this->uploadErrorMessage('Gagal mengunggah foto program studi.'));
                }
                $data['image'] = $newImage;
            }
            StudyProgram::query()->create($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->deleteUploadedImage($newImage, self::IMAGE_DIR);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan program studi. Silakan coba lagi.');
        }

        return redirect()->route('admin.program-studi')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.program-studi-form', [
            'item' => $studyProgram,
            'levels' => StudyProgram::LEVELS,
        ]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $studyProgram->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $this->storeUploadedImage($request->file('image'), self::IMAGE_DIR);
                if ($newImage === null) {
                    return back()->withInput()->with('error', $this->uploadErrorMessage('Gagal mengunggah foto program studi.'));
                }
                $data['image'] = $newImage;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
            }
            $studyProgram->update($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->deleteUploadedImage($newImage, self::IMAGE_DIR);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal memperbarui program studi. Silakan coba lagi.');
        }

        if (($newImage !== null || $request->boolean('remove_image')) && $oldImage !== $newImage) {
            $this->deleteUploadedImage($oldImage, self::IMAGE_DIR);
        }

        return redirect()->route('admin.program-studi')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $image = $studyProgram->image;

        try {
            $studyProgram->delete();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.program-studi')->with('error', 'Gagal menghapus program studi. Silakan coba lagi.');
        }

        $this->deleteUploadedImage($image, self::IMAGE_DIR);

        return redirect()->route('admin.program-studi')->with('success', 'Program studi berhasil dihapus.');
    }
}
