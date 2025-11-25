<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'My PHP MVC App' ?></title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>





</head>
<style>
* {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
}

*::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

*::-webkit-scrollbar-track {
    /* background: #f1f5f9; */
}

*::-webkit-scrollbar-thumb {
    /* background: #cbd5e1; */
    border-radius: 4px;
}
</style>

<body class="bg-gray-200 min-h-screen flex flex-col">

    <header
        class="bg-gradient-to-r from-slate-900/95 via-slate-700/95 to-slate-600/95 shadow-lg sticky top-0 backdrop-blur-sm z-50">
        <div class="w-4/5  px-4 m-auto">
            <div class="flex items-center justify-between h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <div class="bg-white rounded-lg p-2 shadow-md">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-xl">PeopleHub</h1>
                        <p class="text-indigo-100 text-xs">Manage Your Team</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav id="menu" class="hidden md:flex items-center space-x-1">
                    <a href="/" class="menu-item text-white px-4 py-2 rounded-lg hover:bg-opacity-30 transition">
                        Dashboard
                    </a>
                    <a href="/show-person"
                        class="menu-item text-indigo-100 px-4 py-2 rounded-lg hover:bg-opacity-10 transition ">
                        People
                    </a>
                    <!-- <a href="/teams"
                        class="menu-item text-indigo-100 px-4 py-2 rounded-lg hover:bg-opacity-10 transition">
                        Teams
                    </a>
                    <a href="/analytics"
                        class="menu-item text-indigo-100 px-4 py-2 rounded-lg hover:bg-opacity-10 transition">
                        Analytics
                    </a> -->
                </nav>

                <!-- Actions & User -->
                <div class="flex items-center space-x-3">
                    <!-- Add Person Button -->
                    <a href="/create"
                        class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-semibold hover:bg-indigo-50 transition shadow-md flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <span class="hidden sm:inline">Add Person</span>
                    </a>

                    <!-- Notifications -->
                    <!-- <button class="relative text-white hover:bg-white hover:bg-opacity-10 p-2 rounded-lg transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-pink-400 rounded-full"></span>
                    </button> -->

                    <!-- User Profile -->
                    <div class="relative">
                        <!-- Profile Dropdown Toggle -->
                        <div id="profileToggle"
                            class="flex items-center space-x-3 bg-white bg-opacity-10 rounded-lg px-3 py-1 hover:bg-opacity-20 transition cursor-pointer">

                            <!-- Profile Image -->
                            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white flex-shrink-0">
                                <img src="/assets/profile/<?php echo $_SESSION['profile_image'] ?? 'default.jpg'; ?>"
                                    alt="Profile" class="w-full h-full object-cover">
                            </div>

                            <!-- User Name -->
                            <span class="text-white font-semibold hidden md:inline">
                                <?php echo $_SESSION['user_name'] ?? 'Guest'; ?>
                            </span>

                            <!-- Dropdown Arrow -->
                            <svg id="dropdownArrow" class="w-4 h-4 text-white ml-auto transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>

                        <!-- Dropdown Menu -->
                        <div id="profileDropdown"
                            class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg overflow-hidden z-50">

                            <!-- Settings Option -->
                            <a href="/setting"
                                class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="text-gray-700 font-medium">Settings</span>
                            </a>

                            <!-- Divider -->
                            <div class="border-t border-gray-200"></div>

                            <!-- Logout Option -->
                            <a href="/logout" class="flex items-center space-x-3 px-4 py-3 hover:bg-red-50 transition">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                <span class="text-red-600 font-medium">Logout</span>
                            </a>
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <!-- <button class="md:hidden text-white p-2 hover:bg-white hover:bg-opacity-10 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button> -->
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1  px-4 sm:px-6 z-10">
        <div class="w-4/5 mx-auto shadow-sm p-5 bg-gray-50">
            <?php
        // Include subview here
           if (isset($content) && file_exists($content)) {
                require $content;
            }
        ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white p-4 text-center">
        &copy; <?= date('Y') ?> My PHP MVC App
    </footer>


    <!-- jQuery CDN & App JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="/assets/app.js"></script>
</body>

</html>