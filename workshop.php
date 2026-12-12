<?php
/* REQ.06 — single-file workshop. PHP 8+, MySQL/MariaDB, PDO MySQL.
   Set database credentials below for Laragon. First setup requires a local browser. */
const DB_HOST='127.0.0.1'; const DB_USER='root'; const DB_PASS=''; const DB_NAME='req06_workshop';
const LIMITS=[9,6,9,6,7,7,7,7,7,7];
const STAGES=['ห้องพักทีม','Requirement Detective','Banana Vote','Team Brainstorming','Classification · Learning','Classification · Board','Ambiguity Quiz','Requirement Review','Requirement Board','Final Summary'];
const CATS=['Functional Requirement','Non-functional Requirement','Constraint'];
const CLASS_CARDS=['ระบบค้นหาสินค้าได้','แสดงผลภายใน 2 วินาที','ต้องใช้ MySQL','ระบบจองบริการได้','รองรับผู้ใช้พร้อมกัน 500 คน','ต้องทำงานผ่านเว็บเบราว์เซอร์','ระบบส่งการแจ้งเตือนได้','ตัวอักษรอ่านง่าย'];
const CLUES=['อยากให้ระบบแจ้งเตือนเมื่อจองสำเร็จ','ลูกค้าต้องค้นหาบริการได้','เจ้าของร้านอยากดูรายการจอง','อยากให้ยกเลิกการจองได้','อยากให้เปิดเว็บได้บนมือถือ','อยากให้โหลดเร็ว','อยากให้มีประวัติการจอง','อยากให้ลูกค้าติดต่อร้านได้','อยากให้แสดงเวลาว่าง'];
const REVIEW=['อยากได้เว็บสีดำ แต่ดูสว่าง ๆ','เจ้าของร้านชอบสีเขียว เพราะเป็นสีมงคล','อยากให้ลูกค้าจองบริการผ่านเว็บได้','ตำแหน่งปุ่มต้องถูกหลักฮวงจุ้ย','ไม่อยากให้ลูกค้าต้องสมัครสมาชิก','อยากเก็บประวัติการจองของลูกค้า','หน้าเว็บต้องดูแพง แต่ไม่เยอะ','อยากให้ระบบใช้งานง่ายสำหรับทุกคน','อยากให้หน้าเว็บแสดงเวลาว่างของร้าน'];
const QUESTIONS=[['The chicken is ready to eat.',['ไก่พร้อมถูกกิน','ไก่พร้อมกินอาหาร','ไก่กำลังจะกิน','ไก่ถูกเตรียมไว้แล้ว']],['ฉันเห็นคนถือกล้องบนดาดฟ้า',['คนถือกล้องอยู่บนดาดฟ้า','ฉันอยู่บนดาดฟ้า','ทั้งสองคนอยู่บนดาดฟ้า','กล้องอยู่บนดาดฟ้า']],['ลูกค้าบอกว่าอยากได้ระบบเร็ว ๆ',['ระบบตอบสนองเร็ว','พัฒนาเสร็จเร็ว','เปิดหน้าเว็บเร็ว','ทำหลายอย่างพร้อมกัน']],['อยากได้เว็บไซต์สีดำ แต่ดูสว่าง ๆ',['พื้นดำ ตัวอักษรสว่าง','สีเทาอ่อน','พื้นขาว ตกแต่งสีดำ','สีดำที่มีแสงประกอบ']],['อยากให้ระบบใช้งานง่ายสำหรับทุกคน',['มีปุ่มน้อย','ไม่ต้องสมัครสมาชิก','รองรับทุกช่วงวัย','ใช้งานได้ทุกอุปกรณ์']]];
ini_set('display_errors','0'); session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off']); session_start();
header('Cache-Control: no-store'); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: same-origin'); header('X-Frame-Options: DENY');
function fail($m,$code=400){http_response_code($code);header('Content-Type: application/json; charset=utf-8');echo json_encode(['error'=>$m],JSON_UNESCAPED_UNICODE);exit;}
function out($x){header('Content-Type: application/json; charset=utf-8');echo json_encode($x,JSON_UNESCAPED_UNICODE);exit;}
function q($sql,$a=[]){global $db;$s=$db->prepare($sql);$s->execute($a);return $s;}
function clean($x,$n=500){if(!is_string($x)||!preg_match('//u',$x))throw new Exception('ข้อความไม่ถูกต้อง');$x=trim($x);if($x===''||preg_match_all('/./us',$x)>$n)throw new Exception('ข้อความว่างหรือยาวเกินกำหนด');return $x;}
function num($x,$lo,$hi){if(filter_var($x,FILTER_VALIDATE_INT)===false||$x<$lo||$x>$hi)throw new Exception('ตัวเลขไม่ถูกต้อง');return (int)$x;}
function initial(){return ['stage'=>0,'phase'=>'idle','deadline'=>0,'remaining'=>0,'question'=>0,'spies'=>array_fill(0,10,1),'duration'=>60,'countdown'=>0,'classboard'=>array_fill(0,count(CLASS_CARDS),-1),'summary'=>'','clientStages'=>[],'approved'=>[],'teamClass'=>[],'joinurl'=>'','questions'=>QUESTIONS];}
try{$db=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);try{$db->exec('USE `'.DB_NAME.'`');$db->query('SELECT id FROM config LIMIT 1');$initialized=true;}catch(PDOException $e){$initialized=false;$db->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');$db->exec('USE `'.DB_NAME.'`');}if(!$initialized){
$db->exec("CREATE TABLE IF NOT EXISTS config (id INT PRIMARY KEY, state LONGTEXT NOT NULL, adminhash VARCHAR(255) NOT NULL DEFAULT '') ENGINE=InnoDB");
$db->exec('CREATE TABLE IF NOT EXISTS teams (id INT PRIMARY KEY,name VARCHAR(100) NOT NULL) ENGINE=InnoDB');
$db->exec('CREATE TABLE IF NOT EXISTS players (id INT AUTO_INCREMENT PRIMARY KEY, token CHAR(64) UNIQUE, team INT NOT NULL, name VARCHAR(100) NOT NULL, score INT NOT NULL DEFAULT 0, spy INT NOT NULL DEFAULT 0, clue INT NOT NULL DEFAULT -1, seen INT NOT NULL, tap_at DOUBLE NOT NULL DEFAULT 0, INDEX(team)) ENGINE=InnoDB');
$db->exec('CREATE TABLE IF NOT EXISTS answers (player INT, kind VARCHAR(20), item INT, val INT, PRIMARY KEY(player,kind,item)) ENGINE=InnoDB');
$db->exec('CREATE TABLE IF NOT EXISTS posts (id INT AUTO_INCREMENT PRIMARY KEY, team INT, player INT, kind VARCHAR(20), body TEXT, created INT, INDEX(kind,team)) ENGINE=InnoDB');
q('INSERT IGNORE INTO config(id,state) VALUES(1,?)',[json_encode(initial(),JSON_UNESCAPED_UNICODE)]);foreach(LIMITS as $i=>$n)q('INSERT IGNORE INTO teams VALUES(?,?)',[$i,'มกุล '.$i]);}
}catch(Throwable $e){http_response_code(503);exit('เชื่อม MySQL ไม่สำเร็จ: เปิด Laragon Start All และตรวจสอบ DB_HOST / DB_USER / DB_PASS และ PDO MySQL ใน workshop.php');}
$view=$_GET['view']??'participant';if(!in_array($view,['participant','admin','projector'],true))$view='participant';
// Remember participants across PHP session expiry. The random token is never sent to JavaScript.
function rememberCookie($value){
    $host=strtolower(explode(':',$_SERVER['HTTP_HOST']??'')[0]);
    $https=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off') || str_ends_with($host,'.ts.net');
    setcookie('req06_remember',$value,[
        'expires'=>$value===''?time()-3600:time()+7*86400,
        'path'=>'/workshop.php','secure'=>$https,'httponly'=>true,'samesite'=>'Lax'
    ]);
}
$_SESSION['csrf']??=bin2hex(random_bytes(24));$csrf=$_SESSION['csrf'];$admin=!empty($_SESSION['admin']);
$token=$_SESSION['player']??'';
if($token!=='' && !q('SELECT id FROM players WHERE token=?',[$token])->fetchColumn()){
    unset($_SESSION['player']);$token='';rememberCookie('');
}
if($token===''){
    $saved=$_COOKIE['req06_remember']??'';
    if(is_string($saved)&&preg_match('/^[a-f0-9]{64}$/D',$saved)){
        if(q('SELECT id FROM players WHERE token=?',[$saved])->fetchColumn()){
            $token=$saved;$_SESSION['player']=$saved;
        }else{rememberCookie('');}
    }
}else if(($_COOKIE['req06_remember']??'')!==$token){
    // Upgrade members who joined before the remember-me feature was added.
    rememberCookie($token);
}

function getplayer(){global $token;return $token?q('SELECT * FROM players WHERE token=?',[$token])->fetch():false;}
function state($lock=false){return array_replace(initial(),json_decode(q('SELECT state FROM config WHERE id=1'.($lock?' FOR UPDATE':''))->fetchColumn(),true));}
function save($s){q('UPDATE config SET state=? WHERE id=1',[json_encode($s,JSON_UNESCAPED_UNICODE)]);}
function active($s){return $s['phase']==='running'&&(!$s['deadline']||time()<$s['deadline']);}
function assign($s){foreach(LIMITS as $t=>$n){$ids=q('SELECT id FROM players WHERE team=? ORDER BY id',[$t])->fetchAll(PDO::FETCH_COLUMN);if(!$ids)continue;if($s['spies'][$t]>=count($ids))throw new Exception('มกุล '.$t.' ต้องมีสมาชิกปกติอย่างน้อย 1 คน');shuffle($ids);$k=0;foreach($ids as $i=>$id)q('UPDATE players SET spy=?,clue=? WHERE id=?',[$i<$s['spies'][$t]?1:0,$i<$s['spies'][$t]?-1:$k++,$id]);}}
if(isset($_GET['api'])){
$action=$_GET['api'];$data=json_decode(file_get_contents('php://input'),true)?:[];
if($action==='state'){
$p=getplayer();session_write_close();$s=state();if($p&&time()-(int)$p['seen']>=8)q('UPDATE players SET seen=? WHERE id=?',[time(),$p['id']]);
$teams=q('SELECT t.id,t.name,COUNT(p.id) total,COALESCE(SUM(p.score),0) score FROM teams t LEFT JOIN players p ON p.team=t.id GROUP BY t.id,t.name ORDER BY t.id')->fetchAll();
foreach($teams as &$t){$t['capacity']=LIMITS[$t['id']];}unset($t);
$r=['s'=>$s,'teams'=>$teams,'now'=>time(),'admin'=>$admin,'setup'=>q('SELECT adminhash FROM config WHERE id=1')->fetchColumn()==='','stages'=>STAGES,'cats'=>CATS,'classcards'=>CLASS_CARDS];
if(!$admin||$view!=='admin'){unset($r['s']['spies'],$r['s']['clientStages']);} if($view!=='admin')unset($r['s']['teamClass']);if($view==='admin'&&$admin){$r['members']=q('SELECT id,team,name,score,spy,seen FROM players ORDER BY team,id')->fetchAll();}
if($p){$r['teamClass']=$s['teamClass'][$p['team']]??[];$r['me']=['id'=>(int)$p['id'],'name'=>$p['name'],'team'=>(int)$p['team'],'score'=>(int)$p['score']];$r['teamMembers']=q('SELECT id,name,score,seen'.($s['stage']===2&&$s['phase']==='revealed'?',spy':'').' FROM players WHERE team=? ORDER BY id',[$p['team']])->fetchAll();if($s['stage']===1)$r['card']=$p['spy']?'':(CLUES[$p['clue']]??'รอแจกการ์ด');if($s['stage']===6||$s['stage']===7||$s['stage']===8)$r['review']=REVIEW[((int)q('SELECT COUNT(*) FROM players WHERE team=? AND id<?',[$p['team'],$p['id']])->fetchColumn())%count(REVIEW)];$r['mine']=q('SELECT kind,item,val FROM answers WHERE player=?',[$p['id']])->fetchAll();}
if($view==='admin'&&$admin)$r['posts']=q('SELECT a.*,p.name FROM posts a LEFT JOIN players p ON p.id=a.player ORDER BY a.id')->fetchAll();elseif($view==='projector')$r['posts']=in_array($s['stage'],[3,7,8],true)?array_values(array_filter(q("SELECT a.*,p.name FROM posts a LEFT JOIN players p ON p.id=a.player WHERE a.kind IN ('idea','req') ORDER BY a.id")->fetchAll(),fn($p)=>in_array((int)$p['id'],$s['approved'],true))):[];elseif($p)$r['posts']=q('SELECT a.*,p.name FROM posts a LEFT JOIN players p ON p.id=a.player WHERE a.team=? OR (a.team=-1 AND a.kind=\'client\') ORDER BY a.id',[$p['team']])->fetchAll();
if($p&&isset($r['posts'])&&$view==='participant')$r['posts']=array_values(array_filter($r['posts'],fn($x)=>$x['kind']!=='client'||($s['clientStages'][$x['id']]??-1)===$s['stage']));
if($s['stage']===6&&($s['phase']==='revealed'||($s['phase']==='running'&&time()>=$s['deadline']))||$admin&&$view==='admin')$r['quizCounts']=q("SELECT val,COUNT(*) n FROM answers WHERE kind='quiz' AND item=? GROUP BY val",[$s['question']])->fetchAll();
if($s['stage']===5){$counts=[];foreach($s['teamClass'] as $items)foreach($items as $i=>$v){$key=$i.':'.$v;if(!isset($counts[$key]))$counts[$key]=['item'=>$i,'val'=>$v,'n'=>0];$counts[$key]['n']++;}$r['classCounts']=array_values($counts);if($view==='projector'||($view==='admin'&&$admin))$r['classTeams']=$s['teamClass'];}
if($s['stage']===2){$r['voteProgress']=q("SELECT p.team,COUNT(*) n FROM answers a JOIN players p ON p.id=a.player WHERE a.kind='vote' GROUP BY p.team")->fetchAll();if($s['phase']==='revealed'||$admin&&$view==='admin'){$r['voteCounts']=q("SELECT val,COUNT(*) n FROM answers WHERE kind='vote' GROUP BY val")->fetchAll();if($s['phase']==='revealed'&&$view==='projector')$r['revealedSpies']=q('SELECT team,name FROM players WHERE spy=1')->fetchAll();}}
out($r);}
if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals($csrf,(string)($_SERVER['HTTP_X_CSRF']??'')))fail('คำขอไม่ถูกต้อง',403);
try{
if($action==='setup'||$action==='login'){$pass=clean($data['password']??'',200);$hash=q('SELECT adminhash FROM config WHERE id=1')->fetchColumn();if($action==='setup'){if($hash!==''||!in_array($_SERVER['REMOTE_ADDR'],['127.0.0.1','::1'],true)||isset($_SERVER['HTTP_CF_CONNECTING_IP'])||isset($_SERVER['HTTP_X_FORWARDED_FOR']))throw new Exception('ตั้งรหัสครั้งแรกจาก localhost ก่อนเปิด Tunnel');if(strlen($pass)<12)throw new Exception('รหัสผ่านอย่างน้อย 12 ตัวอักษร');q("UPDATE config SET adminhash=? WHERE id=1 AND adminhash=''",[password_hash($pass,PASSWORD_DEFAULT)]);$hash=q('SELECT adminhash FROM config WHERE id=1')->fetchColumn();}if(!password_verify($pass,$hash)){usleep(700000);throw new Exception('รหัสผ่านไม่ถูกต้อง');}session_regenerate_id(true);$_SESSION['admin']=true;out(['ok'=>true]);}
if($action==='logout'){unset($_SESSION['admin']);out(['ok'=>true]);}
if($action==='join'){$name=clean($data['name']??'',24);$team=num($data['team']??-1,0,9);if(getplayer())out(['ok'=>true]);$db->beginTransaction();$s=state(true);if($s['stage']!==0)throw new Exception('ปิดรับสมาชิกแล้ว');if((int)q('SELECT COUNT(*) FROM players WHERE team=?',[$team])->fetchColumn()>=LIMITS[$team])throw new Exception('ทีมเต็มแล้ว');$token=bin2hex(random_bytes(32));q('INSERT INTO players(token,team,name,seen) VALUES(?,?,?,?)',[$token,$team,$name,time()]);$db->commit();$_SESSION['player']=$token;rememberCookie($token);out(['ok'=>true]);}
$p=getplayer();session_write_close();$db->beginTransaction();$s=state(true);
if($action==='control'){
if(!$admin)throw new Exception('ไม่มีสิทธิ์');$cmd=$data['cmd']??'';
switch($cmd){case 'settings':if($s['stage']!==0)throw new Exception('ตั้งสายลับก่อนเริ่ม');foreach(LIMITS as $i=>$n)$s['spies'][$i]=num($data['spies'][$i]??-1,0,$n-1);$s['joinurl']=trim((string)($data['joinurl']??''));if($s['joinurl']!==''&&!preg_match('~^https?://[^\s]+$~',$s['joinurl']))throw new Exception('URL ไม่ถูกต้อง');break;
case 'stage':$next=num($data['stage']??-1,0,9);if($s['stage']===0&&$next!==1)throw new Exception('เริ่มจาก Requirement Detective ก่อน');if($next===1&&$s['stage']===0){assign($s);$s['countdown']=time()+3;}$s['clientStages']=[];$s['stage']=$next;$s['phase']='idle';$s['deadline']=0;$s['remaining']=0;if($next===6)$s['question']=0;break;
case 'start':if($s['phase']==='revealed')throw new Exception('เฉลยแล้ว');$s['duration']=num($data['duration']??60,1,3600);$s['phase']='running';$s['deadline']=time()+$s['duration'];break;
case 'pause':if($s['phase']!=='running')throw new Exception('ยังไม่เริ่ม');$s['remaining']=max(0,$s['deadline']-time());$s['phase']='paused';break;
case 'resume':if($s['phase']!=='paused')throw new Exception('ยังไม่ได้พัก');$s['phase']='running';$s['deadline']=time()+$s['remaining'];break;
case 'reveal':$s['phase']='revealed';$s['deadline']=0;break;
case 'nextquestion':if($s['stage']!==6||!($s['phase']==='revealed'||($s['phase']==='running'&&time()>=$s['deadline']))||$s['question']>=4)throw new Exception('ยังไม่สามารถเปลี่ยนข้อ');$s['question']++;$s['phase']='idle';$s['deadline']=0;break;
case 'classmove':$s['classboard'][num($data['item']??-1,0,count(CLASS_CARDS)-1)]=num($data['cat']??-2,-1,2);break;
case 'client':$t=num($data['team']??-2,-1,9);q('INSERT INTO posts(team,player,kind,body,created) VALUES(?,0,\'client\',?,?)',[$t,clean($data['body']??''),time()]);$s['clientStages'][(int)$db->lastInsertId()]=$s['stage'];break;
case 'summary':$s['summary']=clean($data['body']??'',4000);break;
case 'questions':if($s['stage']===6)throw new Exception('แก้คำถามก่อนหรือหลังช่วง Quiz');$qs=$data['questions']??[];if(count($qs)!==5)throw new Exception('ต้องมี 5 ข้อ');foreach($qs as &$v){$v[0]=clean($v[0]??'',250);if(count($v[1]??[])!==4)throw new Exception('ต้องมี 4 ตัวเลือก');foreach($v[1] as &$a)$a=clean($a,150);unset($a);}unset($v);$s['questions']=$qs;break;
case 'reset':if(($data['confirm']??'')!=='RESET REQ06')throw new Exception('ยืนยันไม่ถูกต้อง');q('DELETE FROM answers');q('DELETE FROM posts');q('DELETE FROM players');foreach(LIMITS as $i=>$n)q('UPDATE teams SET name=? WHERE id=?',['มกุล '.$i,$i]);$s=initial();break;
default:throw new Exception('คำสั่งไม่ถูกต้อง');}save($s);
}else{if(!$p)throw new Exception('กรุณาเข้าทีมก่อน');$id=$p['id'];$t=$p['team'];switch($action){
case 'tap':if($s['stage']!==0)throw new Exception('เกมจบแล้ว');$n=num($data['n']??1,1,20);$now=microtime(true);$last=(float)q('SELECT tap_at FROM players WHERE id=?',[$id])->fetchColumn();$allow=min($n,max(0,(int)(($now-$last)*15)+1));q('UPDATE players SET score=score+?,tap_at=? WHERE id=?',[$allow,$now,$id]);break;
case 'rename':if($s['stage']!==0)throw new Exception('แก้ชื่อได้ในห้องพัก');q('UPDATE teams SET name=? WHERE id=?',[clean($data['name']??'',24),$t]);break;
case 'vote':if($s['stage']!==2||!in_array($s['phase'],['running','paused'],true))throw new Exception('ยังไม่เปิดโหวตหรือปิดแล้ว');$v=num($data['val']??0,1,PHP_INT_MAX);if(!q('SELECT id FROM players WHERE id=? AND team=?',[$v,$t])->fetch())throw new Exception('เลือกได้เฉพาะสมาชิกในทีม');q("INSERT INTO answers VALUES(?,'vote',0,?) ON DUPLICATE KEY UPDATE val=VALUES(val)",[$id,$v]);break;
case 'quiz':if($s['stage']!==6||!active($s)||($data['item']??-1)!==$s['question'])throw new Exception('ปิดรับคำตอบแล้ว');q("INSERT INTO answers VALUES(?,'quiz',?,?) ON DUPLICATE KEY UPDATE val=VALUES(val)",[$id,$s['question'],num($data['val']??-1,0,3)]);break;
case 'class':if($s['stage']!==5||!active($s))throw new Exception('ยังไม่เปิดกิจกรรม');$s['teamClass'][$t][num($data['item']??-1,0,count(CLASS_CARDS)-1)]=num($data['val']??-1,0,count(CATS)-1);save($s);break;
case 'post':$kind=$s['stage']===3?'idea':($s['stage']===7?(!empty($data['chat'])?'reviewchat':'req'):'');if(!$kind||!active($s))throw new Exception('ยังไม่เปิดรับข้อความ');if((int)q('SELECT COUNT(*) FROM posts WHERE player=? AND created>=?',[$id,time()-5])->fetchColumn()>=5)throw new Exception('ส่งข้อความเร็วเกินไป');q('INSERT INTO posts(team,player,kind,body,created) VALUES(?,?,?,?,?)',[$t,$id,$kind,clean($data['body']??''),time()]);break;
case 'approve':$pid=num($data['id']??0,1,PHP_INT_MAX);$kind=$s['stage']===3?'idea':($s['stage']===7?'req':'');if(!$kind||$s['phase']==='revealed')throw new Exception('ปิดการอนุมัติแล้ว');if(!q('SELECT id FROM posts WHERE id=? AND team=? AND kind=?',[$pid,$t,$kind])->fetch())throw new Exception('อนุมัติได้เฉพาะข้อความของมกุลตนเอง');$s['approved']=array_values(array_diff($s['approved'],[$pid]));if(!empty($data['show']))$s['approved'][]=$pid;save($s);break;
case 'delete':if($s['stage']!==7||!active($s))throw new Exception('ปิดแก้ไขแล้ว');q("DELETE FROM posts WHERE id=? AND player=? AND kind='req'",[num($data['id']??0,1,PHP_INT_MAX),$id]);break;
default:throw new Exception('คำสั่งไม่ถูกต้อง');}}
$db->commit();out(['ok'=>true]);}catch(Throwable $e){if($db->inTransaction())$db->rollBack();fail($e instanceof PDOException?'ฐานข้อมูลขัดข้อง กรุณาลองใหม่':$e->getMessage());}}
?>
<!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>REQ.06 Workshop</title><style>
*{box-sizing:border-box}body{margin:0;background:#edf1f7;color:#19365d;font:15px system-ui,sans-serif}button,input,textarea,select{font:inherit}button{cursor:pointer;border:1px solid #cbd5e1;border-radius:13px;background:white;color:#19365d;padding:12px;font-weight:700}button:disabled{opacity:.45;cursor:default}button.selected,.primary{background:#19365d;color:white;border-color:#19365d}input,textarea,select{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:10px;background:white;color:#19365d}textarea{resize:vertical}h1,h2,h3,p{margin:0 0 8px}small,.muted{color:#64748b}header{background:#19365d;color:white;padding:15px 18px;border-radius:0 0 19px 19px}header small{color:#bfd1e9}main{padding:12px;max-width:480px;margin:auto}.panel{background:white;border-radius:17px;padding:14px;margin-bottom:10px;box-shadow:0 2px 8px #19365d0a}.grid{display:grid;gap:9px}.g2{grid-template-columns:repeat(2,minmax(0,1fr))}.g3{grid-template-columns:repeat(3,minmax(0,1fr))}.row{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.spread{justify-content:space-between}.full{width:100%}.tile{min-height:80px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px}.square{aspect-ratio:1;display:flex;flex-direction:column;justify-content:space-between;text-align:center;overflow-wrap:anywhere}.square b{font-size:17px}.circle{border-radius:50%;width:64px;height:64px;font-size:25px;padding:0}.center{text-align:center}.track{height:7px;background:#e7ebf2;border-radius:20px;overflow:hidden}.fill{height:100%;background:#eac04e;border-radius:20px}.rank{margin:5px 0}.rank small{font-size:11px}.members{display:flex;flex-wrap:wrap;gap:5px;justify-content:center}.member{font-size:10px;text-align:center;min-width:32px;max-width:70px;overflow-wrap:anywhere}.catbox{background:#fff0b6;border-radius:13px;text-align:center;padding:6px;position:relative}.cat{background:none;border:0;padding:0;touch-action:manipulation;user-select:none}.cat img{height:clamp(80px,19svh,170px);max-width:100%;object-fit:contain}.cat:active img,.cat.hit img{transform:scale(.88) rotate(-4deg)}.pop{position:absolute;left:65%;top:25%;font-size:25px;color:#b17b00;font-weight:900;pointer-events:none}.bubble{border:1px solid #c5d1e1;border-radius:15px;padding:10px;margin:6px 0;white-space:pre-wrap;overflow-wrap:anywhere}.alert{background:#fff0b6;border:1px solid #e5c86e;padding:10px;border-radius:12px;margin:8px 0}.timer{font-size:28px;font-weight:900;font-variant-numeric:tabular-nums}.wide main{max-width:1350px}.wide header{border-radius:0}.adminlayout{display:grid;grid-template-columns:230px 1fr;gap:12px}.adminlayout button{margin:3px 0}.projector{background:#19365d;color:white;min-height:100vh}.projector .panel{color:#19365d}.projector main{max-width:1400px;padding:30px}.projector h1{font-size:clamp(28px,4vw,60px)}.projector h2{font-size:clamp(22px,3vw,44px)}.projector .panel{font-size:clamp(16px,2vw,28px)}.bars{display:flex;align-items:end;gap:20px;height:260px;justify-content:center}.barcol{flex:1;text-align:center;max-width:220px}.bar{background:#a6bddc;border-radius:10px 10px 0 0;min-height:2px}.toast{position:fixed;bottom:12px;left:50%;transform:translateX(-50%);background:#19365d;color:white;padding:10px 16px;border-radius:12px;z-index:9;max-width:95%;display:none}.overlay{position:fixed;inset:0;background:#19365d;color:white;display:grid;place-content:center;text-align:center;font-size:90px;font-weight:900;z-index:8}.room .panel{padding:9px 12px;margin-bottom:7px}.room h2{font-size:18px}.room header{padding:9px 15px}.room main{padding:7px}.room .catbox{padding:3px}.room .member{font-size:9px}.room .timer{font-size:20px}@media(max-width:700px){.adminlayout{grid-template-columns:1fr}.projector main{padding:12px}}@media(max-height:750px){.room .cat img{height:90px}.room .panel{padding:6px 9px}.room header{padding:7px 12px}} 
.projector-fullscreen{position:fixed;top:12px;right:12px;z-index:1000}
/* Fullscreen keeps the original slide layout and colors. */
html:fullscreen,html:fullscreen::backdrop{background:#19365d}
html:fullscreen body.projector{background:#19365d;color:white;min-height:100vh}
html:fullscreen .projector-fullscreen{display:none!important}
html:fullscreen body.projector #app{min-height:100vh;background:#19365d}

/* กรอบสีเหลืองเป็นพื้นที่กดทั้งหมด */
.catbox {
  position: relative;
  cursor: pointer;
  touch-action: manipulation;
}

/* เอฟเฟกต์กล้วย +1 ตรงจุดที่แตะ */
.banana-tap-effect {
  position: absolute;
  z-index: 20;
  pointer-events: none;
  white-space: nowrap;

  font-size: 15px;
  font-weight: 500;
  color: #ff7a00;
  text-shadow: 1px 2px 0 white;

  animation: bananaTapFloat 0.65s ease-out forwards;
}

/* แอนิเมชันลอยขึ้นแล้วจางหาย */
@keyframes bananaTapFloat {
  0% {
    opacity: 1;
    transform: translate(-50%, -50%) scale(0.7);
  }

  40% {
    opacity: 1;
    transform: translate(-50%, -100%) scale(1.3);
  }

  100% {
    opacity: 0;
    transform: translate(-50%, -180%) scale(1);
  }
}

</style></head><body><div id="app"></div><div id="toast" class="toast"></div><script>
const VIEW=<?=json_encode($view)?>, CSRF=<?=json_encode($csrf)?>, CAT='data:image/webp;base64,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';
const $=id=>document.getElementById(id), esc=x=>String(x??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let D=null, busy=false, nick='', chosen=-1, joinStep=0, localTaps=0, sending=false, lastKey='', pendingVote=null, pendingQuiz=null, pendingClass={}, lastClient=0, noticeTimer, formDirty=false, boot=true, pollBusy=false;
function toast(t){$('toast').textContent=t;$('toast').style.display='block';clearTimeout(noticeTimer);noticeTimer=setTimeout(()=>$('toast').style.display='none',3500)}
async function api(a,data){let r=await fetch('?view='+VIEW+'&api='+a,{method:data===undefined?'GET':'POST',headers:{'Content-Type':'application/json','X-CSRF':CSRF},body:data===undefined?undefined:JSON.stringify(data),cache:'no-store'});let j=await r.json();if(!r.ok||j.error)throw Error(j.error||'เชื่อมต่อไม่ได้');return j}
async function act(a,data){try{await api(a,data);await refresh(true);return true}catch(e){toast(e.message);return false}}
function control(cmd,extra={}){return act('control',{cmd,...extra})}
function head(t,sub=''){return `<header><small>REQ.06 · SOFTWARE REQUIREMENT</small><h1>${esc(t)}</h1><small>${esc(sub)}</small></header>`}
function panel(x){return `<section class="panel">${x}</section>`}function btn(t,js,cl='',disabled=false){return `<button class="${cl}" onclick="${js}" ${disabled?'disabled':''}>${esc(t)}</button>`}
function clock(){let s=D.s;let n=s.phase==='paused'?s.remaining:s.phase==='running'?Math.max(0,s.deadline-D.now):0;return String(Math.floor(n/60)).padStart(2,'0')+':'+String(n%60).padStart(2,'0')}
function running(){return D.s.phase==='running'&&D.s.deadline>D.now}function teamName(t){return D.teams.find(x=>+x.id===+t)?.name??('มกุล '+t)}function mine(k,i=0){return D.mine?.find(x=>x.kind===k&&+x.item===i)?.val??-1}
function rank(){let ts=[...D.teams].sort((a,b)=>+b.score-+a.score||+a.id-+b.id).slice(0,3);return ts.map((t,i)=>`<div class="rank"><div class="row spread"><small>${['🥇','🥈','🥉'][i]} ${esc(t.name)}</small><b>${Number(t.score).toLocaleString()}</b></div><div class="track"><div class="fill" style="width:${ts[0].score?100*t.score/ts[0].score:0}%;background:${['#eac04e','#aeb9c9','#e9ad7d'][i]}"></div></div></div>`).join('')}
function posts(kind){return (D.posts||[]).filter(p=>p.kind===kind).map(p=>`<div class="bubble"><small>${esc(p.name||'ลูกค้า')} · ${esc(teamName(p.team))}</small><div>${esc(p.body)}</div>${VIEW==='participant'&&D.me&&+p.team===D.me.team&&((kind==='idea'&&D.s.stage===3)||(kind==='req'&&D.s.stage===7))?btn(D.s.approved.includes(+p.id)?'ถอนการอนุมัติ':'Approve ขึ้นจอใหญ่',`act('approve',{id:${+p.id},show:${!D.s.approved.includes(+p.id)}})`,'',D.s.phase==='revealed'):VIEW==='admin'&&['idea','req'].includes(kind)?`<small>${D.s.approved.includes(+p.id)?'มกุลอนุมัติแล้ว':'รอมกุลอนุมัติ'}</small>`:''}${kind==='req'&&D.me&&+p.player===D.me.id&&running()?btn('ลบ',`act('delete',{id:${+p.id}})`):''}</div>`).join('')}
let dismissed=new Set(JSON.parse(sessionStorage.getItem('req06dismissed')||'[]'));function dismissClient(id){dismissed.add(id);sessionStorage.setItem('req06dismissed',JSON.stringify([...dismissed]));render()}function client(){let p=(D.posts||[]).filter(p=>p.kind==='client'&&!dismissed.has(+p.id));return p.length?`<div class="alert"><b>ข้อความจากลูกค้า</b>${p.map(x=>`<div>${esc(x.body)} ${btn('ปิด',`dismissClient(${+x.id})`)}</div>`).join('')}</div>`:''}
function renderParticipant(){let s=D.s,m=D.me;document.body.className=m&&s.stage===0?'room':'';if(!m){if(joinStep===0)return head('WELCOME!','พร้อมรับภารกิจหรือยัง?')+`<main>${panel(`<div class="center"><img src="${CAT}" style="width:120px"><h2>LET’S GO!</h2></div><input id="nick" maxlength="24" placeholder="ชื่อเล่น" value="${esc(nick)}" oninput="nick=this.value"><br><br>${btn('เข้าสู่ Workshop →','nextJoin()','primary full')}`)}</main>`;return head('เลือกมกุลของคุณ','SELECT YOUR TEAM')+`<main>${panel(`<div class="grid g3">${D.teams.map(t=>btn(`🍌 ${t.name} · ${t.total}/${t.capacity}`,`chooseTeam(${+t.id})`,'tile '+(chosen===+t.id?'selected':''),+t.total>=+t.capacity)).join('')}</div><br>${btn('เข้าร่วมมกุล →','join()','primary full',chosen<0)}${btn('ย้อนกลับ','joinStep=0;render()')}</div>`)}</main>`;}
let title=D.stages[s.stage],body='';if(s.stage===0){let t=D.teams[m.team];body=panel(`<div class="row spread"><b>🏆 อันดับคะแนนทีม</b><small>TOP 3</small></div>${rank()}`)+panel(`<small>YOUR TEAM</small><div class="row spread"><h2>${esc(t.name)}</h2>${btn('✎','renameTeam()')}<b>${Number(t.score).toLocaleString()}</b></div><div class="row spread"><b>สมาชิกในทีม</b><small>● ${D.teamMembers.filter(x=>D.now-x.seen<25).length} ออนไลน์</small></div><div class="members">${D.teamMembers.map(x=>`<div class="member">🍌<br>${esc(x.name)}${+x.id===m.id?' · คุณ':''}</div>`).join('')}</div>`)+panel(`<small>WARM-UP GAME · +1 POINT</small><h2>กดแมวกล้วย!</h2><div class="catbox" onclick="tap(event)"><small>BANANA CAT · TAP!</small><br><button class="cat" id="cat"><img src="${CAT}" alt="แมวกล้วย"></button><span id="pop" class="pop"></span></div><div class="grid g2"><div><small>คะแนนของคุณ</small><h2 id="myScore">${m.score+localTaps}</h2></div><div><small>คะแนนรวมทีม</small><h2 id="teamScore">${+t.score+localTaps}</h2></div></div>`);}
if(s.stage===1)body=panel(`<small>CONFIDENTIAL · SECRET CARD</small><h2>${D.card===''?'คุณคือสายลับ':'ข้อมูลลับของคุณ'}</h2><div class="bubble" style="min-height:130px">${esc(D.card||' ')}</div><p>${D.card===''?'ทำตัวให้กลมกลืนกับเพื่อน':'เล่าข้อมูลให้เพื่อนฟัง'}</p>`);
if(s.stage===2){let v=pendingVote??+mine('vote');body=panel(`<div class="row spread"><h2>ใครคือสายลับ?</h2><b>🍌 × 1</b></div><div class="grid g3">${D.teamMembers.map(x=>`<div class="center">${btn(s.phase==='revealed'&&+x.spy?'🕵️':'🍌',`vote(${+x.id})`,'circle '+(v===+x.id?'selected':''),!['running','paused'].includes(s.phase))}<div>${esc(x.name)}</div>${s.phase==='revealed'&&+x.spy?'<small>SPY</small>':''}</div>`).join('')}</div><br><p>${s.phase==='revealed'?'เฉลยสายลับแล้ว':'แตะเลือก 1 คน เปลี่ยนได้จนกว่า Admin จะเฉลย'}</p>`);}
if(s.stage===3||s.stage===7){let k=s.stage===3?'idea':'req';body=(s.stage===7?panel(`<small>CLIENT CARD</small><h2>${esc(D.review)}</h2>`):'')+panel(`<h2>${k==='idea'?'มาช่วยกันคิด!':'Requirement ของมกุล'}</h2><div id="postlist">${posts(k)}</div>${s.stage===7?`<h3>คุยกันในมกุล</h3><div id="reviewchat">${posts('reviewchat')}</div><textarea id="chatdraft" placeholder="คุยกับเพื่อนในมกุล"></textarea>${btn('ส่งแชต','sendChat()','full',!running())}<h3>เพิ่ม Requirement</h3>`:''}<textarea id="draft" placeholder="${k==='idea'?'เสนอไอเดีย':'เพิ่ม Requirement'}" maxlength="500"></textarea>${btn('ส่งข้อความ →','sendPost()','primary full',!running())}`);}
if(s.stage===4)body=panel('<div class="center"><h2>📽 มาทำความรู้จักกันก่อน!</h2><p>รับชมเนื้อหาบนจอใหญ่</p></div>');
if(s.stage===5)body=panel(`<h2>ช่วยกันจำแนกประเภทในนามมกุล</h2><p>ปรึกษากันก่อนเลือก ทุกคนเห็นคำตอบเดียวกันของทีม</p>${D.classcards.map((c,i)=>`<div class="bubble"><b>${esc(c)}</b><div class="grid g3">${D.cats.map((x,j)=>btn(['FR','NFR','Constraint'][j],`classify(${i},${j})`,(pendingClass[i]??Number(D.teamClass?.[i]??-1))===j?'selected':'',!running())).join('')}</div></div>`).join('')}`);
if(s.stage===6){let q=s.questions[s.question],v=pendingQuiz??+mine('quiz',s.question);body=panel(`<small>QUESTION ${s.question+1}/5</small><h2>${esc(q[0])}</h2><div class="grid g2">${q[1].map((x,i)=>`<button class="square ${v===i?'selected':''}" onclick="quiz(${i})" ${running()?'':'disabled'}><span>${'ABCD'[i]}</span><b>${esc(x)}</b><span>${v===i?'● เลือกแล้ว':' '}</span></button>`).join('')}</div><p class="center">${s.phase==='revealed'?'ดูผลการตอบบนจอใหญ่':'เลือกคำตอบที่ตรงกับการตีความของคุณ'}</p>`);}
if(s.stage===8)body=panel('<h2>📽 Requirement Board</h2><p>ร่วมกันพิจารณาความต้องการบนจอใหญ่</p>'+posts('req'));
if(s.stage===9)body=panel(`<div class="center"><h1>🍌 MISSION COMPLETE!</h1><h2>${esc(teamName(m.team))}</h2><p>ขอบคุณที่ร่วมเป็น Requirements Engineer</p></div><div class="bubble">${esc(s.summary||'เข้าใจให้ตรงกัน ก่อนลงมือสร้าง')}</div>`);
return head(title,s.stage===0?'รวมพลังกล้วย เก็บคะแนนไปด้วยกัน!':teamName(m.team))+`<main>${s.stage>0&&s.stage<9?`<div class="row spread"><small>${esc(s.phase)}</small><span class="timer">${clock()}</span></div>`:''}<div id="clientnotice">${client()}</div>${body}</main>`;}
function nextJoin(){if(!nick.trim())return toast('กรอกชื่อเล่นก่อน');joinStep=1;render()}function chooseTeam(i){chosen=i;render()}async function join(){if(busy)return;busy=true;await act('join',{name:nick,team:chosen});busy=false}function renameTeam(){let n=prompt('ชื่อทีมใหม่',teamName(D.me.team));if(n?.trim())act('rename',{name:n})}

async function tap(event) {
  // เพิ่มคะแนน
  localTaps++;

  $('myScore').textContent = D.me.score + localTaps;
  $('teamScore').textContent =
    +D.teams[D.me.team].score + localTaps;

  // ทำให้แมวเด้งเมื่อกด
  $('cat')?.classList.add('hit');

  setTimeout(() => {
    $('cat')?.classList.remove('hit');
  }, 110);

  // หาตำแหน่งที่นิ้วกดในกรอบสีเหลือง
  const box = event.currentTarget;
  const rect = box.getBoundingClientRect();

  const x = event.clientX - rect.left;
  const y = event.clientY - rect.top;

  // สร้างกล้วย +1 ตรงตำแหน่งที่กด
  const effect = document.createElement('span');
  effect.className = 'banana-tap-effect';
  effect.textContent = '🍌 +1';

  effect.style.left = x + 'px';
  effect.style.top = y + 'px';

  box.appendChild(effect);

  // ลบเอฟเฟกต์หลัง 0.65 วินาที
  setTimeout(() => effect.remove(), 650);
}

async function flush(){if(sending||!localTaps||D?.s.stage!==0)return;sending=true;let n=Math.min(localTaps,20);try{await api('tap',{n});localTaps-=n;await refresh(true)}catch(e){toast(e.message);localTaps=0}finally{sending=false}}
let voteQueue=Promise.resolve(),quizQueue=Promise.resolve();function vote(v){pendingVote=v;render();voteQueue=voteQueue.then(async()=>{try{await api('vote',{val:v})}catch(e){toast(e.message)}if(pendingVote===v){pendingVote=null;await refresh(true)}})}function quiz(v){pendingQuiz=v;let item=D.s.question;render();quizQueue=quizQueue.then(async()=>{try{await api('quiz',{val:v,item})}catch(e){toast(e.message)}if(pendingQuiz===v){pendingQuiz=null;await refresh(true)}})}function classify(i,v){pendingClass[i]=v;render();act('class',{item:i,val:v}).then(()=>{delete pendingClass[i];refresh(true)})}async function sendChat(){let x=$('chatdraft')?.value;if(x?.trim()&&await act('post',{body:x,chat:true})){if($('chatdraft'))$('chatdraft').value=''}}async function sendPost(){let x=$('draft')?.value;if(!x?.trim())return;if(await act('post',{body:x})){if($('draft'))$('draft').value='';render()}}
function renderAdmin(){let s=D.s;if(!D.admin)return head('Admin Control Room')+`<main>${panel(`<h2>${D.setup?'ตั้งรหัสผ่านครั้งแรก (localhost)':'เข้าสู่ระบบ Admin'}</h2><input id="password" type="password" placeholder="รหัสผ่านอย่างน้อย 12 ตัว"><br><br>${btn('เข้าสู่ระบบ','login()','primary full')}`)}</main>`;
let members=D.members||[];return head('WORKSHOP CONTROL ROOM','ADMIN ONLY')+`<main><div class="adminlayout"><aside>${panel(D.stages.map((x,i)=>btn(`${i+1}. ${x}`,`goStage(${i})`,'full '+(s.stage===i?'selected':''))).join(''))}${panel(btn('เปิดจอฉาย ↗',"window.open('?view=projector','req06projector')",'primary full')+btn('ออกจากระบบ',"act('logout',{})",'full'))}</aside><section>${panel(`<div class="row spread"><h2>${esc(D.stages[s.stage])}</h2><span class="timer">${clock()}</span><b>${members.length} คน · ${members.filter(x=>D.now-x.seen<25).length} ออนไลน์</b></div><div class="row"><label>เวลา (วินาที)</label><input id="duration" type="number" min="1" max="3600" value="${s.duration}" style="width:100px">${btn('เริ่ม','start()','primary')}${btn('พัก',"control('pause')")}${btn('เล่นต่อ',"control('resume')")}${btn(s.stage===2?'เฉลย Spy':'แสดงผล / ปิดรับ',"control('reveal')")}${s.stage===6?btn('ข้อถัดไป',"control('nextquestion')"):''}</div>`)}${s.stage===0?panel(`<h2>Team Configuration</h2><div class="grid g2">${D.teams.map(t=>`<label>${esc(t.name)} · ${t.total}/${t.capacity}<input type="number" min="0" max="${t.capacity-1}" id="spy${t.id}" value="${s.spies[t.id]}"></label>`).join('')}</div><label>ลิงก์เข้าร่วม (URL จริง)<input id="joinurl" value="${esc(s.joinurl)}"></label>${btn('บันทึกการตั้งค่า','settings()','primary')}`):''}${panel(`<h2>ข้อความจากลูกค้า</h2><select id="target"><option value="-1">ทุกมกุล</option>${D.teams.map(t=>`<option value="${t.id}">${esc(t.name)}</option>`).join('')}</select><textarea id="clienttext" placeholder="พิมพ์ข้อความเพิ่มเติม..."></textarea>${btn('ส่งข้อความ','sendClient()','primary')}`)}${s.stage===5?panel(`<h2>Classification Board</h2>${D.classcards.map((x,i)=>`<div class="bubble">${esc(x)}<select onchange="control('classmove',{item:${i},cat:Number(this.value)})"><option value="-1">ยังไม่จัดประเภท</option>${D.cats.map((c,j)=>`<option value="${j}" ${s.classboard[i]===j?'selected':''}>${esc(c)} (${D.classCounts?.find(a=>+a.item===i&&+a.val===j)?.n||0} มกุล)</option>`).join('')}</select></div>`).join('')}`):''}${s.stage===6?panel(`<h2>ข้อ ${s.question+1}/5 · ${esc(s.questions[s.question][0])}</h2>${quizResults()}`):''}${s.stage!==6?panel(`<details><summary>แก้ชุดคำถาม Kahoot (5 ข้อ)</summary><textarea id="questions" rows="12">${esc(JSON.stringify(s.questions,null,2))}</textarea>${btn('บันทึกคำถาม','saveQuestions()')}</details>`):''}${panel(`<h2>สมาชิกและคะแนน</h2>${D.teams.map(t=>`<details><summary>${esc(t.name)} · ${t.total}/${t.capacity} · ${t.score} คะแนน</summary>${members.filter(m=>+m.team===+t.id).map(m=>`<div>${esc(m.name)} · ${m.score}${s.stage>0&&+m.spy?' · SPY':''}${s.stage===2?' · '+(D.voteCounts?.find(v=>+v.val===+m.id)?.n||0)+' โหวต':''}</div>`).join('')}</details>`).join('')}`)}${panel('<h2>กระดานไอเดีย / Requirement</h2>'+'<div id="adminposts">'+posts('idea')+posts('req')+'</div>')}${panel(`<h2>สรุปบทเรียน</h2><textarea id="summary" rows="5">${esc(s.summary)}</textarea>${btn('บันทึกสรุป','saveSummary()')}`)}${panel(btn('ล้างข้อมูลทั้ง Workshop','resetAll()'))}</section></div></main>`}
async function login(){let p=$('password').value;await act(D.setup?'setup':'login',{password:p})}function goStage(i){if(i===D.s.stage)return;if(confirm('เปลี่ยนกิจกรรมเป็น '+D.stages[i]+' ?'))control('stage',{stage:i})}function start(){control('start',{duration:Number($('duration').value)})}function settings(){control('settings',{spies:D.teams.map(t=>Number($('spy'+t.id).value)),joinurl:$('joinurl').value})}async function sendClient(){let x=$('clienttext').value;if(await control('client',{team:Number($('target').value),body:x})){$('clienttext').value='';render()}}function saveSummary(){control('summary',{body:$('summary').value})}function saveQuestions(){try{control('questions',{questions:JSON.parse($('questions').value)})}catch(e){toast('JSON ไม่ถูกต้อง')}}function resetAll(){let x=prompt('พิมพ์ RESET REQ06 เพื่อล้างข้อมูลทั้งหมด');if(x==='RESET REQ06')control('reset',{confirm:x})}
function quizResults(){let q=D.s.questions[D.s.question],ns=q[1].map((_,i)=>+(D.quizCounts?.find(x=>+x.val===i)?.n||0)),max=Math.max(1,...ns);return `<div class="bars">${ns.map((n,i)=>`<div class="barcol"><b>${n} คน</b><div class="bar" style="height:${n/max*190}px"></div><b>${'ABCD'[i]}</b></div>`).join('')}</div><div class="grid g2">${q[1].map((x,i)=>`<div class="bubble">${'ABCD'[i]} · ${esc(x)} — ${ns[i]} คน</div>`).join('')}</div><p>รวม ${ns.reduce((a,b)=>a+b,0)} คำตอบ</p>`}

const QRLocal=(()=>{const modules={'./QR8bitByte':function(module,exports,require){
var QRMode = require('./QRMode');

function QR8bitByte(data) {
	this.mode = QRMode.MODE_8BIT_BYTE;
	this.data = data;
}

QR8bitByte.prototype = {

	getLength : function() {
		return this.data.length;
	},
	
	write : function(buffer) {
		for (var i = 0; i < this.data.length; i++) {
			// not JIS ...
			buffer.put(this.data.charCodeAt(i), 8);
		}
	}
};

module.exports = QR8bitByte;

},'./QRBitBuffer':function(module,exports,require){
function QRBitBuffer() {
	this.buffer = [];
	this.length = 0;
}

QRBitBuffer.prototype = {

	get : function(index) {
		var bufIndex = Math.floor(index / 8);
		return ( (this.buffer[bufIndex] >>> (7 - index % 8) ) & 1) == 1;
	},
	
	put : function(num, length) {
		for (var i = 0; i < length; i++) {
			this.putBit( ( (num >>> (length - i - 1) ) & 1) == 1);
		}
	},
	
	getLengthInBits : function() {
		return this.length;
	},
	
	putBit : function(bit) {
	
		var bufIndex = Math.floor(this.length / 8);
		if (this.buffer.length <= bufIndex) {
			this.buffer.push(0);
		}
	
		if (bit) {
			this.buffer[bufIndex] |= (0x80 >>> (this.length % 8) );
		}
	
		this.length++;
	}
};

module.exports = QRBitBuffer;

},'./QRErrorCorrectLevel':function(module,exports,require){
module.exports = {
	L : 1,
	M : 0,
	Q : 3,
	H : 2
};


},'./QRMaskPattern':function(module,exports,require){
module.exports = {
	PATTERN000 : 0,
	PATTERN001 : 1,
	PATTERN010 : 2,
	PATTERN011 : 3,
	PATTERN100 : 4,
	PATTERN101 : 5,
	PATTERN110 : 6,
	PATTERN111 : 7
};

},'./QRMath':function(module,exports,require){
var QRMath = {

	glog : function(n) {
	
		if (n < 1) {
			throw new Error("glog(" + n + ")");
		}
		
		return QRMath.LOG_TABLE[n];
	},
	
	gexp : function(n) {
	
		while (n < 0) {
			n += 255;
		}
	
		while (n >= 256) {
			n -= 255;
		}
	
		return QRMath.EXP_TABLE[n];
	},
	
	EXP_TABLE : new Array(256),
	
	LOG_TABLE : new Array(256)

};
	
for (var i = 0; i < 8; i++) {
	QRMath.EXP_TABLE[i] = 1 << i;
}
for (var i = 8; i < 256; i++) {
	QRMath.EXP_TABLE[i] = QRMath.EXP_TABLE[i - 4]
		^ QRMath.EXP_TABLE[i - 5]
		^ QRMath.EXP_TABLE[i - 6]
		^ QRMath.EXP_TABLE[i - 8];
}
for (var i = 0; i < 255; i++) {
	QRMath.LOG_TABLE[QRMath.EXP_TABLE[i] ] = i;
}

module.exports = QRMath;

},'./QRMode':function(module,exports,require){
module.exports = {
    MODE_NUMBER :       1 << 0,
    MODE_ALPHA_NUM :    1 << 1,
    MODE_8BIT_BYTE :    1 << 2,
    MODE_KANJI :        1 << 3
};

},'./QRPolynomial':function(module,exports,require){
var QRMath = require('./QRMath');

function QRPolynomial(num, shift) {
	if (num.length === undefined) {
		throw new Error(num.length + "/" + shift);
	}

	var offset = 0;

	while (offset < num.length && num[offset] === 0) {
		offset++;
	}

	this.num = new Array(num.length - offset + shift);
	for (var i = 0; i < num.length - offset; i++) {
		this.num[i] = num[i + offset];
	}
}

QRPolynomial.prototype = {

	get : function(index) {
		return this.num[index];
	},
	
	getLength : function() {
		return this.num.length;
	},
	
	multiply : function(e) {
	
		var num = new Array(this.getLength() + e.getLength() - 1);
	
		for (var i = 0; i < this.getLength(); i++) {
			for (var j = 0; j < e.getLength(); j++) {
				num[i + j] ^= QRMath.gexp(QRMath.glog(this.get(i) ) + QRMath.glog(e.get(j) ) );
			}
		}
	
		return new QRPolynomial(num, 0);
	},
	
	mod : function(e) {
	
		if (this.getLength() - e.getLength() < 0) {
			return this;
		}
	
		var ratio = QRMath.glog(this.get(0) ) - QRMath.glog(e.get(0) );
	
		var num = new Array(this.getLength() );
		
		for (var i = 0; i < this.getLength(); i++) {
			num[i] = this.get(i);
		}
		
		for (var x = 0; x < e.getLength(); x++) {
			num[x] ^= QRMath.gexp(QRMath.glog(e.get(x) ) + ratio);
		}
	
		// recursive call
		return new QRPolynomial(num, 0).mod(e);
	}
};

module.exports = QRPolynomial;

},'./QRRSBlock':function(module,exports,require){
var QRErrorCorrectLevel = require('./QRErrorCorrectLevel');

function QRRSBlock(totalCount, dataCount) {
	this.totalCount = totalCount;
	this.dataCount  = dataCount;
}

QRRSBlock.RS_BLOCK_TABLE = [

	// L
	// M
	// Q
	// H

	// 1
	[1, 26, 19],
	[1, 26, 16],
	[1, 26, 13],
	[1, 26, 9],
	
	// 2
	[1, 44, 34],
	[1, 44, 28],
	[1, 44, 22],
	[1, 44, 16],

	// 3
	[1, 70, 55],
	[1, 70, 44],
	[2, 35, 17],
	[2, 35, 13],

	// 4		
	[1, 100, 80],
	[2, 50, 32],
	[2, 50, 24],
	[4, 25, 9],
	
	// 5
	[1, 134, 108],
	[2, 67, 43],
	[2, 33, 15, 2, 34, 16],
	[2, 33, 11, 2, 34, 12],
	
	// 6
	[2, 86, 68],
	[4, 43, 27],
	[4, 43, 19],
	[4, 43, 15],
	
	// 7		
	[2, 98, 78],
	[4, 49, 31],
	[2, 32, 14, 4, 33, 15],
	[4, 39, 13, 1, 40, 14],
	
	// 8
	[2, 121, 97],
	[2, 60, 38, 2, 61, 39],
	[4, 40, 18, 2, 41, 19],
	[4, 40, 14, 2, 41, 15],
	
	// 9
	[2, 146, 116],
	[3, 58, 36, 2, 59, 37],
	[4, 36, 16, 4, 37, 17],
	[4, 36, 12, 4, 37, 13],
	
	// 10		
	[2, 86, 68, 2, 87, 69],
	[4, 69, 43, 1, 70, 44],
	[6, 43, 19, 2, 44, 20],
	[6, 43, 15, 2, 44, 16],

	// 11
	[4, 101, 81],
	[1, 80, 50, 4, 81, 51],
	[4, 50, 22, 4, 51, 23],
	[3, 36, 12, 8, 37, 13],

	// 12
	[2, 116, 92, 2, 117, 93],
	[6, 58, 36, 2, 59, 37],
	[4, 46, 20, 6, 47, 21],
	[7, 42, 14, 4, 43, 15],

	// 13
	[4, 133, 107],
	[8, 59, 37, 1, 60, 38],
	[8, 44, 20, 4, 45, 21],
	[12, 33, 11, 4, 34, 12],

	// 14
	[3, 145, 115, 1, 146, 116],
	[4, 64, 40, 5, 65, 41],
	[11, 36, 16, 5, 37, 17],
	[11, 36, 12, 5, 37, 13],

	// 15
	[5, 109, 87, 1, 110, 88],
	[5, 65, 41, 5, 66, 42],
	[5, 54, 24, 7, 55, 25],
	[11, 36, 12],

	// 16
	[5, 122, 98, 1, 123, 99],
	[7, 73, 45, 3, 74, 46],
	[15, 43, 19, 2, 44, 20],
	[3, 45, 15, 13, 46, 16],

	// 17
	[1, 135, 107, 5, 136, 108],
	[10, 74, 46, 1, 75, 47],
	[1, 50, 22, 15, 51, 23],
	[2, 42, 14, 17, 43, 15],

	// 18
	[5, 150, 120, 1, 151, 121],
	[9, 69, 43, 4, 70, 44],
	[17, 50, 22, 1, 51, 23],
	[2, 42, 14, 19, 43, 15],

	// 19
	[3, 141, 113, 4, 142, 114],
	[3, 70, 44, 11, 71, 45],
	[17, 47, 21, 4, 48, 22],
	[9, 39, 13, 16, 40, 14],

	// 20
	[3, 135, 107, 5, 136, 108],
	[3, 67, 41, 13, 68, 42],
	[15, 54, 24, 5, 55, 25],
	[15, 43, 15, 10, 44, 16],

	// 21
	[4, 144, 116, 4, 145, 117],
	[17, 68, 42],
	[17, 50, 22, 6, 51, 23],
	[19, 46, 16, 6, 47, 17],

	// 22
	[2, 139, 111, 7, 140, 112],
	[17, 74, 46],
	[7, 54, 24, 16, 55, 25],
	[34, 37, 13],

	// 23
	[4, 151, 121, 5, 152, 122],
	[4, 75, 47, 14, 76, 48],
	[11, 54, 24, 14, 55, 25],
	[16, 45, 15, 14, 46, 16],

	// 24
	[6, 147, 117, 4, 148, 118],
	[6, 73, 45, 14, 74, 46],
	[11, 54, 24, 16, 55, 25],
	[30, 46, 16, 2, 47, 17],

	// 25
	[8, 132, 106, 4, 133, 107],
	[8, 75, 47, 13, 76, 48],
	[7, 54, 24, 22, 55, 25],
	[22, 45, 15, 13, 46, 16],

	// 26
	[10, 142, 114, 2, 143, 115],
	[19, 74, 46, 4, 75, 47],
	[28, 50, 22, 6, 51, 23],
	[33, 46, 16, 4, 47, 17],

	// 27
	[8, 152, 122, 4, 153, 123],
	[22, 73, 45, 3, 74, 46],
	[8, 53, 23, 26, 54, 24],
	[12, 45, 15, 28, 46, 16],

	// 28
	[3, 147, 117, 10, 148, 118],
	[3, 73, 45, 23, 74, 46],
	[4, 54, 24, 31, 55, 25],
	[11, 45, 15, 31, 46, 16],

	// 29
	[7, 146, 116, 7, 147, 117],
	[21, 73, 45, 7, 74, 46],
	[1, 53, 23, 37, 54, 24],
	[19, 45, 15, 26, 46, 16],

	// 30
	[5, 145, 115, 10, 146, 116],
	[19, 75, 47, 10, 76, 48],
	[15, 54, 24, 25, 55, 25],
	[23, 45, 15, 25, 46, 16],

	// 31
	[13, 145, 115, 3, 146, 116],
	[2, 74, 46, 29, 75, 47],
	[42, 54, 24, 1, 55, 25],
	[23, 45, 15, 28, 46, 16],

	// 32
	[17, 145, 115],
	[10, 74, 46, 23, 75, 47],
	[10, 54, 24, 35, 55, 25],
	[19, 45, 15, 35, 46, 16],

	// 33
	[17, 145, 115, 1, 146, 116],
	[14, 74, 46, 21, 75, 47],
	[29, 54, 24, 19, 55, 25],
	[11, 45, 15, 46, 46, 16],

	// 34
	[13, 145, 115, 6, 146, 116],
	[14, 74, 46, 23, 75, 47],
	[44, 54, 24, 7, 55, 25],
	[59, 46, 16, 1, 47, 17],

	// 35
	[12, 151, 121, 7, 152, 122],
	[12, 75, 47, 26, 76, 48],
	[39, 54, 24, 14, 55, 25],
	[22, 45, 15, 41, 46, 16],

	// 36
	[6, 151, 121, 14, 152, 122],
	[6, 75, 47, 34, 76, 48],
	[46, 54, 24, 10, 55, 25],
	[2, 45, 15, 64, 46, 16],

	// 37
	[17, 152, 122, 4, 153, 123],
	[29, 74, 46, 14, 75, 47],
	[49, 54, 24, 10, 55, 25],
	[24, 45, 15, 46, 46, 16],

	// 38
	[4, 152, 122, 18, 153, 123],
	[13, 74, 46, 32, 75, 47],
	[48, 54, 24, 14, 55, 25],
	[42, 45, 15, 32, 46, 16],

	// 39
	[20, 147, 117, 4, 148, 118],
	[40, 75, 47, 7, 76, 48],
	[43, 54, 24, 22, 55, 25],
	[10, 45, 15, 67, 46, 16],

	// 40
	[19, 148, 118, 6, 149, 119],
	[18, 75, 47, 31, 76, 48],
	[34, 54, 24, 34, 55, 25],
	[20, 45, 15, 61, 46, 16]
];

QRRSBlock.getRSBlocks = function(typeNumber, errorCorrectLevel) {
	
	var rsBlock = QRRSBlock.getRsBlockTable(typeNumber, errorCorrectLevel);
	
	if (rsBlock === undefined) {
		throw new Error("bad rs block @ typeNumber:" + typeNumber + "/errorCorrectLevel:" + errorCorrectLevel);
	}

	var length = rsBlock.length / 3;
	
	var list = [];
	
	for (var i = 0; i < length; i++) {

		var count = rsBlock[i * 3 + 0];
		var totalCount = rsBlock[i * 3 + 1];
		var dataCount  = rsBlock[i * 3 + 2];

		for (var j = 0; j < count; j++) {
			list.push(new QRRSBlock(totalCount, dataCount) );	
		}
	}
	
	return list;
};

QRRSBlock.getRsBlockTable = function(typeNumber, errorCorrectLevel) {

	switch(errorCorrectLevel) {
	case QRErrorCorrectLevel.L :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 0];
	case QRErrorCorrectLevel.M :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 1];
	case QRErrorCorrectLevel.Q :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 2];
	case QRErrorCorrectLevel.H :
		return QRRSBlock.RS_BLOCK_TABLE[(typeNumber - 1) * 4 + 3];
	default :
		return undefined;
	}
};

module.exports = QRRSBlock;

},'./QRUtil':function(module,exports,require){
var QRMode = require('./QRMode');
var QRPolynomial = require('./QRPolynomial');
var QRMath = require('./QRMath');
var QRMaskPattern = require('./QRMaskPattern');

var QRUtil = {

    PATTERN_POSITION_TABLE : [
        [],
        [6, 18],
        [6, 22],
        [6, 26],
        [6, 30],
        [6, 34],
        [6, 22, 38],
        [6, 24, 42],
        [6, 26, 46],
        [6, 28, 50],
        [6, 30, 54],        
        [6, 32, 58],
        [6, 34, 62],
        [6, 26, 46, 66],
        [6, 26, 48, 70],
        [6, 26, 50, 74],
        [6, 30, 54, 78],
        [6, 30, 56, 82],
        [6, 30, 58, 86],
        [6, 34, 62, 90],
        [6, 28, 50, 72, 94],
        [6, 26, 50, 74, 98],
        [6, 30, 54, 78, 102],
        [6, 28, 54, 80, 106],
        [6, 32, 58, 84, 110],
        [6, 30, 58, 86, 114],
        [6, 34, 62, 90, 118],
        [6, 26, 50, 74, 98, 122],
        [6, 30, 54, 78, 102, 126],
        [6, 26, 52, 78, 104, 130],
        [6, 30, 56, 82, 108, 134],
        [6, 34, 60, 86, 112, 138],
        [6, 30, 58, 86, 114, 142],
        [6, 34, 62, 90, 118, 146],
        [6, 30, 54, 78, 102, 126, 150],
        [6, 24, 50, 76, 102, 128, 154],
        [6, 28, 54, 80, 106, 132, 158],
        [6, 32, 58, 84, 110, 136, 162],
        [6, 26, 54, 82, 110, 138, 166],
        [6, 30, 58, 86, 114, 142, 170]
    ],

    G15 : (1 << 10) | (1 << 8) | (1 << 5) | (1 << 4) | (1 << 2) | (1 << 1) | (1 << 0),
    G18 : (1 << 12) | (1 << 11) | (1 << 10) | (1 << 9) | (1 << 8) | (1 << 5) | (1 << 2) | (1 << 0),
    G15_MASK : (1 << 14) | (1 << 12) | (1 << 10)    | (1 << 4) | (1 << 1),

    getBCHTypeInfo : function(data) {
        var d = data << 10;
        while (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G15) >= 0) {
            d ^= (QRUtil.G15 << (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G15) ) );    
        }
        return ( (data << 10) | d) ^ QRUtil.G15_MASK;
    },

    getBCHTypeNumber : function(data) {
        var d = data << 12;
        while (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G18) >= 0) {
            d ^= (QRUtil.G18 << (QRUtil.getBCHDigit(d) - QRUtil.getBCHDigit(QRUtil.G18) ) );    
        }
        return (data << 12) | d;
    },

    getBCHDigit : function(data) {

        var digit = 0;

        while (data !== 0) {
            digit++;
            data >>>= 1;
        }

        return digit;
    },

    getPatternPosition : function(typeNumber) {
        return QRUtil.PATTERN_POSITION_TABLE[typeNumber - 1];
    },

    getMask : function(maskPattern, i, j) {
        
        switch (maskPattern) {
            
        case QRMaskPattern.PATTERN000 : return (i + j) % 2 === 0;
        case QRMaskPattern.PATTERN001 : return i % 2 === 0;
        case QRMaskPattern.PATTERN010 : return j % 3 === 0;
        case QRMaskPattern.PATTERN011 : return (i + j) % 3 === 0;
        case QRMaskPattern.PATTERN100 : return (Math.floor(i / 2) + Math.floor(j / 3) ) % 2 === 0;
        case QRMaskPattern.PATTERN101 : return (i * j) % 2 + (i * j) % 3 === 0;
        case QRMaskPattern.PATTERN110 : return ( (i * j) % 2 + (i * j) % 3) % 2 === 0;
        case QRMaskPattern.PATTERN111 : return ( (i * j) % 3 + (i + j) % 2) % 2 === 0;

        default :
            throw new Error("bad maskPattern:" + maskPattern);
        }
    },

    getErrorCorrectPolynomial : function(errorCorrectLength) {

        var a = new QRPolynomial([1], 0);

        for (var i = 0; i < errorCorrectLength; i++) {
            a = a.multiply(new QRPolynomial([1, QRMath.gexp(i)], 0) );
        }

        return a;
    },

    getLengthInBits : function(mode, type) {

        if (1 <= type && type < 10) {

            // 1 - 9

            switch(mode) {
            case QRMode.MODE_NUMBER     : return 10;
            case QRMode.MODE_ALPHA_NUM  : return 9;
            case QRMode.MODE_8BIT_BYTE  : return 8;
            case QRMode.MODE_KANJI      : return 8;
            default :
                throw new Error("mode:" + mode);
            }

        } else if (type < 27) {

            // 10 - 26

            switch(mode) {
            case QRMode.MODE_NUMBER     : return 12;
            case QRMode.MODE_ALPHA_NUM  : return 11;
            case QRMode.MODE_8BIT_BYTE  : return 16;
            case QRMode.MODE_KANJI      : return 10;
            default :
                throw new Error("mode:" + mode);
            }

        } else if (type < 41) {

            // 27 - 40

            switch(mode) {
            case QRMode.MODE_NUMBER     : return 14;
            case QRMode.MODE_ALPHA_NUM  : return 13;
            case QRMode.MODE_8BIT_BYTE  : return 16;
            case QRMode.MODE_KANJI      : return 12;
            default :
                throw new Error("mode:" + mode);
            }

        } else {
            throw new Error("type:" + type);
        }
    },

    getLostPoint : function(qrCode) {
        
        var moduleCount = qrCode.getModuleCount();
        var lostPoint = 0;
        var row = 0; 
        var col = 0;

        
        // LEVEL1
        
        for (row = 0; row < moduleCount; row++) {

            for (col = 0; col < moduleCount; col++) {

                var sameCount = 0;
                var dark = qrCode.isDark(row, col);

                for (var r = -1; r <= 1; r++) {

                    if (row + r < 0 || moduleCount <= row + r) {
                        continue;
                    }

                    for (var c = -1; c <= 1; c++) {

                        if (col + c < 0 || moduleCount <= col + c) {
                            continue;
                        }

                        if (r === 0 && c === 0) {
                            continue;
                        }

                        if (dark === qrCode.isDark(row + r, col + c) ) {
                            sameCount++;
                        }
                    }
                }

                if (sameCount > 5) {
                    lostPoint += (3 + sameCount - 5);
                }
            }
        }

        // LEVEL2

        for (row = 0; row < moduleCount - 1; row++) {
            for (col = 0; col < moduleCount - 1; col++) {
                var count = 0;
                if (qrCode.isDark(row,     col    ) ) count++;
                if (qrCode.isDark(row + 1, col    ) ) count++;
                if (qrCode.isDark(row,     col + 1) ) count++;
                if (qrCode.isDark(row + 1, col + 1) ) count++;
                if (count === 0 || count === 4) {
                    lostPoint += 3;
                }
            }
        }

        // LEVEL3

        for (row = 0; row < moduleCount; row++) {
            for (col = 0; col < moduleCount - 6; col++) {
                if (qrCode.isDark(row, col) && 
                        !qrCode.isDark(row, col + 1) && 
                         qrCode.isDark(row, col + 2) && 
                         qrCode.isDark(row, col + 3) && 
                         qrCode.isDark(row, col + 4) && 
                        !qrCode.isDark(row, col + 5) && 
                         qrCode.isDark(row, col + 6) ) {
                    lostPoint += 40;
                }
            }
        }

        for (col = 0; col < moduleCount; col++) {
            for (row = 0; row < moduleCount - 6; row++) {
                if (qrCode.isDark(row, col) &&
                        !qrCode.isDark(row + 1, col) &&
                         qrCode.isDark(row + 2, col) &&
                         qrCode.isDark(row + 3, col) &&
                         qrCode.isDark(row + 4, col) &&
                        !qrCode.isDark(row + 5, col) &&
                         qrCode.isDark(row + 6, col) ) {
                    lostPoint += 40;
                }
            }
        }

        // LEVEL4
        
        var darkCount = 0;

        for (col = 0; col < moduleCount; col++) {
            for (row = 0; row < moduleCount; row++) {
                if (qrCode.isDark(row, col) ) {
                    darkCount++;
                }
            }
        }
        
        var ratio = Math.abs(100 * darkCount / moduleCount / moduleCount - 50) / 5;
        lostPoint += ratio * 10;

        return lostPoint;       
    }

};

module.exports = QRUtil;

},'./index':function(module,exports,require){
//---------------------------------------------------------------------
// QRCode for JavaScript
//
// Copyright (c) 2009 Kazuhiko Arase
//
// URL: http://www.d-project.com/
//
// Licensed under the MIT license:
//   http://www.opensource.org/licenses/mit-license.php
//
// The word "QR Code" is registered trademark of 
// DENSO WAVE INCORPORATED
//   http://www.denso-wave.com/qrcode/faqpatent-e.html
//
//---------------------------------------------------------------------
// Modified to work in node for this project (and some refactoring)
//---------------------------------------------------------------------

var QR8bitByte = require('./QR8bitByte');
var QRUtil = require('./QRUtil');
var QRPolynomial = require('./QRPolynomial');
var QRRSBlock = require('./QRRSBlock');
var QRBitBuffer = require('./QRBitBuffer');

function QRCode(typeNumber, errorCorrectLevel) {
	this.typeNumber = typeNumber;
	this.errorCorrectLevel = errorCorrectLevel;
	this.modules = null;
	this.moduleCount = 0;
	this.dataCache = null;
	this.dataList = [];
}

QRCode.prototype = {
	
	addData : function(data) {
		var newData = new QR8bitByte(data);
		this.dataList.push(newData);
		this.dataCache = null;
	},
	
	isDark : function(row, col) {
		if (row < 0 || this.moduleCount <= row || col < 0 || this.moduleCount <= col) {
			throw new Error(row + "," + col);
		}
		return this.modules[row][col];
	},

	getModuleCount : function() {
		return this.moduleCount;
	},
	
	make : function() {
		// Calculate automatically typeNumber if provided is < 1
		if (this.typeNumber < 1 ){
			var typeNumber = 1;
			for (typeNumber = 1; typeNumber < 40; typeNumber++) {
				var rsBlocks = QRRSBlock.getRSBlocks(typeNumber, this.errorCorrectLevel);

				var buffer = new QRBitBuffer();
				var totalDataCount = 0;
				for (var i = 0; i < rsBlocks.length; i++) {
					totalDataCount += rsBlocks[i].dataCount;
				}

				for (var x = 0; x < this.dataList.length; x++) {
					var data = this.dataList[x];
					buffer.put(data.mode, 4);
					buffer.put(data.getLength(), QRUtil.getLengthInBits(data.mode, typeNumber) );
					data.write(buffer);
				}
				if (buffer.getLengthInBits() <= totalDataCount * 8)
					break;
			}
			this.typeNumber = typeNumber;
		}
		this.makeImpl(false, this.getBestMaskPattern() );
	},
	
	makeImpl : function(test, maskPattern) {
		
		this.moduleCount = this.typeNumber * 4 + 17;
		this.modules = new Array(this.moduleCount);
		
		for (var row = 0; row < this.moduleCount; row++) {
			
			this.modules[row] = new Array(this.moduleCount);
			
			for (var col = 0; col < this.moduleCount; col++) {
				this.modules[row][col] = null;//(col + row) % 3;
			}
		}
	
		this.setupPositionProbePattern(0, 0);
		this.setupPositionProbePattern(this.moduleCount - 7, 0);
		this.setupPositionProbePattern(0, this.moduleCount - 7);
		this.setupPositionAdjustPattern();
		this.setupTimingPattern();
		this.setupTypeInfo(test, maskPattern);
		
		if (this.typeNumber >= 7) {
			this.setupTypeNumber(test);
		}
	
		if (this.dataCache === null) {
			this.dataCache = QRCode.createData(this.typeNumber, this.errorCorrectLevel, this.dataList);
		}
	
		this.mapData(this.dataCache, maskPattern);
	},

	setupPositionProbePattern : function(row, col)  {
		
		for (var r = -1; r <= 7; r++) {
			
			if (row + r <= -1 || this.moduleCount <= row + r) continue;
			
			for (var c = -1; c <= 7; c++) {
				
				if (col + c <= -1 || this.moduleCount <= col + c) continue;
				
				if ( (0 <= r && r <= 6 && (c === 0 || c === 6) ) || 
                     (0 <= c && c <= 6 && (r === 0 || r === 6) ) || 
                     (2 <= r && r <= 4 && 2 <= c && c <= 4) ) {
					this.modules[row + r][col + c] = true;
				} else {
					this.modules[row + r][col + c] = false;
				}
			}		
		}		
	},
	
	getBestMaskPattern : function() {
	
		var minLostPoint = 0;
		var pattern = 0;
	
		for (var i = 0; i < 8; i++) {
			
			this.makeImpl(true, i);
	
			var lostPoint = QRUtil.getLostPoint(this);
	
			if (i === 0 || minLostPoint >  lostPoint) {
				minLostPoint = lostPoint;
				pattern = i;
			}
		}
	
		return pattern;
	},
	
	createMovieClip : function(target_mc, instance_name, depth) {
	
		var qr_mc = target_mc.createEmptyMovieClip(instance_name, depth);
		var cs = 1;
	
		this.make();

		for (var row = 0; row < this.modules.length; row++) {
			
			var y = row * cs;
			
			for (var col = 0; col < this.modules[row].length; col++) {
	
				var x = col * cs;
				var dark = this.modules[row][col];
			
				if (dark) {
					qr_mc.beginFill(0, 100);
					qr_mc.moveTo(x, y);
					qr_mc.lineTo(x + cs, y);
					qr_mc.lineTo(x + cs, y + cs);
					qr_mc.lineTo(x, y + cs);
					qr_mc.endFill();
				}
			}
		}
		
		return qr_mc;
	},

	setupTimingPattern : function() {
		
		for (var r = 8; r < this.moduleCount - 8; r++) {
			if (this.modules[r][6] !== null) {
				continue;
			}
			this.modules[r][6] = (r % 2 === 0);
		}
	
		for (var c = 8; c < this.moduleCount - 8; c++) {
			if (this.modules[6][c] !== null) {
				continue;
			}
			this.modules[6][c] = (c % 2 === 0);
		}
	},
	
	setupPositionAdjustPattern : function() {
	
		var pos = QRUtil.getPatternPosition(this.typeNumber);
		
		for (var i = 0; i < pos.length; i++) {
		
			for (var j = 0; j < pos.length; j++) {
			
				var row = pos[i];
				var col = pos[j];
				
				if (this.modules[row][col] !== null) {
					continue;
				}
				
				for (var r = -2; r <= 2; r++) {
				
					for (var c = -2; c <= 2; c++) {
					
						if (Math.abs(r) === 2 || 
                            Math.abs(c) === 2 ||
                            (r === 0 && c === 0) ) {
							this.modules[row + r][col + c] = true;
						} else {
							this.modules[row + r][col + c] = false;
						}
					}
				}
			}
		}
	},
	
	setupTypeNumber : function(test) {
	
		var bits = QRUtil.getBCHTypeNumber(this.typeNumber);
        var mod;
	
		for (var i = 0; i < 18; i++) {
			mod = (!test && ( (bits >> i) & 1) === 1);
			this.modules[Math.floor(i / 3)][i % 3 + this.moduleCount - 8 - 3] = mod;
		}
	
		for (var x = 0; x < 18; x++) {
			mod = (!test && ( (bits >> x) & 1) === 1);
			this.modules[x % 3 + this.moduleCount - 8 - 3][Math.floor(x / 3)] = mod;
		}
	},
	
	setupTypeInfo : function(test, maskPattern) {
	
		var data = (this.errorCorrectLevel << 3) | maskPattern;
		var bits = QRUtil.getBCHTypeInfo(data);
        var mod;
	
		// vertical		
		for (var v = 0; v < 15; v++) {
	
			mod = (!test && ( (bits >> v) & 1) === 1);
	
			if (v < 6) {
				this.modules[v][8] = mod;
			} else if (v < 8) {
				this.modules[v + 1][8] = mod;
			} else {
				this.modules[this.moduleCount - 15 + v][8] = mod;
			}
		}
	
		// horizontal
		for (var h = 0; h < 15; h++) {
	
			mod = (!test && ( (bits >> h) & 1) === 1);
			
			if (h < 8) {
				this.modules[8][this.moduleCount - h - 1] = mod;
			} else if (h < 9) {
				this.modules[8][15 - h - 1 + 1] = mod;
			} else {
				this.modules[8][15 - h - 1] = mod;
			}
		}
	
		// fixed module
		this.modules[this.moduleCount - 8][8] = (!test);
	
	},
	
	mapData : function(data, maskPattern) {
		
		var inc = -1;
		var row = this.moduleCount - 1;
		var bitIndex = 7;
		var byteIndex = 0;
		
		for (var col = this.moduleCount - 1; col > 0; col -= 2) {
	
			if (col === 6) col--;
	
			while (true) {
	
				for (var c = 0; c < 2; c++) {
					
					if (this.modules[row][col - c] === null) {
						
						var dark = false;
	
						if (byteIndex < data.length) {
							dark = ( ( (data[byteIndex] >>> bitIndex) & 1) === 1);
						}
	
						var mask = QRUtil.getMask(maskPattern, row, col - c);
	
						if (mask) {
							dark = !dark;
						}
						
						this.modules[row][col - c] = dark;
						bitIndex--;
	
						if (bitIndex === -1) {
							byteIndex++;
							bitIndex = 7;
						}
					}
				}
								
				row += inc;
	
				if (row < 0 || this.moduleCount <= row) {
					row -= inc;
					inc = -inc;
					break;
				}
			}
		}
		
	}

};

QRCode.PAD0 = 0xEC;
QRCode.PAD1 = 0x11;

QRCode.createData = function(typeNumber, errorCorrectLevel, dataList) {
	
	var rsBlocks = QRRSBlock.getRSBlocks(typeNumber, errorCorrectLevel);
	
	var buffer = new QRBitBuffer();
	
	for (var i = 0; i < dataList.length; i++) {
		var data = dataList[i];
		buffer.put(data.mode, 4);
		buffer.put(data.getLength(), QRUtil.getLengthInBits(data.mode, typeNumber) );
		data.write(buffer);
	}

	// calc num max data.
	var totalDataCount = 0;
	for (var x = 0; x < rsBlocks.length; x++) {
		totalDataCount += rsBlocks[x].dataCount;
	}

	if (buffer.getLengthInBits() > totalDataCount * 8) {
		throw new Error("code length overflow. (" + 
            buffer.getLengthInBits() + 
            ">" +  
            totalDataCount * 8 + 
            ")");
	}

	// end code
	if (buffer.getLengthInBits() + 4 <= totalDataCount * 8) {
		buffer.put(0, 4);
	}

	// padding
	while (buffer.getLengthInBits() % 8 !== 0) {
		buffer.putBit(false);
	}

	// padding
	while (true) {
		
		if (buffer.getLengthInBits() >= totalDataCount * 8) {
			break;
		}
		buffer.put(QRCode.PAD0, 8);
		
		if (buffer.getLengthInBits() >= totalDataCount * 8) {
			break;
		}
		buffer.put(QRCode.PAD1, 8);
	}

	return QRCode.createBytes(buffer, rsBlocks);
};

QRCode.createBytes = function(buffer, rsBlocks) {

	var offset = 0;
	
	var maxDcCount = 0;
	var maxEcCount = 0;
	
	var dcdata = new Array(rsBlocks.length);
	var ecdata = new Array(rsBlocks.length);
	
	for (var r = 0; r < rsBlocks.length; r++) {

		var dcCount = rsBlocks[r].dataCount;
		var ecCount = rsBlocks[r].totalCount - dcCount;

		maxDcCount = Math.max(maxDcCount, dcCount);
		maxEcCount = Math.max(maxEcCount, ecCount);
		
		dcdata[r] = new Array(dcCount);
		
		for (var i = 0; i < dcdata[r].length; i++) {
			dcdata[r][i] = 0xff & buffer.buffer[i + offset];
		}
		offset += dcCount;
		
		var rsPoly = QRUtil.getErrorCorrectPolynomial(ecCount);
		var rawPoly = new QRPolynomial(dcdata[r], rsPoly.getLength() - 1);

		var modPoly = rawPoly.mod(rsPoly);
		ecdata[r] = new Array(rsPoly.getLength() - 1);
		for (var x = 0; x < ecdata[r].length; x++) {
            var modIndex = x + modPoly.getLength() - ecdata[r].length;
			ecdata[r][x] = (modIndex >= 0)? modPoly.get(modIndex) : 0;
		}

	}
	
	var totalCodeCount = 0;
	for (var y = 0; y < rsBlocks.length; y++) {
		totalCodeCount += rsBlocks[y].totalCount;
	}

	var data = new Array(totalCodeCount);
	var index = 0;

	for (var z = 0; z < maxDcCount; z++) {
		for (var s = 0; s < rsBlocks.length; s++) {
			if (z < dcdata[s].length) {
				data[index++] = dcdata[s][z];
			}
		}
	}

	for (var xx = 0; xx < maxEcCount; xx++) {
		for (var t = 0; t < rsBlocks.length; t++) {
			if (xx < ecdata[t].length) {
				data[index++] = ecdata[t][xx];
			}
		}
	}

	return data;

};

module.exports = QRCode;

}},cache={};function req(k){if(!cache[k]){let m={exports:{}};cache[k]=m;modules[k](m,m.exports,req)}return cache[k].exports}return req('./index')})();
let qrCache={};function qrSvg(url){if(qrCache[url])return qrCache[url];try{let q=new QRLocal(-1,1);q.addData(url);q.make();let n=q.getModuleCount(),p='';for(let y=0;y<n;y++)for(let x=0;x<n;x++)if(q.isDark(y,x))p+=`M${x+4} ${y+4}h1v1h-1z`;return qrCache[url]=`<svg role="img" aria-label="QR Code" viewBox="0 0 ${n+8} ${n+8}" style="width:230px;max-width:100%;background:white" shape-rendering="crispEdges"><path fill="#000" d="${p}"/></svg>`}catch(e){return 'URL ยาวเกินไป'}}
// Classification: all questions run concurrently; projector can focus on any question.
let classFocus=-1;
function focusClass(i){classFocus=i;render()}
function classificationLive(){
 const labels=['FR','NFR','CON'], colors=['#739bdc','#e9ba4e','#6ab6a1'];
 const groups=i=>D.cats.map((_,j)=>D.teams.filter(t=>Number(D.classTeams?.[t.id]?.[i]??-1)===j));
 const total=i=>groups(i).reduce((n,g)=>n+g.length,0);
 if(classFocus>=0&&classFocus<D.classcards.length){let i=classFocus;return panel(`<div class="row spread"><h2>Classification · ${i+1}/${D.classcards.length}</h2>${btn('กลับภาพรวม','focusClass(-1)')}</div><h2>${esc(D.classcards[i])}</h2><p>ตอบแล้ว ${total(i)}/${D.teams.length} มกุล</p><div class="grid g3">${groups(i).map((g,j)=>`<div class="bubble"><h3>${esc(D.cats[j])} · ${g.length}</h3>${g.map(t=>`<div style="background:${colors[j]};color:#142b49;border-radius:8px;padding:8px;margin:5px 0">${esc(t.name)}</div>`).join('')||'—'}</div>`).join('')}</div>`)}
 return panel(`<h2>Classification · Live Board</h2><p>ทุกมกุลจำแนกพร้อมกัน · เลือกการ์ดเพื่อดูรายชื่อมกุล</p><div class="grid g2">${D.classcards.map((q,i)=>`<div class="bubble" role="button" tabindex="0" onclick="focusClass(${i})" onkeydown="if(event.key==='Enter')focusClass(${i})" style="cursor:pointer"><small>REQUIREMENT ${i+1} · ${total(i)}/${D.teams.length}</small><h3>${esc(q)}</h3>${groups(i).map((g,j)=>`<div style="display:flex;align-items:center;gap:8px;margin:5px 0"><b style="width:40px">${labels[j]}</b><div style="flex:1;background:#dce3ec;border-radius:8px;height:12px;overflow:hidden"><div style="background:${colors[j]};height:100%;width:${100*g.length/D.teams.length}%"></div></div><b>${g.length}</b></div>`).join('')}</div>`).join('')}</div>`)
}
function renderProjector(){let s=D.s,b='';if(s.stage===0)b=panel(`<div class="center"><h1>WELCOME TO REQ.06 🍌</h1><p>สแกน QR Code หรือเปิดลิงก์เพื่อเข้าร่วม</p><h3>${esc(s.joinurl||location.origin+location.pathname)}</h3><div>${qrSvg(s.joinurl||location.origin+location.pathname)}</div><small>${s.joinurl?'สแกนเพื่อเข้าร่วม':'Admin ต้องตั้ง URL ที่มือถือเข้าถึงได้ก่อนใช้งานจริง'}</small></div>`)+panel(rank());if(s.stage===1)b=panel('<h2>Requirement Detective</h2><p>ลูกค้าต้องการเว็บไซต์จองบริการ ให้รวบรวมข้อมูลจากสมาชิกในทีม ระวังสายลับ!</p>');if(s.stage===2)b=panel(`<h2>WHO IS THE SPY?</h2><div class="grid g3">${D.teams.map(t=>`<div class="bubble">${esc(t.name)} · ${D.voteProgress?.find(v=>+v.team===+t.id)?.n||0}/${t.total}</div>`).join('')}</div>${s.phase==='revealed'?'<h2>SPY REVEALED</h2>'+ (D.revealedSpies||[]).map(x=>`<div>${esc(teamName(x.team))} · ${esc(x.name)}</div>`).join(''):''}`);if(s.stage===3)b=panel('<h2>Team Brainstorming</h2><p>ไอเดียที่ได้รับอนุมัติจากมกุล</p>'+posts('idea'));if(s.stage===4)b=panel(`<h2>Types of Requirements</h2><div class="grid g3">${[['Functional Requirement','ระบบต้องทำอะไร','ค้นหาสินค้าได้'],['Non-functional Requirement','ระบบทำงานดีแค่ไหน','ตอบสนองภายใน 2 วินาที'],['Constraint','ข้อจำกัด','ต้องใช้ MySQL']].map(x=>`<div class="bubble"><h3>${x[0]}</h3><p>${x[1]}</p><small>${x[2]}</small></div>`).join('')}</div>`);if(s.stage===5)b=classificationLive();if(s.stage===6)b=panel(`<small>QUESTION ${s.question+1}/5</small><h2>${esc(s.questions[s.question][0])}</h2>${(s.phase==='revealed'||s.phase==='running'&&s.deadline<=D.now)?quizResults():`<div class="grid g2">${s.questions[s.question][1].map((x,i)=>`<div class="bubble">${'ABCD'[i]} · ${esc(x)}</div>`).join('')}</div>`}`);if(s.stage===7)b=panel('<h2>Requirement Review</h2><p>ลูกค้าต้องการเว็บไซต์จองบริการ รวบรวมคำพูดลูกค้า สกัด Requirement และระบุสิ่งที่ต้องถามเพิ่ม</p>'+posts('req'));if(s.stage===8)b=panel(`<h2>Requirement Board</h2><div class="grid g2">${(D.posts||[]).filter(p=>p.kind==='req').map(p=>`<div class="bubble"><small>${esc(teamName(p.team))}</small><p>${esc(p.body)}</p></div>`).join('')}</div>`);if(s.stage===9)b=panel(`<small>THE HEART OF REQUIREMENTS ENGINEERING</small><h1>เข้าใจให้ตรงกัน ก่อนลงมือสร้าง</h1><div class="bubble">${esc(s.summary||'ความต้องการที่ดี ไม่ใช่แค่สิ่งที่ลูกค้าพูด แต่คือสิ่งที่ทุกฝ่ายเข้าใจตรงกัน')}</div><div class="grid g2"><div class="bubble">ฟังและถาม เพื่อค้นหาความต้องการจริง</div><div class="bubble">จำแนกสิ่งที่ระบบต้องทำ คุณภาพ และข้อจำกัด</div><div class="bubble">ลดความกำกวมด้วยการสื่อสาร</div><div class="bubble">ตรวจสอบและยืนยันความเข้าใจร่วมกัน</div></div>`);return head(D.stages[s.stage],'LIVE PROJECTOR')+`<button class="projector-fullscreen" onclick="enterFullscreen()">⛶ เต็มจอ</button><main><div class="center timer">${s.stage>0&&s.stage<9?clock():''}</div>${b}</main>`}
async function enterFullscreen(){try{await document.documentElement.requestFullscreen()}catch(e){toast("เปิดเต็มจอไม่ได้ กรุณาใช้ F11")}}
function render(){if(!D)return;let old=$('draft')?.value,chat=$('chatdraft')?.value,focus=document.activeElement?.id;document.body.className=VIEW==='projector'?'wide projector':VIEW==='admin'?'wide':'';$('app').innerHTML=VIEW==='admin'?renderAdmin():VIEW==='projector'?renderProjector():renderParticipant();if(old&&$('draft'))$('draft').value=old;if(chat&&$('chatdraft'))$('chatdraft').value=chat;if(focus&&$(focus)&&VIEW==='participant')$(focus).focus();if(D.s.stage===1&&D.s.countdown>=D.now&&D.s.countdown-D.now<=3&&VIEW!=='admin')$('app').insertAdjacentHTML('beforeend',`<div class="overlay">${D.s.countdown-D.now||'💥'}</div>`)}
async function refresh(force=false){if(pollBusy)return;pollBusy=true;try{let next=await api('state');let changed=!D||next.s.stage!==D.s.stage||next.s.phase!==D.s.phase||next.s.question!==D.s.question;D=next;let focused=document.activeElement?.tagName;let editing=['INPUT','TEXTAREA','SELECT'].includes(focused);if(changed||force||!editing&&!(VIEW==='admin'&&(formDirty||document.querySelector('details[open]')))){render();if(changed||force)formDirty=false}else{document.querySelectorAll('.timer').forEach(e=>e.textContent=clock());if($('postlist'))$('postlist').innerHTML=posts(D.s.stage===3?'idea':'req');if($('reviewchat'))$('reviewchat').innerHTML=posts('reviewchat');if($('clientnotice'))$('clientnotice').innerHTML=client();if($('adminposts'))$('adminposts').innerHTML=posts('idea')+posts('req')}}catch(e){toast('เชื่อมต่อเซิร์ฟเวอร์ไม่ได้ · '+e.message)}finally{pollBusy=false}}
document.addEventListener('input',e=>{if(VIEW==='admin')formDirty=true});setInterval(()=>refresh(),1000);setInterval(flush,400);refresh(true);
</script></body></html>
