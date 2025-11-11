<?php
//start or continue with session 

session_start();

//destrou current session 

session_destroy();

//redirect to login form 


header('refresh:0;url=signin.html');
?>