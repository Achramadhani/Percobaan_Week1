<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - {{ $nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        .bg-custom {
            background-image: url("{{ asset('Pemandangan.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .overlay-soft {
            background: radial-gradient(circle, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.7) 100%);
        }
        .glass-v2 {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="bg-custom flex items-center justify-center min-h-screen relative overflow-hidden font-sans">
    
    <div class="absolute inset-0 overlay-soft"></div>

    <div class="glass-v2 p-8 rounded-[2rem] w-full max-w-[320px] relative z-10 animate__animated animate__fadeInUp">
        
        <div class="text-center mb-6">
            <div class="w-24 h-24 mx-auto mb-4 relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-teal-400 rounded-full blur opacity-40 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative w-full h-full rounded-full overflow-hidden border-2 border-white/20">
                    <img src="{{ asset('Foto.jpg') }}" alt="Profile" class="w-full h-full object-cover">
                </div>
            </div>
            
            <h1 class="text-xl font-bold text-white tracking-tight">
                {{ $nama }}
            </h1>
            <p class="text-blue-400 text-[10px] font-medium tracking-[0.2em] uppercase mt-1">
                {{ $prodi }}
            </p>
        </div>

        <div class="space-y-2">
            <div class="bg-white/5 p-3 rounded-xl border border-white/5 flex items-center hover:bg-white/10 transition-all cursor-default group">
                <span class="text-lg mr-3 opacity-70 group-hover:opacity-100">🎓</span>
                <div class="overflow-hidden">
                    <p class="text-[8px] text-white/40 uppercase font-bold tracking-tighter">Jurusan</p>
                    <p class="text-white text-xs truncate">{{ $jurusan }}</p>
                </div>
            </div>

            <div class="bg-white/5 p-3 rounded-xl border border-white/5 flex items-center hover:bg-white/10 transition-all cursor-default group">
                <span class="text-lg mr-3 opacity-70 group-hover:opacity-100">🏫</span>
                <div>
                    <p class="text-[8px] text-white/40 uppercase font-bold tracking-tighter">Golongan</p>
                    <p class="text-white text-xs">Kelas {{ $golongan }}</p>
                </div>
            </div>

            <div class="bg-white/5 p-3 rounded-xl border border-white/5 flex items-center hover:bg-white/10 transition-all cursor-default group">
                <span class="text-lg mr-3 opacity-70 group-hover:opacity-100">🆔</span>
                <div>
                    <p class="text-[8px] text-white/40 uppercase font-bold tracking-tighter">NIM</p>
                    <p class="text-white text-xs font-mono tracking-widest">{{ $nim }}</p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-center items-center gap-2 opacity-20">
            <div class="h-[1px] w-8 bg-white"></div>
            <p class="text-[8px] text-white uppercase font-bold tracking-[0.3em]">STUDENT</p>
            <div class="h-[1px] w-8 bg-white"></div>
        </div>
    </div>

</body>
</html>