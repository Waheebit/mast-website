<?php
// Handle form submissions
$root_path = dirname(__DIR__, 2);
$upload_base = $root_path . '/uploads/';
$upload_testimonials = $upload_base . 'testimonials/';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    /* ---------------- ADD TESTIMONIAL ---------------- */
    if (isset($_POST['add_testimonial'])) {
        $name_en = $_POST['name_en'];
        $name_ar = $_POST['name_ar'];
        $program_en = $_POST['program_en'];
        $program_ar = $_POST['program_ar'];
        $occupation_en = $_POST['occupation_en'];
        $occupation_ar = $_POST['occupation_ar'];
        $country_en = $_POST['country_en'];
        $country_ar = $_POST['country_ar'];
        $testimonial_en = $_POST['testimonial_en'];
        $testimonial_ar = $_POST['testimonial_ar'];
        $rating = $_POST['rating'];
        
        // Ensure upload directory exists
        if (!file_exists($upload_testimonials)) {
            mkdir($upload_testimonials, 0777, true);
        }
        
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($ext, $allowed)) {
                $filename = uniqid() . '.' . $ext;
                $target = $upload_testimonials . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image_path = 'testimonials/' . $filename;
                }
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO testimonials (student_name_en, student_name_ar, program_en, program_ar, 
                              occupation_en, occupation_ar, country_en, country_ar,
                              testimonial_en, testimonial_ar, image_path, rating) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $name_en, $name_ar, $program_en, $program_ar,
            $occupation_en, $occupation_ar, $country_en, $country_ar,
            $testimonial_en, $testimonial_ar, $image_path, $rating
        ]);
        
        echo '<script>window.location.href="?page=testimonials&success=created";</script>';
        exit();
        
    } 
    
    /* ---------------- EDIT TESTIMONIAL ---------------- */
    elseif (isset($_POST['edit_testimonial'])) {
        $id = $_POST['id'];
        $name_en = $_POST['name_en'];
        $name_ar = $_POST['name_ar'];
        $program_en = $_POST['program_en'];
        $program_ar = $_POST['program_ar'];
        $occupation_en = $_POST['occupation_en'];
        $occupation_ar = $_POST['occupation_ar'];
        $country_en = $_POST['country_en'];
        $country_ar = $_POST['country_ar'];
        $testimonial_en = $_POST['testimonial_en'];
        $testimonial_ar = $_POST['testimonial_ar'];
        $rating = $_POST['rating'];
        $current_image = $_POST['current_image'];
        
        $image_path = $current_image;
        
        // Remove image if requested
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == 1) {
            if ($current_image && file_exists($upload_base . $current_image)) {
                unlink($upload_base . $current_image);
            }
            $image_path = null;
        }
        
        // Upload new image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if ($current_image && file_exists($upload_base . $current_image)) {
                unlink($upload_base . $current_image);
            }
            
            if (in_array($ext, $allowed)) {
                $filename = uniqid() . '.' . $ext;
                $target = $upload_testimonials . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image_path = 'testimonials/' . $filename;
                }
            }
        }
        
        $stmt = $pdo->prepare("UPDATE testimonials SET 
                              student_name_en = ?, student_name_ar = ?, program_en = ?, program_ar = ?, 
                              occupation_en = ?, occupation_ar = ?, country_en = ?, country_ar = ?,
                              testimonial_en = ?, testimonial_ar = ?, image_path = ?, rating = ? 
                              WHERE id = ?");
        $stmt->execute([
            $name_en, $name_ar, $program_en, $program_ar,
            $occupation_en, $occupation_ar, $country_en, $country_ar,
            $testimonial_en, $testimonial_ar, $image_path, $rating, $id
        ]);
        
        echo '<script>window.location.href="?page=testimonials&success=updated";</script>';
        exit();
        
    } 
    
    /* ---------------- DELETE TESTIMONIAL ---------------- */
    elseif (isset($_POST['delete_testimonial'])) {
        $id = $_POST['id'];
        
        $stmt = $pdo->prepare("SELECT image_path FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        $image_path = $stmt->fetchColumn();
        
        if ($image_path && file_exists($upload_base . $image_path)) {
            unlink($upload_base . $image_path);
        }
        
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        
        echo '<script>window.location.href="?page=testimonials&success=deleted";</script>';
        exit();
    }
}

// Fetch all testimonials
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll();
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'Testimonial added successfully!',
                    'updated' => 'Testimonial updated successfully!',
                    'deleted' => 'Testimonial deleted successfully!'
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
                    <h4 class="mb-0">Testimonials Management</h4>
                    <p class="text-muted mb-0">Manage student testimonials and reviews</p>
                </div>
                <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> Add Testimonial
                </button>
            </div>
            
            <?php if (empty($testimonials)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-comment fa-4x mb-3 text-muted"></i>
                    <h5>No testimonials yet</h5>
                    <p>Click "Add Testimonial" button above to get started!</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($testimonials as $testimonial): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <?php if ($testimonial['image_path'] && file_exists($upload_base . $testimonial['image_path'])): ?>
                                        <img src="/site/uploads/<?php echo htmlspecialchars($testimonial['image_path']); ?>" 
                                             class="rounded-circle me-3"
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3"
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-user fa-2x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($testimonial['student_name_en']); ?></h6>
                                        <?php if ($testimonial['student_name_ar']): ?>
                                            <small class="text-muted d-block" dir="rtl"><?php echo htmlspecialchars($testimonial['student_name_ar']); ?></small>
                                        <?php endif; ?>
                                        
                                        <?php if ($testimonial['occupation_en']): ?>
                                            <small class="text-primary d-block"><?php echo htmlspecialchars($testimonial['occupation_en']); ?></small>
                                        <?php endif; ?>
                                        
                                        <?php if ($testimonial['program_en']): ?>
                                            <small class="text-muted d-block"><?php echo htmlspecialchars($testimonial['program_en']); ?></small>
                                        <?php endif; ?>
                                        
                                        <?php if ($testimonial['country_en']): ?>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($testimonial['country_en']); ?>
                                            </small>
                                        <?php endif; ?>
                                        
                                        <div class="text-warning mt-1">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= $testimonial['rating']): ?>
                                                    <i class="fas fa-star"></i>
                                                <?php else: ?>
                                                    <i class="far fa-star"></i>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                </div>
                                <p class="card-text small">
                                    <i class="fas fa-quote-left text-muted"></i>
                                    <?php echo htmlspecialchars(substr($testimonial['testimonial_en'], 0, 120)); ?>...
                                    <i class="fas fa-quote-right text-muted"></i>
                                </p>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="btn-group w-100">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $testimonial['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                            data-bs-target="#editModal<?php echo $testimonial['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal<?php echo $testimonial['id']; ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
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
                                    <i class="fas fa-comment fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($testimonials); ?></h5>
                                    <small class="text-muted">Total Testimonials</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $total_rating = 0;
                                    foreach ($testimonials as $t) {
                                        $total_rating += $t['rating'];
                                    }
                                    $avg_rating = count($testimonials) > 0 ? round($total_rating / count($testimonials), 1) : 0;
                                    ?>
                                    <h5 class="mb-0"><?php echo $avg_rating; ?></h5>
                                    <small class="text-muted">Average Rating</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded p-3 me-3">
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $five_star = 0;
                                    foreach ($testimonials as $t) {
                                        if ($t['rating'] == 5) $five_star++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $five_star; ?></h5>
                                    <small class="text-muted">5-Star Reviews</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-3 me-3">
                                    <i class="fas fa-images fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $with_photos = 0;
                                    foreach ($testimonials as $t) {
                                        if ($t['image_path']) $with_photos++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $with_photos; ?></h5>
                                    <small class="text-muted">With Photos</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Testimonial Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Testimonial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="addForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Name (English) *</label>
                            <input type="text" class="form-control" name="name_en" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Name (Arabic)</label>
                            <input type="text" class="form-control" name="name_ar" dir="rtl">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Occupation/Job Title (English)</label>
                            <input type="text" class="form-control" name="occupation_en" 
                                   placeholder="e.g., Software Engineer, Doctor">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Occupation/Job Title (Arabic)</label>
                            <input type="text" class="form-control" name="occupation_ar" dir="rtl"
                                   placeholder="مثال: مهندس برمجيات، طبيب">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program/Degree (English)</label>
                            <input type="text" class="form-control" name="program_en" 
                                   placeholder="e.g., Computer Science, MBA">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program/Degree (Arabic)</label>
                            <input type="text" class="form-control" name="program_ar" dir="rtl">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Country (English)</label>
                            <input type="text" class="form-control" name="country_en" 
                                   placeholder="e.g., United States, Saudi Arabia">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Country (Arabic)</label>
                            <input type="text" class="form-control" name="country_ar" dir="rtl"
                                   placeholder="مثال: الولايات المتحدة، السعودية">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Testimonial (English) *</label>
                            <textarea class="form-control" name="testimonial_en" rows="4" required></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Testimonial (Arabic)</label>
                            <textarea class="form-control" name="testimonial_ar" rows="4" dir="rtl"></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rating *</label>
                            <select class="form-select" name="rating" required>
                                <option value="5">★★★★★ (5 Stars)</option>
                                <option value="4">★★★★☆ (4 Stars)</option>
                                <option value="3">★★★☆☆ (3 Stars)</option>
                                <option value="2">★★☆☆☆ (2 Stars)</option>
                                <option value="1">★☆☆☆☆ (1 Star)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Photo</label>
                            <input type="file" class="form-control" name="image" id="addImage" accept="image/*">
                            <small class="text-muted">Optional - Square photo recommended</small>
                            <div id="addImagePreview" class="mt-2" style="display: none;"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_testimonial" class="btn btn-custom">
                        <i class="fas fa-plus"></i> Add Testimonial
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View, Edit & Delete Modals -->
<?php foreach ($testimonials as $testimonial): ?>
<!-- View Modal -->
<div class="modal fade" id="viewModal<?php echo $testimonial['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Testimonial Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <?php if ($testimonial['image_path'] && file_exists($upload_base . $testimonial['image_path'])): ?>
                        <img src="/site/uploads/<?php echo htmlspecialchars($testimonial['image_path']); ?>" 
                             class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                    <?php else: ?>
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 120px; height: 120px;">
                            <i class="fas fa-user fa-3x text-muted"></i>
                        </div>
                    <?php endif; ?>
                    
                    <h5><?php echo htmlspecialchars($testimonial['student_name_en']); ?></h5>
                    <?php if ($testimonial['student_name_ar']): ?>
                        <p class="text-muted" dir="rtl"><?php echo htmlspecialchars($testimonial['student_name_ar']); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($testimonial['occupation_en']): ?>
                        <p class="text-primary mb-1">
                            <i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($testimonial['occupation_en']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <?php if ($testimonial['program_en']): ?>
                        <p class="text-muted mb-1"><?php echo htmlspecialchars($testimonial['program_en']); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($testimonial['country_en']): ?>
                        <p class="text-muted">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($testimonial['country_en']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <div class="text-warning mb-3">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if ($i <= $testimonial['rating']): ?>
                                <i class="fas fa-star"></i>
                            <?php else: ?>
                                <i class="far fa-star"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <h6>English Testimonial:</h6>
                <p class="bg-light p-3 rounded">
                    <i class="fas fa-quote-left text-muted"></i>
                    <?php echo nl2br(htmlspecialchars($testimonial['testimonial_en'])); ?>
                    <i class="fas fa-quote-right text-muted"></i>
                </p>
                
                <?php if ($testimonial['testimonial_ar']): ?>
                    <h6>Arabic Testimonial:</h6>
                    <p class="bg-light p-3 rounded" dir="rtl">
                        <i class="fas fa-quote-left text-muted"></i>
                        <?php echo nl2br(htmlspecialchars($testimonial['testimonial_ar'])); ?>
                        <i class="fas fa-quote-right text-muted"></i>
                    </p>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal<?php echo $testimonial['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Testimonial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($testimonial['image_path']); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Name (English) *</label>
                            <input type="text" class="form-control" name="name_en" 
                                   value="<?php echo htmlspecialchars($testimonial['student_name_en']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Name (Arabic)</label>
                            <input type="text" class="form-control" name="name_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($testimonial['student_name_ar']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Occupation/Job Title (English)</label>
                            <input type="text" class="form-control" name="occupation_en" 
                                   value="<?php echo htmlspecialchars($testimonial['occupation_en']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Occupation/Job Title (Arabic)</label>
                            <input type="text" class="form-control" name="occupation_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($testimonial['occupation_ar']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program/Degree (English)</label>
                            <input type="text" class="form-control" name="program_en" 
                                   value="<?php echo htmlspecialchars($testimonial['program_en']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Program/Degree (Arabic)</label>
                            <input type="text" class="form-control" name="program_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($testimonial['program_ar']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Country (English)</label>
                            <input type="text" class="form-control" name="country_en" 
                                   value="<?php echo htmlspecialchars($testimonial['country_en']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Country (Arabic)</label>
                            <input type="text" class="form-control" name="country_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($testimonial['country_ar']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Testimonial (English) *</label>
                            <textarea class="form-control" name="testimonial_en" rows="4" required><?php echo htmlspecialchars($testimonial['testimonial_en']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Testimonial (Arabic)</label>
                            <textarea class="form-control" name="testimonial_ar" rows="4" dir="rtl"><?php echo htmlspecialchars($testimonial['testimonial_ar']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rating *</label>
                            <select class="form-select" name="rating" required>
                                <option value="5" <?php echo $testimonial['rating'] == 5 ? 'selected' : ''; ?>>★★★★★ (5 Stars)</option>
                                <option value="4" <?php echo $testimonial['rating'] == 4 ? 'selected' : ''; ?>>★★★★☆ (4 Stars)</option>
                                <option value="3" <?php echo $testimonial['rating'] == 3 ? 'selected' : ''; ?>>★★★☆☆ (3 Stars)</option>
                                <option value="2" <?php echo $testimonial['rating'] == 2 ? 'selected' : ''; ?>>★★☆☆☆ (2 Stars)</option>
                                <option value="1" <?php echo $testimonial['rating'] == 1 ? 'selected' : ''; ?>>★☆☆☆☆ (1 Star)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Photo</label>
                            <?php if ($testimonial['image_path'] && file_exists($upload_base . $testimonial['image_path'])): ?>
                                <div class="mb-2">
                                    <img src="/site/uploads/<?php echo htmlspecialchars($testimonial['image_path']); ?>" 
                                         class="img-thumbnail rounded-circle mb-2" style="max-height: 80px; max-width: 80px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1">
                                        <label class="form-check-label">Remove current photo</label>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="image" id="editImage<?php echo $testimonial['id']; ?>" accept="image/*">
                            <div id="editImagePreview<?php echo $testimonial['id']; ?>" class="mt-2" style="display: none;"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_testimonial" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal<?php echo $testimonial['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Are you sure you want to delete this testimonial?</p>
                <?php if ($testimonial['image_path'] && file_exists($upload_base . $testimonial['image_path'])): ?>
                    <img src="/site/uploads/<?php echo htmlspecialchars($testimonial['image_path']); ?>" 
                         class="rounded-circle mb-2" style="max-height: 80px; max-width: 80px;">
                <?php endif; ?>
                <p><strong><?php echo htmlspecialchars($testimonial['student_name_en']); ?></strong></p>
                <?php if ($testimonial['occupation_en']): ?>
                    <p class="text-muted"><?php echo htmlspecialchars($testimonial['occupation_en']); ?></p>
                <?php endif; ?>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                    <button type="submit" name="delete_testimonial" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
// Add form image preview
document.getElementById('addImage').addEventListener('change', function(e) {
    const preview = document.getElementById('addImagePreview');
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail rounded-circle" style="max-height: 100px; max-width: 100px;">';
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

// Edit form image previews
<?php foreach ($testimonials as $testimonial): ?>
const editImage<?php echo $testimonial['id']; ?> = document.getElementById('editImage<?php echo $testimonial['id']; ?>');
if (editImage<?php echo $testimonial['id']; ?>) {
    editImage<?php echo $testimonial['id']; ?>.addEventListener('change', function(e) {
        const preview = document.getElementById('editImagePreview<?php echo $testimonial['id']; ?>');
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail rounded-circle" style="max-height: 80px; max-width: 80px;">';
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
}
<?php endforeach; ?>

// Reset add form
document.getElementById('addModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('addForm').reset();
    document.getElementById('addImagePreview').style.display = 'none';
});

// Auto-dismiss alerts
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>