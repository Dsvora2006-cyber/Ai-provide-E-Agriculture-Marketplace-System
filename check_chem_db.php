<?php
include 'db_connect.php';

echo "=== SEEDS ===\n";
$res = $conn->query("SELECT id, seller_id, name, status FROM seeds");
while($r = $res ? $res->fetch_assoc() : []) {
    echo json_encode($r) . "\n";
}
