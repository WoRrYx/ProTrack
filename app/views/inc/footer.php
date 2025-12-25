</main><!-- End #main -->

<!-- ======= Footer ======= -->
<?php if (isset($_SESSION['user_id'])): ?>
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span><?php echo SITENAME; ?></span></strong>. All Rights Reserved
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>
<?php endif; ?>

<!-- Vendor JS Files -->
<script src="<?php echo URLROOT; ?>/assets/vendor/apexcharts/apexcharts.min.js"></script>
<script src="<?php echo URLROOT; ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo URLROOT; ?>/assets/vendor/chart.js/chart.umd.js"></script>
<script src="<?php echo URLROOT; ?>/assets/vendor/echarts/echarts.min.js"></script>
<script src="<?php echo URLROOT; ?>/assets/vendor/quill/quill.min.js"></script>
<script src="<?php echo URLROOT; ?>/assets/vendor/simple-datatables/simple-datatables.js"></script>
<script src="<?php echo URLROOT; ?>/assets/vendor/tinymce/tinymce.min.js"></script>
<script src="<?php echo URLROOT; ?>/assets/vendor/php-email-form/validate.js"></script>

<!-- Template Main JS File -->
<script src="<?php echo URLROOT; ?>/assets/js/main.js"></script>

<!-- Toast Notification Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
  <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header">
      <i class="bi bi-check-circle-fill text-success me-2" id="toast-icon"></i>
      <strong class="me-auto" id="toast-title">إشعار</strong>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body" id="toast-message">
      رسالة الإشعار
    </div>
  </div>
</div>

<script>
  // Global Toast Notification Function
  function showToast(message, type = 'success', title = '') {
    const toast = document.getElementById('liveToast');
    const toastIcon = document.getElementById('toast-icon');
    const toastTitle = document.getElementById('toast-title');
    const toastMessage = document.getElementById('toast-message');

    // Set icon and color based on type
    toastIcon.className = 'me-2';
    if (type === 'success') {
      toastIcon.className += ' bi bi-check-circle-fill text-success';
      toastTitle.textContent = title || 'نجح!';
    } else if (type === 'error') {
      toastIcon.className += ' bi bi-x-circle-fill text-danger';
      toastTitle.textContent = title || 'خطأ!';
    } else if (type === 'warning') {
      toastIcon.className += ' bi bi-exclamation-triangle-fill text-warning';
      toastTitle.textContent = title || 'تحذير!';
    } else if (type === 'info') {
      toastIcon.className += ' bi bi-info-circle-fill text-info';
      toastTitle.textContent = title || 'معلومة';
    }

    toastMessage.textContent = message;

    const bsToast = new bootstrap.Toast(toast, {
      autohide: true,
      delay: 4000
    });
    bsToast.show();
  }

  // Global API Fetch Helper with error handling
  async function fetchApi(url, options = {}) {
    try {
      const response = await fetch(url, options);
      const text = await response.text();

      // Try to parse as JSON
      try {
        return JSON.parse(text);
      } catch (e) {
        // Not JSON, show the actual error
        console.error('Server returned non-JSON response:', text.substring(0, 500));
        showToast('خطأ من الخادم: ' + (text.substring(0, 100) || 'استجابة غير صالحة'), 'error');
        throw new Error('Invalid JSON response');
      }
    } catch (error) {
      if (error.message !== 'Invalid JSON response') {
        console.error('Fetch error:', error);
        showToast('خطأ في الاتصال: ' + error.message, 'error');
      }
      throw error;
    }
  }
</script>

</body>

</html>