<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Page</title>
    <link rel="stylesheet"
        href="<?php echo base_url("assets/css/style.css"); ?>">
</head>
    <body>
        
        <div class="reg-container">

            <form method="post">
                
                    <h2 class="form-header">Login Form</h2>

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

                        <button class="reg-btn" type="submit">Login</button>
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
