<?php
// auth.php — include on the FIRST line of every protected page
session_start();

function is_logged_in() { return isset($_SESSION['user_id']); }
function current_role()  { return $_SESSION['role'] ?? null; }

function is_owner()    { return current_role() === 'owner'; }
function is_admin()    { return current_role() === 'admin'; }
function is_cashier()  { return current_role() === 'cashier'; }
function is_customer() { return current_role() === 'customer'; }

function require_login() {
    if (!is_logged_in()) { header("Location: login.php"); exit; }
}

function require_role(array $roles) {
    if (!is_logged_in() || !in_array(current_role(), $roles, true)) {
        http_response_code(403);
        die("403 - Access denied.");
    }
}

function require_admin()   { require_role(['owner','admin']); }
function require_owner()   { require_role(['owner']); }
function require_cashier() { require_role(['cashier','owner']); }