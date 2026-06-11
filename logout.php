<?php

session_start();
session_destroy();

header("Location: ../koleksi.php");
exit;

?>