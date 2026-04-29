<?php
require_once '../config.php';

// Check if user is admin
if (!is_admin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle booking actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $booking_id = $_GET['id'];
    
    if ($action == 'confirm') {
        // Confirm booking
        $sql = "UPDATE bookings SET status = 'confirmed' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        
        if ($stmt->execute()) {
            $success = 'Pesanan berhasil dikonfirmasi!';
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    } elseif ($action == 'cancel') {
        // Cancel booking
        $sql = "UPDATE bookings SET status = 'cancelled' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        
        if ($stmt->execute()) {
            // Update car status back to available
            $sql = "UPDATE cars c 
                    JOIN bookings b ON b.car_id = c.id 
                    SET c.status = 'available' 
                    WHERE b.id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            
            $success = 'Pesanan berhasil dibatalkan!';
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    } elseif ($action == 'complete') {
        // Complete booking
        $sql = "UPDATE bookings SET status = 'completed' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        
        if ($stmt->execute()) {
            // Update car status back to available
            $sql = "UPDATE cars c 
                    JOIN bookings b ON b.car_id = c.id 
                    SET c.status = 'available' 
                    WHERE b.id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            
            $success = 'Pesanan berhasil diselesaikan!';
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
    
    header("Location: bookings.php?success=" . urlencode($success) . "&error=" . urlencode($error));
    exit();
}

// Display messages
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Build query based on filter
$sql = "SELECT b.*, u.full_name, u.phone, c.brand, c.model, c.license_plate 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        JOIN cars c ON b.car_id = c.id";

if (!empty($status_filter)) {
    $sql .= " WHERE b.status = ?";
}

$sql .= " ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
if (!empty($status_filter)) {
    $stmt->bind_param("s", $status_filter);
}
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);

// Get booking counts for filters
$pending_count = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch_assoc()['count'];
$confirmed_count = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")->fetch_assoc()['count'];
$completed_count = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'completed'")->fetch_assoc()['count'];
$cancelled_count = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'cancelled'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin <?php echo SITE_NAME; ?></title>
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
                            <a class="nav-link" href="cars.php">
                                <i class="fas fa-car me-2"></i>Kelola Mobil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="bookings.php">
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
                    <h1 class="h2">Kelola Pesanan</h1>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Status Filter -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6>Filter berdasarkan status:</h6>
                                <div class="btn-group" role="group">
                                    <a href="bookings.php" class="btn <?php echo empty($status_filter) ? 'btn-primary' : 'btn-outline-primary'; ?>">
                                        Semua
                                    </a>
                                    <a href="bookings.php?status=pending" class="btn <?php echo $status_filter == 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">
                                        Menunggu (<?php echo $pending_count; ?>)
                                    </a>
                                    <a href="bookings.php?status=confirmed" class="btn <?php echo $status_filter == 'confirmed' ? 'btn-success' : 'btn-outline-success'; ?>">
                                        Dikonfirmasi (<?php echo $confirmed_count; ?>)
                                    </a>
                                    <a href="bookings.php?status=completed" class="btn <?php echo $status_filter == 'completed' ? 'btn-info' : 'btn-outline-info'; ?>">
                                        Selesai (<?php echo $completed_count; ?>)
                                    </a>
                                    <a href="bookings.php?status=cancelled" class="btn <?php echo $status_filter == 'cancelled' ? 'btn-danger' : 'btn-outline-danger'; ?>">
                                        Dibatalkan (<?php echo $cancelled_count; ?>)
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bookings Table -->
                <div class="card shadow">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Pelanggan</th>
                                        <th>Mobil</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($bookings)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada pesanan</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($bookings as $booking): ?>
                                            <tr>
                                                <td>
                                                    <strong>#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></strong>
                                                    <br><small><?php echo date('d/m/Y H:i', strtotime($booking['booking_date'])); ?></small>
                                                </td>
                                                <td>
                                                    <strong><?php echo $booking['full_name']; ?></strong>
                                                    <br><small><?php echo $booking['phone']; ?></small>
                                                </td>
                                                <td>
                                                    <strong><?php echo $booking['brand'] . ' ' . $booking['model']; ?></strong>
                                                    <br><small><?php echo $booking['license_plate']; ?></small>
                                                </td>
                                                <td>
                                                    <?php echo date('d/m/Y', strtotime($booking['start_date'])); ?>
                                                    <br>s/d<br>
                                                    <?php echo date('d/m/Y', strtotime($booking['end_date'])); ?>
                                                </td>
                                                <td class="fw-bold"><?php echo format_currency($booking['total_amount']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $booking['status'] == 'pending' ? 'warning' : 
                                                             ($booking['status'] == 'confirmed' ? 'success' : 
                                                             ($booking['status'] == 'cancelled' ? 'danger' : 'info')); 
                                                    ?>">
                                                        <?php 
                                                        echo $booking['status'] == 'pending' ? 'Menunggu' : 
                                                             ($booking['status'] == 'confirmed' ? 'Dikonfirmasi' : 
                                                             ($booking['status'] == 'cancelled' ? 'Dibatalkan' : 'Selesai')); 
                                                        ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group-vertical btn-group-sm">
                                                        <?php if ($booking['status'] == 'pending'): ?>
                                                            <a href="?action=confirm&id=<?php echo $booking['id']; ?>" 
                                                               class="btn btn-success" 
                                                               onclick="return confirm('Konfirmasi pesanan ini?')">
                                                                <i class="fas fa-check"></i> Konfirmasi
                                                            </a>
                                                            <a href="?action=cancel&id=<?php echo $booking['id']; ?>" 
                                                               class="btn btn-danger" 
                                                               onclick="return confirm('Batalkan pesanan ini?')">
                                                                <i class="fas fa-times"></i> Batalkan
                                                            </a>
                                                        <?php elseif ($booking['status'] == 'confirmed'): ?>
                                                            <a href="?action=complete&id=<?php echo $booking['id']; ?>" 
                                                               class="btn btn-info" 
                                                               onclick="return confirm('Tandai pesanan ini sebagai selesai?')">
                                                                <i class="fas fa-check-double"></i> Selesai
                                                            </a>
                                                            <a href="?action=cancel&id=<?php echo $booking['id']; ?>" 
                                                               class="btn btn-danger" 
                                                               onclick="return confirm('Batalkan pesanan ini?')">
                                                                <i class="fas fa-times"></i> Batalkan
                                                            </a>
                                                        <?php else: ?>
                                                            <button class="btn btn-secondary" disabled>
                                                                <i class="fas fa-check"></i> Selesai
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
