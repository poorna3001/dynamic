<?php
include 'db.php';

/* Safety check */
if (!isset($_POST['form_id'])) {
    die("Form ID missing. Invalid submission.");
}

$form_id = (int)$_POST['form_id'];
$user_id = 1; // static user for interview

/* Insert main response */
$sql = "INSERT INTO form_responses (form_id, user_id) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $form_id, $user_id);
$stmt->execute();

$response_id = $stmt->insert_id;

/* Insert field values */
foreach ($_POST as $key => $value) {
    if (strpos($key, 'field_') === 0) {
        $field_id = (int)str_replace('field_', '', $key);

        $sql2 = "INSERT INTO form_response_values (response_id, field_id, value)
                 VALUES (?, ?, ?)";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("iis", $response_id, $field_id, $value);
        $stmt2->execute();
    }
}

echo "<h3>Form submitted successfully</h3>";
echo "<a href='forms.php'>Back to Forms</a>";
?>
