<?php
require_once("../config/db.php");
session_start();

$usn = $_SESSION['usn'];

// fetch student details
$sql = "SELECT * FROM gssietw WHERE USN='$usn'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if (isset($_POST['apply_pass'])) {

    $reason = $_POST['reason'];
    

    date_default_timezone_set('Asia/Kolkata');
    $from_date = date("Y-m-d");          // only date
$now = date("Y-m-d H:i:s");          // full datetime
  

   $sql = "INSERT INTO localpass 
        (USN, name, branch, reason, from_date, applied_datetime, status)
        VALUES (
            '{$user['USN']}',
            '{$user['name']}',
            '{$user['branch']}',
            '$reason',
            '$from_date',
            '$now',
            'applied'
        )";

    if ($conn->query($sql)) {
        echo "<script>alert('Pass Applied Successfully ✅');</script>";
    } else {
        echo "<script>alert('Error applying pass ❌');</script>";
    }
}
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Apply for Multiple Day Pass</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "secondary": "#74544a",
                      "on-secondary": "#ffefeb",
                      "inverse-on-surface": "#9b9d9e",
                      "error-container": "#f74b6d",
                      "tertiary-fixed": "#ff8eb0",
                      "on-error": "#ffefef",
                      "background": "#f5f6f7",
                      "inverse-primary": "#a078ff",
                      "surface-container-lowest": "#ffffff",
                      "surface-container-high": "#e0e3e4",
                      "secondary-container": "#fed3c7",
                      "primary-fixed": "#ae8dff",
                      "tertiary": "#9d365b",
                      "on-primary": "#f8f0ff",
                      "error-dim": "#a70138",
                      "primary-container": "#ae8dff",
                      "primary-dim": "#5e26c7",
                      "on-secondary-container": "#65473e",
                      "secondary-fixed-dim": "#efc6b9",
                      "on-secondary-fixed": "#51352c",
                      "on-primary-fixed": "#000000",
                      "on-error-container": "#510017",
                      "surface-container": "#e6e8ea",
                      "surface-variant": "#dadddf",
                      "on-tertiary-container": "#640430",
                      "primary-fixed-dim": "#a27cff",
                      "secondary-dim": "#67483f",
                      "tertiary-container": "#ff8eb0",
                      "surface-dim": "#d1d5d7",
                      "error": "#b41340",
                      "surface-tint": "#6a37d4",
                      "on-secondary-fixed-variant": "#705147",
                      "on-background": "#2c2f30",
                      "surface-container-low": "#eff1f2",
                      "primary": "#6a37d4",
                      "tertiary-dim": "#8e294f",
                      "surface": "#f5f6f7",
                      "on-tertiary-fixed-variant": "#701039",
                      "on-tertiary": "#ffeff1",
                      "outline": "#757778",
                      "on-surface-variant": "#595c5d",
                      "tertiary-fixed-dim": "#f67ca3",
                      "on-primary-fixed-variant": "#370086",
                      "surface-bright": "#f5f6f7",
                      "outline-variant": "#abadae",
                      "on-tertiary-fixed": "#380018",
                      "on-surface": "#2c2f30",
                      "inverse-surface": "#0c0f10",
                      "on-primary-container": "#2b006e",
                      "surface-container-highest": "#dadddf",
                      "secondary-fixed": "#fed3c7"
              },
              "borderRadius": {
                      "DEFAULT": "1rem",
                      "lg": "2rem",
                      "xl": "3rem",
                      "full": "9999px"
              },
              "fontFamily": {
                      "headline": ["Plus Jakarta Sans"],
                      "body": ["Inter"],
                      "label": ["Inter"]
              }
            },
          },
        }
    </script>
<style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .brand-font { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .tonal-shift { background-color: #eff1f2; }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen">
<!-- TopAppBar -->
<header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-xl shadow-sm px-6 py-4 flex justify-between items-center">
<div class="flex items-center gap-4">
<a href="local.php">
<button class="material-symbols-outlined text-slate-600 hover:bg-slate-100 p-2 rounded-full transition-colors active:scale-95 duration-200">
                arrow_back
            </button>
</a>
<h1 class="font-headline text-lg font-bold tracking-tight text-violet-600">Apply for GatePass</h1>
</div>
<div class="flex items-center gap-4">
<!-- Removed Pass Portal text and menu icon -->
</div>
</header>
<main class="pt-24 pb-12 px-6 max-w-7xl mx-auto">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
<!-- Left Column: Form Content -->
<div class="lg:col-span-8 space-y-8">
<!-- Section 1: Read-Only Profile (Bento Style) -->
<section class="rounded-xl p-8 bg-gradient-to-r from-primary to-primary-dim">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<div class="p-5 rounded-lg bg-white/10 backdrop-blur-sm">
<p class="text-xs font-semibold uppercase tracking-wider mb-1 text-primary-fixed">Student Name</p>
<p class="font-bold text-white text-lg"><?php echo $user['name']; ?></p>
</div>
<div class="p-5 rounded-lg bg-white/10 backdrop-blur-sm">
<p class="text-xs font-semibold uppercase tracking-wider mb-1 text-primary-fixed">USN</p>
<p class="font-bold text-white text-lg"><?php echo $user['USN']; ?></p>
</div>
<div class="p-5 rounded-lg bg-white/10 backdrop-blur-sm">
<p class="text-xs font-semibold uppercase tracking-wider mb-1 text-primary-fixed">Branch</p>
<p class="font-bold text-white text-lg"><?php echo $user['branch']; ?></p>
</div>

</div>
</section>
<!-- Section 2: Input Fields -->
<section class="bg-surface-container-lowest rounded-xl p-8 shadow-sm bg-white">
  <form method="POST">
<h2 class="text-2xl font-bold font-headline mb-8 text-slate-900">Pass Details</h2>
<div class="space-y-6">
<!-- Reason - Changed to Textarea -->
<div class="group">
<label class="block text-sm font-semibold mb-2 ml-1 text-slate-700">Reason for Leaving</label>
<textarea name="reason" required class="w-full bg-surface-container-high border-none rounded-lg px-4 py-4 focus:ring-2 focus:ring-primary/20 font-medium min-h-[160px] text-slate-900" placeholder="Please provide a detailed reason for your leave request..."></textarea>
</div>
<!-- Date Selection - Only From Date -->
<div class="group">
<label class="block text-sm font-semibold mb-2 ml-1 text-slate-700">From Date</label>

<div class="relative">
    <input 
        type="text" 
        value="<?php echo date('d M Y'); ?>" 
        readonly
        class="w-full bg-surface-container-high border-none rounded-lg px-4 py-4 font-medium text-slate-900"
    >

    <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-primary">
        calendar_today
    </span>
</div>
</div>
<!-- Action Button -->
<div class="mt-12">
<button type="submit" name="apply_pass" class="w-full py-5 bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold text-lg rounded-full shadow-lg hover:shadow-primary/20 transition-all active:scale-[0.98]">
                            Submit Application
                        </button>
</form>
<p class="text-center text-sm mt-4 text-slate-500">By submitting, you agree to follow the campus code of conduct during your absence.</p>
</div>
</section>
</div>
<!-- Right Column: Guidelines -->
<aside class="lg:col-span-4 space-y-6">
<div class="bg-secondary text-on-secondary rounded-xl p-8 relative overflow-hidden">
<!-- Background Accent -->
<div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
<h3 class="text-xl font-bold font-headline mb-6 flex items-center gap-2">
<span class="material-symbols-outlined">gavel</span>
                        Essential Guidelines
                    </h3>
<ul class="space-y-6">
<li class="flex gap-4">
<span class="material-symbols-outlined text-secondary-container flex-shrink-0">family_restroom</span>
<div>
<p class="font-bold text-sm">Admin Approval Required</p>
<p class="text-xs opacity-80 mt-1">After Applying pass , wait until admin approves it.</p>
</div>
</li>

<li class="flex gap-4">
<span class="material-symbols-outlined text-secondary-container flex-shrink-0">inventory</span>
<div>
<p class="font-bold text-sm">Register Logging</p>
<p class="text-xs opacity-80 mt-1">Don't forget to sign the physical movement register at the warden's office before leaving.</p>
</div>
</li>
<li class="flex gap-4">
<span class="material-symbols-outlined text-secondary-container flex-shrink-0">medical_services</span>
<div>
<p class="font-bold text-sm">Medical emergency</p>
<p class="text-xs opacity-80 mt-1">If applying for medical leave, any faculity can approve your pass.</p>
</div>
</li>
</ul>
</div>
<!-- Removed Help Card and Building Image -->
</aside>
</div>
</main>
<!-- Bottom Padding for Mobile (if needed for FAB) -->
<div class="h-8 md:hidden"></div>
</body></html>