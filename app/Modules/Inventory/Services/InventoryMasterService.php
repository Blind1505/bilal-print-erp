<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Models\InventoryCategoryModel;
use App\Modules\Inventory\Models\InventoryMaterialModel;
use RuntimeException;

class InventoryMasterService
{
    private InventoryCategoryModel $categories;
    private InventoryMaterialModel $materials;

    /**
     * Daftar glyph Lucide yang boleh digunakan.
     */
    private const ALLOWED_ICONS = [
        'package',
        'boxes',
        'box',
        'layers',
        'archive',
        'container',
        'cylinder',
        'droplet',
        'paintbrush',
        'printer',
        'scissors',
        'wrench',
        'settings',
        'cog',
        'hammer',
        'plug',
        'cable',
        'disc',
        'roll',
        'shopping-bag',
        'shopping-basket',
        'clipboard-list',
        'warehouse',
        'recycle',
        'tag',
        'zap',
    ];

    public function __construct()
    {
        $this->categories = new InventoryCategoryModel();
        $this->materials = new InventoryMaterialModel();
    }

    public function getCategories(): array
    {
        return $this->categories
            ->orderBy('nama_kategori', 'ASC')
            ->findAll();
    }

    public function getCategory(int $id): ?array
    {
        return $this->categories->find($id);
    }

    public function getMaterials(int $categoryId): array
    {
        return $this->materials
            ->where('category_id', $categoryId)
            ->orderBy('nama_bahan', 'ASC')
            ->findAll();
    }

    public function createCategory(string $name, string $icon): void
    {
        $name = trim($name);
        $icon = trim($icon);

        if ($name === '') {
            throw new RuntimeException('Nama kategori wajib diisi.');
        }

        $this->validateIcon($icon);

        $existing = $this->categories
            ->where('nama_kategori', $name)
            ->where('status', 'aktif')
            ->first();

        if ($existing) {
            throw new RuntimeException(
                'Kategori aktif dengan nama tersebut sudah ada.'
            );
        }

        if ($this->categories->insert([
            'nama_kategori' => $name,
            'icon' => $icon,
            'status' => 'aktif',
        ]) === false) {
            throw new RuntimeException('Kategori gagal disimpan.');
        }
    }

    public function createMaterial(
        int $categoryId,
        string $name,
        string $unit,
        string $icon,
        int $minimumStock
    ): void {
        $category = $this->categories->find($categoryId);

        if (!$category || $category['status'] !== 'aktif') {
            throw new RuntimeException(
                'Kategori tidak ditemukan atau sedang nonaktif.'
            );
        }

        $name = trim($name);
        $unit = trim($unit);
        $icon = trim($icon);

        if ($name === '' || $unit === '') {
            throw new RuntimeException(
                'Nama bahan dan satuan wajib diisi.'
            );
        }

        if ($minimumStock < 0) {
            throw new RuntimeException(
                'Stok minimum tidak boleh kurang dari 0.'
            );
        }

        $this->validateIcon($icon);

        $existing = $this->materials
            ->where('category_id', $categoryId)
            ->where('nama_bahan', $name)
            ->where('status', 'aktif')
            ->first();

        if ($existing) {
            throw new RuntimeException(
                'Bahan aktif dengan nama tersebut sudah ada di kategori ini.'
            );
        }

        if ($this->materials->insert([
            'category_id' => $categoryId,
            'nama_bahan' => $name,
            'satuan' => $unit,
            'icon' => $icon,
            'stok_minimum' => $minimumStock,
            'status' => 'aktif',
        ]) === false) {
            throw new RuntimeException('Bahan gagal disimpan.');
        }
    }

    private function validateIcon(string $icon): void
    {
        if (!in_array($icon, self::ALLOWED_ICONS, true)) {
            throw new RuntimeException(
                'Pilihan ikon tidak valid.'
            );
        }
    }

    public function toggleCategory(int $id): void
    {
        $category = $this->categories->find($id);

        if (!$category) {
            throw new RuntimeException('Kategori tidak ditemukan.');
        }

        $newStatus = $category['status'] === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        if ($newStatus === 'aktif') {
            $duplicate = $this->categories
                ->where('nama_kategori', $category['nama_kategori'])
                ->where('status', 'aktif')
                ->where('id !=', $id)
                ->first();

            if ($duplicate) {
                throw new RuntimeException(
                    'Nama kategori tersebut sudah digunakan kategori aktif lain.'
                );
            }
        }

        if ($this->categories->update($id, [
            'status' => $newStatus,
        ]) === false) {
            throw new RuntimeException(
                'Status kategori gagal diperbarui.'
            );
        }
    }

    public function toggleMaterial(int $id): void
    {
        $material = $this->materials->find($id);

        if (!$material) {
            throw new RuntimeException('Bahan tidak ditemukan.');
        }

        $category = $this->categories->find(
            (int) $material['category_id']
        );

        $newStatus = $material['status'] === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        if (
            $newStatus === 'aktif'
            && (!$category || $category['status'] !== 'aktif')
        ) {
            throw new RuntimeException(
                'Aktifkan kategori terlebih dahulu sebelum mengaktifkan bahan.'
            );
        }

        if ($newStatus === 'aktif') {
            $duplicate = $this->materials
                ->where('category_id', $material['category_id'])
                ->where('nama_bahan', $material['nama_bahan'])
                ->where('status', 'aktif')
                ->where('id !=', $id)
                ->first();

            if ($duplicate) {
                throw new RuntimeException(
                    'Bahan aktif dengan nama tersebut sudah ada di kategori ini.'
                );
            }
        }

        if ($this->materials->update($id, [
            'status' => $newStatus,
        ]) === false) {
            throw new RuntimeException(
                'Status bahan gagal diperbarui.'
            );
        }
    }
}
