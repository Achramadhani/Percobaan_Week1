<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata - {{ $nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-2xl w-96 animate__animated animate__zoomIn">
        <div class="text-center mb-6">
            <div class="w-24 h-24 bg-blue-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-3xl font-bold animate__animated animate__bounceInDown animate__delay-1s">
                {{ substr($nama, 0, 1) }}
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 animate__animated animate__fadeInUp animate__delay-1s">{{ $nama }}</h1>
            <p class="text-blue-600 font-medium animate__animated animate__fadeInUp animate__delay-1s">Mahasiswa Informatika</p>
        </div>

        <hr class="mb-6">

        <div class="space-y-4 animate__animated animate__fadeInUp animate__delay-2s">
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">Jurusan</span>
                <span class="font-semibold text-slate-700">{{ $jurusan }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">Prodi</span>
                <span class="font-semibold text-slate-700">{{ $prodi }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">Golongan</span>
                <span class="font-semibold text-slate-700 text-blue-600">{{ $golongan }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">NIM</span>
                <span class="font-semibold text-slate-700">{{ $nim ?? 'Belum Diisi' }}</span>
            </div>
        </div>
    </div>

</body>
</html>