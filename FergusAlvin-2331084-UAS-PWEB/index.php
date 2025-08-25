<?php
// DB Connect
$mysqli = new mysqli("localhost", "root", "", "crud_customer");

// Handle Add
if (isset($_POST['add_customer'])) {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $age    = $_POST['age'];
    $city   = $_POST['city'];
    $gender = $_POST['gender'] ?? '';
    $hobbies = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : '';

    $stmt = $mysqli->prepare("INSERT INTO customers (name,email,age,city,gender,hobbies) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssisss", $name, $email, $age, $city, $gender, $hobbies);
    $stmt->execute();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $mysqli->query("DELETE FROM customers WHERE id=$id");
}

// Handle Search (Solusi Keamanan)
$sql = "SELECT * FROM customers WHERE 1=1";
$params = [];
$types = "";

if (isset($_GET['search'])) {
    if (!empty($_GET['name'])) {
        $sql .= " AND name LIKE ?";
        $params[] = '%' . $_GET['name'] . '%';
        $types .= "s";
    }
    if (!empty($_GET['city'])) {
        $sql .= " AND city LIKE ?";
        $params[] = '%' . $_GET['city'] . '%';
        $types .= "s";
    }
}

// Tambahkan LIMIT 1 untuk hanya mengambil satu baris
$sql .= " ORDER BY id DESC LIMIT 1";

$stmt = $mysqli->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$customers = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --light-bg-gradient: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            --light-card-bg: #ffffff;
            --light-text: #2c3e50;
            --light-table-header: #ecf0f1;
            
            --dark-bg-gradient: linear-gradient(135deg, #1f1c2c, #000000);
            --dark-card-bg: #2c2c2c;
            --dark-text: #e0e0e0;
            --dark-table-header: #34495e;
            --dark-border: #444;
            
            --primary-color: #3498db;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light-bg-gradient);
            color: var(--light-text);
            transition: background 0.3s, color 0.3s;
        }

        body.dark-mode {
            background: var(--dark-bg-gradient);
            color: var(--dark-text);
        }

        .card {
            background-color: var(--light-card-bg);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s, box-shadow 0.3s;
        }
        
        .dark-mode .card {
            background-color: var(--dark-card-bg);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .card-title {
            font-weight: 600;
        }

        .form-control, .btn, .table {
            font-size: 14px;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            transition: border-color 0.3s;
        }

        .dark-mode .form-control {
            background-color: #383838;
            color: var(--dark-text);
            border-color: var(--dark-border);
        }
        
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
            border-color: var(--primary-color);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-success { background-color: var(--success-color); border-color: var(--success-color); }
        .btn-danger { background-color: var(--danger-color); border-color: var(--danger-color); }
        
        .btn-primary:hover, .btn-success:hover, .btn-danger:hover {
            filter: brightness(90%);
        }

        .table th, .table td {
            padding: 12px;
        }
        
        .table thead th {
            background-color: var(--light-table-header);
            border-bottom: none;
        }
        
        .dark-mode .table thead th {
            background-color: var(--dark-table-header);
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.03);
        }

        .dark-mode .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, 0.03);
        }

        .dark-mode .table, .dark-mode .table th, .dark-mode .table td {
            color: var(--dark-text);
            border-color: var(--dark-border);
        }
    </style>
</head>
<body class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Customer</h2>
        <button class="btn btn-primary" onclick="toggleTheme()">☀️/🌙</button>
    </div>
    <div class="row g-4">
        <div class="col-12 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Add Customer</h5>
                    <form method="post">
                        <div class="mb-3"><input name="name" class="form-control" placeholder="Name" required></div>
                        <div class="mb-3"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
                        <div class="mb-3"><input name="age" type="number" class="form-control" placeholder="Age"></div>
                        <div class="mb-3"><input name="city" class="form-control" placeholder="City"></div>
                        <div class="mb-3">
                            <label class="form-label d-block">Gender:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Male" id="genderMale">
                                <label class="form-check-label" for="genderMale">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="Female" id="genderFemale">
                                <label class="form-check-label" for="genderFemale">Female</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Hobbies:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="hobbies[]" value="Reading" id="hobbyReading">
                                <label class="form-check-label" for="hobbyReading">Reading</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="hobbies[]" value="Gaming" id="hobbyGaming">
                                <label class="form-check-label" for="hobbyGaming">Gaming</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="hobbies[]" value="Sports" id="hobbySports">
                                <label class="form-check-label" for="hobbySports">Sports</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="hobbies[]" value="Hiking" id="hobbyHiking">
                                <label class="form-check-label" for="hobbyHiking">Hiking</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="hobbies[]" value="Coding" id="hobbyCoding">
                                <label class="form-check-label" for="hobbyCoding">Coding</label>
                            </div>
                        </div>
                        <button type="submit" name="add_customer" class="btn btn-primary w-100">Add</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Search Customers</h5>
                    <form method="get">
                        <div class="mb-3"><input name="name" class="form-control" placeholder="Search by Name"></div>
                        <div class="mb-3"><input name="city" class="form-control" placeholder="Search by City"></div>
                        <div class="d-flex gap-2">
                            <button type="submit" name="search" class="btn btn-success w-50">Search</button>
                            <a href="index.php" class="btn btn-secondary w-50">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Customer List</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Age</th>
                                    <th>City</th>
                                    <th>Gender</th>
                                    <th>Hobbies</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($c = $customers->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($c['name']) ?></td>
                                        <td><?= htmlspecialchars($c['email']) ?></td>
                                        <td><?= htmlspecialchars($c['age']) ?></td>
                                        <td><?= htmlspecialchars($c['city']) ?></td>
                                        <td><?= htmlspecialchars($c['gender']) ?></td>
                                        <td><?= htmlspecialchars($c['hobbies']) ?></td>
                                        <td>
                                            <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                                               onclick="return confirm('Delete this customer?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</body>
</html>