
<?php include 'db.php'; ?>
<form method="post">
Form Name: <input name="form_name">
<button name="save">Create</button>
</form>
<?php
if(isset($_POST['save'])){
 $conn->query("INSERT INTO forms(form_name) VALUES('".$_POST['form_name']."')");
 echo "Form Created";
}
?>
