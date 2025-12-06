<?php


namespace Mahmoud\TestHexagonal\Domain\UseCases;

use Mahmoud\TestHexagonal\Domain\Entity\Customer;
use Mahmoud\TestHexagonal\Domain\Ports\CustomerRepository;

class CreateCustomer
{
    public function __construct(private CustomerRepository $customer_repository)
    {
    }

    public function execute(string $name, string $email)
    {
        $customer = new Customer($name, $email);
        $this->customer_repository->save($customer);
    }
}