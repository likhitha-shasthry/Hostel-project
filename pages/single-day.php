<?php
require_once("../config/db.php");
$result = $conn->query("SELECT mobile_access FROM system_settings LIMIT 1");

$mobile_access = 1; // default allow

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $mobile_access = $row['mobile_access'];
}

$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

$is_mobile = preg_match('/Mobile|Android|iPhone|iPad/i', $user_agent);

if ($mobile_access == 0 && $is_mobile) {
    echo "<script>alert('Mobile access is disabled by admin ❌'); window.location='../index.php';</script>";
    exit();
}
session_start();



date_default_timezone_set('Asia/Kolkata');


if ($_SERVER["REQUEST_METHOD"] == "POST") {

   if (!isset($_SESSION['usn'])) {
    echo "Session expired or not set. Please login again.";
    exit();
}

$usn = $_SESSION['usn'];

    // current time
    $pass_taken = date("Y-m-d H:i:s");

    // current date
    $current_date = date("Y-m-d");

    // expected return = same date 6:30 PM
    $expected_return = $current_date . " 18:30:00";

    $sql_insert = "INSERT INTO outpass 
        (USN, pass_type, pass_taken_datetime, expected_return_datetime, status)
        VALUES
        ('$usn', 'single_day', '$pass_taken', '$expected_return', 'applied')";

    if ($conn->query($sql_insert)) {
        echo "<script>alert('Pass Applied Successfully');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$usn = $_SESSION['usn'];

$sql = "SELECT * FROM students WHERE USN='$usn'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
} else {
    echo "Student not found";
    exit();
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>GatePass Pro - Apply for Pass</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <link rel="stylesheet" href="../assets/css/single-day-style.css">
    <script src="../assets/config/sd-tailwind-config.js"></script>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col">

    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[60]" id="drawer-overlay" onclick="toggleDrawer()"></div>
    <aside class="fixed inset-y-0 left-0 w-72 bg-white z-[70] shadow-2xl flex flex-col p-8 space-y-6" id="mobile-drawer">
        <div class="flex justify-between items-center mb-10">
            <div>
                <span class="text-2xl font-black text-primary tracking-tight">
                    <h1 class="text-2xl font-black text-violet-700 italic tracking-tighter">Rukminiyamma</h1>
                <p class="text-[10px] font-bold text-violet-400 tracking-widest uppercase mt-1">Student Residence</p>
               </span>
            </div>
            <button class="p-2 text-slate-400 hover:text-primary transition-colors" onclick="toggleDrawer()">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <nav class="flex-grow space-y-3">
            <a class="flex items-center space-x-4 text-slate-400 px-6 py-3 hover:text-primary hover:bg-primary/5 rounded-full transition-all font-bold text-sm" href="#">
                <span class="material-symbols-outlined">restaurant</span><span>Dining</span>
            </a>
            <a class="flex items-center space-x-4 text-slate-400 px-6 py-3 hover:text-primary hover:bg-primary/5 rounded-full transition-all font-bold text-sm" href="#">
                <span class="material-symbols-outlined">person</span><span>Profile</span>
            </a>
            <a class="flex items-center space-x-4 text-slate-400 px-6 py-3 hover:text-primary hover:bg-primary/5 rounded-full transition-all font-bold text-sm" href="#">
                <span class="material-symbols-outlined">settings</span><span>Settings</span>
            </a>
        </nav>
        <div class="pt-8 border-t border-slate-50">
            <button class="w-full bg-primary text-white rounded-full px-6 py-4 text-sm font-black shadow-lg shadow-primary/25 active:scale-95 transition-all flex items-center justify-center gap-3">
                <span class="material-symbols-outlined">add_circle</span> LOGOUT
            </button>
        </div>
    </aside>

    <main class="flex-grow flex flex-col min-h-screen overflow-x-hidden">
        <header class="w-full sticky top-0 z-50 bg-white/70 backdrop-blur-2xl flex justify-between items-center px-6 md:px-10 py-6">
            <div class="flex items-center gap-6">
                <button class="p-3 text-slate-500 bg-slate-100 rounded-full hover:bg-slate-200 transition-colors" onclick="toggleDrawer()">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <h1 class="text-2xl font-black tracking-tight text-primary font-headline">Gatepass Management</h1>
            </div>
        </header>

        <section class="p-6 md:p-12 max-w-7xl mx-auto w-full">
            <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <button class="group flex items-center text-slate-400 hover:text-primary mb-3 transition-colors font-bold text-sm">
                        <a href="index2.php">
                        <span class="material-symbols-outlined text-[20px] mr-2 transition-transform group-hover:-translate-x-1">arrow_back</span> Back to Dashboard
                    </button>
                    </a>
                    <h2 class="text-4xl md:text-5xl font-black text-on-surface font-headline tracking-tighter leading-tight">Apply for <span class="text-primary">Single Day</span> Pass</h2>
                    <p class="text-slate-500 mt-2 font-medium">Please verify your details and provide departure information.</p>
                </div>
                <div class="flex items-center gap-3 bg-primary/10 text-primary px-6 py-3 rounded-full text-xs font-black tracking-widest border border-primary/5">
                    <span class="material-symbols-outlined text-[18px]">verified</span> INSTANT APPROVAL ACTIVE
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8 items-start">
                <div class="w-full lg:w-1/3 space-y-6">
                    <div class="bg-primary rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-primary/20">
                        <div class="relative z-10">
                            <h3 class="text-2xl font-black mb-8 font-headline leading-tight">Essential<br/>Guidelines</h3>
                            <div class="space-y-8">
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 bg-white/20 rounded-full flex-shrink-0 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-white">timer</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-sm mb-1">Strict Curfew</h4>
                                        <p class="text-xs text-white/70 leading-relaxed">Return to campus by 10:00 PM. Late arrivals may incur penalties.</p>
                                    </div>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 bg-white/20 rounded-full flex-shrink-0 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-white">qr_code_2</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-sm mb-1">Digital QR Pass</h4>
                                        <p class="text-xs text-white/70 leading-relaxed">Present the generated QR code to the scanner at the main gate.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                        <div class="absolute -top-10 -left-10 w-40 h-40 bg-primary-dim rounded-full blur-2xl opacity-50"></div>
                    </div>
                </div>

                <div class="w-full lg:w-2/3">
                    <div class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-sm border border-slate-100">
                        <form class="space-y-10" method="POST">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6 pb-8 border-b border-slate-100">
                                <div class="col-span-full mb-2">
                                    <div class="flex items-center gap-2 text-slate-400">
                                        <span class="material-symbols-outlined text-sm">database</span>
                                        <span class="text-[10px] font-black uppercase tracking-widest">Student Details</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-extrabold text-slate-400 mb-1 ml-1 uppercase tracking-wider">USN</label>
                                    <div class="bg-slate-50/50 rounded-2xl px-6 py-3 text-slate-500 font-bold border border-slate-100">
                                      <?php echo $student['USN']; ?>
                                          </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-extrabold text-slate-400 mb-1 ml-1 uppercase tracking-wider">Student Name</label>
                                     <div class="bg-slate-50/50 rounded-2xl px-6 py-3 text-slate-500 font-bold border border-slate-100">
                                       <?php echo $student['name']; ?>
                                         </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-extrabold text-slate-400 mb-1 ml-1 uppercase tracking-wider">Room Number</label>
                                     <div class="bg-slate-50/50 rounded-2xl px-6 py-3 text-slate-500 font-bold border border-slate-100">
                                           <?php echo $student['room_no']; ?>
                                              </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-extrabold text-slate-400 mb-1 ml-1 uppercase tracking-wider">Block Number</label>
                                    <div class="bg-slate-50/50 rounded-2xl px-6 py-3 text-slate-500 font-bold border border-slate-100">
                                     <?php echo $student['block_no']; ?>
                                           </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-8">
                                <div class="col-span-full input-focus-effect">
                                    <label class="block text-sm font-extrabold text-slate-700 mb-3 ml-1 uppercase tracking-wider">Reason for Leaving</label>
                                    <div class="relative group">
                                        <select class="w-full bg-slate-50 border-2 border-slate-50 rounded-[1.5rem] px-6 py-4 focus:ring-0 focus:border-primary/30 focus:bg-white text-slate-800 appearance-none font-bold form-field-transition cursor-pointer">
                                            <option>Personal Errands</option>
                                            <option>Medical Appointment</option>
                                            <option>Family Visit</option>
                                            <option>Academics/Internship</option>
                                            <option>Other</option>
                                        </select>
                                        <span class="absolute right-6 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 pointer-events-none group-focus-within:text-primary transition-colors">expand_more</span>
                                    </div>
                                </div>
                               <!-- <div class="input-focus-effect">
                                    <label class="block text-sm font-extrabold text-slate-700 mb-3 ml-1 uppercase tracking-wider">Departure Time</label>
                                    <div class="relative">
                                        <input class="w-full bg-slate-50 border-2 border-slate-50 rounded-[1.5rem] px-6 py-4 focus:ring-0 focus:border-primary/30 focus:bg-white text-slate-800 font-bold form-field-transition" type="time"/>
                                        <span class="absolute right-6 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 pointer-events-none">schedule</span>
                                    </div>
                                </div>
                                <div class="input-focus-effect">
                                    <label class="block text-sm font-extrabold text-slate-700 mb-3 ml-1 uppercase tracking-wider">Return Time</label>
                                    <div class="relative">
                                        <input class="w-full bg-slate-50 border-2 border-slate-50 rounded-[1.5rem] px-6 py-4 focus:ring-0 focus:border-primary/30 focus:bg-white text-slate-800 font-bold form-field-transition" type="time"/>
                                        <span class="absolute right-6 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-400 pointer-events-none">event_repeat</span>
                                    </div>
                                </div>-->
                            </div>
                            <div class="pt-6 flex flex-col md:flex-row items-center gap-6">
                                <button class="w-full md:flex-1 bg-primary text-white rounded-full py-5 px-10 font-black text-lg shadow-xl shadow-primary/30 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3 group" type="submit">
                                    Apply Single Day Pass<span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </button>
                                <button class="w-full md:w-auto px-10 py-5 text-slate-400 font-black hover:text-slate-600 hover:bg-slate-50 rounded-full transition-all" type="button">Cancel</button>
                            </div>
                        </form>
                    </div>
                    <p class="mt-6 text-center text-xs font-bold text-slate-400 px-10 leading-relaxed uppercase tracking-widest">
                        By submitting, you agree to the campus security terms and your current location will be recorded.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <nav class="md:hidden fixed bottom-6 left-6 right-6 bg-white/90 backdrop-blur-2xl px-8 py-4 flex justify-between items-center z-50 rounded-full shadow-2xl border border-slate-100">
        <button class="flex flex-col items-center gap-1 text-slate-400 hover:text-primary transition-colors" onclick="toggleDrawer()"><span class="material-symbols-outlined">menu</span></button>
        <button class="flex flex-col items-center gap-1 text-primary bg-primary/10 p-3 rounded-full -mt-10 shadow-lg shadow-primary/20 border-4 border-white"><span class="material-symbols-outlined text-[28px]">add</span></button>
        <button class="flex flex-col items-center gap-1 text-slate-400 hover:text-primary transition-colors"><span class="material-symbols-outlined">history</span></button>
    </nav>

    <script src="../assets/js/single-day-script.js"></script>
</body>
</html>