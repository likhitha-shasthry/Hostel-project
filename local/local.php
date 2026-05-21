<?php
session_start();

/* 🔐 Access control */
if ($_SESSION['stay_type'] != 'local') {
    header("Location: ../index.php");
    exit();
}

/* ✅ DB connection OUTSIDE if */
require_once("../config/db.php");

$usn = $_SESSION['usn'];

/* 🔢 TOTAL PASSES */
$total_sql = "SELECT COUNT(*) AS total FROM localpass WHERE USN='$usn'";
$total_result = $conn->query($total_sql);

if ($total_result) {
    $total_row = $total_result->fetch_assoc();
    $total_passes = $total_row['total'];
} else {
    $total_passes = 0;
}

/* 📋 PASS HISTORY */
$history_sql = "SELECT * FROM localpass 
                WHERE USN='$usn' 
                ORDER BY applied_datetime DESC";

$history_result = $conn->query($history_sql);
?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>GatePass - Student Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-dim": "#8e294f",
                        "on-primary-fixed-variant": "#370086",
                        "on-tertiary": "#ffeff1",
                        "on-error-container": "#510017",
                        "inverse-on-surface": "#9b9d9e",
                        "background": "#f5f6f7",
                        "surface-container": "#e6e8ea",
                        "on-tertiary-fixed": "#380018",
                        "inverse-surface": "#0c0f10",
                        "on-tertiary-container": "#640430",
                        "on-tertiary-fixed-variant": "#701039",
                        "on-secondary-fixed": "#51352c",
                        "primary-fixed-dim": "#a27cff",
                        "surface": "#f5f6f7",
                        "on-secondary": "#ffefeb",
                        "surface-container-highest": "#dadddf",
                        "on-primary-fixed": "#000000",
                        "tertiary": "#9d365b",
                        "surface-variant": "#dadddf",
                        "primary": "#6a37d4",
                        "on-secondary-container": "#65473e",
                        "on-primary-container": "#2b006e",
                        "surface-container-high": "#e0e3e4",
                        "tertiary-container": "#ff8eb0",
                        "secondary-dim": "#67483f",
                        "on-surface-variant": "#595c5d",
                        "error-container": "#f74b6d",
                        "tertiary-fixed": "#ff8eb0",
                        "on-primary": "#f8f0ff",
                        "secondary-fixed-dim": "#efc6b9",
                        "secondary-fixed": "#fed3c7",
                        "primary-dim": "#5e26c7",
                        "inverse-primary": "#a078ff",
                        "surface-tint": "#6a37d4",
                        "primary-fixed": "#ae8dff",
                        "on-background": "#2c2f30",
                        "on-secondary-fixed-variant": "#705147",
                        "secondary": "#74544a",
                        "error-dim": "#a70138",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#eff1f2",
                        "on-surface": "#2c2f30",
                        "outline-variant": "#abadae",
                        "primary-container": "#ae8dff",
                        "tertiary-fixed-dim": "#f67ca3",
                        "secondary-container": "#fed3c7",
                        "outline": "#757778",
                        "surface-dim": "#d1d5d7",
                        "surface-bright": "#f5f6f7",
                        "on-error": "#ffefef",
                        "error": "#b41340"
                    },
                    "borderRadius": {
                        "DEFAULT": "1rem",
                        "lg": "2rem",
                        "xl": "3rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Plus Jakarta Sans"],
                        "display": ["Plus Jakarta Sans"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                }
            }
        }
    </script>
<style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(24px);
        }
    </style>
</head>
<body class="bg-surface text-on-surface selection:bg-primary-container selection:text-on-primary-container">
<!-- TopNavBar -->
<header class="bg-white/80 dark:bg-slate-950/80 backdrop-blur-xl shadow-[0px_20px_40px_rgba(139,92,246,0.06)] docked full-width top-0 sticky z-50">
<nav class="flex justify-between items-center w-full px-6 py-4 max-w-7xl mx-auto">
<div class="flex items-center gap-8">
<span class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">GatePass</span>
<div class="hidden md:flex gap-6 items-center">
<a class="text-violet-600 dark:text-violet-400 font-bold border-b-2 border-violet-600 font-['Plus_Jakarta_Sans'] text-base transition-colors duration-200" href="#">Home</a>
<a class="text-slate-500 dark:text-slate-400 font-medium hover:text-violet-500 transition-colors duration-200" href="../index.php">LOGOUT</a>

</div>
</div>
</nav>
</header>
<main class="max-w-7xl mx-auto px-6 py-8 pb-32">
<!-- Hero Section -->
<section class="mb-12">
<div class="relative overflow-hidden bg-gradient-to-br from-primary to-primary-container rounded-xl p-12 text-on-primary">
<div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-20 -mt-20 blur-3xl"></div>
<div class="absolute bottom-0 left-0 w-48 h-48 bg-primary-container/20 rounded-full -ml-10 -mb-10 blur-2xl"></div>
<div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
<div class="max-w-xl text-center md:text-left">
<h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4 font-headline leading-tight">
                            Ready to head out?
                        </h1>
<p class="text-lg text-on-primary/80 mb-8 max-w-md mx-auto md:mx-0">
                            Apply for your gatepass in seconds. Your safety and convenience are our priority.
 <a href="pass.php">                       
<button class="bg-surface-container-lowest text-primary font-bold px-10 py-4 rounded-full text-lg shadow-xl hover:shadow-2xl active:scale-95 transition-all">
                            Apply for Pass
                        </button>
</div>
</a>
<div class="hidden lg:block w-72 h-72">
<div class="w-full h-full bg-white/20 backdrop-blur-md rounded-xl p-6 flex flex-col justify-center gap-4 rotate-3 shadow-2xl">
<div class="flex items-center gap-3">
<div class="w-10 h-10 bg-white/40 rounded-full flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary">check_circle</span>
</div>
<div class="h-2 w-24 bg-white/40 rounded-full"></div>
</div>
<div class="h-2 w-full bg-white/30 rounded-full"></div>
<div class="h-2 w-3/4 bg-white/30 rounded-full"></div>
<div class="flex justify-between items-center mt-4">
<div class="h-4 w-16 bg-white/40 rounded-full"></div>
<div class="w-12 h-12 bg-white/60 rounded-full"></div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Statistics Grid -->
<section class="grid grid-cols-1 gap-8 mb-12">
<div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0px_20px_40px_rgba(44,47,48,0.06)] flex items-center gap-6 w-full">
<div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">confirmation_number</span>
</div>
<div>
<p class="text-2xl font-bold"><?php echo $total_passes; ?></p>

</div>
</div>
</section>
<!-- Gatepass History -->
<section>
<div class="flex items-center justify-between mb-8">
<h2 class="text-2xl font-extrabold tracking-tight font-headline">Gatepass History</h2>
<button class="text-primary font-bold hover:bg-primary/5 px-4 py-2 rounded-full transition-colors">View All</button>
</div>
<div class="bg-surface-container-lowest rounded-xl shadow-[0px_20px_40px_rgba(44,47,48,0.06)] overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant">
<th class="px-8 py-5 font-bold uppercase text-xs tracking-widest">Reason</th>
<th class="px-8 py-5 font-bold uppercase text-xs tracking-widest">Applied Date</th>
<th class="px-8 py-5 font-bold uppercase text-xs tracking-widest">Status</th>
</tr>
</thead>
<tbody>
<?php while($row = $history_result->fetch_assoc()) { ?>
<tr class="border-t">

    <td class="px-8 py-4">
        <?php echo $row['reason']; ?>
    </td>

    <td class="px-8 py-4">
        <?php echo date("d M Y, h:i A", strtotime($row['applied_datetime'])); ?>
    </td>

   

    <td class="px-8 py-4 
        <?php 
            if ($row['status'] == 'applied') echo 'text-orange-600';
            else if ($row['status'] == 'approved') echo 'text-blue-600';
            else if ($row['status'] == 'left') echo 'text-purple-600';
            else if ($row['status'] == 'returned') echo 'text-green-600';
            else if ($row['status'] == 'expired') echo 'text-red-600';
        ?>">
        
        <?php echo ucfirst($row['status']); ?>

    </td>

</tr>
<?php } ?>
</tbody>

</table>
</div>
</div>
</section>
</main>
<!-- BottomNavBar (Visible on Mobile) -->
<nav class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 pb-6 pt-3 bg-white/80 dark:bg-slate-900/80 backdrop-blur-2xl rounded-t-xl border-t border-slate-100/10 md:hidden shadow-[0_-10px_40px_rgba(0,0,0,0.04)]">
<button class="flex flex-col items-center justify-center bg-violet-50 dark:bg-violet-900/30 text-violet-700 dark:text-violet-300 rounded-full px-5 py-2 active:scale-90 transition-transform">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-['Plus_Jakarta_Sans'] text-[11px] font-semibold uppercase tracking-wider mt-1">Home</span>
</button>
<button class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500 px-5 py-2 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-full active:scale-90 transition-transform">
<span class="material-symbols-outlined" data-icon="Confirmation_Number">confirmation_number</span>
<span class="font-['Plus_Jakarta_Sans'] text-[11px] font-semibold uppercase tracking-wider mt-1">Passes</span>
</button>
<button class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500 px-5 py-2 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-full active:scale-90 transition-transform">
<span class="material-symbols-outlined" data-icon="person">person</span>
<span class="font-['Plus_Jakarta_Sans'] text-[11px] font-semibold uppercase tracking-wider mt-1">Profile</span>
</button>
</nav>
<!-- FAB (Contextual) -->
<button class="fixed bottom-24 right-8 w-16 h-16 bg-primary text-on-primary rounded-full flex items-center justify-center shadow-[0px_20px_40px_rgba(106,55,212,0.25)] hover:scale-105 active:scale-95 transition-all md:hidden">
<span class="material-symbols-outlined text-3xl">add</span>
</button>
</body></html>