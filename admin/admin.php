<?php
require_once("../config/db.php");

/* ✅ 1. HANDLE TOGGLE FIRST */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

   $new_value = isset($_POST['mobile_toggle']) ? 1 : 0;


    $conn->query("UPDATE system_settings 
                  SET mobile_access = $new_value 
                  WHERE id = 1");
}

/* ✅ 2. FETCH TABLE DATA */
$sql = "SELECT o.USN, s.room_no, o.pass_type, 
               DATE(o.pass_taken_datetime) AS date,
               o.status
        FROM outpass o
        JOIN students s ON o.USN = s.USN
        ORDER BY o.pass_taken_datetime DESC";

$result = $conn->query($sql);

/* ✅ 3. GET UPDATED MOBILE VALUE */
$setting_result = $conn->query("SELECT mobile_access FROM system_settings LIMIT 1");
$setting = $setting_result->fetch_assoc();

$mobile_access = $setting['mobile_access'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Admin Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

<!-- LOGIN PAGE -->
<div id="login-page" class="min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-blue-600 mb-2">Hostel Management</h1>
        <p class="text-center text-gray-500 mb-6">Admin Login Portal</p>

        <div class="space-y-4">
            <input type="text" id="username" placeholder="Username"
                class="w-full px-4 py-2 border rounded-md">
            <input type="password" id="password" placeholder="Password"
                class="w-full px-4 py-2 border rounded-md">

            <button onclick="handleLogin()"
                class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
                Login
            </button>
        </div>

        <p id="error-msg" class="text-red-500 text-sm mt-3 hidden text-center">
            Invalid credentials!
        </p>
    </div>
</div>

<!-- DASHBOARD -->
<div id="dashboard" class="hidden">

    <nav class="bg-white shadow-sm px-6 py-4 flex justify-between">
        <h2 class="text-xl font-bold">Gatepass Dashboard</h2>
        <button onclick="handleLogout()" class="text-red-500">Logout</button>
    </nav>

    <div class="p-6">

        <!-- FILTERS -->
        <div class="bg-white p-4 mb-4 rounded shadow flex flex-wrap gap-3 justify-between">

            <input type="text" id="searchInput" onkeyup="filterTable()"
                placeholder="Search anything..."
                class="px-4 py-1 border rounded-md">

            <select id="typeFilter" onchange="filterTable()"
                class="px-3 py-1 border rounded-md">
                <option value="">All Types</option>
                <option value="Single Day">Single Day</option>
                <option value="Multiple Day">Multiple Day</option>
            </select>

            <select id="statusFilter" onchange="filterTable()"
                class="px-3 py-1 border rounded-md">
                <option value="">All Status</option>
                <option value="pending">Out</option>
                <option value="returned">Returned</option>
            </select>

        </div>
       <form method="POST" id="mobileForm" class="flex items-center gap-4">

    <span class="font-semibold">Mobile Access</span>

    <label class="relative inline-flex items-center cursor-pointer">
        
        <input type="checkbox" name="mobile_toggle" id="mobileToggle"
            class="sr-only peer"
            <?php echo ($mobile_access == 1) ? 'checked' : ''; ?>>

        <!-- Track -->
        <div class="w-14 h-8 bg-gray-300 rounded-full 
                    peer-checked:bg-green-500 transition"></div>

        <!-- Thumb -->
        <div class="absolute left-1 top-1 w-6 h-6 bg-white rounded-full 
                    transition transform 
                    peer-checked:translate-x-6"></div>
    </label>

    <span class="font-bold">
        <?php echo ($mobile_access == 1) ? 'ON' : 'OFF'; ?>
    </span>

</form>

        <!-- TABLE -->
        <div class="bg-white rounded shadow overflow-hidden">

            <table class="w-full text-left" id="passTable">

                <thead class="bg-gray-200 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-3">USN</th>
                        <th class="px-6 py-3">Room</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
<?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td class="px-6 py-4"><?php echo $row['USN']; ?></td>
        <td class="px-6 py-4"><?php echo $row['room_no']; ?></td>
        <td class="px-6 py-4">
            <?php echo ($row['pass_type'] == 'multiple_day') ? 'Multiple Day' : 'Single Day'; ?>
        </td>
        <td class="px-6 py-4"><?php echo $row['date']; ?></td>

        <td class="px-6 py-4 
            <?php 
                if ($row['status'] == 'returned') echo 'text-green-600';
                else if ($row['status'] == 'pending') echo 'text-orange-600';
                else echo 'text-gray-500';
            ?>">
           <?php 
    if ($row['status'] == 'pending') echo 'Out';
    else echo ucfirst($row['status']);
?>
        </td>
    </tr>
<?php } ?>
</tbody>

                
                        
            </table>

        </div>
    </div>
</div>

<script>

function handleLogin() {
    let user = document.getElementById('username').value;
    let pass = document.getElementById('password').value;

    if (user === "admin" && pass === "1234") {
        document.getElementById('login-page').classList.add('hidden');
        document.getElementById('dashboard').classList.remove('hidden');
    } else {
        document.getElementById('error-msg').classList.remove('hidden');
    }
}

function handleLogout() {
    location.reload();
}

function filterTable() {
    let search = document.getElementById("searchInput").value.toUpperCase();
   let type = document.getElementById("typeFilter").value.toUpperCase();
    let status = document.getElementById("statusFilter").value;

if (status === "pending") status = "OUT";
if (status === "returned") status = "RETURNED";

    let rows = document.querySelectorAll("#passTable tbody tr");

    rows.forEach(row => {
        let cells = row.getElementsByTagName("td");

        let usn = cells[0].textContent.toUpperCase();
        let room = cells[1].textContent.toUpperCase();
        let passType = cells[2].textContent.toUpperCase();
        let date = cells[3].textContent.toUpperCase();
        let stat = cells[4].textContent.toUpperCase();

        let matchSearch =
            usn.includes(search) ||
            room.includes(search) ||
            passType.includes(search) ||
            date.includes(search) ||
            stat.includes(search);

        let matchType = !type || passType === type;
        let matchStatus = !status || stat.includes(status);

        row.style.display = (matchSearch && matchType && matchStatus) ? "" : "none";
    });
}
document.getElementById("mobileToggle")?.addEventListener("change", function () {
    document.getElementById("mobileForm").submit();
});

</script>

</body>
</html>