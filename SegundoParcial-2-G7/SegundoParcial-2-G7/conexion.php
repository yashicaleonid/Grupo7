<?php
$con = mysqli_connect("localhost","root","","bd_recetas");
if (!$con) {
    die("Se produjo un error " . mysqli_connect_error());
}