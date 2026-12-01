<?php
// Handle form submissions
$root_path = dirname(__DIR__, 2); // /web
$upload_base = $root_path . '/uploads/';
$upload_partners = $upload_base . 'partners/';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    /* ---------------- ADD PARTNER ---------------- */
    if (isset($_POST['add_partner'])) {
        $name_en = $_POST['name_en'];
        $name_ar = $_POST['name_ar'];
        $website_url = $_POST['website_url'];
        $order = $_POST['display_order'];

        // Ensure upload directory exists
        if (!file_exists($upload_partners)) {
            mkdir($upload_partners, 0777, true);
        }

        $logo_path = null;

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {

            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','svg','webp'];

            if (in_array($ext, $allowed)) {
                $filename = uniqid() . '.' . $ext;
                $target = $upload_partners . $filename;

                if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
                    $logo_path = "partners/" . $filename;
                }
            }
        }

        $stmt = $pdo->prepare("INSERT INTO partners (name_en, name_ar, logo_path, website_url, display_order)
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name_en, $name_ar, $logo_path, $website_url, $order]);

        echo '<script>window.location.href="?page=partners&success=created";</script>';
        exit();
    }

    /* ---------------- EDIT PARTNER ---------------- */
    elseif (isset($_POST['edit_partner'])) {

        $id = $_POST['id'];
        $name_en = $_POST['name_en'];
        $name_ar = $_POST['name_ar'];
        $website_url = $_POST['website_url'];
        $order = $_POST['display_order'];
        $current_logo = $_POST['current_logo'];

        $logo_path = $current_logo;

        // Remove logo
        if (isset($_POST['remove_logo']) && $_POST['remove_logo'] == 1) {
            if ($current_logo && file_exists($upload_base . $current_logo)) {
                unlink($upload_base . $current_logo);
            }
            $logo_path = null;
        }

        // Upload new logo
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {

            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','svg','webp'];

            if ($current_logo && file_exists($upload_base . $current_logo)) {
                unlink($upload_base . $current_logo);
            }

            if (in_array($ext, $allowed)) {
                $filename = uniqid() . '.' . $ext;
                $target = $upload_partners . $filename;

                if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
                    $logo_path = "partners/" . $filename;
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE partners SET name_en=?, name_ar=?, logo_path=?,
                               website_url=?, display_order=? WHERE id=?");
        $stmt->execute([$name_en, $name_ar, $logo_path, $website_url, $order, $id]);

        echo '<script>window.location.href="?page=partners&success=updated";</script>';
        exit();
    }

    /* ---------------- DELETE PARTNER ---------------- */
    elseif (isset($_POST['delete_partner'])) {

        $id = $_POST['id'];

        $stmt = $pdo->prepare("SELECT logo_path FROM partners WHERE id=?");
        $stmt->execute([$id]);
        $logo_path = $stmt->fetchColumn();

        if ($logo_path && file_exists($upload_base . $logo_path)) {
            unlink($upload_base . $logo_path);
        }

        $stmt = $pdo->prepare("DELETE FROM partners WHERE id=?");
        $stmt->execute([$id]);

        echo '<script>window.location.href="?page=partners&success=deleted";</script>';
        exit();
    }
}

/* ---------------- FETCH ALL PARTNERS ---------------- */
$partners = $pdo->query("SELECT * FROM partners ORDER BY display_order")->fetchAll();
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">

            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created'=>'Partner added successfully!',
                    'updated'=>'Partner updated successfully!',
                    'deleted'=>'Partner deleted successfully!'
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
                    <h4 class="mb-0">Partners Management</h4>
                    <p class="text-muted mb-0">Manage partner organizations and their logos</p>
                </div>
                <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> Add New Partner
                </button>
            </div>

            <?php if (empty($partners)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-handshake fa-4x mb-3 text-muted"></i>
                    <h5>No partners yet</h5>
                    <p>Click "Add New Partner" to begin.</p>
                </div>
            <?php else: ?>

                <div class="row">
                    <?php foreach ($partners as $p): ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">

                                <?php if ($p['logo_path'] && file_exists($upload_base . $p['logo_path'])): ?>
                                    <img src="/site/uploads/<?= htmlspecialchars($p['logo_path']) ?>"
                                         class="img-fluid mb-3" style="max-height:100px; object-fit:contain;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center mb-3"
                                         style="height:100px;">
                                         <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>

                                <h6 class="mb-1"><?= htmlspecialchars($p['name_en']) ?></h6>
                                <?php if ($p['name_ar']): ?>
                                <small class="text-muted d-block mb-2" dir="rtl"><?= htmlspecialchars($p['name_ar']) ?></small>
                                <?php endif; ?>

                                <?php if ($p['website_url']): ?>
                                    <a href="<?= htmlspecialchars($p['website_url']) ?>" target="_blank"
                                       class="btn btn-sm btn-outline-primary mb-2 w-100">
                                       <i class="fas fa-external-link-alt"></i> Visit
                                    </a>
                                <?php endif; ?>

                                <div class="btn-group w-100">
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $p['id'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal<?= $p['id'] ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <small class="text-muted d-block mt-2">Order: <?= $p['display_order'] ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </div>
    </div>
</div>


<!-- ---------------- ADD MODAL ---------------- -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Partner</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" enctype="multipart/form-data" id="addForm">
                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Partner Name (English) *</label>
                            <input type="text" name="name_en" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Partner Name (Arabic)</label>
                            <input type="text" name="name_ar" class="form-control" dir="rtl">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Website URL</label>
                        <input type="url" name="website_url" class="form-control"
                               placeholder="https://example.com">
                    </div>

                    <div class="mb-3">
                        <label>Partner Logo *</label>
                        <input type="file" name="logo" id="addLogo" class="form-control" accept="image/*" required>
                        <div id="addLogoPreview" class="mt-2" style="display:none;"></div>
                    </div>

                    <div class="mb-3">
                        <label>Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="1" min="1">
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button name="add_partner" class="btn btn-custom">
                        <i class="fas fa-plus"></i> Add Partner
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ---------------- EDIT / DELETE MODALS ---------------- -->
<?php foreach ($partners as $p): ?>
<!-- EDIT -->
<div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Partner</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">

                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="current_logo" value="<?= htmlspecialchars($p['logo_path']) ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Partner Name (English) *</label>
                            <input type="text" name="name_en" class="form-control"
                                   value="<?= htmlspecialchars($p['name_en']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Partner Name (Arabic)</label>
                            <input type="text" name="name_ar" class="form-control" dir="rtl"
                                   value="<?= htmlspecialchars($p['name_ar']) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Website URL</label>
                        <input type="url" name="website_url" class="form-control"
                               value="<?= htmlspecialchars($p['website_url']) ?>">
                    </div>

                    <div class="mb-3">
                        <label>Partner Logo</label>

                        <?php if ($p['logo_path'] && file_exists($upload_base . $p['logo_path'])): ?>
                            <img src="/site/uploads/<?= htmlspecialchars($p['logo_path']) ?>"
                                 class="img-thumbnail mb-2" style="max-height:120px;">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="remove_logo" value="1">
                                <label class="form-check-label">Remove current logo</label>
                            </div>
                        <?php endif; ?>

                        <input type="file" name="logo" class="form-control"
                               id="editLogo<?= $p['id'] ?>" accept="image/*">
                        <div id="editLogoPreview<?= $p['id'] ?>" class="mt-2" style="display:none;"></div>
                    </div>

                    <div class="mb-3">
                        <label>Display Order</label>
                        <input type="number" name="display_order" class="form-control"
                               value="<?= $p['display_order'] ?>" min="1">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button name="edit_partner" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- DELETE -->
<div class="modal fade" id="deleteModal<?= $p['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p>Delete this partner?</p>

                <?php if ($p['logo_path'] && file_exists($upload_base . $p['logo_path'])): ?>
                    <img src="/site/uploads/<?= htmlspecialchars($p['logo_path']) ?>"
                         class="img-thumbnail mb-2" style="max-height:80px;">
                <?php endif; ?>

                <p><strong><?= htmlspecialchars($p['name_en']) ?></strong></p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button class="btn btn-danger" name="delete_partner">Delete</button>
                </form>
            </div>

        </div>
    </div>
</div>

<?php endforeach; ?>


<script>
/* Preview New Logo - ADD */
document.getElementById('addLogo').addEventListener('change', function(e) {
    const preview = document.getElementById('addLogoPreview');
    const f = e.target.files[0];
    if (f) {
        const r = new FileReader();
        r.onload = function(evt) {
            preview.innerHTML =
                '<img class="img-thumbnail" style="max-height:150px;" src="' + evt.target.result + '">';
            preview.style.display = 'block';
        };
        r.readAsDataURL(f);
    }
});

/* Preview New Logo - EDIT */
<?php foreach ($partners as $p): ?>
document.getElementById('editLogo<?= $p['id'] ?>')
?.addEventListener('change', function(e) {
    const preview = document.getElementById('editLogoPreview<?= $p['id'] ?>');
    const f = e.target.files[0];
    if (f) {
        const r = new FileReader();
        r.onload = function(evt) {
            preview.innerHTML =
            '<img class="img-thumbnail" style="max-height:120px;" src="' + evt.target.result + '">';
            preview.style.display = 'block';
        };
        r.readAsDataURL(f);
    }
});
<?php endforeach; ?>

/* Cleanup preview on modal close */
document.getElementById('addModal')
.addEventListener('hidden.bs.modal', function() {
    document.getElementById('addForm').reset();
    document.getElementById('addLogoPreview').style.display = 'none';
});

/* Auto-hide alerts */
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        new bootstrap.Alert(alert).close();
    });
}, 5000);
</script>