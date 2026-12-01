<?php
// Handle form submissions
$root_path = dirname(__DIR__, 2);
$upload_base = $root_path . '/uploads/';
$upload_committee = $upload_base . 'committee/';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    /* ---------------- ADD MEMBER ---------------- */
    if (isset($_POST['add_member'])) {
        try {
            $name_en = $_POST['name_en'];
            $name_ar = $_POST['name_ar'] ?? '';
            $profession_en = $_POST['profession_en'];
            $profession_ar = $_POST['profession_ar'] ?? '';
            $bio_en = $_POST['bio_en'] ?? '';
            $bio_ar = $_POST['bio_ar'] ?? '';
            $order = $_POST['display_order'];

            // Ensure upload directory exists
            if (!file_exists($upload_committee)) {
                mkdir($upload_committee, 0777, true);
            }

            $image_path = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','gif','webp'];

                if (in_array($ext, $allowed)) {
                    $filename = uniqid() . '.' . $ext;
                    $target = $upload_committee . $filename;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                        $image_path = "committee/" . $filename;
                    }
                }
            }

            $stmt = $pdo->prepare("INSERT INTO counseling_committee 
                (name_en, name_ar, profession_en, profession_ar, bio_en, bio_ar, image_path, display_order)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $name_en, 
                $name_ar, 
                $profession_en, 
                $profession_ar, 
                $bio_en, 
                $bio_ar, 
                $image_path, 
                $order
            ]);

            echo '<script>window.location.href="?page=committee&success=created";</script>';
            exit();
            
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Database Error: " . $e->getMessage() . "</div>";
        }
    }

    /* ---------------- EDIT MEMBER ---------------- */
    elseif (isset($_POST['edit_member'])) {
        try {
            $id = $_POST['id'];
            $name_en = $_POST['name_en'];
            $name_ar = $_POST['name_ar'] ?? '';
            $profession_en = $_POST['profession_en'];
            $profession_ar = $_POST['profession_ar'] ?? '';
            $bio_en = $_POST['bio_en'] ?? '';
            $bio_ar = $_POST['bio_ar'] ?? '';
            $order = $_POST['display_order'];
            $current_image = $_POST['current_image'];

            $image_path = $current_image;

            // Remove image
            if (isset($_POST['remove_image']) && $_POST['remove_image'] == 1) {
                if ($current_image && file_exists($upload_base . $current_image)) {
                    unlink($upload_base . $current_image);
                }
                $image_path = null;
            }

            // Upload new image
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg','jpeg','png','gif','webp'];

                if ($current_image && file_exists($upload_base . $current_image)) {
                    unlink($upload_base . $current_image);
                }

                if (in_array($ext, $allowed)) {
                    $filename = uniqid() . '.' . $ext;
                    $target = $upload_committee . $filename;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                        $image_path = "committee/" . $filename;
                    }
                }
            }

            $stmt = $pdo->prepare("UPDATE counseling_committee 
                SET name_en=?, name_ar=?, profession_en=?, profession_ar=?, 
                    bio_en=?, bio_ar=?, image_path=?, display_order=? 
                WHERE id=?");
            
            $stmt->execute([
                $name_en, 
                $name_ar, 
                $profession_en, 
                $profession_ar, 
                $bio_en, 
                $bio_ar, 
                $image_path, 
                $order, 
                $id
            ]);

            echo '<script>window.location.href="?page=committee&success=updated";</script>';
            exit();
            
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Database Error: " . $e->getMessage() . "</div>";
        }
    }

    /* ---------------- DELETE MEMBER ---------------- */
    elseif (isset($_POST['delete_member'])) {
        try {
            $id = $_POST['id'];

            $stmt = $pdo->prepare("SELECT image_path FROM counseling_committee WHERE id=?");
            $stmt->execute([$id]);
            $image_path = $stmt->fetchColumn();

            if ($image_path && file_exists($upload_base . $image_path)) {
                unlink($upload_base . $image_path);
            }

            $stmt = $pdo->prepare("DELETE FROM counseling_committee WHERE id=?");
            $stmt->execute([$id]);

            echo '<script>window.location.href="?page=committee&success=deleted";</script>';
            exit();
            
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Database Error: " . $e->getMessage() . "</div>";
        }
    }
}

/* ---------------- FETCH ALL MEMBERS ---------------- */
try {
    $members = $pdo->query("SELECT * FROM counseling_committee ORDER BY display_order")->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error fetching members: " . $e->getMessage() . "</div>";
    $members = [];
}
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">

            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created'=>'Committee member added successfully!',
                    'updated'=>'Committee member updated successfully!',
                    'deleted'=>'Committee member deleted successfully!'
                ];
                ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i>
                    <?= $messages[$_GET['success']] ?? 'Operation completed!' ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-0">Counseling Committee Management</h4>
                    <p class="text-muted mb-0">Manage committee members and counselors</p>
                </div>
                <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> Add Committee Member
                </button>
            </div>

            <?php if (empty($members)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-users fa-4x mb-3 text-muted"></i>
                    <h5>No committee members yet</h5>
                    <p>Click "Add Committee Member" to begin.</p>
                </div>
            <?php else: ?>

                <div class="row">
                    <?php foreach ($members as $member): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">

                                <?php if ($member['image_path'] && file_exists($upload_base . $member['image_path'])): ?>
                                    <img src="/site/uploads/<?= htmlspecialchars($member['image_path']) ?>"
                                         class="rounded-circle mb-3" 
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                                         style="width: 120px; height: 120px;">
                                         <i class="fas fa-user fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>

                                <h6 class="mb-1"><?= htmlspecialchars($member['name_en']) ?></h6>
                                <?php if (!empty($member['name_ar'])): ?>
                                    <small class="text-muted d-block" dir="rtl"><?= htmlspecialchars($member['name_ar']) ?></small>
                                <?php endif; ?>
                                
                                <p class="text-primary small mb-2"><?= htmlspecialchars($member['profession_en']) ?></p>
                                
                                <?php if (!empty($member['bio_en'])): ?>
                                    <p class="small text-muted">
                                        <?= htmlspecialchars(substr($member['bio_en'], 0, 100)) ?>
                                        <?= strlen($member['bio_en']) > 100 ? '...' : '' ?>
                                    </p>
                                <?php endif; ?>

                                <div class="btn-group w-100 mt-3">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#viewModal<?= $member['id'] ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $member['id'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal<?= $member['id'] ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-sort"></i> Order: <?= $member['display_order'] ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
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
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?= count($members) ?></h5>
                                    <small class="text-muted">Total Members</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-images fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $with_photos = 0;
                                    foreach ($members as $m) {
                                        if (!empty($m['image_path'])) $with_photos++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?= $with_photos ?></h5>
                                    <small class="text-muted">With Photos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-3 me-3">
                                    <i class="fas fa-file-alt fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $with_bio = 0;
                                    foreach ($members as $m) {
                                        if (!empty($m['bio_en'])) $with_bio++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?= $with_bio ?></h5>
                                    <small class="text-muted">With Bio</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded p-3 me-3">
                                    <i class="fas fa-language fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $bilingual = 0;
                                    foreach ($members as $m) {
                                        if (!empty($m['name_ar'])) $bilingual++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?= $bilingual ?></h5>
                                    <small class="text-muted">Bilingual</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ---------------- ADD MODAL ---------------- -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Committee Member</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" enctype="multipart/form-data" id="addForm">
                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Full Name (English) *</label>
                            <input type="text" name="name_en" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Full Name (Arabic)</label>
                            <input type="text" name="name_ar" class="form-control" dir="rtl">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Profession/Title (English) *</label>
                            <input type="text" name="profession_en" class="form-control" 
                                   placeholder="e.g., Academic Counselor" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Profession/Title (Arabic)</label>
                            <input type="text" name="profession_ar" class="form-control" dir="rtl">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Biography/Resume (English)</label>
                            <textarea name="bio_en" class="form-control" rows="4" 
                                      placeholder="Brief professional background and qualifications..."></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Biography/Resume (Arabic)</label>
                            <textarea name="bio_ar" class="form-control" rows="4" dir="rtl"></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Member Photo</label>
                            <input type="file" name="image" id="addImage" class="form-control" accept="image/*">
                            <small class="text-muted">Recommended: Square photo (400x400px)</small>
                            <div id="addImagePreview" class="mt-2" style="display:none;"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="1" min="1">
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button name="add_member" class="btn btn-custom">
                        <i class="fas fa-plus"></i> Add Member
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ---------------- VIEW, EDIT & DELETE MODALS ---------------- -->
<?php foreach ($members as $member): ?>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal<?= $member['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Member Profile</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <?php if ($member['image_path'] && file_exists($upload_base . $member['image_path'])): ?>
                        <img src="/site/uploads/<?= htmlspecialchars($member['image_path']) ?>"
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 150px; height: 150px;">
                             <i class="fas fa-user fa-4x text-muted"></i>
                        </div>
                    <?php endif; ?>
                    
                    <h4><?= htmlspecialchars($member['name_en']) ?></h4>
                    <?php if (!empty($member['name_ar'])): ?>
                        <p class="text-muted" dir="rtl"><?= htmlspecialchars($member['name_ar']) ?></p>
                    <?php endif; ?>
                    <p class="text-primary"><?= htmlspecialchars($member['profession_en']) ?></p>
                    <?php if (!empty($member['profession_ar'])): ?>
                        <p class="text-primary" dir="rtl"><?= htmlspecialchars($member['profession_ar']) ?></p>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($member['bio_en'])): ?>
                    <hr>
                    <h6>Biography (English):</h6>
                    <p><?= nl2br(htmlspecialchars($member['bio_en'])) ?></p>
                <?php endif; ?>
                
                <?php if (!empty($member['bio_ar'])): ?>
                    <hr>
                    <h6>Biography (Arabic):</h6>
                    <p dir="rtl"><?= nl2br(htmlspecialchars($member['bio_ar'])) ?></p>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal<?= $member['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Committee Member</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">

                    <input type="hidden" name="id" value="<?= $member['id'] ?>">
                    <input type="hidden" name="current_image" value="<?= htmlspecialchars($member['image_path']) ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Full Name (English) *</label>
                            <input type="text" name="name_en" class="form-control"
                                   value="<?= htmlspecialchars($member['name_en']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Full Name (Arabic)</label>
                            <input type="text" name="name_ar" class="form-control" dir="rtl"
                                   value="<?= htmlspecialchars($member['name_ar']) ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Profession/Title (English) *</label>
                            <input type="text" name="profession_en" class="form-control"
                                   value="<?= htmlspecialchars($member['profession_en']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Profession/Title (Arabic)</label>
                            <input type="text" name="profession_ar" class="form-control" dir="rtl"
                                   value="<?= htmlspecialchars($member['profession_ar']) ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Biography/Resume (English)</label>
                            <textarea name="bio_en" class="form-control" rows="4"><?= htmlspecialchars($member['bio_en']) ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Biography/Resume (Arabic)</label>
                            <textarea name="bio_ar" class="form-control" rows="4" dir="rtl"><?= htmlspecialchars($member['bio_ar']) ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Member Photo</label>

                            <?php if ($member['image_path'] && file_exists($upload_base . $member['image_path'])): ?>
                                <div class="mb-2">
                                    <img src="/site/uploads/<?= htmlspecialchars($member['image_path']) ?>"
                                         class="rounded-circle mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="remove_image" value="1">
                                        <label class="form-check-label">Remove current photo</label>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <input type="file" name="image" class="form-control"
                                   id="editImage<?= $member['id'] ?>" accept="image/*">
                            <div id="editImagePreview<?= $member['id'] ?>" class="mt-2" style="display:none;"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label>Display Order</label>
                            <input type="number" name="display_order" class="form-control"
                                   value="<?= $member['display_order'] ?>" min="1">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button name="edit_member" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteModal<?= $member['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p>Delete this committee member?</p>

                <?php if ($member['image_path'] && file_exists($upload_base . $member['image_path'])): ?>
                    <img src="/site/uploads/<?= htmlspecialchars($member['image_path']) ?>"
                         class="rounded-circle mb-2" style="width: 80px; height: 80px; object-fit: cover;">
                <?php endif; ?>

                <h6><?= htmlspecialchars($member['name_en']) ?></h6>
                <p class="text-muted"><?= htmlspecialchars($member['profession_en']) ?></p>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $member['id'] ?>">
                    <button class="btn btn-danger" name="delete_member">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<?php endforeach; ?>


<script>
/* Preview Photo - ADD */
document.getElementById('addImage').addEventListener('change', function(e) {
    const preview = document.getElementById('addImagePreview');
    const f = e.target.files[0];
    if (f) {
        const r = new FileReader();
        r.onload = function(evt) {
            preview.innerHTML =
                '<img class="rounded-circle" style="width:120px; height:120px; object-fit:cover;" src="' + evt.target.result + '">';
            preview.style.display = 'block';
        };
        r.readAsDataURL(f);
    }
});

/* Preview Photo - EDIT */
<?php foreach ($members as $member): ?>
document.getElementById('editImage<?= $member['id'] ?>')
?.addEventListener('change', function(e) {
    const preview = document.getElementById('editImagePreview<?= $member['id'] ?>');
    const f = e.target.files[0];
    if (f) {
        const r = new FileReader();
        r.onload = function(evt) {
            preview.innerHTML =
            '<img class="rounded-circle" style="width:100px; height:100px; object-fit:cover;" src="' + evt.target.result + '">';
            preview.style.display = 'block';
        };
        r.readAsDataURL(f);
    }
});
<?php endforeach; ?>

/* Cleanup preview */
document.getElementById('addModal')
.addEventListener('hidden.bs.modal', function() {
    document.getElementById('addForm').reset();
    document.getElementById('addImagePreview').style.display = 'none';
});

/* Auto-hide alerts */
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        new bootstrap.Alert(alert).close();
    });
}, 5000);
</script>