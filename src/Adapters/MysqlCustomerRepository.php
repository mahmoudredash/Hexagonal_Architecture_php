<?php

namespace Mahmoud\TestHexagonal\Adapters;

use Mahmoud\TestHexagonal\Domain\Entity\Customer;
use Mahmoud\TestHexagonal\Domain\Ports\CustomerRepository;
use PDO;

class MysqlCustomerRepository implements CustomerRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function save(Customer $customer):void
    {
        $stm = $this->db->prepare("INSERT INTO customers ('name','email')  VALUES(?,?) ");
        $stm->execute([$customer->name, $customer->email]);
    }
}