<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

include("../connection.php");


if ($_SERVER["REQUEST_METHOD"] != "POST") {

    echo json_encode([
        "status" => false,
        "message" => "Only POST method is allowed"
    ]);

    exit;
}



$training_id = $_POST['training_id'] ?? '';
$action = $_POST['action'] ?? '';



$sql = "SELECT * FROM training
        WHERE id = '$training_id'
        AND approval_status = 'Pending'
        AND current_approver = 'CEO'";

$result = mysqli_query($conn, $sql);


if (!$result || mysqli_num_rows($result) == 0) {

    echo json_encode([
        "status" => false,
        "message" => "Training request not found for CEO"
    ]);

    exit;
}


$training = mysqli_fetch_assoc($result);



$amount = (float)$training['training_investment'];


if ($amount <= 50000) {

    echo json_encode([
        "status" => false,
        "message" => "This request is PKR 50,000 or below. It should be handled by VPM."
    ]);

    exit;
}



if ($action == "accept") {

    $update_sql = "UPDATE training
                   SET approval_status = 'Approved',
                       current_approver = 'None'
                   WHERE id = '$training_id'
                   AND approval_status = 'Pending'
                   AND current_approver = 'CEO'";

    $update_result = mysqli_query($conn, $update_sql);


    if ($update_result) {

        $history_sql = "INSERT INTO approval_history
                        (
                            training_id,
                            approver,
                            action,
                            comments
                        )
                        VALUES
                        (
                            '$training_id',
                            'CEO',
                            'Approved',
                            'Training request finally approved by CEO'
                        )";

        mysqli_query($conn, $history_sql);


        echo json_encode([
            "status" => true,
            "message" => "Training Request Finally Approved by CEO"
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => mysqli_error($conn)
        ]);
    }

}




elseif ($action == "reject") {

    $update_sql = "UPDATE training
                   SET approval_status = 'Rejected',
                       current_approver = 'None'
                   WHERE id = '$training_id'
                   AND approval_status = 'Pending'
                   AND current_approver = 'CEO'";

    $update_result = mysqli_query($conn, $update_sql);


    if ($update_result) {

        $history_sql = "INSERT INTO approval_history
                        (
                            training_id,
                            approver,
                            action,
                            comments
                        )
                        VALUES
                        (
                            '$training_id',
                            'CEO',
                            'Rejected',
                            'Training request rejected by CEO'
                        )";

        mysqli_query($conn, $history_sql);


        echo json_encode([
            "status" => true,
            "message" => "Training Request Rejected by CEO"
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => mysqli_error($conn)
        ]);
    }

}


else {

    echo json_encode([
        "status" => false,
        "message" => "Invalid action"
    ]);
}


mysqli_close($conn);

?>