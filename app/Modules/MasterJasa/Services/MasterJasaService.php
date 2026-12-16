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
     */
    public function changePrice(
        int $id,
        float $hargaBaru
    ): int {

        if ($hargaBaru < 0) {
            throw new RuntimeException(
                'Harga jasa tidak boleh negatif.'
            );
        }


        $jasaLama = $this->model->find($id);


        if (!$jasaLama) {
            throw new RuntimeException(
                'Data jasa tidak ditemukan.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Nonaktifkan harga lama.
        |--------------------------------------------------------------------------
        */

        $this->model->update($id, [
            'status' => 'nonaktif',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Buat record harga baru.
        |--------------------------------------------------------------------------
        */

        $this->model->insert([
            'nama_jasa' => $jasaLama['nama_jasa'],
            'harga'     => $hargaBaru,
            'status'    => 'aktif',
        ]);


        return (int) $this->model->getInsertID();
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