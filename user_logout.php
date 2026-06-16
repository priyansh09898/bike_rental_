<?php
session_start();

// Destroy the session and logout the user
session_unset();
session_destroy();

// Redirect to the login page
header("Location: index.html");
exit;
