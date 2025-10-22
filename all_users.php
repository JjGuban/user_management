<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['user']['is_admin'] == 0) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(135deg, #007bff 0%, #6f42c1 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 40px 30px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 950px;
        }

        h3 {
            font-weight: 700;
            color: #343a40;
            text-align: center;
            margin-bottom: 25px;
        }

        #search {
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
        }

        .btn-success,
        .btn-primary,
        .btn-danger {
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-success:hover,
        .btn-primary:hover,
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        table {
            border-radius: 12px;
            overflow: hidden;
            background: white;
        }

        thead {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: white;
        }

        tbody tr:hover {
            background-color: #f3f6ff;
            transition: background-color 0.3s ease;
        }

        .btn-danger.mt-3 {
            float: right;
        }

        /* Modal design */
        .modal-content {
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .modal-header {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .form-control:focus {
            border-color: #6610f2;
            box-shadow: 0 0 0 0.2rem rgba(102, 16, 242, 0.25);
        }

        .admin-box {
            border: 2px dashed #6610f2;
            border-radius: 10px;
            padding: 10px 15px;
            background: rgba(102, 16, 242, 0.05);
            transition: all 0.3s ease;
        }

        .admin-box:hover {
            background: rgba(102, 16, 242, 0.15);
        }

        .form-check-label {
            font-weight: 500;
            color: #343a40;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }

            table {
                font-size: 14px;
            }

            .row .col-md-6 {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h3>👥 All Users</h3>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <input type="text" id="search" class="form-control w-50" placeholder="🔍 Search users...">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">➕ Add User</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Admin</th>
                        <th>Date Added</th>
                    </tr>
                </thead>
                <tbody id="userTable"></tbody>
            </table>
        </div>

        <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add User</h5>
                </div>
                <div class="modal-body">
                    <form id="addForm">
                        <input class="form-control mb-3" name="username" placeholder="Username" required>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input class="form-control" name="firstname" placeholder="First Name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input class="form-control" name="lastname" placeholder="Last Name" required>
                            </div>
                        </div>

                        <input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

                        <div class="admin-box mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_admin" id="isAdmin">
                                <label class="form-check-label" for="isAdmin">Make this user an admin</label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" id="saveUser">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const userTable = document.getElementById('userTable');
        const search = document.getElementById('search');

        function loadUsers(query = '') {
            fetch('api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'get_users',
                        search: query
                    })
                })
                .then(r => r.json())
                .then(data => {
                    userTable.innerHTML = '';
                    if (data.success && Array.isArray(data.data)) {
                        data.data.forEach(u => {
                            userTable.innerHTML += `
                                <tr>
                                    <td>${u.user_id}</td>
                                    <td>${u.username}</td>
                                    <td>${u.firstname}</td>
                                    <td>${u.lastname}</td>
                                    <td>${u.is_admin == 1 ? '✅' : '❌'}</td>
                                    <td>${u.date_added}</td>
                                </tr>`;
                        });
                    } else {
                        userTable.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No users found</td></tr>';
                    }
                });
        }

        search.addEventListener('keyup', () => loadUsers(search.value));

        document.getElementById('saveUser').onclick = async () => {
            const form = document.getElementById('addForm');
            const formData = Object.fromEntries(new FormData(form).entries());
            formData.is_admin = document.getElementById('isAdmin').checked ? 1 : 0;

            if (!formData.username || !formData.firstname || !formData.lastname || !formData.password) {
                return Swal.fire('Missing fields', 'Please fill out all fields.', 'warning');
            }
            if (formData.password.length < 8) {
                return Swal.fire('Weak password', 'Password must be at least 8 characters long.', 'error');
            }

            const checkRes = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'check_username',
                    username: formData.username
                })
            });
            const checkData = await checkRes.json();

            if (checkData.exists) {
                return Swal.fire('Duplicate username', 'This username is already taken.', 'error');
            }

            const res = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'add_user',
                    user: formData
                })
            });
            const data = await res.json();

            if (data.success) {
                Swal.fire('Success', 'User added successfully!', 'success');
                loadUsers();
                form.reset();
                bootstrap.Modal.getInstance(document.getElementById('addModal')).hide();
            } else {
                Swal.fire('Error', data.message || 'Failed to add user.', 'error');
            }
        };

        loadUsers();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
