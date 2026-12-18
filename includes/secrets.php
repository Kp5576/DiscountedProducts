<?php
// includes/secrets.php - passwords yahin rakho. /includes/ web se band hai (.htaccess), isliye direct open nahi hoga.
// Admin password (bcrypt hash). Naya password: php -r 'echo password_hash("NAYA", PASSWORD_BCRYPT);'
const ADMIN_PASS_HASH = '$2y$11$.fR8eCe5EddKqda.VG3U2.f5ZMaHQKUjodDu5QFoXLnlnxlZBH3uS';
// MySQL (tag updater ke liye)
const DB_HOST = 'sql111.ezyro.com';
const DB_NAME = 'ezyro_42956086_dp';
const DB_USER = 'ezyro_42956086';
const DB_PASS = 'Ksp@5576';
// Optional: Amazon block se bachne ke liye proxy (jaise 'http://user:pass@host:port'). Khali = direct.
const AMAZON_PROXY = '';
