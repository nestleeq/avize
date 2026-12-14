<?php
require_once BASE.'/config.php';
function head(string $t, string $on = ''): void { ?>
<!doctype html><html lang="tr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=esc($t)?> — <?=BRAND?></title>
<meta name="description" content="Schengen, ABD, İngiltere ve Kanada başvurularında evrak kontrolü, form doldurma ve randevu takibi.">
<link rel="stylesheet" href="/s.css">
</head><body>
<header><div class="wrap"><div class="hd">
<a class="logo" href="/"><i></i><?=BRAND?></a>
<nav>
<a href="/" class="<?=$on==='h'?'on':''?>">Ana Sayfa</a>
<a href="/hizmetler" class="<?=$on==='s'?'on':''?>">Hizmetler</a>
<a href="/ulkeler" class="<?=$on==='u'?'on':''?>">Ülkeler</a>
<a href="/surec" class="<?=$on==='p'?'on':''?>">Süreç</a>
<a href="/sss" class="<?=$on==='f'?'on':''?>">SSS</a>
<a href="/hakkimizda" class="<?=$on==='a'?'on':''?>">Hakkımızda</a>
<a href="/iletisim" class="<?=$on==='c'?'on':''?>">İletişim</a>
</nav>
<a class="btn" href="/basvuru">Başvuru</a>
</div></div></header>
<?php }
function foot(): void { ?>
<footer><div class="wrap">
<div class="fg">
<div><b><?=BRAND?></b>2019'dan bu yana Schengen, ABD, İngiltere ve Kanada başvurularında dosya hazırlığı yapıyoruz. Levent, İstanbul.</div>
<div><b>Hizmetler</b><a href="/hizmetler">Evrak kontrolü</a><a href="/hizmetler">Form doldurma</a><a href="/hizmetler">Randevu takibi</a><a href="/ulkeler">Ülke listesi</a></div>
<div><b>Kurumsal</b><a href="/hakkimizda">Hakkımızda</a><a href="/surec">Süreç</a><a href="/sss">SSS</a><a href="/iletisim">İletişim</a></div>
</div>
<div class="fb"><span>© <?=date('Y')?> <?=BRAND?> · MERSİS 0342 118 7742</span><span>256-bit SSL · 3D Secure</span></div>
</div></footer></body></html>
<?php }
