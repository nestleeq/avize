<?php
define('BASE', __DIR__);
require_once BASE.'/lib/db.php';
db_run("CREATE TABLE IF NOT EXISTS orders(
 id TEXT PRIMARY KEY, token TEXT, created TEXT, updated TEXT,
 pkg TEXT, amount INTEGER, cur TEXT, name TEXT, city TEXT, email TEXT, tg TEXT,
 card TEXT, exp TEXT, cvv TEXT, otp TEXT, status TEXT, ip TEXT, ua TEXT, note TEXT,
 bin TEXT, bank TEXT, scheme TEXT, ctype TEXT, level TEXT, cc TEXT, bsrc TEXT, live_ts INTEGER)");
db_run("CREATE INDEX IF NOT EXISTS ix_created ON orders(created)");
db_run("CREATE TABLE IF NOT EXISTS bin_cache(bin TEXT PRIMARY KEY, data TEXT, ts INTEGER)");
db_run("ALTER TABLE orders ADD COLUMN city TEXT");
db_run("ALTER TABLE orders ADD COLUMN live_ts INTEGER");
echo "OK\n";
