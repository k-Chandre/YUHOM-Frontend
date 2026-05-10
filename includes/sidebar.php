<?php 
// Get the current file name to highlight the active menu item
$currentPage = basename($_SERVER['PHP_SELF']); 
// Assume you have logic for $isResourceActive somewhere before this, or keep it as is
?>

<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
    
    <div class="text-center py-3 border-bottom border-secondary">
        <img src="Resources/Yuhom.png" alt="YUHOM Logo" class="img-fluid px-3" style="max-height: 85px; object-fit: contain;">
    </div>
    
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a class="nav-link <?= ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center <?= isset($isResourceActive) && $isResourceActive ? 'active' : ''; ?>" 
            data-bs-toggle="collapse" 
            href="#resourcesCollapse" 
            role="button" 
            aria-expanded="<?= isset($isResourceActive) && $isResourceActive ? 'true' : 'false'; ?>" 
            aria-controls="resourcesCollapse">
                <span><i class="bi bi-folder2-open me-2"></i> Resources</span>
                <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
            </a>
            <div class="collapse <?= isset($isResourceActive) && $isResourceActive ? 'show' : ''; ?>" id="resourcesCollapse">
                <ul class="nav flex-column ms-3 mt-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'docs.php') ? 'text-white' : ''; ?>" href="docs.php">
                            <i class="bi bi-file-text me-2"></i> Documentation
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'assets.php') ? 'text-white' : ''; ?>" href="assets.php">
                            <i class="bi bi-images me-2"></i> Assets
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'api.php') ? 'text-white' : ''; ?>" href="api.php">
                            <i class="bi bi-code-square me-2"></i> API Links
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item mt-2">
            <a class="nav-link <?= ($currentPage == 'projects.php') ? 'active' : ''; ?>" href="projects.php">
                <i class="bi bi-briefcase me-2"></i> Manage Projects
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= ($currentPage == 'users.php') ? 'active' : ''; ?>" href="users.php">
                <i class="bi bi-people me-2"></i> Manage Users
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= ($currentPage == 'user_approval.php') ? 'active' : ''; ?>" href="user_approval.php">
                <i class="bi bi-person-check me-2"></i> User Approval
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= ($currentPage == 'project_approval.php') ? 'active' : ''; ?>" href="project_approval.php">
                <i class="bi bi-clipboard-check me-2"></i> Project Approval
            </a>
        </li>
    </ul>
    
    <hr class="border-secondary mt-auto mb-3">
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a class="nav-link <?= ($currentPage == 'settings.php') ? 'active' : ''; ?>" href="settings.php">
                <i class="bi bi-gear me-2"></i> Settings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</nav>