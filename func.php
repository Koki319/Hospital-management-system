<?php
session_start();
$con=mysqli_connect("localhost","root","","myhmsdb");

if(isset($_POST['patsub'])){
    echo "Patient login/register logic";
}

if(isset($_POST['update_data'])){
    echo "Update payment status";
}

if(isset($_POST['doc_sub'])){
    echo "Add doctor";
}
?>
