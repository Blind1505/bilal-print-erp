<?php

declare(strict_types=1);

namespace App\Modules\UserManagement\Controllers;

use App\Controllers\BaseController;
use App\Modules\UserManagement\Services\UserManagementService;
use RuntimeException;

class UserManagementController extends BaseController
{
    private UserManagementService $service;

    public function __construct()
    {
        $this->service = new UserManagementService();
    }

    public function index()
    {
        return view('App\\Modules\\UserManagement\\Views\\index', [
            'users' => $this->service->getAll(),
        ]);
    }

    public function create()
    {
        return view('App\\Modules\\UserManagement\\Views\\create', [
            'machines' => $this->service->getActiveMachines(),
        ]);
    }

    public function store()
    {
        try {
            $this->service->create($this->request->getPost());
            return redirect()->to(site_url('users'))->with('success', 'Akun berhasil dibuat.');
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit(int $id)
    {
        $user = $this->service->find($id);
        if (!$user) {
            return redirect()->to(site_url('users'))->with('error', 'Akun tidak ditemukan.');
        }

        return view('App\\Modules\\UserManagement\\Views\\edit', [
            'user' => $user,
            'machines' => $this->service->getMachinesForEdit($user['mesin_id'] !== null ? (int) $user['mesin_id'] : null),
        ]);
    }

    public function update(int $id)
    {
        try {
            $this->service->update($id, $this->request->getPost());
            return redirect()->to(site_url('users'))->with('success', 'Data akun berhasil diperbarui.');
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function resetPassword(int $id)
    {
        try {
            $this->service->resetPassword($id, (string) $this->request->getPost('password'));
            return redirect()->to(site_url('users'))->with('success', 'Password akun berhasil direset.');
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function toggleStatus(int $id)
    {
        try {
            $activated = $this->service->toggleStatus($id, (int) session()->get('user_id'));
            $message = $activated ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.';
            return redirect()->to(site_url('users'))->with('success', $message);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
