<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");

require_once "Student.php";
$student = new Student();
$student->delete($_GET['id']);

header("Location: index.php");
exit();