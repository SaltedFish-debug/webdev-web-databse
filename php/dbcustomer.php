<?php
require_once 'connect.php';

$func_name = $_POST['func_name'] ?? 'SaveCustomer';

switch ($func_name) {
    case 'GetCustomerData': GetCustomerData(); break;
    case 'SaveCustomer':    SaveCustomer();    break;
    case 'DeleteCustomer':  DeleteCustomer();  break;
    default:
        http_response_code(400);
        echo 'Unknown action.';
}


//READ
function GetCustomerData()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM tbcustomers");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


//CREATE
function SaveCustomer()
{
    global $pdo;

    $mode = $_POST['mode'] ?? 'add';

    try {
        // a new record gets the next free id C001, C002, and so on. an edit keeps its own ID
        $id = ($mode === 'edit') ? $_POST['CustomerId'] : NextId($pdo, 'tbcustomers', 'customer_id', 'C');

        if ($mode === 'edit') {
            $sql = "UPDATE tbcustomers
                    SET first_name = :fn, last_name = :ln, contact_no = :cn,
                        email = :em, messenger = :ms
                    WHERE customer_id = :id";
        } else {
            $sql = "INSERT INTO tbcustomers
                        (customer_id, first_name, last_name, contact_no, email, messenger)
                    VALUES (:id, :fn, :ln, :cn, :em, :ms)";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':fn' => $_POST['FirstName'],
            ':ln' => $_POST['LastName'],
            ':cn' => $_POST['ContactNo'],
            ':em' => $_POST['Email'],
            ':ms' => $_POST['Messenger'],
        ]);

        echo json_encode(['success' => true, 'id' => $id]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}


// DELETE
function DeleteCustomer()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM tbcustomers WHERE customer_id = :id");
        $stmt->execute([':id' => $_POST['CustomerId']]);

        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo $e->getMessage();
    }
}
