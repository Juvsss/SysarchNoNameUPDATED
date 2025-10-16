<?php
require 'db_connect.php';

// First, get all sales
$sqlSales = "SELECT s.sale_id, s.user_id, u.name AS user_name, s.total, s.payment_method, s.sale_date, s.status
             FROM sales s
             JOIN users u ON s.user_id = u.user_id
             ORDER BY s.sale_date DESC";

$resultSales = $conn->query($sqlSales);

$sales = [];

while ($sale = $resultSales->fetch_assoc()) {
    $sale_id = $sale['sale_id'];

    // Get all items for this sale
    $sqlItems = "SELECT si.product_id, p.name AS product_name, si.quantity, si.price, si.subtotal
                 FROM sale_items si
                 JOIN products p ON si.product_id = p.product_id
                 WHERE si.sale_id = ?
                 ORDER BY si.item_id ASC";

    $stmt = $conn->prepare($sqlItems);
    $stmt->bind_param("i", $sale_id);
    $stmt->execute();
    $itemsResult = $stmt->get_result();

    $items = [];
    while ($item = $itemsResult->fetch_assoc()) {
        $items[] = $item;
    }

    $sale['items'] = $items; // nest items under sale
    $sales[] = $sale;
}

header('Content-Type: application/json');
echo json_encode($sales);
?>
