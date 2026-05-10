<?php
session_start();

// Security check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once 'includes/config.php';

// Fetch all active and pending projects (ignoring archived ones for the main view)
$projectsQuery = $conn->query("SELECT id, title, description, status, DATE_FORMAT(created_at, '%M %d, %Y') as date_added FROM projects WHERE status != 'Archived' ORDER BY id DESC");

include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
        <h1 class="h2">Manage Projects</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                <i class="bi bi-plus-lg me-1"></i> New Project
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-briefcase me-2 text-primary"></i>Active & Pending Projects</h5>
            <button class="btn btn-sm btn-outline-secondary">View Archives</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">ID</th>
                            <th>Project Title</th>
                            <th>Date Added</th>
                            <th>Status</th>
                            <th class="text-end px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($projectsQuery && $projectsQuery->num_rows > 0): ?>
                            <?php while($project = $projectsQuery->fetch_assoc()): ?>
                            <tr>
                                <td class="px-4 text-muted">#<?= $project['id'] ?></td>
                                <td class="fw-medium">
                                    <?= htmlspecialchars($project['title']) ?>
                                    <div class="small text-muted text-truncate" style="max-width: 250px;">
                                        <?= htmlspecialchars($project['description']) ?>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= $project['date_added'] ?></td>
                                <td>
                                    <?php 
                                    $status = $project['status'];
                                    $badgeClass = 'bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle';
                                    if ($status === 'Active') {
                                        $badgeClass = 'bg-success bg-opacity-10 text-success border border-success-subtle';
                                    } elseif ($status === 'Pending') {
                                        $badgeClass = 'bg-warning bg-opacity-10 text-warning border border-warning-subtle';
                                    }
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
                                </td>
                                <td class="text-end px-4">
                                    <button class="btn btn-sm btn-light border me-1 edit-btn" data-id="<?= $project['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-light border me-1 archive-btn" data-id="<?= $project['id'] ?>" title="Archive"><i class="bi bi-archive text-secondary"></i></button>
                                    <button class="btn btn-sm btn-light border text-danger delete-btn" data-id="<?= $project['id'] ?>" title="Delete"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No projects found. Click "New Project" to start.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addProjectModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title">Create New Project</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="addProjectForm">
              <div class="mb-3">
                <label for="projectTitle" class="form-label text-muted small">Project Title</label>
                <input type="text" class="form-control" id="projectTitle" name="title" required>
              </div>
              <div class="mb-3">
                <label for="projectDesc" class="form-label text-muted small">Description</label>
                <textarea class="form-control" id="projectDesc" name="description" rows="3" required></textarea>
              </div>
              <div class="mb-3">
             <label for="projectImages" class="form-label text-muted small">Project Images</label>
            <input class="form-control" type="file" id="projectImages" name="images[]" accept="image/png, image/jpeg, image/webp" multiple>
            <div class="form-text small">Hold down Ctrl (or Cmd) to select multiple images.</div>
            </div>
              <div class="mb-3">
                <label for="projectStatus" class="form-label text-muted small">Initial Status</label>
                <select class="form-select" id="projectStatus" name="status">
                  <option value="Pending">Pending Approval</option>
                  <option value="Active">Active</option>
                </select>
              </div>
            </form>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary shadow-sm" id="saveProjectBtn">Save Project</button>
          </div>
        </div>
      </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#saveProjectBtn').click(function() {
        var title = $('#projectTitle').val().trim();
        var desc = $('#projectDesc').val().trim();
        
        if (title === '' || desc === '') {
            alert('Please fill in both the Title and Description.');
            return;
        }

        var $btn = $(this);
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: 'add_project.php',
            type: 'POST',
            data: $('#addProjectForm').serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#addProjectModal').modal('hide');
                    $('#addProjectForm')[0].reset();
                    location.reload(); 
                } else {
                    alert('Error: ' + response.message);
                    $btn.prop('disabled', false).text('Save Project');
                }
            },
            error: function() {
                alert('A server error occurred.');
                $btn.prop('disabled', false).text('Save Project');
            }
        });
    });
});
</script>