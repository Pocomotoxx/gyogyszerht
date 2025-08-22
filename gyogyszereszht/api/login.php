<?php

// Meghatározzuk a projekt gyökérkönyvtárát a konfigurációs fájl alapján
$config = require __DIR__ . '/../config/config.php';
define('ROOT_PATH', $config['root_path']);

// Betöltjük a környezeti változókat a .env fájlból
require_once ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'env.php';
load_env(ROOT_PATH . '.env'); // load_env függvény meghívása

require_once ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'Auth.php';
require_once ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'Models' . DIRECTORY_SEPARATOR . 'User.php';

header('Content-Type: application/json');

// Debugging: Initialize response array
$response = ['success' => false, 'message' => 'Unknown error.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $role = $input['role'] ?? '';

    $mockUsers = [
        'admin' => [
            'email' => 'admin@example.com',
            'password' => 'password',
            'name' => 'Admin User',
            'role' => 'admin'
        ],
        'caregiver' => [
            'email' => 'caregiver1@example.com',
            'password' => 'password',
            'name' => 'Gondozó User',
            'role' => 'caregiver'
        ],
        'pharmacist' => [
            'email' => 'pharmacist1@example.com',
            'password' => 'password',
            'name' => 'Gyógyszerész User',
            'role' => 'pharmacist'
        ],
        'rendszergazda' => [
            'email' => 'rendszergazda@example.com',
            'password' => 'password',
            'name' => 'Rendszergazda User',
            'role' => 'rendszergazda'
        ],
    ];

    if (!isset($mockUsers[$role])) {
        $response['message'] = 'Invalid role.';
    } else {
        $userToAttempt = $mockUsers[$role];
        $auth = new Auth();

        try {
            if ($auth->attempt($userToAttempt['email'], $userToAttempt['password'])) {
                $user = $auth->user();
                $response = [
                    'success' => true,
                    'user' => [
                        'name' => $user['name'] ?? $userToAttempt['name'],
                        'role' => $userToAttempt['role']
                    ]
                ];
            } else {
                $response['message'] = 'Authentication failed. Check credentials.';
            }
        } catch (Exception $e) {
            // Catch any exceptions during the authentication process
            $response['message'] = 'An error occurred during authentication: ' . $e->getMessage();
            error_log('Authentication Exception: ' . $e->getMessage()); // Log the error for server-side debugging
        }
    }
} else {
    $response['message'] = 'Invalid request method.';
}
echo json_encode($response);

