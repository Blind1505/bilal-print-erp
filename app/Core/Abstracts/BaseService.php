<?php

declare(strict_types=1);

namespace App\Core\Abstracts;

abstract class BaseService
{
    /**
     * Success Response
     */
    protected function success(
        mixed $data = null,
        string $message = 'Success'
    ): array {
        return [
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ];
    }

    /**
     * Failed Response
     */
    protected function failed(
        string $message = 'Failed',
        mixed $data = null
    ): array {
        return [
            'status'  => false,
            'message' => $message,
            'data'    => $data,
        ];
    }
}