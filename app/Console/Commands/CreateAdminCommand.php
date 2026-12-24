<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Membuat atau memperbarui akun administrator dari terminal.
 * Kata sandi diketik tersembunyi dan tidak pernah ditampilkan/dicatat.
 */
class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Membuat akun administrator AKBIS baru (kata sandi diketik tersembunyi)';

    public function handle(): int
    {
        $this->components->info('Pembuatan akun administrator AKBIS');

        $name = text(
            label: 'Nama administrator',
            placeholder: 'Administrator',
            default: 'Administrator',
            required: 'Nama administrator wajib diisi.',
            validate: fn (string $value) => mb_strlen(trim($value)) < 2
                ? 'Nama administrator minimal 2 karakter.'
                : null,
        );

        $email = text(
            label: 'Email administrator',
            placeholder: 'nama@akbisbinasehat.ac.id',
            required: 'Email administrator wajib diisi.',
            validate: fn (string $value) => filter_var(trim($value), FILTER_VALIDATE_EMAIL) === false
                ? 'Format alamat email tidak valid.'
                : null,
        );

        $email = mb_strtolower(trim($email));
        $existing = User::query()->where('email', $email)->first();

        if ($existing !== null) {
            $update = confirm(
                label: "Email {$email} sudah terdaftar. Perbarui akun tersebut menjadi administrator dan atur ulang kata sandi?",
                default: false,
            );

            if (! $update) {
                $this->components->warn('Dibatalkan. Tidak ada akun yang diubah.');

                return self::FAILURE;
            }
        }

        $secret = password(
            label: 'Kata sandi (minimal 8 karakter)',
            required: 'Kata sandi wajib diisi.',
            validate: fn (string $value) => mb_strlen($value) < 8
                ? 'Kata sandi minimal 8 karakter.'
                : null,
        );

        password(
            label: 'Konfirmasi kata sandi',
            required: 'Konfirmasi kata sandi wajib diisi.',
            validate: fn (string $value) => $value !== $secret
                ? 'Konfirmasi kata sandi tidak cocok.'
                : null,
        );

        $user = $existing ?? new User();
        $user->name = trim($name);
        $user->email = $email;
        $user->password = $secret;
        $user->is_admin = true;
        $user->save();

        $action = $existing !== null ? 'diperbarui' : 'dibuat';
        $this->components->info("Akun administrator berhasil {$action}: {$email}");

        return self::SUCCESS;
    }
}
