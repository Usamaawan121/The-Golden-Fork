<?php
include("config.php");

if (isset($_POST['reserve'])) {
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $date   = mysqli_real_escape_string($conn, $_POST['date']);
    $time   = mysqli_real_escape_string($conn, $_POST['time']);
    $guests = mysqli_real_escape_string($conn, $_POST['guests']);

    $query = "INSERT INTO reservations (name, email, date, time, guests)
              VALUES ('$name', '$email', '$date', '$time', '$guests')";

    if (mysqli_query($conn, $query)) {
        // Redirect back with success flag
        header("Location: reservation.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
