<?php
session_start(); // පවතින session එක හඳුනා ගැනීමට එය ආරම්භ කරන්න

// සියලුම session variables ඉවත් කිරීම
session_unset();

// session එක සම්පූර්ණයෙන්ම විනාශ කිරීම
session_destroy();

// පරිශීලකයා නැවත index.php (Home Page) වෙත යොමු කිරීම
header("Location: index.php");
exit();
?>