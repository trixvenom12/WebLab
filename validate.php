<html>
<body>
<h2>Registration Form</h2>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Password: <input type="password" name="pass"><br><br>

    <input type="submit" name="submit" value="Register">
</form>

<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pass = $_POST['pass'];

    if(empty($name))
        echo "Name is required<br>";

    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        echo "Invalid Email<br>";

    if(!preg_match("/^[0-9]{10}$/", $phone))
        echo "Phone must contain 10 digits<br>";

    if(strlen($pass) < 6)
        echo "Password must contain minimum 6 characters<br>";

    if(!empty($name) &&
       filter_var($email, FILTER_VALIDATE_EMAIL) &&
       preg_match("/^[0-9]{10}$/", $phone) &&
       strlen($pass) >= 6)
    {
        echo "<b>Registration Successful!</b>";
    }
}
?>

</body>
</html>
