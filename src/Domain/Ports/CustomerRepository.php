<?php


namespace Mahmoud\TestHexagonal\Domain\Ports;

use Mahmoud\TestHexagonal\Domain\Entity\Customer;

interface CustomerRepository
{
    public function save(Customer $customer): void;
}