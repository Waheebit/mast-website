<?php
// Get admin info
$admin_id = $_SESSION['admin_id'] ?? 1;
$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        
        $stmt = $pdo->prepare("UPDATE admins SET full_name = ?, email = ? WHERE id = ?");
        $stmt->execute([$full_name, $email, $admin_id]);
        
        // Refresh admin data
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch();
        
        $_SESSION['admin_name'] = $full_name;
        $success = "Profile updated successfully!";
    } elseif (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Verify current password
        if (password_verify($current_password, $admin['password_hash'])) {
            if ($new_password === $confirm_password) {
                if (strlen($new_password) >= 6) {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $admin_id]);
                    
                    // Refresh admin data
                    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
                    $stmt->execute([$admin_id]);
                    $admin = $stmt->fetch();
                    
                    $success = "Password changed successfully!";
                } else {
                    $error = "New password must be at least 6 characters long!";
                }
            } else {
                $error = "New passwords do not match!";
            }
        } else {
            $error = "Current password is incorrect!";
        }
    }
}
?>

<div class="row">
    <div class="col-md-6">
        <div class="table-container">
            <h5>Profile Settings</h5>
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin['username']); ?>" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($admin['full_name'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin['role'] ?? 'Admin'); ?>" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Member Since</label>
                    <input type="text" class="form-control" value="<?php echo date('M d, Y', strtotime($admin['created_at'] ?? 'now')); ?>" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Last Login</label>
                    <input type="text" class="form-control" value="<?php echo $admin['last_login'] ? date('M d, Y g:i A', strtotime($admin['last_login'])) : 'Never'; ?>" disabled>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Account Status</label>
                    <input type="text" class="form-control" value="<?php echo $admin['is_active'] ? 'Active' : 'Inactive'; ?>" disabled>
                </div>
                
                <button type="submit" name="update_profile" class="btn btn-custom">
                    <i class="fas fa-save"></i> Update Profile
                </button>
            </form>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="table-container">
            <h5>Change Password</h5>
            
            <form method="POST" id="passwordForm">
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordField('current_password')">
                            <i class="fas fa-eye" id="current_password_icon"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordField('new_password')">
                            <i class="fas fa-eye" id="new_password_icon"></i>
                        </button>
                    </div>
                    <small class="text-muted">Minimum 6 characters</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordField('confirm_password')">
                            <i class="fas fa-eye" id="confirm_password_icon"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" name="change_password" class="btn btn-custom">
                    <i class="fas fa-key"></i> Change Password
                </button>
            </form>
        </div>
        
        <div class="table-container mt-4">
            <h5>System Information</h5>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                    <p><strong>Database:</strong> SQLite3</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Upload Max Size:</strong> <?php echo ini_get('upload_max_filesize'); ?></p>
                    <p><strong>Admin Users:</strong> <?php echo $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn(); ?></p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="../index.php" target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-external-link-alt"></i> View Website
                </a>
                <a href="?page=dashboard" class="btn btn-outline-secondary">
                    <i class="fas fa-tachometer-alt"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function togglePasswordField(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '_icon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Client-side password validation
document.getElementById('passwordForm').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('New passwords do not match!');
        return false;
    }
    
    if (newPassword.length < 6) {
        e.preventDefault();
        alert('New password must be at least 6 characters long!');
        return false;
    }
});
</script>