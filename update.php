<?php

include 'conn.php' ;
if(isset($_POST['updateid'])){
    $userid = $_POST['updateid'];

    $sql = "SELECT * FROM 'crud' WHERE id= '$userid'";
    $result = mysqli_query($conn,$sql);
    $response = array();
    while($row=mysqli_fetch_assoc($result)){
        $response = $row ;
    }
    echo json_encode($response);
}else{
    $response['status'] = 200;
    $response['message'] ="Invaild or data not found";
}
?>