<?php
/**
 * audit_logs.php  -  C2: Admin only. Shows the audit trail / security events.
 * (The original loaded the whole table with no limit and included auth.php twice.)
 */
require_once __DIR__ . "/auth.php";
requireRole(["Admin"]);

$logs = $connections->query(
    "SELECT a.action, a.details, a.ip_address, a.created_at, u.username
     FROM audit_logs a
     LEFT JOIN users u ON u.id = a.user_id
     ORDER BY a.id DESC
     LIMIT 500"
);
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>USAT Clinic | Audit Logs</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include __DIR__ . "/nav.php"; ?>
<main class="container">
<h1>Audit Logs</h1><p class="muted">Record of important system activities and security events (latest 500).</p>
<section class="panel">
<table><tr><th>User</th><th>Action</th><th>Details</th><th>IP address</th><th>Date</th></tr>
<?php while ($r = $logs->fetch_assoc()): ?>
<tr>
    <td><?= e($r["username"] ?? "System / unknown") ?></td>
    <td><span class="badge"><?= e($r["action"]) ?></span></td>
    <td><?= e($r["details"]) ?></td>
    <td><?= e($r["ip_address"] ?? "") ?></td>
    <td><?= e($r["created_at"]) ?></td>
</tr>
<?php endwhile; ?>
</table>
</section>
</main></body></html>
