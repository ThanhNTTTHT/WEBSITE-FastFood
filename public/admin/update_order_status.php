<?php
require_once __DIR__ . '/../../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = $_POST['order_id'];
    $orderStatus = $_POST['order_status'];
    $shipmentDate = !empty($_POST['shipment_date']) ? $_POST['shipment_date'] : null; // Gán null nếu trống
    $senderName = $_POST['sender_name'] ?? null;
    $shipmentNotes = $_POST['shipment_notes'] ?? null;

    // Cập nhật trạng thái đơn hàng và chi tiết nếu đơn hàng được chấp nhận
    $stmt = $PDO->prepare("
        UPDATE orders 
        SET order_status = :order_status, 
            shipment_date = :shipment_date, 
            sender_name = :sender_name, 
            shipment_notes = :shipment_notes 
        WHERE id = :order_id
    ");
    
    $stmt->execute([
        ':order_status' => $orderStatus,
        ':shipment_date' => $shipmentDate, // Có thể là NULL
        ':sender_name' => $senderName,
        ':shipment_notes' => $shipmentNotes,
        ':order_id' => $orderId
    ]);

    header("Location: order_detail.php?order_id=" . $orderId);
    exit();
}

