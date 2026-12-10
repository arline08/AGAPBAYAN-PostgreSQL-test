<?php
require_once __DIR__ . '/../includes/auth.php';
require_guest();
require_once __DIR__ . '/database.php';
$pdo = guest_db();
header('Cache-Control: no-store');
function ge($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function guest_token(): string { return $_SESSION['guest_csrf'] ??= bin2hex(random_bytes(32)); }
function guest_post_ok(): bool { return is_string($_POST['csrf'] ?? null) && hash_equals(guest_token(), $_POST['csrf']); }
function guest_value(string $key): string { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function portal_embedded(): bool { return ($_GET['embedded'] ?? '') === '1'; }
function portal_start(string $title, string $desc): void {
 $pageTitle=$title;
 if (portal_embedded()) { ?>
 <!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=ge($title)?></title><link rel="stylesheet" href="guest.css"></head><body class="portal-embedded"><main class="guest-main guest-extra"><section class="guest-page-heading"><h1 class="embedded-title"><?=ge($title)?></h1><p><?=ge($desc)?></p></section>
 <?php } else { require __DIR__.'/header.php'; ?>
 <main class="guest-main guest-extra"><a class="guest-view-all" href="index.php">← Back to Home</a><section class="guest-page-heading"><span class="guest-eyebrow">COMMUNITY HEALTH</span><h1><?=ge($title)?></h1><p><?=ge($desc)?></p></section>
 <?php }
}
function portal_end(): void { ?></main><?php if(!portal_embedded()):?><footer class="guest-footer"><p>AGAPBAYAN | Barangay San Francisco, Santo Tomas, Batangas</p><span>Community Health Information and Resource Management System</span></footer><?php endif;?></body></html><?php }
