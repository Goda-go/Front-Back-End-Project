<?php 
include './inc/connection.php';
include './inc/form.php';
//calling the Queries From The Back-End To Front End 
include './inc/select.php';
//closing connection
include './inc/db_close.php';
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./Css_pr2/bootstrap.rtl.min.css">
        <link rel="stylesheet" href="./CSS_pr2/style2.css">
        <title>Document</title>
    </head>
    <body>
        <div class="container">
            <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
                <div class="col-md-5 p-lg-5 mx-auto my-5">
                <img src="./Images/goda2.jpg" alt="">
                <h1 class="display-4 fw-normal">Win With GODA</h1>
                <p class="lead fw-normal">Time Remaining for Start !</p>
                <h3 id="counter"></h3>
                <p class="lead fw-normal">For Winning a Free Iphone 18 Pro Max </p>
                <a class="btn btn-outline-secondary" href="#">Coming soon</a>
                </div>
            </div>









        <!-- Form  -->
        <div class="container">
            <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
        <form class="mt-3" action="index.php" method="POST">
            <div class="mb-3">
                <label for="fistname"  class="form-label">First Name</label>
                <input type="text" class="form-control"  name="firstname" id="firstname" value="<?php echo $firstName ?>">
                <div class="form-text error"><?php echo $errors['firstNameError'] ?></div>
            </div>
            <div class="mb-3">
                <label for="lastname" class="form-label">Last Name</label>
                <input type="text" class="form-control"  name="lastname" id="firstname" value="<?php echo $lastName ?>">
                <div class="form-text error"><?php echo $errors['lastNameError'] ?></div>
            </div>
            <div class="mb-3">
                <label for="email"   class="form-label">Email address</label>
                <input type="text" class="form-control"   name="email" id="email" value="<?php echo $email ?>">
                <div class="form-text error"><?php echo $errors['emailError'] ?></div>
            </div>        
            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        </form>
            </div>
        </div>



        <!-- Button trigger modal -->
        <div class="d-grid col-6 mx-auto my-5">
            <button type="button" id="winner" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Choose The Winner 
            </button>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Our Winnder IS </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <?php 
                foreach($users as $user):?>
                 <h1 class="modal-title " id="exampleModalLabel"><?php  echo htmlspecialchars($user['firstname']) .' ' . 
                            htmlspecialchars($user['lastname']) ?> </h1>
            <?php endforeach ;?>               
            </div>  
            </div>
        </div>
        </div>

        <div class="row mb-5 pb-5" id="cards">
            <?php 
                foreach($users as $user):?>
                <div class="col-sm-6">
                    <div class="card my-2 bg-light">
                        <div class="card-body">
                            <h5 class='card-little'><?php  echo htmlspecialchars($user['firstname']) .' ' . 
                            htmlspecialchars($user['lastname']) ?> </h5>
                            <p class='card-text'><?php echo htmlspecialchars($user['email']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach ;?>
        </div>    

        <script src="./java_script/bootstrap.bundle.min.js"></script>   
        <script src="./java_script/script.js "></script>
        <script src="./java_script/random.js"></script>
    </body>
    </html>
    
