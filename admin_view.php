
<?php include 'db.php';
$res=$conn->query("SELECT * FROM form_responses");
while($r=$res->fetch_assoc()){
 echo "Response ID ".$r['id']."<br>";
 $vals=$conn->query("SELECT f.label,v.value FROM form_response_values v 
 JOIN form_fields f ON f.id=v.field_id WHERE v.response_id=".$r['id']);
 while($v=$vals->fetch_assoc()){
  echo $v['label']." : ".$v['value']."<br>";
 }
 echo "<hr>";
}
?>
