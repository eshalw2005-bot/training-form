<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (file_exists(__DIR__ . "/connection.php")) {
    include(__DIR__ . "/connection.php");
} else {
    include(__DIR__ . "/../connection.php");
}

$sql = "SELECT * FROM training
        WHERE approval_status = 'Pending'
        AND current_approver = 'VPM'
        AND training_investment <= 50000
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VPM Approval</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .approval-form {
            width: 850px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .form-title {
            text-align: center;
            margin-bottom: 25px;
            color: #222;
        }

        .form-table {
            width: 100%;
            border-collapse: collapse;
        }

        .form-table td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        .label {
            font-weight: bold;
            width: 30%;
            background: #f5f5f5;
        }

        .section-title {
            background: #eee;
            font-weight: bold;
            text-align: center;
            padding: 12px;
            margin-top: 20px;
        }

        .approval-status {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            background: #fafafa;
        }

        .buttons {
            text-align: center;
            margin-top: 25px;
        }

        .buttons button {
            padding: 12px 25px;
            margin: 5px;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .accept-btn {
            background: green;
            color: white;
        }

        .reject-btn {
            background: red;
            color: white;
        }

        .accept-btn:hover {
            background: darkgreen;
        }

        .reject-btn:hover {
            background: darkred;
        }

        .cost-box {
            font-weight: bold;
        }

    </style>

</head>

<body>

<?php if ($result && mysqli_num_rows($result) > 0) { ?>

    <?php while ($training = mysqli_fetch_assoc($result)) { ?>

        <div class="approval-form">

            <h2 class="form-title">
                Training Nomination Request
            </h2>

            <table class="form-table">

                <tr>
                    <td class="label">Training Name</td>
                    <td>
                        <?php echo htmlspecialchars($training['training_name']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Organizer</td>
                    <td>
                        <?php echo htmlspecialchars($training['organizer']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Facilitator</td>
                    <td>
                        <?php echo htmlspecialchars($training['facilator']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Duration</td>
                    <td>
                        <?php echo htmlspecialchars($training['duration']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Venue</td>
                    <td>
                        <?php echo htmlspecialchars($training['venue']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Program Date</td>
                    <td>
                        <?php echo htmlspecialchars($training['program_date']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Participant</td>
                    <td>
                        <?php echo htmlspecialchars($training['participant']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Job Grade</td>
                    <td>
                        <?php echo htmlspecialchars($training['job_grade']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Objective</td>
                    <td>
                        <?php echo htmlspecialchars($training['objective']); ?>
                    </td>
                </tr>

            </table>

            <div class="section-title">
                Financial Details
            </div>

            <table class="form-table">

                <tr>
                    <td class="label">Training Investment</td>
                    <td class="cost-box">
                        PKR
                        <?php
                        echo number_format(
                            (float)$training['training_investment'],
                            2
                        );
                        ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Trainer Fee</td>
                    <td>
                        <?php echo htmlspecialchars($training['trainer_fee']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Venue Rental</td>
                    <td>
                        <?php echo htmlspecialchars($training['venue_rental']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Meals</td>
                    <td>
                        <?php echo htmlspecialchars($training['meals']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Trainer Boarding</td>
                    <td>
                        <?php echo htmlspecialchars($training['trainer_boarding']); ?>
                    </td>
                </tr>

                <tr>
                    <td class="label">Self Boarding</td>
                    <td>
                        <?php echo htmlspecialchars($training['self_boarding']); ?>
                    </td>
                </tr>

            </table>

            <div class="approval-status">

                <p>
                    <b>Status:</b>
                    <?php echo htmlspecialchars($training['approval_status']); ?>
                </p>

                <p>
                    <b>Current Approver:</b>
                    <?php echo htmlspecialchars($training['current_approver']); ?>
                </p>

                <p>
                    <b>Approval Limit:</b>
                    PKR 50,000 or below
                </p>

            </div>

            <div class="buttons">

                <button
                    class="accept-btn"
                    onclick="acceptRequest(<?php echo $training['id']; ?>)">
                    Accept
                </button>

                <button
                    class="reject-btn"
                    onclick="rejectRequest(<?php echo $training['id']; ?>)">
                    Reject
                </button>

            </div>

        </div>

    <?php } ?>

<?php } else { ?>

    <div class="approval-form">

        <h2 class="form-title">
            Training Nomination Request
        </h2>

        <p style="text-align:center;">
            No pending training requests for VPM.
        </p>

    </div>

<?php } ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

function acceptRequest(id) {

    $.ajax({

        url: "api/vpm_action.php",

        type: "POST",

        data: {
            training_id: id,
            action: "accept"
        },

        dataType: "json",

        success: function(response) {

            alert(response.message);

            if (response.status === true) {
                location.reload();
            }

        },

        error: function(xhr) {
            alert(xhr.responseText);
        }

    });

}

function rejectRequest(id) {

    $.ajax({

        url: "api/vpm_action.php",

        type: "POST",

        data: {
            training_id: id,
            action: "reject"
        },

        dataType: "json",

        success: function(response) {

            alert(response.message);

            if (response.status === true) {
                location.reload();
            }

        },

        error: function(xhr) {
            alert(xhr.responseText);
        }

    });

}

</script>

</body>

</html>