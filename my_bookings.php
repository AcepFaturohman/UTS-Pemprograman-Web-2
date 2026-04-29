<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Get user bookings
$sql = "SELECT b.*, c.brand, c.model, c.year, c.image 
        FROM bookings b 
        JOIN cars c ON b.car_id = c.id 
        WHERE b.user_id = ? 
        ORDER BY b.booking_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);

// Handle booking cancellation
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $booking_id = $_GET['cancel'];
    
    // Check if booking belongs to user and is pending
    $sql = "SELECT b.*, c.id as car_id FROM bookings b 
            JOIN cars c ON b.car_id = c.id 
            WHERE b.id = ? AND b.user_id = ? AND b.status = 'pending'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    
    if ($booking) {
        // Update booking status
        $sql = "UPDATE bookings SET status = 'cancelled' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        
        // Update car status back to available
        $sql = "UPDATE cars SET status = 'available' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $booking['car_id']);
        $stmt->execute();
        
        $_SESSION['success'] = 'Pesanan berhasil dibatalkan!';
    }
    
    redirect('my_bookings.php');
}

// Display success message
$success = '';
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - <?php echo SITE_NAME; ?></title>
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
                        <a class="nav-link active" href="my_bookings.php">Pesanan Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Pesanan Saya</h2>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Sewa Mobil Lagi
            </a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (empty($bookings)): ?>
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Anda belum memiliki pesanan</h4>
                <p class="text-muted">Mulai sewa mobil sekarang juga!</p>
                <a href="index.php" class="btn btn-primary mt-3">Lihat Mobil</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($bookings as $booking): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card booking-card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="assets/images/cars/<?php echo $booking['image'] ?: 'default.jpg'; ?>" 
                                             class="img-fluid rounded" alt="<?php echo $booking['brand'] . ' ' . $booking['model']; ?>">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5><?php echo $booking['brand'] . ' ' . $booking['model']; ?></h5>
                                            <span class="badge bg-<?php 
                                                echo $booking['status'] == 'pending' ? 'warning' : 
                                                     ($booking['status'] == 'confirmed' ? 'success' : 
                                                     ($booking['status'] == 'cancelled' ? 'danger' : 'secondary')); 
                                            ?>">
                                                <?php 
                                                echo $booking['status'] == 'pending' ? 'Menunggu Konfirmasi' : 
                                                     ($booking['status'] == 'confirmed' ? 'Dikonfirmasi' : 
                                                     ($booking['status'] == 'cancelled' ? 'Dibatalkan' : 'Selesai')); 
                                                ?>
                                            </span>
                                        </div>
                                        
                                        <div class="booking-details">
                                            <p class="mb-1"><strong>Kode Booking:</strong> #<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></p>
                                            <p class="mb-1"><strong>Tanggal Mulai:</strong> <?php echo date('d/m/Y', strtotime($booking['start_date'])); ?></p>
                                            <p class="mb-1"><strong>Tanggal Selesai:</strong> <?php echo date('d/m/Y', strtotime($booking['end_date'])); ?></p>
                                            <p class="mb-1"><strong>Total Biaya:</strong> <span class="text-primary fw-bold"><?php echo format_currency($booking['total_amount']); ?></span></p>
                                            <p class="mb-0"><strong>Tanggal Pesan:</strong> <?php echo date('d/m/Y H:i', strtotime($booking['booking_date'])); ?></p>
                                        </div>
                                        
                                        <?php if ($booking['status'] == 'pending'): ?>
                                            <div class="mt-3">
                                                <a href="?cancel=<?php echo $booking['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                                    <i class="fas fa-times me-1"></i>Batalkan
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
