<?php
include 'conn.php';

if (isset($_POST['displayData'])) {
    $table = '<table class="table ">
  <thead>
    <tr class=" table-dark">
      <th scope="col">Sno.</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile No.</th>
      <th scope="col">place</th>
      <th scope="col">Operation</th>
    </tr>
  </thead>
    <tbody>
';

    $sql = "SELECT * FROM crud ";
    $result = mysqli_query($conn, $sql);
    $i = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        $name = $row['name'];
        $email = $row['email'];
        $mobile = $row['mobile'];
        $place = $row['place'];
        $table .= '<tr>
      <td >' . $i  . '</td>
      <td>' . $name . '</td>
      <td>' . $email . '</td>
      <td>' . $mobile . '</td>
      <td>' . $place . '</td>
      <td>' . '<button class="btn btn-dark "><a class="text-light text-decoration-none" onclick="GetUpdate('.$id.');">update</a></button>
                <button class="btn btn-danger " onclick="DeleteUser(' . $id . ');"><a  class="text-light text-decoration-none">delete</a></button>' . '</td>
        </tr>';
        $i++;
    }

    $table .= '  <tbody> </table>';
    echo $table;
}
