<?php
session_start();

// Security check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 1. Connect to the database
require_once 'includes/config.php';

// 2. Query: Fetch all users
// Note: Assuming your users table has 'name', 'email', and 'role' columns. 
$usersQuery = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC");

// Include Layout Components
include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
        <h1 class="h2">Manage Users</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-plus-lg me-1"></i> New User
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="mb-0"><i class="bi bi-people me-2 text-primary"></i>System Users</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($usersQuery && $usersQuery->num_rows > 0): ?>
                            <?php while($user = $usersQuery->fetch_assoc()): ?>
                            <tr>
                                <td class="px-4 text-muted">#<?= $user['id'] ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($user['name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <?php 
                                    // Match the YUHOM styling for badges
                                    $role = $user['role'] ?? 'User';
                                    $badgeClass = 'bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle';
                                    if ($role === 'Admin') {
                                        $badgeClass = 'bg-success bg-opacity-10 text-success border border-success-subtle';
                                    } elseif ($role === 'Editor') {
                                        $badgeClass = 'bg-warning bg-opacity-10 text-warning border border-warning-subtle';
                                    }
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($role) ?></span>
                                </td>
                                <td class="text-end px-4">
                                    <button class="btn btn-sm btn-light border me-1 edit-btn" data-id="<?= $user['id'] ?>"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-light border text-danger delete-btn" data-id="<?= $user['id'] ?>"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No users found. Click "New User" to get started.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="addUserForm">
              <div class="mb-3">
                <label for="userName" class="form-label text-muted small">Full Name</label>
                <input type="text" class="form-control" id="userName" name="name" required>
              </div>
              <div class="mb-3">
                <label for="userEmail" class="form-label text-muted small">Email address</label>
                <input type="email" class="form-control" id="userEmail" name="email" required>
              </div>
              <div class="mb-3">
                <label for="userRole" class="form-label text-muted small">Role</label>
                <select class="form-select" id="userRole" name="role">
                  <option value="User">User</option>
                  <option value="Editor">Editor</option>
                  <option value="Admin">Admin</option>
                </select>
              </div>
            </form>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary shadow-sm" id="saveUserBtn">Save User</button>
          </div>
        </div>
      </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>