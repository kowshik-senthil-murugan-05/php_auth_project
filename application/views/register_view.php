<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registration Page</title>
    <link rel="stylesheet"
        href="<?php echo base_url("assets/css/style.css"); ?>">
</head>
    <body>
        <div class="reg-container">

            <form method="post">
                
                    <h2 class="form-header">Registration Form</h2>

                    <div class="inputs">
                        Username:
                        <input type="text"
                            placeholder="Enter username"
                            name="username"
                            required> 

                        Password:
                        <input type="password"
                            placeholder="Enter password"
                            name="password"
                            required> 

                        <button class="reg-btn" type="submit">Register</button>
                    </div>

                    <div class="nav-login">
                        <p>Already a registerd user?</p>

                        <a href="<?php echo base_url("index.php/login") ?>">Login</a>
                    </div>
                
            </form>

            <?php
                if($message != ""){
                    echo "<h2 class='error'>$message</h2>";
                }
            ?>

        </div>
    </body>
</html>