
<?php

// Student names and marks
$students = [
    "Ahmad" => 85,
    "Farid" => 72,
    "Maryam" => 91,
    "Zahra" => 58,
    "Hamid" => 43
];

// Function to calculate grade
function getGrade($mark)
{
    if ($mark >= 90) {
        return "A";
    } elseif ($mark >= 80) {
        return "B";
    } elseif ($mark >= 70) {
        return "C";
    } elseif ($mark >= 60) {
        return "D";
    } else {
        return "F";
    }
}

// Function to check whether student passed
function isPassed($mark, $passingMark = 50)
{
    return $mark >= $passingMark;
}

// Function to calculate class average
function calculateAverage($marks)
{
    return array_sum($marks) / count($marks);
}

// Calculate highest and lowest marks
$highestMark = max($students);
$lowestMark = min($students);

// Count passed and failed students
$passedCount = 0;
$failedCount = 0;

foreach ($students as $name => $mark) {

    if (isPassed($mark)) {
        $passedCount++;
    } else {
        $failedCount++;
    }
}

$classAverage = calculateAverage($students);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Marks Report</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        .highest {
            background-color: #c8f7c5;
            font-weight: bold;
        }

        .lowest {
            background-color: #ffc7c7;
            font-weight: bold;
        }

        .passed {
            color: green;
            font-weight: bold;
        }

        .failed {
            color: red;
            font-weight: bold;
        }

        .summary {
            width: 80%;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
        }
    </style>
</head>

<body>

    <h1>Student Marks Report</h1>

    <table>

        <tr>
            <th>Student Name</th>
            <th>Mark</th>
            <th>Grade</th>
            <th>Status</th>
        </tr>

        <?php foreach ($students as $name => $mark): ?>

            <?php
            $grade = getGrade($mark);
            $passed = isPassed($mark);

            // Highlight highest and lowest marks
            if ($mark == $highestMark) {
                $rowClass = "highest";
            } elseif ($mark == $lowestMark) {
                $rowClass = "lowest";
            } else {
                $rowClass = "";
            }
            ?>

            <tr class="<?= $rowClass ?>">

                <td><?= htmlspecialchars($name) ?></td>

                <td><?= $mark ?></td>

                <td><?= $grade ?></td>

                <td>
                    <?php if ($passed): ?>
                        <span class="passed">Passed</span>
                    <?php else: ?>
                        <span class="failed">Failed</span>
                    <?php endif; ?>
                </td>

            </tr>

        <?php endforeach; ?>

    </table>

    <div class="summary">

        <h2>Class Summary</h2>

        <p>
            <strong>Class Average:</strong>
            <?= number_format($classAverage, 2) ?>
        </p>

        <p>
            <strong>Highest Mark:</strong>
            <?= $highestMark ?>
        </p>

        <p>
            <strong>Lowest Mark:</strong>
            <?= $lowestMark ?>
        </p>

        <p>
            <strong>Passed Students:</strong>
            <?= $passedCount ?>
        </p>

        <p>
            <strong>Failed Students:</strong>
            <?= $failedCount ?>
        </p>

    </div>

</body>

</html>

