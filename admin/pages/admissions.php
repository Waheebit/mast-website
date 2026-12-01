<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    /* ---------------- ADD REQUIREMENT ---------------- */
    if (isset($_POST['add_requirement'])) {
        $title_en = $_POST['title_en'];
        $title_ar = $_POST['title_ar'];
        $requirements_en = $_POST['requirements_en'];
        $requirements_ar = $_POST['requirements_ar'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("INSERT INTO admissions (title_en, title_ar, requirements_en, requirements_ar, display_order) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title_en, $title_ar, $requirements_en, $requirements_ar, $order]);
        
        echo '<script>window.location.href="?page=admissions&success=created";</script>';
        exit();
    } 
    
    /* ---------------- EDIT REQUIREMENT ---------------- */
    elseif (isset($_POST['edit_requirement'])) {
        $id = $_POST['id'];
        $title_en = $_POST['title_en'];
        $title_ar = $_POST['title_ar'];
        $requirements_en = $_POST['requirements_en'];
        $requirements_ar = $_POST['requirements_ar'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("UPDATE admissions SET title_en = ?, title_ar = ?, requirements_en = ?, 
                              requirements_ar = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$title_en, $title_ar, $requirements_en, $requirements_ar, $order, $id]);
        
        echo '<script>window.location.href="?page=admissions&success=updated";</script>';
        exit();
    } 
    
    /* ---------------- DELETE REQUIREMENT ---------------- */
    elseif (isset($_POST['delete_requirement'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM admissions WHERE id = ?");
        $stmt->execute([$id]);
        
        echo '<script>window.location.href="?page=admissions&success=deleted";</script>';
        exit();
    }
}

// Fetch all admission requirements
$requirements = $pdo->query("SELECT * FROM admissions ORDER BY display_order")->fetchAll();
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'Admission requirement added successfully!',
                    'updated' => 'Admission requirement updated successfully!',
                    'deleted' => 'Admission requirement deleted successfully!'
                ];
                ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> 
                    <?php echo $messages[$_GET['success']] ?? 'Operation completed successfully!'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-0">Admissions Requirements Management</h4>
                    <p class="text-muted mb-0">Manage admission requirements and criteria</p>
                </div>
                <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> Add Requirement
                </button>
            </div>
            
            <?php if (empty($requirements)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-file-alt fa-4x mb-3 text-muted"></i>
                    <h5>No admission requirements yet</h5>
                    <p>Click "Add Requirement" button above to get started!</p>
                </div>
            <?php else: ?>
                
                <!-- Cards View -->
                <div class="row mb-4">
                    <?php foreach ($requirements as $req): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-graduation-cap"></i> 
                                    <?php echo htmlspecialchars($req['title_en']); ?>
                                </h6>
                                <?php if ($req['title_ar']): ?>
                                    <small dir="rtl"><?php echo htmlspecialchars($req['title_ar']); ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Requirements:</h6>
                                <div class="requirements-preview" style="max-height: 150px; overflow-y: auto;">
                                    <?php echo nl2br(htmlspecialchars(substr($req['requirements_en'], 0, 300))); ?>
                                    <?php if (strlen($req['requirements_en']) > 300): ?>
                                        <span class="text-muted">...</span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-sort"></i> Display Order: <?php echo $req['display_order']; ?>
                                </small>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="btn-group w-100">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $req['id']; ?>">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                            data-bs-target="#editModal<?php echo $req['id']; ?>">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal<?php echo $req['id']; ?>">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Table View -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Title</th>
                                <th>Requirements Preview</th>
                                <th width="100">Order</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requirements as $req): ?>
                            <tr>
                                <td><?php echo $req['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($req['title_en']); ?></strong>
                                    <?php if ($req['title_ar']): ?>
                                        <br><small class="text-muted" dir="rtl"><?php echo htmlspecialchars($req['title_ar']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?php echo htmlspecialchars(substr($req['requirements_en'], 0, 100)); ?>...</small>
                                </td>
                                <td><?php echo $req['display_order']; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $req['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <!-- Quick Stats -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Quick Stats</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded p-3 me-3">
                                    <i class="fas fa-file-alt fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($requirements); ?></h5>
                                    <small class="text-muted">Total Requirements</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-language fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $bilingual = 0;
                                    foreach ($requirements as $r) {
                                        if ($r['requirements_ar']) $bilingual++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $bilingual; ?></h5>
                                    <small class="text-muted">Bilingual</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-3 me-3">
                                    <i class="fas fa-sort fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $max_order = 0;
                                    foreach ($requirements as $r) {
                                        if ($r['display_order'] > $max_order) $max_order = $r['display_order'];
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $max_order; ?></h5>
                                    <small class="text-muted">Max Display Order</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Requirement Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Admission Requirement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="addForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title (English) *</label>
                            <input type="text" class="form-control" name="title_en" required 
                                   placeholder="e.g., Undergraduate Requirements">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title (Arabic)</label>
                            <input type="text" class="form-control" name="title_ar" dir="rtl">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Requirements (English) *</label>
                            <textarea class="form-control" name="requirements_en" rows="8" required 
                                      placeholder="• Requirement 1&#10;• Requirement 2&#10;• Requirement 3"></textarea>
                            <small class="text-muted">Use bullet points (•) or numbered list</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Requirements (Arabic)</label>
                            <textarea class="form-control" name="requirements_ar" rows="8" dir="rtl"></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control" name="display_order" value="1" min="1">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_requirement" class="btn btn-custom">
                        <i class="fas fa-plus"></i> Add Requirement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View, Edit & Delete Modals -->
<?php foreach ($requirements as $req): ?>
<!-- View Modal -->
<div class="modal fade" id="viewModal<?php echo $req['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Admission Requirement Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h4><?php echo htmlspecialchars($req['title_en']); ?></h4>
                <?php if ($req['title_ar']): ?>
                    <h5 class="text-muted" dir="rtl"><?php echo htmlspecialchars($req['title_ar']); ?></h5>
                <?php endif; ?>
                
                <hr>
                
                <h6>Requirements (English):</h6>
                <div class="bg-light p-3 rounded">
                    <?php echo nl2br(htmlspecialchars($req['requirements_en'])); ?>
                </div>
                
                <?php if ($req['requirements_ar']): ?>
                    <hr>
                    <h6>Requirements (Arabic):</h6>
                    <div class="bg-light p-3 rounded" dir="rtl">
                        <?php echo nl2br(htmlspecialchars($req['requirements_ar'])); ?>
                    </div>
                <?php endif; ?>
                
                <hr>
                <p class="text-muted mb-0">
                    <i class="fas fa-sort"></i> Display Order: <?php echo $req['display_order']; ?>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal<?php echo $req['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Admission Requirement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $req['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title (English) *</label>
                            <input type="text" class="form-control" name="title_en" 
                                   value="<?php echo htmlspecialchars($req['title_en']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title (Arabic)</label>
                            <input type="text" class="form-control" name="title_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($req['title_ar']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Requirements (English) *</label>
                            <textarea class="form-control" name="requirements_en" rows="8" required><?php echo htmlspecialchars($req['requirements_en']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Requirements (Arabic)</label>
                            <textarea class="form-control" name="requirements_ar" rows="8" dir="rtl"><?php echo htmlspecialchars($req['requirements_ar']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control" name="display_order" 
                               value="<?php echo $req['display_order']; ?>" min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_requirement" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal<?php echo $req['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this admission requirement?</p>
                <div class="alert alert-warning">
                    <strong><?php echo htmlspecialchars($req['title_en']); ?></strong>
                </div>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $req['id']; ?>">
                    <button type="submit" name="delete_requirement" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
// Reset add form
document.getElementById('addModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('addForm').reset();
});

// Auto-dismiss alerts
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>