<?php
    
    $conn = mysqli_connect('localhost','root','','podcasttmingle');

    if(!$conn){
        echo "Connection Failed: " . mysqli_error($conn); 
    }

?>