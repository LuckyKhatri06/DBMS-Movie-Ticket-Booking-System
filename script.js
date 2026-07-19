document.addEventListener('DOMContentLoaded', () => {

  // --- 1. Loading Animation & Page Transition ---
  const loadingOverlay = document.getElementById('loading-overlay');
  if (loadingOverlay) {
    setTimeout(() => {
      loadingOverlay.style.opacity = '0';
      setTimeout(() => {
        loadingOverlay.style.display = 'none';
      }, 500);
    }, 500); // Simulate network load
  }

  // --- 2. Sidebar Toggle ---
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('toggle-btn');
  
  if (sidebar && toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      if (window.innerWidth <= 768) {
        sidebar.classList.toggle('mobile-open');
      } else {
        sidebar.classList.toggle('collapsed');
      }
    });
  }

  // Close sidebar on mobile when clicking outside
  document.addEventListener('click', (e) => {
    if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('mobile-open')) {
      if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
        sidebar.classList.remove('mobile-open');
      }
    }
  });

  // --- 3. Dashboard Cards Count Animation ---
  const countElements = document.querySelectorAll('.stat-info .count');
  countElements.forEach(el => {
    const target = parseInt(el.getAttribute('data-target') || '0');
    const duration = 2000; // ms
    const frameRate = 1000 / 60;
    const totalFrames = Math.round(duration / frameRate);
    let currentFrame = 0;

    const counter = setInterval(() => {
      currentFrame++;
      const progress = currentFrame / totalFrames;
      const currentCount = Math.round(target * progress);
      el.textContent = currentCount;

      if (currentFrame === totalFrames) {
        clearInterval(counter);
        el.textContent = target;
      }
    }, frameRate);
  });

  // --- 4. Button Ripple Effect ---
  const buttons = document.querySelectorAll('.btn');
  buttons.forEach(btn => {
    btn.addEventListener('click', function(e) {
      let x = e.clientX - e.target.getBoundingClientRect().left;
      let y = e.clientY - e.target.getBoundingClientRect().top;
      
      let ripple = document.createElement('span');
      ripple.classList.add('ripple');
      ripple.style.left = `${x}px`;
      ripple.style.top = `${y}px`;
      
      this.appendChild(ripple);
      setTimeout(() => {
        ripple.remove();
      }, 600);
    });
  });

  // --- 5. Form Validation ---
  const bookingForm = document.getElementById('booking-form');
  if (bookingForm) {
    bookingForm.addEventListener('submit', (e) => {
      let isValid = true;
      const inputs = bookingForm.querySelectorAll('.form-control');
      
      inputs.forEach(input => {
        const errorEl = input.nextElementSibling;
        
        // Reset
        input.style.borderColor = 'var(--border-color)';
        if (errorEl && errorEl.classList.contains('form-error')) {
          errorEl.style.display = 'none';
        }

        // Empty Check
        if (input.hasAttribute('required') && !input.value.trim()) {
          showError(input, 'This field is required');
          isValid = false;
        } 
        // Seat Number format Check (e.g., A1 to Z99)
        else if (input.id === 'seatNumber' && input.value.trim() !== '') {
          const seatRegex = /^[A-Z][0-9]{1,2}$/i;
          if (!seatRegex.test(input.value.trim())) {
            showError(input, 'Invalid format (e.g., A1, B12)');
            isValid = false;
          }
        }
      });

      if (!isValid) {
        e.preventDefault(); // Stop submission if invalid
        showToast('Please fix the errors in the form.', 'error');
      }
      // If valid, allow standard form submission to PHP backend
    });
  }

  function showError(input, message) {
    input.style.borderColor = 'var(--danger)';
    let errorEl = input.nextElementSibling;
    if (!errorEl || !errorEl.classList.contains('form-error')) {
      errorEl = document.createElement('div');
      errorEl.classList.add('form-error');
      input.parentNode.insertBefore(errorEl, input.nextSibling);
    }
    errorEl.textContent = message;
    errorEl.style.display = 'block';
  }

  // --- 6. Table Search / Filter ---
  const searchInput = document.getElementById('search-table');
  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      const term = e.target.value.toLowerCase();
      const rows = document.querySelectorAll('.data-table tbody tr');
      
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(term)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
  }

  // --- 7. Delete Modal Confirmation ---
  const deleteModal = document.getElementById('delete-modal');
  const deleteBtns = document.querySelectorAll('.btn-delete');
  const cancelBtn = document.getElementById('cancel-delete');
  const confirmBtn = document.getElementById('confirm-delete');
  let rowToDelete = null;

  if (deleteModal) {
    deleteBtns.forEach(btn => {
      btn.addEventListener('click', function(e) {
        // If btn is part of a table row, remember it
        rowToDelete = this.closest('tr');
        deleteModal.classList.add('active');
      });
    });

    cancelBtn?.addEventListener('click', () => {
      deleteModal.classList.remove('active');
      rowToDelete = null;
    });

    confirmBtn?.addEventListener('click', () => {
      if (rowToDelete) {
        rowToDelete.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => {
          rowToDelete.remove();
          showToast('Booking deleted successfully!', 'success');
        }, 300);
      } else {
        // Fallback for standalone delete page
        showToast('Booking deleted successfully!', 'success');
      }
      deleteModal.classList.remove('active');
      rowToDelete = null;
    });
  }

  // --- 8. Toast Notifications ---
  window.showToast = function(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    toast.innerHTML = `<i class="fas ${icon}"></i> <span>${message}</span>`;
    
    container.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
      toast.classList.add('show');
    }, 10);

    // Remove after 3s
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => {
        toast.remove();
      }, 300);
    }, 3000);
  };

  // --- 9. Profile Settings Modal ---
  const profileModal = document.getElementById('profile-modal');
  const userProfileBtns = document.querySelectorAll('.user-profile');
  const closeProfileBtn = document.getElementById('close-profile-modal');
  const cancelProfileBtn = document.getElementById('cancel-profile-btn');
  const profileForm = document.getElementById('profile-settings-form');
  const avatarInput = document.getElementById('avatar-upload-input');
  const avatarPreview = document.getElementById('avatar-live-preview');
  const avatarIcon = document.getElementById('avatar-live-icon');

  function closeProfileModal() {
    if (profileModal) profileModal.classList.remove('active');
  }

  if (profileModal) {
    userProfileBtns.forEach(btn => {
      btn.addEventListener('click', () => profileModal.classList.add('active'));
    });
    
    closeProfileBtn?.addEventListener('click', closeProfileModal);
    cancelProfileBtn?.addEventListener('click', closeProfileModal);
    
    // Close on outside click
    profileModal.addEventListener('click', (e) => {
      if (e.target === profileModal) closeProfileModal();
    });

    // Live Preview
    if (avatarInput) {
      avatarInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
          const reader = new FileReader();
          reader.onload = function(e) {
            avatarPreview.src = e.target.result;
            avatarPreview.style.display = 'block';
            if (avatarIcon) avatarIcon.style.display = 'none';
          }
          reader.readAsDataURL(this.files[0]);
        }
      });
    }

    // AJAX Save
    if (profileForm) {
      profileForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const saveBtn = this.querySelector('button[type="submit"]');
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        saveBtn.disabled = true;

        const formData = new FormData(this);

        fetch('api-update-profile.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            // Update all profile elements on page instantly
            document.querySelectorAll('.user-name').forEach(el => el.textContent = data.name);
            
            if (data.avatar) {
              const avatarUrl = 'assets/' + data.avatar;
              document.querySelectorAll('.user-avatar').forEach(el => {
                el.innerHTML = `<img src="${avatarUrl}" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">`;
              });
            }
            
            showToast('Profile updated successfully!', 'success');
            closeProfileModal();
          } else {
            showToast('Error: ' + data.message, 'error');
          }
        })
        .catch(err => {
          console.error(err);
          showToast('An error occurred while saving.', 'error');
        })
        .finally(() => {
          saveBtn.innerHTML = originalText;
          saveBtn.disabled = false;
        });
      });
    }
  }

});
