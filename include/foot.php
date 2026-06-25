<?php
/**
 * B1sTeam WebMaNguon V4 — Footer Include
 * Phát Triển Bởi: Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam
 */

// Page timing
$page_time_ms = round((microtime(true) - ($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true))) * 1000, 2);
?>

<!-- ============================================================ -->
<!-- FOOTER V4                                                     -->
<!-- ============================================================ -->
<footer class="b1s-footer" role="contentinfo">
  <div class="b1s-footer-inner">
    <div class="b1s-footer-grid">

      <!-- Brand Column -->
      <div class="b1s-footer-brand">
        <a href="/" aria-label="<?= THANHDIEU($TD->Setting('name-site')) ?>">
          <img src="/<?= __IMG__ ?>/logo.png" alt="Logo <?= THANHDIEU($TD->Setting('name-site')) ?>" height="36" loading="lazy">
        </a>
        <p class="b1s-footer-desc"><?= THANHDIEU($TD->Setting('description')) ?></p>
        <div class="b1s-footer-socials">
          <?php if ($TD->Setting('social-facebook')) : ?>
          <a href="<?= THANHDIEU($TD->Setting('social-facebook')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <i class="ri-facebook-fill" aria-hidden="true"></i>
          </a>
          <?php endif; ?>
          <?php if ($TD->Setting('social-youtube')) : ?>
          <a href="<?= THANHDIEU($TD->Setting('social-youtube')) ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
            <i class="ri-youtube-fill" aria-hidden="true"></i>
          </a>
          <?php endif; ?>
          <?php if ($TD->Setting('social-tiktok')) : ?>
          <a href="<?= THANHDIEU($TD->Setting('social-tiktok')) ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
            <i class="ri-tiktok-fill" aria-hidden="true"></i>
          </a>
          <?php endif; ?>
          <?php if ($TD->Setting('social-github')) : ?>
          <a href="<?= THANHDIEU($TD->Setting('social-github')) ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
            <i class="ri-github-fill" aria-hidden="true"></i>
          </a>
          <?php endif; ?>
          <?php if ($TD->Setting('social-discord')) : ?>
          <a href="<?= THANHDIEU($TD->Setting('social-discord')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Discord">
            <i class="ri-discord-fill" aria-hidden="true"></i>
          </a>
          <?php endif; ?>
        </div>
        <!-- PQC Security badge -->
        <div style="margin-top:1rem;">
          <span class="b1s-pqc-badge">
            <i class="ri-shield-keyhole-line" aria-hidden="true"></i>
            PQC ML-KEM + ML-DSA Secured
          </span>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="b1s-footer-col">
        <h4 class="b1s-footer-heading">Kho Mã Nguồn</h4>
        <ul>
          <li><a href="/kho-code/mangon-website"><i class="ri-global-line" aria-hidden="true"></i> Mã Nguồn Website</a></li>
          <li><a href="/kho-code/manguon-phan-mem"><i class="ri-tools-line" aria-hidden="true"></i> Mã Nguồn Phần Mềm</a></li>
          <li><a href="/kho-code/manguon-khac"><i class="ri-stack-line" aria-hidden="true"></i> Mã Nguồn Khác</a></li>
          <li><a href="/bang-xep-hang/"><i class="ri-trophy-line" aria-hidden="true"></i> Bảng Xếp Hạng</a></li>
          <li><a href="/xo-so/"><i class="ri-sparkling-line" aria-hidden="true"></i> Xổ Số Vận May</a></li>
        </ul>
      </div>

      <!-- Support -->
      <div class="b1s-footer-col">
        <h4 class="b1s-footer-heading">Hỗ Trợ</h4>
        <ul>
          <li><a href="/chinh-sach-bao-mat"><i class="ri-shield-check-line" aria-hidden="true"></i> Chính Sách Bảo Mật</a></li>
          <li><a href="/dieu-khoan-dich-vu"><i class="ri-file-text-line" aria-hidden="true"></i> Điều Khoản Dịch Vụ</a></li>
          <li><a href="/ve-chung-toi"><i class="ri-information-line" aria-hidden="true"></i> Về Chúng Tôi</a></li>
          <li><a href="/lien-he"><i class="ri-customer-service-2-line" aria-hidden="true"></i> Liên Hệ</a></li>
          <li><a href="/user/?tab=balance"><i class="ri-wallet-3-line" aria-hidden="true"></i> Nạp Tiền</a></li>
        </ul>
      </div>

      <!-- QR & Bank -->
      <div class="b1s-footer-col">
        <h4 class="b1s-footer-heading">Nạp Tiền QR</h4>
        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
          <?php
          for ($qi = 1; $qi <= 2; $qi++) {
              $qr_code = $transfer->TD('qr-code', $qi) ?? '';
              $nganhang = $transfer->TD('nganhang', $qi) ?? "Ngân hàng $qi";
              if ($qr_code) { ?>
          <div class="b1s-footer-qr">
            <img src="<?= THANHDIEU($qr_code) ?>" alt="QR <?= THANHDIEU($nganhang) ?>" loading="lazy">
            <span><?= THANHDIEU($nganhang) ?></span>
          </div>
          <?php }
          } ?>
        </div>
        <div style="margin-top:1rem;">
          <div style="font-size:0.8rem;color:var(--b1s-text-3);">Hotline hỗ trợ:</div>
          <a href="tel:0833399553" style="font-size:1rem;font-weight:700;color:var(--b1s-accent);">083.3399.553</a>
        </div>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="b1s-footer-bottom">
      <div class="b1s-footer-bottom-left">
        <span>&copy; <?= date('Y') ?> <?= THANHDIEU($TD->Setting('name-site')) ?> — <?= THANHDIEU($TD->Setting('footer')) ?></span>
      </div>
      <div class="b1s-footer-bottom-center">
        <span class="b1s-pqc-badge" style="font-size:0.65rem;">
          <i class="ri-shield-keyhole-line" aria-hidden="true"></i>
          <?= B1S_AUTHOR ?>
        </span>
      </div>
      <div class="b1s-footer-bottom-right">
        <span style="font-size:0.75rem;color:var(--b1s-text-muted);">
          <i class="ri-timer-line" aria-hidden="true"></i>
          V<?= B1S_V4 ?> · <?= $page_time_ms ?>ms
        </span>
      </div>
    </div>
  </div>
</footer>

<!-- ============================================================ -->
<!-- SCROLL TO TOP BUTTON                                          -->
<!-- ============================================================ -->
<button class="b1s-scroll-top" id="b1s-scroll-top" aria-label="Về đầu trang" style="display:none;">
  <i class="ri-arrow-up-line" aria-hidden="true"></i>
</button>

<!-- ============================================================ -->
<!-- SESSION EXPIRED MODAL                                         -->
<!-- ============================================================ -->
<?php if ($isLogin->TD($taikhoan, $user)) : ?>
<div class="b1s-modal-overlay" id="session-modal" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="session-modal-title">
  <div class="b1s-modal" style="max-width:420px;">
    <div class="b1s-modal-header">
      <div style="display:flex;align-items:center;gap:0.75rem;">
        <div style="width:40px;height:40px;background:rgba(239,68,68,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;">
          <i class="ri-error-warning-line" style="color:var(--b1s-red);font-size:1.25rem;" aria-hidden="true"></i>
        </div>
        <h3 id="session-modal-title" style="margin:0;font-size:1rem;">Phiên Đã Hết Hạn</h3>
      </div>
      <button class="b1s-modal-close" id="session-modal-close" aria-label="Đóng">
        <i class="ri-close-line" aria-hidden="true"></i>
      </button>
    </div>
    <div class="b1s-modal-body">
      <p style="color:var(--b1s-text-2);margin:0;">Phiên đăng nhập của bạn đã hết hạn. Vui lòng đăng nhập lại để tiếp tục sử dụng.</p>
    </div>
    <div class="b1s-modal-footer">
      <button class="b1s-btn b1s-btn-secondary" id="session-modal-close-btn">Ở Lại</button>
      <button class="b1s-btn b1s-btn-danger" id="b1s-logout-session">
        <i class="ri-logout-circle-r-line" aria-hidden="true"></i> Đăng Xuất
      </button>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ============================================================ -->
<!-- MODAL CONTAINER                                               -->
<!-- ============================================================ -->
<div id="b1s-modal-root"></div>

<!-- ============================================================ -->
<!-- INCLUDE MODALS                                                -->
<!-- ============================================================ -->
<?php
$modal_file = $_SERVER['DOCUMENT_ROOT'] . '/app/insert/modal.php';
if (file_exists($modal_file)) include_once($modal_file);
?>

<!-- ============================================================ -->
<!-- JAVASCRIPT V4                                                 -->
<!-- ============================================================ -->
<!-- Swiper -->
<script src="/<?= __LIBRARY__ ?>/swiper@11.1.1/swiper-bundle.min.js" defer></script>
<!-- Fancybox / Lightbox -->
<script src="/<?= __LIBRARY__ ?>/fancybox/fancybox.umd.js" defer></script>

<!-- B1sTeam V4 Core JS -->
<script src="/<?= __JS__ ?>/v4.js?v=<?= B1S_V4 ?>"></script>

<!-- Page-specific JS -->
<?php if (strpos($current_url, 'xo-so/') !== false) : ?>
<script src="/<?= __JS__ ?>/pule/new-index.js?v=<?= $TD->Setting('cache') ?>" defer></script>
<script src="/<?= __JS__ ?>/pule/htpublic.js?v=<?= $TD->Setting('cache') ?>" defer></script>
<?php else : ?>
<?php if ((int)$TD->Setting('loader') === 1) : ?>
<script src="/<?= __JS__ ?>/loader.js?v=<?= $TD->Setting('cache') ?>" defer></script>
<?php endif; ?>
<?php endif; ?>

<!-- Swiper init for homepage banner -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (document.querySelector('.b1s-banner-swiper')) {
    new Swiper('.b1s-banner-swiper', {
      loop: true,
      autoplay: { delay: 5000, disableOnInteraction: false },
      pagination: { el: '.swiper-pagination', clickable: true },
      navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
      effect: 'fade',
      fadeEffect: { crossFade: true },
    });
  }
});
</script>

<!-- PQC page timing report -->
<script>
(function() {
  var loadTime = performance.now();
  var serverMs = <?= $page_time_ms ?>;
  if (window.__B1S__) {
    window.__B1S__.load_ms  = Math.round(loadTime);
    window.__B1S__.server_ms = serverMs;
  }
})();
</script>
</body>
</html>
