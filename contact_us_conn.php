<?php
    include "db_conn.php"; 

    if (isset($_POST['submit'])) {
        
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $message = $_POST['message'];

        $sql = "INSERT INTO `sam_boutique`(`id`, `name`, `email`, `phone`, `message`) 
                VALUES (NULL, '$name', '$email', '$phone', '$message')";

        
        $result = mysqli_query($conn, $sql);

        if ($result) {
            /
            header("Location: contact_us.php?msg=Message sent successfully");
        } else {
            echo "Failed: " . mysqli_error($conn);
        }
    }
?>
 