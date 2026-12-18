<?php
header("Content-Type: application/json; charset=UTF-8");

const DB_HOST = 'sql111.ezyro.com';
const DB_NAME = 'ezyro_42956086_dp';
const DB_USER = 'ezyro_42956086';
const DB_PASS = 'Ksp@5576';



// URL aur Description GET ya POST se lein
$url  = $_POST['url'] ?? $_GET['url'] ?? '';
$desc = $_POST['description'] ?? $_GET['description'] ?? '';

if (empty($url)) {
    echo json_encode(["status" => "error", "message" => "URL parameter required hai"]);
    exit;
}

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // 1. MySQL deals table me insert karein
    $stmt = $pdo->prepare("INSERT INTO deals (description, url, created_at) VALUES (?, ?, NOW())");
    $stmt->execute([$desc, $url]);
    $newDealId = (int)$pdo->lastInsertId();
    $createdAt = date('Y-m-d H:i:s');

    // Connection close karein
    $stmt = null;
    $pdo  = null;

    // 2. YAHAN ACTION HOGA: Live scrape + image retry + deals.json me save
    

    echo json_encode([
        "status"      => "success",
        "message"     => "Deal DB me save ho gayi!",
        "deal_id"     => $newDealId,
        "updater"     => "triggered"
    ]);
    
    // 1. File ko include karein
    require_once 'amazon_updater.php';
    
    // 2. Function call kar dein
    syncAmazonDeals(true, $newDealId);   // har nayi deal par turant chalao (gate ke bina), ye deal sabse pehle

    // 3. Purani / kam discount wali deals ki safai
    require_once 'delete.php';
    cleanupDeals();

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}