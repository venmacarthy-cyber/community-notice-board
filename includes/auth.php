<?php

session_start();

//Check if user is logged in
function checkLogin() {
    if(isset($SESSION['user_id']))
{
    header("Location: ../
    login.php");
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
