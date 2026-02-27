<?php

declare(strict_types=1);

use Doctrine\ORM\Tools\Console\ConsoleRunner;
use Doctrine\ORM\Tools\Console\EntityManagerProvider\SingleManagerProvider;

// Load EntityManager from bootstrap
$entityManager = require_once __DIR__ . '/bootstrap.php';

// Return console runner helper set for Doctrine CLI tools
return ConsoleRunner::createApplication(
    new SingleManagerProvider($entityManager)
);
