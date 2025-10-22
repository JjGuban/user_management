<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h3 {
            text-align: center;
            font-weight: 600;
            color: #0d6efd;
            margin-bottom: 25px;
        }

        label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
        }

        .btn-success {
            width: 100%;
            border-radius: 10px;
            padding: 10px;
            font-weight: 500;
        }

        .btn-success:hover {
            opacity: 0.9;
            transform: scale(1.02);
            transition: 0.2s ease-in-out;
        }

        .btn-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
        }

        .btn-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="register-box">
        <h3>Create an Account</h3>
        <form id="registerForm" method="POST" action="handleforms.php">
            <input type="hidden" name="action" value="register">

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="Username">
            </div>

            <div class="mb-3">
                <label>First Name</label>
                <input type="text" name="firstname" id="firstname" class="form-control" placeholder="First Name">
            </div>

            <div class="mb-3">
                <label>Last Name</label>
                <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Last Name">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" id="password" class="form-control"
                    placeholder="Password (min 8 chars)">
            </div>

            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" id="confirm_password" class="form-control" placeholder="Confirm Password">
            </div>

            <button type="submit" class="btn btn-success">Register</button>
            <a href="login.php" class="btn btn-link">Back to Login</a>
        </form>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const usernameInput = document.getElementById('username');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const username = usernameInput.value.trim();
            const firstname = document.getElementById('firstname').value.trim();
            const lastname = document.getElementById('lastname').value.trim();
            const password = document.getElementById('password').value.trim();
            const confirmPassword = document.getElementById('confirm_password').value.trim();

            if (!username || !firstname || !lastname || !password || !confirmPassword) {
                return Swal.fire({
                    icon: 'warning',
                    title: 'Missing fields',
                    text: 'Please fill in all fields.',
                });
            }

            if (password.length < 8) {
                return Swal.fire({
                    icon: 'error',
                    title: 'Weak password',
                    text: 'Password must be at least 8 characters long.',
                });
            }

            if (password !== confirmPassword) {
                return Swal.fire({
                    icon: 'error',
                    title: 'Password mismatch',
                    text: 'Password and Confirm Password do not match.',
                });
            }

            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'check_username',
                    username
                })
            });
            const data = await response.json();

            if (data.exists) {
                return Swal.fire({
                    icon: 'error',
                    title: 'Username taken',
                    text: 'That username is already in use. Please choose another one.',
                });
            }

            form.submit();
        });
    </script>
</body>

</html>
