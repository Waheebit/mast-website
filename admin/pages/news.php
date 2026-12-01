<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_news'])) {
        $title_en = $_POST['title_en'];
        $title_ar = $_POST['title_ar'];
        $content_en = $_POST['content_en'];
        $content_ar = $_POST['content_ar'];
        $publish_date = $_POST['publish_date'];
        $button_url = $_POST['button_url'] ?? null;
        $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
        
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/news/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array(strtolower($file_extension), $allowed_types)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = 'news/' . $filename;
                }
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO news (title_en, title_ar, content_en, content_ar, image_path, publish_date, button_url, open_new_tab) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title_en, $title_ar, $content_en, $content_ar, $image_path, $publish_date, $button_url, $open_new_tab]);
        
        echo '<script>window.location.href = "?page=news&success=created";</script>';
        exit();
        
    } elseif (isset($_POST['edit_news'])) {
        $id = $_POST['id'];
        $title_en = $_POST['title_en'];
        $title_ar = $_POST['title_ar'];
        $content_en = $_POST['content_en'];
        $content_ar = $_POST['content_ar'];
        $publish_date = $_POST['publish_date'];
        $button_url = $_POST['button_url'] ?? null;
        $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
        $current_image = $_POST['current_image'];
        
        $image_path = $current_image;
        
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == 1) {
            if ($current_image && file_exists('../uploads/' . $current_image)) {
                unlink('../uploads/' . $current_image);
            }
            $image_path = null;
        }
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/news/';
            
            if ($current_image && file_exists('../uploads/' . $current_image)) {
                unlink('../uploads/' . $current_image);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array(strtolower($file_extension), $allowed_types)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = 'news/' . $filename;
                }
            }
        }
        
        $stmt = $pdo->prepare("UPDATE news SET title_en = ?, title_ar = ?, content_en = ?, content_ar = ?, 
                              image_path = ?, publish_date = ?, button_url = ?, open_new_tab = ? WHERE id = ?");
        $stmt->execute([$title_en, $title_ar, $content_en, $content_ar, $image_path, $publish_date, $button_url, $open_new_tab, $id]);
        
        echo '<script>window.location.href = "?page=news&success=updated";</script>';
        exit();
        
    } elseif (isset($_POST['delete_news'])) {
        $id = $_POST['id'];
        
        $stmt = $pdo->prepare("SELECT image_path FROM news WHERE id = ?");
        $stmt->execute([$id]);
        $image_path = $stmt->fetchColumn();
        
        if ($image_path && file_exists('../uploads/' . $image_path)) {
            unlink('../uploads/' . $image_path);
        }
        
        $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$id]);
        
        echo '<script>window.location.href = "?page=news&success=deleted";</script>';
        exit();
    }
}

// Fetch all news
$news = $pdo->query("SELECT * FROM news ORDER BY publish_date DESC")->fetchAll();

/**
 * Fix legacy content that was saved without proper paragraph/line breaks.
 * If content has no <p>, <br>, <li> or <ol> tags (i.e. everything is inline),
 * inject <br> after sentence-ending punctuation followed by Arabic/Latin text or <strong>.
 */
function formatNewsContent(string $html): string {
    if (empty($html)) return '';
    // If content already has block-level structure, return as-is
    if (preg_match('/<(p|br|ol|ul|li|div|h[1-6])[^>]*>/i', $html)) {
        return $html;
    }
    // No block tags — inject <br> after . followed by text or a tag
    $html = preg_replace('/\.(?=\S)/', '.<br>', $html);
    return $html;
}
?>

<!-- Quill.js CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">

<!-- Custom editor styles -->
<style>
/* Limit toolbar to only the buttons we want */
.ql-toolbar.ql-snow {
    border-radius: 6px 6px 0 0;
    background: #f8f9fa;
    border-color: #dee2e6;
}
.ql-container.ql-snow {
    border-radius: 0 0 6px 6px;
    border-color: #dee2e6;
    font-size: 14px;
}
.ql-editor {
    min-height: 120px;
    max-height: 300px;
    overflow-y: auto;
}
/* Fix Quill 1.x ordered/unordered lists — Bootstrap resets break Quill's counter CSS */
.ql-editor ol {
    padding-left: 1.5em !important;
    padding-right: 1.5em !important;
    list-style-type: decimal !important;
    counter-reset: none !important;
}
.ql-editor ul {
    padding-left: 1.5em !important;
    padding-right: 1.5em !important;
    list-style-type: disc !important;
}
.ql-editor li {
    list-style-type: inherit !important;
    padding-left: 0 !important;
}
.ql-editor li::before {
    display: none !important;
}
/* Quill 1.x wraps list items differently — target data-list attribute */
.ql-editor li[data-list="ordered"] {
    list-style-type: decimal !important;
    counter-increment: none !important;
}
.ql-editor li[data-list="bullet"] {
    list-style-type: disc !important;
}
/* RTL editor direction */
.ql-editor-rtl .ql-editor {
    direction: rtl;
    text-align: right;
}

/* Custom toolbar buttons — styled like native Quill buttons */
.ql-link-custom, .ql-unlink-custom {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    width: 28px !important;
    height: 24px !important;
    padding: 0 !important;
    cursor: pointer;
    color: #444;
    background: none;
    border: none;
}
.ql-link-custom {
    display: inline-flex !important;
}
/* unlink display is controlled by JS inline style */
.ql-link-custom:hover, .ql-unlink-custom:hover {
    color: #06c;
}
.ql-unlink-custom:hover {
    color: #dc3545;
}

/* News content display in view modal */
.news-content-preview {
    line-height: 1.8;
    font-size: 14px;
    word-break: break-word;
}
.news-content-preview p { margin-bottom: 0.6rem; }
.news-content-preview strong, .news-content-preview b { font-weight: 700; }
.news-content-preview ol, .news-content-preview ul {
    padding-right: 1.5rem;
    padding-left: 1.5rem;
    margin-bottom: 0.5rem;
}
.news-content-preview li { margin-bottom: 0.2rem; }
.news-content-preview table { border-collapse: collapse; width: 100%; margin: 8px 0; }
.news-content-preview td, .news-content-preview th {
    border: 1px solid #dee2e6;
    padding: 6px 10px;
}
.news-content-preview th { background: #f8f9fa; font-weight: 600; }
/* Headings inside Quill editor */
.ql-editor h1 { font-size: 1.8em; font-weight: 700; margin-bottom: 0.4rem; }
.ql-editor h2 { font-size: 1.4em; font-weight: 700; margin-bottom: 0.3rem; }
.ql-editor h3 { font-size: 1.2em; font-weight: 700; margin-bottom: 0.3rem; }

/* Headings in the news content preview */
.news-content-preview h1 { font-size: 1.8em; font-weight: 700; margin-bottom: 0.4rem; }
.news-content-preview h2 { font-size: 1.4em; font-weight: 700; margin-bottom: 0.3rem; }
.news-content-preview h3 { font-size: 1.2em; font-weight: 700; margin-bottom: 0.3rem; }

</style>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'News article added successfully!',
                    'updated' => 'News article updated successfully!',
                    'deleted' => 'News article deleted successfully!'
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
                    <h4 class="mb-0">News Management</h4>
                    <p class="text-muted mb-0">Manage news articles and announcements</p>
                </div>
                <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> Add News Article
                </button>
            </div>
            
            <?php if (empty($news)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-newspaper fa-4x mb-3 text-muted"></i>
                    <h5>No news articles yet</h5>
                    <p>Click "Add News Article" button above to get started!</p>
                </div>
            <?php else: ?>
                <!-- Cards View -->
                <div class="row mb-4">
                    <?php foreach ($news as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <?php if ($item['image_path'] && file_exists('../uploads/' . $item['image_path'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($item['image_path']); ?>" 
     class="card-img-top img-fluid" style="width: 100%; height: auto;">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center" style="min-height: 120px;">
                                    <i class="fas fa-image fa-4x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <h6 class="card-title"><?php echo htmlspecialchars($item['title_en']); ?></h6>
                                <?php if ($item['title_ar']): ?>
                                    <small class="text-muted d-block mb-2" dir="rtl"><?php echo htmlspecialchars($item['title_ar']); ?></small>
                                <?php endif; ?>
                                <p class="card-text text-muted small">
                                    <?php echo substr(strip_tags($item['content_en']), 0, 100); ?>...
                                </p>
                                <small class="text-muted d-block">
                                    <i class="fas fa-calendar"></i> 
                                    <?php echo date('M d, Y', strtotime($item['publish_date'])); ?>
                                </small>
                                <?php if (!empty($item['button_url'])): ?>
                                    <small class="text-primary d-block mt-1">
                                        <i class="fas fa-link"></i> Has Link
                                        <?php if ($item['open_new_tab']): ?>
                                            <i class="fas fa-external-link-alt" title="Opens in new tab"></i>
                                        <?php endif; ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="btn-group w-100">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $item['id']; ?>">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                            data-bs-target="#editModal<?php echo $item['id']; ?>">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal<?php echo $item['id']; ?>">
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
                                <th width="100">Image</th>
                                <th>Title</th>
                                <th width="150">Publish Date</th>
                                <th width="100">Link</th>
                                <th width="100">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($news as $item): ?>
                            <tr>
                                <td><?php echo $item['id']; ?></td>
                                <td>
                                    <?php if ($item['image_path'] && file_exists('../uploads/' . $item['image_path'])): ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($item['image_path']); ?>" 
                                             style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <i class="fas fa-image text-muted"></i>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['title_en']); ?></strong>
                                    <?php if ($item['title_ar']): ?>
                                        <br><small class="text-muted" dir="rtl"><?php echo htmlspecialchars($item['title_ar']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($item['publish_date'])); ?></td>
                                <td>
                                    <?php if (!empty($item['button_url'])): ?>
                                        <a href="<?php echo htmlspecialchars($item['button_url']); ?>" 
                                           target="<?php echo $item['open_new_tab'] ? '_blank' : '_self'; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="<?php echo htmlspecialchars($item['button_url']); ?>">
                                            <i class="fas fa-link"></i>
                                            <?php if ($item['open_new_tab']): ?>
                                                <i class="fas fa-external-link-alt ms-1"></i>
                                            <?php endif; ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                            data-bs-target="#viewModal<?php echo $item['id']; ?>">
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
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded p-3 me-3">
                                    <i class="fas fa-newspaper fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($news); ?></h5>
                                    <small class="text-muted">Total Articles</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-calendar fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $this_month = 0;
                                    foreach ($news as $n) {
                                        if (date('Y-m', strtotime($n['publish_date'])) == date('Y-m')) {
                                            $this_month++;
                                        }
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $this_month; ?></h5>
                                    <small class="text-muted">This Month</small>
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
                                    $with_images = 0;
                                    foreach ($news as $n) {
                                        if ($n['image_path']) $with_images++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $with_images; ?></h5>
                                    <small class="text-muted">With Images</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded p-3 me-3">
                                    <i class="fas fa-link fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $with_links = 0;
                                    foreach ($news as $n) {
                                        if (!empty($n['button_url'])) $with_links++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $with_links; ?></h5>
                                    <small class="text-muted">With Links</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================== ADD MODAL ===================== -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add News Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="addForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Title (English) *</label>
                            <input type="text" class="form-control" name="title_en" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Title (Arabic) *</label>
                            <input type="text" class="form-control" name="title_ar" dir="rtl">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Content (English) *</label>
                            <!-- Hidden textarea holds HTML value for form submission -->
                            <textarea name="content_en" id="addContentEn" style="display:none;"></textarea>
                            <div id="addEditorEn" class="quill-editor"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Content (Arabic)</label>
                            <textarea name="content_ar" id="addContentAr" style="display:none;"></textarea>
                            <div id="addEditorAr" class="quill-editor ql-editor-rtl"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Featured Image *</label>
                            <input type="file" class="form-control" name="image" id="addImage" accept="image/*" required>
                            <small class="text-muted">Recommended: 800x400px</small>
                            <div id="addImagePreview" class="mt-2" style="display: none;">
                                <img src="" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Publish Date *</label>
                            <input type="date" class="form-control" name="publish_date" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-9 mb-3">
                            <label class="form-label">Button URL (Optional)</label>
                            <input type="url" class="form-control" name="button_url" 
                                   placeholder="https://example.com or news-detail.php?id=1">
                            <small class="text-muted">Leave empty to use default news detail page.</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label d-block">Link Target</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="open_new_tab" id="addOpenNewTab" checked>
                                <label class="form-check-label" for="addOpenNewTab">Open in new tab</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_news" class="btn btn-custom">
                        <i class="fas fa-plus"></i> Add Article
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===================== VIEW / EDIT / DELETE MODALS ===================== -->
<?php foreach ($news as $item): ?>

<!-- View Modal -->
<div class="modal fade" id="viewModal<?php echo $item['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">News Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if ($item['image_path'] && file_exists('../uploads/' . $item['image_path'])): ?>
                  <img src="../uploads/<?php echo htmlspecialchars($item['image_path']); ?>" 
     class="img-fluid rounded mb-3" style="width: 100%; height: auto;">
                <?php endif; ?>
                
                <h4><?php echo htmlspecialchars($item['title_en']); ?></h4>
                <?php if ($item['title_ar']): ?>
                    <h5 class="text-muted" dir="rtl"><?php echo htmlspecialchars($item['title_ar']); ?></h5>
                <?php endif; ?>
                
                <p class="text-muted">
                    <i class="fas fa-calendar"></i> 
                    <?php echo date('F d, Y', strtotime($item['publish_date'])); ?>
                </p>
                
                <?php if (!empty($item['button_url'])): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-link"></i> 
                        <strong>Link:</strong> 
                        <a href="<?php echo htmlspecialchars($item['button_url']); ?>" 
                           target="<?php echo $item['open_new_tab'] ? '_blank' : '_self'; ?>">
                            <?php echo htmlspecialchars($item['button_url']); ?>
                        </a>
                        <?php if ($item['open_new_tab']): ?>
                            <span class="badge bg-primary">Opens in new tab</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Opens in same tab</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <hr>
                <h6>Content (English)</h6>
                <div class="news-content-preview">
                    <?php echo formatNewsContent($item['content_en'] ?? ''); ?>
                </div>
                
                <?php if ($item['content_ar']): ?>
                    <hr>
                    <h6>Content (Arabic)</h6>
                    <div class="news-content-preview" dir="rtl" style="text-align:right;">
                        <?php echo formatNewsContent($item['content_ar'] ?? ''); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal<?php echo $item['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit News Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="editForm<?php echo $item['id']; ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($item['image_path']); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title (English) *</label>
                            <input type="text" class="form-control" name="title_en" 
                                   value="<?php echo htmlspecialchars($item['title_en']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title (Arabic)</label>
                            <input type="text" class="form-control" name="title_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($item['title_ar']); ?>">
                        </div>
                    </div>
                    
                    <!-- Pass HTML content safely via JSON to avoid attribute escaping issues -->
                    <script>
                    window._newsContent = window._newsContent || {};
                    window._newsContent[<?php echo $item['id']; ?>] = {
                        en: <?php echo json_encode($item['content_en'] ?? ''); ?>,
                        ar: <?php echo json_encode($item['content_ar'] ?? ''); ?>
                    };
                    </script>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Content (English) *</label>
                            <textarea name="content_en" id="editContentEn<?php echo $item['id']; ?>" style="display:none;"></textarea>
                            <div id="editEditorEn<?php echo $item['id']; ?>" class="quill-editor"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Content (Arabic)</label>
                            <textarea name="content_ar" id="editContentAr<?php echo $item['id']; ?>" style="display:none;"></textarea>
                            <div id="editEditorAr<?php echo $item['id']; ?>" class="quill-editor ql-editor-rtl"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Featured Image</label>
                            <?php if ($item['image_path'] && file_exists('../uploads/' . $item['image_path'])): ?>
                                <div class="mb-2">
                                    <img src="../uploads/<?php echo htmlspecialchars($item['image_path']); ?>" 
                                         class="img-thumbnail mb-2" style="max-height: 150px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1">
                                        <label class="form-check-label">Remove current image</label>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="image" id="editImage<?php echo $item['id']; ?>" accept="image/*">
                            <div id="editImagePreview<?php echo $item['id']; ?>" class="mt-2" style="display: none;">
                                <img src="" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Publish Date *</label>
                            <input type="date" class="form-control" name="publish_date" 
                                   value="<?php echo $item['publish_date']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-9 mb-3">
                            <label class="form-label">Button URL (Optional)</label>
                            <input type="url" class="form-control" name="button_url" 
                                   value="<?php echo htmlspecialchars($item['button_url'] ?? ''); ?>"
                                   placeholder="https://example.com or news-detail.php?id=1">
                            <small class="text-muted">Leave empty to use default news detail page</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label d-block">Link Target</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="open_new_tab" 
                                       id="editOpenNewTab<?php echo $item['id']; ?>"
                                       <?php echo ($item['open_new_tab'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="editOpenNewTab<?php echo $item['id']; ?>">
                                    Open in new tab
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_news" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal<?php echo $item['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Are you sure you want to delete this news article?</p>
                <?php if ($item['image_path'] && file_exists('../uploads/' . $item['image_path'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($item['image_path']); ?>" 
                         class="img-thumbnail mb-2" style="max-height: 100px;">
                <?php endif; ?>
                <p><strong><?php echo htmlspecialchars($item['title_en']); ?></strong></p>
                <p class="text-danger"><strong>This action cannot be undone!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <button type="submit" name="delete_news" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- ===================== LINK DIALOG — Bootstrap modal (fixes focus trap) ===================== -->
<div class="modal fade" id="linkModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title mb-0"><i class="fas fa-link me-2"></i>Insert Link</h6>
                <button type="button" class="btn-close" id="linkModalClose"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">URL *</label>
                    <input type="text" class="form-control form-control-sm" id="linkUrl" placeholder="https://example.com">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Link Target</label>
                    <div class="d-flex gap-3 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="linkTarget" id="linkTargetBlank" value="_blank" checked>
                            <label class="form-check-label small" for="linkTargetBlank">
                                <i class="fas fa-external-link-alt me-1"></i>New tab
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="linkTarget" id="linkTargetSelf" value="_self">
                            <label class="form-check-label small" for="linkTargetSelf">
                                <i class="fas fa-window-maximize me-1"></i>Same tab
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" id="linkCancel">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary" id="linkConfirm">Insert Link</button>
            </div>
        </div>
    </div>
</div>



<!-- Shared toolbar template (hidden, cloned per editor) -->
<!-- Shared toolbar template (hidden, cloned per editor) -->
<div id="quillToolbarTemplate" style="display:none;">
    <span class="ql-formats">
        <select class="ql-header">
            <option value="1">H1</option>
            <option value="2">H2</option>
            <option value="3">H3</option>
            <option selected>Normal</option>
        </select>
    </span>
    <span class="ql-formats">
        <button class="ql-bold" title="Bold"></button>
    </span>
    <span class="ql-formats">
        <button class="ql-list" value="ordered" title="Ordered List"></button>
    </span>
    <span class="ql-formats">
        <button class="ql-link-custom" title="Insert / Edit Link">
            <i class="fas fa-link" style="font-size:12px;pointer-events:none;"></i>
        </button>
        <button class="ql-unlink-custom" title="Remove Link">
            <i class="fas fa-unlink" style="font-size:12px;pointer-events:none;"></i>
        </button>
    </span>
</div>

<!-- ===================== SCRIPTS ===================== -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Registry for all Quill instances
    const editors = [];
    let activeQuill = null;
    let savedRange  = null;

    // ---- Link dialog ----
    const linkModalEl = document.getElementById('linkModal');
    const linkBsModal = new bootstrap.Modal(linkModalEl, { backdrop: 'static', keyboard: false });
    const linkUrl     = document.getElementById('linkUrl');

    function openLinkDialog(quill, toolbarDiv) {
        activeQuill = quill;
        savedRange  = quill.getSelection();

        // Check if cursor is inside an existing link — prefill URL + target
        let existingUrl    = '';
        let existingTarget = '_blank';
        if (savedRange) {
            const [leaf] = quill.getLeaf(savedRange.index);
            if (leaf && leaf.parent && leaf.parent.domNode && leaf.parent.domNode.tagName === 'A') {
                const anchor = leaf.parent.domNode;
                existingUrl    = anchor.getAttribute('href') || '';
                existingTarget = anchor.getAttribute('target') || '_blank';
            }
        }

        linkUrl.value = existingUrl;
        const targetBlank = document.getElementById('linkTargetBlank');
        const targetSelf  = document.getElementById('linkTargetSelf');
        if (existingTarget === '_self') { targetSelf.checked = true; }
        else { targetBlank.checked = true; }

        linkBsModal.show();
        linkModalEl.addEventListener('shown.bs.modal', function handler() {
            linkUrl.focus();
            linkUrl.select(); // select existing URL so user can replace it easily
            linkModalEl.removeEventListener('shown.bs.modal', handler);
        });
    }

    function closeLinkDialog() {
        linkBsModal.hide();
        activeQuill = null;
        savedRange  = null;
    }

    document.getElementById('linkCancel').addEventListener('click', closeLinkDialog);
    document.getElementById('linkModalClose').addEventListener('click', closeLinkDialog);
document.getElementById('linkConfirm').addEventListener('click', function() {
    const url    = linkUrl.value.trim();
    const target = document.querySelector('input[name="linkTarget"]:checked').value;
    if (!url) { linkUrl.focus(); return; }

    if (activeQuill && savedRange) {
        // Restore the selection Quill lost when the modal took focus
        activeQuill.setSelection(savedRange);

        if (savedRange.length > 0) {
            // Text was selected — format it as a link
            activeQuill.format('link', url);
        } else {
            // No selection — check if cursor is inside an existing link
            const [leaf] = activeQuill.getLeaf(savedRange.index);
            const anchor = (leaf && leaf.parent && leaf.parent.domNode &&
                            leaf.parent.domNode.tagName === 'A')
                           ? leaf.parent.domNode : null;

            if (anchor) {
                // Editing existing link — just update href, don't recreate
                anchor.setAttribute('href', url);
                anchor.setAttribute('target', target);
                closeLinkDialog();
                return;
            } else {
                // Insert new link text at cursor
                activeQuill.insertText(savedRange.index, url, 'link', url);
                activeQuill.setSelection(savedRange.index + url.length);
            }
        }

        // Set target on the newly created/updated <a> tag
        // Use a short timeout so Quill finishes rendering the DOM first
  setTimeout(function() {
    // Re-apply target to ALL anchors matching this URL
    // because Quill may have re-rendered the node
    activeQuill.root.querySelectorAll('a[href="' + url.replace(/"/g, '\\"') + '"]')
        .forEach(function(a) {
            a.setAttribute('target', target);
            // Store on dataset as backup so syncEditors can read it
            a.dataset.target = target;
        });
}, 30);
    }

    closeLinkDialog();
});

    // ---- Editor factory ----
    function createEditor(containerId, textareaId, isRtl, initialHtml) {
        const container = document.getElementById(containerId);
        if (!container) return null;

        // Clone toolbar template
        const templateHTML = document.getElementById('quillToolbarTemplate').innerHTML;
        const toolbarDiv = document.createElement('div');
        toolbarDiv.innerHTML = templateHTML;
        container.parentNode.insertBefore(toolbarDiv, container);

        const quill = new Quill('#' + containerId, {
            theme: 'snow',
            modules: {
                toolbar: { container: toolbarDiv }
            }
        });

        // Wire custom buttons
        toolbarDiv.querySelector('.ql-link-custom').addEventListener('mousedown', function(e) {
            e.preventDefault();
            openLinkDialog(quill, toolbarDiv);
        });

        const unlinkBtn = toolbarDiv.querySelector('.ql-unlink-custom');
        if (unlinkBtn) {
            unlinkBtn.style.removeProperty('display');
            unlinkBtn.style.display = 'inline-flex';
            unlinkBtn.addEventListener('mousedown', function(e) {
                e.preventDefault();
                quill.format('link', false);
            });
        }

        if (initialHtml) quill.root.innerHTML = initialHtml;

        if (isRtl) {
            quill.root.setAttribute('dir', 'rtl');
            quill.root.style.textAlign = 'right';
        }

        editors.push({ quill, textareaId });
        return quill;
    }

    // ---- Sync editors to hidden textareas ----
function syncEditors() {
    editors.forEach(function(e) {
        const ta = document.getElementById(e.textareaId);
        if (!ta) return;

        const clone = e.quill.root.cloneNode(true);

        const liveAnchors  = e.quill.root.querySelectorAll('a[href]');
        const cloneAnchors = clone.querySelectorAll('a[href]');
        liveAnchors.forEach(function(a, i) {
            if (!cloneAnchors[i]) return;
            // Prefer target attribute, fall back to dataset
            const target = a.getAttribute('target') || a.dataset.target;
            if (target) cloneAnchors[i].setAttribute('target', target);
        });

        ta.value = clone.innerHTML;
    });
}
    // ---- Add form editors ----
    window.quillAddEn = createEditor('addEditorEn', 'addContentEn', false, '');
    window.quillAddAr = createEditor('addEditorAr', 'addContentAr', true,  '');

    document.getElementById('addForm').addEventListener('submit', syncEditors);

    // ---- Edit form editors (lazy init on modal open) ----
    <?php foreach ($news as $item): ?>
    (function() {
        const id      = <?php echo $item['id']; ?>;
        let   inited  = false;
        const modalEl = document.getElementById('editModal' + id);
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', function() {
            if (inited) return;
            inited = true;
            const stored = (window._newsContent && window._newsContent[id]) || {};
            createEditor('editEditorEn' + id, 'editContentEn' + id, false, stored.en || '');
            createEditor('editEditorAr' + id, 'editContentAr' + id, true,  stored.ar || '');
        });

        const form = document.getElementById('editForm' + id);
        if (form) form.addEventListener('submit', syncEditors);
    })();
    <?php endforeach; ?>

    // ---- Image previews ----
    document.getElementById('addImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(ev) {
            const p = document.getElementById('addImagePreview');
            p.innerHTML = '<img src="' + ev.target.result + '" class="img-thumbnail" style="max-height:200px;">';
            p.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    <?php foreach ($news as $item): ?>
    (function() {
        const el = document.getElementById('editImage<?php echo $item['id']; ?>');
        if (!el) return;
        el.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(ev) {
                const p = document.getElementById('editImagePreview<?php echo $item['id']; ?>');
                p.innerHTML = '<img src="' + ev.target.result + '" class="img-thumbnail" style="max-height:150px;">';
                p.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    })();
    <?php endforeach; ?>

    // ---- Reset Add modal on close ----
    document.getElementById('addModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('addForm').reset();
        document.getElementById('addImagePreview').style.display = 'none';
        if (window.quillAddEn) window.quillAddEn.root.innerHTML = '';
        if (window.quillAddAr) window.quillAddAr.root.innerHTML = '';
    });

    // ---- Auto-dismiss alerts ----
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(el) {
            try { new bootstrap.Alert(el).close(); } catch(e) {}
        });
    }, 5000);

});
</script>
