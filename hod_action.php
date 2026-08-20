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

if (!isset($_POST['training_id']) || !isset($_POST['action'])) {

    echo json_encode([
        "status" => false,
        "message" => "Training ID or action is missing"
    ]);

    exit;
}

$training_id = intval($_POST['training_id']);
$action = $_POST['action'];




$sql = "SELECT * FROM training
        WHERE id = '$training_id'
        AND TRIM(approval_status) = 'Pending'
        AND TRIM(current_approver) = 'Head of Department'";

$result = mysqli_query($conn, $sql);

if (!$result) {

    echo json_encode([
        "status" => false,
        "message" => mysqli_error($conn)
    ]);

    exit;
}

if (mysqli_num_rows($result) == 0) {

    echo json_encode([
        "status" => false,
        "message" => "HOD approval request not found for Training ID: " . $training_id
    ]);

    exit;
}


if ($action == "accept") {

    $update_sql = "UPDATE training
                   SET approval_status = 'Pending',
                       current_approver = 'GMHR'
                   WHERE id = '$training_id'
                   AND TRIM(approval_status) = 'Pending'
                   AND TRIM(current_approver) = 'Head of Department'";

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
                            'HOD',
                            'Approved',
                            'Request approved by HOD and forwarded to GMHR'
                        )";

        mysqli_query($conn, $history_sql);

        echo json_encode([
            "status" => true,
            "message" => "Request approved by HOD and forwarded to GMHR"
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
                   AND TRIM(approval_status) = 'Pending'
                   AND TRIM(current_approver) = 'Head of Department'";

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
                            'HOD',
                            'Rejected',
                            'Training request rejected by HOD'
                        )";

        mysqli_query($conn, $history_sql);

        echo json_encode([
            "status" => true,
            "message" => "Training Request Rejected by HOD"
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