
<?php
session_start();
require_once 'db.php';

// Protect dashboard from unauthorized users
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all reservations
$sql = "SELECT * FROM reservations ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

// Total reservations
$totalBookings = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Subhiksham</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav w-100 align-items-center justify-content-between">
                    <div class="d-flex flex-column flex-lg-row align-items-center">
                        <li class="nav-item"><a class="nav-link" href="#about">Our Story</a></li>
                        <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                    </div>

                    <a class="navbar-brand order-1 order-lg-2" href="index.html">
                        <div class="brand-logo">
                            <div class="logo-icon">
                                <svg width="50" height="30" viewBox="0 0 50 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M25 28V10M25 28L15 12M25 28L35 12M25 28L7 18M25 28L43 18M25 28L2 25M25 28L48 25"
                                        stroke="#C39D63" stroke-width="1.2" stroke-linecap="round" />
                                    <path d="M25 28L10 14M25 28L40 14M25 28L4 21M25 28L46 21" stroke="#C39D63"
                                        stroke-width="0.8" opacity="0.6" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="logo-text">
                                <span class="logo-year">20</span>
                                <span class="logo-name">SUBHIKSHAM <br>The Tiffin Club</span>
                                <span class="logo-year">26</span>
                            </div>
                        </div>
                    </a>

                <div class="d-flex align-items-center gap-3">
                    <span class="text-white">
                     Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <li class="nav-item">
                     <a href="logout.php" class="logout-btn">Logout</a>
                    </li>
                </div>
            </ul>
        </div>
    </div>
</nav><br><br><br>

<div class="container-fluid p-4">

    <h2 class="dashboard-title mb-4">Admin Dashboard</h2>

    <!-- Total Bookings -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="booking-card">
                <h5>Total Reservations</h5>

                <div class="booking-count">
                    <?php echo $totalBookings; ?>
                </div>

                <p class="text-muted mb-0">Customer table bookings</p>
            </div>
        </div>
    </div>

    <!-- Reservation Table -->
    <div class="table-container">

        <h4 class="mb-4">Customer Reservation Details</h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Guests</th>
                        <th>Reservation Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($totalBookings > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>

                            <td><?php echo htmlspecialchars($row['name']); ?></td>

                            <td><?php echo htmlspecialchars($row['email']); ?></td>

                            <td><?php echo htmlspecialchars($row['phone']); ?></td>

                            <td><?php echo htmlspecialchars($row['guests']); ?></td>

                            <td>
                                <?php echo date("d M Y", strtotime($row['date'])); ?>
                            </td>

                            <td>
                                <form action="update_status.php" method="POST">
                                  <input type="hidden" name="reservation_id" value="<?php echo $row['id']; ?>">
                                  <div class="form-check form-switch">
                                     <input class="form-check-input status-checkbox" type="checkbox" name="status"
                                     value="Attended" onchange="this.form.submit()" <?php echo ($row['status'] == 'Attended') ? 'checked' : ''; ?> >
                                      <label class="form-check-label">
                                        <?php echo ($row['status'] == 'Attended') ? 'Attended': 'Pending'; ?>
                                      </label>
                                    </div>
                                </form>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No reservations found.
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>

<?php mysqli_close($conn); ?>
