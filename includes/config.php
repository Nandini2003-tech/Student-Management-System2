<?php
$conn = mysqli_connect("localhost", "root", "", "3-realphp");
if (!$conn) {
   die("connection failed " . mysqli_connect_error());
}
