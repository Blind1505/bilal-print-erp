<?php

namespace App\Modules\Production\Controllers;

use App\Controllers\BaseController;
use App\Modules\Production\Services\ProductionServices;

class ProductionController extends BaseController
{
    protected ProductionServices $productionService;

    public function __construct()
    {
        $this->productionService = new ProductionServices();
    }

    public function index()
    {
        $data = [
            'title' => 'Production',
            'workRows' => $this->productionService->getOperatorWorkList(),
            'weeklySummary' => $this->productionService->getOperatorWeeklySummary(),
        ];

        return view('App\Modules\Production\Views\index', $data);
    }

    public function updateStatus()
    {
        $detailId = (int) $this->request->getPost('detail_id');

        $nextStatus = trim(
            (string) $this->request->getPost('status_produksi')
        );

        if ($detailId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Detail pekerjaan tidak valid.',
            ]);
        }

        try {
            // UPDATE PROGRES CETAK (jumlah aktual, satuan kali)
            if ($nextStatus === 'progress') {
                $rawPrintedCount = trim((string) $this->request->getPost('printed_count'));
                if ($rawPrintedCount === '' || !preg_match('/^\d+$/', $rawPrintedCount)) {
                    return $this->response->setStatusCode(422)->setJSON([
                        'success' => false,
                        'message' => 'Jumlah aktual wajib berupa bilangan bulat.',
                    ]);
                }
                $result = $this->productionService->updatePrintProgress($detailId, (int) $rawPrintedCount);
                return $this->jsonResponse($result);
            }

            // TIFF READY -> ANTRI
            if ($nextStatus === 'ripping') {
                $result = $this->productionService
                    ->moveTiffReadyToAntri($detailId);

                return $this->jsonResponse($result);
            }

            // ANTRI -> CETAK (target jumlah cetak)
            if ($nextStatus === 'cetak') {
                $rawTargetCount = trim((string) $this->request->getPost('target_count'));
                if ($rawTargetCount === '' || !preg_match('/^[1-9]\d*$/', $rawTargetCount)) {
                    return $this->response->setStatusCode(422)->setJSON([
                        'success' => false,
                        'message' => 'Target jumlah cetak wajib berupa bilangan bulat lebih besar dari 0.',
                    ]);
                }
                $result = $this->productionService->moveAntriToCetak($detailId, (int) $rawTargetCount);
                return $this->jsonResponse($result);
            }

            // SELESAIKAN SATU SESI CETAK
            if ($nextStatus === 'selesai_sesi') {
                $result = $this->productionService
                    ->finishPrintRun($detailId);

                return $this->jsonResponse($result);
            }

            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Aksi tidak valid.',
            ]);
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Production updateStatus: ' . $e->getMessage()
            );

            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status pekerjaan.',
            ]);
        }
    }
    private function jsonResponse(array $data, int $statusCode = 200)
{
    $data['csrfHash'] = csrf_hash();

    return $this->response
        ->setStatusCode($statusCode)
        ->setJSON($data);
}
}
