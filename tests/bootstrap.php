<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;

/**
 * Test Bootstrap
 * 
 * Initializes the testing environment with an in-memory SQLite database
 */

// Create a simple annotation metadata configuration for tests
$config = ORMSetup::createAnnotationMetadataConfiguration(
    [__DIR__ . '/../src/Entity'],
    true
);

// Use SQLite in-memory database for tests
$dbParams = [
    'driver' => 'pdo_sqlite',
    'memory' => true,
];

// Create EntityManager for tests
$connection = DriverManager::getConnection($dbParams, $config);
$entityManager = new EntityManager($connection, $config);

// Create database schema
$schemaTool = new SchemaTool($entityManager);
$metadata = $entityManager->getMetadataFactory()->getAllMetadata();
$schemaTool->createSchema($metadata);

// Make EntityManager available globally for tests
$GLOBALS['entityManager'] = $entityManager;

/**
 * Helper function to get EntityManager in tests
 */
function getTestEntityManager(): EntityManager
{
    return $GLOBALS['entityManager'];
}

/**
 * Helper function to reset database between tests
 */
function resetTestDatabase(): void
{
    $entityManager = getTestEntityManager();
    $schemaTool = new SchemaTool($entityManager);
    $metadata = $entityManager->getMetadataFactory()->getAllMetadata();
    
    // Drop and recreate schema
    $schemaTool->dropSchema($metadata);
    $schemaTool->createSchema($metadata);
    
    // Clear entity manager
    $entityManager->clear();
}
