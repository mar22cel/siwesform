<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname   = htmlspecialchars($_POST['fname']);
    $lname   = htmlspecialchars($_POST['lname']);
    $dob     = htmlspecialchars($_POST['dob']);
    $gmail   = htmlspecialchars($_POST['gmail']);
    $phoneno = htmlspecialchars($_POST['phoneno']);

    $to = "onunkwormarcel@gmail.com";

    $subject = "New Form Submission from $fname $lname";

    $message = "
    First Name: $fname\n
    Last Name: $lname\n
    Date of Birth: $dob\n
    Email: $gmail\n
    Phone Number: $phoneno\n
    ";

    $headers = "From: no-reply@yourdomain.com\r\n";
    $headers .= "Reply-To: $gmail\r\n";

    if (mail($to, $subject, $message, $headers)) {
        header("Location: success.html");
        exit();
    } else {
        header("Location: error.html");
        exit();
    }
}
?>
