<?php

namespace App\Modules\Customer\Services;

use App\Modules\Customer\Models\CustomerModel;

class CustomerService
{
    protected CustomerModel $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    public function getAll()
    {
        return $this->customerModel
            ->orderBy('nama', 'ASC')
            ->findAll();
    }
}