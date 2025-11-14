<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "config.php";

$action = $_GET['action'] ?? '';

if (!file_exists($DATA_FILE)) file_put_contents($DATA_FILE, json_encode([]));
$state = json_decode(file_get_contents($DATA_FILE), true);

if ($action === "get") {
    echo json_encode($state, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === "save") {
    $json = file_get_contents("php://input");
    file_put_contents($DATA_FILE, $json);
    echo json_encode(["ok"=>true]);
    exit;
}

if ($action === "upload") {
    if (!isset($_FILES['file'])) { echo json_encode(["error"=>"no file"]); exit; }
    $name = time() . "-" . basename($_FILES['file']['name']);
    $target = __DIR__ . "/uploads/" . $name;
    move_uploaded_file($_FILES['file']['tmp_name'], $target);
    echo json_encode(["ok"=>true,"url"=>"uploads/".$name]);
    exit;
}

echo json_encode(["error"=>"invalid action"]);
?>