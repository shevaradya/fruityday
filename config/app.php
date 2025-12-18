<?php
if (!function_exists('base_path')) {
    function base_path(): string
    {
        // Normalize the script path and detect the project base folder.
        // Works both on local (/fruityday/index.php) and hosting root (/index.php).
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $script = str_replace('\\', '/', $script);
        $segments = explode('/', trim($script, '/'));
        if (empty($segments[0])) {
            return '';
        }
        // If we are at hosting root like "/index.php", there is only one segment
        // and it looks like a file name (has a dot). In that case, no base folder.
        if (count($segments) === 1 && strpos($segments[0], '.') !== false) {
            return '';
        }
        // If we are in "/admin/xxx.php" at hosting root, also treat base as ""
        // so that front URLs like url('login.php') point to "/login.php", not "/admin/login.php".
        $last = $segments[count($segments) - 1];
        if ($segments[0] === 'admin' && strpos($last, '.') !== false) {
            return '';
        }
        // Otherwise use the first directory segment as base (e.g. "/fruityday").
        return '/' . $segments[0];
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $prefix = base_path();
        $path = ltrim($path, '/');
        return $prefix . '/' . $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path = ''): string
    {
        return url($path);
    }
}

