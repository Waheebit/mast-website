<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle form submissions
$success = '';
$error = '';

// Handle ADD slider
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_slider'])) {
    $title_en = $_POST['title_en'] ?? '';
    $title_ar = $_POST['title_ar'] ?? '';
    $description_en = $_POST['description_en'] ?? '';
    $description_ar = $_POST['description_ar'] ?? '';
    $button_text_en = $_POST['button_text_en'] ?? 'Learn More';
    $button_text_ar = $_POST['button_text_ar'] ?? 'تعرف أكثر';
    $button_link = $_POST['button_link'] ?? '#about';
    $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
    $order = $_POST['display_order'] ?? 1;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../uploads/slider/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $file_name;
        
        // Check image type
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = 'slider/' . $file_name;
            } else {
                $error = "Error uploading file";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, GIF & WebP files are allowed";
        }
    } else {
        $error = "Please select an image file";
    }
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO slider (title_en, title_ar, description_en, description_ar, 
                                  button_text_en, button_text_ar, button_link, open_new_tab, image_path, is_active, display_order) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([$title_en, $title_ar, $description_en, $description_ar, 
                                     $button_text_en, $button_text_ar, $button_link, $open_new_tab, $image_path, $is_active, $order]);
            
            if ($result) {
                $success = "Slider added successfully!";
            } else {
                $error = "Database insert failed";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Handle EDIT slider
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_slider'])) {
    $id = $_POST['id'] ?? 0;
    $title_en = $_POST['title_en'] ?? '';
    $title_ar = $_POST['title_ar'] ?? '';
    $description_en = $_POST['description_en'] ?? '';
    $description_ar = $_POST['description_ar'] ?? '';
    $button_text_en = $_POST['button_text_en'] ?? 'Learn More';
    $button_text_ar = $_POST['button_text_ar'] ?? 'تعرف أكثر';
    $button_link = $_POST['button_link'] ?? '#about';
    $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
    $order = $_POST['display_order'] ?? 1;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    try {
        // Get old image path BEFORE any updates
        $old_stmt = $pdo->prepare("SELECT image_path FROM slider WHERE id = ?");
        $old_stmt->execute([$id]);
        $old_slider = $old_stmt->fetch();
        $old_image_path = $old_slider['image_path'] ?? '';
        
        // If new image uploaded
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $upload_dir = '../uploads/slider/';
            $file_name = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $upload_dir . $file_name;
            
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($imageFileType, $allowed_types)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $image_path = 'slider/' . $file_name;
                    
                    // Update with new image
                    $stmt = $pdo->prepare("UPDATE slider SET title_en = ?, title_ar = ?, description_en = ?, description_ar = ?, 
                                          button_text_en = ?, button_text_ar = ?, button_link = ?, open_new_tab = ?,
                                          image_path = ?, is_active = ?, display_order = ? WHERE id = ?");
                    $result = $stmt->execute([$title_en, $title_ar, $description_en, $description_ar, 
                                             $button_text_en, $button_text_ar, $button_link, $open_new_tab, $image_path, $is_active, $order, $id]);
                    
                    // Delete OLD image if exists and is different from new one
                    if ($old_image_path && $old_image_path !== $image_path && file_exists('../uploads/' . $old_image_path)) {
                        unlink('../uploads/' . $old_image_path);
                    }
                }
            }
        } else {
            // Update without changing image - use old image path
            $stmt = $pdo->prepare("UPDATE slider SET title_en = ?, title_ar = ?, description_en = ?, description_ar = ?, 
                                  button_text_en = ?, button_text_ar = ?, button_link = ?, open_new_tab = ?,
                                  is_active = ?, display_order = ? WHERE id = ?");
            $result = $stmt->execute([$title_en, $title_ar, $description_en, $description_ar, 
                                     $button_text_en, $button_text_ar, $button_link, $open_new_tab, $is_active, $order, $id]);
        }
        
        if ($result) {
            $success = "Slider updated successfully!";
        } else {
            $error = "Update failed";
        }
    } catch (PDOException $e) {
        $error = "Update error: " . $e->getMessage();
    }
}

// Handle DELETE slider
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_slider'])) {
    $id = $_POST['id'] ?? 0;
    if ($id > 0) {
        try {
            // Get image path first to delete the file
            $stmt = $pdo->prepare("SELECT image_path FROM slider WHERE id = ?");
            $stmt->execute([$id]);
            $slider = $stmt->fetch();
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM slider WHERE id = ?");
            $stmt->execute([$id]);
            
            // Delete image file
            if ($slider && !empty($slider['image_path']) && file_exists('../uploads/' . $slider['image_path'])) {
                unlink('../uploads/' . $slider['image_path']);
            }
            
            $success = "Slider deleted successfully!";
        } catch (PDOException $e) {
            $error = "Delete error: " . $e->getMessage();
        }
    }
}

// Handle TOGGLE active status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_active'])) {
    $id = $_POST['id'] ?? 0;
    if ($id > 0) {
        try {
            // Get current status
            $stmt = $pdo->prepare("SELECT is_active FROM slider WHERE id = ?");
            $stmt->execute([$id]);
            $current = $stmt->fetchColumn();
            $new_status = $current ? 0 : 1;
            
            $stmt = $pdo->prepare("UPDATE slider SET is_active = ? WHERE id = ?");
            $stmt->execute([$new_status, $id]);
            
            $success = "Status updated!";
        } catch (PDOException $e) {
            $error = "Toggle error: " . $e->getMessage();
        }
    }
}

// Fetch all slider items
try {
    $sliders = $pdo->query("SELECT * FROM slider ORDER BY display_order")->fetchAll();
} catch (PDOException $e) {
    $sliders = [];
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="table-container">
            <h5>Add New Slider</h5>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="sliderForm">
                <div class="mb-3">
                    <label class="form-label">Title (English) *</label>
                    <input type="text" class="form-control" name="title_en" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Title (Arabic)</label>
                    <input type="text" class="form-control" name="title_ar">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description (English)</label>
                    <textarea class="form-control" name="description_en" rows="2"></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description (Arabic)</label>
                    <textarea class="form-control" name="description_ar" rows="2"></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Button Text (English)</label>
                    <input type="text" class="form-control" name="button_text_en" value="Learn More" 
                           placeholder="e.g., Learn More, Apply Now, View Programs">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Button Text (Arabic)</label>
                    <input type="text" class="form-control" name="button_text_ar" value="تعرف أكثر" 
                           placeholder="e.g., تعرف أكثر, قدم الآن, شاهد البرامج">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Button Link</label>
                    <input type="text" class="form-control" name="button_link" value="#about" 
                           placeholder="e.g., #about, #programs, /apply.php, https://example.com">
                    <small class="text-muted">Use # for page sections or full URLs</small>
                </div>
                
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="open_new_tab" id="open_new_tab_add">
                        <label class="form-check-label" for="open_new_tab_add">
                            Open link in new tab
                        </label>
                    </div>
                    <small class="text-muted">Check this for external links</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Slider Image *</label>
                    <input type="file" class="form-control" name="image" accept="image/*" required 
                           onchange="previewImage(this, 'imagePreview')">
                    <small class="text-muted">Max 5MB. Recommended: 1920x600 pixels</small>
                    <div id="imagePreview" class="mt-2"></div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Display Order</label>
                    <input type="number" class="form-control" name="display_order" value="1" min="1">
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="is_active" id="is_active" checked>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
                
                <button type="submit" name="add_slider" class="btn btn-custom w-100">
                    <i class="fas fa-plus"></i> Add Slider
                </button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="table-container">
            <h5>Slider Items <span class="badge bg-primary"><?php echo count($sliders); ?></span></h5>
            
            <?php if (empty($sliders)): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> No slider items found.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title & Button</th>
                                <th>Status</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sliders as $slider): ?>
                            <tr>
                                <td><?php echo $slider['id']; ?></td>
                                <td>
                                    <?php if ($slider['image_path'] && file_exists('../uploads/' . $slider['image_path'])): ?>
                                        <img src="../uploads/<?php echo $slider['image_path']; ?>" 
                                             alt="Slider" 
                                             style="width: 100px; height: 60px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <div class="text-muted">No image</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($slider['title_en']); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo substr(htmlspecialchars($slider['description_en']), 0, 50); ?>...
                                    </small>
                                    <br>
                                    <small>
                                        <strong>Button:</strong> 
                                        <?php echo htmlspecialchars($slider['button_text_en'] ?? 'Learn More'); ?> → 
                                        <?php echo htmlspecialchars($slider['button_link'] ?? '#about'); ?>
                                        <?php if ($slider['open_new_tab'] ?? 0): ?>
                                            <i class="fas fa-external-link-alt text-primary" title="Opens in new tab"></i>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $slider['id']; ?>">
                                        <button type="submit" name="toggle_active" 
                                                class="btn btn-sm <?php echo $slider['is_active'] ? 'btn-success' : 'btn-secondary'; ?>">
                                            <?php echo $slider['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </button>
                                    </form>
                                </td>
                                <td><?php echo $slider['display_order']; ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <!-- Edit Button -->
                                        <button type="button" class="btn btn-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal<?php echo $slider['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        <!-- Delete Button -->
                                        <form method="POST" class="d-inline" 
                                              onsubmit="return confirm('Are you sure?');">
                                            <input type="hidden" name="id" value="<?php echo $slider['id']; ?>">
                                            <button type="submit" name="delete_slider" class="btn btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal<?php echo $slider['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <form method="POST" enctype="multipart/form-data">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Slider #<?php echo $slider['id']; ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" value="<?php echo $slider['id']; ?>">
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Title (English) *</label>
                                                            <input type="text" class="form-control" name="title_en" 
                                                                   value="<?php echo htmlspecialchars($slider['title_en']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Title (Arabic)</label>
                                                            <input type="text" class="form-control" name="title_ar" 
                                                                   value="<?php echo htmlspecialchars($slider['title_ar']); ?>">
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Description (English)</label>
                                                            <textarea class="form-control" name="description_en" rows="2"><?php echo htmlspecialchars($slider['description_en']); ?></textarea>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Description (Arabic)</label>
                                                            <textarea class="form-control" name="description_ar" rows="2"><?php echo htmlspecialchars($slider['description_ar']); ?></textarea>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Button Text (English)</label>
                                                            <input type="text" class="form-control" name="button_text_en" 
                                                                   value="<?php echo htmlspecialchars($slider['button_text_en'] ?? 'Learn More'); ?>">
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Button Text (Arabic)</label>
                                                            <input type="text" class="form-control" name="button_text_ar" 
                                                                   value="<?php echo htmlspecialchars($slider['button_text_ar'] ?? 'تعرف أكثر'); ?>">
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Button Link</label>
                                                            <input type="text" class="form-control" name="button_link" 
                                                                   value="<?php echo htmlspecialchars($slider['button_link'] ?? '#about'); ?>">
                                                            <small class="text-muted">Use # for page sections or full URLs</small>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" name="open_new_tab" 
                                                                       id="open_new_tab_edit_<?php echo $slider['id']; ?>"
                                                                       <?php echo ($slider['open_new_tab'] ?? 0) ? 'checked' : ''; ?>>
                                                                <label class="form-check-label" for="open_new_tab_edit_<?php echo $slider['id']; ?>">
                                                                    Open link in new tab
                                                                </label>
                                                            </div>
                                                            <small class="text-muted">Check this for external links</small>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Current Image:</label><br>
                                                            <?php if ($slider['image_path'] && file_exists('../uploads/' . $slider['image_path'])): ?>
                                                                <img src="../uploads/<?php echo $slider['image_path']; ?>" 
                                                                     style="max-width: 200px; max-height: 100px; object-fit: cover;"
                                                                     class="mb-2 rounded">
                                                                <br>
                                                            <?php endif; ?>
                                                            <label class="form-label">Change Image (Optional):</label>
                                                            <input type="file" class="form-control" name="image" accept="image/*">
                                                            <small class="text-muted">Leave empty to keep current image</small>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Display Order</label>
                                                            <input type="number" class="form-control" name="display_order" 
                                                                   value="<?php echo $slider['display_order']; ?>" min="1">
                                                        </div>
                                                        
                                                        <div class="mb-3 form-check">
                                                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active_<?php echo $slider['id']; ?>"
                                                                   <?php echo $slider['is_active'] ? 'checked' : ''; ?>>
                                                            <label class="form-check-label" for="is_active_<?php echo $slider['id']; ?>">Active</label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="edit_slider" class="btn btn-primary">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Image preview for add form
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <div class="border rounded p-2 bg-light">
                    <img src="${e.target.result}" class="img-fluid rounded" style="max-height: 150px;">
                    <div class="mt-1 small text-muted">
                        ${file.name} (${Math.round(file.size / 1024)} KB)
                    </div>
                </div>
            `;
        }
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}

// Form validation for add form
document.getElementById('sliderForm').addEventListener('submit', function(e) {
    const fileInput = this.querySelector('input[name="image"]');
    const maxSize = 5 * 1024 * 1024; // 5MB
    
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        if (file.size > maxSize) {
            e.preventDefault();
            alert('File size must be less than 5MB');
            return false;
        }
    }
    return true;
});

// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>