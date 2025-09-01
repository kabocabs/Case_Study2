<?php
$name = $_GET['name'] ?? "N/A";
$score = $_GET['score'] ?? null;

$grade = "";
$remark = "";

if ($score !== null && is_numeric($score)) {
    $score = (int) $score;

    if ($score >= 95 && $score <= 100) {
        $grade = "A (Excellent)";
        $remark = "Outstanding Performance!";
    } elseif ($score >= 90) {
        $grade = "B (Very Good)";
        $remark = "Great Job!";
    } elseif ($score >= 85) {
        $grade = "C (Good)";
        $remark = "Good effort, keep it up!";
    } elseif ($score >= 75) {
        $grade = "D (Needs Improvement)";
        $remark = "Work harder next time.";
    } elseif ($score >= 0) {
        $grade = "F (Failed)";
        $remark = "You need to improve.";
    } else {
        $grade = "Invalid Score";
        $remark = "Please enter a valid score (0-100).";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Grading Result</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6fa;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #0d6efd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #0d6efd;
            color: white;
        }
        .remark {
            font-weight: bold;
            color: #0d6efd;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Student Grading Result</h2>
    <table>
        <tr>
            <th>Student Name</th>
            <td><?= $name ?></td>
        </tr>
        <tr>
            <th>Final Score</th>
            <td><?= $score ?></td>
        </tr>
        <tr>
            <th>Grade</th>
            <td><?= $grade ?></td>
        </tr>
        <tr>
            <th>Remarks</th>
            <td class="remark"><?= $remark ?></td>
        </tr>
    </table>
</div>
</body>
</html>
  