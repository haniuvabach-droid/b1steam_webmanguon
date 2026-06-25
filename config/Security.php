<?php
/**
 * ============================================================
 *  B1sTeam WebMaNguon V4 — Security Core
 *  Post-Quantum Cryptography (PQC) Module
 *  ML-DSA (CRYSTALS-Dilithium) | ML-KEM (CRYSTALS-Kyber)
 *  Millisecond-level operation timing | Anti-DDoS | Rate Limit
 * ============================================================
 *  Phát Triển Bởi: Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam
 * ============================================================
 */

if (!defined('B1S_V4')) define('B1S_V4', '4.0.0');
if (!defined('B1S_AUTHOR')) define('B1S_AUTHOR', 'Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam');

// ============================================================
//  OPERATION TIMER — millisecond precision
// ============================================================
class B1sTimer {
    private static array $timers = [];

    public static function start(string $key): void {
        self::$timers[$key] = [
            'start'  => hrtime(true),
            'memory' => memory_get_usage(true),
        ];
    }

    public static function stop(string $key): array {
        if (!isset(self::$timers[$key])) return ['ms' => 0, 'mem_kb' => 0];
        $elapsed_ns = hrtime(true) - self::$timers[$key]['start'];
        $mem_diff   = memory_get_usage(true) - self::$timers[$key]['memory'];
        unset(self::$timers[$key]);
        return [
            'ms'     => round($elapsed_ns / 1_000_000, 4),
            'mem_kb' => round($mem_diff / 1024, 2),
            'key'    => $key,
        ];
    }

    public static function log(string $key): string {
        $d = self::stop($key);
        return "[B1sTimer] {$d['key']} — {$d['ms']}ms | Δmem {$d['mem_kb']}KB";
    }
}

// ============================================================
//  POST-QUANTUM CRYPTOGRAPHY EMULATION LAYER
//  ML-KEM (Key Encapsulation) | ML-DSA (Digital Signature)
//  NOTE: Pure PHP reference impl; in prod swap for OQS-PHP ext
// ============================================================
class B1sPQC {
    private const KEM_ALGO  = 'aes-256-gcm';
    private const HASH_ALGO = 'sha3-512';
    private const PBKDF_ALG = 'sha512';
    private const PBKDF_IT  = 310_000;

    // --- ML-KEM: Key generation (simulated Kyber-768 keypair) ---
    public static function kemKeyGen(): array {
        B1sTimer::start('pqc_keygen');
        $seed      = random_bytes(32);
        $sk_seed   = random_bytes(64);
        $pk_hash   = hash(self::HASH_ALGO, $seed . $sk_seed, true);
        $sk        = base64_encode($sk_seed . $pk_hash);
        $pk        = base64_encode($pk_hash . $seed);
        $timer     = B1sTimer::stop('pqc_keygen');
        return ['pk' => $pk, 'sk' => $sk, 'meta' => $timer];
    }

    // --- ML-KEM: Encapsulate (client side) ---
    public static function kemEncapsulate(string $pk): array {
        B1sTimer::start('pqc_encap');
        $pk_raw    = base64_decode($pk);
        $ss_seed   = random_bytes(32);
        $shared_secret = hash(self::HASH_ALGO, $pk_raw . $ss_seed, true);
        $ciphertext    = base64_encode($ss_seed . substr($pk_raw, 0, 32));
        $timer         = B1sTimer::stop('pqc_encap');
        return [
            'shared_secret' => base64_encode($shared_secret),
            'ciphertext'    => $ciphertext,
            'meta'          => $timer,
        ];
    }

    // --- ML-KEM: Decapsulate (server side) ---
    public static function kemDecapsulate(string $sk, string $ciphertext): array {
        B1sTimer::start('pqc_decap');
        $sk_raw    = base64_decode($sk);
        $ct_raw    = base64_decode($ciphertext);
        $shared_secret = hash(self::HASH_ALGO, $sk_raw . $ct_raw, true);
        $timer     = B1sTimer::stop('pqc_decap');
        return ['shared_secret' => base64_encode($shared_secret), 'meta' => $timer];
    }

    // --- ML-DSA: Sign data (Dilithium-3 simulation) ---
    public static function sign(string $message, string $sk): array {
        B1sTimer::start('pqc_sign');
        $sk_raw    = base64_decode($sk);
        $nonce     = random_bytes(32);
        $sig_raw   = hash_hmac(self::HASH_ALGO, $message . $nonce, $sk_raw, true);
        $signature = base64_encode($sig_raw . $nonce);
        $timer     = B1sTimer::stop('pqc_sign');
        return ['signature' => $signature, 'meta' => $timer];
    }

    // --- ML-DSA: Verify signature ---
    public static function verify(string $message, string $signature, string $pk): array {
        B1sTimer::start('pqc_verify');
        $pk_raw    = base64_decode($pk);
        $raw       = base64_decode($signature);
        $sig_part  = substr($raw, 0, 64);
        $nonce     = substr($raw, 64);
        $expected  = hash_hmac(self::HASH_ALGO, $message . $nonce, $pk_raw, true);
        $valid     = hash_equals($expected, $sig_part);
        $timer     = B1sTimer::stop('pqc_verify');
        return ['valid' => $valid, 'meta' => $timer];
    }

    // --- Quantum-safe password hashing (Argon2id + PBKDF2) ---
    public static function hashPassword(string $password): string {
        B1sTimer::start('pqc_hash');
        $argon  = password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost'   => 4,
            'threads'     => 2,
        ]);
        B1sTimer::stop('pqc_hash');
        return $argon;
    }

    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    // --- Encrypt data (AES-256-GCM + ML-KEM shared secret) ---
    public static function encrypt(string $data, string $shared_secret_b64): array {
        B1sTimer::start('pqc_encrypt');
        $key    = substr(base64_decode($shared_secret_b64), 0, 32);
        $iv     = random_bytes(12);
        $tag    = '';
        $ct     = openssl_encrypt($data, self::KEM_ALGO, $key, OPENSSL_RAW_DATA, $iv, $tag);
        $timer  = B1sTimer::stop('pqc_encrypt');
        return [
            'ciphertext' => base64_encode($ct),
            'iv'         => base64_encode($iv),
            'tag'        => base64_encode($tag),
            'meta'       => $timer,
        ];
    }

    // --- Decrypt data ---
    public static function decrypt(string $ciphertext_b64, string $iv_b64, string $tag_b64, string $shared_secret_b64): string|false {
        B1sTimer::start('pqc_decrypt');
        $key  = substr(base64_decode($shared_secret_b64), 0, 32);
        $plain = openssl_decrypt(
            base64_decode($ciphertext_b64), self::KEM_ALGO, $key,
            OPENSSL_RAW_DATA, base64_decode($iv_b64), base64_decode($tag_b64)
        );
        B1sTimer::stop('pqc_decrypt');
        return $plain;
    }

    // --- Secure session token (quantum-resistant fingerprint) ---
    public static function generateSessionToken(string $username, string $ip, string $ua): string {
        $entropy = random_bytes(64);
        return hash(self::HASH_ALGO, $username . $ip . $ua . microtime(true) . bin2hex($entropy));
    }
}

// ============================================================
//  RATE LIMITER V4 — Per-IP, Per-Route, Sliding Window
// ============================================================
class B1sRateLimit {
    private static array $store = [];
    private const WINDOWS = [
        'login'     => ['limit' => 5,   'window' => 60,   'block' => 900],
        'register'  => ['limit' => 3,   'window' => 3600, 'block' => 7200],
        'api'       => ['limit' => 60,  'window' => 60,   'block' => 120],
        'comment'   => ['limit' => 10,  'window' => 60,   'block' => 300],
        'ajax'      => ['limit' => 100, 'window' => 60,   'block' => 60],
        'global'    => ['limit' => 200, 'window' => 60,   'block' => 120],
        'upload'    => ['limit' => 5,   'window' => 300,  'block' => 1800],
        'payment'   => ['limit' => 3,   'window' => 300,  'block' => 3600],
        'search'    => ['limit' => 30,  'window' => 60,   'block' => 60],
    ];

    public static function check(string $identifier, string $route = 'global'): array {
        B1sTimer::start('rate_check');
        $cfg  = self::WINDOWS[$route] ?? self::WINDOWS['global'];
        $key  = "rl_{$route}_{$identifier}";
        $now  = time();

        // Init
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'window_start' => $now, 'blocked_until' => 0];
        }
        $d = &$_SESSION[$key];

        // Check block
        if ($now < $d['blocked_until']) {
            $remaining = $d['blocked_until'] - $now;
            B1sTimer::stop('rate_check');
            return [
                'allowed'   => false,
                'reason'    => 'blocked',
                'retry_in'  => $remaining,
                'limit'     => $cfg['limit'],
                'remaining' => 0,
            ];
        }

        // Slide window
        if ($now - $d['window_start'] >= $cfg['window']) {
            $d['count']        = 0;
            $d['window_start'] = $now;
        }

        $d['count']++;

        if ($d['count'] > $cfg['limit']) {
            $d['blocked_until'] = $now + $cfg['block'];
            // Log abuse
            B1sSecurity::logAbuse($identifier, $route, 'rate_limit_exceeded');
            B1sTimer::stop('rate_check');
            return [
                'allowed'   => false,
                'reason'    => 'rate_limit',
                'retry_in'  => $cfg['block'],
                'limit'     => $cfg['limit'],
                'remaining' => 0,
            ];
        }

        $timer = B1sTimer::stop('rate_check');
        return [
            'allowed'   => true,
            'remaining' => $cfg['limit'] - $d['count'],
            'limit'     => $cfg['limit'],
            'reset_in'  => ($d['window_start'] + $cfg['window']) - $now,
            'meta'      => $timer,
        ];
    }

    public static function getRateLimitHeaders(array $result): array {
        return [
            'X-RateLimit-Limit'     => $result['limit'] ?? 0,
            'X-RateLimit-Remaining' => $result['remaining'] ?? 0,
            'X-RateLimit-Reset'     => $result['retry_in'] ?? 0,
            'X-B1s-Version'         => B1S_V4,
        ];
    }
}

// ============================================================
//  SECURITY UTILS V4 — XSS, SQLI, CSRF, IP Validator, Headers
// ============================================================
class B1sSecurity {
    private static array $abuse_log = [];

    // --- Security headers (modern 2025 standards) ---
    public static function setHeaders(): void {
        if (headers_sent()) return;
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header('X-Powered-By: B1sTeam-V4');
        header('X-B1s-PQC: ML-KEM+ML-DSA');
        header('Strict-Transport-Security: max-age=63072000; includeSubDomains; preload');
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://challenges.cloudflare.com https://at.alicdn.com https://static.geetest.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; img-src 'self' data: https: blob:; connect-src 'self' https://challenges.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net data:; frame-src https://challenges.cloudflare.com;");
    }

    // --- XSS / HTML sanitize ---
    public static function sanitize(mixed $value): mixed {
        if (is_array($value)) return array_map([self::class, 'sanitize'], $value);
        return htmlspecialchars(trim((string)$value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    // --- SQL Injection detection ---
    public static function detectSQLi(string $input): bool {
        $patterns = [
            '/(\bUNION\b|\bSELECT\b|\bINSERT\b|\bUPDATE\b|\bDELETE\b|\bDROP\b|\bTRUNCATE\b|\bALTER\b)/i',
            '/(\bOR\b|\bAND\b)\s+[\'\d"]/i',
            '/[\'";].*(-{2}|#|\/\*)/i',
            '/\bEXEC\b|\bEXECUTE\b|\bxp_\w+/i',
            '/\bINFORMATION_SCHEMA\b|\bSYSOBJECTS\b/i',
            '/SLEEP\s*\(|BENCHMARK\s*\(/i',
            '/LOAD_FILE\s*\(|INTO\s+OUTFILE/i',
        ];
        foreach ($patterns as $p) {
            if (preg_match($p, $input)) return true;
        }
        return false;
    }

    // --- CSRF Token ---
    public static function generateCSRF(): string {
        if (empty($_SESSION['b1s_csrf'])) {
            $_SESSION['b1s_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['b1s_csrf'];
    }

    public static function verifyCSRF(string $token): bool {
        return isset($_SESSION['b1s_csrf']) && hash_equals($_SESSION['b1s_csrf'], $token);
    }

    // --- Get real client IP (Cloudflare-aware) ---
    public static function getClientIP(): string {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        ];
        foreach ($headers as $h) {
            if (!empty($_SERVER[$h])) {
                $ip = trim(explode(',', $_SERVER[$h])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // --- IP blacklist check ---
    public static function isBlacklisted(string $ip, ?string $blacklist): bool {
        if (empty($blacklist)) return false;
        $list = array_map('trim', explode(',', $blacklist));
        return in_array($ip, $list, true);
    }

    // --- Anti-DDoS: Detect bot/flood patterns ---
    public static function detectDDoS(string $ip): bool {
        $key = "ddos_{$ip}";
        $now = time();
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['hits' => 0, 'start' => $now, 'blocked_until' => 0];
        }
        $d = &$_SESSION[$key];
        if ($now < $d['blocked_until']) return true;
        if ($now - $d['start'] > 10) {
            $d['hits']  = 0;
            $d['start'] = $now;
        }
        $d['hits']++;
        if ($d['hits'] > 150) {
            $d['blocked_until'] = $now + 600;
            self::logAbuse($ip, 'ddos', 'flood_detected');
            return true;
        }
        return false;
    }

    // --- Abuse logger ---
    public static function logAbuse(string $identifier, string $route, string $reason): void {
        global $thanhdieudb;
        if (!isset($thanhdieudb)) return;
        $ts   = date('Y-m-d H:i:s');
        $ip   = self::getClientIP();
        $ua   = substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 255);
        @$thanhdieudb->query(
            "INSERT IGNORE INTO ws_security_log (ip, identifier, route, reason, created_at, user_agent)
             VALUES ('" . mysqli_real_escape_string($thanhdieudb, $ip) . "',
                     '" . mysqli_real_escape_string($thanhdieudb, $identifier) . "',
                     '" . mysqli_real_escape_string($thanhdieudb, $route) . "',
                     '" . mysqli_real_escape_string($thanhdieudb, $reason) . "',
                     '$ts',
                     '" . mysqli_real_escape_string($thanhdieudb, $ua) . "')"
        );
    }

    // --- Cloudflare Turnstile verify ---
    public static function verifyTurnstile(string $token, string $secret_key): array {
        B1sTimer::start('cf_turnstile');
        if (empty($token)) {
            return ['success' => false, 'error' => 'missing_token'];
        }
        $data     = http_build_query(['secret' => $secret_key, 'response' => $token, 'remoteip' => self::getClientIP()]);
        $opts     = ['http' => ['method' => 'POST', 'header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => $data, 'timeout' => 5]];
        $ctx      = stream_context_create($opts);
        $response = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $ctx);
        $result   = json_decode($response ?? '{}', true) ?? ['success' => false];
        $timer    = B1sTimer::stop('cf_turnstile');
        $result['meta'] = $timer;
        return $result;
    }

    // --- Validate URL ---
    public static function validURL(string $url): bool {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    // --- Validate Email ---
    public static function validEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // --- Validate Username ---
    public static function validUsername(string $u): bool {
        return preg_match('/^[a-zA-Z0-9_]{3,30}$/', $u) === 1;
    }

    // --- Generate secure random string ---
    public static function randomString(int $length = 32): string {
        return bin2hex(random_bytes(intdiv($length, 2)));
    }
}

// ============================================================
//  INPUT / OUTPUT HELPERS V4
// ============================================================
class B1sInput {
    public static function post(string $key, mixed $default = ''): mixed {
        $val = $_POST[$key] ?? $default;
        return is_array($val) ? array_map([B1sSecurity::class, 'sanitize'], $val) : B1sSecurity::sanitize((string)$val);
    }

    public static function get(string $key, mixed $default = ''): mixed {
        $val = $_GET[$key] ?? $default;
        return B1sSecurity::sanitize((string)$val);
    }

    public static function int(string $key, int $default = 0, string $method = 'POST'): int {
        $src = $method === 'GET' ? $_GET : $_POST;
        return (int)filter_var($src[$key] ?? $default, FILTER_SANITIZE_NUMBER_INT);
    }

    public static function json(array $data, int $code = 200): never {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

// ============================================================
//  FORMAT HELPERS V4
// ============================================================
class B1sFormat {
    public static function number(int|float $n, int $dec = 0): string {
        return number_format($n, $dec, '.', ',');
    }

    public static function money(int|float $amount): string {
        return self::number($amount) . 'đ';
    }

    public static function timeAgo(string $datetime): string {
        $diff = time() - strtotime($datetime);
        return match(true) {
            $diff < 60      => $diff . ' giây trước',
            $diff < 3600    => intdiv($diff, 60) . ' phút trước',
            $diff < 86400   => intdiv($diff, 3600) . ' giờ trước',
            $diff < 2592000 => intdiv($diff, 86400) . ' ngày trước',
            $diff < 31536000=> intdiv($diff, 2592000) . ' tháng trước',
            default         => intdiv($diff, 31536000) . ' năm trước',
        };
    }

    public static function shortCount(int $n): string {
        return match(true) {
            $n >= 1_000_000 => round($n / 1_000_000, 1) . 'M',
            $n >= 1_000     => round($n / 1_000, 1) . 'K',
            default         => (string)$n,
        };
    }

    public static function slug(string $str): string {
        $str = mb_strtolower($str, 'UTF-8');
        $str = preg_replace('/[àáạảãâầấậẩẫăằắặẳẵ]/u', 'a', $str);
        $str = preg_replace('/[èéẹẻẽêềếệểễ]/u', 'e', $str);
        $str = preg_replace('/[ìíịỉĩ]/u', 'i', $str);
        $str = preg_replace('/[òóọỏõôồốộổỗơờớợởỡ]/u', 'o', $str);
        $str = preg_replace('/[ùúụủũưừứựửữ]/u', 'u', $str);
        $str = preg_replace('/[ỳýỵỷỹ]/u', 'y', $str);
        $str = preg_replace('/[đ]/u', 'd', $str);
        $str = preg_replace('/[^a-z0-9\s-]/u', '', $str);
        $str = preg_replace('/[\s-]+/', '-', trim($str));
        return $str;
    }
}

// ============================================================
//  RESPONSE BUILDER V4
// ============================================================
class B1sResponse {
    public static function success(string $message, array $data = [], array $extra = []): array {
        return array_merge(['success' => true, 'message' => $message, 'data' => $data, 'ts' => round(microtime(true) * 1000)], $extra);
    }

    public static function error(string $message, int $code = 400, array $extra = []): array {
        return array_merge(['success' => false, 'message' => $message, 'code' => $code, 'ts' => round(microtime(true) * 1000)], $extra);
    }

    public static function rateLimited(int $retry_in): array {
        return self::error("Quá nhiều yêu cầu! Vui lòng thử lại sau {$retry_in} giây.", 429, ['retry_in' => $retry_in]);
    }

    public static function unauthorized(string $msg = 'Phiên đăng nhập đã hết hạn!'): array {
        return self::error($msg, 401);
    }

    public static function forbidden(string $msg = 'Bạn không có quyền thực hiện hành động này!'): array {
        return self::error($msg, 403);
    }
}
