<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["usertype"] !== "staff") {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","pusat_islam");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* SAVE BOOKING */
if(isset($_POST["save"])){

    $id = $_POST["id"];
    $sponsor_name = $_POST["sponsor_name"];
    $payment_method = $_POST["payment_method"];
    $contact_person = $_POST["contact_person"]; // ✅ ADD THIS
    $booking_date = date("Y-m-d");

    $sql = "UPDATE ramadan_booking 
            SET sponsor_name=?, payment_method=?, contact_person=?, booking_date=? 
            WHERE id=?";

    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ssssi",
        $sponsor_name,
        $payment_method,
        $contact_person, // ✅ SAVE HERE
        $booking_date,
        $id
    );
    mysqli_stmt_execute($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
<div style="text-align:center; margin-bottom:40px;">
    <img src="LOGO MASJID UTMKL.jpg"  style="max-width:500px; height:auto; vertical-align:middle;">
</div>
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
    pointer-events: none; /* clicks pass through */
}

.video-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4); /* dark overlay for readability */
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

/* --- Body & Dashboard --- */
body{
    font-family:Arial;
    background:#f4f4f4;
    padding:20px;
    margin:0;
    color:#fff;
    position: relative;
    z-index: 0;
}

/* DASHBOARD CARDS */
.dashboard{
    display:flex;
    justify-content:space-between;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.card{
    background:rgba(255,255,255,0.95);
    flex:1 1 30%;
    margin:10px;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.2);
    text-align:center;
    cursor:pointer;
    transition:0.3s;
    text-decoration:none;
    color:black;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 4px 15px rgba(0,0,0,0.3);
}

.card h3{
    margin-bottom:10px;
    font-size:20px;
}

.card p{
    font-size:14px;
    color:#555;
}

/* --- Table Styles --- */
h2{
    text-align:center;
    margin-bottom:20px;
    color:#fff;
}

table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.95);
}

th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
    vertical-align:top;
    position:relative;
}

th{
    background:#2c3e50;
    color:white;
}

small{
    color:#f1c40f;
    font-weight:bold;
    font-size:12px;
}

/* SLOT COLORS */
.white{ background:white; }
.yellow{ background:#fff176; }
.green{ background:#81c784; }
.pink{ background:#f48fb1; }
.orange{ background:#ffa726; }

/* GLOW EFFECT */
.glow{
    box-shadow:0 0 10px rgba(0,0,0,0.3);
}

/* PULSE ANIMATION */
@keyframes pulseSlot{
    0%{box-shadow:0 0 5px rgba(0,0,0,0.2);}
    50%{box-shadow:0 0 15px rgba(0,0,0,0.4);}
    100%{box-shadow:0 0 5px rgba(0,0,0,0.2);}
}

.pulse{
    animation:pulseSlot 5s infinite;
}

/* TOOLTIP */
.tooltip{
    visibility:hidden;
    background:#333;
    color:#fff;
    text-align:center;
    padding:6px;
    border-radius:4px;
    position:absolute;
    bottom:105%;
    left:50%;
    transform:translateX(-50%);
    font-size:12px;
    white-space:nowrap;
}

td:hover .tooltip{
    visibility:visible;
}

input,select{
    width:90%;
    padding:5px;
    margin:3px 0;
}

button{
    padding:5px 10px;
    background:#27ae60;
    border:none;
    color:white;
    cursor:pointer;
}

button:hover{
    background:#219150;
}

.logout{
    margin-top:20px;
    text-align:center;
}

.logout a{
    color:white;
    text-decoration:none;
    background:#e74c3c;
    padding:8px 15px;
    border-radius:5px;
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

<!-- DASHBOARD CARDS -->
<div class="dashboard">
    <a href="staffhome.php" class="card">
        <h3>Tajaan Iftar Ramadan</h3>
        <p>Manage sponsorships and donations for Iftar Ramadan.</p>
    </a>

    <a href="tugas_pekerja.php" class="card">
        <h3>Tugas Pekerja Iftar Ramadan</h3>
        <p>Assign and track tasks for staff members during Ramadan Iftar.</p>
    </a>

    <a href="multimedia_task.php" class="card">
        <h3>Multimedia Task List</h3>
        <p>Manage media tasks such as photos, videos, and live streams.</p>
    </a>
</div>

<!-- RAMADAN BOOKING TABLE -->
<h2>Ramadan Iftar Sponsorship Calendar</h2>

<table>
<tr>
<th>Ramadan Day</th>
<th>Slot 1<br><small>RM2500 per slot</small></th>
<th>Slot 2<br><small>RM2500 per slot</small></th>
<th>Slot 3<br><small>RM2500 per slot</small></th>
<th>Slot 4<br><small>RM2500 per slot</small></th>
</tr>
<?php
// Mapping Ramadan day to Gregorian date
$ramadan_dates = [
    1 => "19 Feb 2026",
    2 => "20 Feb 2026",
    3 => "21 Feb 2026",
    4 => "22 Feb 2026",
    5 => "23 Feb 2026",
    6 => "24 Feb 2026",
    7 => "25 Feb 2026",
    8 => "26 Feb 2026",
    9 => "27 Feb 2026",
    10 => "28 Feb 2026",
    11 => "29 Feb 2026",
    12 => "1 Mar 2026",
    13 => "2 Mar 2026",
    14 => "3 Mar 2026",
    15 => "4 Mar 2026",
    16 => "5 Mar 2026",
    17 => "6 Mar 2026",
    18 => "7 Mar 2026",
    19 => "8 Mar 2026",
    20 => "9 Mar 2026",
    21 => "10 Mar 2026",
    22 => "11 Mar 2026",
    23 => "12 Mar 2026",
    24 => "13 Mar 2026",
    25 => "14 Mar 2026",
    26 => "15 Mar 2026",
    27 => "16 Mar 2026",
    28 => "17 Mar 2026",
    29 => "18 Mar 2026",
    30 => "20 Mar 2026",
];

for($day=1;$day<=30;$day++){
    echo "<tr>";
    
    // Day cell with dark blue background
    $display_day = $day . " Ramadan (" . $ramadan_dates[$day] . ")";
    echo "<td style='background:#2c3e50; color:white; font-weight:bold;'>$display_day</td>";

    for($slot=1;$slot<=4;$slot++){
        $sql="SELECT * FROM ramadan_booking WHERE ramadan_day=$day AND slot_number=$slot";
        $result=mysqli_query($conn,$sql);
        $row=mysqli_fetch_assoc($result);

        $sponsor = $row["sponsor_name"];
        $count=0;
        if($sponsor!=""){
            $countQuery="SELECT COUNT(*) as total FROM ramadan_booking WHERE sponsor_name='$sponsor'";
            $countResult=mysqli_query($conn,$countQuery);
            $countRow=mysqli_fetch_assoc($countResult);
            $count=$countRow["total"];
        }

        $colorClass="white";
        if(strtoupper(trim($sponsor))=="JEMAAH MASJID"){ $colorClass="orange"; }
        elseif($count==2){ $colorClass="yellow"; }
        elseif($count==3){ $colorClass="green"; }
        elseif($count>=4){ $colorClass="pink"; }

        $effectClass="";
        if($sponsor!=""){ $effectClass="glow pulse"; }

        echo "<td class='$colorClass $effectClass'>";
        echo "<form method='POST'>";
        echo "<input type='hidden' name='id' value='".$row["id"]."'>";
        
        // Sponsor Name
        echo "<input type='text' name='sponsor_name' placeholder='Sponsor Name' value='".$row["sponsor_name"]."'>";
        
        // Payment Method
        echo "<select name='payment_method'>
                <option value=''>Payment Method</option>
                <option ".($row["payment_method"]=="Cash"?"selected":"").">Cash</option>
                <option ".($row["payment_method"]=="Transfer"?"selected":"").">Transfer</option>
                <option ".($row["payment_method"]=="Online"?"selected":"").">Online</option>
              </select><br>";
        
        // Contact Person
        echo "<select name='contact_person'>
                <option value=''>Contact Sponsor Through</option>
                <option ".($row["contact_person"]=="Ustaz Khairuddin"?"selected":"").">Ustaz Khairuddin</option>
                <option ".($row["contact_person"]=="Ustazah Shaharina"?"selected":"").">Ustazah Shaharina</option>
                <option ".($row["contact_person"]=="Puan Naizatulsyima"?"selected":"").">Puan Naizatulsyima</option>
              </select><br>";

        // Save Button
        echo "<button type='submit' name='save'>Save</button>";
        echo "</form>";

        if($sponsor!=""){
            echo "<div class='tooltip'>
                  $sponsor<br>
                  ".$row["payment_method"]."<br>
                  Contact: ".($row["contact_person"] ?? "-")."<br>
                  Booked: ".$row["booking_date"]."
                  </div>";
        }
        echo "</td>";
    }
    echo "</tr>";
}
?>
</table>
<!-- Footer Image -->
<div style="text-align:center; margin:20px 0;">
    <img src="TAJAAN PICTURE.png" alt="Footer Image" style="max-width:3800px; height:auto;">
</div>
<div class="logout">
<a href="logout.php">Logout</a>
</div>

</body>
</html>