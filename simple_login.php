<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Login Page</title>
</head>
<!-- The second part is for styling the page, using CSS -->
<style>
    body {
        background-color: #c5e3b5;


    }

    form {
        border-radius: 5px;
        background-color: #f2f2f2;
        padding: 20px;
        width: 30%;
        display: grid;
        justify-content: center;

    }

    label {
        display: block;
    }

    input[type=text],
    input[type=password],
    input[type=email],
    select {
        width: 100%;
        padding: 12px;
        margin: 8px 0;
        display: inline-block;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    input[type=submit] {
        width: 100%;
        background-color: #4CAF50;
        color: white;
        padding: 14px;
        margin: 8px 0;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type=submit]:hover {
        background-color: #45a049;
    }
</style>


<body>
    <div class="login" style="display: flex; justify-content:center">
        <!-- We create a form for login. The form's login is in login_logic.php with method POST -->
        <form action="login_logic.php" method="POST">
            <h1 style="display: flex; justify-content: center;">Here is the login page</h1> <br>
            <!-- Php code for print the error when user mistake or don't enter his data in form  -->
            <?php

            if (isset($_GET['error'])) {
                echo "<p style='color:red'>" . $_GET['error'] . "</p>";
            }
            ?>

            <label for="name">User name</label>
            <input type="text" placeholder="Your nickname" name="name"><br>
            <label for="email">Email</label>
            <input type="email" placeholder="Email" name="email">
            <!-- Php code for print the error when user mistake or don't enter his data in form  -->

            <?php
            if (isset($_GET['error_short_password'])) {
                echo "<p style='color:#b35900'>" . $_GET['error_short_password'] . "</p>";
            }
            ?>
            <label for="password">Password</label>
            <div class="pass" style="display:flex; ">

                <input type="password" placeholder="Password" name="password" id="pass"><br>
                <div class="checkbox" style="display:grid; align-content:center"><label for="show_pass" style="text-align:center;">Show password</label>
                    <!-- With checkbox user can see what password was written. The password field every time changes with clicking the checkbox  -->

                    <input type="checkbox" id="checkbox" name='show_pass'>
                </div>
            </div>
            <br>
            <script>
                let password = document.getElementById("pass"); // we are getting password filed from form by id
                let checkbox = document.getElementById("checkbox"); // getting checkbox field from form by id
                checkbox.onclick = function() {
                    if (checkbox.checked) { // search for checkbox condition and change type of password field
                        password.type = "text";
                    } else {
                        password.type = "password";
                    }
                }
            </script>
            <?php if (isset($_GET["error_password_match"])) {
                echo "<p style='color:#b35900'>" . $_GET["error_password_match"] . "</p>";
            } ?>
            <label for="conf_password">Confirm_Password</label>
            <div class="pass" style="display:flex">

                <input type="password" id="pass2" placeholder="Write password again" name="conf_password"><br>
                <div class="checkbox" style="display:grid; align-content:center"><label for="show_pass" style="text-align:center;">Show password</label>
                    <input type="checkbox" id="checkbox2" name='show_pass'>
                </div>
            </div>
            <script>
                let confirm_pass = document.getElementById('pass2');
                let checkbox_confirm_pass = document.getElementById('checkbox2');
                checkbox_confirm_pass.onclick = function() {
                    if (checkbox_confirm_pass.checked) {
                        confirm_pass.type = "text";
                    } else confirm_pass.type = "password";
                }
            </script>
            <input type="submit">

        </form>
    </div>
</body>

</html>