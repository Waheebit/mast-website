<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_faq'])) {
        $question_en = $_POST['question_en'];
        $question_ar = $_POST['question_ar'];
        $answer_en = $_POST['answer_en'];
        $answer_ar = $_POST['answer_ar'];
        $category_en = $_POST['category_en'];
        $category_ar = $_POST['category_ar'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("INSERT INTO faqs (question_en, question_ar, answer_en, answer_ar, category_en, category_ar, display_order) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$question_en, $question_ar, $answer_en, $answer_ar, $category_en, $category_ar, $order]);
        
        echo '<script>window.location.href = "?page=faq&success=created";</script>';
        exit();
        
    } elseif (isset($_POST['edit_faq'])) {
        $id = $_POST['id'];
        $question_en = $_POST['question_en'];
        $question_ar = $_POST['question_ar'];
        $answer_en = $_POST['answer_en'];
        $answer_ar = $_POST['answer_ar'];
        $category_en = $_POST['category_en'];
        $category_ar = $_POST['category_ar'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("UPDATE faqs SET question_en = ?, question_ar = ?, answer_en = ?, answer_ar = ?, 
                              category_en = ?, category_ar = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$question_en, $question_ar, $answer_en, $answer_ar, $category_en, $category_ar, $order, $id]);
        
        echo '<script>window.location.href = "?page=faq&success=updated";</script>';
        exit();
        
    } elseif (isset($_POST['delete_faq'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM faqs WHERE id = ?");
        $stmt->execute([$id]);
        
        echo '<script>window.location.href = "?page=faq&success=deleted";</script>';
        exit();
    }
}

// Fetch all FAQs
$faqs = $pdo->query("SELECT * FROM faqs ORDER BY category_en, display_order")->fetchAll();

// Get unique categories
$categories_list = [];
foreach ($faqs as $faq) {
    if ($faq['category_en'] && !in_array($faq['category_en'], $categories_list)) {
        $categories_list[] = $faq['category_en'];
    }
}
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'FAQ added successfully!',
                    'updated' => 'FAQ updated successfully!',
                    'deleted' => 'FAQ deleted successfully!'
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
                    <h4 class="mb-0">FAQ Management</h4>
                    <p class="text-muted mb-0">Manage frequently asked questions</p>
                </div>
                <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> Add New FAQ
                </button>
            </div>
            
            <?php if (empty($faqs)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-question-circle fa-4x mb-3 text-muted"></i>
                    <h5>No FAQs yet</h5>
                    <p>Click "Add New FAQ" button above to get started!</p>
                </div>
            <?php else: ?>
                <?php
                // Group FAQs by category
                $categories = [];
                foreach ($faqs as $faq) {
                    $category = $faq['category_en'] ?: 'General';
                    if (!isset($categories[$category])) {
                        $categories[$category] = [];
                    }
                    $categories[$category][] = $faq;
                }
                
                foreach ($categories as $category_name => $category_faqs):
                ?>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-folder"></i> <?php echo htmlspecialchars($category_name); ?>
                            <span class="badge bg-light text-dark float-end"><?php echo count($category_faqs); ?> FAQs</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="accordion<?php echo preg_replace('/[^a-z0-9]/i', '', $category_name); ?>">
                            <?php foreach ($category_faqs as $index => $faq): ?>
                            <div class="accordion-item mb-2">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                            data-bs-target="#collapse<?php echo $faq['id']; ?>">
                                        <i class="fas fa-question-circle me-2"></i>
                                        <?php echo htmlspecialchars($faq['question_en']); ?>
                                    </button>
                                </h2>
                                <div id="collapse<?php echo $faq['id']; ?>" class="accordion-collapse collapse" 
                                     data-bs-parent="#accordion<?php echo preg_replace('/[^a-z0-9]/i', '', $category_name); ?>">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="text-muted">English Answer:</h6>
                                                <p><?php echo nl2br(htmlspecialchars($faq['answer_en'])); ?></p>
                                            </div>
                                            <?php if ($faq['answer_ar']): ?>
                                            <div class="col-md-6">
                                                <h6 class="text-muted">Arabic Answer:</h6>
                                                <p dir="rtl"><?php echo nl2br(htmlspecialchars($faq['answer_ar'])); ?></p>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <hr>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-sort"></i> Order: <?php echo $faq['display_order']; ?>
                                            </small>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                                        data-bs-target="#editModal<?php echo $faq['id']; ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal<?php echo $faq['id']; ?>">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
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
                                    <i class="fas fa-question-circle fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($faqs); ?></h5>
                                    <small class="text-muted">Total FAQs</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-folder fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($categories); ?></h5>
                                    <small class="text-muted">Categories</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-3 me-3">
                                    <i class="fas fa-language fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $bilingual = 0;
                                    foreach ($faqs as $f) {
                                        if ($f['answer_ar']) $bilingual++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $bilingual; ?></h5>
                                    <small class="text-muted">Bilingual FAQs</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add FAQ Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="addForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category (English) *</label>
                            <input type="text" class="form-control" name="category_en" required 
                                   list="categoryList" placeholder="e.g., Admissions, Fees, Programs">
                            <datalist id="categoryList">
                                <?php foreach ($categories_list as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category (Arabic)</label>
                            <input type="text" class="form-control" name="category_ar" dir="rtl">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Question (English) *</label>
                            <input type="text" class="form-control" name="question_en" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Question (Arabic)</label>
                            <input type="text" class="form-control" name="question_ar" dir="rtl">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Answer (English) *</label>
                            <textarea class="form-control" name="answer_en" rows="5" required></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Answer (Arabic)</label>
                            <textarea class="form-control" name="answer_ar" rows="5" dir="rtl"></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control" name="display_order" value="1" min="1">
                        <small class="text-muted">Lower numbers appear first within each category</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_faq" class="btn btn-custom">
                        <i class="fas fa-plus"></i> Add FAQ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit & Delete Modals -->
<?php foreach ($faqs as $faq): ?>
<!-- Edit Modal -->
<div class="modal fade" id="editModal<?php echo $faq['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $faq['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category (English) *</label>
                            <input type="text" class="form-control" name="category_en" 
                                   value="<?php echo htmlspecialchars($faq['category_en']); ?>" 
                                   list="categoryList" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category (Arabic)</label>
                            <input type="text" class="form-control" name="category_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($faq['category_ar']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Question (English) *</label>
                            <input type="text" class="form-control" name="question_en" 
                                   value="<?php echo htmlspecialchars($faq['question_en']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Question (Arabic)</label>
                            <input type="text" class="form-control" name="question_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($faq['question_ar']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Answer (English) *</label>
                            <textarea class="form-control" name="answer_en" rows="5" required><?php echo htmlspecialchars($faq['answer_en']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Answer (Arabic)</label>
                            <textarea class="form-control" name="answer_ar" rows="5" dir="rtl"><?php echo htmlspecialchars($faq['answer_ar']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control" name="display_order" 
                               value="<?php echo $faq['display_order']; ?>" min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_faq" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal<?php echo $faq['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this FAQ?</p>
                <div class="alert alert-warning">
                    <strong>Question:</strong><br>
                    <?php echo htmlspecialchars($faq['question_en']); ?>
                </div>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $faq['id']; ?>">
                    <button type="submit" name="delete_faq" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete FAQ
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