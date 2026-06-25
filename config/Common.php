<?php
/**
 * ============================================================
 *  B1sTeam WebMaNguon V4 — Common Configuration
 *  Phát Triển Bởi: Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam
 * ============================================================
 */

session_start();

// Load PQC Security Core
require_once(__DIR__ . '/Security.php');

// Set modern HTTP security headers
B1sSecurity::setHeaders();

////////////////////////////////////////////////////////////////////////////////
//  CONSTANTS
////////////////////////////////////////////////////////////////////////////////
if (!defined('B1S_V4'))       define('B1S_V4',       '4.0.0');
if (!defined('B1S_AUTHOR'))   define('B1S_AUTHOR',   'Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam');
if (!defined('B1S_CHARSET'))  define('B1S_CHARSET',  'UTF-8');
if (!defined('B1S_TIMEZONE')) define('B1S_TIMEZONE', 'Asia/Ho_Chi_Minh');

date_default_timezone_set(B1S_TIMEZONE);
mb_internal_encoding(B1S_CHARSET);

// ============================================================
//  DATABASE CONNECTION CLASS
// ============================================================
class DatabaseConnection {
    protected static mysqli $db;

    public static function SetDatabase(mysqli $db): void {
        self::$db = $db;
        self::$db->set_charset('utf8mb4');
        self::$db->query("SET time_zone = '+07:00'");
        self::$db->query("SET sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
    }

    public static function ThanhDieuDB(): mysqli {
        return self::$db;
    }

    public static function CurrentTime(): string {
        return date('Y-m-d H:i:s');
    }

    public static function prepare(string $sql): mysqli_stmt|false {
        return self::$db->prepare($sql);
    }

    public static function query(string $sql): mysqli_result|bool {
        return self::$db->query($sql);
    }
}

// ============================================================
//  STARTUP CLASS V4
// ============================================================
class THANHDIEUSTART extends DatabaseConnection {
    private string $https;

    public function __construct(string $https = 'https://') {
        $this->https = $https;
        date_default_timezone_set(B1S_TIMEZONE);
    }

    public function getIPClient(): string      { return B1sSecurity::getClientIP(); }
    public function getUserAgent(): string     { return substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 512); }
    public function getCurrentTime(): string   { return date('Y-m-d H:i:s'); }
    public function getFormatCurrentTime(): string { return date('H:i:s d-m-Y'); }
    public function getWebsiteDomain(): string { return $this->https . ($_SERVER['HTTP_HOST'] ?? ''); }
    public function getCurrentURL(): string    { return $_SERVER['REQUEST_URI'] ?? '/'; }
    public function getDomain(): string        { return $_SERVER['HTTP_HOST'] ?? ''; }
    public function getFullURL(): string       { return $this->https . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/'); }

    public function setSessionRequestTime(): void {
        $_SESSION['session_request']    = time();
        $_SESSION['session_request_ms'] = round(microtime(true) * 1000);
    }

    public function setDatabaseCharset(): void {
        self::ThanhDieuDB()->set_charset('utf8mb4');
    }
}

DatabaseConnection::SetDatabase($thanhdieudb);
$databaseWs = new THANHDIEUSTART($https ?? 'https://');
$databaseWs->setDatabaseCharset();
$databaseWs->setSessionRequestTime();
$userAgent      = $databaseWs->getUserAgent();
$time           = $databaseWs->getCurrentTime();
$timeft         = $databaseWs->getFormatCurrentTime();
$website_domain = $databaseWs->getWebsiteDomain();
$current_url    = $databaseWs->getCurrentURL();
$domain         = $databaseWs->getDomain();
$actual_link    = $databaseWs->getFullURL();
$ip             = $databaseWs->getIPClient();
$mysqlversion   = $thanhdieudb->server_info;

// ============================================================
//  WEB RESOURCE PATHS
// ============================================================
class WebsResource {
    public function CSSResources(): string     { return 'public/src/vtd/css'; }
    public function JSResources(): string      { return 'public/src/vtd/js'; }
    public function IMGResources(): string     { return 'public/src/vtd/img'; }
    public function LibraryResources(): string { return 'public/src/vtd/libs'; }

    public function UserInfo(mysqli $db): array {
        if (isset($_SESSION['taikhoan']) && !empty($_SESSION['taikhoan'])) {
            $stmt = $db->prepare("SELECT * FROM `users` WHERE `username` = ? LIMIT 1");
            if (!$stmt) return [];
            $stmt->bind_param('s', $_SESSION['taikhoan']);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->num_rows > 0 ? $result->fetch_assoc() : [];
        }
        return [];
    }
}

$webs = new WebsResource();
$user = $webs->UserInfo($thanhdieudb);
$prefix ??= '';

define('__CSS__',     $webs->CSSResources());
define('__JS__',      $webs->JSResources());
define('__IMG__',     $webs->IMGResources());
define('__LIBRARY__', $webs->LibraryResources());

// ============================================================
//  SANITIZE — backwards-compatible alias
// ============================================================
function THANHDIEU(mixed $value): mixed {
    return B1sSecurity::sanitize($value);
}

// ============================================================
//  USER SESSION HELPERS
// ============================================================
class UserSession {
    public static function CheckAdmin(array $user): bool {
        return isset($user['rank']) && in_array(strtolower($user['rank']), ['admin', 'partner'], true);
    }

    public static function GetUsername(array $user): ?string {
        return $user['username'] ?? null;
    }
}

$taikhoan = $user['username'] ?? null;

class CheckSessionLogin {
    public function TD(?string $taikhoan, array $user): bool {
        return isset($_SESSION['taikhoan'])
            && !empty($taikhoan)
            && !empty($user)
            && ($user['banned'] ?? 1) != 1;
    }
}
$isLogin = new CheckSessionLogin();

// ============================================================
//  SESSION EXPIRY CHECKER
// ============================================================
class SessionExpiredChecker {
    public static function check(?string $taikhoan, array $user): bool {
        if (!isset($taikhoan) || empty($_SESSION['taikhoan'])
            || $taikhoan !== $_SESSION['taikhoan']
            || ($user['banned'] ?? 0) == 1) {
            session_destroy();
            return true;
        }
        return false;
    }
}

class CheckRank {
    public static function rank(array $user): bool {
        return !isset($user['rank']) || $user['rank'] !== 'admin';
    }
}

class CheckRankAndSession {
    public static function TD(array $user, ?string $taikhoan): void {
        if (SessionExpiredChecker::check($taikhoan, $user)) {
            B1sInput::json(B1sResponse::unauthorized());
        }
        if (CheckRank::rank($user)) {
            B1sInput::json(B1sResponse::forbidden());
        }
    }
}

// ============================================================
//  ANTI-SPAM CHECKER (session-based, V4 enhanced)
// ============================================================
class TDSpamChecker {
    public static function TD(string $identifier): bool {
        $rl = B1sRateLimit::check($identifier, 'ajax');
        return $rl['allowed'];
    }

    public static function TDRoute(string $identifier, string $route): array {
        return B1sRateLimit::check($identifier, $route);
    }
}

// ============================================================
//  VERIFY HELPERS
// ============================================================
function valid_url(string $url): bool  { return B1sSecurity::validURL($url); }
function valid_email(string $e): bool  { return B1sSecurity::validEmail($e); }

class WSUserVerify {
    public static function TD(): string {
        return '<img class="b1s-verify-icon" src="/' . __IMG__ . '/icon/verify.png" alt="Tích Xanh" loading="lazy">';
    }
}

// ============================================================
//  FOLLOW CHECKER
// ============================================================
class FollowChecker extends DatabaseConnection {
    public static function TD(?string $taikhoan, string $authorUsername): bool {
        if (!$taikhoan) return false;
        $stmt = self::ThanhDieuDB()->prepare(
            "SELECT COUNT(*) AS cnt FROM ws_follower WHERE follower_username=? AND followed_username=?"
        );
        if (!$stmt) return false;
        $stmt->bind_param('ss', $taikhoan, $authorUsername);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()['cnt'] > 0;
    }
}

// ============================================================
//  REDIRECT HELPERS
// ============================================================
class TDRedirectPage {
    public static function user(string $website_domain): string {
        return '/?status=guest&ref=' . urlencode($website_domain);
    }
    public static function error404(): string {
        return '/404';
    }
}

// ============================================================
//  SETTINGS V4
// ============================================================
class Settings extends DatabaseConnection {
    private array $TD = [];

    public function __construct() {
        $result = self::ThanhDieuDB()->query("SELECT * FROM `ws_settings` LIMIT 1");
        if ($result && $result->num_rows > 0) {
            $this->TD = $result->fetch_assoc();
        }
    }

    public function Setting(string $key): mixed {
        if (!isset($this->TD[$key])) return null;
        // Don't sanitize HTML content fields
        $html_fields = ['modal-content', 'footer', 'maintenance-msg', 'description'];
        return in_array($key, $html_fields) ? $this->TD[$key] : THANHDIEU($this->TD[$key]);
    }

    public function SettingRaw(string $key): mixed {
        return $this->TD[$key] ?? null;
    }
}
$TD = new Settings();

// ============================================================
//  MAINTENANCE CHECK
// ============================================================
if ($TD->Setting('bao-tri') == 1) {
    require_once($_SERVER['DOCUMENT_ROOT'] . '/app/insert/error/maintenance.php');
    exit;
}

// ============================================================
//  IP BLACKLIST + DDOS PROTECTION
// ============================================================
if ($TD->Setting('ddos-protect') == 1) {
    if (B1sSecurity::isBlacklisted($ip, $TD->SettingRaw('black-ip'))) {
        http_response_code(403);
        exit(require_once($_SERVER['DOCUMENT_ROOT'] . '/app/insert/error/403.php'));
    }
    if (B1sSecurity::detectDDoS($ip)) {
        http_response_code(429);
        header('Retry-After: 600');
        exit('<html><body><h1>429 Too Many Requests</h1><p>Bảo vệ DDoS B1sTeam V4 đã kích hoạt. Vui lòng thử lại sau.</p></body></html>');
    }
}

// ============================================================
//  IMAGE VALIDATION
// ============================================================
class WsCheckIMG {
    public static function WsCheckImg(string $ext): bool {
        return in_array(strtolower($ext), ['png', 'jpg', 'jpeg', 'webp', 'gif'], true);
    }
    public static function SizeImgLimit(int $fileSize, int $limitMB = 15): bool|string {
        return $fileSize <= $limitMB * 1024 * 1024 ? true : "Kích thước ảnh vượt quá {$limitMB}MB.";
    }
}

// ============================================================
//  LEVEL SYSTEM V4
// ============================================================
class LevelPoints extends DatabaseConnection {
    private array $levels = [
        '1'=>0,'2'=>50,'3'=>100,'4'=>200,'5'=>300,
        '6'=>500,'7'=>700,'8'=>900,'9'=>1200,'10'=>1500,
        'svip1'=>2000,'svip2'=>3000,'svip3'=>4000,'svip4'=>5000,'svip5'=>6000,
        'svip6'=>7000,'svip7'=>8000,'svip8'=>9000,'svip9'=>10000,'svip10'=>15000,
    ];

    public function TDTV(string $level, string $username, array $user): ?int {
        if (!isset($this->levels[$level])) return null;
        $keys = array_keys($this->levels);
        $idx  = array_search($level, $keys);
        if ($idx === false || $idx + 1 >= count($keys)) return null;
        $nextLevel = $keys[$idx + 1];
        $nextPts   = $this->levels[$nextLevel];
        if (($user['ruby'] ?? 0) >= $nextPts) $this->updateLevel($username, $nextLevel);
        return $nextPts;
    }

    private function updateLevel(string $username, string $newLevel): void {
        $stmt = self::ThanhDieuDB()->prepare("UPDATE users SET level=? WHERE username=?");
        if ($stmt) $stmt->bind_param('ss', $newLevel, $username) && $stmt->execute();
    }

    public function TDLevels(): array { return $this->levels; }

    public function Pillars(int $points, string $level, string $username, array $user): float {
        $max = $this->TDTV($level, $username, $user) ?? 1;
        return min(100, round(($points / $max) * 100, 1));
    }

    public function LevelChecker(string $username, array $user): void {
        $this->TDTV($user['level'] ?? '1', $username, $user);
    }
}

class UserLevel {
    public static function TD(mixed $level): string {
        if (!empty($level)) {
            if (is_numeric($level) && $level >= 1 && $level <= 10) return "level-{$level}.svg";
            if (str_starts_with((string)$level, 'svip')) {
                $n = (int)substr($level, 4);
                if ($n >= 1 && $n <= 10) return "svip-{$n}.gif";
            }
        }
        return 'level-1.svg';
    }
}

// ============================================================
//  BADGE / DANH HIỆU SYSTEM
// ============================================================
class UserDanhHieu {
    private static array $data = [
        'nonnot'           => ['name'=>'Non Nớt (Newbie)',         'icon'=>'nonnot.svg'],
        'cuuthanhvien'     => ['name'=>'Cựu Thành Viên',           'icon'=>'cuuthanhvien.svg'],
        'bacthayuytin'     => ['name'=>'Bậc Thầy Uy Tín',          'icon'=>'bacthayuytin.svg'],
        'ngoisaodanglen'   => ['name'=>'Ngôi Sao Đang Lên',        'icon'=>'ngoisaodanglen.svg'],
        'daisunoitieng'    => ['name'=>'Đại Sứ Nổi Tiếng',         'icon'=>'daisunoitieng.svg'],
        'chuyengiabinhluan'=> ['name'=>'Chuyên Gia Bình Luận',     'icon'=>'chuyengiabinhluan.svg'],
        'kecaiquanbaiviet' => ['name'=>'Kẻ Cai Quản Bài Viết',     'icon'=>'kecaiquanbaiviet.svg'],
        'daigiatienti'     => ['name'=>'Đại Gia Tiền Tỉ',          'icon'=>'daigiatienti.svg'],
        'thanhniennaplandau'=> ['name'=>'Thanh Niên Nạp Lần Đầu',  'icon'=>'thanhniennaplandau.svg'],
    ];

    public static function TD(string $danhHieu, string $info = ''): string {
        if (!isset(self::$data[$danhHieu])) return '';
        return $info === 'icon' ? self::$data[$danhHieu]['icon'] : self::$data[$danhHieu]['name'];
    }
}

class UserVerify {
    private static array $data = [
        'admin'     => ['name'=>'Quản Trị Viên',                'icon'=>'admin.gif'],
        'partner'   => ['name'=>'Đối Tác Của Chúng Tôi',        'icon'=>'partner.gif'],
        'developer' => ['name'=>'Thuần Thục Full-stack Developer','icon'=>'developer.gif'],
        'support'   => ['name'=>'Đội Ngũ Chuyên Gia Hỗ Trợ',    'icon'=>'support.gif'],
    ];

    public static function TD(string $rank, string $info = ''): string {
        if (!isset(self::$data[$rank])) return '';
        return $info === 'icon' ? self::$data[$rank]['icon'] : self::$data[$rank]['name'];
    }
}

// ============================================================
//  NUMBER / FORMAT HELPERS (backwards-compat aliases)
// ============================================================
class FormatNumber {
    public static function TD(int|float $n, int $dec = 0): string {
        return B1sFormat::number($n, $dec);
    }
}
class CountFormatter {
    public static function WS(int $n): string {
        return B1sFormat::shortCount($n);
    }
}
class WsRandomString {
    public static function TD(int $len = 32): string {
        return B1sSecurity::randomString($len);
    }
}

// ============================================================
//  PRODUCT HELPERS
// ============================================================
function ColorGiaBan(int|float $price): string {
    return match(true) {
        $price == 0       => 'c-green',
        $price <= 10000   => 'c-blue',
        $price <= 50000   => 'c-yellow',
        $price <= 200000  => 'c-orange',
        default           => 'c-red',
    };
}

function PhanLoai(string $phanloai): string {
    return match($phanloai) {
        'manguon-website' => 'Website',
        'manguon-phanmem' => 'Phần Mềm',
        'manguon-khac'    => 'Khác',
        default           => 'Unknown',
    };
}

// ============================================================
//  BANK / TRANSFER HELPER
// ============================================================
class BankTransfer extends DatabaseConnection {
    public function TD(string $field, int $index = 1): mixed {
        $stmt = self::ThanhDieuDB()->prepare(
            "SELECT * FROM `ws_bank` WHERE `id` = ? LIMIT 1"
        );
        if (!$stmt) return null;
        $stmt->bind_param('i', $index);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row[$field] ?? null;
    }
}
$transfer = new BankTransfer();

// ============================================================
//  STATS / TOTALS (Admin)
// ============================================================
class SiteStats extends DatabaseConnection {
    public function Products(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM ws_products WHERE xetduyet=1")->fetch_assoc()['c'];
    }
    public function Users(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
    }
    public function BannedUsers(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM users WHERE banned=1")->fetch_assoc()['c'];
    }
    public function Comments(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM ws_comments")->fetch_assoc()['c'];
    }
    public function HistoryProducts(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM ws_history_products")->fetch_assoc()['c'];
    }
    public function Logs(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM ws_logs")->fetch_assoc()['c'];
    }
    public function TotalRevenue(): int {
        $r = self::ThanhDieuDB()->query("SELECT COALESCE(SUM(amount),0) AS s FROM ws_payment WHERE status='success'");
        return (int)$r->fetch_assoc()['s'];
    }
    public function PendingProducts(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM ws_products WHERE xetduyet=0")->fetch_assoc()['c'];
    }
    public function UnreadReports(): int {
        return (int)self::ThanhDieuDB()->query("SELECT COUNT(*) AS c FROM ws_report WHERE status='pending'")->fetch_assoc()['c'];
    }
}
$totals = new SiteStats();

// ============================================================
//  ADMIN URL HELPER
// ============================================================
class AdminURL {
    public function Path(): string { return '/admin'; }
}

// ============================================================
//  MOBILE DETECTION
// ============================================================
function isMobile(): bool {
    return (bool)preg_match(
        '/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    );
}

// ============================================================
//  SECURITY UTILS COMPAT (old class name)
// ============================================================
class SecurityUtils {
    public static function DetectSQLInjection(string $input): bool {
        return B1sSecurity::detectSQLi($input);
    }
    public static function sanitize(mixed $v): mixed {
        return B1sSecurity::sanitize($v);
    }
}

// ============================================================
//  OPTIONAL: AUTO DB BACKUP (daily)
// ============================================================
if ($TD->Setting('backupdb') == 1) {
    $backup_folder = $_SERVER['DOCUMENT_ROOT'] . '/common/backup/';
    $backup_files  = glob($backup_folder . 'backup-*.sql');
    $last_date     = !empty($backup_files) ? date('Y-m-d', filemtime(end($backup_files))) : null;
    if ($last_date !== date('Y-m-d')) {
        try {
            $return  = '';
            $tables  = [];
            $res     = $thanhdieudb->query('SHOW TABLES');
            while ($r = $res->fetch_row()) $tables[] = $r[0];
            foreach ($tables as $tbl) {
                $res2 = $thanhdieudb->query("SHOW CREATE TABLE `{$tbl}`");
                $row  = $res2->fetch_row();
                $return .= "DROP TABLE IF EXISTS `{$tbl}`;\n\n" . $row[1] . ";\n\n";
                $res3 = $thanhdieudb->query("SELECT * FROM `{$tbl}`");
                while ($r = $res3->fetch_row()) {
                    $vals = array_map(fn($v) => $v === null ? 'NULL' : "'" . $thanhdieudb->real_escape_string($v) . "'", $r);
                    $return .= "INSERT INTO `{$tbl}` VALUES(" . implode(',', $vals) . ");\n";
                }
                $return .= "\n";
            }
            if (!is_dir($backup_folder)) @mkdir($backup_folder, 0755, true);
            @file_put_contents($backup_folder . 'backup-' . date('Y-m-d') . '.sql', $return);
        } catch (Throwable $e) { /* silent */ }
    }
}
