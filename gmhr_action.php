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
        AND current_approver = 'GMHR'";

$result = mysqli_query($conn, $sql);


if (!$result || mysqli_num_rows($result) == 0) {

    echo json_encode([
        "status" => false,
        "message" => "Training request not found for GMHR"
    ]);

    exit;
}


$training = mysqli_fetch_assoc($result);



if ($action == "accept") {


    $amount = $training['training_investment'];



    if ($amount <= 50000) {

        $next_approver = "VPM";

        $message = "GMHR approved. Request forwarded to VPM.";

    }



    else {

        $next_approver = "CEO";

        $message = "GMHR approved. Request forwarded to CEO.";

    }


    $update_sql = "UPDATE training
                   SET approval_status = 'Pending',
                       current_approver = '$next_approver'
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
                            'GMHR',
                            'Approved',
                            '$message'
                        )";


        mysqli_query($conn, $history_sql);


        echo json_encode([
            "status" => true,
            "message" => $message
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


        // Save GMHR rejection history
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
                            'GMHR',
                            'Rejected',
                            'Training request rejected by GMHR'
                        )";


        mysqli_query($conn, $history_sql);


        echo json_encode([
            "status" => true,
            "message" => "Training Request Rejected by GMHR"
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