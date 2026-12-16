<?php

namespace App\Modules\Order\Controllers;

use App\Controllers\BaseController;
use App\Modules\Customer\Services\CustomerService;
use App\Modules\Customer\Models\CustomerModel;
use App\Modules\Order\Models\OrderModel;
use App\Modules\MasterJasa\Models\MasterJasaModel;
use App\Modules\Order\Models\OrderDtfDetailModel;
use App\Modules\Order\Models\OrderDtfDetailJasaModel;
use App\Modules\Order\Models\MasterMesinModel;
use App\Modules\Order\Services\OrderService;


class OrderController extends BaseController
{
    protected CustomerService $customerService;
    protected CustomerModel $customerModel;
    protected OrderModel $orderModel;
    protected MasterJasaModel $masterJasaModel;
    protected OrderDtfDetailModel $orderDtfDetailModel;
    protected OrderDtfDetailJasaModel $orderDtfDetailJasaModel;
    protected MasterMesinModel $masterMesinModel;
    protected OrderService $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService();
        $this->customerService = new CustomerService();
        $this->customerModel = new CustomerModel();
        $this->orderModel = new OrderModel();
        $this->masterJasaModel = new MasterJasaModel();
        $this->orderDtfDetailModel = new OrderDtfDetailModel();
        $this->orderDtfDetailJasaModel = new OrderDtfDetailJasaModel();
        $this->masterMesinModel = new MasterMesinModel();   
    }

    public function index()
    {
        $data = [
    'adminWorkRows' => $this->orderService->getAdminWorkList(),
    'orderRows'     => $this->orderService->getOrderList(),

    'masterJasa' => $this->masterJasaModel
        ->where('status', 'aktif')
        ->orderBy('nama_jasa', 'ASC')
        ->findAll(),

    'masterMesin' => $this->masterMesinModel
        ->where('status', 'aktif')
        ->orderBy('id', 'ASC')
        ->findAll(),
];

        return view(
            'App\Modules\Order\Views\index',
            $data
        );
    }

    public function detail($id)
    {
        $order = $this->orderModel->find($id);

        if (!$order) {
            return redirect()
                ->to(site_url('order'))
                ->with('error', 'Order tidak ditemukan.');
        }

        $customer = null;

        if (!empty($order['customer_id'])) {
            $customer = $this->customerModel->find(
                $order['customer_id']
            );
        }

        $dtfDetails = $this->orderDtfDetailModel
            ->where('order_id', $id)
            ->findAll();

        foreach ($dtfDetails as &$detail) {

            $jasaList = $this->orderDtfDetailJasaModel
                ->where(
                    'order_dtf_detail_id',
                    $detail['id']
                )
                ->findAll();

            foreach ($jasaList as &$jasa) {

                $masterJasa = $this->masterJasaModel
                    ->find($jasa['master_jasa_id']);

                $jasa['nama_jasa'] =
                    $masterJasa['nama_jasa'] ?? '-';
            }

            unset($jasa);

            $detail['jasa_list'] = $jasaList;
        }

        unset($detail);

        $data = [
            'order'      => $order,
            'customer'   => $customer,
            'dtfDetails' => $dtfDetails,
        ];

        return view(
            'App\Modules\Order\Views\detail',
            $data
        );
    }

    public function createOrder()
    {
        $data = [
            'customers' => $this->customerService->getAll(),

            'masterJasa' => $this->masterJasaModel
                ->where('status', 'aktif')
                ->findAll(),
            'masterMesin' => $this->masterMesinModel
                ->where('status', 'aktif')
                ->findAll(),
        ];

        return view(
            'App\Modules\Order\Views\create',
            $data
        );
    }

    public function store()
    {
        // Validasi seluruh input header sebelum transaksi atau file dibuat.
        $customerId = $this->request->getPost('customer_id');
        $orderTypeRaw = $this->request->getPost('order_type');
        $channelRaw = $this->request->getPost('channel');
        $externalOrderIdRaw = $this->request->getPost('external_order_id');
        $orderDateRaw = $this->request->getPost('order_date');
        if (!is_string($orderTypeRaw) || !is_string($channelRaw) || !is_string($orderDateRaw)
            || (!is_string($externalOrderIdRaw) && $externalOrderIdRaw !== null)
            || (!is_string($customerId) && !is_int($customerId))) {
            return redirect()->back()->withInput()->with('error', 'Format data order tidak valid.');
        }
        $orderType = $orderTypeRaw;
        $channel = $channelRaw;
        $externalOrderId = trim((string) $externalOrderIdRaw);
        $orderDate = $orderDateRaw;
        $newCustomerNameRaw = $this->request->getPost('new_customer_name');
        $newCustomerPhoneRaw = $this->request->getPost('new_customer_phone');
        $newCustomerAddressRaw = $this->request->getPost('new_customer_address');
        $notesRaw = $this->request->getPost('notes');
        if ((!is_string($newCustomerNameRaw) && $newCustomerNameRaw !== null)
            || (!is_string($newCustomerPhoneRaw) && $newCustomerPhoneRaw !== null)
            || (!is_string($newCustomerAddressRaw) && $newCustomerAddressRaw !== null)
            || (!is_string($notesRaw) && $notesRaw !== null)) {
            return redirect()->back()->withInput()->with('error', 'Format data customer atau catatan tidak valid.');
        }
        $newCustomerName = trim((string) $newCustomerNameRaw);
        $newCustomerPhone = trim((string) $newCustomerPhoneRaw);
        $newCustomerAddress = trim((string) $newCustomerAddressRaw);

        if (!in_array($orderType, ['dtf', 'kaos_polos', 'full_order', 'kaos_anak', 'jogger'], true)) {
            return redirect()->back()->withInput()->with('error', 'Jenis order tidak valid.');
        }
        if (!in_array($channel, ['offline', 'shopee'], true)) {
            return redirect()->back()->withInput()->with('error', 'Channel order tidak valid.');
        }
        $date = \DateTime::createFromFormat('!Y-m-d', $orderDate);
        if (!$date || $date->format('Y-m-d') !== $orderDate) {
            return redirect()->back()->withInput()->with('error', 'Tanggal order tidak valid.');
        }
        if ($channel === 'shopee' && $externalOrderId === '') {
            return redirect()->back()->withInput()->with('error', 'Nomor order Shopee wajib diisi.');
        }
        if (strlen($externalOrderId) > 100) {
            return redirect()->back()->withInput()->with('error', 'Nomor order eksternal maksimal 100 karakter.');
        }
        if ($channel === 'offline') {
            $externalOrderId = '';
        }
        if ($customerId === 'new') {
            if ($newCustomerName === '' || mb_strlen($newCustomerName) > 150) {
                return redirect()->back()->withInput()->with('error', 'Nama customer baru wajib diisi dan maksimal 150 karakter.');
            }
            if (mb_strlen($newCustomerPhone) > 30) {
                return redirect()->back()->withInput()->with('error', 'Nomor HP customer maksimal 30 karakter.');
            }
        } elseif (!ctype_digit((string) $customerId) || (int) $customerId <= 0 || !$this->customerModel->find((int) $customerId)) {
            return redirect()->back()->withInput()->with('error', 'Customer yang dipilih tidak valid.');
        }
        if (mb_strlen((string) $notesRaw) > 5000) {
            return redirect()->back()->withInput()->with('error', 'Catatan order maksimal 5.000 karakter.');
        }
        if ($channel === 'shopee' && $this->orderModel->where('channel', 'shopee')->where('external_order_id', $externalOrderId)->first()) {
            return redirect()->back()->withInput()->with('error', 'Nomor order Shopee tersebut sudah pernah digunakan.');
        }

        $db = \Config\Database::connect();

        /*
         * DATA DTF
         */
        $dtfNamaCetakan = $this->request->getPost('dtf_nama_cetakan') ?? [];
        $dtfLayout = $this->request->getPost('dtf_layout') ?? [];
        $dtfJumlahCetak = $this->request->getPost('dtf_jumlah_cetak') ?? [];
        $dtfTotalCetak = $this->request->getPost('dtf_total_cetak') ?? [];
        $dtfStatusCetakan = $this->request->getPost('dtf_status_cetakan') ?? [];
        $dtfJasa = $this->request->getPost('dtf_jasa') ?? [];
        $dtfPreviewImage = $this->request->getPost('dtf_preview_image') ?? [];

        if ($orderType === 'dtf') {
            foreach ([$dtfNamaCetakan, $dtfLayout, $dtfJumlahCetak, $dtfTotalCetak, $dtfStatusCetakan, $dtfJasa, $dtfPreviewImage] as $postedRows) {
                if (!is_array($postedRows)) {
                    return redirect()->back()->withInput()->with('error', 'Struktur data detail DTF tidak valid.');
                }
            }
            if (count($dtfNamaCetakan) > 50) {
                return redirect()->back()->withInput()->with('error', 'Maksimal 50 detail cetakan dalam satu order.');
            }
            foreach ($dtfNamaCetakan as $i => $name) {
                if (!is_string($name) && !is_numeric($name)) {
                    return redirect()->back()->withInput()->with('error', 'Nama cetakan pada baris ' . ($i + 1) . ' tidak valid.');
                }
                if (isset($dtfLayout[$i]) && !is_string($dtfLayout[$i]) && !is_numeric($dtfLayout[$i])) {
                    return redirect()->back()->withInput()->with('error', 'Format layout pada baris ' . ($i + 1) . ' tidak valid.');
                }
                if (isset($dtfJumlahCetak[$i]) && !is_string($dtfJumlahCetak[$i]) && !is_numeric($dtfJumlahCetak[$i])) {
                    return redirect()->back()->withInput()->with('error', 'Format jumlah cetak pada baris ' . ($i + 1) . ' tidak valid.');
                }
                if (isset($dtfPreviewImage[$i]) && !is_string($dtfPreviewImage[$i])) {
                    return redirect()->back()->withInput()->with('error', 'Format preview screenshot pada baris ' . ($i + 1) . ' tidak valid.');
                }
                $name = trim((string) $name);
                $layoutRaw = trim((string) ($dtfLayout[$i] ?? ''));
                $qtyRaw = trim((string) ($dtfJumlahCetak[$i] ?? ''));
                if ($name === '' && $layoutRaw === '' && $qtyRaw === '') continue;
                if ($name === '' || mb_strlen($name) > 255) {
                    return redirect()->back()->withInput()->with('error', 'Nama cetakan wajib diisi dan maksimal 255 karakter (baris ' . ($i + 1) . ').');
                }
                if (!preg_match('/^\d{1,8}(?:[.,]\d{1,2})?$/', $layoutRaw) || (float) str_replace(',', '.', $layoutRaw) <= 0) {
                    return redirect()->back()->withInput()->with('error', 'Layout harus berupa angka positif maksimal 2 desimal (baris ' . ($i + 1) . ').');
                }
                if (!ctype_digit($qtyRaw) || (int) $qtyRaw < 1 || (int) $qtyRaw > 1000000) {
                    return redirect()->back()->withInput()->with('error', 'Jumlah cetak harus 1 sampai 1.000.000 (baris ' . ($i + 1) . ').');
                }
                if ((float) str_replace(',', '.', $layoutRaw) * (int) $qtyRaw > 99999999.99) {
                    return redirect()->back()->withInput()->with('error', 'Total cetak melebihi kapasitas penyimpanan (baris ' . ($i + 1) . ').');
                }
                $status = $dtfStatusCetakan[$i] ?? 'normal';
                if (!in_array($status, ['normal', 'urgent'], true)) {
                    return redirect()->back()->withInput()->with('error', 'Status cetakan tidak valid (baris ' . ($i + 1) . ').');
                }
                $jasaRows = $dtfJasa[$i + 1] ?? [];
                if (!is_array($jasaRows) || count($jasaRows) > 20) {
                    return redirect()->back()->withInput()->with('error', 'Daftar jasa tidak valid atau melebihi 20 item (baris ' . ($i + 1) . ').');
                }
                $seenJasa = [];
                foreach ($jasaRows as $jasaRow) {
                    if (!is_array($jasaRow)) return redirect()->back()->withInput()->with('error', 'Format jasa tidak valid.');
                    $jid = (string) ($jasaRow['master_jasa_id'] ?? '');
                    $jqty = (string) ($jasaRow['jumlah'] ?? '');
                    if (!ctype_digit($jid) || (int) $jid < 1 || !ctype_digit($jqty) || (int) $jqty < 1 || (int) $jqty > 1000000) {
                        return redirect()->back()->withInput()->with('error', 'Pilihan atau jumlah jasa tidak valid.');
                    }
                    if (isset($seenJasa[$jid])) return redirect()->back()->withInput()->with('error', 'Jasa yang sama tidak boleh dipilih dua kali dalam satu cetakan.');
                    $seenJasa[$jid] = true;
                }
            }
        }

 /*
         * DATA ORDER
         */
      $orderData = [
    'customer_id'       => $customerId,
    'order_date'        => $orderDate,
    'channel'           => $channel,
    'external_order_id' => $externalOrderId !== '' ? $externalOrderId : null,
    'order_type'        => $orderType,
    'catatan'           => $this->request->getPost('notes'),
];
        // Catat file preview agar bisa dibersihkan jika transaksi gagal.
        $createdPreviewFiles = [];

        /*
         * MULAI TRANSACTION
         */
        $db->transBegin();

        try {

            /*
             * CUSTOMER BARU
             */
            if ($customerId === 'new') {

                if ($newCustomerName === '') {
                    throw new \RuntimeException(
                        'Nama customer baru wajib diisi.'
                    );
                }

                $customerData = [
                    'nama'   => $newCustomerName,
                    'no_hp'  => $newCustomerPhone,
                    'alamat' => $newCustomerAddress,
                ];

                $customerId = $this->customerModel->insert(
                    $customerData
                );

                if (!$customerId) {
                    throw new \RuntimeException(
                        'Gagal menyimpan customer baru.'
                    );
                }

                $orderData['customer_id'] = $customerId;
            }

            /*
             * SIMPAN ORDER HEADER
             */
            $orderId = $this->orderModel->insert($orderData);

            if (!$orderId) {
                throw new \RuntimeException(
                    'Gagal menyimpan order.'
                );
            }

            /*
             * SIMPAN DETAIL DTF
             */
            if ($orderType === 'dtf') {

                foreach ($dtfNamaCetakan as $index => $namaCetakan) {

                    $namaCetakan = trim(
                        (string) $namaCetakan
                    );

                    $layoutRaw = trim(
                        (string) ($dtfLayout[$index] ?? '')
                    );

                    $jumlahRaw = trim(
                        (string) ($dtfJumlahCetak[$index] ?? '')
                    );

                    /*
                     * Lewati baris yang benar-benar kosong.
                     */
                    if (
                        $namaCetakan === '' &&
                        $layoutRaw === '' &&
                        $jumlahRaw === ''
                    ) {
                        continue;
                    }

                    /*
                     * KONVERSI DESIMAL
                     *
                     * 0,65 -> 0.65
                     */
                    $layoutValue = str_replace(
                        ',',
                        '.',
                        (string) ($dtfLayout[$index] ?? 0)
                    );

                    $totalCetakValue = str_replace(
                        ',',
                        '.',
                        (string) ($dtfTotalCetak[$index] ?? 0)
                    );

                    $layout = (float) $layoutValue;

                    $jumlahCetak = (int) (
                        $dtfJumlahCetak[$index] ?? 0
                    );

                    $totalCetak = (float) $totalCetakValue;

                    $statusCetakan =
                        $dtfStatusCetakan[$index] ?? 'normal';

                    /*
                     * VALIDASI DETAIL
                     */
                    if ($namaCetakan === '' || mb_strlen($namaCetakan) > 255) {
                        throw new \RuntimeException(
                            'Nama cetakan pada detail DTF wajib diisi.'
                        );
                    }

                    if ($layout <= 0) {
                        throw new \RuntimeException(
                            'Layout cetakan DTF harus lebih dari 0.'
                        );
                    }

                    if ($jumlahCetak < 1) {
                        throw new \RuntimeException(
                            'Jumlah cetak DTF minimal 1.'
                        );
                    }

                    if (!in_array($statusCetakan, ['normal', 'urgent'], true)) {
                        throw new \RuntimeException('Status cetakan tidak valid.');
                    }

                    /*
                     * HITUNG ULANG DI SERVER
                     */
                    $totalCetak = $layout * $jumlahCetak;

                    /*
 * =====================================================
 * PREVIEW SCREENSHOT
 * =====================================================
 */
$previewFileName = null;

$previewData =
    trim(
        (string) ($dtfPreviewImage[$index] ?? '')
    );

if ($previewData !== '') {

    if (strlen($previewData) > 7 * 1024 * 1024) {
        throw new \RuntimeException('Preview screenshot pada Cetakan ' . ($index + 1) . ' melebihi batas 5 MB.');
    }

    /*
     * Pastikan formatnya adalah Data URL gambar.
     */
    if (
        !preg_match(
            '/^data:image\/(png|jpeg|jpg|webp);base64,/i',
            $previewData,
            $matches
        )
    ) {
        throw new \RuntimeException(
            'Format preview screenshot pada Cetakan ' .
            ($index + 1) .
            ' tidak valid.'
        );
    }

    /*
     * Ambil data base64 setelah header Data URL.
     */
    $base64Data = preg_replace(
        '/^data:image\/(png|jpeg|jpg|webp);base64,/i',
        '',
        $previewData
    );

    $imageBinary = base64_decode(
        $base64Data,
        true
    );

    if ($imageBinary === false || strlen($imageBinary) > 5 * 1024 * 1024) {
        throw new \RuntimeException('Preview screenshot pada Cetakan ' . ($index + 1) . ' rusak atau melebihi batas 5 MB.');
    }
    $imageInfo = @getimagesizefromstring($imageBinary);
    $allowedImageTypes = [IMAGETYPE_PNG => 'png', IMAGETYPE_JPEG => 'jpg', IMAGETYPE_WEBP => 'webp'];
    if (!$imageInfo || !isset($allowedImageTypes[$imageInfo[2]])) {
        throw new \RuntimeException('Preview screenshot harus berupa gambar PNG, JPEG, atau WEBP yang valid.');
    }
    $declaredExtension = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
    if ($allowedImageTypes[$imageInfo[2]] !== $declaredExtension) {
        throw new \RuntimeException('Tipe gambar preview tidak sesuai dengan isi file.');
    }

    /*
     * Gunakan ekstensi sesuai MIME.
     */
    $extension = strtolower(
        $matches[1]
    );

    if ($extension === 'jpeg') {
        $extension = 'jpg';
    }

    /*
     * Nama file unik.
     */
    $previewFileName =
        'dtf_' .
        $orderId .
        '_' .
        uniqid('', true) .
        '.' .
        $extension;

    $previewDirectory =
        FCPATH . 'uploads/order_previews/';

    /*
     * Pastikan folder tersedia.
     */
    if (!is_dir($previewDirectory)) {
        if (!mkdir($previewDirectory, 0755, true)) {
            throw new \RuntimeException(
                'Folder preview tidak dapat dibuat.'
            );
        }
    }

    $previewFilePath =
        $previewDirectory .
        $previewFileName;

    /*
     * Simpan file.
     */
    if (
        file_put_contents(
            $previewFilePath,
            $imageBinary
        ) === false
    ) {
        throw new \RuntimeException(
            'Preview screenshot gagal disimpan.'
        );
    }
    $createdPreviewFiles[] = $previewFilePath;
}
                    /*
                     * SIMPAN DETAIL DTF
                     */
                   $detailData = [
    'order_id'         => $orderId,
    'nama_cetakan'     => $namaCetakan,
    'layout'           => $layout,
    'jumlah_cetak'     => $jumlahCetak,
    'total_cetak'      => $totalCetak,
    'status_cetakan'   => $statusCetakan,
    'estimasi_selesai' => null,
    'catatan'          => null,
    'preview_image'     => $previewFileName,

    /*
     * Karena detail sudah lengkap saat Create Order,
     * langsung masuk PDF READY.
     */
    'status_produksi'  => 'pdf_ready',
    'pdf_ready_at'     => date('Y-m-d H:i:s'),
];
                    $detailId = $this->orderDtfDetailModel->insert(
                        $detailData
                    );

                    if (!$detailId) {
                        throw new \RuntimeException(
                            'Gagal menyimpan detail cetakan DTF.'
                        );
                    }

                    /*
                     * INDEX POST JASA
                     *
                     * Cetakan pertama = index 1
                     * Cetakan kedua   = index 2
                     */
                    $dtfPostIndex = $index + 1;

                    $jasaList =
                        $dtfJasa[$dtfPostIndex] ?? [];

                    /*
                     * SIMPAN JASA
                     */
                    foreach ($jasaList as $jasaIndex => $jasa) {

                        $masterJasaId = (int) (
                            $jasa['master_jasa_id'] ?? 0
                        );

                        $jumlahJasa = (int) (
                            $jasa['jumlah'] ?? 0
                        );

                        if ($masterJasaId <= 0) {
                            throw new \RuntimeException(
                                'Jasa belum dipilih pada detail DTF.'
                            );
                        }

                        if ($jumlahJasa < 1) {
                            throw new \RuntimeException(
                                'Jumlah jasa minimal 1.'
                            );
                        }

                        /*
                         * AMBIL HARGA RESMI DARI DATABASE
                         */
                        $masterJasa = $this->masterJasaModel
                            ->where('id', $masterJasaId)
                            ->where('status', 'aktif')
                            ->first();

                        if (!$masterJasa) {
                            throw new \RuntimeException(
                                'Jasa yang dipilih tidak ditemukan atau tidak aktif.'
                            );
                        }

                        $hargaJasa = (float) (
                            $masterJasa['harga'] ?? 0
                        );

                        $totalJasa =
                            $hargaJasa * $jumlahJasa;

                        /*
                         * SIMPAN JASA
                         */
                        $jasaData = [
                            'order_dtf_detail_id' => $detailId,
                            'master_jasa_id'      => $masterJasaId,
                            'jumlah'              => $jumlahJasa,
                            'harga'               => $hargaJasa,
                            'total'               => $totalJasa,
                        ];

                        $jasaId =
                            $this->orderDtfDetailJasaModel->insert(
                                $jasaData
                            );

                        if (!$jasaId) {
                            throw new \RuntimeException(
                                'Gagal menyimpan jasa DTF.'
                            );
                        }
                    }
                }
            }

            /*
             * CEK TRANSACTION
             */
            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaction database gagal.'
                );
            }

            /*
             * COMMIT
             */
            $db->transCommit();

        } catch (\Throwable $e) {

    $db->transRollback();

    /*
     * Hapus preview yang sudah terlanjur dibuat
     * jika transaction gagal.
     */
    foreach ($createdPreviewFiles as $filePath) {
        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }

    return redirect()
        ->back()
        ->withInput()
        ->with(
            'error',
            $e->getMessage()
        );
}
        /*
         * BERHASIL
         */
        return redirect()
            ->to(site_url('order'))
            ->with(
                'success',
                'Order berhasil dibuat.'
            );
    }

  public function saveDtfDetails()
{
    $orderId = (int) $this->request->getPost('order_id');

    $detailsRaw =
        $this->request->getPost('details');

    /*
     * JavaScript mengirim details sebagai JSON string.
     * Decode menjadi array PHP.
     */
    if (!is_string($detailsRaw) || strlen($detailsRaw) > 10 * 1024 * 1024) {
        return $this->response->setJSON(['success' => false, 'message' => 'Data detail kosong atau melebihi batas 10 MB.']);
    }
    $details = json_decode((string) $detailsRaw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return $this->response->setJSON(['success' => false, 'message' => 'Format data detail tidak valid.']);
    }

    /*
     * =====================================================
     * VALIDASI ORDER ID
     * =====================================================
     */
    if ($orderId <= 0) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Order ID tidak ditemukan.',
        ]);
    }

    /*
     * =====================================================
     * VALIDASI DETAIL
     * =====================================================
     */
    if (!is_array($details) || empty($details) || count($details) > 50) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Detail harus berupa daftar dan berisi 1 sampai 50 cetakan.',
        ]);
    }
    foreach ($details as $row) {
        if (!is_array($row)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Format salah satu detail cetakan tidak valid.']);
        }
        foreach (['nama_cetakan', 'layout', 'jumlah_cetak', 'status_cetakan', 'catatan', 'preview_image'] as $field) {
            if (isset($row[$field]) && !is_string($row[$field]) && !is_numeric($row[$field])) {
                return $this->response->setJSON(['success' => false, 'message' => 'Tipe data detail tidak valid pada field ' . $field . '.']);
            }
        }
        if (isset($row['jasa']) && (!is_array($row['jasa']) || count($row['jasa']) > 20)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Daftar jasa tidak valid atau melebihi 20 item.']);
        }
        if (isset($row['catatan']) && (!is_string($row['catatan']) || mb_strlen($row['catatan']) > 5000)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Catatan maksimal 5.000 karakter.']);
        }
        $seen = [];
        foreach (($row['jasa'] ?? []) as $serviceRow) {
            if (!is_array($serviceRow)) return $this->response->setJSON(['success' => false, 'message' => 'Format jasa tidak valid.']);
            $sid = (string) ($serviceRow['master_jasa_id'] ?? '');
            $sqty = (string) ($serviceRow['jumlah'] ?? '');
            if (!ctype_digit($sid) || (int) $sid < 1 || !ctype_digit($sqty) || (int) $sqty < 1 || (int) $sqty > 1000000) {
                return $this->response->setJSON(['success' => false, 'message' => 'Pilihan atau jumlah jasa tidak valid.']);
            }
            if (isset($seen[$sid])) return $this->response->setJSON(['success' => false, 'message' => 'Jasa yang sama tidak boleh dipilih dua kali dalam satu cetakan.']);
            $seen[$sid] = true;
        }
    }

    /*
     * =====================================================
     * AMBIL ORDER
     * =====================================================
     */
    $order =
        $this->orderModel->find($orderId);

    if (!$order) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Order tidak ditemukan.',
        ]);
    }

    /*
     * =====================================================
     * HARUS ORDER DTF
     * =====================================================
     */
    if ($order['order_type'] !== 'dtf') {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Order ini bukan order DTF.',
        ]);
    }

    /*
     * Detail boleh ditambahkan setelah order dibuat.
     * Saat detail disimpan melalui form ini, layout sudah selesai
     * sehingga setiap detail langsung masuk PDF READY.
     */

    $db =
        \Config\Database::connect();

    /*
     * =====================================================
     * TRANSACTION
     * =====================================================
     *
     * Menyimpan daftar file preview yang sudah dibuat.
     * Jika database gagal, file-file ini akan dihapus lagi.
     */
    $createdPreviewFiles = [];

    $db->transBegin();

    try {

        foreach ($details as $index => $detail) {

            /*
             * =================================================
             * DATA DETAIL
             * =================================================
             */
            $namaCetakan =
                trim(
                    (string) (
                        $detail['nama_cetakan']
                        ?? ''
                    )
                );

            $layoutRaw =
                trim(
                    (string) (
                        $detail['layout']
                        ?? ''
                    )
                );

            $jumlah =
                (int) (
                    $detail['jumlah_cetak']
                    ?? 0
                );

            $status =
                $detail['status_cetakan']
                ?? 'normal';

            $catatan = trim((string) ($detail['catatan'] ?? ''));
            if (mb_strlen($catatan) > 5000) {
                throw new \RuntimeException('Catatan pada Cetakan ' . ($index + 1) . ' maksimal 5.000 karakter.');
            }

            /*
             * =================================================
             * VALIDASI NAMA
             * =================================================
             */
            if ($namaCetakan === '' || mb_strlen($namaCetakan) > 255) {
                throw new \RuntimeException('Nama cetakan pada Cetakan ' . ($index + 1) . ' wajib diisi dan maksimal 255 karakter.');
            }

            /*
             * =================================================
             * VALIDASI LAYOUT
             * =================================================
             */
            if ($layoutRaw === '') {
                throw new \RuntimeException(
                    'Layout pada Cetakan ' .
                    ($index + 1) .
                    ' wajib diisi.'
                );
            }

            if (!preg_match('/^\d{1,8}(?:[.,]\d{1,2})?$/', $layoutRaw)) {
                throw new \RuntimeException('Format layout pada Cetakan ' . ($index + 1) . ' tidak valid.');
            }
            $layout = (float) str_replace(',', '.', $layoutRaw);

            if ($layout <= 0) {
                throw new \RuntimeException(
                    'Layout pada Cetakan ' .
                    ($index + 1) .
                    ' harus lebih dari 0.'
                );
            }

            /*
             * =================================================
             * VALIDASI JUMLAH
             * =================================================
             */
            if (!ctype_digit((string) ($detail['jumlah_cetak'] ?? '')) || $jumlah < 1 || $jumlah > 1000000) {
                throw new \RuntimeException(
                    'Jumlah cetak pada Cetakan ' .
                    ($index + 1) .
                    ' harus lebih dari 0.'
                );
            }
            if ($layout * $jumlah > 99999999.99) {
                throw new \RuntimeException('Total cetak pada Cetakan ' . ($index + 1) . ' melebihi kapasitas penyimpanan.');
            }

            /*
             * =================================================
             * VALIDASI STATUS CETAKAN
             * =================================================
             */
            if (!in_array(
                $status,
                ['normal', 'urgent'],
                true
            )) {
                throw new \RuntimeException(
                    'Status cetakan pada Cetakan ' .
                    ($index + 1) .
                    ' tidak valid.'
                );
            }

            /*
             * =================================================
             * TOTAL DIHITUNG ULANG DI SERVER
             * =================================================
             */
            $totalCetak =
                $layout * $jumlah;

            /*
             * =================================================
             * PREVIEW SCREENSHOT
             * =================================================
             *
             * JavaScript mengirim:
             *
             * data:image/png;base64,...
             *
             * atau:
             *
             * data:image/jpeg;base64,...
             */
            $previewFileName = null;

            $previewData =
                trim(
                    (string) (
                        $detail['preview_image']
                        ?? ''
                    )
                );

            if ($previewData !== '') {
                if (strlen($previewData) > 7 * 1024 * 1024) {
                    throw new \RuntimeException('Preview screenshot pada Cetakan ' . ($index + 1) . ' melebihi batas 5 MB.');
                }

                /*
                 * =================================================
                 * VALIDASI DATA URL
                 * =================================================
                 */
                if (
                    !preg_match(
                        '/^data:image\/(png|jpeg|jpg|webp);base64,/i',
                        $previewData,
                        $matches
                    )
                ) {
                    throw new \RuntimeException(
                        'Format preview screenshot pada Cetakan ' .
                        ($index + 1) .
                        ' tidak valid.'
                    );
                }

                /*
                 * =================================================
                 * AMBIL BASE64
                 * =================================================
                 */
                $base64Data =
                    preg_replace(
                        '/^data:image\/(png|jpeg|jpg|webp);base64,/i',
                        '',
                        $previewData
                    );

                /*
                 * =================================================
                 * DECODE BASE64
                 * =================================================
                 */
                $imageBinary =
                    base64_decode(
                        $base64Data,
                        true
                    );

                if ($imageBinary === false || strlen($imageBinary) > 5 * 1024 * 1024) {
                    throw new \RuntimeException('Preview screenshot pada Cetakan ' . ($index + 1) . ' rusak atau melebihi batas 5 MB.');
                }
                $imageInfo = @getimagesizefromstring($imageBinary);
                $allowedImageTypes = [IMAGETYPE_PNG => 'png', IMAGETYPE_JPEG => 'jpg', IMAGETYPE_WEBP => 'webp'];
                if (!$imageInfo || !isset($allowedImageTypes[$imageInfo[2]])) {
                    throw new \RuntimeException('Preview screenshot harus berupa gambar PNG, JPEG, atau WEBP yang valid.');
                }
                $declaredExtension = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
                if ($allowedImageTypes[$imageInfo[2]] !== $declaredExtension) {
                    throw new \RuntimeException('Tipe gambar preview tidak sesuai dengan isi file.');
                }

                /*
                 * =================================================
                 * EXTENSION
                 * =================================================
                 */
                $extension =
                    strtolower(
                        $matches[1]
                    );

                if ($extension === 'jpeg') {
                    $extension = 'jpg';
                }

                /*
                 * =================================================
                 * NAMA FILE UNIK
                 * =================================================
                 */
                $previewFileName =
                    'dtf_' .
                    $orderId .
                    '_' .
                    uniqid('', true) .
                    '.' .
                    $extension;

                /*
                 * =================================================
                 * FOLDER PREVIEW
                 * =================================================
                 */
                $previewDirectory =
                    FCPATH .
                    'uploads/order_previews/';

                /*
                 * =================================================
                 * BUAT FOLDER JIKA BELUM ADA
                 * =================================================
                 */
                if (!is_dir($previewDirectory)) {

                    if (
                        !mkdir(
                            $previewDirectory,
                            0755,
                            true
                        )
                    ) {
                        throw new \RuntimeException(
                            'Folder preview tidak dapat dibuat.'
                        );
                    }
                }

                /*
                 * =================================================
                 * PATH FILE
                 * =================================================
                 */
                $previewFilePath =
                    $previewDirectory .
                    $previewFileName;

                /*
                 * =================================================
                 * SIMPAN FILE
                 * =================================================
                 */
                if (
                    file_put_contents(
                        $previewFilePath,
                        $imageBinary
                    ) === false
                ) {
                    throw new \RuntimeException(
                        'Preview screenshot gagal disimpan.'
                    );
                }

                /*
                 * Catat file supaya bisa dihapus
                 * jika transaction gagal.
                 */
                $createdPreviewFiles[] =
                    $previewFilePath;
            }

            /*
             * =================================================
             * STATUS PRODUKSI DETAIL
             * =================================================
             *
             * Tombol yang digunakan:
             *
             * "Simpan & PDF READY"
             *
             * maka detail langsung:
             *
             * LAYOUT → PDF READY
             */
            $statusProduksi =
                'pdf_ready';

            $pdfReadyAt =
                date('Y-m-d H:i:s');

            /*
             * =================================================
             * SIMPAN DETAIL DTF
             * =================================================
             */
            $detailId =
                $this->orderDtfDetailModel->insert(
                    [
                        'order_id' =>
                            $orderId,

                        'nama_cetakan' =>
                            $namaCetakan,

                        'layout' =>
                            $layout,

                        'jumlah_cetak' =>
                            $jumlah,

                        'total_cetak' =>
                            $totalCetak,

                        'status_cetakan' =>
                            $status,

                        'estimasi_selesai' =>
                            null,

                        'catatan' =>
                            $catatan !== ''
                                ? $catatan
                                : null,

                        /*
                         * FILE PREVIEW
                         */
                        'preview_image' =>
                            $previewFileName,

                        /*
                         * STATUS PRODUKSI DETAIL
                         */
                        'status_produksi' =>
                            $statusProduksi,

                        /*
                         * CHECKLIST PDF
                         */
                        'pdf_ready_at' =>
                            $pdfReadyAt,
                    ],
                    true
                );

            if (!$detailId) {
                throw new \RuntimeException(
                    'Gagal menyimpan Cetakan ' .
                    ($index + 1) .
                    '.'
                );
            }

            /*
             * =================================================
             * JASA
             * =================================================
             */
            $jasaList =
                $detail['jasa']
                ?? [];

            if (!is_array($jasaList)) {
                $jasaList = [];
            }

            foreach (
                $jasaList as $jasaIndex => $jasa
            ) {

                $masterJasaId =
                    (int) (
                        $jasa['master_jasa_id']
                        ?? 0
                    );

                $jumlahJasa =
                    (int) (
                        $jasa['jumlah']
                        ?? 0
                    );

                /*
                 * =============================================
                 * VALIDASI MASTER JASA
                 * =============================================
                 */
                if ($masterJasaId <= 0) {
                    throw new \RuntimeException(
                        'Jasa pada Cetakan ' .
                        ($index + 1) .
                        ' tidak valid.'
                    );
                }

                /*
                 * =============================================
                 * VALIDASI JUMLAH JASA
                 * =============================================
                 */
                if ($jumlahJasa <= 0) {
                    throw new \RuntimeException(
                        'Jumlah jasa pada Cetakan ' .
                        ($index + 1) .
                        ' harus lebih dari 0.'
                    );
                }

                /*
                 * =============================================
                 * AMBIL MASTER JASA
                 * =============================================
                 */
                $masterJasa =
                    $this->masterJasaModel
                        ->where(
                            'id',
                            $masterJasaId
                        )
                        ->where(
                            'status',
                            'aktif'
                        )
                        ->first();

                if (!$masterJasa) {
                    throw new \RuntimeException(
                        'Master jasa tidak ditemukan pada Cetakan ' .
                        ($index + 1) .
                        '.'
                    );
                }

                /*
                 * =============================================
                 * HARGA DARI DATABASE
                 * =============================================
                 */
                $harga =
                    (float) (
                        $masterJasa['harga']
                        ?? 0
                    );

                $total =
                    $harga * $jumlahJasa;

                /*
                 * =============================================
                 * SIMPAN JASA
                 * =============================================
                 */
                $jasaId =
                    $this->orderDtfDetailJasaModel->insert([
                        'order_dtf_detail_id' =>
                            $detailId,

                        'master_jasa_id' =>
                            $masterJasaId,

                        'jumlah' =>
                            $jumlahJasa,

                        'harga' =>
                            $harga,

                        'total' =>
                            $total,
                    ]);

                if (!$jasaId) {
                    throw new \RuntimeException(
                        'Gagal menyimpan jasa pada Cetakan ' .
                        ($index + 1) .
                        '.'
                    );
                }
            }
        }

        /*
         * =====================================================
         * CEK TRANSACTION
         * =====================================================
         */
        if ($db->transStatus() === false) {
            throw new \RuntimeException(
                'Transaction database gagal.'
            );
        }

        /*
         * =====================================================
         * COMMIT
         * =====================================================
         */
        $db->transCommit();

        /*
         * =====================================================
         * BERHASIL
         * =====================================================
         */
        return $this->response->setJSON([
            'success' => true,
            'message' =>
                'Detail DTF berhasil disimpan dan masuk PDF READY.',
        ]);

    } catch (\Throwable $e) {

        /*
         * =====================================================
         * ROLLBACK DATABASE
         * =====================================================
         */
        $db->transRollback();

        /*
         * =====================================================
         * HAPUS FILE PREVIEW YANG SUDAH TERLANJUR DIBUAT
         * =====================================================
         */
        foreach (
            $createdPreviewFiles as $filePath
        ) {
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        /*
         * =====================================================
         * ERROR RESPONSE
         * =====================================================
         */
        return $this->response->setJSON([
            'success' => false,
            'message' =>
                $e->getMessage(),
        ]);
    }
}

    /**
     * Legacy endpoint: penyimpanan satu detail DTF.
     * Endpoint aktif yang digunakan form saat ini adalah saveDtfDetails().
     * Method ini dipertahankan agar route lama tidak menulis status ke tabel orders.
     */
    public function saveDtfDetail()
    {
        $db = \Config\Database::connect();

        $orderId = (int) $this->request->getPost('order_id');
        $namaCetakan = trim((string) $this->request->getPost('nama_cetakan'));
        $layoutRaw = trim((string) $this->request->getPost('layout'));
        $jumlahCetak = (int) $this->request->getPost('jumlah_cetak');
        $statusCetakan = $this->request->getPost('status_cetakan') ?: 'normal';
        $catatan = trim((string) $this->request->getPost('catatan'));

        if ($orderId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Order tidak valid.',
            ]);
        }

        $order = $this->orderModel->find($orderId);
        if (!$order) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Order tidak ditemukan.',
            ]);
        }

        if (($order['order_type'] ?? null) !== 'dtf') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Order bukan order DTF.',
            ]);
        }

        if ($namaCetakan === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nama cetakan wajib diisi.',
            ]);
        }

        if ($layoutRaw === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Layout wajib diisi.',
            ]);
        }

        if (!preg_match('/^\d{1,8}(?:[.,]\d{1,2})?$/', $layoutRaw)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Format layout tidak valid.']);
        }
        $layout = (float) str_replace(',', '.', $layoutRaw);
        if ($layout <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Layout harus lebih dari 0.',
            ]);
        }

        if ($jumlahCetak < 1) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Jumlah cetak minimal 1.',
            ]);
        }

        if (!in_array($statusCetakan, ['normal', 'urgent'], true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Status cetakan tidak valid.']);
        }

        $totalCetak = $layout * $jumlahCetak;
        $db->transBegin();

        try {
            $detailId = $this->orderDtfDetailModel->insert([
                'order_id' => $orderId,
                'nama_cetakan' => $namaCetakan,
                'layout' => $layout,
                'jumlah_cetak' => $jumlahCetak,
                'total_cetak' => $totalCetak,
                'status_cetakan' => $statusCetakan,
                'estimasi_selesai' => null,
                'catatan' => $catatan !== '' ? $catatan : null,
                'status_produksi' => 'pdf_ready',
                'pdf_ready_at' => date('Y-m-d H:i:s'),
            ]);

            if (!$detailId || $db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan detail DTF.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Detail DTF berhasil disimpan dan masuk PDF READY.',
                'detail_id' => $detailId,
                'total_cetak' => $totalCetak,
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();

            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function updateProductionStatus()
    {
        $orderId = (int) $this->request->getPost('order_id');
        $detailId = (int) $this->request->getPost('detail_id');
        $nextStatus = trim((string) $this->request->getPost('status_produksi'));

        if ($orderId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Order tidak valid.',
            ]);
        }

        $order = $this->orderModel->find($orderId);
        if (!$order) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Order tidak ditemukan.',
            ]);
        }

        if (($order['order_type'] ?? null) !== 'dtf') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Order ini bukan order DTF.',
            ]);
        }

        // Tahap Setting Gambar -> Layout disimpan pada tabel orders.
        if ($nextStatus === 'layout') {
            if (($order['status_produksi'] ?? 'setting_gambar') !== 'setting_gambar') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Order tidak sedang berada pada tahap Setting Gambar.',
                ]);
            }

            $hasDetails = $this->orderDtfDetailModel
                ->where('order_id', $orderId)
                ->first();

            if ($hasDetails) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Detail DTF sudah dibuat; status persiapan tidak dapat diubah lagi.',
                ]);
            }

            $db = \Config\Database::connect();
            $updated = $db->table('orders')
                ->where('id', $orderId)
                ->where('order_type', 'dtf')
                ->where('status_produksi', 'setting_gambar')
                ->update(['status_produksi' => 'layout']);

            if (!$updated || $db->affectedRows() !== 1) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Status Order berubah atau gagal disimpan. Muat ulang halaman lalu coba lagi.',
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Order berhasil dipindahkan ke tahap Layout.',
                'status_produksi' => 'layout',
                'order_id' => $orderId,
            ]);
        }

        // Setelah detail dibuat, alur produksi berjalan per detail.
        // Detail baru langsung berstatus pdf_ready; Admin hanya mengubahnya ke tiff_ready.
        if ($nextStatus === 'tiff_ready' && $detailId > 0) {
            $db = \Config\Database::connect();
            $updated = $db->table('order_dtf_details')
                ->where('id', $detailId)
                ->where('order_id', $orderId)
                ->where('status_produksi', 'pdf_ready')
                ->update([
                    'status_produksi' => 'tiff_ready',
                    'tiff_ready_at' => date('Y-m-d H:i:s'),
                ]);

            if (!$updated || $db->affectedRows() !== 1) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Detail tidak ditemukan, bukan milik Order ini, atau statusnya bukan PDF READY.',
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Detail cetakan berhasil dipindahkan ke TIFF READY.',
                'status_produksi' => 'tiff_ready',
                'detail_id' => $detailId,
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Perpindahan status produksi tidak valid.',
        ]);
    }

public function assignQueue()
{
    $detailId = (int) $this->request->getPost('detail_id');
    $machineId = (int) $this->request->getPost('machine_id');

    /*
     * =====================================================
     * VALIDASI INPUT
     * =====================================================
     */
    if ($detailId <= 0) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Detail cetakan tidak valid.',
        ]);
    }

    if ($machineId <= 0) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Mesin belum dipilih.',
        ]);
    }

    /*
     * =====================================================
     * JALANKAN SERVICE ASSIGN QUEUE
     * =====================================================
     */
    try {

        $result = $this->orderService->assignQueue(
            $detailId,
            $machineId
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Nomor antrian berhasil diberikan.',
            'data'    => $result,
        ]);

    } catch (\Throwable $e) {

        return $this->response->setJSON([
            'success' => false,
            'message' => $e->getMessage(),
        ]);
    }
}
}