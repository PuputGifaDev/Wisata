<?php
// api.php - VERSI FINAL LENGKAP

error_reporting(0);
ini_set('display_errors', 0);
ob_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_flush();
    exit;
}

$host = 'localhost';
$dbname = 'biro_wisata_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Koneksi database gagal']);
    ob_end_flush();
    exit;
}

$resource = $_GET['resource'] ?? '';
$action = $_GET['action'] ?? 'read';
$id = $_GET['id'] ?? null;

// DASHBOARD
if ($resource === 'dashboard' && $action === 'summary') {
    $stmt = $pdo->query("SELECT COUNT(*) FROM pelanggan"); $total_pelanggan = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COUNT(*) FROM paket_wisata"); $total_paket = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COUNT(*) FROM pemesanan"); $total_pemesanan = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COALESCE(SUM(jumlah_bayar),0) FROM pembayaran"); $total_pendapatan = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COUNT(*) FROM pemesanan WHERE status='pending'"); $pending = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COUNT(*) FROM pemesanan WHERE status='confirmed'"); $confirmed = $stmt->fetchColumn();

    echo json_encode([
        'total_pelanggan' => (int)$total_pelanggan,
        'total_paket' => (int)$total_paket,
        'total_pemesanan' => (int)$total_pemesanan,
        'total_pendapatan' => (float)$total_pendapatan,
        'pending' => (int)$pending,
        'confirmed' => (int)$confirmed
    ]);
    ob_end_flush();
    exit;
}

// UPLOAD BUKTI PEMBAYARAN (AMAN & OTOMATIS BUAT FOLDER)
if ($action === 'upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    ob_clean();

    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['error' => 'Tidak ada file atau error upload']);
        ob_end_flush();
        exit;
    }

    $file = $_FILES['bukti'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['error' => 'Hanya JPG, PNG, PDF yang diizinkan']);
        ob_end_flush();
        exit;
    }

    $filename = 'bukti_' . time() . '_' . rand(1000,9999) . '.' . $ext;
    $path = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        echo json_encode(['path' => $path]);
    } else {
        echo json_encode(['error' => 'Gagal menyimpan file. Cek izin folder uploads']);
    }
    ob_end_flush();
    exit;
}

// CRUD FUNCTIONS
function readData($pdo, $table, $id = null, $page = 1, $limit = 10) {
    $offset = ($page - 1) * $limit;
    if ($id) {
        $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    $stmt = $pdo->prepare("SELECT * FROM $table LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    return ['data' => $data, 'total' => (int)$total];
}

function createData($pdo, $table, $data) {
    $columns = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));
    $stmt = $pdo->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)");
    $stmt->execute($data);
    return ['id' => $pdo->lastInsertId(), 'message' => 'Berhasil ditambahkan'];
}

function updateData($pdo, $table, $id, $data) {
    $set = [];
    foreach ($data as $key => $value) $set[] = "$key = :$key";
    $setStr = implode(', ', $set);
    $data['id'] = $id;
    $stmt = $pdo->prepare("UPDATE $table SET $setStr WHERE id = :id");
    $stmt->execute($data);
    return ['message' => 'Berhasil diupdate'];
}

function deleteData($pdo, $table, $id) {
    $stmt = $pdo->prepare("DELETE FROM $table WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return ['message' => 'Berhasil dihapus'];
}

// PROSES CRUD
$tables = ['pelanggan', 'paket_wisata', 'pemesanan', 'pembayaran'];
if (!in_array($resource, $tables)) {
    echo json_encode(['error' => 'Resource tidak valid']);
    ob_end_flush();
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'read':
        $page = $_GET['page'] ?? 1;
        echo json_encode(readData($pdo, $resource, $id, $page));
        break;
    case 'create':
        if ($method !== 'POST') exit(json_encode(['error' => 'Method salah']));
        echo json_encode(createData($pdo, $resource, $input));
        break;
    case 'update':
        if ($method !== 'PUT' || !$id) exit(json_encode(['error' => 'ID atau method salah']));
        echo json_encode(updateData($pdo, $resource, $id, $input));
        break;
    case 'delete':
        if ($method !== 'DELETE' || !$id) exit(json_encode(['error' => 'ID atau method salah']));
        echo json_encode(deleteData($pdo, $resource, $id));
        break;
    default:
        echo json_encode(['error' => 'Action tidak valid']);
}

ob_end_flush();
?>