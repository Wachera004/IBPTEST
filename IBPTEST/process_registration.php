<?php

// processing registration request

if ($_SERVER['REQUEST_METHOD']== 'POST'){
    //Retrive form data
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $gender = $_POST['gender'];

    //Display receive data
    echo "<h2> Registration Successful </h2>";
    echo "<strong> Full Name: </strong> $fullname";
    echo "<strong> Email: </strong> $email";
    echo "<strong> Age: </strong> $age";
    echo "<strong> Course: </strong> $course";
    echo "<strong> Gender:</strong> $gender";


   
}