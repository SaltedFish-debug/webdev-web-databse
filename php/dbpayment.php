<?php
require_once 'connect.php';

$func_name = $_POST['func_name'] ?? 'SavePayment';

switch ($func_name) {
    case 'GetPaymentData': GetPaymentData(); break;
    case 'SavePayment':    SavePayment();    break;
    case 'DeletePayment':  DeletePayment();  break;
    default:
        http_response_code(400);
        echo 'Unknown action.';
}


//READ
function GetPaymentData()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM tbpayments");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


//CREATE
function SavePayment()
{
    global $pdo;

    $mode = $_POST['mode'] ?? 'add';

    try {
      
        $id = ($mode === 'edit') ? $_POST['PaymentId'] : NextId($pdo, 'tbpayments', 'payment_id', 'PAY');

        if ($mode === 'edit') {
            $sql = "UPDATE tbpayments
                    SET order_id = :oid, payment_amount = :am, payment_date = :pd, payment_status = :st
                    WHERE payment_id = :id";
        } else {
            $sql = "INSERT INTO tbpayments
                        (payment_id, order_id, payment_amount, payment_date, payment_status)
                    VALUES (:id, :oid, :am, :pd, :st)";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id'  => $id,
            ':oid' => $_POST['OrderId'],
            ':am'  => $_POST['Amount'],
            ':pd'  => $_POST['PaymentDate'],
            ':st'  => $_POST['Status'],
        ]);

        echo json_encode(['success' => true, 'id' => $id]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


// DELETE
function DeletePayment()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM tbpayments WHERE payment_id = :id");
        $stmt->execute([':id' => $_POST['PaymentId']]);

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}
