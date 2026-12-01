<?php
// Create courses table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS courses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        department_name VARCHAR(100),
        department_name_ar VARCHAR(100),
        course_code VARCHAR(20) NOT NULL,
        course_title_en VARCHAR(200),
        course_title_ar VARCHAR(200),
        credit_hours INTEGER,
        prerequisite_code VARCHAR(20),
        prerequisite_note_en VARCHAR(200),
        prerequisite_note_ar VARCHAR(200),
        course_level VARCHAR(50),
        semester_no INTEGER,
        shared_course_note TEXT,
        description_en TEXT,
        description_ar TEXT,
        course_material TEXT,
        course_material_ar TEXT,
        supported_material TEXT,
        display_order INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // Table already exists
}

// Add display_order column if it doesn't exist
try {
    $pdo->exec("ALTER TABLE courses ADD COLUMN display_order INTEGER DEFAULT 1");
} catch (PDOException $e) {
    // Column already exists
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_course'])) {
        $stmt = $pdo->prepare("INSERT INTO courses (
            department_name, department_name_ar, course_code, course_title_en, course_title_ar,
            credit_hours, prerequisite_code, prerequisite_note_en, prerequisite_note_ar,
            course_level, semester_no, shared_course_note, description_en, description_ar,
            course_material, course_material_ar, supported_material, display_order
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $_POST['department_name'],
            $_POST['department_name_ar'],
            $_POST['course_code'],
            $_POST['course_title_en'],
            $_POST['course_title_ar'],
            $_POST['credit_hours'],
            $_POST['prerequisite_code'] ?: null,
            $_POST['prerequisite_note_en'],
            $_POST['prerequisite_note_ar'],
            $_POST['course_level'] ?: null,
            $_POST['semester_no'],
            $_POST['shared_course_note'],
            $_POST['description_en'],
            $_POST['description_ar'],
            $_POST['course_material'],
            $_POST['course_material_ar'],
            $_POST['supported_material'],
            $_POST['display_order']
        ]);
        
        echo '<script>window.location.href = "?page=courses&success=created";</script>';
        exit();
        
    } elseif (isset($_POST['edit_course'])) {
        $stmt = $pdo->prepare("UPDATE courses SET 
            department_name = ?, department_name_ar = ?, course_code = ?, 
            course_title_en = ?, course_title_ar = ?, credit_hours = ?,
            prerequisite_code = ?, prerequisite_note_en = ?, prerequisite_note_ar = ?,
            course_level = ?, semester_no = ?, shared_course_note = ?,
            description_en = ?, description_ar = ?, course_material = ?,
            course_material_ar = ?, supported_material = ?, display_order = ?,
            updated_at = CURRENT_TIMESTAMP
            WHERE id = ?");
        
        $stmt->execute([
            $_POST['department_name'],
            $_POST['department_name_ar'],
            $_POST['course_code'],
            $_POST['course_title_en'],
            $_POST['course_title_ar'],
            $_POST['credit_hours'],
            $_POST['prerequisite_code'] ?: null,
            $_POST['prerequisite_note_en'],
            $_POST['prerequisite_note_ar'],
            $_POST['course_level'] ?: null,
            $_POST['semester_no'],
            $_POST['shared_course_note'],
            $_POST['description_en'],
            $_POST['description_ar'],
            $_POST['course_material'],
            $_POST['course_material_ar'],
            $_POST['supported_material'],
            $_POST['display_order'],
            $_POST['id']
        ]);
        
        echo '<script>window.location.href = "?page=courses&success=updated";</script>';
        exit();
        
    } elseif (isset($_POST['delete_course'])) {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        
        echo '<script>window.location.href = "?page=courses&success=deleted";</script>';
        exit();
    }
}

// Fetch all courses
$courses = [];
try {
    $courses = $pdo->query("SELECT * FROM courses ORDER BY display_order, semester_no")->fetchAll();
} catch (PDOException $e) {
    // Table might not exist or have different structure
    $courses = [];
}

// Helper function for semester names
if (!function_exists('getCourseSemesterName')) {
    function getCourseSemesterName($semesterNo) {
        $semesters = [
            1 => ['en' => 'First Semester', 'ar' => 'الفصل الدراسي الأول'],
            2 => ['en' => 'Second Semester', 'ar' => 'الفصل الدراسي الثاني'],
            3 => ['en' => 'Third Semester', 'ar' => 'الفصل الدراسي الثالث'],
            4 => ['en' => 'Fourth Semester', 'ar' => 'الفصل الدراسي الرابع']
        ];
        return $semesters[$semesterNo] ?? ['en' => '-', 'ar' => '-'];
    }
}
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'Course created successfully!',
                    'updated' => 'Course updated successfully!',
                    'deleted' => 'Course deleted successfully!'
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
                    <h4 class="mb-0">Courses Management</h4>
                    <p class="text-muted mb-0">Manage course catalog and descriptions</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                    <i class="fas fa-plus-circle"></i> Add New Course
                </button>
            </div>
            
            <?php if (empty($courses)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i><br>
                    No courses found. Click "Add New Course" to get started.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th width="100">Code</th>
                                <th>Course Title</th>
                                <th width="120">Department</th>
                                <th width="80">Credits</th>
                                <th width="120">Semester</th>
                                <th width="100">Type</th>
                                <th width="80">Order</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                            <?php $semesterInfo = getCourseSemesterName($course['semester_no']); ?>
                            <tr>
                                <td><?php echo $course['id']; ?></td>
                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($course['course_code']); ?></span></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($course['course_title_en']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($course['course_title_ar']); ?></small>
                                </td>
                                <td>
                                    <small><?php echo htmlspecialchars($course['department_name']); ?></small><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($course['department_name_ar']); ?></small>
                                </td>
                                <td><span class="badge bg-success"><?php echo $course['credit_hours']; ?> hrs</span></td>
                                <td>
                                    <small><?php echo $semesterInfo['en']; ?></small><br>
                                    <small class="text-muted"><?php echo $semesterInfo['ar']; ?></small>
                                </td>
                                <td>
                                    <?php if ($course['shared_course_note']): ?>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($course['shared_course_note']); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo $course['display_order']; ?></span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-info" data-bs-toggle="modal" 
                                                data-bs-target="#viewCourseModal<?php echo $course['id']; ?>"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning" data-bs-toggle="modal" 
                                                data-bs-target="#editCourseModal<?php echo $course['id']; ?>"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteCourseModal<?php echo $course['id']; ?>"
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
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($courses); ?></h5>
                                    <small class="text-muted">Total Courses</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $total_credits = array_sum(array_column($courses, 'credit_hours'));
                                    ?>
                                    <h5 class="mb-0"><?php echo $total_credits; ?></h5>
                                    <small class="text-muted">Total Credit Hours</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-3 me-3">
                                    <i class="fas fa-building fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $departments = array_unique(array_column($courses, 'department_name'));
                                    ?>
                                    <h5 class="mb-0"><?php echo count($departments); ?></h5>
                                    <small class="text-muted">Departments</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded p-3 me-3">
                                    <i class="fas fa-share-alt fa-2x"></i>
                                </div>
                                <div>
                                    <?php
                                    $shared_courses = array_filter($courses, function($c) {
                                        return !empty($c['shared_course_note']);
                                    });
                                    ?>
                                    <h5 class="mb-0"><?php echo count($shared_courses); ?></h5>
                                    <small class="text-muted">Shared Courses</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <!-- Basic Information -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-info-circle me-2"></i>Basic Information</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Course Code *</label>
                            <input type="text" class="form-control" name="course_code" placeholder="e.g., MBA520" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Credit Hours *</label>
                            <input type="number" class="form-control" name="credit_hours" value="3" min="1" max="12" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Course Level</label>
                            <input type="text" class="form-control" name="course_level" placeholder="e.g., Graduate">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Title (English) *</label>
                            <input type="text" class="form-control" name="course_title_en" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Title (Arabic) *</label>
                            <input type="text" class="form-control" name="course_title_ar" dir="rtl" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department (English)</label>
                            <input type="text" class="form-control" name="department_name" placeholder="e.g., Business Administration">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department (Arabic)</label>
                            <input type="text" class="form-control" name="department_name_ar" dir="rtl" placeholder="e.g., إدارة الأعمال">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Semester & Prerequisites -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-calendar-alt me-2"></i>Semester & Prerequisites</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Semester *</label>
                            <select class="form-select" name="semester_no" required>
                                <option value="1">الفصل الدراسي الأول - First Semester</option>
                                <option value="2">الفصل الدراسي الثاني - Second Semester</option>
                                <option value="3">الفصل الدراسي الثالث - Third Semester</option>
                                <option value="4">الفصل الدراسي الرابع - Fourth Semester</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Course Nature</label>
                            <select class="form-select" name="shared_course_note">
                                <option value="">-- Select --</option>
                                <option value="مقرر عام">مقرر عام (General Course)</option>
							   <option value="مقرر مشترك">مقرر مشترك (Shared Course)</option>
                                <option value="مقرر تخصصي">مقرر تخصصي (Specialized Course)</option>
                                <option value="مقرر اختياري">مقرر اختياري (Elective Course)</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prerequisite Code</label>
                            <input type="text" class="form-control" name="prerequisite_code" placeholder="e.g., MBA510">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prerequisite Note (English)</label>
                            <input type="text" class="form-control" name="prerequisite_note_en" value="None">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prerequisite Note (Arabic)</label>
                            <input type="text" class="form-control" name="prerequisite_note_ar" dir="rtl" value="لا يوجد متطلبات قبلية">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Course Description -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-file-alt me-2"></i>Course Description</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (English)</label>
                            <textarea class="form-control" name="description_en" rows="5" placeholder="Enter course description in English..."></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (Arabic)</label>
                            <textarea class="form-control" name="description_ar" rows="5" dir="rtl" placeholder="أدخل وصف المقرر بالعربية..."></textarea>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Course Materials -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-book-open me-2"></i>Course Materials</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Material (English)</label>
                            <textarea class="form-control" name="course_material" rows="4" placeholder="Textbooks, references..."></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Material (Arabic)</label>
                            <textarea class="form-control" name="course_material_ar" rows="4" dir="rtl" placeholder="الكتب والمراجع..."></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Supported Materials</label>
                            <textarea class="form-control" name="supported_material" rows="3" placeholder="Additional resources..."></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" name="display_order" value="1" min="1">
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_course" class="btn btn-success">
                        <i class="fas fa-plus"></i> Add Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Course Modals -->
<?php foreach ($courses as $course): ?>
<?php $semesterInfo = getCourseSemesterName($course['semester_no']); ?>
<div class="modal fade" id="viewCourseModal<?php echo $course['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-book me-2"></i>
                    <?php echo htmlspecialchars($course['course_code']); ?> - Course Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Basic Info -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label class="text-muted small">Course Code</label>
                        <p class="mb-0"><span class="badge bg-primary fs-6"><?php echo htmlspecialchars($course['course_code']); ?></span></p>
                    </div>
                    <div class="col-md-3">
                        <label class="text-muted small">Credit Hours</label>
                        <p class="mb-0"><span class="badge bg-success fs-6"><?php echo $course['credit_hours']; ?> hours</span></p>
                    </div>
                    <div class="col-md-3">
                        <label class="text-muted small">Semester</label>
                        <p class="mb-0"><?php echo $semesterInfo['en']; ?></p>
                        <small class="text-muted"><?php echo $semesterInfo['ar']; ?></small>
                    </div>
                    <div class="col-md-3">
                        <label class="text-muted small">Course Nature</label>
                        <p class="mb-0">
                            <?php if ($course['shared_course_note']): ?>
                                <span class="badge bg-info"><?php echo htmlspecialchars($course['shared_course_note']); ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                
                <!-- Title -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Course Title (English)</label>
                        <p class="fw-bold"><?php echo htmlspecialchars($course['course_title_en']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Course Title (Arabic)</label>
                        <p class="fw-bold" dir="rtl"><?php echo htmlspecialchars($course['course_title_ar']); ?></p>
                    </div>
                </div>
                
                <!-- Department -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Department (English)</label>
                        <p><?php echo htmlspecialchars($course['department_name']) ?: '-'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Department (Arabic)</label>
                        <p dir="rtl"><?php echo htmlspecialchars($course['department_name_ar']) ?: '-'; ?></p>
                    </div>
                </div>
                
                <!-- Prerequisites -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Prerequisite (English)</label>
                        <p><?php echo htmlspecialchars($course['prerequisite_note_en']) ?: '-'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Prerequisite (Arabic)</label>
                        <p dir="rtl"><?php echo htmlspecialchars($course['prerequisite_note_ar']) ?: '-'; ?></p>
                    </div>
                </div>
                
                <hr>
                
                <!-- Description -->
                <h6 class="text-primary mb-3"><i class="fas fa-file-alt me-2"></i>Course Description</h6>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">English</label>
                        <div class="bg-light p-3 rounded" style="max-height: 200px; overflow-y: auto;">
                            <?php echo nl2br(htmlspecialchars($course['description_en'])) ?: '<span class="text-muted">No description</span>'; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Arabic</label>
                        <div class="bg-light p-3 rounded" dir="rtl" style="max-height: 200px; overflow-y: auto;">
                            <?php echo nl2br(htmlspecialchars($course['description_ar'])) ?: '<span class="text-muted">لا يوجد وصف</span>'; ?>
                        </div>
                    </div>
                </div>
                
                <?php if ($course['course_material'] || $course['course_material_ar']): ?>
                <hr>
                <h6 class="text-primary mb-3"><i class="fas fa-book-open me-2"></i>Course Materials</h6>
                <div class="row mb-3">
                    <?php if ($course['course_material']): ?>
                    <div class="col-md-6">
                        <label class="text-muted small">English</label>
                        <div class="bg-light p-3 rounded">
                            <?php echo nl2br(htmlspecialchars($course['course_material'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($course['course_material_ar']): ?>
                    <div class="col-md-6">
                        <label class="text-muted small">Arabic</label>
                        <div class="bg-light p-3 rounded" dir="rtl">
                            <?php echo nl2br(htmlspecialchars($course['course_material_ar'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($course['supported_material']): ?>
                <hr>
                <h6 class="text-primary mb-3"><i class="fas fa-folder-open me-2"></i>Supported Materials</h6>
                <div class="bg-light p-3 rounded">
                    <?php echo nl2br(htmlspecialchars($course['supported_material'])); ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <small class="text-muted me-auto">
                    Created: <?php echo $course['created_at']; ?>
                </small>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal" 
                        onclick="setTimeout(function(){ new bootstrap.Modal(document.getElementById('editCourseModal<?php echo $course['id']; ?>')).show(); }, 300);">
                    <i class="fas fa-edit"></i> Edit
                </button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Edit Course Modals -->
<?php foreach ($courses as $course): ?>
<div class="modal fade" id="editCourseModal<?php echo $course['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Course: <?php echo htmlspecialchars($course['course_code']); ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
                    
                    <!-- Basic Information -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-info-circle me-2"></i>Basic Information</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Course Code *</label>
                            <input type="text" class="form-control" name="course_code" 
                                   value="<?php echo htmlspecialchars($course['course_code']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Credit Hours *</label>
                            <input type="number" class="form-control" name="credit_hours" 
                                   value="<?php echo $course['credit_hours']; ?>" min="1" max="12" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Course Level</label>
                            <input type="text" class="form-control" name="course_level" 
                                   value="<?php echo htmlspecialchars($course['course_level']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Title (English) *</label>
                            <input type="text" class="form-control" name="course_title_en" 
                                   value="<?php echo htmlspecialchars($course['course_title_en']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Title (Arabic) *</label>
                            <input type="text" class="form-control" name="course_title_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($course['course_title_ar']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department (English)</label>
                            <input type="text" class="form-control" name="department_name" 
                                   value="<?php echo htmlspecialchars($course['department_name']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Department (Arabic)</label>
                            <input type="text" class="form-control" name="department_name_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($course['department_name_ar']); ?>">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Semester & Prerequisites -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-calendar-alt me-2"></i>Semester & Prerequisites</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Semester *</label>
                            <select class="form-select" name="semester_no" required>
                                <option value="1" <?php echo $course['semester_no'] == 1 ? 'selected' : ''; ?>>الفصل الدراسي الأول - First Semester</option>
                                <option value="2" <?php echo $course['semester_no'] == 2 ? 'selected' : ''; ?>>الفصل الدراسي الثاني - Second Semester</option>
                                <option value="3" <?php echo $course['semester_no'] == 3 ? 'selected' : ''; ?>>الفصل الدراسي الثالث - Third Semester</option>
                                <option value="4" <?php echo $course['semester_no'] == 4 ? 'selected' : ''; ?>>الفصل الدراسي الرابع - Fourth Semester</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Course Nature</label>
                            <select class="form-select" name="shared_course_note">
                                <option value="">-- Select --</option>
                                <option value="مقرر عام" <?php echo $course['shared_course_note'] == 'مقرر عام' ? 'selected' : ''; ?>>مقرر عام (General Course)</option>

                                <option value="مقرر مشترك" <?php echo $course['shared_course_note'] == 'مقرر مشترك' ? 'selected' : ''; ?>>مقرر مشترك (Shared Course)</option>
                                <option value="مقرر تخصصي" <?php echo $course['shared_course_note'] == 'مقرر تخصصي' ? 'selected' : ''; ?>>مقرر تخصصي (Specialized Course)</option>
                                <option value="مقرر اختياري" <?php echo $course['shared_course_note'] == 'مقرر اختياري' ? 'selected' : ''; ?>>مقرر اختياري (Elective Course)</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prerequisite Code</label>
                            <input type="text" class="form-control" name="prerequisite_code" 
                                   value="<?php echo htmlspecialchars($course['prerequisite_code']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prerequisite Note (English)</label>
                            <input type="text" class="form-control" name="prerequisite_note_en" 
                                   value="<?php echo htmlspecialchars($course['prerequisite_note_en']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prerequisite Note (Arabic)</label>
                            <input type="text" class="form-control" name="prerequisite_note_ar" dir="rtl"
                                   value="<?php echo htmlspecialchars($course['prerequisite_note_ar']); ?>">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Course Description -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-file-alt me-2"></i>Course Description</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (English)</label>
                            <textarea class="form-control" name="description_en" rows="5"><?php echo htmlspecialchars($course['description_en']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (Arabic)</label>
                            <textarea class="form-control" name="description_ar" rows="5" dir="rtl"><?php echo htmlspecialchars($course['description_ar']); ?></textarea>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Course Materials -->
                    <h6 class="mb-3 text-primary"><i class="fas fa-book-open me-2"></i>Course Materials</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Material (English)</label>
                            <textarea class="form-control" name="course_material" rows="4"><?php echo htmlspecialchars($course['course_material']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Material (Arabic)</label>
                            <textarea class="form-control" name="course_material_ar" rows="4" dir="rtl"><?php echo htmlspecialchars($course['course_material_ar']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Supported Materials</label>
                            <textarea class="form-control" name="supported_material" rows="3"><?php echo htmlspecialchars($course['supported_material']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" name="display_order" 
                                   value="<?php echo $course['display_order']; ?>" min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_course" class="btn btn-warning">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Delete Course Modals -->
<?php foreach ($courses as $course): ?>
<div class="modal fade" id="deleteCourseModal<?php echo $course['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this course?</p>
                <div class="alert alert-warning">
                    <strong><?php echo htmlspecialchars($course['course_code']); ?></strong> - 
                    <?php echo htmlspecialchars($course['course_title_en']); ?><br>
                    <small class="text-muted"><?php echo htmlspecialchars($course['course_title_ar']); ?></small>
                </div>
                <p class="text-danger mb-0"><strong><i class="fas fa-exclamation-circle me-1"></i>This action cannot be undone!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
                    <button type="submit" name="delete_course" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Course
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>