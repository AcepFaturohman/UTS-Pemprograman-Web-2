<?php
require_once '../config.php';

// Check if user is admin
if (!is_admin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle car actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'delete' && isset($_GET['id'])) {
        $car_id = $_GET['id'];
        
        // Check if car has bookings
        $sql = "SELECT COUNT(*) as count FROM bookings WHERE car_id = ? AND status IN ('pending', 'confirmed')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $car_id);
        $stmt->execute();
        $count = $stmt->get_result()->fetch_assoc()['count'];
        
        if ($count > 0) {
            $error = 'Mobil tidak dapat dihapus karena memiliki pesanan aktif!';
        } else {
            $sql = "DELETE FROM cars WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $car_id);
            
            if ($stmt->execute()) {
                $success = 'Mobil berhasil dihapus!';
            } else {
                $error = 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
        header("Location: cars.php?success=" . urlencode($success) . "&error=" . urlencode($error));
        exit();
    }
}

// Handle form submission for add/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = clean_input($_POST['brand']);
    $model = clean_input($_POST['model']);
    $year = $_POST['year'];
    $license_plate = clean_input($_POST['license_plate']);
    $daily_rate = $_POST['daily_rate'];
    $description = clean_input($_POST['description']);
    $status = $_POST['status'];
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Edit existing car
        $car_id = $_POST['id'];
        $sql = "UPDATE cars SET brand = ?, model = ?, year = ?, license_plate = ?, 
                daily_rate = ?, description = ?, status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiidssi", $brand, $model, $year, $license_plate, $daily_rate, $description, $status, $car_id);
        
        if ($stmt->execute()) {
            $success = 'Mobil berhasil diperbarui!';
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    } else {
        // Add new car
        $sql = "INSERT INTO cars (brand, model, year, license_plate, daily_rate, description, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiidss", $brand, $model, $year, $license_plate, $daily_rate, $description, $status);
        
        if ($stmt->execute()) {
            $success = 'Mobil berhasil ditambahkan!';
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
    
    header("Location: cars.php?success=" . urlencode($success) . "&error=" . urlencode($error));
    exit();
}

// Display messages
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}

// Get all cars
$sql = "SELECT * FROM cars ORDER BY brand, model";
$result = $conn->query($sql);
$cars = $result->fetch_all(MYSQLI_ASSOC);

// Get car data for editing
$editing_car = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing_car = get_car_by_id($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mobil - Admin <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>Admin Panel
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i><?php echo $_SESSION['full_name']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-home me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="cars.php">
                                <i class="fas fa-car me-2"></i>Kelola Mobil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="bookings.php">
                                <i class="fas fa-calendar me-2"></i>Kelola Pesanan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="fas fa-users me-2"></i>Kelola Pengguna
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Kelola Mobil</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#carModal">
                        <i class="fas fa-plus me-2"></i>Tambah Mobil
                    </button>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Cars Table -->
                <div class="card shadow">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Mobil</th>
                                        <th>Tahun</th>
                                        <th>Plat Nomor</th>
                                        <th>Harga/Hari</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($cars)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada mobil</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($cars as $car): ?>
                                            <tr>
                                                <td><?php echo $car['id']; ?></td>
                                                <td>
                                                    <strong><?php echo $car['brand'] . ' ' . $car['model']; ?></strong>
                                                    <?php if ($car['description']): ?>
                                                        <br><small class="text-muted"><?php echo substr($car['description'], 0, 50); ?>...</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $car['year']; ?></td>
                                                <td><?php echo $car['license_plate']; ?></td>
                                                <td><?php echo format_currency($car['daily_rate']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $car['status'] == 'available' ? 'success' : 
                                                             ($car['status'] == 'rented' ? 'warning' : 'danger'); 
                                                    ?>">
                                                        <?php 
                                                        echo $car['status'] == 'available' ? 'Tersedia' : 
                                                             ($car['status'] == 'rented' ? 'Disewa' : 'Maintenance'); 
                                                        ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="?edit=<?php echo $car['id']; ?>" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?action=delete&id=<?php echo $car['id']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Car Modal -->
    <div class="modal fade" id="carModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo $editing_car ? 'Edit Mobil' : 'Tambah Mobil Baru'; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?php echo $editing_car ? $editing_car['id'] : ''; ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label">Merek</label>
                                <input type="text" class="form-control" id="brand" name="brand" 
                                       value="<?php echo $editing_car ? $editing_car['brand'] : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="model" class="form-label">Model</label>
                                <input type="text" class="form-control" id="model" name="model" 
                                       value="<?php echo $editing_car ? $editing_car['model'] : ''; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="year" class="form-label">Tahun</label>
                                <input type="number" class="form-control" id="year" name="year" 
                                       value="<?php echo $editing_car ? $editing_car['year'] : date('Y'); ?>" 
                                       min="2000" max="<?php echo date('Y') + 1; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="license_plate" class="form-label">Plat Nomor</label>
                                <input type="text" class="form-control" id="license_plate" name="license_plate" 
                                       value="<?php echo $editing_car ? $editing_car['license_plate'] : ''; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="daily_rate" class="form-label">Harga/Hari</label>
                                <input type="number" class="form-control" id="daily_rate" name="daily_rate" 
                                       value="<?php echo $editing_car ? $editing_car['daily_rate'] : ''; ?>" 
                                       min="0" step="10000" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo $editing_car ? $editing_car['description'] : ''; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="available" <?php echo $editing_car && $editing_car['status'] == 'available' ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="rented" <?php echo $editing_car && $editing_car['status'] == 'rented' ? 'selected' : ''; ?>>Disewa</option>
                                <option value="maintenance" <?php echo $editing_car && $editing_car['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editing_car ? 'Update' : 'Simpan'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Auto-open modal for editing -->
    <?php if ($editing_car): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var myModal = new bootstrap.Modal(document.getElementById('carModal'));
                myModal.show();
            });
        </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
