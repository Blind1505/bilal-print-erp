<?php

namespace App\Modules\MasterJasa\Controllers;

use App\Controllers\BaseController;
use App\Modules\MasterJasa\Services\MasterJasaService;
use RuntimeException;

class MasterJasaController extends BaseController
{
    protected MasterJasaService $service;

    public function __construct()
    {
        $this->service = new MasterJasaService();
    }


    /**
     * Halaman daftar Master Jasa.
     */
    public function index()
    {
        $data = [
            'jasa' => $this->service->getAll(),
        ];

        return view(
            'App\Modules\MasterJasa\Views\index',
            $data
        );
    }


    /**
     * Halaman tambah jasa.
     */
    public function create()
    {
        return view(
            'App\Modules\MasterJasa\Views\create'
        );
    }


    /**
     * Simpan jasa baru.
     */
    public function store()
    {
        $data = [
            'nama_jasa' => $this->request->getPost('nama_jasa'),
            'harga'     => $this->request->getPost('harga'),
        ];


        try {

            $this->service->create($data);

            return redirect()
                ->to(site_url('master-jasa'))
                ->with(
                    'success',
                    'Jasa berhasil ditambahkan.'
                );

        } catch (RuntimeException $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );

        }
    }


    /**
     * Nonaktifkan jasa.
     */
    public function deactivate(int $id)
    {
        try {

            $this->service->deactivate($id);

            return redirect()
                ->to(site_url('master-jasa'))
                ->with(
                    'success',
                    'Jasa berhasil dinonaktifkan.'
                );

        } catch (RuntimeException $e) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );

        }
    }
/**
 * Halaman ubah harga jasa.
 */
public function editPrice(int $id)
{
    $jasa = $this->service->find($id);

    if (!$jasa) {

        return redirect()
            ->to(site_url('master-jasa'))
            ->with(
                'error',
                'Data jasa tidak ditemukan.'
            );
    }


    if ($jasa['status'] !== 'aktif') {

        return redirect()
            ->to(site_url('master-jasa'))
            ->with(
                'error',
                'Harga jasa ini sudah tidak aktif.'
            );
    }


    return view(
        'App\Modules\MasterJasa\Views\change-price',
        [
            'jasa' => $jasa,
        ]
    );
}

    /**
     * Ubah harga jasa.
     *
     * Harga lama tidak diubah.
     * Service akan membuat record harga baru.
     */
    public function changePrice(int $id)
    {
        $hargaBaru = (float) $this->request->getPost('harga');


        try {

            $this->service->changePrice(
                $id,
                $hargaBaru
            );

            return redirect()
                ->to(site_url('master-jasa'))
                ->with(
                    'success',
                    'Harga jasa berhasil diperbarui.'
                );

        } catch (RuntimeException $e) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );

        }
    }

    /**
 * Menampilkan riwayat harga jasa.
 */
public function history(int $id)
{
    $jasa = $this->service->find($id);

    if (!$jasa) {
        return redirect()
            ->to(site_url('master-jasa'))
            ->with(
                'error',
                'Data jasa tidak ditemukan.'
            );
    }

    $history = $this->service->getHistory(
        $jasa['nama_jasa']
    );

    return view(
        'App\Modules\MasterJasa\Views\history',
        [
            'jasa'    => $jasa,
            'history' => $history,
        ]
    );
}
}