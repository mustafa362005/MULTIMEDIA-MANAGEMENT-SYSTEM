<?php
session_start();
if (!isset($_SESSION["username"]) || 
    ($_SESSION["usertype"] !== "staff" && $_SESSION["usertype"] !== "admin")) {
    header("Location: login.php");
    exit();;
}

$conn = mysqli_connect("localhost","root","","pusat_islam");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// Add new task
if (isset($_POST['add_task'])) {
    $title = $_POST['title'];
    $assigned_to = $_POST['assigned_to'];
    $status = $_POST['status'];
    $date_given = $_POST['date_given'];
    $due_date = $_POST['due_date'];
    $description = $_POST['description'];

    $sql = "INSERT INTO multimedia_tasks (title, assigned_to, status, date_given, due_date, description)
            VALUES ('$title', '$assigned_to', '$status', '$date_given', '$due_date', '$description')";
    $conn->query($sql);
}

// Update task status
if (isset($_POST['update_status'])) {
    $task_id = $_POST['task_id'];
    $status = $_POST['status'];

    $sql = "UPDATE multimedia_tasks SET status='$status' WHERE id=$task_id";
    $conn->query($sql);
}

// Delete task
if (isset($_POST['delete_task'])) {
    $task_id = $_POST['task_id'];
    $conn->query("DELETE FROM multimedia_tasks WHERE id=$task_id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Multimedia Task Management</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<style>
/* --- Fullscreen YouTube Background Video --- */
.video-wrapper {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    overflow: hidden; z-index: -2;
}
.video-wrapper iframe {
    width: 100%; height: 100%;
    object-fit: cover;
    pointer-events: none;
}
.video-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: -1;
}

/* --- Body & Form --- */
body{
    font-family: 'Roboto', sans-serif;
    margin:0; padding:20px;
    position: relative; z-index: 0;
    color:#fff;
    background:#f0f2f5;
}

h2 { text-align:center; color:#fff; margin-top:30px; }

form {
    max-width:600px;
    margin:20px auto;
    background-color:#1a237e;
    padding:25px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.3);
}

form label { display:block; margin-bottom:5px; font-weight:500; }
form input, form select, form textarea {
    width:100%; padding:10px; margin-bottom:15px;
    border-radius:5px; border:none; font-size:15px;
}
form textarea { resize:vertical; }
form input[type="date"] { color:#333; }

form button {
    background-color:#3949ab; color:#fff;
    border:none; padding:12px 20px; border-radius:5px; cursor:pointer;
    transition:0.3s;
}
form button:hover { background-color:#5c6bc0; }

/* --- Table Styles --- */
table {
    width:90%; margin:30px auto; border-collapse:collapse;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}
th,td { padding:12px 15px; text-align:left; }
th { background-color:#1a237e; color:#fff; }
tr:nth-child(even){ background-color: rgba(255,255,255,0.95); color:#000; }
tr:nth-child(odd){ background-color: rgba(230,230,250,0.9); color:#000; }
tr:hover { background-color: #d1d9ff; }

.status-form { display:flex; gap:5px; }
.days-left { font-weight:bold; }
</style>
</head>
<body>

<!-- Fullscreen YouTube Background Video -->
<div class="video-wrapper">
  <iframe src="https://www.youtube.com/embed/f5-5ojUyglw?autoplay=1&mute=1&controls=0&loop=1&playlist=f5-5ojUyglw&modestbranding=1&showinfo=0"
  frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
</div>
<div class="video-overlay"></div>

<h2>Add New Multimedia Task</h2>
<form method="POST">
    <label>Project / Task Title</label>
    <input type="text" name="title" placeholder="e.g. Editing Video" required>

    <label>Assign To (Staff Name)</label>
    <input type="text" name="assigned_to" placeholder="Enter staff name" required>

    <label>Status</label>
    <select name="status">
        <option value="Not Yet">Not Yet</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
    </select>

    <label>Date Given</label>
    <input type="date" name="date_given" required>

    <label>Due Date</label>
    <input type="date" name="due_date" required>

    <label>Notes / Description</label>
    <textarea name="description" rows="4" placeholder="Add notes or details..."></textarea>

    <button type="submit" name="add_task">Add Task</button>
</form>

<h2>Task List</h2>
<table>
<tr>
    <th>Title</th>
    <th>Staff</th>
    <th>Status</th>
    <th>Date Given</th>
    <th>Due Date</th>
    <th>Days Left</th>
    <th>Notes</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM multimedia_tasks ORDER BY due_date ASC");
while ($row = $result->fetch_assoc()) {
    $today = new DateTime();
    $due = new DateTime($row['due_date']);
    $interval = $today->diff($due);
    $days_left = $interval->format('%r%a');

    if ($row['status'] == 'Completed') {
        $color = "green";
        $status_text = "Successful";
    } else {
        if ($days_left < 0) {
            $color = "red";
            $status_text = "Overdue";
        } elseif ($days_left <= 2) {
            $color = "orange";
            $status_text = "$days_left days left";
        } else {
            $color = "green";
            $status_text = "$days_left days left";
        }
    }

    echo "<tr>
        <td>{$row['title']}</td>
        <td>{$row['assigned_to']}</td>
        <td>{$row['status']}</td>
        <td>{$row['date_given']}</td>
        <td>{$row['due_date']}</td>
        <td class='days-left' style='color:$color;'>$status_text</td>
        <td>{$row['description']}</td>
        <td>
            <form method='POST' class='status-form'>
                <input type='hidden' name='task_id' value='{$row['id']}'>
                <select name='status'>
                    <option value='Not Yet' ".($row['status']=='Not Yet'?'selected':'').">Not Yet</option>
                    <option value='In Progress' ".($row['status']=='In Progress'?'selected':'').">In Progress</option>
                    <option value='Completed' ".($row['status']=='Completed'?'selected':'').">Completed</option>
                </select>
                <button type='submit' name='update_status'>Update</button>
                <button type='submit' name='delete_task' style='background-color:#e53935; margin-left:5px;'>Delete</button>
            </form>
        </td>
    </tr>";
}
?>
</table>
</body>
</html>