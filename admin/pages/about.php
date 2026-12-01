<?php
// Check if about_us table exists, if not create it
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='about_us'")->fetchAll(PDO::FETCH_COLUMN);

if (empty($tables)) {
    // Create the table
    $sql = "CREATE TABLE about_us (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        section_type TEXT NOT NULL,
        title_en TEXT,
        title_ar TEXT,
        content_en TEXT,
        content_ar TEXT,
        image_path TEXT,
        display_order INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    
    // Insert default sections
    $default_sections = [
        [
            'about',
            'About Us',
            'من نحن',
            'We are the Michigan Academy of Science and Technology, a premier institution dedicated to providing world-class education in science and technology fields.',
            'نحن أكاديمية ميشيغان للعلوم والتكنولوجيا، مؤسسة رائدة مكرسة لتقديم تعليم عالمي المستوى في مجالات العلوم والتكنولوجيا.',
            null,
            1
        ],
        [
            'mission',
            'Our Mission',
            'الرسالة',
            'To provide transformative education that empowers students to become innovative leaders in science and technology.',
            'تقديم تعليم تحويلي يمكن الطلاب من أن يصبحوا قادة مبتكرين في العلوم والتكنولوجيا.',
            null,
            2
        ],
        [
            'vision',
            'Vision & Values',
            'الرؤية والقيم',
            'To be a globally recognized center of excellence in science and technology education and research.',
            'أن نكون مركزًا معترفًا به عالميًا للتميز في تعليم وبحوث العلوم والتكنولوجيا.',
            null,
            3
        ]
    ];
    
    foreach ($default_sections as $section) {
        $stmt = $pdo->prepare("INSERT INTO about_us (section_type, title_en, title_ar, content_en, content_ar, image_path, display_order) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($section);
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['create'])) {
        // Create new section
        $title_en = $_POST['title_en'];
        $title_ar = $_POST['title_ar'];
        $content_en = $_POST['content_en'];
        $content_ar = $_POST['content_ar'];
        $section_type = $_POST['section_type'];
        $display_order = $_POST['display_order'] ?? 1;
        
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/about/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_path = 'uploads/about/' . $filename;
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO about_us (section_type, title_en, title_ar, content_en, content_ar, image_path, display_order) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$section_type, $title_en, $title_ar, $content_en, $content_ar, $image_path, $display_order]);
        
        // Output JavaScript to refresh and show modal closed
        echo '<script>
            window.location.href = "?page=about&success=created";
        </script>';
        exit();
        
    } elseif (isset($_POST['update'])) {
        // Update existing section
        $id = $_POST['id'];
        $title_en = $_POST['title_en'];
        $title_ar = $_POST['title_ar'];
        $content_en = $_POST['content_en'];
        $content_ar = $_POST['content_ar'];
        $section_type = $_POST['section_type'];
        $display_order = $_POST['display_order'] ?? 1;
        
        // Handle image upload
        $image_path = $_POST['current_image'];
        
        // Check if remove image checkbox is checked
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == 1) {
            if ($image_path && file_exists('../' . $image_path)) {
                unlink('../' . $image_path);
            }
            $image_path = null;
        }
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/about/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if ($image_path && file_exists('../' . $image_path)) {
                unlink('../' . $image_path);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_path = 'uploads/about/' . $filename;
            }
        }
        
        $stmt = $pdo->prepare("UPDATE about_us SET section_type = ?, title_en = ?, title_ar = ?, content_en = ?, content_ar = ?, 
                              image_path = ?, display_order = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$section_type, $title_en, $title_ar, $content_en, $content_ar, $image_path, $display_order, $id]);
        
        // Output JavaScript to refresh page
        echo '<script>
            window.location.href = "?page=about&success=updated";
        </script>';
        exit();
        
    } elseif (isset($_POST['delete'])) {
        // Delete section
        $id = $_POST['id'];
        
        $stmt = $pdo->prepare("SELECT image_path FROM about_us WHERE id = ?");
        $stmt->execute([$id]);
        $image_path = $stmt->fetchColumn();
        
        if ($image_path && file_exists('../' . $image_path)) {
            unlink('../' . $image_path);
        }
        
        $stmt = $pdo->prepare("DELETE FROM about_us WHERE id = ?");
        $stmt->execute([$id]);
        
        // Output JavaScript to refresh page
        echo '<script>
            window.location.href = "?page=about&success=deleted";
        </script>';
        exit();
    }
}

// Handle GET actions
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM about_us WHERE id = ?");
        $stmt->execute([$id]);
        $section = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Fetch all sections - FRESH DATA
$sections = $pdo->query("SELECT * FROM about_us ORDER BY display_order, created_at")->fetchAll(PDO::FETCH_ASSOC);

// Get next display order
$next_order = $pdo->query("SELECT MAX(display_order) + 1 FROM about_us")->fetchColumn() ?: 1;
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'Section created successfully!',
                    'updated' => 'Section updated successfully!',
                    'deleted' => 'Section deleted successfully!'
                ];
                ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> 
                    <?php echo $messages[$_GET['success']] ?? 'Operation completed successfully!'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-0">About Us Management</h4>
                    <p class="text-muted mb-0">Manage your About Us, Mission, and Vision sections</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="fas fa-plus-circle"></i> Add New Section
                </button>
            </div>
            
            <!-- Delete Confirmation Modal -->
            <?php if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($section)): ?>
            <div class="modal fade show" id="deleteModal" tabindex="-1" style="display: block; padding-right: 17px;" aria-modal="true" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Confirm Delete</h5>
                            <a href="?page=about" class="btn-close btn-close-white"></a>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete this section?</p>
                            <div class="alert alert-warning">
                                <strong><?php echo htmlspecialchars($section['title_en']); ?></strong><br>
                                <small><?php echo substr(htmlspecialchars($section['content_en']), 0, 100); ?>...</small>
                            </div>
                            <p>This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer">
                            <a href="?page=about" class="btn btn-secondary">Cancel</a>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $section['id']; ?>">
                                <button type="submit" name="delete" class="btn btn-danger">Delete Section</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-backdrop fade show"></div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                    deleteModal.show();
                    
                    document.querySelector('.modal-backdrop').addEventListener('click', function() {
                        window.location.href = '?page=about';
                    });
                });
            </script>
            <?php endif; ?>
            
            <!-- Sections Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th width="100">Type</th>
                            <th>English Title</th>
                            <th>Arabic Title</th>
                            <th width="150">Image</th>
                            <th width="100">Order</th>
                            <th width="200">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sections)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-info-circle fa-2x mb-3"></i><br>
                                        No sections found. Click "Add New Section" to get started.
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($sections as $section): ?>
                            <tr>
                                <td><?php echo $section['id']; ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo ucfirst($section['section_type']); ?></span>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($section['title_en']); ?></strong><br>
                                    <small class="text-muted"><?php echo substr(htmlspecialchars($section['content_en']), 0, 50); ?>...</small>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($section['title_ar']); ?></strong><br>
                                    <small class="text-muted" dir="rtl"><?php echo substr(htmlspecialchars($section['content_ar']), 0, 50); ?>...</small>
                                </td>
                                <td>
                                    <?php if ($section['image_path']): ?>
                                        <img src="../<?php echo htmlspecialchars($section['image_path']); ?>" 
                                             class="img-thumbnail" style="max-height: 60px; max-width: 60px; cursor: pointer;" 
                                             onclick="showImageModal('<?php echo htmlspecialchars($section['image_path']); ?>', '<?php echo htmlspecialchars($section['title_en']); ?>')">
                                    <?php else: ?>
                                        <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo $section['display_order']; ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal<?php echo $section['id']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="?page=about&action=delete&id=<?php echo $section['id']; ?>" 
                                           class="btn btn-outline-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Image Preview Modal -->
            <div class="modal fade" id="imagePreviewModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="imagePreviewTitle"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="" id="imagePreviewSrc" class="img-fluid" style="max-height: 70vh;">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Create Modal -->
            <div class="modal fade" id="createModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Add New Section</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" enctype="multipart/form-data" id="createForm">
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Section Type *</label>
                                        <select class="form-select" name="section_type" required>
                                            <option value="">Select Type</option>
                                            <option value="about">About Us</option>
                                            <option value="mission">Mission</option>
                                            <option value="vision">Vision & Values</option>
                                            <option value="custom">Custom Section</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Display Order *</label>
                                        <input type="number" class="form-control" name="display_order" 
                                               value="<?php echo $next_order; ?>" min="1" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">English Title *</label>
                                        <input type="text" class="form-control" name="title_en" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Arabic Title *</label>
                                        <input type="text" class="form-control" name="title_ar" dir="rtl" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">English Content *</label>
                                        <textarea class="form-control" name="content_en" rows="5" required></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Arabic Content *</label>
                                        <textarea class="form-control" name="content_ar" rows="5" dir="rtl" required></textarea>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Section Image (Optional)</label>
                                    <input type="file" class="form-control" name="image" id="createImage" accept="image/*">
                                    <small class="text-muted">Recommended size: 800x600px. Max file size: 2MB</small>
                                    <div id="createImagePreview" class="mt-2" style="display: none;">
                                        <img src="" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" name="create" class="btn btn-success">
                                    Create Section
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Edit Modals -->
            <?php foreach ($sections as $section): ?>
            <div class="modal fade" id="editModal<?php echo $section['id']; ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Edit Section: <?php echo htmlspecialchars($section['title_en']); ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?php echo $section['id']; ?>">
                                <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($section['image_path']); ?>">
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Section Type</label>
                                        <select class="form-select" name="section_type" required>
                                            <option value="about" <?php echo $section['section_type'] == 'about' ? 'selected' : ''; ?>>About Us</option>
                                            <option value="mission" <?php echo $section['section_type'] == 'mission' ? 'selected' : ''; ?>>Mission</option>
                                            <option value="vision" <?php echo $section['section_type'] == 'vision' ? 'selected' : ''; ?>>Vision</option>
                                            <option value="values" <?php echo $section['section_type'] == 'values' ? 'selected' : ''; ?>>Vision</option>

											<option value="custom" <?php echo $section['section_type'] == 'custom' ? 'selected' : ''; ?>>Custom</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" class="form-control" name="display_order" 
                                               value="<?php echo $section['display_order']; ?>" min="1" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">English Title *</label>
                                        <input type="text" class="form-control" name="title_en" 
                                               value="<?php echo htmlspecialchars($section['title_en']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Arabic Title *</label>
                                        <input type="text" class="form-control" name="title_ar" 
                                               value="<?php echo htmlspecialchars($section['title_ar']); ?>" dir="rtl" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">English Content *</label>
                                        <textarea class="form-control" name="content_en" rows="5" required><?php echo htmlspecialchars($section['content_en']); ?></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Arabic Content *</label>
                                        <textarea class="form-control" name="content_ar" rows="5" dir="rtl" required><?php echo htmlspecialchars($section['content_ar']); ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Section Image</label>
                                    <?php if ($section['image_path']): ?>
                                        <div class="mb-2">
                                            <img src="../<?php echo htmlspecialchars($section['image_path']); ?>" 
                                                 class="img-thumbnail mb-2" style="max-height: 150px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImage<?php echo $section['id']; ?>">
                                                <label class="form-check-label" for="removeImage<?php echo $section['id']; ?>">
                                                    Remove current image
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" class="form-control" name="image" accept="image/*" id="editImage<?php echo $section['id']; ?>">
                                    <small class="text-muted">Upload new image to replace current one (optional)</small>
                                    <div id="editImagePreview<?php echo $section['id']; ?>" class="mt-2" style="display: none;">
                                        <img src="" class="img-thumbnail" style="max-height: 150px;">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" name="update" class="btn btn-primary">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <!-- Quick Stats Card -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Quick Stats</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded p-3 me-3">
                                    <i class="fas fa-layer-group fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($sections); ?></h5>
                                    <small class="text-muted">Total Sections</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-images fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $with_images = 0;
                                    foreach ($sections as $section) {
                                        if ($section['image_path']) $with_images++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $with_images; ?></h5>
                                    <small class="text-muted">With Images</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-3 me-3">
                                    <i class="fas fa-sort-amount-down fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $next_order - 1; ?></h5>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview for create modal
    document.getElementById('createImage').addEventListener('change', function(e) {
        const preview = document.getElementById('createImagePreview');
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail" style="max-height: 200px;">';
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
    
    // Image preview for edit modals
    <?php foreach ($sections as $section): ?>
    const editImg<?php echo $section['id']; ?> = document.getElementById('editImage<?php echo $section['id']; ?>');
    if (editImg<?php echo $section['id']; ?>) {
        editImg<?php echo $section['id']; ?>.addEventListener('change', function(e) {
            const preview = document.getElementById('editImagePreview<?php echo $section['id']; ?>');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail" style="max-height: 150px;">';
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    }
    <?php endforeach; ?>
    
    // Reset create form
    const createModal = document.getElementById('createModal');
    if (createModal) {
        createModal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('createForm').reset();
            document.getElementById('createImagePreview').style.display = 'none';
        });
    }
});

function showImageModal(imagePath, title) {
    document.getElementById('imagePreviewSrc').src = '../' + imagePath;
    document.getElementById('imagePreviewTitle').textContent = title;
    const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
    modal.show();
}

// Auto-dismiss alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>