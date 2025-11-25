<div class="p-8 max-w-md mx-auto bg-white rounded-2xl shadow-lg">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Welcome Back</h1>
        <p class="text-gray-600">Please login to your account</p>
    </div>

    <form id="loginForm">
        <div class="mb-6">
            <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
            <input type="email" id="email" name="email"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter your email" required>
        </div>

        <div class="mb-6 relative">
            <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
            <input type="password" id="password" name="password"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter your password" required>
            <button type="button" id="togglePassword"
                class="absolute right-3 top-10 text-gray-400 hover:text-gray-600 select-none">
                👁️
            </button>
        </div>

        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center">
                <input type="checkbox" class="w-4 h-4 text-blue-500 border-gray-300 rounded focus:ring-blue-500">
                <span class="ml-2 text-gray-700 text-sm">Remember me</span>
            </label>
            <a href="#" class="text-blue-500 text-sm hover:underline">Forgot Password?</a>
        </div>

        <button type="submit" id="loginBtn"
            class=" w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold py-3 rounded-lg hover:from-blue-600 hover:to-purple-700 transition duration-300 transform hover:scale-105">
            Login
        </button>
        <a href="/register" id="loginBtn"
            class="mt-5 block text-center w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold py-3 rounded-lg hover:from-blue-600 hover:to-purple-700 transition duration-300 transform hover:scale-105">
            Register
        </a>
    </form>

    <div id="message" class="mt-4 p-3 rounded-lg hidden"></div>
</div>

<script>
$(document).ready(function() {

    // Toggle password visibility
    $('#togglePassword').on('click', function() {
        const passwordInput = $('#password');
        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
        passwordInput.attr('type', type);
        $(this).text(type === 'password' ? '👁️' : '🙈');
    });

    // AJAX login
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        const email = $('#email').val().trim();
        const password = $('#password').val();
        const $loginBtn = $('#loginBtn');
        const $message = $('#message');

        $loginBtn.prop('disabled', true).text('Logging in...');
        $message.addClass('hidden').removeClass('bg-red-100 text-red-700 bg-green-100 text-green-700');

        $.ajax({
            url: '/login', // Make sure your route matches
            type: 'POST',
            data: {
                email,
                password
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    $message.removeClass('hidden bg-red-100 text-red-700')
                        .addClass('bg-green-100 text-green-700')
                        .text(res.message);
                    setTimeout(() => window.location.href = res.redirect || '/',
                        1000);
                } else {
                    $message.removeClass('hidden bg-green-100 text-green-700')
                        .addClass('bg-red-100 text-red-700')
                        .text(res.message);
                    $loginBtn.prop('disabled', false).text('Login');
                }
            },
            error: function() {
                $message.removeClass('hidden bg-green-100 text-green-700')
                    .addClass('bg-red-100 text-red-700')
                    .text('An error occurred. Please try again.');
                $loginBtn.prop('disabled', false).text('Login');
            }
        });
    });
});
</script>