<?php
include 'db.php';

/* Validate form_id */
if (!isset($_GET['form_id'])) {
    die("Form ID missing in URL");
}

$form_id = (int)$_GET['form_id'];

/* Fetch fields */
$sql = "SELECT * FROM form_fields WHERE form_id = $form_id ORDER BY sort_order";
$fields = $conn->query($sql);
?>

<h2>Dynamic Form</h2>

<form method="post" action="submit.php">
    <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">

    <?php while ($f = $fields->fetch_assoc()) { ?>

        <label><?php echo $f['label']; ?></label><br>

        <?php if ($f['type'] == 'text') { ?>
            <input type="text"
                   name="field_<?php echo $f['id']; ?>"
                   placeholder="<?php echo $f['placeholder']; ?>"
                   <?php echo $f['required'] ? 'required' : ''; ?>>
        <?php } ?>

        <br><br>

    <?php } ?>

    <button type="submit">Submit</button>
</form>
