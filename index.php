<?php
$student_name = "";
$grades = [
    "math" => "",
    "science" => "",
    "english" => "",
    "history" => "",
    "art" => ""
];
$error = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST["student_name"];
    $grades["math"] = $_POST["grade_math"];
    $grades["science"] = $_POST["grade_science"];
    $grades["english"] = $_POST["grade_english"];
    $grades["history"] = $_POST["grade_history"];
    $grades["art"] = $_POST["grade_art"];

    if ($student_name == "") {
        $error = "Error: Student name is required.";
    } else {
        foreach ($grades as $g) {
            if ($g == "" || !is_numeric($g) || $g < 65 || $g > 100) {
                $error = "Error: All fields required, grades must be between 65 and 100.";
                break;
            }
        }
    }

    if ($error == "") {
        $total = $grades["math"] + $grades["science"] + $grades["english"] + $grades["history"] + $grades["art"];
        $average = $total / 5;

        if ($average >= 97.5) {
            $final_grade = 1;
        } else if ($average >= 94.5) {
            $final_grade = 1.25;
        } else if ($average >= 91.5) {
            $final_grade = 1.5;
        } else if ($average >= 88.5) {
            $final_grade = 1.75;
        } else if ($average >= 85.5) {
            $final_grade = 2;
        } else if ($average >= 82.5) {
            $final_grade = 2.25;
        } else if ($average >= 79.5) {
            $final_grade = 2.5;
        } else if ($average >= 75.5) {
            $final_grade = 2.75;
        } else if ($average >= 74.5) {
            $final_grade = 3;
        } else {
            $final_grade = 5;
        }

        if ($final_grade == 5) {
            $status = "Failed";
        } else {
            $status = "Pass";
        }

        $result .= "<h1>Student Grade Result</h1>";
        $result .= "<h3>Student Report Card</h3>";
        $result .= "<p><strong>Student name:</strong> $student_name</p>";
        $result .= "<hr>";
        $result .= "<p>Student Individual Grades</p>";
        foreach ($grades as $subject => $grade) {
            $result .= "<p><strong>" . ucfirst($subject) . ":</strong> $grade</p>";
        }
        $result .= "<hr>";
        $result .= "<br>";
        $result .= "<p><strong> Summary:  </strong></p>";
        $result .= "<br>";
        $result .= "<br>";
        $result .= "<p><strong>Average:</strong> " . round($average, 2) . "</p>";
        $result .= "<p><strong>Letter Grade:</strong> $final_grade</p>";
        $result .= "<p><strong>Status:</strong> $status</p>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Grade Calculator</title>
</head>

<body>
    <h1>Student Grade Calculator</h1>

    <?php if ($error != "") { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="post">
        <label>Student Name:</label><br>
        <input type="text" name="student_name" value="<?php echo $student_name; ?>"><br><br>

        <label>Math:</label><br>
        <input type="text" name="grade_math" value="<?php echo $grades['math']; ?>"><br><br>

        <label>Science:</label><br>
        <input type="text" name="grade_science" value="<?php echo $grades['science']; ?>"><br><br>

        <label>English:</label><br>
        <input type="text" name="grade_english" value="<?php echo $grades['english']; ?>"><br><br>

        <label>History:</label><br>
        <input type="text" name="grade_history" value="<?php echo $grades['history']; ?>"><br><br>

        <label>Art:</label><br>
        <input type="text" name="grade_art" value="<?php echo $grades['art']; ?>"><br><br>

        <input type="submit" value="Calculate">
    </form>

    <hr>
    <?php echo $result; ?>
</body>

</html>