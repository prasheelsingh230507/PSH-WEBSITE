<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $date = $_POST['date'];
    $message = $_POST['message'];

    $to = "info@pshhospital.com";

    $subject = "New Appointment Request";

    $body = "
    Name: $name

    Email: $email

    Phone: $phone

    Department: $department

    Date: $date

    Symptoms: $message
    ";

    $headers = "From: $email";

    if(mail($to, $subject, $body, $headers)) {

        echo "Appointment Sent Successfully";

    } else {

        echo "Error Sending Appointment";

    }

}

?>