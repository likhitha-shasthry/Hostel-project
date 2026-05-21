<?php
require_once("../config/db.php");


// check mobile access


session_start();


if ($_SESSION['stay_type'] != 'hostel') {
    header("Location: ../index.php");
    exit();
}



$usn = $_SESSION['usn'];


// Count single day passes
$count_sql = "SELECT COUNT(*) AS total FROM outpass 
              WHERE USN='$usn' AND pass_type='single_day'";
$count_result = $conn->query($count_sql);
$count_data = $count_result->fetch_assoc();

$total_single = $count_data['total'];

// Count multiple day passes
$sql_multi = "SELECT COUNT(*) AS total_multi FROM outpass 
              WHERE USN='$usn' AND pass_type='multiple_day'";

$result_multi = $conn->query($sql_multi);
$row_multi = $result_multi->fetch_assoc();

$total_multi = $row_multi['total_multi'];

// Fetch gatepass history for this user
$history_sql = "SELECT * FROM outpass WHERE USN='$usn' ORDER BY pass_taken_datetime DESC";
$history_result = $conn->query($history_sql);
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kinetic Portal | Student Gatepass</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/config/config.js"></script>
</head>
<body class="bg-surface text-on-surface min-h-screen flex overflow-hidden">
    <div id="overlay"
class="fixed inset-0 bg-black/40 hidden z-40"
onclick="toggleSidebar()"></div>

   <aside id="sidebar"
class="fixed top-0 left-0 h-full w-64 bg-purple-50 shadow-xl z-50 
transform -translate-x-full transition-transform duration-300">
        <div class="mb-10 px-4 flex items-center justify-between">
            <div class="sidebar-header-text">
                <h1 class="text-2xl font-black text-violet-700 italic tracking-tighter">Rukminiyamma</h1>
                <p class="text-[10px] font-bold text-violet-400 tracking-widest uppercase mt-1">Student Residence</p>
            </div>
            <button onclick="toggleSidebar()" 
class="absolute top-4 right-4 p-2 bg-purple-100 rounded-full">
    <span class="material-symbols-outlined">close</span>
</button>
            
        </div>
        <nav class="flex-1 space-y-2">
            <a class="flex items-center gap-4 bg-gradient-to-br from-violet-600 to-purple-400 text-white rounded-full p-3 min-w-[48px] shadow-lg transition-all duration-300" href="#">
                <span class="material-symbols-outlined flex-shrink-0">vibration</span>
                <span class="nav-label font-bold tracking-tight">Gatepass</span>
            </a>
            <a class="flex items-center gap-4 text-slate-600 p-3 hover:bg-purple-200/50 rounded-full transition-all duration-300" href="#">
                <span class="material-symbols-outlined flex-shrink-0">restaurant</span>
                <span class="nav-label font-bold tracking-tight">Mess Info</span>
            </a>
            <a class="flex items-center gap-4 text-slate-600 p-3 hover:bg-purple-200/50 rounded-full transition-all duration-300" href="#">
                <span class="material-symbols-outlined flex-shrink-0">person</span>
                <span class="nav-label font-bold tracking-tight">Student Info</span>
            </a>
        </nav>
        <div class="mt-auto px-1 space-y-6">
            <div class="flex flex-col gap-2 border-t border-purple-100 pt-6">
                <a class="flex items-center gap-4 text-slate-500 p-3 hover:text-violet-600 transition-colors" href="#">
                    <span class="material-symbols-outlined flex-shrink-0">settings</span>
                    <span class="nav-label text-sm font-bold">Settings</span>
                </a>
                <a href="../index.php"  class="flex items-center gap-4 text-slate-500 p-3 hover:text-error transition-colors" href="#">
                    <span class="material-symbols-outlined flex-shrink-0">logout</span>
                    <span class="nav-label text-sm font-bold">Logout</span>
                </a>
            </div>
        </div>
    </aside>

    <main class="flex-1 h-screen overflow-y-auto relative px-8 pb-12 transition-all duration-300">
        <header class="flex justify-between items-center w-full py-6 sticky top-0 bg-surface/80 backdrop-blur-md z-40">
            <button onclick="toggleSidebar()" 
class="p-2 bg-purple-100 rounded-full">
    <span class="material-symbols-outlined">menu</span>
</button>
                
            <div class="flex flex-col">
                <span class="text-xs font-black text-primary uppercase tracking-widest">Dashboard</span>
                <h2 class="text-3xl font-extrabold text-on-background tracking-tighter">Gatepass Management</h2>
            </div>
            
        </header>

        <div class="grid grid-cols-12 gap-6 mt-4">
            <div class="col-span-12 lg:col-span-8 flex flex-col gap-6">
                <div class="bg-gradient-to-br from-primary to-primary-container rounded-xl p-8 text-on-primary shadow-xl relative overflow-hidden">
                    <div class="relative z-10 max-w-lg">
                        <h3 class="text-4xl font-black leading-tight tracking-tight mb-4">Ready to head out?</h3>
                        <p class="text-on-primary/80 font-medium mb-8">Quickly apply for a gatepass by choosing your duration below. System auto-approvals available for daytime exits.</p>
                        <div class="flex flex-wrap gap-4">
                            <button class="bg-surface-container-lowest text-primary font-black px-8 py-4 rounded-xl shadow-lg hover:scale-105 active:scale-95 transition-all flex items-center gap-3">
                                <a href="single-day.php">
                                <span class="material-symbols-outlined">today</span> Apply for Single Day Pass

                            </button>
                            </a>

                            <button class="bg-tertiary text-on-tertiary font-black px-8 py-4 rounded-xl shadow-lg hover:scale-105 active:scale-95 transition-all flex items-center gap-3">
                                <a href="multiple-day.php">
                                <span class="material-symbols-outlined">date_range</span> Apply for Multiple Day Pass
                            </button>
                        </a>
                        </div>
                    </div>
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4 blur-3xl"></div>
                    <div class="absolute bottom-0 right-0 w-48 h-48 bg-tertiary/20 rounded-full translate-y-1/4 translate-x-1/4 blur-2xl"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-surface-container-lowest p-6 rounded-lg shadow-sm border-b-4 border-primary">
                        <span class="text-xs font-black text-primary uppercase tracking-widest">Total Single Day Pass</span>
                        <div class="flex items-end justify-between mt-2">
                            <p class="text-3xl font-black text-on-surface">
                               <?php echo $total_single; ?>
                               </p>
                            <span class="material-symbols-outlined text-outline-variant text-4xl">today</span>
                        </div>
                    </div>
                    <div class="bg-surface-container-lowest p-6 rounded-lg shadow-sm border-b-4 border-secondary">
                        <span class="text-xs font-black text-secondary uppercase tracking-widest">Total Multiple Day Pass</span>
                        <div class="flex items-end justify-between mt-2">
                            <p class="text-3xl font-black text-on-surface">
                                <?php echo $total_multi; ?>
                            </p>
                            <span class="material-symbols-outlined text-secondary-fixed-dim text-4xl">date_range</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-4 space-y-6">
                <div class="bg-surface-container p-6 rounded-lg relative overflow-hidden h-full min-h-[320px]">
                    <h4 class="text-xl font-extrabold text-on-background mb-4">Gate Rules</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            </div>
                            <p class="text-sm font-semibold text-on-surface-variant">Exit permitted between 06:00 AM and 06:30 PM.</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                            </div>
                            <p class="text-sm font-semibold text-on-surface-variant">Going out on college days requires HOD permission.</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-tertiary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-tertiary text-sm">warning</span>
                            </div>
                            <p class="text-sm font-semibold text-on-surface-variant">Late arrival beyond 06:30 PM incurs penalty points.</p>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-span-12 mt-4">
                <div class="bg-surface-container-lowest rounded-xl p-8 shadow-[0_20px_40px_rgba(56,39,76,0.06)]">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-2xl font-black text-on-background tracking-tighter">Gatepass History</h3>
                        <button class="text-primary font-bold text-sm hover:bg-primary/5 px-4 py-2 rounded-full transition-all">Download Report</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-4">
                            <thead>
                                <tr class="text-outline uppercase text-[10px] font-black tracking-widest">
                                    <th class="px-6 py-2">Pass ID</th>
                                    <th class="px-6 py-2">Departure Date</th>
                                    <th class="px-6 py-2">Return Date</th>
                                    <th class="px-6 py-2">Type</th>
                                    <th class="px-6 py-2 text-center">Status</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <tbody>
<?php
if ($history_result->num_rows > 0) {
    while ($row = $history_result->fetch_assoc()) {
?>
<tr class="bg-surface-container-low/50 hover:bg-surface-container-low transition-colors rounded-xl overflow-hidden group">
    
    <td class="px-6 py-4 font-black text-on-background text-sm rounded-l-xl">
        <?php echo $row['pass_id']; ?>
    </td>

    <td class="px-6 py-4">
        <?php echo date("d M Y, h:i A", strtotime($row['pass_taken_datetime'])); ?>
    </td>

    <td class="px-6 py-4">
        <?php 
        if ($row['actual_return_datetime']) {
            echo date("d M Y, h:i A", strtotime($row['actual_return_datetime']));
        } else {
            echo "Not Returned Yet";
        }
        ?>
    </td>

    <td class="px-6 py-4">
        <?php echo $row['pass_type']; ?>
    </td>

    <td class="px-6 py-4 text-center">
        <?php 
        if ($row['status'] == 'returned') {
            echo "<span class='bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold'>Returned</span>";
        } else {
            echo "<span class='bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold'>Pending</span>";
        }
        ?>
    </td>

    <td class="px-6 py-4 text-right rounded-r-xl">
        <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm text-primary">
            <span class="material-symbols-outlined text-lg">visibility</span>
        </button>
    </td>

</tr>
<?php
    }
} else {
    echo "<tr><td colspan='6' class='text-center py-4'>No history found</td></tr>";
}
?>
</tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <button class="fixed bottom-10 right-10 w-16 h-16 bg-gradient-to-br from-tertiary to-tertiary-fixed text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50">
        <span class="material-symbols-outlined text-3xl">add</span>
    </button>

    
       <script>
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    const isOpen = !sidebar.classList.contains("-translate-x-full");

    if (isOpen) {
        // CLOSE
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    } else {
        // OPEN
        sidebar.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");
    }
}
</script>
<script src="../assets/js/script.js">  </script>
  
</body>
</html>