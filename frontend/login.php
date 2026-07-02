<?php
// login.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #1a1d23, #2c2f36);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        
        .glassmorphic {
            background: linear-gradient(90deg, #2c2f36 10%, #1a1d23 90%);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #2c2f36 10%, #1a1d23 90%);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            z-index: -1;
        }
        
        .gradient {
            background: linear-gradient(to bottom, #1a1d23, #2c2f36);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
    </style>
</head>
<body class="bg-gray-800 h-screen flex justify-center items-center">
    <div class="glassmorphic max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
        <h2 class="text-3xl font-bold text-slate-900 mb-4">Login</h2>
        <form id="login-form" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-slate-900">Username</label>
                <input type="text" id="username" name="username" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                <div id="username-error" class="text-red-500 hidden"></div>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-900">Password</label>
                <input type="password" id="password" name="password" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-slate-400 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="Password">
                <div id="password-error" class="text-red-500 hidden"></div>
            </div>
            <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-500 rounded-md hover:bg-indigo-600 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500">Login</button>
        </form>
        <p class="text-sm text-gray-500 mt-4">Don't have an account? <a href="register.php" class="text-indigo-500 hover:text-indigo-600">Register</a></p>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('username-error');
        const passwordError = document.getElementById('password-error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            usernameError.classList.remove('text-red-500');
            passwordError.classList.remove('text-red-500');
            usernameError.textContent = '';
            passwordError.textContent = '';

            const username = usernameInput.value.trim();
            const password = passwordInput.value.trim();

            if (username.length === 0) {
                usernameError.classList.add('text-red-500');
                usernameError.textContent = 'Username is required';
                return;
            }

            if (password.length === 0) {
                passwordError.classList.add('text-red-500');
                passwordError.textContent = 'Password is required';
                return;
            }

            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    if (data.error.username) {
                        usernameError.classList.add('text-red-500');
                        usernameError.textContent = data.error.username;
                    }
                    if (data.error.password) {
                        passwordError.classList.add('text-red-500');
                        passwordError.textContent = data.error.password;
                    }
                }
            } catch (error) {
                console.error(error);
                alert('Error logging in. Please try again later.');
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password input. It uses the Tailwind CSS CDN for styling and includes a beautiful glassmorphic layout with gradients. The form includes validation rules for username and password, and it uses the standard HTML input pattern validator to support Arabic and Latin characters. The code also includes AJAX JavaScript using the Fetch API to submit credentials to the backend and handle the response or error alerts dynamically. Finally, it provides a direct link to the register.php page.