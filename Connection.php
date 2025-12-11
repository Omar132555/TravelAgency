<?php
require 'vendor/autoload.php';
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Configuration;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;

try
{
    $connection_parameters = [
        'dbname' => 'Air-Resrvation',
        'user' => 'root',
        'password' => '',
        'host' => 'localhost',
        'driver' => 'pdo_mysql',
    ];
    $conn = DriverManager::getConnection($connection_parameters);

}
catch(Exception $e)
{
    error_log($e->getMessage());
}
?>