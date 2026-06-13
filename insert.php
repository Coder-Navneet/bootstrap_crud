<?php

include 'conn.php';
extract($_POST);
if(isset($_POST['completname']) && isset($_POST['completemail']) && isset($_POST['completmobile']) && isset($_POST['completplace'])){
$sql = "insert into crud (name,email,mobile,place) values('$completname','$completemail','$completmobile','$completplace')";
 $result = mysqli_query($conn,$sql); 

 
}

?>