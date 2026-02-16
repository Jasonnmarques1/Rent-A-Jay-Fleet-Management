<?php
// Este arquivo não tem HTML, ele apenas cospe dados em JSON
header('Content-Type: application/json');
include 'db.php';

// Esta Query é um pouco mais avançada:
// Ela pega a ÚLTIMA posição registada de cada carro
$sql = "SELECT v.matricula, v.modelo, v.disponibilidade, g.latitude, g.longitude, g.timestamp
        FROM vehicles v
        JOIN gps_logs g ON v.id = g.vehicle_id
        WHERE g.id = (
            SELECT MAX(id) 
            FROM gps_logs 
            WHERE vehicle_id = v.id
        )";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Converte o array do PHP para texto JSON que o JavaScript entende
echo json_encode($data);
?>