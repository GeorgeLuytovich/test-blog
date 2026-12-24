<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use shared\connection\Database;
use shared\container\ContainerFactory;

$container = ContainerFactory::create();

/** @var Database $database */
$database = $container->get(Database::class);

var_dump($database->isConnected());

exit;