<?php
include 'config.php';

$donorCount = $conn->query("SELECT COUNT(*) AS total FROM donors")->fetch_assoc()['total'];
$ngoCount = $conn->query("SELECT COUNT(*) AS total FROM ngos")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FoodLink - Connecting Food to Those in Need</title>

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

/* Header */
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
    font-size:16px;
}

nav a:hover{
    text-decoration:underline;
}

/* Hero Section */
.hero{
    text-align:center;
    padding:100px 20px;
    background:white;
}

.hero h1{
    font-size:42px;
    color:#2e8b57;
    margin-bottom:20px;
}

.hero p{
    font-size:18px;
    color:#555;
    max-width:700px;
    margin:auto;
}

.btn{
    display:inline-block;
    margin-top:30px;
    background:#2e8b57;
    color:white;
    padding:12px 25px;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#246b44;
}

/* Features */
.features{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:20px;
    padding:50px 20px;
}

.card{
    background:white;
    width:280px;
    padding:25px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.card h3{
    color:#2e8b57;
    margin-bottom:10px;
}

/* Statistics */
.stats{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    padding:40px;
}

.stat-card{
    background:#2e8b57;
    color:white;
    width:250px;
    padding:30px;
    text-align:center;
    border-radius:10px;
}

.stat-card h2{
    font-size:40px;
}

/* Footer */
footer{
    background:#333;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:30px;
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
    <a href="admin.php">Admin Dashboard</a>
</nav>

</header>

<section class="hero">

<h1>Connecting Food to Those in Need</h1>

<p>
FoodLink is a platform that helps reduce food waste by connecting food donors
with NGOs, shelters, orphanages, and old-age homes. Together, we can ensure
that surplus food reaches people who need it most.
</p>

<a href="register_donor.php" class="btn">
Donate Food
</a>

</section>

<section class="features">

<div class="card">
    <h3>🍲 Food Donation</h3>
    <p>
    Donate excess food from homes, restaurants,
    and events.
    </p>
</div>

<div class="card">
    <h3>🏢 NGO Network</h3>
    <p>
    Registered NGOs can receive food donations
    and distribute them efficiently.
    </p>
</div>

<div class="card">
    <h3>📊 Tracking System</h3>
    <p>
    Monitor food donations and NGO registrations
    through the admin dashboard.
    </p>
</div>

</section>

<section class="stats">

<div class="stat-card">
    <h2><?php echo $donorCount; ?></h2>
    <p>Total Donors</p>
</div>

<div class="stat-card">
    <h2><?php echo $ngoCount; ?></h2>
    <p>Registered NGOs</p>
</div>

</section>

<footer>
    <p>© 2025 FoodLink | Developed by Fariya</p>
</footer>

</body>
</html>