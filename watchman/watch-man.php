<?php
require_once("../config/db.php");

date_default_timezone_set('Asia/Kolkata');

/* =========================================
   FETCH HOSTEL PASSES (FIFO)
========================================= */

$hostel_sql = "
SELECT o.pass_id, o.USN, s.name, s.photo, o.status
FROM outpass o
JOIN students s ON o.USN = s.USN
WHERE o.status='applied'
ORDER BY o.pass_taken_datetime ASC
";

$hostel_result = $conn->query($hostel_sql);


/* =========================================
   FETCH LOCAL PASSES (FIFO)
========================================= */

$local_sql = "
SELECT l.id, l.USN, l.name, g.photo, l.status
FROM localpass l
JOIN gssietw g ON l.USN = g.USN
WHERE l.status='approved'
ORDER BY l.applied_datetime ASC
";

$local_result = $conn->query($local_sql);


/* =========================================
   APPROVE HOSTEL PASS
========================================= */

if(isset($_GET['approve_hostel'])){

    $pass_id = $_GET['approve_hostel'];

    $now = date("Y-m-d H:i:s");

    $conn->query("
    UPDATE outpass
    SET
        campus_left_datetime='$now',
        status='left the campus'
    WHERE pass_id='$pass_id'
    ");

    header("Location: watch-man.php");
    exit();
}


/* =========================================
   APPROVE LOCAL PASS
========================================= */

if(isset($_GET['approve_local'])){

    $id = $_GET['approve_local'];

    $now = date("Y-m-d H:i:s");

    $conn->query("
    UPDATE localpass
    SET
        campus_left_datetime='$now',
        status='left the campus'
    WHERE id='$id'
    ");

    header("Location: watch-man.php");
    exit();
}
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>

<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>

<title>GSSSIETW Watchman Portal</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

<style>

body{
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.material-symbols-outlined{
    font-variation-settings:
    'FILL' 0,
    'wght' 400,
    'GRAD' 0,
    'opsz' 24;
}

</style>

</head>

<body class="bg-slate-100 min-h-screen">

<!-- TOP BAR -->

<nav class="fixed top-0 left-0 w-full bg-white shadow-sm px-10 py-5 flex justify-between items-center z-50">

    <div>

        <h1 class="text-3xl font-extrabold text-violet-700 tracking-tight">
            GSSSIETW Security
        </h1>

        <p class="text-sm text-slate-500 font-semibold">
            Watchman Approval Portal
        </p>

    </div>

    <div class="bg-violet-100 text-violet-700 px-5 py-3 rounded-2xl font-bold">
        Main Gate
    </div>

</nav>


<!-- MAIN -->

<main class="pt-36 px-8 pb-12">

    <!-- HEADER -->

    <div class="text-center mb-12">

        <h1 class="text-5xl font-extrabold text-slate-800 tracking-tight">
            Pending Gatepasses
        </h1>

        <p class="text-slate-500 mt-4 text-lg">
            Click student photo to approve gatepass
        </p>

    </div>


    <!-- TWO COLUMNS -->

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">


        <!-- HOSTEL COLUMN -->

        <div class="bg-white rounded-[2rem] p-8 shadow-xl">

            <div class="flex items-center gap-4 mb-10">

                <div class="w-14 h-14 rounded-2xl bg-violet-100 flex items-center justify-center">

                    <span class="material-symbols-outlined text-violet-700 text-3xl">
                        apartment
                    </span>

                </div>

                <div>

                    <h2 class="text-3xl font-extrabold text-violet-700">
                        Hostel Students
                    </h2>

                    <p class="text-slate-500 font-medium">
                        Pending hostel exits
                    </p>

                </div>

            </div>


            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">

                <?php

                if($hostel_result->num_rows > 0){

                    while($row = $hostel_result->fetch_assoc()){

                ?>

                <a
                    href="watch-man.php?approve_hostel=<?php echo $row['pass_id']; ?>"
                    onclick="return confirm('Approve Hostel Pass?')"
                    class="group"
                >

                    <div class="bg-slate-50 rounded-3xl p-4 shadow hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">

                        <img
                            src="../<?php echo $row['photo']; ?>"
                            class="w-full h-52 object-cover rounded-2xl border-4 border-violet-200"
                        >

                        <div class="mt-4 text-center">

                            <h3 class="font-black text-lg text-slate-800">
                                <?php echo $row['name']; ?>
                            </h3>

                            <p class="text-sm text-slate-500 font-semibold mt-1">
                                <?php echo $row['USN']; ?>
                            </p>

                        </div>

                    </div>

                </a>

                <?php
                    }
                }
                else{
                    echo "
                    <div class='col-span-full text-center py-20 text-slate-400 font-bold text-lg'>
                        No Hostel Pass Requests
                    </div>
                    ";
                }

                ?>

            </div>

        </div>



        <!-- LOCAL COLUMN -->

        <div class="bg-white rounded-[2rem] p-8 shadow-xl">

            <div class="flex items-center gap-4 mb-10">

                <div class="w-14 h-14 rounded-2xl bg-pink-100 flex items-center justify-center">

                    <span class="material-symbols-outlined text-pink-600 text-3xl">
                        school
                    </span>

                </div>

                <div>

                    <h2 class="text-3xl font-extrabold text-pink-600">
                        Local Students
                    </h2>

                    <p class="text-slate-500 font-medium">
                        Pending local exits
                    </p>

                </div>

            </div>


            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">

                <?php

                if($local_result->num_rows > 0){

                    while($row = $local_result->fetch_assoc()){

                ?>

                <a
                    href="watch-man.php?approve_local=<?php echo $row['id']; ?>"
                    onclick="return confirm('Approve Local Pass?')"
                    class="group"
                >

                    <div class="bg-slate-50 rounded-3xl p-4 shadow hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">

                        <img
                            src="../<?php echo $row['photo']; ?>"
                            class="w-full h-52 object-cover rounded-2xl border-4 border-pink-200"
                        >

                        <div class="mt-4 text-center">

                            <h3 class="font-black text-lg text-slate-800">
                                <?php echo $row['name']; ?>
                            </h3>

                            <p class="text-sm text-slate-500 font-semibold mt-1">
                                <?php echo $row['USN']; ?>
                            </p>

                        </div>

                    </div>

                </a>

                <?php
                    }
                }
                else{
                    echo "
                    <div class='col-span-full text-center py-20 text-slate-400 font-bold text-lg'>
                        No Local Pass Requests
                    </div>
                    ";
                }

                ?>

            </div>

        </div>

    </div>

</main>

</body>
</html>