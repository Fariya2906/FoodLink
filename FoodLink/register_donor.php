<?php
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $food = $_POST['food'];

    $sql = "INSERT INTO donors (name, food)
            VALUES ('$name', '$food')";

    if ($conn->query($sql) === TRUE) {
        $message = "Donation submitted successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Donate Food - FoodLink</title>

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
    max-width:600px;
    margin:60px auto;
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

.success{
    color:green;
    text-align:center;
    margin-top:15px;
}

footer{
    background:#333;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}

</style>

</head>
<body>

<header>
<div class="logo">FoodLink</div>

<nav>
<a href="index.php">Home</a>
<a href="register_donor.php">Donate Food</a>
<a href="register_ngo.php">NGO Register</a>
<a href="admin.php">Admin</a>
</nav>
</header>

<div class="container">

<h2>Food Donation Form</h2>

<form method="POST">

<input type="text"
       name="name"
       placeholder="Enter Donor Name"
       required>

<input type="text"
       name="food"
       placeholder="Enter Food Item"
       required>

<button type="submit">
Submit Donation
</button>

</form>

<div class="success">
<?php echo $message; ?>
</div>

</div>

<footer>
© 2026 FoodLink | Developed by Fariya Sheik
</footer>

</body>
</html>