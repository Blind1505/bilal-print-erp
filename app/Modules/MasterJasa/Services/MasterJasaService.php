<?php

namespace App\Modules\MasterJasa\Services;

use App\Modules\MasterJasa\Models\MasterJasaModel;
use RuntimeException;

class MasterJasaService
{
    protected MasterJasaModel $model;

    public function __construct()
    {
        $this->model = new MasterJasaModel();
    }


    /**
     * Ambil seluruh jasa.
     */
    public function getAll(): array
    {
        return $this->model
            ->orderBy('nama_jasa', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }


    /**
     * Ambil jasa yang masih aktif.
     *
     * Digunakan oleh dropdown di halaman Order.
     */
    public function getActive(): array
    {
        return $this->model
            ->where('status', 'aktif')
            ->orderBy('nama_jasa', 'ASC')
            ->findAll();
    }


    /**
     * Ambil satu jasa berdasarkan ID.
     */
    public function find(int $id): ?array
    {
        return $this->model->find($id);
    }


    /**
     * Buat jasa baru.
     */
    public function create(array $data): int
    {
        $namaJasa = trim($data['nama_jasa'] ?? '');
        $harga    = (float) ($data['harga'] ?? 0);


        if ($namaJasa === '') {
            throw new RuntimeException(
                'Nama jasa wajib diisi.'
            );
        }


        if ($harga < 0) {
            throw new RuntimeException(
                'Harga jasa tidak boleh negatif.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Pastikan tidak ada jasa aktif dengan nama yang sama.
        |--------------------------------------------------------------------------
        */

        $existing = $this->model
            ->where('nama_jasa', $namaJasa)
            ->where('status', 'aktif')
            ->first();


        if ($existing) {
            throw new RuntimeException(
                'Jasa dengan nama tersebut masih aktif.'
            );
        }


        $this->model->insert([
            'nama_jasa' => $namaJasa,
            'harga'     => $harga,
            'status'    => 'aktif',
        ]);


        return (int) $this->model->getInsertID();
    }


    
/**
 * Ubah harga jasa dengan membuat record baru.
 *
 * Record lama dinonaktifkan.
 * Record baru dibuat dalam satu transaksi.
 */
public function changePrice(
    int $id,
    $hargaBaru
): int {

    // Validasi harga sebelum transaksi.
    if (!is_numeric($hargaBaru)) {
        throw new RuntimeException(
            'Format harga tidak valid.'
        );
    }

    $hargaBaru = (float) $hargaBaru;

    if (!is_finite($hargaBaru) || $hargaBaru <= 0) {
        throw new RuntimeException(
            'Harga jasa tidak boleh negatif atau tidak valid.'
        );
    }

    $db = \Config\Database::connect();

    try {

        $db->transBegin();

        // Kunci record agar tidak diubah bersamaan.
        $jasaLama = $db->query(
            'SELECT * FROM master_jasa WHERE id = ? FOR UPDATE',
            [$id]
        )->getRowArray();

        if (!$jasaLama) {
            throw new RuntimeException(
                'Data jasa tidak ditemukan.'
            );
        }

        if ($jasaLama['status'] !== 'aktif') {
            throw new RuntimeException(
                'Harga jasa ini sudah tidak aktif.'
            );
        }

        // Nonaktifkan harga lama.
        $updated = $this->model->update($id, [
            'status' => 'nonaktif',
        ]);

        if ($updated === false) {
            throw new RuntimeException(
                'Gagal menonaktifkan harga lama.'
            );
        }
        

        // Buat record harga baru.
        $newId = $this->model->insert([
            'nama_jasa' => $jasaLama['nama_jasa'],
            'harga'     => $hargaBaru,
            'status'    => 'aktif',
        ]);

        if ($newId === false) {
            throw new RuntimeException(
                'Gagal membuat harga baru.'
            );
        }

        if ($db->transStatus() === false) {
            throw new RuntimeException(
                'Transaksi perubahan harga gagal.'
            );
        }

        if (!$db->transCommit()) {
    throw new RuntimeException(
        'Gagal menyimpan transaksi perubahan harga.'
    );
}

return (int) $newId;

    } catch (\Throwable $e) {

        $db->transRollback();

        if ($e instanceof RuntimeException) {
            throw $e;
        }

        throw new RuntimeException(
            'Terjadi kesalahan saat memperbarui harga jasa.',
            0,
            $e
        );
    }
}



    /**
     * Nonaktifkan jasa.
     */
    public function deactivate(int $id): bool
    {
        $jasa = $this->model->find($id);


        if (!$jasa) {
            throw new RuntimeException(
                'Data jasa tidak ditemukan.'
            );
        }


        return $this->model->update($id, [
            'status' => 'nonaktif',
        ]);
    }

    /**
 * Ambil seluruh riwayat harga berdasarkan nama jasa.
 */
public function getHistory(string $namaJasa): array
{
    return $this->model
        ->where('nama_jasa', $namaJasa)
        ->orderBy('id', 'DESC')
        ->findAll();
}
}