<div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-xl p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-1">User Activity Trends</h1>
    <p class="text-gray-600 mb-4">Track engagement metrics across different age groups</p>

    <!-- Age Filters -->
    <div class="flex gap-2 mb-6 flex-wrap">
        <button class="age-btn bg-indigo-500 text-white px-4 py-2 rounded-md font-semibold" data-age="all">All
            Ages</button>
        <button class="age-btn px-4 py-2 rounded-md font-semibold border border-indigo-500 text-indigo-500"
            data-age="18-24">18-24</button>
        <button class="age-btn px-4 py-2 rounded-md font-semibold border border-indigo-500 text-indigo-500"
            data-age="25-34">25-34</button>
        <button class="age-btn px-4 py-2 rounded-md font-semibold border border-indigo-500 text-indigo-500"
            data-age="35-44">35-44</button>
        <button class="age-btn px-4 py-2 rounded-md font-semibold border border-indigo-500 text-indigo-500"
            data-age="45+">45+</button>
    </div>

    <!-- Chart -->
    <div class="chart-container relative h-96 w-full">
        <canvas id="lineChart" class="rounded-lg shadow"></canvas>
        <div id="tooltip" class="absolute bg-white p-2 rounded shadow-lg hidden z-50"></div>
    </div>

    <!-- Legend -->
    <div id="legend" class="flex gap-4 mt-4 flex-wrap"></div>

    <!-- Stats -->
    <div id="stats" class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6"></div>
</div>