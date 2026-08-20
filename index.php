<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Training Nomination Request</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<form id="trainingForm">

<table class="header-table">

<tr>

<td class="left-header">

<h2>Training Nomination Request</h2>

<p>

<b>Date :</b>

<input type="date"
id="date"
name="date">

</p>

<p>

It is requested to please approve the following workshop for the participant(s)

</p>

</td>

<td class="right-header">

<table>

<tr>

<td><b>From</b></td>

<td>

<input
type="text"
id="from"
name="from"
value="HR Department">

</td>

</tr>

<tr>

<td><b>To</b></td>

<td>

<input
type="text"
id="to"
name="to"
value="VPM/CEO">

</td>

</tr>

<tr>

<td><b>Through</b></td>

<td>

<input
type="text"
id="through"
name="through"
value="GMHR, ADMIN/IR & C.A">

</td>

</tr>

</table>

</td>

</tr>

</table>

<hr>
<table class="info-table">

<tr>

<td>

<label>Training / Course(s)</label>

<input
type="text"
id="training_name"
name="training_name">

</td>

<td>

<label>organizer</label>

<input
type="text"
id="organizer"
name="organizer">

</td>

</tr>

<tr>

<td>

<label>Course facilator</label>

<input
type="text"
id="facilator"
name="facilator">

</td>

<td>

<label>Duration (Days)</label>

<input
type="number"
id="duration"
name="duration">

</td>

</tr>

<tr>

<td>

<label>Venue</label>

<input
type="text"
id="venue"
name="venue">

</td>

<td>

<label>Program Date(s)</label>

<input
type="date"
id="program_date"
name="program_date">

</td>

</tr>

<tr>

<td>

<label>Name / Number of Participant</label>

<input
type="text"
id="participant"
name="participant">

</td>

<td>

<label>Participant Job Grade</label>

<input
type="text"
id="job_grade"
name="job_grade">

</td>

</tr>

</table>
<div class="objective">

<h3>

Justification / Objectives of the above Training

</h3>

<textarea

id="objective"

name="objective"

rows="6">

</textarea>

</div>

<div class="bottom-section">

 

    // Financial Table 
    <table class="financial-table">

        <tr>
            <th colspan="2">Financials</th>
        </tr>

        <tr>
            <td>Training Investment</td>
            <td>Rs. <input type="text" name="training_investment"></td>
        </tr>

        <tr>
            <td>Trainer Fee</td>
            <td><input type="text" name="trainer_fee"></td>
        </tr>

        <tr>
            <td>Venue Rental</td>
            <td><input type="text" name="venue_rental"></td>
        </tr>

        <tr>
            <td>Meals</td>
            <td><input type="text" name="meals"></td>
        </tr>

        <tr>
            <td>Boarding & Lodging (Trainer)</td>
            <td><input type="text" name="trainer_boarding"></td>
        </tr>

        <tr>
            <td>Boarding & Lodging (Self)</td>
            <td><input type="text" name="self_boarding"></td>
        </tr>

        <tr>
            <td>Investment per Participant</td>
            <td>Rs. <input type="text" name="investment_per_participant"></td>
        </tr>

    </table>

    // Approval Table 

   <table class="approval-table">

    <tr>
        <td colspan="3"><b>Requested by:</b></td>
    </tr>

    <tr>
        <td></td>
        <td class="sign-line">Signature</td>
        <td class="date-line">Date</td>
    </tr>

    <tr>
        <td colspan="3"><b>Recommended by:</b><br>Head of Department</td>
    </tr>

    <tr>
        <td></td>
        <td class="sign-line">Signature</td>
        <td class="date-line">Date</td>
    </tr>

    <tr>
        <td colspan="3"><b>Reviewed by:</b><br>GMHR, ADMIN/IR & C.A</td>
    </tr>

    <tr>
        <td></td>
        <td class="sign-line">Signature</td>
        <td class="date-line">Date</td>
    </tr>

    <tr>
        <td colspan="3"><b>Approved by:</b><br>VPM/CEO</td>
    </tr>

    <tr>
        <td></td>
        <td class="sign-line">Signature</td>
        <td class="date-line">Date</td>
    </tr>

</table>
</div>

</div>
<div class="submit-section">

    <button type="submit" id="submitBtn">
        Submit Request
    </button>

</div>


</form>

</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="js/app.js"></script>

</body>

</html>