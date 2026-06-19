/* ============================================
   Urooj's User Authentication - script.js
   ============================================ */
 
document.addEventListener('DOMContentLoaded', () => {
 
  /* ---- Tab Switching ---- */
  const tabBtns   = document.querySelectorAll('.tab-btn');
  const panels    = document.querySelectorAll('.form-panel');
 
  function switchTab(target) {
    tabBtns.forEach(b => b.classList.toggle('active', b.dataset.tab === target));
    panels.forEach(p => p.classList.toggle('active', p.id === 'panel-' + target));
    clearAllAlerts();
  }
 
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => switchTab(btn.dataset.tab));
  });
 
  /* ---- Password Visibility Toggle ---- */
  document.querySelectorAll('.toggle-pw').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = btn.closest('.input-wrap').querySelector('input');
      const isText = input.type === 'text';
      input.type = isText ? 'password' : 'text';
      btn.innerHTML = isText
        ? eyeIcon()
        : eyeOffIcon();
      btn.setAttribute('aria-label', isText ? 'Show password' : 'Hide password');
    });
  });
 
  /* ---- Password Strength Meter ---- */
  const pwInput     = document.getElementById('signup-password');
  const pwStrength  = document.getElementById('pw-strength');
  const pwBars      = document.querySelectorAll('#pw-strength .pw-bar');
  const pwLabel     = document.getElementById('pw-label');
 
  if (pwInput) {
    pwInput.addEventListener('input', () => {
      const val = pwInput.value;
      if (!val) { pwStrength.classList.remove('visible'); return; }
      pwStrength.classList.add('visible');
      const score = getPasswordScore(val);
      updateStrengthUI(score);
    });
  }
 
  function getPasswordScore(pw) {
    let score = 0;
    if (pw.length >= 8)  score++;
    if (pw.length >= 12) score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    return score;
  }
 
  function updateStrengthUI(score) {
    const levels = ['', 'weak', 'weak', 'fair', 'strong', 'strong'];
    const labels = ['', 'Weak', 'Weak', 'Fair', 'Strong', 'Very Strong'];
    const active = levels[Math.min(score, 5)];
 
    pwBars.forEach((bar, i) => {
      bar.className = 'pw-bar';
      if (i < score) bar.classList.add(active);
    });
    pwLabel.textContent = labels[Math.min(score, 5)];
    pwLabel.style.color = active === 'weak' ? '#ef4444' : active === 'fair' ? '#f59e0b' : '#22c55e';
  }
 
  /* ---- Custom Checkbox init ---- */
  const cbInputs = document.querySelectorAll('.remember-wrap input[type="checkbox"]');
  cbInputs.forEach(cb => {
    cb.addEventListener('change', () => {});
  });
 
  /* ---- Login Form ---- */
  const loginForm = document.getElementById('login-form');
  loginForm && loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearFormErrors('login');
 
    const email    = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;
    let valid = true;
 
    if (!email) {
      showFieldError('login-email-err', 'Email address is required.');
      valid = false;
    } else if (!isValidEmail(email)) {
      showFieldError('login-email-err', 'Please enter a valid email address.');
      valid = false;
    }
    if (!password) {
      showFieldError('login-pw-err', 'Password is required.');
      valid = false;
    }
    if (!valid) return;
 
    setButtonLoading('btn-login', true);
 
    try {
      const fd = new FormData(loginForm);
      const res = await fetch('login.php', { method: 'POST', body: fd });
      const data = await res.json();
      setButtonLoading('btn-login', false);
 
      if (data.success) {
        showAlert('login-alert', data.message, 'success');
        showToast(data.message, true);
        loginForm.reset();
        // Redirect after short delay (replace with your dashboard URL)
        setTimeout(() => {
          window.location.href = 'dashboard.php';
        }, 1500);
      } else {
        showAlert('login-alert', data.message, 'error');
      }
    } catch {
      setButtonLoading('btn-login', false);
      showAlert('login-alert', 'Network error. Please check your connection.', 'error');
    }
  });
 
  /* ---- Signup Form ---- */
  const signupForm = document.getElementById('signup-form');
  signupForm && signupForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearFormErrors('signup');
 
    const name     = document.getElementById('signup-name').value.trim();
    const email    = document.getElementById('signup-email').value.trim();
    const password = document.getElementById('signup-password').value;
    const confirm  = document.getElementById('signup-confirm').value;
    let valid = true;
 
    if (!name) {
      showFieldError('signup-name-err', 'Full name is required.');
      valid = false;
    }
    if (!email) {
      showFieldError('signup-email-err', 'Email address is required.');
      valid = false;
    } else if (!isValidEmail(email)) {
      showFieldError('signup-email-err', 'Please enter a valid email address.');
      valid = false;
    }
    if (!password) {
      showFieldError('signup-pw-err', 'Password is required.');
      valid = false;
    } else if (password.length < 8) {
      showFieldError('signup-pw-err', 'Password must be at least 8 characters.');
      valid = false;
    }
    if (password !== confirm) {
      showFieldError('signup-confirm-err', 'Passwords do not match.');
      valid = false;
    }
    if (!valid) return;
 
    setButtonLoading('btn-signup', true);
 
    try {
      const fd = new FormData(signupForm);
      const res = await fetch('signup.php', { method: 'POST', body: fd });
      const data = await res.json();
      setButtonLoading('btn-signup', false);
 
      if (data.success) {
        showAlert('signup-alert', data.message, 'success');
        showToast(data.message, true);
        signupForm.reset();
        pwStrength && pwStrength.classList.remove('visible');
        setTimeout(() => switchTab('login'), 2000);
      } else {
        showAlert('signup-alert', data.message, 'error');
      }
    } catch {
      setButtonLoading('btn-signup', false);
      showAlert('signup-alert', 'Network error. Please check your connection.', 'error');
    }
  });
 
  /* ---- Forgot Password Modal ---- */
  const forgotLink    = document.getElementById('forgot-link');
  const modalOverlay  = document.getElementById('forgot-modal');
  const modalClose    = document.getElementById('modal-close');
  const forgotForm    = document.getElementById('forgot-form');
 
  forgotLink  && forgotLink.addEventListener('click',  (e) => { e.preventDefault(); modalOverlay.classList.add('open'); });
  modalClose  && modalClose.addEventListener('click',  () => modalOverlay.classList.remove('open'));
  modalOverlay && modalOverlay.addEventListener('click', (e) => { if (e.target === modalOverlay) modalOverlay.classList.remove('open'); });
 
  forgotForm && forgotForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('forgot-email').value.trim();
    if (!email || !isValidEmail(email)) {
      showAlert('forgot-alert', 'Please enter a valid email address.', 'error');
      return;
    }
    // In a real project, send the reset email here via AJAX to forgot_password.php
    showAlert('forgot-alert', 'If this email is registered, you\'ll receive a reset link shortly.', 'success');
    forgotForm.reset();
    setTimeout(() => modalOverlay.classList.remove('open'), 3000);
  });
 
  /* ---- Social Button Stubs ---- */
  document.querySelectorAll('.btn-social').forEach(btn => {
    btn.addEventListener('click', () => {
      showToast('Social login is not configured yet.', false);
    });
  });
 
  /* ============================================
     HELPERS
     ============================================ */
  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }
 
  function showFieldError(id, msg) {
    const el = document.getElementById(id);
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    const input = el.previousElementSibling?.querySelector('input');
    if (input) input.classList.add('error-input');
  }
 
  function clearFormErrors(prefix) {
    document.querySelectorAll(`#panel-${prefix} .field-error`).forEach(el => {
      el.classList.remove('show');
    });
    document.querySelectorAll(`#panel-${prefix} input`).forEach(el => {
      el.classList.remove('error-input');
    });
    const alertEl = document.getElementById(prefix + '-alert');
    if (alertEl) alertEl.classList.remove('show');
  }
 
  function clearAllAlerts() {
    document.querySelectorAll('.alert').forEach(el => el.classList.remove('show'));
    document.querySelectorAll('.field-error').forEach(el => el.classList.remove('show'));
    document.querySelectorAll('input').forEach(el => el.classList.remove('error-input'));
  }
 
  function showAlert(id, message, type) {
    const el = document.getElementById(id);
    if (!el) return;
    el.className = 'alert show ' + (type === 'success' ? 'alert-success' : 'alert-error');
    el.innerHTML = (type === 'success' ? checkIcon() : warnIcon()) + `<span>${message}</span>`;
  }
 
  function setButtonLoading(id, loading) {
    const btn = document.getElementById(id);
    if (!btn) return;
    btn.classList.toggle('loading', loading);
    btn.disabled = loading;
  }
 
  function showToast(message, success = true) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = 'toast' + (success ? ' toast-success' : '');
    toast.innerHTML = (success ? checkIcon() : warnIcon()) + `<span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
  }
 
  /* ---- SVG Icons ---- */
  function eyeIcon() {
    return `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>`;
  }
  function eyeOffIcon() {
    return `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>`;
  }
  function checkIcon() {
    return `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
  }
  function warnIcon() {
    return `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>`;
  }
});