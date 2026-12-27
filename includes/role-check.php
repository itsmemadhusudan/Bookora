<?php
// Usage: $requiredRole = 'admin-role-name'; then include this file
require_once __DIR__ . '/auth.php';
if (!empty($requiredRole)) {
    require_role($requiredRole);
}
