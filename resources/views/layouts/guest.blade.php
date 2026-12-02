<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>DompetKu — Pencatat Keuangan Pribadi</title>

    <!-- Tailwind CSS CDN agar tampilan konsisten dengan Dashboard -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans text-gray-900 antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4">
        <!-- Logo & Identitas Aplikasi -->
        <a href="/" class="flex flex-col items-center gap-2 group">
            <div
                class="bg-indigo-600 group-hover:bg-indigo-700 transition text-white p-3 rounded-xl shadow-md shadow-indigo-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <div class="text-center">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">DompetKu</h1>
                <p class="text-xs text-gray-500">Pencatat Keuangan Pribadi</p>
            </div>
        </a>

        <!-- Kartu Form -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-sm border border-gray-200 rounded-xl">
            {{ $slot }}
        </div>
    </div>
</body>

</html>