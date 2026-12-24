<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateDirectorMessageRequest;
use App\Models\DirectorMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

/**
 * Pengelolaan sambutan direktur (satu data utama) beserta fotonya.
 */
class DirectorMessageController extends Controller
{
    use ManagesUploads;

    private const IMAGE_DIR = 'direktur';

    public function edit(): View
    {
        $greeting = DirectorMessage::current() ?? new DirectorMessage([
            'name' => '',
            'position' => '',
            'title' => '',
            'body' => '',
            'image' => null,
        ]);

        return view('admin.sambutan', [
            'greeting' => $greeting,
        ]);
    }

    public function update(UpdateDirectorMessageRequest $request): RedirectResponse
    {
        $greeting = DirectorMessage::query()->orderBy('id')->first() ?? new DirectorMessage();
        $data = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $greeting->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $this->storeUploadedImage($request->file('image'), self::IMAGE_DIR);
                if ($newImage === null) {
                    return back()->withInput()->with('error', $this->uploadErrorMessage('Gagal mengunggah foto direktur.'));
                }
                $data['image'] = $newImage;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
            }

            $greeting->fill($data);
            $greeting->save();
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->deleteUploadedImage($newImage, self::IMAGE_DIR);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan sambutan direktur. Silakan coba lagi.');
        }

        if (($newImage !== null || $request->boolean('remove_image')) && $oldImage !== $newImage) {
            $this->deleteUploadedImage($oldImage, self::IMAGE_DIR);
        }

        return redirect()->route('admin.sambutan')->with('success', 'Sambutan direktur berhasil diperbarui.');
    }
}
