<?php
include 'db.php';

/* Fetch all forms */
$sql = "SELECT * FROM forms ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Forms</title>
</head>
<body>

<h2>Available Forms</h2>

<?php
if ($result->num_rows > 0) {
    while ($form = $result->fetch_assoc()) {
        echo '<p>
                <a href="form.php?form_id=' . $form['id'] . '">
                    ' . htmlspecialchars($form['form_name']) . '
                </a>
              </p>';
    }
} else {
    echo "<p>No forms available.</p>";
}
?>

</body>
</html>
