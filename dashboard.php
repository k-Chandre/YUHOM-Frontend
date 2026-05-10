<?php
session_start();

// Security check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 1. Connect to the database
require_once 'includes/config.php';

// 2. Query: Count total registered admins specifically
$adminCountQuery = $conn->query("SELECT COUNT(id) AS total FROM users WHERE role = 'Admin'");
$adminCount = $adminCountQuery->fetch_assoc()['total'];

// Query: Count standard users specifically
$userCountQuery = $conn->query("SELECT COUNT(id) AS total FROM users WHERE role = 'User'");
$standardUserCount = $userCountQuery->fetch_assoc()['total'];

// 3. Query: Fetch the 5 most recent users added to the system
$recentUsersQuery = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC LIMIT 5");

// Include Layout Components
include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
    
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
        
        <div class="d-flex align-items-center">
            <img src="Resources/Yuhom.png" alt="YUHOM Logo" class="me-3" style="max-height: 45px; object-fit: contain;">
            <h1 class="h2 mb-0">Dashboard Overview</h1>
        </div>

        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-plus-lg me-1"></i> New Entry
            </button>
        </div>
        
    </div>
    
    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 mb-4 bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-white-50">Registered Admins</h6>
                    <h3 class="mb-0"><?= $adminCount ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 mb-4 bg-info text-white">
                <div class="card-body">
                    <h6 class="text-white-50">Registered Users</h6>
                    <h3 class="mb-0"><?= $standardUserCount ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 mb-4 bg-success text-white">
                <div class="card-body">
                    <h6 class="text-white-50">Government Projects</h6>
                    <h3 class="mb-0">3 <small class="fs-6 fw-light">(Demo)</small></h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 mb-4 bg-warning text-dark">
                <div class="card-body">
                    <h6 class="text-dark-50">Pending Tasks</h6>
                    <h3 class="mb-0">12 <small class="fs-6 fw-light">(Demo)</small></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0"><i class="bi bi-people me-2 text-primary"></i>Recent System Access</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">ID</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th class="text-end px-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $recentUsersQuery->fetch_assoc()): ?>
                                <tr>
                                    <td class="px-4 text-muted">#<?= $row['id'] ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($row['email']) ?></td>
                                    <td><span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">Active</span></td>
                                    <td class="text-end px-4">
                                        <a href="#" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge me-2 text-warning"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Use this panel to trigger frequent backend scripts later in the project.</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-secondary text-start"><i class="bi bi-cloud-arrow-down me-2"></i> Generate Backup</button>
                        <button class="btn btn-outline-secondary text-start"><i class="bi bi-envelope-paper me-2"></i> Send System Alert</button>
                        <button class="btn btn-outline-secondary text-start"><i class="bi bi-file-earmark-pdf me-2"></i> Export Report</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>