<?php

declare(strict_types=1);

namespace App\Modules\UserManagement\Services;

use App\Modules\Auth\Models\UserModel;
use App\Modules\Order\Models\MasterMesinModel;
use RuntimeException;

class UserManagementService
{
    private UserModel $users;
    private MasterMesinModel $machines;

    private const ROLES = ['owner', 'admin', 'operator', 'gudang'];

    public function __construct()
    {
        $this->users = new UserModel();
        $this->machines = new MasterMesinModel();
    }

    public function getAll(): array
    {
        return $this->users
            ->select('users.id, users.name, users.username, users.role, users.mesin_id, users.is_active, users.created_at, master_mesin.nama_mesin')
            ->join('master_mesin', 'master_mesin.id = users.mesin_id', 'left')
            ->orderBy("FIELD(users.role, 'owner', 'admin', 'operator', 'gudang')", 'ASC', false)
            ->orderBy('users.name', 'ASC')
            ->findAll();
    }

    public function getActiveMachines(): array
    {
        return $this->machines
            ->where('status', 'aktif')
            ->orderBy('nama_mesin', 'ASC')
            ->findAll();
    }

    public function getMachinesForEdit(?int $currentMachineId): array
    {
        $builder = $this->machines->groupStart()->where('status', 'aktif');
        if ($currentMachineId !== null && $currentMachineId > 0) {
            $builder->orWhere('id', $currentMachineId);
        }
        return $builder->groupEnd()->orderBy('nama_mesin', 'ASC')->findAll();
    }

    public function find(int $id): ?array
    {
        return $this->users
            ->select('users.id, users.name, users.username, users.role, users.mesin_id, users.is_active, master_mesin.nama_mesin')
            ->join('master_mesin', 'master_mesin.id = users.mesin_id', 'left')
            ->where('users.id', $id)
            ->first();
    }

    public function create(array $input): int
    {
        $data = $this->validateAccountInput($input);
        $password = (string) ($input['password'] ?? '');

        if (strlen($password) < 8) {
            throw new RuntimeException('Password minimal 8 karakter.');
        }

        if ($this->users->findByUsername($data['username'])) {
            throw new RuntimeException('Username sudah digunakan.');
        }

        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        $data['is_active'] = 1;

        if (!$this->users->insert($data)) {
            throw new RuntimeException('Akun gagal disimpan. Periksa kembali data yang diisi.');
        }

        return (int) $this->users->getInsertID();
    }

    public function update(int $id, array $input): void
    {
        $existing = $this->users->find($id);
        if (!$existing) {
            throw new RuntimeException('Akun tidak ditemukan.');
        }

        $data = $this->validateAccountInput($input, $existing['mesin_id'] !== null ? (int) $existing['mesin_id'] : null);
        $duplicate = $this->users->where('username', $data['username'])->where('id !=', $id)->first();
        if ($duplicate) {
            throw new RuntimeException('Username sudah digunakan akun lain.');
        }

        if ($existing['role'] === 'owner' && $data['role'] !== 'owner' && (int) $existing['is_active'] === 1) {
            $this->ensureAnotherActiveOwnerExists($id);
        }


        if (!$this->users->update($id, $data)) {
            throw new RuntimeException('Perubahan akun gagal disimpan.');
        }
    }

    public function resetPassword(int $id, string $password): void
    {
        if (!$this->users->find($id)) {
            throw new RuntimeException('Akun tidak ditemukan.');
        }

        if (strlen($password) < 8) {
            throw new RuntimeException('Password baru minimal 8 karakter.');
        }

        if (!$this->users->update($id, [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ])) {
            throw new RuntimeException('Password gagal diperbarui.');
        }
    }

    public function toggleStatus(int $id, int $currentUserId): bool
    {
        $user = $this->users->find($id);
        if (!$user) {
            throw new RuntimeException('Akun tidak ditemukan.');
        }

        $willActivate = !(bool) $user['is_active'];

        if (!$willActivate && $id === $currentUserId) {
            throw new RuntimeException('Akun Owner yang sedang digunakan tidak boleh dinonaktifkan.');
        }

        if (!$willActivate && $user['role'] === 'owner') {
            $this->ensureAnotherActiveOwnerExists($id);
        }

        if (!$this->users->update($id, ['is_active' => $willActivate ? 1 : 0])) {
            throw new RuntimeException('Status akun gagal diperbarui.');
        }

        return $willActivate;
    }

    private function validateAccountInput(array $input, ?int $existingMachineId = null): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $username = trim((string) ($input['username'] ?? ''));
        $role = (string) ($input['role'] ?? '');

        if ($name === '' || mb_strlen($name) > 100) {
            throw new RuntimeException('Nama wajib diisi dan maksimal 100 karakter.');
        }

        if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) {
            throw new RuntimeException('Username 3–50 karakter; gunakan huruf, angka, titik, garis bawah, atau tanda hubung.');
        }

        if (!in_array($role, self::ROLES, true)) {
            throw new RuntimeException('Role akun tidak valid.');
        }

        $machineId = null;
        if ($role === 'operator') {
            $machineId = (int) ($input['mesin_id'] ?? 0);
            if ($machineId <= 0) {
                throw new RuntimeException('Operator wajib ditugaskan ke mesin aktif.');
            }
            if ($machineId !== $existingMachineId) {
                $this->assertActiveMachine($machineId);
            }
        }

        return [
            'name'      => $name,
            'username'  => $username,
            'role'      => $role,
            'mesin_id'  => $machineId,
        ];
    }

    private function assertActiveMachine(int $machineId): void
    {
        $machine = $this->machines->where('id', $machineId)->where('status', 'aktif')->first();
        if (!$machine) {
            throw new RuntimeException('Mesin yang dipilih tidak ditemukan atau sedang nonaktif.');
        }
    }

    private function ensureAnotherActiveOwnerExists(int $excludedId): void
    {
        $remaining = $this->users
            ->where('role', 'owner')
            ->where('is_active', 1)
            ->where('id !=', $excludedId)
            ->countAllResults();

        if ($remaining < 1) {
            throw new RuntimeException('Minimal harus ada satu akun Owner aktif.');
        }
    }
}
