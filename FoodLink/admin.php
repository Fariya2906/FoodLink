<?php
include 'config.php';

if(isset($_GET['delete_donor'])){
    $id = $_GET['delete_donor'];
    $conn->query("DELETE FROM donors WHERE id=$id");
    header("Location: admin.php");
}

if(isset($_GET['delete_ngo'])){
    $id = $_GET['delete_ngo'];
    $conn->query("DELETE FROM ngos WHERE id=$id");
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard - FoodLink</title>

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
    width:90%;
    margin:40px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

h2{
    color:#2e8b57;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2e8b57;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

.delete-btn{
    background:red;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
}

.delete-btn:hover{
    background:darkred;
}

footer{
    background:#333;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:40px;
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

<div class="card">

<h2>Donor Records</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Food Item</th>
<th>Action</th>
</tr>

<?php

$result = $conn->query("SELECT * FROM donors");

while($row = $result->fetch_assoc())
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['food']; ?></td>

<td>
<a class="delete-btn"
href="admin.php?delete_donor=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

<div class="card">

<h2>NGO Records</h2>

<table>

<tr>
<th>ID</th>
<th>NGO Name</th>
<th>Action</th>
</tr>

<?php

$result = $conn->query("SELECT * FROM ngos");

while($row = $result->fetch_assoc())
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>

<td>
<a class="delete-btn"
href="admin.php?delete_ngo=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<footer>
© 2025 FoodLink | Developed by Fariya 
</footer>

</body>
</html>