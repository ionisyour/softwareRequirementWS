<?php
// PHP 8+ / MySQL — ต้นแบบ Workshop
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!='off']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$csrf=$_SESSION['csrf'];
$me=$_SESSION['user']??null;
function out($x){return htmlspecialchars((string)$x,ENT_QUOTES,'UTF-8');}
function reply($x,$code=200){http_response_code($code);header('Content-Type: application/json; charset=utf-8');echo json_encode($x,JSON_UNESCAPED_UNICODE);exit;}
try {
 $db=new PDO('mysql:host=127.0.0.1;charset=utf8mb4',getenv('WORKSHOP_DB_USER')?:'root',getenv('WORKSHOP_DB_PASS')?:'', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
 $db->exec('CREATE DATABASE IF NOT EXISTS re_workshop CHARACTER SET utf8mb4');$db->exec('USE re_workshop');
 $db->exec('CREATE TABLE IF NOT EXISTS config (id INT PRIMARY KEY, secret VARCHAR(255), room VARCHAR(255), stage VARCHAR(40), prompt TEXT, opened TINYINT DEFAULT 0) ENGINE=InnoDB');
 $db->exec('CREATE TABLE IF NOT EXISTS members (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), team INT, token CHAR(64) UNIQUE) ENGINE=InnoDB');
 $db->exec('CREATE TABLE IF NOT EXISTS answers (id INT AUTO_INCREMENT PRIMARY KEY, member_id INT, stage VARCHAR(40), body VARCHAR(2000), created TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(stage)) ENGINE=InnoDB');
 $db->exec('CREATE TABLE IF NOT EXISTS taps (member_id INT PRIMARY KEY, total INT DEFAULT 0, last_at DOUBLE DEFAULT 0) ENGINE=InnoDB');
 $cfg=$db->query('SELECT * FROM config WHERE id=1')->fetch();
} catch(Throwable $e){http_response_code(503);exit('เปิด MySQL ใน Laragon และตรวจสอบการตั้งค่าฐานข้อมูล');}
$stages=['room'=>'Team Room','detective'=>'Requirement Detective','vote'=>'Banana Vote','brainstorm'=>'Team Brainstorming','classify'=>'Requirement Classification','quiz'=>'Ambiguity Quiz','review'=>'Requirement Review','summary'=>'Final Summary'];
$limits=[9,6,9,6,7,7,7,7,7,7];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($csrf,(string)($_POST['csrf']??'')))reply(['error'=>'CSRF'],403);
 $a=$_POST['action']??'';
 try{
 if($a==='setup'&&!$cfg){
  // ตั้งค่าครั้งแรกผ่าน localhost เท่านั้น ก่อนเปิด Tunnel
  if(!in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true)||isset($_SERVER['HTTP_CF_CONNECTING_IP']))reply(['error'=>'ตั้งค่าผ่าน localhost เท่านั้น'],403);
  $p=(string)($_POST['password']??'');$r=(string)($_POST['room']??'');if(strlen($p)<12||strlen($r)<6)reply(['error'=>'รหัส Admin 12 ตัว และรหัสห้อง 6 ตัวขึ้นไป'],400);
  $db->prepare('INSERT INTO config VALUES(1,?,?,\'room\',\'รอเริ่มกิจกรรม\',0)')->execute([password_hash($p,PASSWORD_DEFAULT),password_hash($r,PASSWORD_DEFAULT)]);reply(['ok'=>true]);
 }
 if(!$cfg)reply(['error'=>'ยังไม่ได้ตั้งค่า'],400);
 if($a==='login'){
  if(!password_verify((string)($_POST['password']??''),$cfg['secret']))reply(['error'=>'รหัสไม่ถูกต้อง'],403);
  session_regenerate_id(true);$_SESSION['user']=['role'=>'admin'];reply(['ok'=>true]);
 }
 if($a==='join'){
  if($me)reply(['error'=>'เข้าสู่ระบบแล้ว'],400);
  if(!password_verify((string)($_POST['room']??''),$cfg['room']))reply(['error'=>'รหัสห้องไม่ถูกต้อง'],403);
  $name=trim((string)($_POST['name']??''));$team=filter_var($_POST['team']??null,FILTER_VALIDATE_INT);
  if($name===''||mb_strlen($name)>80||$team===false||!isset($limits[$team]))reply(['error'=>'ข้อมูลไม่ถูกต้อง'],400);
  $db->beginTransaction();$db->query('SELECT id FROM config WHERE id=1 FOR UPDATE');$q=$db->prepare('SELECT COUNT(*) FROM members WHERE team=?');$q->execute([$team]);if($q->fetchColumn()>=$limits[$team]){$db->rollBack();reply(['error'=>'ทีมเต็ม'],409);}
  $db->prepare('INSERT INTO members(name,team,token) VALUES(?,?,?)')->execute([$name,$team,bin2hex(random_bytes(32))]);$id=(int)$db->lastInsertId();$db->commit();session_regenerate_id(true);$_SESSION['user']=['role'=>'member','id'=>$id,'name'=>$name,'team'=>$team];reply(['ok'=>true]);
 }
 if($a==='logout'){session_destroy();reply(['ok'=>true]);}
 if($a==='stage'&&($me['role']??'')==='admin'){
  $s=(string)($_POST['stage']??'');if(!isset($stages[$s]))reply(['error'=>'กิจกรรมไม่ถูกต้อง'],400);
  $db->prepare('UPDATE config SET stage=?,prompt=?,opened=? WHERE id=1')->execute([$s,mb_substr((string)($_POST['prompt']??''),0,3000),isset($_POST['opened'])?1:0]);reply(['ok'=>true]);
 }
 if($a==='answer'&&($me['role']??'')==='member'){
  $b=trim((string)($_POST['body']??''));if(!$cfg['opened']||$b===''||mb_strlen($b)>2000||($_POST['stage']??'')!==$cfg['stage'])reply(['error'=>'ไม่สามารถส่งคำตอบได้'],400);
  $db->prepare('INSERT INTO answers(member_id,stage,body) VALUES(?,?,?)')->execute([$me['id'],$cfg['stage'],$b]);reply(['ok'=>true]);
 }
 if($a==='tap'&&($me['role']??'')==='member'&&$cfg['stage']==='room'){
  $n=microtime(true);$db->prepare('INSERT INTO taps VALUES(?,1,?) ON DUPLICATE KEY UPDATE total=total+IF(?-last_at>=0.12,1,0),last_at=IF(?-last_at>=0.12,?,last_at)')->execute([$me['id'],$n,$n,$n,$n]);reply(['ok'=>true]);
 }
 reply(['error'=>'ไม่มีสิทธิ์'],403);
 }catch(Throwable $e){if($db->inTransaction())$db->rollBack();reply(['error'=>'บันทึกไม่สำเร็จ'],500);}
}
if(isset($_GET['state'])){
 if(!$me||!$cfg)reply(['error'=>'กรุณาเข้าสู่ระบบ'],403);
 session_write_close();$teams=$db->query('SELECT m.team,COUNT(*) AS members,COALESCE(SUM(t.total),0) AS score FROM members m LEFT JOIN taps t ON t.member_id=m.id GROUP BY m.team ORDER BY score DESC')->fetchAll();
 $answers=[];if($me['role']==='admin'){$q=$db->prepare('SELECT m.team,a.body FROM answers a JOIN members m ON m.id=a.member_id WHERE a.stage=? ORDER BY a.id DESC LIMIT 200');$q->execute([$cfg['stage']]);$answers=$q->fetchAll();}
 reply(['stage'=>$cfg['stage'],'title'=>$stages[$cfg['stage']],'prompt'=>$cfg['prompt'],'opened'=>(bool)$cfg['opened'],'teams'=>$teams,'answers'=>$answers]);
}
?><!doctype html><html lang="th"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>RE Workshop</title><style>
*{box-sizing:border-box}body{font:16px system-ui;background:#f4f5f7;color:#20242a;margin:0}main{max-width:950px;margin:auto;padding:24px}section{background:white;border:1px solid #ddd;border-radius:18px;padding:20px;margin:16px 0}input,select,textarea,button{font:inherit;padding:12px;border:1px solid #ccc;border-radius:10px;margin:6px 0;width:100%}button{background:#222;color:white;cursor:pointer}textarea{min-height:100px}h1,h2{margin:8px 0}.bubble{border:1px solid #bbb;border-radius:18px;padding:12px;margin:8px 0;white-space:pre-wrap;overflow-wrap:anywhere}.teams{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.teams div{background:#eee;padding:10px;border-radius:10px}#cat{font-size:64px;background:#fff;color:#222;touch-action:manipulation}#cat:active{transform:scale(.94)}small{color:#666}body.projector form,body.projector #logout{display:none}body.projector main{max-width:1400px}body.projector #prompt{font-size:30px}
</style><main><h1>RE Workshop</h1><small>Requirements Engineering · Prototype</small><p id="error" role="alert"></p>
<?php if(!$cfg):?><section><h2>ตั้งค่าครั้งแรก</h2><form data-action="setup"><input name="password" type="password" placeholder="รหัส Admin อย่างน้อย 12 ตัว" required><input name="room" placeholder="รหัสห้อง อย่างน้อย 6 ตัว" required><button>สร้างระบบ</button></form></section>
<?php elseif(!$me):?><section><h2>เข้าห้องมกุล</h2><form data-action="join"><input name="name" placeholder="ชื่อเล่น" required maxlength="80"><select name="team"><?php foreach($limits as $i=>$n):?><option value="<?=$i?>">มกุล <?=$i?> (<?=$n?> คน)</option><?php endforeach;?></select><input name="room" placeholder="รหัสห้อง" required><button>เข้าร่วม</button></form></section><section><h2>Admin</h2><form data-action="login"><input type="password" name="password" required placeholder="รหัสผ่าน"><button>เข้าสู่ระบบ</button></form></section>
<?php else:?><section><h2 id="title">กำลังโหลด</h2><p id="prompt"></p><div id="teams" class="teams"></div></section>
<?php if($me['role']==='admin'):?><section><h2>ควบคุมกิจกรรม</h2><form data-action="stage"><select name="stage"><?php foreach($stages as $k=>$v):?><option value="<?=out($k)?>" <?=$cfg['stage']===$k?'selected':''?>><?=out($v)?></option><?php endforeach;?></select><textarea name="prompt"><?=out($cfg['prompt'])?></textarea><label><input style="width:auto" type="checkbox" name="opened" <?=$cfg['opened']?'checked':''?>> เปิดรับคำตอบ</label><button>บันทึก</button></form><a href="?projector=1" target="_blank">เปิดจอใหญ่ (ใช้ session Admin เดียวกัน)</a></section><section><h2>กระดานคำตอบ</h2><div id="answers"></div></section>
<?php else:?><section><h2><?=out($me['name'])?> · มกุล <?=$me['team']?></h2><button id="cat" hidden>🐱🍌</button><form data-action="answer" id="answerForm" hidden><input type="hidden" name="stage" id="stage"><textarea name="body" required maxlength="2000" placeholder="พิมพ์คำตอบ"></textarea><button>ส่งคำตอบ</button></form></section><?php endif;?><button id="logout">ออกจากระบบ</button><?php endif;?></main><script>
const csrf=<?=json_encode($csrf)?>;const $=id=>document.getElementById(id);if(new URLSearchParams(location.search).has('projector'))document.body.classList.add('projector');
async function send(action,data=new FormData()){data.set('csrf',csrf);data.set('action',action);try{let r=await fetch(location.pathname,{method:'POST',body:data});let j=await r.json();if(!r.ok)throw Error(j.error);$('error').textContent='';return true}catch(e){$('error').textContent=e.message;return false}}
document.querySelectorAll('form[data-action]').forEach(f=>f.onsubmit=async e=>{e.preventDefault();let b=f.querySelector('button');b.disabled=true;let ok=await send(f.dataset.action,new FormData(f));b.disabled=false;if(ok){if(f.dataset.action==='answer'){f.reset();$('error').textContent='ส่งแล้ว';}else location.reload();}});
if($('logout'))$('logout').onclick=async()=>{if(await send('logout'))location.href=location.pathname};let busy=false;if($('cat'))$('cat').onclick=async()=>{if(busy)return;busy=true;await send('tap');busy=false};
function render(el,items,format){if(!el)return;el.replaceChildren(...items.map(x=>{let d=document.createElement('div');d.className='bubble';d.textContent=format(x);return d}))}
async function poll(){try{let r=await fetch('?state=1',{cache:'no-store'});if(!r.ok)throw Error();let s=await r.json();$('title').textContent=s.title;$('prompt').textContent=s.prompt;render($('teams'),s.teams.slice(0,10),x=>`มกุล ${x.team} · ${x.members} คน · ${x.score} คะแนน`);render($('answers'),s.answers,x=>`มกุล ${x.team}\n${x.body}`);if($('cat'))$('cat').hidden=s.stage!=='room';if($('answerForm')){$('answerForm').hidden=!s.opened;$('stage').value=s.stage}}catch(e){$('error').textContent='เชื่อมต่อไม่ได้ กำลังลองใหม่'}finally{setTimeout(poll,2500+Math.random()*1000)}}if($('title'))poll();
</script></html>
