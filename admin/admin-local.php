<?php
session_start();
require_once("../config/db.php");

if (isset($_POST['login'])) {
    $u = $_POST['user'];
    $p = $_POST['pass'];

    if ($u == "admincse" && $p == "cse") {
        $_SESSION['branch'] = "CSE";
    }
    else if ($u == "adminece" && $p == "ece") {
        $_SESSION['branch'] = "ECE";
    }
    else {
        $error = "Invalid Credentials";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin-local.php");
    exit();
}

if(isset($_SESSION['branch'])){
    $branch = $_SESSION['branch'];

    $sql = "SELECT * FROM localpass 
            WHERE branch='$branch'
            ORDER BY applied_datetime ASC";

    $result = $conn->query($sql);
}

date_default_timezone_set('Asia/Kolkata');

if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    $now = date("Y-m-d H:i:s");

    $update_sql = "UPDATE localpass 
                   SET status='approved', 
                       admin_approved_datetime='$now' 
                   WHERE id='$id'";

    if ($conn->query($update_sql)) {
        echo "<script>alert('Pass Approved ✅'); window.location='admin-local.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSSS IETW | Admin Portal</title>
    <style>
        :root {
            --bg-pastel: #f3e8ff;
            --card-white: #ffffff;
            --primary-purple: #9333ea;
            --header-purple: #6b21a8;
            --table-border: #d8b4fe;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--bg-pastel);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-box {
            background: var(--card-white);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(147, 51, 234, 0.1);
            width: 380px;
            text-align: center;
        }

        .clg-name {
            font-weight: bold;
            color: var(--header-purple);
            font-size: 1.1rem;
            margin-bottom: 1rem;
            line-height: 1.4;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid var(--table-border);
            border-radius: 8px;
            box-sizing: border-box;
            background-color: #faf5ff;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: var(--primary-purple);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        #dashboard {
            display: none;
            width: 95%;
            max-width: 1200px;
            background: var(--card-white);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            margin: 20px;
        }

        .dashboard-banner {
            text-align: center;
            border-bottom: 4px solid var(--primary-purple);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid var(--header-purple);
        }

        th, td {
            border: 1px solid var(--header-purple);
            padding: 12px;
            text-align: left;
        }

        th { background-color: #f5f3ff; color: var(--header-purple); }

        .error { color: #e11d48; display: none; margin-top: 10px; font-weight: 500; }
    </style>
</head>
<body>

    <!-- Login Section -->
    <div id="login-form" class="login-box" style="display: <?php echo isset($_SESSION['branch']) ? 'none' : 'block'; ?>;">
        <div class="clg-name">GSSS INSTITUTE OF ENGINEERING AND TECHNOLOGY FOR WOMEN</div>
        <div style="height: 2px; background: var(--bg-pastel); margin: 15px 0;"></div>
        <h3 style="color: var(--header-purple);">Admin Login</h3>
        
        <!-- Added IDs for focus management -->
        <form method="POST">
    <input type="text" name="user" placeholder="Admin Username" required>
    <input type="password" name="pass" placeholder="Password" required>

    <button type="submit" name="login" class="btn-login">Login</button>
</form>

<?php
if(isset($error)){
    echo "<p class='error' style='display:block;'>$error</p>";
}
?>
    </div>

    <!-- Dashboard Section -->
    <div id="dashboard" style="display: <?php echo isset($_SESSION['branch']) ? 'block' : 'none'; ?>;">
        <div class="dashboard-banner">
            <h1>GSSS INSTITUTE OF ENGINEERING AND TECHNOLOGY FOR WOMEN</h1>
            <p>STUDENT OUTGOING MANAGEMENT SYSTEM</p>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0; color: var(--header-purple);">Student Pass Records</h3>
            <button style="background: #f43f5e; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer;" onclick="window.location='?logout=true'">Logout</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>USN</th>
                    <th>Sem</th>
                    <th>Dept</th>
                    <th>Pass Time</th>
                    <th>Date</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
               
<tbody>
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?php echo $row['name']; ?></td>
    
    <td><?php echo $row['USN']; ?></td>

    <!-- REMOVE sem OR keep static -->
    <td>N/A</td>

    <!-- FIX: dept → branch -->
    <td><?php echo $row['branch']; ?></td>

    <!-- Pass Time -->
    <td>
        <?php echo date("h:i A", strtotime($row['applied_datetime'])); ?>
    </td>

    <!-- Date -->
    <td>
        <?php echo date("d M Y", strtotime($row['applied_datetime'])); ?>
    </td>

    <!-- Reason -->
    <td><?php echo $row['reason']; ?></td>

    <!-- Approve Button -->
    <td>
        <?php if ($row['status'] == 'applied') { ?>
            <a href="?approve_id=<?php echo $row['id']; ?>&branch=<?php echo $branch; ?>">
                <button style="background: green; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;">
                    Approve
                </button>
            </a>
        <?php } else { ?>
            <span style="color: green; font-weight: bold;">Approved</span>
        <?php } ?>
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='8' style='text-align:center;'>No records found</td></tr>";
}
?>
</tbody>
</tbody>
            
        </table>
    </div>

    <script>
        // Move from Username to Password on Enter
        function moveToPass(event) {
            if (event.key === "Enter") {
                event.preventDefault(); // Prevents form submission
                document.getElementById("pass").focus();
            }
        }

        // Trigger Login function on Enter from Password field
        function submitOnEnter(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                checkLogin();
            }
        }

        
    </script>
</body>
</html>