<?php

namespace App\Models;

use CodeIgniter\Model;

abstract class ERPModel extends Model
{
    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $dateFormat = 'datetime';
}