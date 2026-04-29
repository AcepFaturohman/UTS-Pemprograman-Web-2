<?php
require_once 'config.php';

// Get available cars
$sql = "SELECT * FROM cars WHERE status = 'available' ORDER BY brand, model";
$result = $conn->query($sql);
$cars = $result->fetch_all(MYSQLI_ASSOC);

// Handle car search
$search = '';
if (isset($_GET['search'])) {
    $search = clean_input($_GET['search']);
    $sql = "SELECT * FROM cars WHERE status = 'available' AND 
            (brand LIKE '%$search%' OR model LIKE '%$search%') ORDER BY brand, model";
    $result = $conn->query($sql);
    $cars = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Rental Mobil Terpercaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-car me-2"></i><?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cars">Mobil</a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <?php if (is_admin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin/dashboard.php">Admin</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="my_bookings.php">Pesanan Saya</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="display-4 fw-bold text-white mb-4">Sewa Mobil Mudah dan Terpercaya</h1>
                        <p class="text-white mb-4">Temukan mobil impian Anda untuk perjalanan bisnis atau liburan. Harga terjangkau, layanan terbaik.</p>
                        <div class="d-flex gap-3">
                            <a href="#cars" class="btn btn-light btn-lg">Lihat Mobil</a>
                            <?php if (!is_logged_in()): ?>
                                <a href="register.php" class="btn btn-outline-light btn-lg">Daftar Sekarang</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                        </div>
                        <h4>Aman & Terpercaya</h4>
                        <p class="text-muted">Semua mobil terjamin keamanan dan kualitasnya</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-dollar-sign fa-3x text-success mb-3"></i>
                        </div>
                        <h4>Harga Terjangkau</h4>
                        <p class="text-muted">Tarif sewa mobil yang kompetitif dan transparan</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="feature-icon">
                            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        </div>
                        <h4>Proses Cepat</h4>
                        <p class="text-muted">Pemesanan mudah dan proses cepat tanpa ribet</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cars Section -->
    <section id="cars" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Mobil Tersedia</h2>
                <p class="text-muted">Pilih mobil yang sesuai dengan kebutuhan Anda</p>
            </div>

            <!-- Search Bar -->
            <div class="row justify-content-center mb-4">
                <div class="col-md-6">
                    <form method="GET" class="d-flex">
                        <input type="text" class="form-control me-2" name="search" 
                               placeholder="Cari mobil..." value="<?php echo $search; ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Cars Grid -->
            <div class="row g-4">
                <?php if (empty($cars)): ?>
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-car fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Tidak ada mobil yang ditemukan</h4>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($cars as $car): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card car-card h-100">
                                <div class="car-image">
                                    <img src="assets/images/cars/<?php echo $car['image'] ?: 'default.jpg'; ?>" 
                                         class="card-img-top" alt="<?php echo $car['brand'] . ' ' . $car['model']; ?>">
                                    <div class="car-status">
                                        <span class="badge bg-success">Tersedia</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $car['brand'] . ' ' . $car['model']; ?></h5>
                                    <p class="text-muted small"><?php echo $car['year']; ?> • <?php echo $car['license_plate']; ?></p>
                                    <p class="card-text"><?php echo substr($car['description'], 0, 80) . '...'; ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-primary fw-bold"><?php echo format_currency($car['daily_rate']); ?></span>
                                            <span class="text-muted">/hari</span>
                                        </div>
                                        <?php if (is_logged_in()): ?>
                                            <a href="book_car.php?id=<?php echo $car['id']; ?>" class="btn btn-primary btn-sm">
                                                Sewa
                                            </a>
                                        <?php else: ?>
                                            <a href="login.php" class="btn btn-primary btn-sm">
                                                Login untuk Sewa
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>Sewa mobil terpercaya dengan layanan terbaik</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
