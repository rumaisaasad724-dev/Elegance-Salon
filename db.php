<?php

$conn = mysqli_connect("localhost", "root", "", "salon_db");

if ($conn) {
    // Database Connected
}

else {
    echo "Database Connection Failed";
}

?>