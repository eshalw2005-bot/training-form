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



$training_id = $_POST['training_id'];
$action = $_POST['action'];


$sql = "SELECT * FROM training
        WHERE id = '$training_id'
        AND approval_status = 'Pending'
        AND current_approver = 'VPM'";

$result = mysqli_query($conn, $sql);


if (!$result || mysqli_num_rows($result) == 0) {

    echo json_encode([
        "status" => false,
        "message" => "Training request not found for VPM"
    ]);

    exit;
}


$training = mysqli_fetch_assoc($result);


$amount = $training['training_investment'];




if ($amount > 50000) {

    echo json_encode([
        "status" => false,
        "message" => "This request exceeds PKR 50,000. It must be approved by CEO."
    ]);

    exit;
}



if ($action == "accept") {

    $update_sql = "UPDATE training
                   SET approval_status = 'Approved',
                       current_approver = 'None'
                   WHERE id = '$training_id'";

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
                            'VPM',
                            'Approved',
                            'Training request finally approved by VPM'
                        )";

        mysqli_query($conn, $history_sql);


        echo json_encode([
            "status" => true,
            "message" => "Training Request Finally Approved by VPM"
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
                   WHERE id = '$training_id'";

    $update_result = mysqli_query($conn, $update_sql);


    if ($update_result) {

        // Save VPM rejection history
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
                            'VPM',
                            'Rejected',
                            'Training request rejected by VPM'
                        )";

        mysqli_query($conn, $history_sql);


        echo json_encode([
            "status" => true,
            "message" => "Training Request Rejected by VPM"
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