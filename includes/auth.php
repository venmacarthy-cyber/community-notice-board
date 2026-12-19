<?php

session_start();

//Check if user is logged in
function checkLogin() {
    if(!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

//Logout function
function logoutUser(){
    session_unset();
    session_destroy();

    header("Location: ../login.php");
}

?>

