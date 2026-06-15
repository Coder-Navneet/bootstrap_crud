<?php

include 'conn.php' ;
if(isset($_POST['updateid'])){
    $user_id = $_POST['updateid'];

    $sql = "SELECT * FROM crud WHERE id= $user_id";
    $result = mysqli_query($conn,$sql);
    $response =array();
    while($row=mysqli_fetch_assoc($result)){
        $response = $row ;
    }
    echo json_encode($response);
}else{
    $response['status'] = 200;
    $response['message'] ="Invaild or data not found";
}

//update query 

if(isset($_POST['hiddendata'])){
    $unique_id = $_POST['hiddendata'];
    $update_name = $_POST['updatename']; 
    $update_email = $_POST['updateemail']; 
    $update_mobile = $_POST['updatemobile']; 
    $update_place = $_POST['updateplace']; 

    $sql = "UPDATE crud SET name='$update_name',email='$update_email',mobile='$update_mobile',place='$update_place' WHERE id ='$unique_id'";
    $result = mysqli_query($conn,$sql);


}
?>