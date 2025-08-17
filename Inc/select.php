<?php 
$SQL = 'SELECT * FROM users ORDER BY RAND() LIMIT 1';
$result= mysqli_query($connection, $SQL);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC );