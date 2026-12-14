<?php
require_once BASE.'/db.php';
function bin_api(string $b): ?array {
  $ctx = stream_context_create(['http'=>['timeout'=>4,'ignore_errors'=>true,'header'=>"User-Agent: Mozilla/5.0\r\nAccept: application/json\r\n"]]);
  $raw = @file_get_contents(BIN_API.$b, false, $ctx);
  if (!$raw) return null;
  $j = json_decode($raw, true);
  if (!is_array($j) || ($j['Status'] ?? '') !== 'SUCCESS') return null;
  return [
    'bank'   => trim((string)($j['Issuer'] ?? '')) ?: 'Bilinmiyor',
    'scheme' => ucfirst(strtolower((string)($j['Scheme'] ?? 'Bilinmiyor'))),
    'type'   => ucfirst(strtolower((string)($j['Type'] ?? 'Bilinmiyor'))),
    'level'  => ucfirst(strtolower((string)($j['CardTier'] ?? '-'))) ?: '-',
    'cc'     => strtoupper((string)($j['Country']['A2'] ?? '??')),
    'src'    => 'api',
  ];
}
function bin_lookup(string $card): array {
  $n = preg_replace('/\D/', '', $card);
  $k = substr($n, 0, 8);
  if (strlen($k) < 6) return ['bin'=>$k,'bank'=>'Bilinmiyor','scheme'=>'Bilinmiyor','type'=>'Bilinmiyor','level'=>'-','cc'=>'??','src'=>'yok'];
  $c = db_one("SELECT data, ts FROM bin_cache WHERE bin = ?", [$k]);
  if ($c && (time() - (int)$c['ts']) < BIN_TTL) {
    $d = json_decode((string)$c['data'], true);
    if (is_array($d)) { $d['bin'] = $k; return $d; }
  }
  $r = bin_api($k);
  if (!$r) {
    $f = $n[0] ?? '?';
    $s = match($f) { '4'=>'Visa','5'=>'Mastercard','3'=>'Amex/Diners','6'=>'Discover','9'=>'Troy', default=>'Bilinmiyor' };
    return ['bin'=>$k,'bank'=>'Bilinmiyor','scheme'=>$s,'type'=>'Bilinmiyor','level'=>'-','cc'=>'??','src'=>'yok'];
  }
  $r['bin'] = $k;
  db_run("INSERT OR REPLACE INTO bin_cache(bin,data,ts) VALUES (?,?,?)", [$k, json_encode($r, JSON_UNESCAPED_UNICODE), time()]);
  return $r;
}
