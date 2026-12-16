<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Auth\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Exceptions\DatabaseException;

class CreateOwner extends BaseCommand
{
    protected $group       = 'Bilal ERP';
    protected $name        = 'owner:create';
    protected $description = 'Membuat akun Owner pertama saat tabel users masih kosong.';
    protected $usage       = 'owner:create';

    public function run(array $params)
    {
        $db = db_connect();

        try {
            if (! $db->tableExists('users')) {
                CLI::error('Tabel users belum ada. Jalankan migration terlebih dahulu.');
                return EXIT_ERROR;
            }

            // Hitung semua baris, termasuk soft-deleted, agar bootstrap tidak
            // bisa dipakai untuk membuat ulang akun setelah akun dihapus lunak.
            $userCount = (int) $db->table('users')->countAllResults();

            if ($userCount > 0) {
                CLI::error('Inisialisasi ditolak: tabel users tidak kosong.');
                CLI::write('Tidak ada data yang diubah.');
                return EXIT_ERROR;
            }

            CLI::write('=== Inisialisasi Owner Pertama ===');
            CLI::write('Username akun akan dibuat sebagai: owner');
            CLI::write('Masukkan password langsung di terminal (minimal 12 karakter).');

            $name = trim(CLI::prompt('Nama Owner', 'Owner'));
            if ($name === '' || mb_strlen($name) > 100) {
                CLI::error('Nama wajib diisi dan maksimal 100 karakter.');
                return EXIT_ERROR;
            }

            $password = CLI::prompt('Password', null, 'required|min_length[12]');
            $confirmation = CLI::prompt('Ulangi password', null, 'required');

            if (! hash_equals($password, $confirmation)) {
                CLI::error('Konfirmasi password tidak cocok. Akun tidak dibuat.');
                return EXIT_ERROR;
            }

            $model = new UserModel();
            $inserted = $model->insert([
                'name'      => $name,
                'username'  => 'owner',
                'password'  => password_hash($password, PASSWORD_DEFAULT),
                'role'      => 'owner',
                'is_active' => 1,
                'mesin_id'  => null,
            ]);

            if ($inserted === false) {
                CLI::error('Akun Owner gagal dibuat. Periksa log aplikasi.');
                return EXIT_ERROR;
            }

            CLI::write('Akun Owner berhasil dibuat.', 'green');
            CLI::write('Silakan login melalui halaman /login.');
            return EXIT_SUCCESS;
        } catch (DatabaseException $e) {
            log_message('error', 'Owner bootstrap gagal: {message}', ['message' => $e->getMessage()]);
            CLI::error('Terjadi kesalahan database. Akun tidak dipastikan berhasil dibuat; periksa log aplikasi.');
            return EXIT_ERROR;
        }
    }
}
