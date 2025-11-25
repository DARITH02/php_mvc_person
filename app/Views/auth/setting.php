<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    /* Animations */
    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shimmer {
        0% {
            background-position: -200% 0;
        }

        100% {
            background-position: 200% 0;
        }
    }

    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    /* .shimmer-btn {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #667eea 100%);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
    } */
    /* 
    .strength-meter {
        display: none;
    }

    .profile-glow {
        box-shadow: 0 0 40px rgba(102, 126, 234, 0.3);
    }

    .profile-glow:hover {
        box-shadow: 0 0 60px rgba(102, 126, 234, 0.5);
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    } */
    </style>
</head>

<body class="">
    <div
        class="container-initial relative bg-white bg-opacity-20 backdrop-blur-xl rounded-3xl p-8 shadow-2xl  w-full opacity-0 transform translate-y-10">


        <div class="relative z-10">

            <!-- Header -->
            <div class="text-center mb-8">
                <h1
                    class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                    Profile Settings</h1>
                <p class="text-gray-200 text-sm mt-1">Manage your account information</p>
            </div>

            <!-- Alerts -->
            <div id="successAlert"
                class="hidden mb-5 p-4 rounded-xl glass-effect border-l-4 border-green-500 text-green-800 font-semibold flex items-center gap-2">
                <span class="text-2xl">✔</span>
                <span id="successMessage"></span>
            </div>
            <div id="errorAlert"
                class="hidden mb-5 p-4 rounded-xl glass-effect border-l-4 border-red-500 text-red-800 font-semibold flex items-center gap-2">
                <span class="text-2xl">⚠</span>
                <span id="errorMessage"></span>
            </div>

            <!-- Profile Image -->
            <div class="text-center mb-8">
                <div class="relative inline-block group">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full blur-lg opacity-60 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <img id="profilePreview"
                        src="<?= $user['profile_image'] ? '/assets/profile/'.$user['profile_image'] : 'https://via.placeholder.com/150' ?>"
                        class="w-36 h-36 rounded-full border-4 border-white object-cover shadow-xl profile-glow transition-transform duration-300 group-hover:scale-105">
                    <div id="uploadOverlay"
                        class="absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity duration-300">
                        <div class="text-white text-center">
                            <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-xs font-semibold">Change Photo</span>
                        </div>
                    </div>
                </div>
                <input type="file" id="profileImage" name="profileImage" class="hidden" accept="image/*">
                <button type="button" id="uploadBtn"
                    class="mt-4 px-6 py-2 bg-white text-indigo-600 rounded-full font-semibold shadow hover:shadow-lg transition-all duration-300 border-2 border-indigo-100">Upload
                    Photo</button>
            </div>

            <!-- Form -->
            <form id="profileForm" enctype="multipart/form-data" class="space-y-6">

                <!-- Name -->
                <div class="form-group-initial opacity-0 transform translate-x-5">
                    <label class="block mb-2 font-semibold text-gray-200 text-sm">Full Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>"
                        placeholder="Enter your name"
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300">
                </div>

                <!-- Email -->
                <div class="form-group-initial opacity-0 transform translate-x-5">
                    <label class="block mb-2 font-semibold text-gray-200 text-sm">Email Address</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>"
                        placeholder="example@mail.com"
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300">
                </div>

                <!-- Divider -->
                <div class="flex items-center my-6">
                    <div class="flex-1 border-t border-gray-300"></div>
                    <span class="px-4 text-sm text-gray-300">Security</span>
                    <div class="flex-1 border-t border-gray-300"></div>
                </div>

                <!-- Password -->
                <div class="form-group-initial opacity-0 transform translate-x-5 relative">
                    <label class="block mb-2 font-semibold text-gray-200 text-sm">New Password (optional)</label>
                    <input id="password" type="password" name="password" placeholder="Enter new password"
                        class="w-full px-4 py-3 pr-12 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300">
                    <span
                        class="password-toggle absolute right-4 top-[45%] -translate-y-1/2 cursor-pointer text-xl text-gray-300">👁️</span>

                    <!-- Strength Meter -->
                    <div class="strength-meter mt-2">
                        <div class="flex justify-between text-xs text-gray-300 mb-1">
                            <span>Password Strength:</span>
                            <span id="strengthText"></span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-gray-200 overflow-hidden">
                            <div id="strengthMeter" class="h-2 rounded-full transition-all duration-300"></div>
                        </div>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group-initial opacity-0 transform translate-x-5 relative">
                    <label class="block mb-2 font-semibold text-gray-200 text-sm">Confirm Password</label>
                    <input id="confirmPassword" type="password" name="confirmPassword" placeholder="Confirm password"
                        class="w-full px-4 py-3 pr-12 rounded-xl border-2 border-gray-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300">
                    <span
                        class="password-toggle absolute right-4 top-[65%] -translate-y-1/2 cursor-pointer text-xl text-gray-300">👁️</span>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="bg-blue-700 w-full text-white py-3 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
                    <span class="relative z-10">Save Changes</span>
                </button>

            </form>
        </div>
    </div>

    <script>
    $(function() {
        // Animate container & form fields
        $(".container-initial").addClass("animate-fadeInUp");
        $(".form-group-initial").each((i, el) => setTimeout(() => $(el).addClass("animate-fadeInUp"), 150 * i));

        // Profile image upload preview
        $("#uploadBtn, #uploadOverlay").click(e => {
            e.preventDefault();
            $("#profileImage").click();
        });
        $("#profileImage").change(e => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = ev => $("#profilePreview").attr("src", ev.target.result);
                reader.readAsDataURL(file);
            }
        });

        // Password toggle
        $(".password-toggle").click(function() {
            const input = $(this).siblings("input");
            const type = input.attr("type") === "password" ? "text" : "password";
            input.attr("type", type);
            $(this).text(type === "password" ? "👁️" : "🙈");
        });

        // Password strength meter
        $("#password").on("input", function() {
            const pwd = $(this).val();
            const meter = $("#strengthMeter"),
                text = $("#strengthText"),
                container = $(".strength-meter");
            if (!pwd) return container.slideUp(200);
            container.slideDown(200);
            let strength = 0;
            if (pwd.length >= 8) strength++;
            if (/[a-z]/.test(pwd) && /[A-Z]/.test(pwd)) strength++;
            if (/\d/.test(pwd)) strength++;
            if (/[^a-zA-Z\d]/.test(pwd)) strength++;
            meter.removeClass("bg-red-500 bg-yellow-500 bg-green-500 w-1/4 w-1/2 w-3/4 w-full");
            let cls = "",
                sText = "";
            switch (strength) {
                case 0:
                case 1:
                    cls = "bg-red-500 w-1/4";
                    sText = "Weak";
                    break;
                case 2:
                    cls = "bg-yellow-500 w-1/2";
                    sText = "Fair";
                    break;
                case 3:
                    cls = "bg-green-500 w-3/4";
                    sText = "Good";
                    break;
                default:
                    cls = "bg-green-600 w-full";
                    sText = "Strong";
                    break;
            }
            meter.addClass(cls);
            text.text(sText);
        });

        // AJAX form submit
        $("#profileForm").submit(function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const $btn = $(this).find("button[type=submit]");
            const origText = $btn.html();

            $.ajax({
                url: "/setting",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                dataType: "json",
                beforeSend: () => {
                    $btn.prop("disabled", true).html(
                        '<span class="animate-spin">⏳ Saving...</span>');
                },
                success: function(res) {
                    $btn.prop("disabled", false).html(origText);

                    if (res.success) {
                        // Show success alert
                        $("#successMessage").text(res.message).parent().fadeIn(300).delay(
                            3000).fadeOut(300);

                        // Update profile image preview if changed
                        if (res.profile_image) {
                            $("#profilePreview").fadeOut(200, function() {
                                $(this).attr("src", "/assets/profile/" + res
                                    .profile_image).fadeIn(200);
                            });
                        }

                    } else {
                        // Show error alert
                        $("#errorMessage").text(res.message).parent().fadeIn(300).delay(
                            4000).fadeOut(300);
                    }

                    // Clear password fields & hide strength meter
                    $("#password, #confirmPassword").val("");
                    $(".strength-meter").slideUp(200);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", status, error);
                    $("#errorMessage").text("Server error! Please try again.").parent()
                        .fadeIn(300).delay(4000).fadeOut(300);
                    $btn.prop("disabled", false).html(origText);
                }
            });
        });

    });
    </script>

</body>

</html>