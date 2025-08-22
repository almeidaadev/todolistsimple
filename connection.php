<?php

const HOST = "localhost";
const NAME = "root";
const PASS = "";
const DBNAME = "todolist";

$conn = mysqli_connect(HOST, NAME, PASS, DBNAME);

if (!$conn) {
    die("Connection failed" . mysqli_connect_error());
}
