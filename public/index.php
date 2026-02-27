<?php

declare(strict_types=1);

use App\Entity\Message;

// Load Doctrine EntityManager from bootstrap
$entityManager = require_once __DIR__ . '/../bootstrap.php';

// Set headers for JSON response
header('Content-Type: application/json');

/**
 * Simple routing based on REQUEST_METHOD and REQUEST_URI
 */
$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

try {
    // GET /messages - Retrieve all messages
    if ($requestMethod === 'GET' && (rtrim($requestUri, '/') === '' || rtrim($requestUri, '/') === '/index.php')) {
        
        // Fetch all messages from database
        $messageRepository = $entityManager->getRepository(Message::class);
        $messages = $messageRepository->findAll();

        // Convert messages to array for JSON response
        $messagesData = array_map(function (Message $message) {
            return $message->jsonSerialize();
        }, $messages);

        // Return successful response
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'count' => count($messagesData),
            'data' => $messagesData,
            'message' => 'Hello World! Messages retrieved successfully.'
        ], JSON_PRETTY_PRINT);
        
    } else {
        // Handle unsupported routes
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Endpoint not found. Please use GET / to retrieve all messages.'
        ], JSON_PRETTY_PRINT);
    }

} catch (\Exception $e) {
    // Handle any errors gracefully
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'An error occurred while processing your request.',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
