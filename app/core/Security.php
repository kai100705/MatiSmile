<?php
// SECURITY helpers: response headers, error handling and the client IP.
class Security {
    public static function headers(bool $html = true): void {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(self), camera=(), microphone=()');
        header('Cross-Origin-Opener-Policy: same-origin');
        if (Cookie::isHttps()) header('Strict-Transport-Security: max-age=31536000');
        if ($html) {
            // Only our own scripts plus Leaflet (unpkg) may run. Map tiles, routing and geocoding hosts are listed explicitly.
            header("Content-Security-Policy: default-src 'self'; script-src 'self' https://unpkg.com; "
                . "style-src 'self' 'unsafe-inline' https://unpkg.com https://fonts.googleapis.com; font-src https://fonts.gstatic.com; "
                . "img-src 'self' data: https://unpkg.com https://tile.openstreetmap.org https://*.tile.openstreetmap.org; "
                . "connect-src 'self' https://nominatim.openstreetmap.org https://router.project-osrm.org; "
                . "frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
        }
    }

    // Never show PHP errors to visitors; write them to the server log instead.
    public static function hideErrors(bool $json = false): void {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        set_exception_handler(function (Throwable $e) use ($json) {
            error_log('MatiSmile: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            http_response_code(500);
            if ($json) { header('Content-Type: application/json'); exit(json_encode(['error' => 'Server error.'])); }
            exit('Something went wrong on our side. Please try again in a moment.');
        });
    }

    public static function ip(): string { return substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45); }

    // Password rule used at registration and setup.
    public static function passwordProblem(string $p): ?string {
        if (strlen($p) < 8) return 'Use a password with at least 8 characters.';
        if (!preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p)) return 'Your password needs at least one letter and one number.';
        return null;
    }
}
