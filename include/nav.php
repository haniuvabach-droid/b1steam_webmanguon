<?php
/**
 * B1sTeam WebMaNguon V4 — Navigation Include
 * Phát Triển Bởi: Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam
 */

// Unread notifications count
$notif_count = 0;
if ($isLogin->TD($taikhoan, $user)) {
    $ns = $thanhdieudb->prepare("SELECT COUNT(*) AS c FROM ws_notifications WHERE username=? AND is_read=0");
    if ($ns) { $ns->bind_param('s', $taikhoan); $ns->execute(); $notif_count = (int)$ns->get_result()->fetch_assoc()['c']; }
}
?>

<!-- ============================================================ -->
<!-- MAIN NAVBAR V4                                               -->
<!-- ============================================================ -->
<header class="b1s-navbar" id="b1s-navbar" role="banner">
  <!-- Brand -->
  <a href="/" class="b1s-navbar-brand" aria-label="<?= THANHDIEU($TD->Setting('name-site')) ?> - Trang Chủ">
    <img src="/<?= __IMG__ ?>/logo.png" alt="Logo <?= THANHDIEU($TD->Setting('name-site')) ?>" height="32" loading="eager">
    <span class="b1s-version">V4</span>
  </a>

  <!-- Desktop Nav Links -->
  <nav class="b1s-hide-md" aria-label="Menu chính">
    <ul class="b1s-nav-links" id="nav-links">
      <li>
        <a href="/" class="<?= $current_url === '/' ? 'active' : '' ?>">
          <i class="ri-home-4-line" aria-hidden="true"></i> Trang Chủ
        </a>
      </li>
      <li class="has-dropdown">
        <a href="/kho-code/" class="<?= str_starts_with($current_url, '/kho-code') ? 'active' : '' ?>">
          <i class="ri-code-s-slash-line" aria-hidden="true"></i> Kho Mã Nguồn
          <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
        </a>
        <ul class="b1s-dropdown">
          <li><a href="/kho-code/mangon-website"><i class="ri-global-line" aria-hidden="true"></i> Mã Nguồn Website</a></li>
          <li><a href="/kho-code/manguon-phan-mem"><i class="ri-tools-line" aria-hidden="true"></i> Mã Nguồn Phần Mềm</a></li>
          <li><a href="/kho-code/manguon-khac"><i class="ri-stack-line" aria-hidden="true"></i> Mã Nguồn Khác</a></li>
        </ul>
      </li>
      <li>
        <a href="/bang-xep-hang/" class="<?= str_starts_with($current_url, '/bang-xep-hang') ? 'active' : '' ?>">
          <i class="ri-trophy-line" aria-hidden="true"></i> BXH
          <span class="nav-badge">HOT</span>
        </a>
      </li>
      <li>
        <a href="/xo-so/" class="<?= str_starts_with($current_url, '/xo-so') ? 'active' : '' ?>">
          <i class="ri-sparkling-line" aria-hidden="true"></i> Xổ Số
          <span class="nav-badge">NEW</span>
        </a>
      </li>
    </ul>
  </nav>

  <!-- Right Side -->
  <div class="b1s-nav-right">
    <!-- Search Button -->
    <button class="b1s-btn b1s-btn-ghost b1s-btn-sm" id="open-search" aria-label="Tìm kiếm" title="Tìm kiếm (Ctrl+K)">
      <i class="ri-search-2-line" aria-hidden="true"></i>
      <kbd class="b1s-hide-md" style="font-size:0.65rem;opacity:0.5;padding:1px 4px;border:1px solid var(--b1s-border);border-radius:4px;font-family:inherit;">⌘K</kbd>
    </button>

    <!-- Theme Toggle -->
    <button class="b1s-theme-toggle" id="b1s-theme-toggle" aria-label="Chuyển đổi giao diện" title="Đổi theme">
      <i class="ri-sun-line" id="icon-light" aria-hidden="true" style="display:none"></i>
      <i class="ri-moon-line" id="icon-dark" aria-hidden="true"></i>
    </button>

    <?php if ($isLogin->TD($taikhoan, $user)) : ?>
    <!-- Notifications -->
    <div class="b1s-user-dropdown b1s-notif-btn" style="position:relative;">
      <button class="b1s-btn b1s-btn-ghost b1s-btn-sm" id="notif-btn" aria-label="Thông báo">
        <i class="ri-notification-3-line" aria-hidden="true"></i>
        <?php if ($notif_count > 0) : ?>
        <span class="b1s-notif-dot" aria-label="<?= $notif_count ?> thông báo chưa đọc"></span>
        <?php endif; ?>
      </button>
      <div class="b1s-user-menu" style="min-width:300px;" id="notif-panel">
        <div class="b1s-user-menu-header">
          <div class="b1s-user-menu-name">Thông Báo</div>
          <?php if ($notif_count > 0) : ?>
          <button class="b1s-btn b1s-btn-ghost b1s-btn-sm" id="mark-all-read" style="font-size:0.75rem;">Đọc tất cả</button>
          <?php endif; ?>
        </div>
        <div id="notif-list" style="max-height:320px;overflow-y:auto;padding:0.5rem 0;">
          <?php
          $nl = $thanhdieudb->prepare(
              "SELECT * FROM ws_notifications WHERE username=? ORDER BY created_at DESC LIMIT 10"
          );
          if ($nl) {
              $nl->bind_param('s', $taikhoan);
              $nl->execute();
              $nl_res = $nl->get_result();
              if ($nl_res->num_rows > 0) {
                  while ($n = $nl_res->fetch_assoc()) { ?>
                  <a class="b1s-user-menu-item <?= !$n['is_read'] ? 'notif-unread' : '' ?>"
                     href="<?= THANHDIEU($n['link'] ?? '#') ?>"
                     style="<?= !$n['is_read'] ? 'background:rgba(0,220,130,0.05);' : '' ?>">
                    <i class="<?= THANHDIEU($n['icon'] ?? 'ri-bell-line') ?>" style="color:var(--b1s-accent);flex-shrink:0;" aria-hidden="true"></i>
                    <div style="flex:1;min-width:0;">
                      <div style="font-size:0.8rem;font-weight:600;color:var(--b1s-text);white-space:normal;"><?= THANHDIEU($n['title']) ?></div>
                      <div style="font-size:0.75rem;color:var(--b1s-text-3);margin-top:1px;"><?= B1sFormat::timeAgo($n['created_at']) ?></div>
                    </div>
                    <?php if (!$n['is_read']) : ?><span style="width:7px;height:7px;background:var(--b1s-accent);border-radius:50%;flex-shrink:0;"></span><?php endif; ?>
                  </a>
                  <?php }
              } else { ?>
              <div style="text-align:center;padding:1.5rem;color:var(--b1s-text-3);font-size:0.875rem;">
                <i class="ri-notification-off-line" style="font-size:1.5rem;display:block;margin-bottom:0.5rem;" aria-hidden="true"></i>
                Chưa có thông báo
              </div>
              <?php }
          } ?>
        </div>
        <div style="padding:0.5rem;border-top:1px solid var(--b1s-border);">
          <a href="/user/notifications" class="b1s-btn b1s-btn-ghost b1s-btn-sm" style="width:100%;justify-content:center;">Xem tất cả</a>
        </div>
      </div>
    </div>

    <!-- User Menu -->
    <div class="b1s-user-dropdown" id="user-dropdown">
      <div class="b1s-user-trigger" tabindex="0" aria-expanded="false" aria-haspopup="true" role="button" id="user-trigger">
        <img src="/<?= __IMG__ ?>/users/<?= THANHDIEU($user['avatar'] ?? 'avatar-default.jpg') ?>"
             alt="<?= THANHDIEU($user['hovaten'] ?? '') ?>"
             class="b1s-avatar b1s-avatar-sm b1s-avatar"
             loading="lazy">
        <span class="b1s-hide-md" style="font-size:0.8125rem;font-weight:600;max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
          <?= THANHDIEU($user['hovaten'] ?? $taikhoan) ?>
        </span>
        <i class="ri-arrow-down-s-line b1s-hide-md" style="font-size:0.875rem;color:var(--b1s-text-3);" aria-hidden="true"></i>
      </div>
      <div class="b1s-user-menu" id="user-menu" role="menu">
        <div class="b1s-user-menu-header">
          <div class="b1s-user-menu-name"><?= THANHDIEU($user['hovaten'] ?? '') ?></div>
          <div class="b1s-user-menu-role">
            <?= THANHDIEU($taikhoan) ?>
            <?php if (isset($user['rank']) && $user['rank'] !== 'members') : ?>
            &nbsp;<span class="b1s-badge b1s-badge-<?= $user['rank'] === 'admin' ? 'red' : ($user['rank'] === 'partner' ? 'yellow' : 'blue') ?>">
              <?= UserVerify::TD($user['rank']) ?>
            </span>
            <?php endif; ?>
          </div>
          <div style="margin-top:6px;font-size:0.8rem;color:var(--b1s-accent);font-weight:600;">
            <i class="ri-coin-line" aria-hidden="true"></i>
            <?= B1sFormat::money((int)($user['sodu'] ?? 0)) ?>
          </div>
        </div>
        <a class="b1s-user-menu-item" href="/user/" role="menuitem"><i class="ri-user-3-line" aria-hidden="true"></i> Trang Cá Nhân</a>
        <a class="b1s-user-menu-item" href="/user/?tab=account" role="menuitem"><i class="ri-settings-3-line" aria-hidden="true"></i> Cài Đặt Tài Khoản</a>
        <a class="b1s-user-menu-item" href="/user/?tab=balance" role="menuitem"><i class="ri-wallet-3-line" aria-hidden="true"></i> Nạp Tiền</a>
        <a class="b1s-user-menu-item" href="/user/?tab=history" role="menuitem"><i class="ri-history-line" aria-hidden="true"></i> Lịch Sử Mua</a>
        <?php if (UserSession::CheckAdmin($user)) : ?>
        <div class="b1s-user-menu-sep"></div>
        <a class="b1s-user-menu-item" href="/admin/" role="menuitem"><i class="ri-shield-keyhole-line" aria-hidden="true"></i> Quản Trị V4</a>
        <?php endif; ?>
        <div class="b1s-user-menu-sep"></div>
        <button class="b1s-user-menu-item danger" id="b1s-logout" role="menuitem" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:inherit;">
          <i class="ri-logout-circle-r-line" aria-hidden="true"></i> Đăng Xuất
        </button>
      </div>
    </div>

    <?php else : ?>
    <!-- Guest Buttons -->
    <a href="/user-sign?tab=signin" class="b1s-btn b1s-btn-secondary b1s-btn-sm b1s-hide-md" id="btn-signin">
      <i class="ri-user-3-line" aria-hidden="true"></i> Đăng Nhập
    </a>
    <a href="/user-sign?tab=signup" class="b1s-btn b1s-btn-primary b1s-btn-sm">
      <i class="ri-user-add-line" aria-hidden="true"></i>
      <span class="b1s-hide-md">Đăng Ký</span>
    </a>
    <?php endif; ?>

    <!-- Mobile menu toggle -->
    <button class="b1s-btn b1s-btn-ghost b1s-btn-sm b1s-visible-md" id="open-mobile-nav" aria-label="Menu">
      <i class="ri-menu-3-line" aria-hidden="true"></i>
    </button>
  </div>
</header>

<!-- ============================================================ -->
<!-- MOBILE NAV DRAWER V4                                         -->
<!-- ============================================================ -->
<div class="b1s-mobile-nav" id="mobile-nav" role="dialog" aria-modal="true" aria-label="Menu di động">
  <div class="b1s-mobile-nav-overlay" id="mobile-nav-overlay"></div>
  <nav class="b1s-mobile-nav-drawer">
    <div class="b1s-mobile-nav-header">
      <a href="/" class="b1s-navbar-brand" style="font-size:1rem;">
        <img src="/<?= __IMG__ ?>/logo.png" alt="Logo" height="28" loading="lazy">
        <span>B1sTeam <span class="b1s-version">V4</span></span>
      </a>
      <button class="b1s-btn b1s-btn-ghost b1s-btn-sm" id="close-mobile-nav" aria-label="Đóng menu">
        <i class="ri-close-line" aria-hidden="true"></i>
      </button>
    </div>

    <?php if ($isLogin->TD($taikhoan, $user)) : ?>
    <!-- Mobile User Info -->
    <div style="padding:1rem;border-bottom:1px solid var(--b1s-border);display:flex;align-items:center;gap:0.75rem;">
      <img src="/<?= __IMG__ ?>/users/<?= THANHDIEU($user['avatar'] ?? 'avatar-default.jpg') ?>" alt="Avatar"
           class="b1s-avatar b1s-avatar-md" loading="lazy">
      <div>
        <div style="font-weight:700;font-size:0.9375rem;"><?= THANHDIEU($user['hovaten'] ?? '') ?></div>
        <div style="font-size:0.8rem;color:var(--b1s-accent);">
          <i class="ri-coin-line" aria-hidden="true"></i> <?= B1sFormat::money((int)($user['sodu'] ?? 0)) ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="b1s-mobile-nav-links">
      <a href="/" class="<?= $current_url === '/' ? 'active' : '' ?>">
        <i class="ri-home-4-line" aria-hidden="true"></i> Trang Chủ
      </a>
      <a href="/kho-code/" class="<?= str_starts_with($current_url, '/kho-code') ? 'active' : '' ?>">
        <i class="ri-code-s-slash-line" aria-hidden="true"></i> Kho Mã Nguồn
      </a>
      <a href="/kho-code/mangon-website" style="padding-left:2rem;font-size:0.875rem;">
        <i class="ri-global-line" aria-hidden="true"></i> Website
      </a>
      <a href="/kho-code/manguon-phan-mem" style="padding-left:2rem;font-size:0.875rem;">
        <i class="ri-tools-line" aria-hidden="true"></i> Phần Mềm
      </a>
      <a href="/kho-code/manguon-khac" style="padding-left:2rem;font-size:0.875rem;">
        <i class="ri-stack-line" aria-hidden="true"></i> Khác
      </a>
      <a href="/bang-xep-hang/">
        <i class="ri-trophy-line" aria-hidden="true"></i> Bảng Xếp Hạng
        <span class="nav-badge" style="margin-left:auto;">HOT</span>
      </a>
      <a href="/xo-so/">
        <i class="ri-sparkling-line" aria-hidden="true"></i> Xổ Số Vận May
        <span class="nav-badge" style="margin-left:auto;">NEW</span>
      </a>

      <div style="height:1px;background:var(--b1s-border);margin:0.5rem 0;"></div>

      <?php if ($isLogin->TD($taikhoan, $user)) : ?>
      <a href="/user/"><i class="ri-user-3-line" aria-hidden="true"></i> Trang Cá Nhân</a>
      <a href="/user/?tab=balance"><i class="ri-wallet-3-line" aria-hidden="true"></i> Nạp Tiền</a>
      <?php if (UserSession::CheckAdmin($user)) : ?>
      <a href="/admin/"><i class="ri-shield-keyhole-line" aria-hidden="true"></i> Quản Trị V4</a>
      <?php endif; ?>
      <button id="b1s-logout-mobile" style="display:flex;align-items:center;gap:0.625rem;padding:0.625rem 0.75rem;color:var(--b1s-red);font-size:0.9375rem;border-radius:var(--b1s-radius-sm);cursor:pointer;width:100%;text-align:left;background:none;border:none;font-family:inherit;">
        <i class="ri-logout-circle-r-line" aria-hidden="true"></i> Đăng Xuất
      </button>
      <?php else : ?>
      <a href="/user-sign?tab=signin" class="b1s-btn b1s-btn-secondary" style="justify-content:center;">
        <i class="ri-user-3-line" aria-hidden="true"></i> Đăng Nhập
      </a>
      <a href="/user-sign?tab=signup" class="b1s-btn b1s-btn-primary" style="justify-content:center;">
        <i class="ri-user-add-line" aria-hidden="true"></i> Đăng Ký Miễn Phí
      </a>
      <?php endif; ?>
    </div>

    <!-- PQC Badge in mobile nav -->
    <div style="padding:1rem;border-top:1px solid var(--b1s-border);margin-top:auto;">
      <span class="b1s-pqc-badge" style="font-size:0.65rem;">PQC ML-KEM + ML-DSA</span>
      <div style="font-size:0.7rem;color:var(--b1s-text-muted);margin-top:0.375rem;"><?= B1S_AUTHOR ?></div>
    </div>
  </nav>
</div>

<!-- ============================================================ -->
<!-- SEARCH OVERLAY V4                                            -->
<!-- ============================================================ -->
<div class="b1s-search-overlay" id="search-overlay" role="search" aria-label="Tìm kiếm toàn trang">
  <div class="b1s-search-input-wrap">
    <div style="position:relative;">
      <i class="ri-search-2-line b1s-search-icon" aria-hidden="true"></i>
      <input
        type="search"
        class="b1s-search-field"
        id="search-field"
        placeholder="Tìm kiếm mã nguồn..."
        autocomplete="off"
        spellcheck="false"
        aria-label="Tìm kiếm"
      >
      <button style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:1px solid var(--b1s-border);padding:3px 10px;border-radius:6px;color:var(--b1s-text-3);font-size:0.75rem;cursor:pointer;" id="close-search" aria-label="Đóng tìm kiếm">ESC</button>
    </div>
    <div style="margin-top:0.75rem;font-size:0.8rem;color:var(--b1s-text-3);">
      Nhấn <kbd style="padding:2px 6px;background:var(--b1s-bg-2);border:1px solid var(--b1s-border);border-radius:4px;">Enter</kbd> để tìm &nbsp;|&nbsp;
      <kbd style="padding:2px 6px;background:var(--b1s-bg-2);border:1px solid var(--b1s-border);border-radius:4px;">ESC</kbd> để đóng
    </div>
  </div>
  <div class="b1s-search-results" id="search-results">
    <!-- Dynamic results -->
    <div style="padding:1rem 0;">
      <div style="font-size:0.8rem;color:var(--b1s-text-3);margin-bottom:0.75rem;">Sản Phẩm Đề Xuất</div>
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;" id="search-suggestions">
        <?php
        $suggested = $thanhdieudb->query(
            "SELECT slug, tieude, phanloai FROM ws_products WHERE xetduyet=1 ORDER BY luotxem DESC LIMIT 6"
        );
        if ($suggested && $suggested->num_rows > 0) {
            while ($s = $suggested->fetch_assoc()) { ?>
            <a href="/view-code/<?= THANHDIEU($s['slug']) ?>" class="b1s-btn b1s-btn-secondary b1s-btn-sm" style="font-size:0.8rem;">
              <?= THANHDIEU($s['tieude']) ?>
            </a>
            <?php }
        } ?>
      </div>
    </div>
  </div>
</div>

<!-- Spacer for fixed navbar -->
<div style="height:64px;" aria-hidden="true"></div>
