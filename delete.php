<?php
include 'conn.php';

if(isset($_POST['deleteid'])){
    $unique = $_POST['deleteid'];

    $sql = "DELETE FROM crud  where id='$unique'";
    $result = mysqli_query($conn,$sql);
}

?>