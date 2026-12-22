<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Controllers;

use App\Controllers\BaseController;
use App\Modules\Inventory\Services\InventoryMasterService;
use RuntimeException;

class InventoryMasterController extends BaseController
{
    private InventoryMasterService $service;

    public function __construct()
    {
        $this->service = new InventoryMasterService();
    }

    public function index()
    {
        $categoryId = (int) ($this->request->getGet('category_id') ?? 0);
        $category = $categoryId > 0
            ? $this->service->getCategory($categoryId)
            : null;

        return view('App\\Modules\\Inventory\\Views\\master', [
            'categories' => $this->service->getCategories(),
            'selectedCategory' => $category,
            'materials' => $category
                ? $this->service->getMaterials($categoryId)
                : [],
        ]);
    }

    public function storeCategory()
    {
        try {
            $this->service->createCategory(
                (string) $this->request->getPost('nama_kategori'),
                (string) $this->request->getPost('icon')
            );

            return redirect()
                ->to(site_url('gudang/master'))
                ->with('success', 'Kategori berhasil ditambahkan.');
        } catch (RuntimeException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function storeMaterial()
    {
        $categoryId = (int) $this->request->getPost('category_id');

        try {
            $this->service->createMaterial(
                $categoryId,
                (string) $this->request->getPost('nama_bahan'),
                (string) $this->request->getPost('satuan'),
                (string) $this->request->getPost('icon'),
                (int) $this->request->getPost('stok_minimum')
            );

            return redirect()
                ->to(site_url('gudang/master?category_id=' . $categoryId))
                ->with('success', 'Bahan berhasil ditambahkan.');
        } catch (RuntimeException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function toggleCategory(int $id)
    {
        try {
            $this->service->toggleCategory($id);

            return redirect()
                ->to(site_url('gudang/master'))
                ->with('success', 'Status kategori berhasil diperbarui.');
        } catch (RuntimeException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function toggleMaterial(int $id)
    {
        $categoryId = (int) $this->request->getPost('category_id');

        try {
            $this->service->toggleMaterial($id);

            return redirect()
                ->to(site_url('gudang/master?category_id=' . $categoryId))
                ->with('success', 'Status bahan berhasil diperbarui.');
        } catch (RuntimeException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
