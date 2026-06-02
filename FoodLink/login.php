<?php
session_start();
include 'config.php';

$message="";

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql="SELECT * FROM admins
          WHERE username='$username'
          AND password='$password'";

    $result=$conn->query($sql);

    if($result->num_rows>0)
    {
        $_SESSION['admin']=$username;
        header("Location: admin.php");
        exit();
    }
    else
    {
        $message="Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login - FoodLink</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f4f4f4;
}

header{
    background:#2e8b57;
    color:white;
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:28px;
    font-weight:bold;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}

.container{
    max-width:500px;
    margin:80px auto;
}

.card{
    background:white;
    padding:40px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    color:#2e8b57;
    text-align:center;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    background:#2e8b57;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#246b44;
}

.error{
    color:red;
    text-align:center;
    margin-top:10px;
}

footer{
    background:#333;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:80px;
}

</style>

</head>

<body>

<header>

<div class="logo">
FoodLink
</div>

<nav>
<a href="index.php">Home</a>
<a href="register_donor.php">Donate Food</a>
<a href="register_ngo.php">NGO Register</a>
</nav>

</header>

<div class="container">

<div class="card">

<h2>Admin Login</h2>

<form method="POST">

<input
type="text"
name="username"
placeholder="Enter Username"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button type="submit">
Login
</button>

</form>

<div class="error">
<?php echo $message; ?>
</div>

</div>

</div>

<footer>
© 2026 FoodLink | Developed by Fariya Sheik
</footer>

</body>
</html>