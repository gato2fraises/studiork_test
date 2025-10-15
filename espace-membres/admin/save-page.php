<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['path']) || !isset($input['content'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Path and content are required']);
        exit;
    }
    
    $filePath = $input['path'];
    $content = $input['content'];
    
    // Sécurité : vérifier que le chemin est valide et dans le bon dossier
    $allowedPaths = [
        '../../index.html',
        '../../pages/photographie.html',
        '../../pages/videographie.html',
        '../../pages/mariage.html',
        '../../pages/portrait.html',
        '../../pages/evenement.html',
        '../../pages/corporate.html',
        '../../pages/portfolio.html',
        '../../pages/galerie.html',
        '../../pages/contact.html',
        '../../pages/a-propos.html'
    ];
    
    if (!in_array($filePath, $allowedPaths)) {
        http_response_code(403);
        echo json_encode(['error' => 'Access denied to this file']);
        exit;
    }
    
    // Créer un backup avant modification
    $backupDir = 'backups';
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }
    
    $backupFile = $backupDir . '/' . basename($filePath) . '_' . date('Y-m-d_H-i-s') . '.backup';
    if (file_exists($filePath)) {
        copy($filePath, $backupFile);
    }
    
    // Sauvegarder le nouveau contenu
    $result = file_put_contents($filePath, $content);
    
    if ($result !== false) {
        echo json_encode([
            'success' => true,
            'message' => 'File saved successfully',
            'backup' => $backupFile
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to save file']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>