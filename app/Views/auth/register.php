<div class="bg-white rounded-2xl shadow-2xl w-full p-8">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Create Account</h1>
        <p class="text-gray-600">Sign up to get started</p>
    </div>

    <form id="registerForm" enctype="multipart/form-data">
        <!-- Image Upload with Preview -->
        <div class="mb-2 flex flex-col items-center">
            <div class="relative">
                <div id="imagePreviewContainer"
                    class="w-32 h-32 rounded-full border-4 border-gray-200 overflow-hidden bg-gray-100 flex items-center justify-center cursor-pointer hover:border-purple-500 transition">
                    <img id="imagePreview" src="" alt="Preview" class="w-full h-full object-cover hidden">
                    <svg id="placeholderIcon" class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <label for="profile_image"
                    class="absolute bottom-0 right-0 bg-purple-500 text-white p-2 rounded-full cursor-pointer hover:bg-purple-600 transition shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </label>
            </div>
            <input type="file" id="profile_image" name="profile_image" accept="image/*" class="hidden">
            <p class="text-gray-500 text-sm mt-2">Upload profile picture</p>
        </div>

        <!-- Name Field -->
        <div class="mb-2">
            <label for="name" class="block text-gray-700 font-medium mb-2">Full Name</label>
            <input type="text" id="name" name="name"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                placeholder="Enter your full name" required>
        </div>

        <!-- Email Field -->
        <div class="mb-2">
            <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
            <input type="email" id="email" name="email"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                placeholder="Enter your email" required>
        </div>

        <!-- Password Field -->
        <div class="mb-2">
            <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
            <input type="password" id="password" name="password"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                placeholder="Create a password" required>
        </div>

        <!-- Confirm Password Field -->
        <div class="mb-2">
            <label for="confirmPassword" class="block text-gray-700 font-medium mb-2">Confirm Password</label>
            <input type="password" id="confirmPassword" name="confirmPassword"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                placeholder="Confirm your password" required>
        </div>

        <!-- Terms and Conditions -->
        <div class="mb-2">
            <label class="flex items-start">
                <input type="checkbox" id="terms"
                    class="w-4 h-4 mt-1 text-purple-500 border-gray-300 rounded focus:ring-purple-500" required>
                <span class="ml-2 text-gray-700 text-sm">I agree to the <a href="#"
                        class="text-purple-500 hover:underline">Terms and Conditions</a> and <a href="#"
                        class="text-purple-500 hover:underline">Privacy Policy</a></span>
            </label>
        </div>

        <button type="submit" id="registerBtn"
            class="w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white font-semibold py-3 rounded-lg hover:from-purple-600 hover:to-pink-700 transition duration-300 transform hover:scale-105">
            Create Account
        </button>
    </form>

    <div id="message" class="mt-4 p-3 rounded-lg hidden"></div>

    <div class="mt-6 text-center">
        <p class="text-gray-600">Already have an account?
            <a href="login.html" class="text-purple-500 font-medium hover:underline">Login</a>
        </p>
    </div>
</div>

<script>
$(document).ready(function() {
    // Image Preview Functionality
    $('#profile_image').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file type
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file');
                return;
            }

            // Validate file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Image size should not exceed 5MB');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).removeClass('hidden');
                $('#placeholderIcon').addClass('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    // Click on container to trigger file input
    $('#imagePreviewContainer').on('click', function() {
        $('#profile_image').click();
    });

    // Form Submission
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();

        const name = $('#name').val();
        const email = $('#email').val();
        const password = $('#password').val();
        const confirmPassword = $('#confirmPassword').val();
        const terms = $('#terms').is(':checked');
        const $message = $('#message');
        const $registerBtn = $('#registerBtn');

        // Validate password match
        if (password !== confirmPassword) {
            $message
                .removeClass('hidden bg-green-100 text-green-700')
                .addClass('bg-red-100 text-red-700')
                .text('Passwords do not match!');
            return;
        }

        // Validate password length
        if (password.length < 2) {
            $message
                .removeClass('hidden bg-green-100 text-green-700')
                .addClass('bg-red-100 text-red-700')
                .text('Password must be at least 6 characters long!');
            return;
        }

        // Validate terms
        if (!terms) {
            $message
                .removeClass('hidden bg-green-100 text-green-700')
                .addClass('bg-red-100 text-red-700')
                .text('Please agree to the terms and conditions!');
            return;
        }

        // Create FormData object
        const formData = new FormData();
        formData.append('name', name);
        formData.append('email', email);
        formData.append('password', password);

        // Append image if selected
        const imageFile = $('#profile_image')[0].files[0];
        if (imageFile) {
            formData.append('profile_image', imageFile);
        }

        // Disable button and show loading state
        $registerBtn.prop('disabled', true).text('Creating Account...');
        $message.removeClass('bg-red-100 text-red-700 bg-green-100 text-green-700').addClass(
            'hidden');

        $.ajax({
            url: '/register',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $message
                        .removeClass('hidden bg-red-100 text-red-700')
                        .addClass('bg-green-100 text-green-700')
                        .text(response.message);

                    // Reset form
                    $('#registerForm')[0].reset();
                    $('#imagePreview').addClass('hidden');
                    $('#placeholderIcon').removeClass('hidden');

                    // Redirect after 2 seconds
                    setTimeout(function() {
                        window.location.href = response.redirect ||
                            'login.html';
                    }, 2000);
                } else {
                    $message
                        .removeClass('hidden bg-green-100 text-green-700')
                        .addClass('bg-red-100 text-red-700')
                        .text(response.message);
                    $registerBtn.prop('disabled', false).text('Create Account');
                }
            },
            error: function(xhr, status, error) {
                $message
                    .removeClass('hidden bg-green-100 text-green-700')
                    .addClass('bg-red-100 text-red-700')
                    .text('An error occurred. Please try again.');
                $registerBtn.prop('disabled', false).text('Create Account');
            }
        });
    });
});
</script>