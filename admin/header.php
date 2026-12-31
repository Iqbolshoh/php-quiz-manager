<?php
require_once __DIR__ . '/bootstrap.php';

require_login();
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | PHP Quiz Manager</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="bg-slate-100">

    <div class="flex flex-col md:flex-row min-h-screen">

        <!-- Sidebar -->
        <aside class="w-full md:w-72 bg-slate-900 text-white shadow-xl">

            <div class="p-6 border-b border-slate-700">
                <h2 class="text-2xl font-bold flex items-center gap-3">
                    <i class="fa-solid fa-shield-halved text-blue-400"></i>
                    Admin Panel
                </h2>
            </div>

            <nav class="p-4">
                <ul class="space-y-2">

                    <li>
                        <a href="index.php"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-800">
                            <i class="fa-solid fa-house"></i>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="test.php"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-800">
                            <i class="fa-solid fa-list"></i>
                            testlar
                        </a>
                    </li>

                    <li>
                        <a href="test-create.php"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-800">
                            <i class="fa-solid fa-plus"></i>
                            test qöşiş
                        </a>
                    </li>

                    <li>
                        <a href="logout.php"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-800 text-red-300">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Çiqiş
                        </a>
                    </li>
                </ul>
            </nav>

        </aside>

        <!-- Right Side -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Navbar -->
            <header class="h-16 bg-white border-b flex items-center justify-between px-4 md:px-8">

                <div>
                    <h1 class="font-semibold text-lg">
                        Dashboard
                    </h1>
                </div>

                <div class="flex items-center gap-4">

                    <button class="relative">
                        <i class="fa-solid fa-bell text-xl text-slate-600"></i>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>

                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                            A
                        </div>

                        <div>
                            <p class="font-medium">Admin</p>
                            <p class="text-xs text-slate-500">Administrator</p>
                        </div>
                    </div>

                </div>

            </header>

            <!-- Content -->
            <main class="flex-1 p-4 md:p-8">