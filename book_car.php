<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Get car ID from URL
$car_id = $_GET['id'];
if (!$car_id) {
    redirect('index.php');
}

$car = get_car_by_id($car_id);
if (!$car || $car['status'] != 'available') {
    $_SESSION['error'] = 'Mobil tidak tersedia!';
    redirect('index.php');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    
    // Validation
    if (empty($start_date) || empty($end_date)) {
        $error = 'Semua field wajib diisi!';
    } elseif ($start_date >= $end_date) {
        $error = 'Tanggal selesai harus setelah tanggal mulai!';
    } elseif ($start_date < date('Y-m-d')) {
        $error = 'Tanggal mulai tidak boleh di masa lalu!';
    } else {
        // Calculate total days and amount
        $start = new DateTime($start_date);
        $end = new DateTime($end_date);
        $days = $start->diff($end)->days + 1;
        $total_amount = $days * $car['daily_rate'];
        
        // Check if car is available for the selected dates
        $sql = "SELECT COUNT(*) as count FROM bookings 
                WHERE car_id = ? AND status IN ('pending', 'confirmed') 
                AND ((start_date <= ? AND end_date >= ?) 
                OR (start_date <= ? AND end_date >= ?)
                OR (start_date >= ? AND end_date <= ?))";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssss", $car_id, $start_date, $start_date, $end_date, $end_date, $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        $count = $result->fetch_assoc()['count'];
        
        if ($count > 0) {
            $error = 'Mobil sudah dipesan untuk tanggal tersebut!';
        } else {
            // Create booking
            $sql = "INSERT INTO bookings (user_id, car_id, start_date, end_date, total_amount) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iissd", $_SESSION['user_id'], $car_id, $start_date, $end_date, $total_amount);
            
            if ($stmt->execute()) {
                $booking_id = $conn->insert_id;
                $success = 'Pemesanan berhasil! Kode booking: #' . str_pad($booking_id, 6, '0', STR_PAD_LEFT);
                
                // Update car status
                $sql = "UPDATE cars SET status = 'rented' WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $car_id);
                $stmt->execute();
                
                // Redirect to booking details after 3 seconds
                header("refresh:3; url=my_bookings.php");
            } else {
                $error = 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Mobil - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-car me-2"></i><?php echo SITE_NAME; ?>
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_bookings.php">Pesanan Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h2 class="mb-4">Form Pemesanan Mobil</h2>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo $success; ?>
                                <br><small>Anda akan dialihkan ke halaman pesanan...</small>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if (!$success): ?>
                            <!-- Car Details -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <img src="assets/images/cars/<?php echo $car['image'] ?: 'default.jpg'; ?>" 
                                         class="img-fluid rounded" alt="<?php echo $car['brand'] . ' ' . $car['model']; ?>">
                                </div>
                                <div class="col-md-8">
                                    <h4><?php echo $car['brand'] . ' ' . $car['model']; ?></h4>
                                    <p class="text-muted"><?php echo $car['description']; ?></p>
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted">Tahun</small>
                                            <p><?php echo $car['year']; ?></p>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Plat Nomor</small>
                                            <p><?php echo $car['license_plate']; ?></p>
                                        </div>
                                        <div class="col-12">
                                            <small class="text-muted">Harga Sewa</small>
                                            <p class="text-primary fw-bold"><?php echo format_currency($car['daily_rate']); ?>/hari</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Booking Form -->
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                                        <input type="date" class="form-control" id="start_date" name="start_date" 
                                               min="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="end_date" class="form-label">Tanggal Selesai</label>
                                        <input type="date" class="form-control" id="end_date" name="end_date" 
                                               min="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Total harga akan dihitung otomatis berdasarkan jumlah hari sewa.
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Konfirmasi Pemesanan</button>
                                    <a href="index.php" class="btn btn-secondary">Batal</a>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum end date based on start date
        document.getElementById('start_date').addEventListener('change', function() {
            document.getElementById('end_date').min = this.value;
        });
    </script>
</body>
</html>
