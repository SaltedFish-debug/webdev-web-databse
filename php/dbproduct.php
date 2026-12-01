<?php
require_once 'connect.php';

$func_name = $_POST['func_name'] ?? 'SaveProduct';

switch ($func_name) {
    case 'GetProductData': GetProductData(); break;
    case 'SaveProduct':    SaveProduct();    break;
    case 'DeleteProduct':  DeleteProduct();  break;
    default:
        http_response_code(400);
        echo 'Unknown action.';
}


//READ
function GetProductData()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM tbproducts");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


//CREATE / UPDATE
function SaveProduct()
{
    global $pdo;

    $mode = $_POST['mode'] ?? 'add';

    try {
       
        $id = ($mode === 'edit') ? $_POST['ProductId'] : NextId($pdo, 'tbproducts', 'product_id', 'P');

        if ($mode === 'edit') {
            $sql = "UPDATE tbproducts
                    SET product_name = :pn, product_type = :pt
                    WHERE product_id = :id";
            $params = [
                ':id' => $id,
                ':pn' => $_POST['ProductName'],
                ':pt' => $_POST['ProductType'],
            ];
        } else {
            $sql = "INSERT INTO tbproducts (product_id, product_name, product_type)
                    VALUES (:id, :pn, :pt)";
            $params = [
                ':id' => $id,
                ':pn' => $_POST['ProductName'],
                ':pt' => $_POST['ProductType'],
            ];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode(['success' => true, 'id' => $id]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


//DELETE
function DeleteProduct()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM tbproducts WHERE product_id = :id");
        $stmt->execute([':id' => $_POST['ProductId']]);

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}
