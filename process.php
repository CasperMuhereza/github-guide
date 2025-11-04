<?php
session_start();

// initializing variables
$Username = "";
$Password = "";
$Errors = array();

// connect to the database
$db = mysqli_connect('localhost', 'root', '', 'cafe'); // Note: 'cafe' likely refers to a database name. The password field is currently empty in the guide, but may need to be updated.

// REGISTER USER
if (isset($_POST['reg_user'])) {
    // receive all input values from the form
    $Username = mysqli_real_escape_string($db, $_POST['username']);
    $Password = mysqli_real_escape_string($db, $_POST['password']);
    $Confirm_Password = mysqli_real_escape_string($db, $_POST['confirm_password']);

    // form validation: ensure that the form is correctly filled ...
    // ... by adding (array_push()) corresponding error unto $Errors array
    if (empty($Username)) {
        array_push($Errors, "Username is required");
    }
    if (empty($Password)) {
        array_push($Errors, "Password is required");
    }
    if ($Password != $Confirm_Password) {
        array_push($Errors, "The two passwords do not match");
    }

    // first check the database to make sure
    // a user does not already exist with the same username
    $user_check_query = "SELECT * FROM user WHERE username='$Username' LIMIT 1";
    $result = mysqli_query($db, $user_check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) { // if user exists
        if ($user['username'] === $Username) {
            array_push($Errors, "Username already exists");
        }
    }

    // Finally, register user if there are no errors in the form
    if (count($Errors) == 0) {
        $Password = md5($Password); //encrypt the password before saving in the database

        $query = "INSERT INTO user (username, password)
                  VALUES('$Username', '$Password')";
        mysqli_query($db, $query);
        $_SESSION['username'] = $Username;
        $_SESSION['success'] = "You have signed up successfully.";
        header('location: index.php');
    }
}

// LOGIN USER
if (isset($_POST['login_user'])) {
    $Username = mysqli_real_escape_string($db, $_POST['username']);
    $Password = mysqli_real_escape_string($db, $_POST['password']);

    if (empty($Username)) {
        array_push($Errors, "Username is required");
    }
    if (empty($Password)) {
        array_push($Errors, "Password is required");
    }

    if (count($Errors) == 0) {
        $Password = md5($Password);
        $query = "SELECT * FROM user WHERE username='$Username' AND password='$Password'";
        $results = mysqli_query($db, $query);

        if (mysqli_num_rows($results) == 1) {
            $_SESSION['username'] = $Username;
            $_SESSION['success'] = "You are now logged in.";
            header('location: index.php');
        } else {
            array_push($Errors, "Wrong username/password");
        }
    }
}
?>

