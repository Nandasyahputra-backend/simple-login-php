<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Register Page</title>
</head>
<body>

<!-- Alert -->
<?php
require_once __DIR__. '/../components/red_alert.php';
require_once __DIR__. '/../components/green_alert.php';
require_once __DIR__. '/../process/register.php';

// session_start();

// alert fail
red_alert('fail');
// end alert fail

// alert success
green_alert('success');
// end alert success
?>

<!-- End Alert -->
<!-- CTA -->
<section class="bg-gray-50 dark:bg-gray-900">
        <div class="p-8 md:p-12 lg:px-16 lg:py-24">
            <div class="mx-auto max-w-lg text-center">
            <h2 class="text-2xl font-bold text-gray-900 md:text-3xl dark:text-white">
                Register Now
            </h2>
            </div>

        <div class="mx-auto mt-8 max-w-xl">
        <form action="../process/register.php" method="post" class="sm:flex sm:gap-4 flex-col">
            <label for="Username">
                <span class="text-lg font-semibold text-white"> Username </span>

                <input type="text" id="username" name="username" class="mt-2 w-150 h-10 border-2 border-white focus:ring-2 focus:ring-blue-300 sm:text-lg text-white">
            </label>

            <label for="password">
                <span class="text-lg font-semibold text-white"> Password </span>

                <input type="password" id="password" name="password" class="mt-2 h-10 w-150 border-2 border-white focus:ring-2 focus:ring-blue-300 sm:text-lg text-white">
            </label>

            <a href="login.php" class="text-blue-400 text-lg underline">Login Here</a>

            <button type="submit" name="register" class="w-150 h-15 border-2 border-black bg-white px-5 py-3 font-semibold text-black hover:bg-blue-300 focus:ring-2 focus:ring-blue-300 focus:outline-0" href="#">
            Register
            </button>
        </form>
        </div>
    </div>
</section>
 <!-- END CTA -->
</body>
</html>