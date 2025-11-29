<?php
// File name: index.php
$data_file = "data.txt";

// Handle Add Operation
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $score = trim($_POST['score']);
    $email = trim($_POST['email']);
    $age = trim($_POST['age']);
    $class = trim($_POST['class']);

    if ($name != "" && $score != "" && $email != "" && $age != "" && $class != "") {
        $line = $name . "|" . $score . "|" . $email . "|" . $age . "|" . $class . "\n";
        file_put_contents($data_file, $line, FILE_APPEND);
        header("Location: index.php?msg=added");
        exit;
    }
}

// Handle Delete Operation
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $lines = file($data_file, FILE_IGNORE_NEW_LINES);
    unset($lines[$id]);
    file_put_contents($data_file, implode("\n", $lines));
    header("Location: index.php?msg=deleted");
    exit;
}

// Load all data
$students = [];
if (file_exists($data_file)) {
    $students = file($data_file, FILE_IGNORE_NEW_LINES);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Manager</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        h2 { color: #333; }
        .btn { padding: 8px 12px; text-decoration: none; border-radius: 4px; }
        .add-btn { background: #28a745; color: white; }
        .delete-btn { background: #dc3545; color: white; }
        table { width: 90%; border-collapse: collapse; background: white; margin-top: 10px; }
        th { background: #007bff; color: white; }
        td { text-align: center; padding: 5px; }
        .msg { padding: 10px; width: 50%; border-radius: 5px; margin-bottom: 10px; }
        .success { background: #c3f7c7; border: 1px solid #2b8f33; }
        .error { background: #f7c3c3; border: 1px solid #8f2b2b; }
        input[type=text], input[type=number], input[type=email] { padding:5px; width:180px; margin-right:10px; }
    </style>
</head>
<body>

<h2>Student Manager</h2>

<?php
// Greeting based on time
$hour = date("H");
if ($hour < 12) $greet = "Good Morning";
elseif ($hour < 18) $greet = "Good Afternoon";
else $greet = "Good Evening";
echo "<p>$greet! Welcome.</p>";

// Show messages
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == "added") echo "<div class='msg success'>Student added successfully!</div>";
    if ($_GET['msg'] == "deleted") echo "<div class='msg error'>Student deleted!</div>";
}
?>

<!-- Add Form -->
<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="number" name="score" placeholder="Score 0-100" min="0" max="100" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="number" name="age" placeholder="Age" min="1" required>
    <input type="text" name="class" placeholder="Class" required>
    <button type="submit" name="add" class="btn add-btn">Add Student</button>
</form>

<!-- Display Table -->
<table border="1">
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Score</th>
        <th>Performance</th>
        <th>Email</th>
        <th>Age</th>
        <th>Class</th>
        <th>Action</th>
    </tr>
    <?php
    if (!empty($students)) {
        foreach ($students as $i => $line) {
            list($name, $score, $email, $age, $class) = explode("|", $line);

            // Evaluate score
            if ($score >= 80) $performance = "Excellent 🎉";
            elseif ($score >= 60) $performance = "Good 🙂";
            else $performance = "Needs Improvement 😟";

            echo "<tr>
                    <td>".($i+1)."</td>
                    <td>$name</td>
                    <td>$score</td>
                    <td>$performance</td>
                    <td>$email</td>
                    <td>$age</td>
                    <td>$class</td>
                    <td><a href='?delete=$i' class='delete-btn' onclick='return confirm(\"Delete this student?\")'>Delete</a></td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No student records yet.</td></tr>";
    }
    ?>
</table>

</body>
</html>
