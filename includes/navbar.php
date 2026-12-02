<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>/index.php">
            <i class="bi bi-heart-fill me-1"></i> FoodShare
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/receiver/available_food.php">Available Food</a>
                </li>

                <?php if (isset($_SESSION["user_role"])): ?>
                    <?php if ($_SESSION["user_role"] === "donor"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/donor/add_donation.php">Add Donation</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/donor/my_donations.php">My Donations</a>
                        </li>
                    <?php elseif ($_SESSION["user_role"] === "receiver"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/receiver/my_requests.php">My Requests</a>
                        </li>
                    <?php elseif ($_SESSION["user_role"] === "admin"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/users.php">Users</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/donations.php">Donations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/requests.php">Requests</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION["user_id"])): ?>
                    <?php
                    $dashboard_url = BASE_URL . "/index.php";
                    if ($_SESSION["user_role"] === "admin") {
                        $dashboard_url = BASE_URL . "/admin/dashboard.php";
                    } elseif ($_SESSION["user_role"] === "donor") {
                        $dashboard_url = BASE_URL . "/donor/dashboard.php";
                    } elseif ($_SESSION["user_role"] === "receiver") {
                        $dashboard_url = BASE_URL . "/receiver/dashboard.php";
                    }
                    ?>
                    <span class="text-white small me-1">
                        <i class="bi bi-person-circle me-1"></i>
                        <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
                        (<?php echo htmlspecialchars(ucfirst($_SESSION["user_role"])); ?>)
                    </span>
                    <a href="<?php echo $dashboard_url; ?>" class="btn btn-light text-success btn-sm fw-semibold">Dashboard</a>
                    <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-outline-light btn-sm px-3">Login</a>
                    <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-light text-success fw-semibold btn-sm px-3">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main>
