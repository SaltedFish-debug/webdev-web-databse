<?php
require_once 'connect.php';

$func_name = $_POST['func_name'] ?? 'SaveOrder';

switch ($func_name) {
    case 'GetOrderData': GetOrderData(); break;
    case 'SaveOrder':    SaveOrder();    break;
    case 'DeleteOrder':  DeleteOrder();  break;
    default:
        http_response_code(400);
        echo 'Unknown action.';
}


//READ
// JOINs bring in the customer and product names so the list is readable
function GetOrderData()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT o.order_id, o.customer_id, o.product_id, o.quantity, o.size,
                                    o.order_date, o.date_needed, o.order_status,
                                    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                                    p.product_name
                             FROM tborders o
                             JOIN tbcustomers c ON c.customer_id = o.customer_id
                             JOIN tbproducts  p ON p.product_id  = o.product_id");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


//CREATE
function SaveOrder()
{
    global $pdo;

    $mode = $_POST['mode'] ?? 'add';

    try {
        
        $id = ($mode === 'edit') ? $_POST['OrderId'] : NextId($pdo, 'tborders', 'order_id', 'ORD');

        if ($mode === 'edit') {
            $sql = "UPDATE tborders
                    SET customer_id = :cid, product_id = :pid, quantity = :qty, size = :sz,
                        order_date = :od, date_needed = :dn, order_status = :os
                    WHERE order_id = :id";
        } else {
            $sql = "INSERT INTO tborders
                        (order_id, customer_id, product_id, quantity, size, order_date, date_needed, order_status)
                    VALUES (:id, :cid, :pid, :qty, :sz, :od, :dn, :os)";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id'  => $id,
            ':cid' => $_POST['CustomerId'],
            ':pid' => $_POST['ProductId'],
            ':qty' => $_POST['Quantity'],
            ':sz'  => $_POST['Size'],
            ':od'  => $_POST['OrderDate'],
            ':dn'  => $_POST['DateNeeded'],
            ':os'  => $_POST['OrderStatus'],
        ]);

        echo json_encode(['success' => true, 'id' => $id]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


// DELETE
function DeleteOrder()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM tborders WHERE order_id = :id");
        $stmt->execute([':id' => $_POST['OrderId']]);

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}
