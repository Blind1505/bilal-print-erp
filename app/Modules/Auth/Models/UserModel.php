<?php

namespace App\Modules\Auth\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useSoftDeletes = true;

    protected $useTimestamps = true;

    protected $allowedFields = [
        'name',
        'username',
        'password',
        'role',
        'mesin_id',
        'is_active',
    ];

    /**
     * Cari user berdasarkan username.
     */
    public function findByUsername(string $username): ?array
    {
        return $this
            ->where('username', $username)
            ->first();
    }
}