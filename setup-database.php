<?php

declare(strict_types=1);

use App\Entity\Message;
use Doctrine\ORM\Tools\SchemaTool;

echo "Setting up database...\n\n";

// Load EntityManager from bootstrap
$entityManager = require_once __DIR__ . '/bootstrap.php';

// Get metadata for all entities
$classes = [
    $entityManager->getClassMetadata(Message::class)
];

// Create schema tool
$schemaTool = new SchemaTool($entityManager);

try {
    // Drop existing schema (if any)
    echo "Dropping existing schema...\n";
    $schemaTool->dropSchema($classes);
    
    // Create new schema
    echo "Creating new schema...\n";
    $schemaTool->createSchema($classes);
    
    echo "✓ Database schema created successfully!\n\n";
    
    // Insert sample data
    echo "Inserting sample messages...\n";
    
    $messages = [
        new Message('Hello World!', 'Artem Nehoda'),
        new Message('Welcome to Doctrine ORM with PHP!', 'Artemio Maltempo'),
        new Message('This is a professional demo application.', 'Artem Storm'),
    ];
    
    foreach ($messages as $message) {
        $entityManager->persist($message);
    }
    
    $entityManager->flush();
    
    echo "Sample messages inserted successfully!\n";
    echo "\nDatabase setup complete! You can now run the application.\n";
    
} catch (\Exception $e) {
    echo "\nError: " . $e->getMessage() . "\n";
    exit(1);
}
