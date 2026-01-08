<?php
session_start();

session_destroy();

header("Location: index.php?page=admin/login");
header("Location: index.php?page=customer/login");
exit();
?>
