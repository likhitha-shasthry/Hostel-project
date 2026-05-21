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




$usn = $_SESSION['usn'];


date_default_timezone_set('Asia/Kolkata');


$usn = $_SESSION['usn'];

$sql = "SELECT * FROM students WHERE USN='$usn'";
$result = $conn->query($sql);
$student = $result->fetch_assoc();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $reason = $_POST['reason'];
    $from_date = date("Y-m-d"); // force today's date
    $to_date = $_POST['to_date'];

    // Validation
    if (empty($reason) || empty($from_date) || empty($to_date)) {
        echo "<script>alert('Please fill all fields');</script>";
    }
    else if ($to_date < $from_date) {
        echo "<script>alert('To date cannot be before today');</script>";
    }
    else {

        $pass_taken = date("Y-m-d H:i:s");
        $expected_return = $to_date . " 18:30:00";

        $sql = "INSERT INTO outpass 
        (USN, pass_type, pass_taken_datetime, expected_return_datetime, status) 
        VALUES 
        ('$usn', 'multiple_day', '$pass_taken', '$expected_return', 'applied')";

        if ($conn->query($sql)) {
            echo "<script>alert('Multiple Day Pass Applied Successfully'); window.location.href='index2.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
    

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Apply for Multiple Day Pass</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script src="../assets/config/md-tailwind-config.js"></script>
    
    <link rel="stylesheet" href="../assets/css/md-style.css">
</head>
<body class="bg-surface text-on-surface min-h-screen flex">

    <div id="drawer-overlay"
class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[60] hidden"
onclick="toggleDrawer()"></div>
     <aside id="mobile-drawer"
class="fixed inset-y-0 left-0 w-72 bg-white z-[70] shadow-2xl flex flex-col p-8 space-y-6 
-transform -translate-x-full transition-transform duration-300">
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
            <div class="flex items-center gap-4">

    <!-- Menu Button -->
    <button class="p-3 text-slate-500 bg-slate-100 rounded-full hover:bg-slate-200 transition-colors" onclick="toggleDrawer()">
        <span class="material-symbols-outlined">menu</span>
    </button>

    <!-- Back Arrow -->
    <a href="index2.php">
        <button class="p-3 text-slate-500 bg-slate-100 rounded-full hover:bg-slate-200 transition-colors" type="button">
            <span class="material-symbols-outlined">arrow_back</span>
        </button>
    </a>
                <h1 class="text-2xl font-black tracking-tight text-primary font-headline">Gatepass Management</h1>
            </div>
        </header>
           

        <main class="p-8 max-w-[1440px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-8">
                <form method="POST" action="">
                    <section class="gradient-violet rounded-[2.5rem] p-10 text-white relative overflow-hidden kinetic-shadow">
                        <div class="absolute -right-20 -top-20 w-80 h-80 bg-white/10 rounded-full blur-[80px]"></div>
                        <div class="relative z-10">
                            <h2 class="text-xl font-headline font-bold mb-8">Student Identity</h2>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10">
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 mb-2">Student Name</p>
                                    <p class="font-headline font-bold text-lg">
                                       <?php echo $student['name']; ?>
                                    </p>
                                </div>
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10">
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 mb-2">USN</p>
                                    <p class="font-headline font-bold text-lg">
                                      <?php echo $student['USN']; ?>
                                    </p>
                                </div>
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10">
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 mb-2">Block</p>
                                    <p class="font-headline font-bold text-lg">
                                      <?php echo $student['block_no']; ?>
                                       </p>

                                </div>
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10">
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 mb-2">Room No</p>
                                    <p class="font-headline font-bold text-lg">
                                          <?php echo $student['room_no']; ?>
                                     </p>
                                </div>
                            </div>
                        </div>
                    </section>
                
                    <section class="bg-white rounded-[2.5rem] p-10 kinetic-shadow">
                        <h2 class="text-2xl font-extrabold font-headline mb-10 text-on-surface">Multiple Day Pass Specifications</h2>
                        <div class="space-y-8">
                            <div class="space-y-3">
                                <label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant ml-2">Reason for Leaving</label>
                                <div class="relative group">
                                    <select name="reason"  class="w-full bg-surface-container-low border-none rounded-2xl px-6 py-5 focus:ring-4 focus:ring-primary/10 appearance-none text-on-surface font-semibold cursor-pointer group-hover:bg-surface-container-high transition-colors">
                                        <option value=""> Select a reason</option>
                                        <option>Home Visit</option>
                                        <option>Academic Project / Internship</option>
                                        <option>Medical Emergency</option>
                                        <option>Competitive Event</option>
                                        <option>Other Personal Work</option>
                                    </select>
                                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none">
                                        <span class="material-symbols-outlined text-primary"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant ml-2">From Date</label>
                                    <div class="relative group">
                                        <input 
                                                name="from_date" 
                                                 type="date" 
                                              value="<?php echo date('Y-m-d'); ?>" 
                                                       readonly
                                      class="w-full bg-surface-container-low border-none rounded-2xl px-6 py-5"
                                         />
                                        <span class="material-symbols-outlined absolute right-6 top-1/2 -translate-y-1/2 text-primary pointer-events-none">calendar_today</span>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant ml-2">To Date</label>
                                    <div class="relative group">
                                        <input name="to_date" class="w-full bg-surface-container-low border-none rounded-2xl px-6 py-5 focus:ring-4 focus:ring-primary/10 text-on-surface font-semibold group-hover:bg-surface-container-high transition-colors" type="date"/>
                                        <span class="material-symbols-outlined absolute right-6 top-1/2 -translate-y-1/2 text-primary pointer-events-none">event</span>
                                    </div>
                                </div>
                            </div>
                           <!--<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-3">
                                    <label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant ml-2">Departure Time</label>
                                    <div class="relative group">
                                        <input class="w-full bg-surface-container-low border-none rounded-2xl px-6 py-5 focus:ring-4 focus:ring-primary/10 text-on-surface font-semibold group-hover:bg-surface-container-high transition-colors" type="time"/>
                                        <span class="material-symbols-outlined absolute right-6 top-1/2 -translate-y-1/2 text-primary pointer-events-none">departure_board</span>
                                    </div>
                                </div>
                                <div class="space-y-3">
                                    <label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant ml-2">Return Time</label>
                                    <div class="relative group">
                                        <input class="w-full bg-surface-container-low border-none rounded-2xl px-6 py-5 focus:ring-4 focus:ring-primary/10 text-on-surface font-semibold group-hover:bg-surface-container-high transition-colors" type="time"/>
                                        <span class="material-symbols-outlined absolute right-6 top-1/2 -translate-y-1/2 text-primary pointer-events-none">access_time</span>
                                    </div>
                                </div>
                            </div>-->
                        </div>
                        <div class="mt-16">
                            <button class="w-full md:flex-1 bg-primary text-white rounded-full py-5 px-10 font-black text-lg shadow-xl shadow-primary/30 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3 group" type="submit">
                                    Apply multiple Day Pass<span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </button>
                                <button class="w-full md:w-auto px-10 py-5 text-slate-400 font-black hover:text-slate-600 hover:bg-slate-50 rounded-full transition-all" type="button">Cancel</button>
                            
                            <div class="flex items-center justify-center gap-2 mt-6 text-on-surface-variant text-sm">
                                <span class="material-symbols-outlined text-sm">verified_user</span>
                                <p>Digital signature will be applied automatically</p>
                            </div>
                        </div>
                    </section>
                </form>
                </div>

                <aside class="lg:col-span-4 space-y-8">
                    <div class="bg-[#f0edff] rounded-[2.5rem] p-8 border border-primary/10">
                        <h3 class="text-xl font-extrabold font-headline mb-8 flex items-center gap-3 text-primary">
                            <span class="material-symbols-outlined">rule</span>
                            Essential Guidelines
                        </h3>
                        <ul class="space-y-8">
                            <li class="flex gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-primary kinetic-shadow">
                                    <span class="material-symbols-outlined">family_restroom</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-bold text-sm text-on-surface">Guardian Consent</p>
                                    <p class="text-xs text-on-surface-variant leading-relaxed mt-1">Automatic SMS verification will be sent to your registered guardian.</p>
                                </div>
                            </li>
                            <li class="flex gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-primary kinetic-shadow">
                                    <span class="material-symbols-outlined">alarm</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-bold text-sm text-on-surface">In-Time Policy</p>
                                    <p class="text-xs text-on-surface-variant leading-relaxed mt-1">Late arrivals beyond 08:30 PM incur disciplinary points.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>
        </main>
    </div>

    

    <script src="../assets/js/md-script.js"></script>
</body>
</html>
