<?php
$id=$_GET['id'];
include 'conn.php';
$query="delete from infopodcast where id='$id'";
$result=mysqli_query($conn,$query);
if($result)
{
    header('Location:tables-data.php');
}else{
    echo "Failed";
}

?>