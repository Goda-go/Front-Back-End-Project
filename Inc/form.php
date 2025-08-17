<?php 
$firstName = $_POST['firstname'] ?? '';
$lastName  = $_POST['lastname']  ?? '';
$email     = $_POST['email']     ?? '';

$errors = [
    'firstNameError' => '',
    'lastNameError' => '',
    'emailError' => '',


];


if (isset($_POST['submit'])) {
    //Protecting the database : 
    $firstName = mysqli_real_escape_string($connection,$_POST['firstname']);
    $lastName =  mysqli_real_escape_string($connection,$_POST['lastname']);
    $email =     mysqli_real_escape_string($connection,$_POST['email']); 
    //adding the Input and sending it to the database
    $SQL = "INSERT INTO users (firstname, lastname, email) 
            VALUES ('$firstName', '$lastName', '$email')";
    //Form Validation 
    if(empty($firstName)){  
        $errors['firstNameError'] ='Please Enter First Name';
    }elseif(empty($lastName)){
        $errors['lastNameError']='Please Enter Last Name';
    }elseif(empty($email)){
        $errors['emailError'] ='Please Enter Email';
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['emailError'] =  'Please Enter a Vaild Email! ';
    }else{
        if (mysqli_query($connection, $SQL)) {
            header('Location: index.php');
        }else{
                echo 'Error: ' . mysqli_error($connection);
            }
    }
}