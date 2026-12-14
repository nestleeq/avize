<?php
require_once BASE.'/config.php';
function db_err(string $m): void { @file_put_contents(DATA.'/err.log', date('c').' '.$m."\n", FILE_APPEND); }
function tq(string $sql, array $args = []): array {
  $enc = [];
  foreach ($args as $a) {
    if (is_int($a))       $enc[] = ['type'=>'integer','value'=>(string)$a];
    elseif (is_float($a)) $enc[] = ['type'=>'real','value'=>(string)$a];
    elseif (is_null($a))  $enc[] = ['type'=>'null','value'=>null];
    else                  $enc[] = ['type'=>'text','value'=>(string)$a];
  }
  $body = json_encode(['requests'=>[
    ['type'=>'execute','stmt'=>['sql'=>$sql,'args'=>$enc,'want_rows'=>true]],
    ['type'=>'close'],
  ]]);
  $ctx = stream_context_create(['http'=>[
    'method'=>'POST','timeout'=>12,'ignore_errors'=>true,
    'header'=>"Authorization: Bearer ".TURSO_TOKEN."\r\nContent-Type: application/json\r\n",
    'content'=>$body,
  ]]);
  $raw = @file_get_contents(TURSO_URL.'/v2/pipeline', false, $ctx);
  if (!$raw) { db_err('HTTP '.substr($sql,0,50)); return []; }
  $j = json_decode($raw, true);
  $r = $j['results'][0] ?? null;
  if (!$r || ($r['type'] ?? '') !== 'ok') { db_err('SQL '.substr($sql,0,50).' '.substr($raw,0,160)); return []; }
  $res = $r['response']['result'] ?? [];
  $cols = array_map(fn($c)=>$c['name'], $res['cols'] ?? []);
  $out = [];
  foreach ($res['rows'] ?? [] as $row) {
    $a = [];
    foreach ($row as $i => $v) { $a[$cols[$i] ?? $i] = $v['value'] ?? null; }
    $out[] = $a;
  }
  return $out;
}
function db_all(string $s, array $a = []): array { return tq($s, $a); }
function db_one(string $s, array $a = []): ?array { $r = tq($s, $a); return $r[0] ?? null; }
function db_run(string $s, array $a = []): void { tq($s, $a); }
