<?php

use Mahmoud\TestHexagonal\Adapters\MysqlCustomerRepository;
use Mahmoud\TestHexagonal\Domain\UseCases\CreateCustomer;


require 'vendor/autoload.php';


$db = new PDO("mysql:host=localhost;dbname=start_test",  'root','');
$repo = new MysqlCustomerRepository($db);

// Using Adapter
$useCase = new CreateCustomer($repo);
$useCase->execute($_POST['name'], $_POST['email']);  // >> execut save in write in repo 

echo "Customer Created";
