<?php require_once '../app/views/inc/public_header.php'; ?>
<style>
    body {
        background-color: #ffffff;
    }
</style>
<section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                <div class="d-flex justify-content-center py-4">
                    <a href="<?php echo URLROOT; ?>" class="logo d-flex align-items-center w-auto">
                        <img src="<?php echo URLROOT; ?>/assets/img/logo.jpg" alt="" style="max-height: 50px;">
                        <span style="color: #ca2a2aff;" class="d-none d-lg-block"><?php echo SITENAME; ?></span>
                    </a>
                </div><!-- End Logo -->

                <div class="card mb-3">

                    <div class="card-body">

                        <div class="pt-4 pb-2">
                            <h5 class="card-title text-center pb-0 fs-4">إنشاء حساب جديد</h5>
                            <p class="text-center small">أدخل بياناتك الشخصية لإنشاء الحساب</p>
                        </div>

                        <form id="register-form" action="<?php echo URLROOT; ?>/auth/register" method="post"
                            class="row g-3 needs-validation" novalidate>
                            <div class="col-12">
                                <label for="name" class="form-label">الاسم الكامل</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="name"
                                        class="form-control <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>"
                                        id="name" value="<?php echo $data['name']; ?>" required>
                                    <div class="invalid-feedback"><?php echo $data['name_err']; ?></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email"
                                        class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>"
                                        id="email" value="<?php echo $data['email']; ?>" required>
                                    <div class="invalid-feedback"><?php echo $data['email_err']; ?></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="password" class="form-label">كلمة المرور</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password"
                                        class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>"
                                        id="password" required>
                                    <div class="invalid-feedback"><?php echo $data['password_err']; ?></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="confirm_password" class="form-label">تأكيد كلمة المرور</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="confirm_password"
                                        class="form-control <?php echo (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>"
                                        id="confirm_password" required>
                                    <div class="invalid-feedback"><?php echo $data['confirm_password_err']; ?></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-primary w-100" type="submit">إنشاء الحساب</button>
                            </div>
                            <div class="col-12">
                                <p class="small mb-0">لديك حساب بالفعل؟ <a
                                        href="<?php echo URLROOT; ?>/auth/login">تسجيل الدخول</a></p>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Toast Container -->
<div id="toast-container" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

<script>
    // Toast Notification Function
    function showToast(message, type = 'success', title = '') {
        const toastContainer = document.getElementById('toast-container');
        if (!toastContainer) return;

        const toastId = 'toast-' + Date.now();
        let iconClass = 'bi-check-circle-fill text-success';
        let defaultTitle = 'نجح!';

        if (type === 'error') {
            iconClass = 'bi-x-circle-fill text-danger';
            defaultTitle = 'خطأ!';
        } else if (type === 'warning') {
            iconClass = 'bi-exclamation-triangle-fill text-warning';
            defaultTitle = 'تحذير!';
        } else if (type === 'info') {
            iconClass = 'bi-info-circle-fill text-info';
            defaultTitle = 'معلومة';
        }

        const toastHTML = `
        <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
          <div class="toast-header">
            <i class="bi ${iconClass} me-2"></i>
            <strong class="me-auto">${title || defaultTitle}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body">${message}</div>
        </div>
      `;

        toastContainer.insertAdjacentHTML('beforeend', toastHTML);
        const toastElement = document.getElementById(toastId);
        const bsToast = new bootstrap.Toast(toastElement, { autohide: true, delay: 4000 });
        bsToast.show();

        toastElement.addEventListener('hidden.bs.toast', () => toastElement.remove());
    }

    // AJAX handling for registration
    document.getElementById('register-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري التسجيل...';

        fetch('<?php echo URLROOT; ?>/auth/register', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'إنشاء الحساب';

                // Clear previous errors
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                document.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');

                if (data.status === 'success') {
                    showToast(data.message + ' جاري التحويل لتسجيل الدخول...', 'success');
                    this.reset();
                    setTimeout(() => {
                        window.location.href = '<?php echo URLROOT; ?>/auth/login';
                    }, 2000);
                } else if (data.status === 'error') {
                    if (data.errors) {
                        let hasFieldError = false;
                        for (const [key, value] of Object.entries(data.errors)) {
                            if (key.endsWith('_err') && value) {
                                const inputId = key.replace('_err', '');
                                const input = document.getElementById(inputId);
                                if (input) {
                                    hasFieldError = true;
                                    input.classList.add('is-invalid');
                                    let feedback = input.parentElement.querySelector('.invalid-feedback');
                                    if (feedback) feedback.innerText = value;
                                }
                            }
                        }
                        if (!hasFieldError) {
                            // Show first error as toast
                            const firstError = Object.values(data.errors).find(v => v);
                            if (firstError) showToast(firstError, 'error');
                        }
                    }
                    if (data.message) {
                        showToast(data.message, 'error');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'إنشاء الحساب';
                showToast('حدث خطأ في الاتصال بالخادم', 'error');
            });
    });
</script>

<?php require_once '../app/views/inc/footer.php'; ?>