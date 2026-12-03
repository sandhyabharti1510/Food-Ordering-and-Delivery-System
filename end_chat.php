<?php
session_start();

unset($_SESSION['chat_id']);
unset($_SESSION['name']);

header("Location: contact.php");
?>