<?php 
$connection = mysqli_connect('localhost','root','','win');

if(!$connection){
     echo 'fail' . mysqli_connect_error();
}
