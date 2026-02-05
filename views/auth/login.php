<?php 
    // Pindahkan logika ke paling atas tanpa spasi di baris ke-1
    $pesan = ""; 

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username == "iky" && $password == "15") {
            // Parameter setcookie: name, value, expire, path
            setcookie('login', 'oke', time() + 3600, "/");
            
            // Gunakan exit setelah redirect agar script di bawahnya tidak dieksekusi
            header("Location: ./");
            exit; 
        } else {
            $pesan = "
                <div class='mb-6 p-4 rounded-2xl bg-red-500/20 border border-red-500/50 text-red-200 text-sm text-center backdrop-blur-sm'>
                    Username atau password salah, Bang!
                </div>
            ";
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Future Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            overflow: hidden;
            background: #0f172a;
        }

        .background-animate {
            position: absolute;
            width: 100vw;
            height: 100vh;
            background: radial-gradient(circle at 50% 50%, #1e293b 0%, #0f172a 100%);
            z-index: -1;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            animation: move 20s infinite alternate;
            opacity: 0.6;
        }

        .orb-1 { width: 400px; height: 400px; background: #6366f1; top: -10%; left: -10%; }
        .orb-2 { width: 500px; height: 500px; background: #a855f7; bottom: -10%; right: -10%; animation-delay: -5s; }
        .orb-3 { width: 300px; height: 300px; background: #ec4899; top: 40%; left: 30%; animation-delay: -10s; }

        @keyframes move {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(100px, 50px) scale(1.2); }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-glass {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }

        .input-glass:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #818cf8;
            box-shadow: 0 0 15px rgba(129, 140, 248, 0.3);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">

    <div class="background-animate">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <div class="glass-card w-full max-w-md p-10 rounded-[2.5rem] mx-4 transform transition-all hover:scale-[1.01]">
        <div class="text-center mb-8">
            <div class="inline-block p-4 rounded-2xl bg-indigo-500/20 mb-4 border border-indigo-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold text-white tracking-tight">Portal <span class="text-indigo-400">3D</span></h1>
            <p class="text-slate-400 mt-3 font-light">Masuk untuk memulai petualangan</p>
        </div>

        <?php echo $pesan; ?>

        <form action="" method="POST" class="space-y-5">
            <div class="relative group">
                <input type="text" name="username" placeholder="Username" required
                    class="input-glass w-full px-6 py-4 rounded-2xl outline-none text-lg">
            </div>

            <div class="relative group">
                <input type="password" name="password" placeholder="Password" required
                    class="input-glass w-full px-6 py-4 rounded-2xl outline-none text-lg">
            </div>

            <button type="submit" name="login"
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl shadow-2xl shadow-indigo-600/30 transition-all active:scale-95 text-lg mt-4">
                Login Sekarang
            </button>
        </form>

        <div class="mt-10 flex items-center justify-between text-sm text-slate-400">
            <label class="flex items-center cursor-pointer hover:text-white transition">
                <input type="checkbox" class="mr-2 accent-indigo-500"> Ingatkan saya
            </label>
            <a href="#" class="hover:text-indigo-400 transition">Butuh bantuan?</a>
        </div>

        <div class="mt-8 pt-8 border-t border-white/10 text-center">
            <p class="text-slate-400">Baru di sini? <a href="#" class="text-indigo-400 font-semibold hover:text-indigo-300">Buat Akun</a></p>
        </div>
    </div>

</body>
</html>