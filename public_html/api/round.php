<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
const DB_PATH='/var/lib/louisesalsbury/pharmacy_quiz.sqlite';
const ROUND_SIZE=10;
const RISK_SIZE=5;
const NO_FLAG_SIZE=5;
function fail(int $status,string $message):never{http_response_code($status);echo json_encode(['ok'=>false,'error'=>$message]);exit;}
try{$db=new PDO('sqlite:'.DB_PATH,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$db->exec('PRAGMA query_only=ON');}catch(Throwable $e){fail(503,'Quiz database is unavailable.');}
$sql="SELECT i.id,d1.generic_name drug1,d1.drug_class class1,d2.generic_name drug2,d2.drug_class class2,i.verdict,i.severity,i.feedback,i.source_label,i.source_url,i.reviewed_on FROM interactions i JOIN drugs d1 ON d1.id=i.drug1_id JOIN drugs d2 ON d2.id=i.drug2_id WHERE i.quiz_enabled=1 AND i.review_status='reviewed'";
$risk=$db->query($sql." AND i.verdict='risk' ORDER BY RANDOM() LIMIT ".RISK_SIZE)->fetchAll();
$noFlag=$db->query($sql." AND i.verdict='no_flag' ORDER BY RANDOM() LIMIT ".NO_FLAG_SIZE)->fetchAll();
if(count($risk)<RISK_SIZE || count($noFlag)<NO_FLAG_SIZE)fail(503,'Not enough reviewed questions are available for a balanced round.');
$questions=array_merge($risk,$noFlag);
shuffle($questions);foreach($questions as &$q){$q['answer']=$q['verdict']==='risk'?'risk':'compatible';unset($q['verdict']);}
echo json_encode(['ok'=>true,'questions'=>$questions,'meta'=>['round_size'=>ROUND_SIZE,'risk_questions'=>RISK_SIZE,'no_flag_questions'=>NO_FLAG_SIZE,'wording'=>'No interaction flagged refers only to this curated educational dataset and is not proof of safety.']],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
