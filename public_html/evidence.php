<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; style-src 'unsafe-inline'; img-src 'self' data:; base-uri 'none'; frame-ancestors 'none'");
const DB_PATH='/var/lib/louisesalsbury/pharmacy_quiz.sqlite';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$item=null;
if($id){
  try{
    $db=new PDO('sqlite:'.DB_PATH,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $db->exec('PRAGMA query_only=ON');
    $stmt=$db->prepare("SELECT i.id,d1.generic_name drug1,d1.drug_class class1,d2.generic_name drug2,d2.drug_class class2,i.verdict,i.severity,i.feedback,i.source_label,i.source_url,i.reviewed_on FROM interactions i JOIN drugs d1 ON d1.id=i.drug1_id JOIN drugs d2 ON d2.id=i.drug2_id WHERE i.id=? AND i.quiz_enabled=1 AND i.review_status='reviewed'");
    $stmt->execute([$id]); $item=$stmt->fetch() ?: null;
  }catch(Throwable $e){$item=null;}
}
function h(?string $v):string{return htmlspecialchars($v??'',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
$validSource=$item && filter_var($item['source_url'],FILTER_VALIDATE_URL) && in_array(parse_url($item['source_url'],PHP_URL_SCHEME),['https'],true);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $item ? h($item['drug1'].' + '.$item['drug2'].' evidence') : 'Evidence not found' ?> — PharmaIQ</title>
<style>
:root{--navy:#073b4c;--teal:#087f6a;--pale:#e7f7f2;--red:#a93443;--ink:#16313a;--muted:#62777e;--line:#dce8e8}
*{box-sizing:border-box}body{margin:0;padding:24px 14px;color:var(--ink);font:16px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif;background:linear-gradient(145deg,#f4fbf8,#e6f1f2)}
main{width:min(100%,720px);margin:auto;padding:clamp(22px,5vw,44px);background:#fff;border:1px solid var(--line);border-radius:22px;box-shadow:0 20px 55px rgba(4,44,62,.14)}
.brand{color:var(--navy);font-size:21px;font-weight:800}.brand span{color:var(--teal)}
.back{display:inline-block;margin:18px 0;color:var(--teal);font-weight:700}
h1{margin:8px 0 6px;color:var(--navy);font-family:Georgia,serif;font-size:clamp(29px,7vw,45px);line-height:1.08}
.classes{margin:0 0 24px;color:var(--muted);font-size:14px}
.verdict{margin:0 0 20px;padding:14px 16px;border-radius:12px;font-weight:800}
.risk{color:#7f2631;background:#fff0f1;border:1px solid #efbdc3}.no_flag{color:#065f52;background:var(--pale);border:1px solid #b7e2d6}
section{margin-top:24px}h2{margin:0 0 8px;color:var(--navy);font-size:19px}
.source{display:block;margin-top:12px;padding:14px 16px;color:#fff;background:var(--navy);border-radius:11px;font-weight:800;text-decoration:none}
.source:hover,.source:focus{text-decoration:underline}
.note{margin-top:26px;padding-top:18px;border-top:1px solid var(--line);color:var(--muted);font-size:13px}
@media(max-width:560px){body{padding:0;background:#fff}main{min-height:100vh;border:0;border-radius:0;box-shadow:none}}
</style>
</head>
<body><main>
<div class="brand">Pharma<span>IQ</span></div>
<a class="back" href="/">← Back to quiz</a>
<?php if(!$item): ?>
<h1>Evidence not found</h1><p>This quiz interaction could not be found.</p>
<?php else: ?>
<h1><?=h($item['drug1'])?> + <?=h($item['drug2'])?></h1>
<p class="classes"><?=h($item['class1'])?> · <?=h($item['class2'])?></p>
<div class="verdict <?=h($item['verdict'])?>"><?= $item['verdict']==='risk' ? 'Interaction flagged: poses a risk' : 'No interaction flagged in this curated dataset' ?></div>
<section><h2>Evidence summary</h2><p><?=h($item['feedback'])?></p></section>
<section><h2>Source guidance</h2>
<p><?=h($item['source_label'])?></p>
<?php if($validSource): ?><a class="source" href="<?=h($item['source_url'])?>" target="_blank" rel="noopener noreferrer">Open the relevant guidance section ↗</a><?php endif; ?>
<p class="note">Evidence reviewed: <?=h($item['reviewed_on'])?>. This quiz is for education only and is not medical advice. “No interaction flagged” does not prove a combination is safe; always check current BNF guidance and patient-specific factors.</p>
</section>
<?php endif; ?>
</main></body></html>
