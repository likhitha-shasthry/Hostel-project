<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>GSSIETW - Student Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-secondary-fixed": "#51352c",
                    "surface": "#f5f6f7",
                    "primary-fixed": "#ae8dff",
                    "inverse-on-surface": "#9b9d9e",
                    "background": "#f5f6f7",
                    "secondary-fixed": "#fed3c7",
                    "secondary-dim": "#67483f",
                    "on-surface-variant": "#595c5d",
                    "secondary-fixed-dim": "#efc6b9",
                    "surface-container-lowest": "#ffffff",
                    "outline-variant": "#abadae",
                    "on-primary-fixed": "#000000",
                    "on-tertiary": "#ffeff1",
                    "on-secondary-fixed-variant": "#705147",
                    "on-secondary-container": "#65473e",
                    "surface-container-high": "#e0e3e4",
                    "primary-fixed-dim": "#a27cff",
                    "primary-dim": "#5e26c7",
                    "surface-tint": "#6a37d4",
                    "on-primary-fixed-variant": "#370086",
                    "on-primary": "#f8f0ff",
                    "tertiary-dim": "#8e294f",
                    "surface-container": "#e6e8ea",
                    "error-dim": "#a70138",
                    "on-secondary": "#ffefeb",
                    "tertiary-fixed": "#ff8eb0",
                    "primary-container": "#ae8dff",
                    "surface-container-highest": "#dadddf",
                    "on-surface": "#2c2f30",
                    "primary": "#6a37d4",
                    "surface-variant": "#dadddf",
                    "tertiary-container": "#ff8eb0",
                    "tertiary": "#9d365b",
                    "inverse-surface": "#0c0f10",
                    "secondary": "#74544a",
                    "secondary-container": "#fed3c7",
                    "inverse-primary": "#a078ff",
                    "on-tertiary-fixed-variant": "#701039",
                    "on-error-container": "#510017",
                    "on-background": "#2c2f30",
                    "surface-bright": "#f5f6f7",
                    "on-primary-container": "#2b006e",
                    "tertiary-fixed-dim": "#f67ca3",
                    "error-container": "#f74b6d",
                    "surface-container-low": "#eff1f2",
                    "outline": "#757778",
                    "surface-dim": "#d1d5d7",
                    "on-error": "#ffefef",
                    "error": "#b41340",
                    "on-tertiary-fixed": "#380018",
                    "on-tertiary-container": "#640430"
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
        .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col items-center justify-center relative overflow-hidden">
<!-- Kinetic Violet Background Accents -->
<div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] rounded-full bg-primary-container opacity-20 blur-[140px]"></div>
<div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] rounded-full bg-secondary-container opacity-20 blur-[140px]"></div>
<!-- Main Content: Perfectly Centered Card -->
<main class="relative z-10 w-full flex items-center justify-center px-6">
<div class="w-full max-w-[420px] bg-surface-container-lowest rounded-lg shadow-[0px_32px_64px_rgba(106,55,212,0.08)] p-10 md:p-12 border border-white/40">
<!-- Branding -->
<div class="flex flex-col items-center mb-10">
<span class="text-3xl font-headline font-extrabold tracking-tighter text-primary">GSSIETW</span>
</div>
<div class="mb-8 text-center">
<h2 class="text-2xl font-headline font-bold text-on-surface">Student Login</h2>
</div>
<form class="space-y-5" action="auth/login_check.php" method="POST">
<!-- USN Field -->
<div class="space-y-1.5">
<label class="block text-xs font-bold uppercase tracking-wider text-outline-variant ml-1" for="usn">USN</label>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-outline">
<span class="material-symbols-outlined text-[18px]" data-icon="person">person</span>
</div>
<input class="block w-full pl-11 pr-4 py-4 bg-surface-container-low border-none rounded-DEFAULT focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all text-on-surface placeholder:text-outline-variant font-medium text-sm" id="usn" name="usn" placeholder="Enter USN" type="text"/>
</div>
</div>

<!-- Password Field -->
<div class="space-y-1.5">
<label class="block text-xs font-bold uppercase tracking-wider text-outline-variant ml-1" for="password">Password</label>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-outline">
<span class="material-symbols-outlined text-[18px]" data-icon="lock">lock</span>
</div>
<input class="block w-full pl-11 pr-12 py-4 bg-surface-container-low border-none rounded-DEFAULT focus:ring-2 focus:ring-primary/20 focus:bg-surface-container-lowest transition-all text-on-surface placeholder:text-outline-variant font-medium text-sm" id="password" name="password" placeholder="••••••••" type="password"/>
<button class="absolute inset-y-0 right-0 pr-4 flex items-center text-outline-variant hover:text-primary transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]" data-icon="visibility">visibility</span>
</button>
</div>
</div>
<!-- Forgot Password -->
<div class="flex justify-end">
<a class="text-xs font-semibold text-primary hover:text-primary-dim transition-colors" href="#">Forgot Password?</a>
</div>
<!-- Sign In Button -->
<button class="w-full bg-primary hover:bg-primary-dim text-surface-container-lowest font-headline font-bold py-4 rounded-full shadow-lg shadow-primary/25 transition-all active:scale-[0.98] flex items-center justify-center space-x-2 mt-4" type="submit">

    <span>Sign In</span>
<span class="material-symbols-outlined text-[18px]" data-icon="arrow_forward">arrow_forward</span>
</button>
</form>
<!-- Minimal Footer Info -->
<div class="mt-10 pt-6 border-t border-surface-container-low flex items-center justify-center text-outline-variant">
<span class="text-[10px] font-bold uppercase tracking-[0.2em]">Secure Portal</span>
</div>
</div>
</main>
<!-- Global Footer -->
<footer class="absolute bottom-0 w-full py-6">
<div class="flex flex-col md:flex-row justify-between items-center px-10 max-w-7xl mx-auto space-y-3 md:space-y-0">
<div class="text-sm font-bold text-on-surface-variant font-headline tracking-tight">
                GSSIETW
            </div>
<div class="flex items-center space-x-6">
<a class="text-outline-variant text-[11px] font-medium hover:text-primary transition-all uppercase tracking-wider" href="#">Privacy</a>
<a class="text-outline-variant text-[11px] font-medium hover:text-primary transition-all uppercase tracking-wider" href="#">Terms</a>
<a class="text-outline-variant text-[11px] font-medium hover:text-primary transition-all uppercase tracking-wider" href="#">Help</a>
</div>
<div class="text-outline-variant text-[11px] font-medium uppercase tracking-wider">
                © 2024 GSSIETW
            </div>
</div>
</footer>
</body></html>