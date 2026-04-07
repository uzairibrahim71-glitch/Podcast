<?php
$id=$_GET['id'];
include 'conn.php';
$query="delete from contact where id='$id'";
$result=mysqli_query($conn,$query);
if($result)
{
    header('Location:contact.php');
}else{
    echo "Failed";
}

?>