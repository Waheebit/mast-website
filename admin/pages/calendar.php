<?php
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    /* ---------------- ADD EVENT ---------------- */
    if (isset($_POST['add_event'])) {
        $semester_title_en = $_POST['semester_title_en'];
        $semester_title_ar = $_POST['semester_title_ar'];
        $day_name_ar = $_POST['day_name_ar'];
        $gregorian_date = $_POST['gregorian_date'];
        $hijri_date = $_POST['hijri_date'];
        $gregorian_date_iso = $_POST['gregorian_date_iso'] ?? '';
        $hijri_date_iso = $_POST['hijri_date_iso'] ?? '';
        $event_description_ar = $_POST['event_description_ar'];
        $event_description_en = $_POST['event_description_en'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("INSERT INTO academic_calendar 
            (semester_title_en, semester_title_ar, day_name_ar, gregorian_date, hijri_date, 
             gregorian_date_iso, hijri_date_iso, event_description_ar, event_description_en, display_order) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $semester_title_en, $semester_title_ar, $day_name_ar, $gregorian_date, 
            $hijri_date, $gregorian_date_iso, $hijri_date_iso, $event_description_ar, $event_description_en, $order
        ]);
        
        echo '<script>window.location.href="?page=calendar&success=created";</script>';
        exit();
    } 
    
    /* ---------------- EDIT EVENT ---------------- */
    elseif (isset($_POST['edit_event'])) {
        $id = $_POST['id'];
        $semester_title_en = $_POST['semester_title_en'];
        $semester_title_ar = $_POST['semester_title_ar'];
        $day_name_ar = $_POST['day_name_ar'];
        $gregorian_date = $_POST['gregorian_date'];
        $hijri_date = $_POST['hijri_date'];
        $gregorian_date_iso = $_POST['gregorian_date_iso'] ?? '';
        $hijri_date_iso = $_POST['hijri_date_iso'] ?? '';
        $event_description_ar = $_POST['event_description_ar'];
        $event_description_en = $_POST['event_description_en'];
        $order = $_POST['display_order'];
        
        $stmt = $pdo->prepare("UPDATE academic_calendar SET 
            semester_title_en = ?, semester_title_ar = ?, day_name_ar = ?, gregorian_date = ?, 
            hijri_date = ?, gregorian_date_iso = ?, hijri_date_iso = ?, 
            event_description_ar = ?, event_description_en = ?, display_order = ? 
            WHERE id = ?");
        $stmt->execute([
            $semester_title_en, $semester_title_ar, $day_name_ar, $gregorian_date, 
            $hijri_date, $gregorian_date_iso, $hijri_date_iso, $event_description_ar, $event_description_en, $order, $id
        ]);
        
        echo '<script>window.location.href="?page=calendar&success=updated";</script>';
        exit();
    } 
    
    /* ---------------- DELETE EVENT ---------------- */
    elseif (isset($_POST['delete_event'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM academic_calendar WHERE id = ?");
        $stmt->execute([$id]);
        
        echo '<script>window.location.href="?page=calendar&success=deleted";</script>';
        exit();
    }
}

// Fetch all calendar events grouped by semester
$events = $pdo->query("SELECT * FROM academic_calendar ORDER BY gregorian_date_iso ASC, display_order ASC")->fetchAll();

// Group by semester
$semesters = [];
foreach ($events as $event) {
    $semester = $event['semester_title_ar'] ?: 'عام';
    if (!isset($semesters[$semester])) {
        $semesters[$semester] = [
            'title_ar' => $event['semester_title_ar'],
            'title_en' => $event['semester_title_en'],
            'events' => []
        ];
    }
    $semesters[$semester]['events'][] = $event;
}
?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="table-container">
            
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $messages = [
                    'created' => 'تمت إضافة الحدث بنجاح!',
                    'updated' => 'تم تحديث الحدث بنجاح!',
                    'deleted' => 'تم حذف الحدث بنجاح!'
                ];
                ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> 
                    <?php echo $messages[$_GET['success']] ?? 'تمت العملية بنجاح!'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-0">التقويم الأكاديمي</h4>
                    <p class="text-muted mb-0">Academic Calendar Management</p>
                </div>
                <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus-circle"></i> إضافة حدث جديد
                </button>
            </div>
            
            <?php if (empty($events)): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-calendar-alt fa-4x mb-3 text-muted"></i>
                    <h5>لا توجد أحداث في التقويم</h5>
                    <p>انقر على "إضافة حدث جديد" للبدء!</p>
                </div>
            <?php else: ?>
                
                <!-- Academic Calendar Display -->
                <?php foreach ($semesters as $semester_name => $semester_data): ?>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0" dir="rtl"><?php echo htmlspecialchars($semester_data['title_ar']); ?></h5>
                        <?php if ($semester_data['title_en']): ?>
                            <small><?php echo htmlspecialchars($semester_data['title_en']); ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0" dir="rtl">
                                <thead class="table-light">
                                    <tr>
                                        <th width="100">اليوم</th>
                                        <th width="150">التاريخ الميلادي</th>
                                        <th width="150">التاريخ الهجري</th>
                                        <th>البيان</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($semester_data['events'] as $event): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($event['day_name_ar']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($event['gregorian_date']); ?></td>
                                        <td><?php echo htmlspecialchars($event['hijri_date']); ?></td>
                                        <td><?php echo htmlspecialchars($event['event_description_ar']); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                                        data-bs-target="#editModal<?php echo $event['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal<?php echo $event['id']; ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
            <?php endif; ?>
            
            <!-- Quick Stats -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">إحصائيات سريعة</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded p-3 me-3">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($events); ?></h5>
                                    <small class="text-muted">إجمالي الأحداث</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-3 me-3">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo count($semesters); ?></h5>
                                    <small class="text-muted">عدد الفصول الدراسية</small>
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
                                    foreach ($events as $e) {
                                        if ($e['event_description_en']) $bilingual++;
                                    }
                                    ?>
                                    <h5 class="mb-0"><?php echo $bilingual; ?></h5>
                                    <small class="text-muted">أحداث ثنائية اللغة</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Event Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة حدث جديد للتقويم الأكاديمي</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="addForm">
                <div class="modal-body">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">عنوان الفصل الدراسي (عربي) *</label>
                            <input type="text" class="form-control" name="semester_title_ar" dir="rtl" required
                                   placeholder="الفصل الدراسي الأول للعام الجامعي 2024 – 2025م">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Semester Title (English)</label>
                            <input type="text" class="form-control" name="semester_title_en"
                                   placeholder="First Semester 2024-2025">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">اختر نوع التاريخ</label>
                            <select class="form-select" id="date_type">
                                <option value="gregorian">الميلادي</option>
                                <option value="hijri">الهجري</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">اليوم *</label>
                            <select class="form-select" name="day_name_ar" dir="rtl" required id="day_select">
                                <option value="">-- اختر اليوم --</option>
                                <option value="السبت">السبت</option>
                                <option value="الأحد">الأحد</option>
                                <option value="الإثنين">الإثنين</option>
                                <option value="الثلاثاء">الثلاثاء</option>
                                <option value="الأربعاء">الأربعاء</option>
                                <option value="الخميس">الخميس</option>
                                <option value="الجمعة">الجمعة</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3 gregorian_date_section">
                            <label class="form-label">التاريخ الميلادي *</label>
                            <input type="date" class="form-control" id="gregorian_date_input" required>
                            <input type="hidden" name="gregorian_date" id="gregorian_date_formatted">
                            <input type="hidden" name="gregorian_date_iso" id="gregorian_date_iso">
                        </div>
                        <div class="col-md-4 mb-3 hijri_date_section" style="display: none;">
                            <label class="form-label">التاريخ الهجري *</label>
                            <input type="text" class="form-control" id="hijri_date_input" dir="rtl"
                                   placeholder="1446-01-01 (سنة-شهر-يوم)">
                            <input type="hidden" name="hijri_date" id="hijri_date_formatted">
                            <input type="hidden" name="hijri_date_iso" id="hijri_date_iso">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">التاريخ المعادل</label>
                            <div class="form-control" id="equivalent_date" style="height: auto; min-height: 38px; padding: 6px 12px;">
                                <small class="text-muted">سيظهر التاريخ المعادل هنا</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>ملاحظة:</strong> اختر نوع التاريخ (الميلادي أو الهجري)، أدخل التاريخ وسيتم حساب التاريخ المعادل واليوم تلقائياً.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">البيان (عربي) *</label>
                            <textarea class="form-control" name="event_description_ar" rows="3" dir="rtl" required
                                      placeholder="بدء التسجيل للطلاب الجدد والحاليين"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (English)</label>
                            <textarea class="form-control" name="event_description_en" rows="3"
                                      placeholder="Registration begins for new and current students"></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ترتيب العرض</label>
                        <input type="number" class="form-control" name="display_order" value="1" min="1">
                        <small class="text-muted">الأرقام الأصغر تظهر أولاً</small>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_event" class="btn btn-custom">
                        <i class="fas fa-plus"></i> إضافة الحدث
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit & Delete Modals -->
<?php foreach ($events as $event): ?>
<!-- Edit Modal -->
<div class="modal fade" id="editModal<?php echo $event['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تعديل الحدث</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" class="editForm" data-id="<?php echo $event['id']; ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">عنوان الفصل الدراسي (عربي) *</label>
                            <input type="text" class="form-control" name="semester_title_ar" dir="rtl" required
                                   value="<?php echo htmlspecialchars($event['semester_title_ar']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Semester Title (English)</label>
                            <input type="text" class="form-control" name="semester_title_en"
                                   value="<?php echo htmlspecialchars($event['semester_title_en']); ?>">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">اختر نوع التاريخ</label>
                            <select class="form-select edit_date_type" data-id="<?php echo $event['id']; ?>">
                                <option value="gregorian">الميلادي</option>
                                <option value="hijri">الهجري</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">اليوم *</label>
                            <select class="form-select edit_day_select" name="day_name_ar" dir="rtl" required data-id="<?php echo $event['id']; ?>">
                                <option value="السبت" <?php echo $event['day_name_ar'] == 'السبت' ? 'selected' : ''; ?>>السبت</option>
                                <option value="الأحد" <?php echo $event['day_name_ar'] == 'الأحد' ? 'selected' : ''; ?>>الأحد</option>
                                <option value="الإثنين" <?php echo $event['day_name_ar'] == 'الإثنين' ? 'selected' : ''; ?>>الإثنين</option>
                                <option value="الثلاثاء" <?php echo $event['day_name_ar'] == 'الثلاثاء' ? 'selected' : ''; ?>>الثلاثاء</option>
                                <option value="الأربعاء" <?php echo $event['day_name_ar'] == 'الأربعاء' ? 'selected' : ''; ?>>الأربعاء</option>
                                <option value="الخميس" <?php echo $event['day_name_ar'] == 'الخميس' ? 'selected' : ''; ?>>الخميس</option>
                                <option value="الجمعة" <?php echo $event['day_name_ar'] == 'الجمعة' ? 'selected' : ''; ?>>الجمعة</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3 edit_gregorian_date_section">
                            <label class="form-label">التاريخ الميلادي</label>
                            <input type="date" class="form-control edit_gregorian_date_input" 
                                   data-id="<?php echo $event['id']; ?>"
                                   value="<?php echo htmlspecialchars($event['gregorian_date_iso'] ?? ''); ?>">
                            <input type="hidden" name="gregorian_date" id="edit_gregorian_date_<?php echo $event['id']; ?>" 
                                   value="<?php echo htmlspecialchars($event['gregorian_date']); ?>">
                            <input type="hidden" name="gregorian_date_iso" id="edit_gregorian_date_iso_<?php echo $event['id']; ?>" 
                                   value="<?php echo htmlspecialchars($event['gregorian_date_iso'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4 mb-3 edit_hijri_date_section" style="display: none;">
                            <label class="form-label">التاريخ الهجري</label>
                            <input type="text" class="form-control edit_hijri_date_input" dir="rtl" 
                                   data-id="<?php echo $event['id']; ?>"
                                   placeholder="1446-01-01 (سنة-شهر-يوم)"
                                   value="<?php echo htmlspecialchars($event['hijri_date_iso'] ?? ''); ?>">
                            <input type="hidden" name="hijri_date" id="edit_hijri_date_<?php echo $event['id']; ?>" 
                                   value="<?php echo htmlspecialchars($event['hijri_date']); ?>">
                            <input type="hidden" name="hijri_date_iso" id="edit_hijri_date_iso_<?php echo $event['id']; ?>" 
                                   value="<?php echo htmlspecialchars($event['hijri_date_iso'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">التاريخ المعادل</label>
                            <div class="form-control edit_equivalent_date" data-id="<?php echo $event['id']; ?>" 
                                 style="height: auto; min-height: 38px; padding: 6px 12px;">
                                <?php if ($event['hijri_date']): ?>
                                    <?php echo htmlspecialchars($event['hijri_date']); ?>
                                <?php else: ?>
                                    <small class="text-muted">سيظهر التاريخ المعادل هنا</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>ملاحظة:</strong> اختر نوع التاريخ (الميلادي أو الهجري)، أدخل التاريخ وسيتم حساب التاريخ المعادل واليوم تلقائياً.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">البيان (عربي) *</label>
                            <textarea class="form-control" name="event_description_ar" rows="3" dir="rtl" required><?php echo htmlspecialchars($event['event_description_ar']); ?></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description (English)</label>
                            <textarea class="form-control" name="event_description_en" rows="3"><?php echo htmlspecialchars($event['event_description_en']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ترتيب العرض</label>
                        <input type="number" class="form-control" name="display_order" 
                               value="<?php echo $event['display_order']; ?>" min="1">
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="edit_event" class="btn btn-warning">
                        <i class="fas fa-save"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal<?php echo $event['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" dir="rtl">
                <p>هل أنت متأكد من حذف هذا الحدث؟</p>
                <div class="alert alert-warning">
                    <strong><?php echo htmlspecialchars($event['event_description_ar']); ?></strong>
                    <br>
                    <small><?php echo htmlspecialchars($event['gregorian_date']); ?></small>
                </div>
                <p class="text-danger"><strong>هذا الإجراء لا يمكن التراجع عنه!</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                    <button type="submit" name="delete_event" class="btn btn-danger">
                        <i class="fas fa-trash"></i> حذف
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
// Arabic month names
const arabicMonths = [
    'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
    'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
];

const hijriMonths = [
    'محرم', 'صفر', 'ربيع الأول', 'ربيع الثاني', 'جمادى الأولى', 'جمادى الآخرة',
    'رجب', 'شعبان', 'رمضان', 'شوال', 'ذو القعدة', 'ذو الحجة'
];

const arabicDays = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];

// Format date to Arabic string
function formatGregorianToArabic(dateString) {
    const date = new Date(dateString + 'T12:00:00');
    const day = date.getDate();
    const month = arabicMonths[date.getMonth()];
    const year = date.getFullYear();
    return `${day} ${month} ${year}`;
}

// Get day name in Arabic
function getArabicDayName(date) {
    let d;
    if (typeof date === 'string') {
        d = new Date(date + 'T12:00:00');
    } else {
        d = new Date(date);
    }
    return arabicDays[d.getDay()];
}

// Improved Gregorian to Hijri conversion
function gregorianToHijri(gregorianDate) {
    const gDate = new Date(gregorianDate + 'T12:00:00');
    
    const year = gDate.getFullYear();
    const month = gDate.getMonth() + 1;
    const day = gDate.getDate();
    
    let jd = Math.floor((1461 * (year + 4800 + Math.floor((month - 14) / 12))) / 4) +
             Math.floor((367 * (month - 2 - 12 * (Math.floor((month - 14) / 12)))) / 12) -
             Math.floor((3 * (Math.floor((year + 4900 + Math.floor((month - 14) / 12)) / 100))) / 4) +
             day - 32075;
    
    const l = jd - 1948440 + 10632;
    const n = Math.floor((l - 1) / 10631);
    const l2 = l - 10631 * n + 354;
    const j = (Math.floor((10985 - l2) / 5316)) * (Math.floor((50 * l2) / 17719)) +
              (Math.floor(l2 / 5670)) * (Math.floor((43 * l2) / 15238));
    const l3 = l2 - (Math.floor((30 - j) / 15)) * (Math.floor((17719 * j) / 50)) -
               (Math.floor(j / 16)) * (Math.floor((15238 * j) / 43)) + 29;
    
    const hijriMonth = Math.floor((24 * l3) / 709);
    const hijriDay = l3 - Math.floor((709 * hijriMonth) / 24);
    const hijriYear = 30 * n + j - 30;
    
    const formatted = `${hijriDay} ${hijriMonths[hijriMonth - 1]} ${hijriYear}`;
    const numeric = `${hijriYear}-${String(hijriMonth).padStart(2, '0')}-${String(hijriDay).padStart(2, '0')}`;
    
    return {
        year: hijriYear,
        month: hijriMonth,
        day: hijriDay,
        formatted: formatted,
        numeric: numeric
    };
}

// Improved Hijri to Gregorian conversion
function hijriToGregorian(hijriInput) {
    const parts = hijriInput.split('-');
    if (parts.length !== 3) {
        throw new Error('Invalid Hijri date format. Use YYYY-MM-DD');
    }
    
    const hijriYear = parseInt(parts[0]);
    const hijriMonth = parseInt(parts[1]);
    const hijriDay = parseInt(parts[2]);
    
    const jd = Math.floor((11 * hijriYear + 3) / 30) +
               Math.floor(354 * hijriYear) +
               Math.floor(30 * hijriMonth) -
               Math.floor((hijriMonth - 1) / 2) +
               hijriDay + 1948440 - 385;
    
    const l = jd + 68569;
    const n = Math.floor((4 * l) / 146097);
    const l2 = l - Math.floor((146097 * n + 3) / 4);
    const i = Math.floor((4000 * (l2 + 1)) / 1461001);
    const l3 = l2 - Math.floor((1461 * i) / 4) + 31;
    const j = Math.floor((80 * l3) / 2447);
    const day = l3 - Math.floor((2447 * j) / 80);
    const l4 = Math.floor(j / 11);
    const month = j + 2 - 12 * l4;
    const year = 100 * (n - 49) + i + l4;
    
    const gregorianDate = new Date(year, month - 1, day, 12, 0, 0);
    const iso = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    const formattedGregorian = formatGregorianToArabic(iso);
    const formattedHijri = `${hijriDay} ${hijriMonths[hijriMonth - 1]} ${hijriYear}`;
    
    return {
        date: gregorianDate,
        formatted: formattedGregorian,
        iso: iso,
        hijriFormatted: formattedHijri
    };
}

// Reset add form
document.getElementById('addModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('addForm').reset();
    document.querySelector('.gregorian_date_section').style.display = 'block';
    document.querySelector('.hijri_date_section').style.display = 'none';
    document.getElementById('equivalent_date').innerHTML = '<small class="text-muted">سيظهر التاريخ المعادل هنا</small>';
});

// Switch date type in add modal
document.getElementById('date_type').addEventListener('change', function() {
    const type = this.value;
    
    if (type === 'gregorian') {
        document.querySelector('.gregorian_date_section').style.display = 'block';
        document.querySelector('.hijri_date_section').style.display = 'none';
        document.getElementById('gregorian_date_input').required = true;
        document.getElementById('hijri_date_input').required = false;
    } else {
        document.querySelector('.gregorian_date_section').style.display = 'none';
        document.querySelector('.hijri_date_section').style.display = 'block';
        document.getElementById('gregorian_date_input').required = false;
        document.getElementById('hijri_date_input').required = true;
    }
});

// Add Modal: Gregorian date changed
document.getElementById('gregorian_date_input').addEventListener('change', function() {
    const gregorianDate = this.value;
    
    if (!gregorianDate) return;
    
    try {
        // Save ISO date
        document.getElementById('gregorian_date_iso').value = gregorianDate;
        
        // Format Gregorian date
        const formattedGregorian = formatGregorianToArabic(gregorianDate);
        document.getElementById('gregorian_date_formatted').value = formattedGregorian;
        
        // Convert to Hijri
        const hijriResult = gregorianToHijri(gregorianDate);
        
        // Set Hijri dates
        document.getElementById('hijri_date_input').value = hijriResult.numeric;
        document.getElementById('hijri_date_formatted').value = hijriResult.formatted;
        document.getElementById('hijri_date_iso').value = hijriResult.numeric;
        
        // Set day of week
        const dayName = getArabicDayName(gregorianDate);
        document.getElementById('day_select').value = dayName;
        
        // Show equivalent date
        document.getElementById('equivalent_date').innerHTML = 
            `<strong>الهجري:</strong> ${hijriResult.formatted}`;
            
    } catch (error) {
        console.error('Error converting date:', error);
        alert('حدث خطأ في تحويل التاريخ.');
    }
});

// Add Modal: Hijri date changed
document.getElementById('hijri_date_input').addEventListener('change', function() {
    const hijriDate = this.value.trim();
    
    if (!hijriDate) return;
    
    const hijriRegex = /^\d{4}-\d{1,2}-\d{1,2}$/;
    if (!hijriRegex.test(hijriDate)) {
        alert('يرجى إدخال التاريخ الهجري بالصيغة الصحيحة: سنة-شهر-يوم');
        return;
    }
    
    try {
        // Save ISO date
        document.getElementById('hijri_date_iso').value = hijriDate;
        
        // Convert to Gregorian
        const gregorianResult = hijriToGregorian(hijriDate);
        
        // Set Gregorian dates
        document.getElementById('gregorian_date_input').value = gregorianResult.iso;
        document.getElementById('gregorian_date_formatted').value = gregorianResult.formatted;
        document.getElementById('gregorian_date_iso').value = gregorianResult.iso;
        
        // Set Hijri formatted
        document.getElementById('hijri_date_formatted').value = gregorianResult.hijriFormatted;
        
        // Set day of week
        const dayName = getArabicDayName(gregorianResult.date);
        document.getElementById('day_select').value = dayName;
        
        // Show equivalent date
        document.getElementById('equivalent_date').innerHTML = 
            `<strong>الميلادي:</strong> ${gregorianResult.formatted}`;
            
    } catch (error) {
        console.error('Error converting date:', error);
        alert('حدث خطأ في تحويل التاريخ.');
    }
});

// Edit Modals functionality
document.addEventListener('DOMContentLoaded', function() {
    // Edit modal date type switch
    document.querySelectorAll('.edit_date_type').forEach(select => {
        select.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const type = this.value;
            const form = this.closest('.editForm');
            
            if (type === 'gregorian') {
                form.querySelector('.edit_gregorian_date_section').style.display = 'block';
                form.querySelector('.edit_hijri_date_section').style.display = 'none';
            } else {
                form.querySelector('.edit_gregorian_date_section').style.display = 'none';
                form.querySelector('.edit_hijri_date_section').style.display = 'block';
            }
        });
    });
    
    // Edit modal: Gregorian date changed
    document.querySelectorAll('.edit_gregorian_date_input').forEach(input => {
        input.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const gregorianDate = this.value;
            
            if (!gregorianDate) return;
            
            try {
                // Save ISO date
                document.getElementById(`edit_gregorian_date_iso_${id}`).value = gregorianDate;
                
                const formattedGregorian = formatGregorianToArabic(gregorianDate);
                document.getElementById(`edit_gregorian_date_${id}`).value = formattedGregorian;
                
                const hijriResult = gregorianToHijri(gregorianDate);
                
                const hijriInput = document.querySelector(`.edit_hijri_date_input[data-id="${id}"]`);
                if (hijriInput) {
                    hijriInput.value = hijriResult.numeric;
                }
                document.getElementById(`edit_hijri_date_${id}`).value = hijriResult.formatted;
                document.getElementById(`edit_hijri_date_iso_${id}`).value = hijriResult.numeric;
                
                const dayName = getArabicDayName(gregorianDate);
                const daySelect = document.querySelector(`.edit_day_select[data-id="${id}"]`);
                if (daySelect) {
                    daySelect.value = dayName;
                }
                
                const equivalentDiv = document.querySelector(`.edit_equivalent_date[data-id="${id}"]`);
                if (equivalentDiv) {
                    equivalentDiv.innerHTML = `<strong>الهجري:</strong> ${hijriResult.formatted}`;
                }
                
            } catch (error) {
                console.error('Error converting date:', error);
            }
        });
    });
    
    // Edit modal: Hijri date changed
    document.querySelectorAll('.edit_hijri_date_input').forEach(input => {
        input.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const hijriDate = this.value.trim();
            
            if (!hijriDate) return;
            
            const hijriRegex = /^\d{4}-\d{1,2}-\d{1,2}$/;
            if (!hijriRegex.test(hijriDate)) {
                alert('يرجى إدخال التاريخ الهجري بالصيغة الصحيحة');
                return;
            }
            
            try {
                // Save ISO date
                document.getElementById(`edit_hijri_date_iso_${id}`).value = hijriDate;
                
                const gregorianResult = hijriToGregorian(hijriDate);
                
                const gregorianInput = document.querySelector(`.edit_gregorian_date_input[data-id="${id}"]`);
                if (gregorianInput) {
                    gregorianInput.value = gregorianResult.iso;
                }
                document.getElementById(`edit_gregorian_date_${id}`).value = gregorianResult.formatted;
                document.getElementById(`edit_gregorian_date_iso_${id}`).value = gregorianResult.iso;
                document.getElementById(`edit_hijri_date_${id}`).value = gregorianResult.hijriFormatted;
                
                const dayName = getArabicDayName(gregorianResult.date);
                const daySelect = document.querySelector(`.edit_day_select[data-id="${id}"]`);
                if (daySelect) {
                    daySelect.value = dayName;
                }
                
                const equivalentDiv = document.querySelector(`.edit_equivalent_date[data-id="${id}"]`);
                if (equivalentDiv) {
                    equivalentDiv.innerHTML = `<strong>الميلادي:</strong> ${gregorianResult.formatted}`;
                }
                
            } catch (error) {
                console.error('Error converting date:', error);
            }
        });
    });
});

// Auto-dismiss alerts
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(alert) {
        if (alert.classList.contains('alert-dismissible')) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    });
}, 5000);
</script>