<?php
declare(strict_types=1);

require_once 'Item.php';
require_once 'Thing.php';
require_once 'Person.php';

$anna = new Person("Anna", [
    new Wallet(),
    new HouseKeys(),
    new Smartphone(),
    new CarKeys(),
    new PublicTransportCard()
]);

echo $anna->leaveHome() . "\n";