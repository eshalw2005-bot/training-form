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


$training_name = $_POST['training_name'];
$organizer = $_POST['organizer'];
$facilator = $_POST['facilator'];
$duration = $_POST['duration'];
$venue = $_POST['venue'];
$program_date = $_POST['program_date'];
$participant = $_POST['participant'];
$job_grade = $_POST['job_grade'];
$objective = $_POST['objective'];
$training_investment = $_POST['training_investment'];
$trainer_fee = $_POST['trainer_fee'];
$venue_rental = $_POST['venue_rental'];
$meals = $_POST['meals'];
$trainer_boarding = $_POST['trainer_boarding'];
$self_boarding = $_POST['self_boarding'];

$sql = "INSERT INTO training (
    training_name,
    organizer,
    facilator,
    duration,
    venue,
    program_date,
    participant,
    job_grade,
    objective,
    training_investment,
    trainer_fee,
    venue_rental,
    meals,
    trainer_boarding,
    self_boarding
)
VALUES (
    '$training_name',
    '$organizer',
    '$facilator',
    '$duration',
    '$venue',
    '$program_date',
    '$participant',
    '$job_grade',
    '$objective',
    '$training_investment',
    '$trainer_fee',
    '$venue_rental',
    '$meals',
    '$trainer_boarding',
    '$self_boarding'
)";


$result = mysqli_query($conn, $sql);


if ($result) {

    echo json_encode([
        "status" => true,
        "message" => "Training Saved Successfully"
    ]);

} else {

    echo json_encode([
        "status" => false,
        "message" => mysqli_error($conn)
    ]);

}

mysqli_close($conn);

?>