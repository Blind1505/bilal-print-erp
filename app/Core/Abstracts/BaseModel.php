<?php

declare(strict_types=1);

namespace App\Core\Abstracts;

use CodeIgniter\Model;

abstract class BaseModel extends Model
{
    /**
     * Return data as array.
     */
    protected string $returnType = 'array';

    /**
     * Automatically set created_at and updated_at.
     */
    protected bool $useTimestamps = true;

    /**
     * Enable model callbacks.
     */
    protected bool $allowCallbacks = true;
}