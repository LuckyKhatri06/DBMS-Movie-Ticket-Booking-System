<!-- Profile Settings Modal -->
<div class="modal-overlay" id="profile-modal">
    <div class="modal profile-settings-modal" style="max-width: 400px; text-align: center;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #fff; font-size: 1.4rem;">Profile Settings</h2>
            <button type="button" id="close-profile-modal" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.5rem; transition: color var(--transition-fast);">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="profile-settings-form" enctype="multipart/form-data">
            <div class="avatar-upload-container">
                <div class="avatar-preview-bubble" id="avatar-preview-container">
                    <?php if(!empty($admin_avatar)): ?>
                        <img src="assets/<?php echo htmlspecialchars($admin_avatar); ?>" id="avatar-live-preview" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <i class="fas fa-user-shield" id="avatar-live-icon"></i>
                        <img src="" id="avatar-live-preview" style="display:none; width: 100%; height: 100%; object-fit: cover;">
                    <?php endif; ?>
                </div>
                
                <div class="upload-btn-wrapper">
                    <button type="button" class="btn btn-secondary btn-sm" style="margin-top: 15px;">
                        <i class="fas fa-camera"></i> Change Picture
                    </button>
                    <input type="file" name="admin_avatar" id="avatar-upload-input" accept="image/png, image/jpeg, image/jpg, image/webp">
                </div>
            </div>

            <div class="form-group" style="text-align: left; margin-top: 25px;">
                <label class="form-label" for="admin_name">Admin Name</label>
                <input type="text" id="admin_name_input" name="admin_name" class="form-control" value="<?php echo htmlspecialchars($admin_name); ?>" required>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 25px;">
                <button type="button" class="btn btn-secondary" id="cancel-profile-btn" style="flex: 1; justify-content: center;">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Save Changes</button>
            </div>
        </form>
    </div>
</div>
