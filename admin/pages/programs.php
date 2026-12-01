<?php
// Add tuition and no_of_semesters columns if they don't exist
try {
    $pdo->exec("ALTER TABLE programs ADD COLUMN tuition_per_semester REAL DEFAULT 0");
} catch (PDOException $e) {
    // Column already exists
}

try {
    $pdo->exec("ALTER TABLE programs ADD COLUMN no_of_semesters INTEGER DEFAULT 8");
} catch (PDOException $e) {
    // Column already exists
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_program'])) {
        $name_en = $_POST['name_en'];
        $name_ar = $_POST['name_ar'];
        $description_en = $_POST['description_en'];
        $description_ar = $_POST['description_ar'];
        $study_plan_en = $_POST['study_plan_en'];
        $study_plan_ar = $_POST['study_plan_ar'];
        $initial_fee = $_POST['initial_fee'];
        $semester_fee = $_POST['semester_fee'];
        $document_fee = $_POST['document_fee'];
        $tuition_per_semester = $_POST['tuition_per_semester'];
        $no_of_semesters = $_POST['no_of_semesters'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("INSERT INTO programs (name_en, name_ar, description_en, description_ar, 
                              study_plan_en, study_plan_ar, initial_registration_fee, semester_fee, 
                              document_fee, tuition_per_semester, no_of_semesters, display_order) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name_en, $name_ar, $description_en, $description_ar, 
                       $study_plan_en, $study_plan_ar, $initial_fee, $semester_fee, 
                       $document_fee, $tuition_per_semester, $no_of_semesters, $order]);
        
        echo '<script>window.location.href = "?page=programs&success=created";</script>';
        exit();
        
    } elseif (isset($_POST['edit_program'])) {
        $id = $_POST['id'];
        $name_en = $_POST['name_en'];
        $name_ar = $_POST['name_ar'];
        $description_en = $_POST['description_en'];
        $description_ar = $_POST['description_ar'];
        $study_plan_en = $_POST['study_plan_en'];
        $study_plan_ar = $_POST['study_plan_ar'];
        $initial_fee = $_POST['initial_fee'];
        $semester_fee = $_POST['semester_fee'];
        $document_fee = $_POST['document_fee'];
        $tuition_per_semester = $_POST['tuition_per_semester'];
        $no_of_semesters = $_POST['no_of_semesters'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("UPDATE programs SET name_en = ?, name_ar = ?, description_en = ?, 
                              description_ar = ?, study_plan_en = ?, study_plan_ar = ?, 
                              initial_registration_fee = ?, semester_fee = ?, document_fee = ?,
                              tuition_per_semester = ?, no_of_semesters = ?, display_order = ? 
                              WHERE id = ?");
        $stmt->execute([$name_en, $name_ar, $description_en, $description_ar, 
                       $study_plan_en, $study_plan_ar, $initial_fee, $semester_fee, 
                       $document_fee, $tuition_per_semester, $no_of_semesters, $order, $id]);
        
        echo '<script>window.location.href = "?page=programs&success=updated";</script>';
        exit();
        
    } elseif (isset($_POST['delete_program'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM programs WHERE id = ?");
        $stmt->execute([$id]);
        
        echo '<script>window.location.href = "?page=programs&success=deleted";</script>';
        exit();
    }
}

// Fetch all programs
$programs = $pdo->query("SELECT * FROM programs ORDER BY display_order")->fetchAll();
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'Program created successfully!',
                    'updated' => 'Program updated successfully!',
                    'deleted' => 'Program deleted successfully!'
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
                    <h4 class="mb-0">Programs Management</h4>
                    <p class="text-muted mb-0">Manage academic programs and fees</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> Add New Program
                </button>
            </div>
            
            <?php if (empty($programs)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i><br>
                    No programs found. Click "Add New Program" to get started.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Program Name</th>
                                <th width="120">Initial Fee</th>
                                <th width="120">Semester Fee</th>
                                <th width="120">Tuition/Sem</th>
                                <th width="100">Semesters</th>
                                <th width="100">Total Cost</th>
                                <th width="80">Order</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($programs as $program): ?>
                            <?php
                            $total_cost = $program['initial_registration_fee'] + 
                                         ($program['tuition_per_semester'] * $program['no_of_semesters']) + 
                                         $program['document_fee'];
                            ?>
                            <tr>
                                <td><?php echo $program['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($program['name_en']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($program['name_ar']); ?></small>
                                </td>
                                <td>$<?php echo number_format($program['initial_registration_fee'], 0); ?></td>
                                <td>$<?php echo number_format($program['semester_fee'], 0); ?></td>
                                <td>$<?php echo number_format($program['tuition_per_semester'], 0); ?></td>
                                <td><?php echo $program['no_of_semesters']; ?></td>
                                <td><strong>$<?php echo number_format($total_cost, 0); ?></strong></td>
                                <td><span class="badge bg-secondary"><?php echo $program['display_order']; ?></span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-info" data-bs-toggle="modal" 
                                                data-bs-target="#viewModal<?php echo $program['id']; ?>"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning" data-bs-toggle="modal" 
                                                data-bs-target="#editModal<?php echo $program['id']; ?>"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal<?php echo $program['id']; ?>"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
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
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded p-3 me-3">
                                    <i class="fas fa-graduation-cap fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($programs); ?></h5>
                                    <small class="text-muted">Total Programs</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $avg_fee = 0;
                                    if (count($programs) > 0) {
                                        $total = 0;
                                        foreach ($programs as $p) {
                                            $total += $p['initial_registration_fee'] + 
                                                     ($p['tuition_per_semester'] * $p['no_of_semesters']);
                                        }
                                        $avg_fee = $total / count($programs);
                                    }
                                    ?>
                                    <h5 class="mb-0">$<?php echo number_format($avg_fee, 0); ?></h5>
                                    <small class="text-muted">Avg Total Cost</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-3 me-3">
                                    <i class="fas fa-calendar fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $avg_semesters = 0;
                                    if (count($programs) > 0) {
                                        $total_sem = array_sum(array_column($programs, 'no_of_semesters'));
                                        $avg_semesters = round($total_sem / count($programs), 1);
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $avg_semesters; ?></h5>
                                    <small class="text-muted">Avg Semesters</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded p-3 me-3">
                                    <i class="fas fa-file-invoice-dollar fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $min_cost = PHP_INT_MAX;
                                    $max_cost = 0;
                                    foreach ($programs as $p) {
                                        $cost = $p['initial_registration_fee'] + 
                                               ($p['tuition_per_semester'] * $p['no_of_semesters']);
                                        if ($cost < $min_cost) $min_cost = $cost;
                                        if ($cost > $max_cost) $max_cost = $cost;
                                    }
                                    ?>
                                    <h5 class="mb-0">$<?php echo number_format($min_cost, 0); ?> - $<?php echo number_format($max_cost, 0); ?></h5>
                                    <small class="text-muted">Price Range</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Program Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Add New Program</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program Name (English) *</label>
                            <input type="text" class="form-control" name="name_en" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program Name (Arabic) *</label>
                            <input type="text" class="form-control" name="name_ar" dir="rtl" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (English)</label>
                            <textarea class="form-control" name="description_en" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (Arabic)</label>
                            <textarea class="form-control" name="description_ar" rows="3" dir="rtl"></textarea>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Financial Information</h6>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Initial Registration Fee ($) *</label>
                            <input type="number" step="0.01" class="form-control" name="initial_fee" value="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Semester Fee ($)</label>
                            <input type="number" step="0.01" class="form-control" name="semester_fee" value="0">
                            <small class="text-muted">Per semester admin fee</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tuition per Semester ($) *</label>
                            <input type="number" step="0.01" class="form-control" name="tuition_per_semester" value="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Document Fee ($)</label>
                            <input type="number" step="0.01" class="form-control" name="document_fee" value="0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Number of Semesters *</label>
                            <input type="number" class="form-control" name="no_of_semesters" value="8" min="1" required>
                            <small class="text-muted">Total semesters to complete program</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" name="display_order" value="1" min="1">
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Study Plan</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Study Plan (English)</label>
                            <textarea class="form-control" name="study_plan_en" rows="4" 
                                      placeholder="Year 1: Basic Sciences&#10;Year 2: Core Subjects&#10;Year 3: Specialization..."></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Study Plan (Arabic)</label>
                            <textarea class="form-control" name="study_plan_ar" rows="4" dir="rtl"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_program" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add Program
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modals -->
<?php foreach ($programs as $program): ?>
<div class="modal fade" id="viewModal<?php echo $program['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Program Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">English Name</h6>
                        <p><?php echo htmlspecialchars($program['name_en']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Arabic Name</h6>
                        <p dir="rtl"><?php echo htmlspecialchars($program['name_ar']); ?></p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Description (English)</h6>
                        <p><?php echo htmlspecialchars($program['description_en']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Description (Arabic)</h6>
                        <p dir="rtl"><?php echo htmlspecialchars($program['description_ar']); ?></p>
                    </div>
                </div>
                
                <hr>
                <h6 class="mb-3">Financial Breakdown</h6>
                
                <table class="table table-bordered">
                    <tr>
                        <td><strong>Initial Registration Fee:</strong></td>
                        <td>$<?php echo number_format($program['initial_registration_fee'], 2); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Semester Administrative Fee:</strong></td>
                        <td>$<?php echo number_format($program['semester_fee'], 2); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tuition per Semester:</strong></td>
                        <td>$<?php echo number_format($program['tuition_per_semester'], 2); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Number of Semesters:</strong></td>
                        <td><?php echo $program['no_of_semesters']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total Tuition (All Semesters):</strong></td>
                        <td>$<?php echo number_format($program['tuition_per_semester'] * $program['no_of_semesters'], 2); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Document Fee:</strong></td>
                        <td>$<?php echo number_format($program['document_fee'], 2); ?></td>
                    </tr>
                    <tr class="table-primary">
                        <td><strong>TOTAL PROGRAM COST:</strong></td>
                        <td><strong>$<?php echo number_format($program['initial_registration_fee'] + 
                            ($program['tuition_per_semester'] * $program['no_of_semesters']) + 
                            $program['document_fee'], 2); ?></strong></td>
                    </tr>
                </table>
                
                <?php if ($program['study_plan_en'] || $program['study_plan_ar']): ?>
                <hr>
                <h6 class="mb-3">Study Plan</h6>
                <div class="row">
                    <?php if ($program['study_plan_en']): ?>
                    <div class="col-md-6">
                        <h6 class="text-muted">English</h6>
                        <pre class="bg-light p-3"><?php echo htmlspecialchars($program['study_plan_en']); ?></pre>
                    </div>
                    <?php endif; ?>
                    <?php if ($program['study_plan_ar']): ?>
                    <div class="col-md-6">
                        <h6 class="text-muted">Arabic</h6>
                        <pre class="bg-light p-3" dir="rtl"><?php echo htmlspecialchars($program['study_plan_ar']); ?></pre>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Edit Modals -->
<?php foreach ($programs as $program): ?>
<div class="modal fade" id="editModal<?php echo $program['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Program: <?php echo htmlspecialchars($program['name_en']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $program['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program Name (English) *</label>
                            <input type="text" class="form-control" name="name_en" 
                                   value="<?php echo htmlspecialchars($program['name_en']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program Name (Arabic) *</label>
                            <input type="text" class="form-control" name="name_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($program['name_ar']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (English)</label>
                            <textarea class="form-control" name="description_en" rows="3"><?php echo htmlspecialchars($program['description_en']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (Arabic)</label>
                            <textarea class="form-control" name="description_ar" rows="3" dir="rtl"><?php echo htmlspecialchars($program['description_ar']); ?></textarea>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Financial Information</h6>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Initial Registration Fee ($) *</label>
                            <input type="number" step="0.01" class="form-control" name="initial_fee" 
                                   value="<?php echo $program['initial_registration_fee']; ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Semester Fee ($)</label>
                            <input type="number" step="0.01" class="form-control" name="semester_fee" 
                                   value="<?php echo $program['semester_fee']; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tuition per Semester ($) *</label>
                            <input type="number" step="0.01" class="form-control" name="tuition_per_semester" 
                                   value="<?php echo $program['tuition_per_semester']; ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Document Fee ($)</label>
                            <input type="number" step="0.01" class="form-control" name="document_fee" 
                                   value="<?php echo $program['document_fee']; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Number of Semesters *</label>
                            <input type="number" class="form-control" name="no_of_semesters" 
                                   value="<?php echo $program['no_of_semesters']; ?>" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" name="display_order" 
                                   value="<?php echo $program['display_order']; ?>" min="1">
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Study Plan</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Study Plan (English)</label>
                            <textarea class="form-control" name="study_plan_en" rows="4"><?php echo htmlspecialchars($program['study_plan_en']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Study Plan (Arabic)</label>
                            <textarea class="form-control" name="study_plan_ar" rows="4" dir="rtl"><?php echo htmlspecialchars($program['study_plan_ar']); ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_program" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Delete Modals -->
<?php foreach ($programs as $program): ?>
<div class="modal fade" id="deleteModal<?php echo $program['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this program?</p>
                <div class="alert alert-warning">
                    <strong><?php echo htmlspecialchars($program['name_en']); ?></strong><br>
                    <small><?php echo htmlspecialchars($program['name_ar']); ?></small>
                </div>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $program['id']; ?>">
                    <button type="submit" name="delete_program" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Program
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
// Auto-dismiss alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>