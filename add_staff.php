<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "admin") {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","pusat_islam");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

if(isset($_POST["submit"])) {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $usertype = "staff"; // new staff

    if($username && $password) {
        // Hash password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, usertype) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $username, $hashedPassword, $usertype);
        if(mysqli_stmt_execute($stmt)){
            $message = "New staff created successfully!";
        } else {
            $message = "Error: Could not create staff.";
        }
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
/* --- Fullscreen YouTube Background Video --- */
.video-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: -2;
}

.video-wrapper iframe {
    width: 100%;
    height: 100%;
    object-fit: cover;
    pointer-events: none;
}

.video-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5); /* dark overlay */
    z-index: -1;
}

/* --- Username Display --- */
.username-display {
    position: fixed;
    top: 10px;
    left: 10px;
    background: rgba(0,0,0,0.6);
    color: #fff;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
    z-index: 10;
    font-family: Arial, sans-serif;
}

/* --- Form Styles --- */
body{
    font-family: Arial, sans-serif;
    margin:0;
    padding:0;
    color: #fff;
}

form{
    background: rgba(255,255,255,0.95);
    padding: 40px 30px;
    border-radius: 15px;
    max-width: 600px;
    margin: 100px auto;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
    color: #000;
}

form input{
    width: 100%;
    padding: 15px;
    margin: 15px 0;
    font-size: 16px;
    border-radius: 8px;
    border:1px solid #ccc;
}

form button{
    width: 100%;
    padding: 15px;
    font-size: 18px;
    background:#27ae60;
    border:none;
    color:white;
    cursor:pointer;
    border-radius:8px;
    transition:0.3s;
}

form button:hover{
    background:#219150;
}

.message{
    text-align:center;
    margin-bottom:20px;
    color:green;
    font-weight:bold;
    font-size:16px;
}

.logout{
    text-align:center;
    margin-top:20px;
}

.logout a{
    color:white;
    text-decoration:none;
    background:#e74c3c;
    padding:10px 20px;
    border-radius:8px;
    transition:0.3s;
}

.logout a:hover{
    background:#c0392b;
}
</style>
</head>
<body>

<!-- Logged-in Username -->
<div class="username-display">
    Logged in as: <?php echo htmlspecialchars($_SESSION['username']); ?>
</div>

<!-- Fullscreen YouTube Background Video -->
<div class="video-wrapper">
  <iframe src="https://www.youtube.com/embed/f5-5ojUyglw?autoplay=1&mute=1&controls=0&loop=1&playlist=f5-5ojUyglw&modestbranding=1&showinfo=0"
  frameborder="0"
  allow="autoplay; fullscreen"
  allowfullscreen></iframe>
</div>
<div class="video-overlay"></div>

<h2 style="text-align:center; margin-top:80px;">Add New Staff Member</h2>

<?php if($message) echo "<div class='message'>$message</div>"; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Staff Username" required>
    <input type="password" name="password" placeholder="Staff Password" required>
    <button type="submit" name="submit">Create Staff</button>
</form>

<div class="logout">
    <a href="adminhome.php">Back to Dashboard</a>
</div>

</body>
</html>