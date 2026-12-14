<?php
/** UNKNOWN CLIENT: single PHP file + JSON. PHP 8+, Laragon. */
declare(strict_types=1);
const ADMIN_PASSWORD='sixsixsixsix'; // CHANGE before sharing publicly, or set WORKSHOP_ADMIN_PASSWORD
const STORE=__DIR__.'/mystery_workshop_data.json';
const CAP=[9,6,9,6,7,7,7,7,7,7];
const TOPICS=['การเลือกวัน','ราคาและค่าใช้จ่าย','การชำระเงิน','การยกเลิก','จำนวนผู้ใช้บริการ','การค้นหา','การยืนยัน','สิทธิ์พนักงาน','การเปลี่ยนแปลง','ประสบการณ์ใช้งาน'];
const CLUES=[
 ['ลูกค้าอยากเลือกวันที่ต้องการใช้บริการได้เอง','ต้องรู้ก่อนว่าวันที่เลือกยังมีสิ่งที่ต้องการเหลืออยู่ไหม','ลูกค้าบางคนต้องการใช้บริการต่อเนื่องหลายวัน','ลูกค้าอยากเห็นรายการวันที่เลือกไว้ก่อนยืนยัน','เจ้าของกิจการอยากป้องกันรายการซ้ำในวันเดียวกัน','พนักงานต้องดูรายการตามวันที่ได้','ลูกค้าอยากเปลี่ยนวันที่หากแผนเปลี่ยน','ระบบควรแสดงวันที่ไม่พร้อมให้บริการ'],
 ['ลูกค้าไม่อยากเจอค่าธรรมเนียมที่เพิ่งเห็นตอนสุดท้าย','บางช่วงเวลาราคาอาจไม่เท่ากัน','ลูกค้าอยากเห็นยอดรวมก่อนตัดสินใจ','มีส่วนลดสำหรับบางกลุ่ม','เจ้าของอยากแก้ราคาตามช่วงเวลาได้','ลูกค้าอยากเปรียบเทียบราคาหลายรายการ','พนักงานต้องอธิบายรายละเอียดค่าใช้จ่ายได้','ยอดสุทธิต้องตรงกับหลักฐานการชำระเงิน'],
 ['ลูกค้าบางคนไม่สะดวกจ่ายเงินสด','ต้องมีหลักฐานยืนยันว่าจ่ายเงินสำเร็จแล้ว','ลูกค้าต้องการเลือกช่องทางชำระเงินได้','หากจ่ายไม่สำเร็จต้องลองใหม่ได้','พนักงานต้องตรวจสถานะการชำระเงิน','ยอดชำระต้องตรงกับรายการที่ยืนยัน','ลูกค้าอยากได้รับใบเสร็จ','ต้องป้องกันการชำระเงินซ้ำ'],
 ['ลูกค้าอาจเปลี่ยนแผนกะทันหัน','มีคนถามว่าถ้ายกเลิกจะได้เงินคืนไหม','เจ้าของกิจการอยากกำหนดเงื่อนไขการยกเลิก','เงื่อนไขอาจขึ้นอยู่กับเวลาที่เหลือ','พนักงานต้องเห็นเหตุผลการยกเลิก','ลูกค้าอยากรู้สถานะการคืนเงิน','ต้องมีประวัติการยกเลิก','ลูกค้าอยากเห็นกฎก่อนยืนยัน'],
 ['ลูกค้าบางคนมาคนเดียว บางคนมากันหลายคน','ต้องทราบจำนวนคนก่อนยืนยันการใช้บริการ','บางรายการมีข้อจำกัดเรื่องจำนวนผู้ใช้','ลูกค้าอยากเพิ่มผู้ร่วมใช้บริการภายหลัง','ราคาบางรายการอาจเปลี่ยนตามจำนวนคน','พนักงานต้องตรวจสอบจำนวนผู้เข้าร่วม','ระบบต้องเตือนเมื่อเกินจำนวนที่กำหนด','ลูกค้าบางคนใช้บริการเป็นกลุ่มครอบครัว'],
 ['ลูกค้าไม่อยากไล่ดูรายการทั้งหมดทีละหน้า','อยากค้นหาตามสถานที่และช่วงราคา','อยากกรองรายการที่ไม่ตรงกับความต้องการออก','อยากเรียงรายการตามราคา','ลูกค้าบางคนเลือกจากภาพประกอบ','ต้องแสดงรายละเอียดก่อนตัดสินใจ','อยากบันทึกรายการที่สนใจไว้ก่อน','ผลการค้นหาควรสัมพันธ์กับวันที่เลือก'],
 ['ลูกค้าอยากได้รับข้อความยืนยันหลังทำรายการ','บางคนลืมรายละเอียดที่เลือกไว้','พนักงานต้องตรวจสอบได้ว่ารายการใดได้รับการยืนยันแล้ว','ลูกค้าอยากได้หมายเลขอ้างอิง','ถ้ามีการเปลี่ยนแปลงควรแจ้งเตือน','ต้องแยกสถานะรอชำระกับยืนยันแล้ว','ลูกค้าอยากดูประวัติรายการเก่า','ต้องมีช่องทางติดต่อเมื่อพบปัญหา'],
 ['พนักงานต้องตรวจสอบรายการของลูกค้าได้','พนักงานบางคนมีสิทธิ์แก้ไขข้อมูล แต่บางคนไม่มี','เจ้าของกิจการอยากรู้ว่าใครเป็นคนเปลี่ยนข้อมูล','ต้องมีหน้าจอจัดการรายการที่เข้ามา','พนักงานต้องค้นหาด้วยหมายเลขอ้างอิง','ต้องป้องกันการเห็นข้อมูลส่วนตัวเกินหน้าที่','เจ้าของอยากดูรายงานภาพรวม','บางรายการต้องให้ผู้จัดการอนุมัติ'],
 ['ลูกค้าบางคนต้องการเปลี่ยนวันที่หลังยืนยันแล้ว','การเปลี่ยนข้อมูลอาจทำให้ราคาต่างจากเดิม','ต้องตรวจสอบก่อนว่ารายการใหม่ยังพร้อมให้บริการไหม','ลูกค้าอยากแก้จำนวนผู้ใช้บริการ','พนักงานต้องเห็นประวัติการแก้ไข','ระบบต้องแจ้งผลการเปลี่ยนแปลง','บางรายการแก้ไขไม่ได้เมื่อใกล้วันใช้งาน','การแก้ไขต้องไม่ทำให้ข้อมูลซ้ำซ้อน'],
 ['ลูกค้าส่วนใหญ่ใช้งานผ่านโทรศัพท์','ลูกค้าบางคนบ่นว่าขั้นตอนเยอะเกินไป','เจ้าของอยากให้หน้าจอดูหรู แต่ยังใช้งานง่าย','ปุ่มยืนยันควรหาเจอทันที','ลูกค้าอยากเห็นขั้นตอนที่เหลือ','ข้อความแจ้งข้อผิดพลาดต้องเข้าใจง่าย','บางคนต้องการตัวหนังสืออ่านง่าย','ลูกค้าอยากกลับมาแก้ข้อมูลก่อนกดยืนยัน']
];
const STAGES=['waiting','ambiguity','brief','cards','meeting','discussion','hypothesis','spy','reveal','summary'];
function initial():array{return ['stage'=>'waiting','revision'=>1,'players'=>[],'scores'=>[],'playersScore'=>[],'lastTap'=>[],'assignments'=>[],'spiesPerTeam'=>1,'hypotheses'=>[],'requirements'=>[],'spyVotes'=>[],'cluesShown'=>0,'publicUrl'=>'','updated'=>time()];}
function send(array $v,int $code=200):never{http_response_code($code);header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');echo json_encode($v,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;}
function body():array{$b=json_decode(file_get_contents('php://input')?:'{}',true);return is_array($b)?$b:[];}
function pass():string{$e=getenv('WORKSHOP_ADMIN_PASSWORD');return $e!==false&&$e!==''?$e:ADMIN_PASSWORD;}
function authAdmin(array $b):bool{return isset($b['password'])&&is_string($b['password'])&&hash_equals(pass(),$b['password']);}
function tok():string{return bin2hex(random_bytes(24));}
function store(callable $fn):mixed{$f=fopen(STORE,'c+');if(!$f)send(['error'=>'ไม่สามารถเปิดไฟล์ JSON ได้'],500);if(!flock($f,LOCK_EX))send(['error'=>'ไม่สามารถล็อกข้อมูลได้'],500);rewind($f);$s=json_decode(stream_get_contents($f)?:'',true);if(!is_array($s))$s=initial();if(($s['stage']??'')==='revision')$s['stage']='hypothesis';$r=$fn($s);if($r['write']??false){$s['revision']=($s['revision']??0)+1;$s['updated']=time();rewind($f);ftruncate($f,0);fwrite($f,json_encode($s,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE));fflush($f);}flock($f,LOCK_UN);fclose($f);return $r['value']??null;}
function player(array $s,array $b):array{$t=(string)($b['token']??'');$p=$s['players'][$t]??null;if(!$p)send(['error'=>'กรุณาเข้าร่วมมกุลอีกครั้ง'],401);return $p;}
function teamPlayers(array $s,int $team):array{return array_values(array_filter($s['players'],fn($p)=>$p['team']===$team));}
function assign(array &$s):void{
 $s['assignments']=[];foreach(CAP as $team=>$cap){$members=teamPlayers($s,$team);shuffle($members);$spies=min((int)$s['spiesPerTeam'],max(0,count($members)-1));foreach($members as $i=>$p){$s['assignments'][$p['id']]=['spy'=>$i<$spies,'clue'=>$i<$spies?null:CLUES[$team][($i-$spies)%count(CLUES[$team])]];}}
}
function publicState(array $s,?array $p=null,bool $admin=false):array{
 $teams=[];foreach(CAP as $i=>$cap){$members=teamPlayers($s,$i);$h=$s['hypotheses'][$i]??[];$teams[]=['team'=>$i,'capacity'=>$cap,'count'=>count($members),'members'=>array_map(fn($x)=>['id'=>$x['id'],'name'=>$x['name']],$members),'score'=>(int)($s['scores'][$i]??0),'published'=>$h['published']??null,'revised'=>$h['revised']??null,'requirement'=>$s['requirements'][$i]['published']??null,'votes'=>count($h['approvals']??[])];}
 $v=['stage'=>$s['stage'],'revision'=>$s['revision'],'teams'=>$teams,'cluesShown'=>$s['cluesShown'],'publicUrl'=>$s['publicUrl']];
 if($p){$id=$p['id'];$team=$p['team'];$v['me']=$p;$v['myScore']=(int)($s['playersScore'][$id]??0);$v['assignment']=$s['assignments'][$id]??null;$v['hypothesis']=$s['hypotheses'][$team]??[];$v['requirement']=$s['requirements'][$team]??[];$v['spyVote']=$s['spyVotes'][$id]??null;if($s['stage']==='spy'){$v['spyCounts']=[];foreach(teamPlayers($s,$team) as $member){$mid=$member['id'];$v['spyCounts'][$mid]=count(array_filter($s['spyVotes'],fn($x)=>$x===$mid));}}}
 if($admin){$v['spiesPerTeam']=$s['spiesPerTeam'];$v['spyVotes']=$s['spyVotes'];$v['assignments']=$s['assignments'];$v['hypotheses']=$s['hypotheses'];}
 if(in_array($s['stage'],['reveal','summary'],true)){$v['spyRevealed']=array_values(array_map(fn($p)=>['id'=>$p['id'],'name'=>$p['name'],'team'=>$p['team']],array_filter($s['players'],fn($p)=>($s['assignments'][$p['id']]['spy']??false))));}
 if($s['stage']==='ambiguity'){$q=(int)($s['ambQ']??0);$votes=$s['ambVotes'][$q]??[];$show=(bool)($s['ambShow']??false);$v['amb']=['q'=>$q,'show'=>$show,'count'=>count($votes),'mine'=>$p?($votes[$p['id']]??null):null];if($show||$admin)$v['amb']['counts']=array_map(fn($i)=>count(array_filter($votes,fn($x)=>$x===$i)),range(0,3));}
 return $v;
}
// Protect JSON when served by Apache (Laragon); use distinct file so existing workshop data remains untouched.
$ht=__DIR__.'/.htaccess';$rule="<Files \"mystery_workshop_data.json\">\nRequire all denied\n</Files>\n";if(!is_file($ht))@file_put_contents($ht,$rule);elseif(strpos((string)@file_get_contents($ht),'mystery_workshop_data.json')===false)@file_put_contents($ht,"\n".$rule,FILE_APPEND);
if(isset($_GET['asset'])&&$_GET['asset']==='cat'){$f=__DIR__.'/banana_cat.png';if(!is_file($f)){http_response_code(404);exit('Cat missing');}header('Content-Type: image/png');header('Cache-Control: public,max-age=86400');readfile($f);exit;}
if(isset($_GET['api'])){$a=(string)$_GET['api'];$b=body();
 if($a==='amb_vote'){$v=store(function(&$s)use($b){$p=player($s,$b);$q=(int)($s['ambQ']??0);$choice=$b['choice']??null;if($s['stage']!=='ambiguity'||($s['ambShow']??false)||($b['q']??null)!==$q)send(['error'=>'ปิดรับคำตอบข้อนี้แล้ว'],409);if(!is_int($choice)||$choice<0||$choice>3||$q>=8)send(['error'=>'คำตอบไม่ถูกต้อง'],422);$s['ambVotes'][$q][$p['id']]=$choice;return ['write'=>true,'value'=>publicState($s,$p)];});send($v);}
 if($a==='join'){$name=trim((string)($b['name']??''));$team=filter_var($b['team']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>9]]);if($team===false||$name===''||strlen($name)>96)send(['error'=>'ชื่อหรือมกุลไม่ถูกต้อง'],422);$key=(string)($b['joinKey']??'');$existing=(string)($b['token']??'');if(!preg_match('/^[a-f0-9]{48}$/D',$key))send(['error'=>'กรุณารีเฟรชหน้าเว็บก่อนเข้าร่วม'],422);$v=store(function(&$s)use($name,$team,$key,$existing){$known=isset($s['players'][$existing])?$existing:($s['joinKeys'][$key]??'');if(isset($s['players'][$known])){$s['joinKeys'][$key]=$known;return ['write'=>true,'value'=>['token'=>$known,'state'=>publicState($s,$s['players'][$known])]];}if($s['stage']!=='waiting')send(['error'=>'ปิดรับสมาชิกแล้ว'],409);if(count(teamPlayers($s,$team))>=CAP[$team])send(['error'=>'มกุลนี้เต็มแล้ว'],409);$t=tok();$p=['id'=>substr($t,0,10),'name'=>$name,'team'=>$team];$s['players'][$t]=$p;$s['joinKeys'][$key]=$t;return ['write'=>true,'value'=>['token'=>$t,'state'=>publicState($s,$p)]];});send($v);}
 if($a==='state'){$admin=isset($b['password'])&&$b['password']!=='';if($admin&&!authAdmin($b))send(['error'=>'รหัสผ่านผู้ดูแลไม่ถูกต้อง'],403);$v=store(fn(&$s)=>['value'=>publicState($s,$s['players'][(string)($b['token']??'')]??null,$admin)]);send($v);}
 if($a==='tap'){$v=store(function(&$s)use($b){$p=player($s,$b);if($s['stage']!=='waiting')send(['error'=>'จบช่วงกดแมวแล้ว'],409);$id=$p['id'];$now=microtime(true);if($now-(float)($s['lastTap'][$id]??0)<.12)send(['error'=>'กดเร็วเกินไป'],429);$s['lastTap'][$id]=$now;$s['scores'][$p['team']]=(int)($s['scores'][$p['team']]??0)+1;$s['playersScore'][$id]=(int)($s['playersScore'][$id]??0)+1;return ['write'=>true,'value'=>publicState($s,$p)];});send($v);}
 if(in_array($a,['requirement_propose','requirement_approve','propose','approve'],true)){$v=store(function(&$s)use($b,$a){$p=player($s,$b);$stage=$s['stage'];$req=str_starts_with($a,'requirement_');if(($req&&$stage!=='discussion')||(!$req&&$stage!=='hypothesis'))return ['value'=>null];$team=$p['team'];if($req){$r=&$s['requirements'][$team];$target='published';}else{$r=&$s['hypotheses'][$team];$target='published';}if(!is_array($r))$r=[];$key=$req?'privateRequirements':'privateRevision';if(!isset($r[$key]))$r[$key]=[];$items=&$r[$key];if(in_array($a,['requirement_propose','propose'],true)){if($req){$text=trim((string)($b['text']??''));if($text===''||mbLen($text)>300)send(['error'=>'กรอกข้อสรุปไม่เกิน 300 ตัวอักษร'],422);$item=['text'=>$text];}else{$title=trim((string)($b['title']??''));$evidence=trim((string)($b['evidence']??''));if($title===''||mbLen($title)>100||mbLen($evidence)>300)send(['error'=>'กรอกสมมติฐานให้ถูกต้อง'],422);$item=['title'=>$title,'evidence'=>$evidence];}$id=tok();$items[$id]=$item+['id'=>$id,'by'=>$p['name'],'votes'=>[]];}else{$id=(string)($b['draftId']??'');if(!isset($items[$id]))send(['error'=>'ไม่พบข้อเสนอ'],409);foreach($items as &$item)unset($item['votes'][$p['id']]);unset($item);$items[$id]['votes'][$p['id']]=true;$winner=$r[$target]['id']??'';$best=isset($items[$winner])?count($items[$winner]['votes']):0;foreach($items as $candidateId=>$candidate){$n=count($candidate['votes']);if($n>$best){$best=$n;$winner=$candidateId;}}if($best>0){$r[$target]=$items[$winner];$r[$target]['voteCount']=$best;unset($r[$target]['votes']);}else{unset($r[$target]);}}return ['write'=>true,'value'=>publicState($s,$p)];});if($v!==null)send($v);}
 if($a==='requirement_propose'||$a==='requirement_approve'){$v=store(function(&$s)use($b,$a){$p=player($s,$b);if($s['stage']!=='discussion')send(['error'=>'ยังไม่เปิดรับข้อสรุป'],409);$team=$p['team'];$r=&$s['requirements'][$team];if(!is_array($r))$r=[];if($a==='requirement_propose'){$text=trim((string)($b['text']??''));if($text===''||mbLen($text)>300)send(['error'=>'กรอกข้อสรุปไม่เกิน 300 ตัวอักษร'],422);$r['draft']=['text'=>$text,'by'=>$p['name'],'id'=>tok()];$r['approvals']=[];}else{if(!isset($r['draft'])||($b['draftId']??'')!==$r['draft']['id'])send(['error'=>'ข้อเสนอเปลี่ยนแล้ว กรุณาอ่านใหม่'],409);$r['approvals'][$p['id']]=true;if(count($r['approvals'])>=floor(count(teamPlayers($s,$team))/2)+1)$r['published']=$r['draft'];}return ['write'=>true,'value'=>publicState($s,$p)];});send($v);}
 if($a==='propose'){$v=store(function(&$s)use($b){$p=player($s,$b);$stage=$s['stage'];if(!in_array($stage,['hypothesis','revision'],true))send(['error'=>'ยังไม่เปิดให้ส่งสมมติฐาน'],409);$team=$p['team'];$title=trim((string)($b['title']??''));$evidence=trim((string)($b['evidence']??''));if($title===''||mbLen($title)>100||mbLen($evidence)>300)send(['error'=>'กรุณาระบุชื่อระบบ (ไม่เกิน 100 ตัว) และหลักฐาน (ไม่เกิน 300 ตัว)'],422);$h=&$s['hypotheses'][$team];if(!is_array($h))$h=[];$key=$stage==='revision'?'revisionDraft':'draft';$h[$key]=['title'=>$title,'evidence'=>$evidence,'by'=>$p['name']];$h['approvals']=[];$h['draftStage']=$stage;return ['write'=>true,'value'=>publicState($s,$p)];});send($v);}
 if($a==='approve'){$v=store(function(&$s)use($b){$p=player($s,$b);$stage=$s['stage'];if(!in_array($stage,['hypothesis','revision'],true))send(['error'=>'ปิดรับการรับรองแล้ว'],409);$team=$p['team'];$h=&$s['hypotheses'][$team];$key=$stage==='revision'?'revisionDraft':'draft';if(!isset($h[$key]))send(['error'=>'ยังไม่มีข้อเสนอของมกุล'],409);if(($h['draftStage']??'')!==$stage)send(['error'=>'กรุณาเสนอคำตอบของรอบนี้ก่อน'],409);$id=$p['id'];$h['approvals'][$id]=true;$required=(int)floor(count(teamPlayers($s,$team))/2)+1;if(count($h['approvals'])>=$required){$target=$stage==='revision'?'revised':'published';$h[$target]=$h[$key]+['time'=>time()];}return ['write'=>true,'value'=>publicState($s,$p)];});send($v);}
 if($a==='spyvote'){$v=store(function(&$s)use($b){$p=player($s,$b);if($s['stage']!=='spy')send(['error'=>'ยังไม่เปิดโหวต'],409);$target=(string)($b['target']??'');if($target===$p['id'])send(['error'=>'ไม่สามารถโหวตตัวเอง'],422);$found=false;foreach(teamPlayers($s,$p['team']) as $x)if($x['id']===$target)$found=true;if(!$found)send(['error'=>'ต้องโหวตสมาชิกในมกุล'],422);$s['spyVotes'][$p['id']]=$target;return ['write'=>true,'value'=>publicState($s,$p)];});send($v);}
 if($a==='admin'){if(!authAdmin($b))send(['error'=>'รหัสผ่านผู้ดูแลไม่ถูกต้อง'],403);$v=store(function(&$s)use($b){$cmd=(string)($b['command']??'');$stage=$s['stage'];$idx=array_search($stage,STAGES,true);
 if($cmd==='next'&&$idx!==false&&$idx<count(STAGES)-1){$next=STAGES[$idx+1];if($next==='cards')assign($s);if($next==='ambiguity'){$s['ambQ']=0;$s['ambShow']=false;}$s['stage']=$next;}
 elseif($cmd==='previous'&&$idx>0){$s['stage']=STAGES[$idx-1];}
 elseif($stage==='ambiguity'&&in_array($cmd,['amb_next','amb_prev','amb_show','amb_open'],true)){$q=(int)($s['ambQ']??0);if($cmd==='amb_next'||$cmd==='amb_prev'){$s['ambQ']=max(0,min(8,$q+($cmd==='amb_next'?1:-1)));$s['ambShow']=false;}else{$s['ambShow']=$cmd==='amb_show';}}
 elseif($cmd==='set_spies' &&$stage==='waiting'){$n=(int)($b['count']??1);if($n<1||$n>2)send(['error'=>'กำหนดสปายได้ 1–2 คน'],422);$s['spiesPerTeam']=$n;}
 elseif($cmd==='set_url'){$url=trim((string)($b['url']??''));if($url!==''&&(!filter_var($url,FILTER_VALIDATE_URL)||!preg_match('/^https?:\/\//i',$url)||strlen($url)>500))send(['error'=>'กรุณาใส่ URL http/https ที่ถูกต้อง'],422);$s['publicUrl']=$url;}
 elseif($cmd==='reset'&&($b['confirm']??'')==='RESET_ALL'){$s=initial();}
 else send(['error'=>'คำสั่งไม่ตรงกับสถานะปัจจุบัน'],409);
 return ['write'=>true,'value'=>publicState($s,null,true)];});send($v);}
 send(['error'=>'ไม่พบคำสั่ง'],404);
}
function mbLen(string $s):int{return function_exists('mb_strlen')?mb_strlen($s,'UTF-8'):strlen($s);}
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>THE UNKNOWN CLIENT | Requirements Workshop</title><style>

:root{font-family:system-ui,-apple-system,'Segoe UI',sans-serif;color:#182b43;background:#f3f6fb;font-size:16px}*{box-sizing:border-box}body{margin:0}button,input,textarea,select{font:inherit}button{cursor:pointer;min-height:46px;border:0;border-radius:13px;padding:11px 15px;background:#19365d;color:white;font-weight:650}button:disabled{opacity:.4;cursor:not-allowed}.secondary{background:#e8eef7;color:#19365d}.danger{background:#a53244}.shell{max-width:1160px;margin:auto;padding:16px}.top{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}.logo{font-weight:850;font-size:21px}.muted{color:#66768b;font-size:14px}.panel{background:white;border:1px solid #e0e7f0;border-radius:18px;padding:18px;margin-top:14px;box-shadow:0 4px 18px #1a38580a}.tabs{display:flex;gap:7px;flex-wrap:wrap}.tabs button{min-height:40px}.active{background:#19365d!important;color:white!important}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:10px}.tile{border:1px solid #dce5f0;border-radius:13px;padding:13px;background:#f9fbfe}.tile strong{display:block}.pill{display:inline-block;border-radius:30px;background:#e7f0ff;padding:5px 11px;font-size:12px;font-weight:700;color:#214d85}.row{display:flex;gap:9px;align-items:center;flex-wrap:wrap}.stack{display:grid;gap:10px}input,select,textarea{width:100%;border:1px solid #cad7e7;border-radius:12px;padding:12px;background:white;color:#172e4c;min-height:46px}textarea{min-height:88px;resize:vertical}h1{font-size:clamp(24px,4vw,37px);margin:8px 0}h2{font-size:21px;margin:0 0 10px}h3{font-size:17px;margin:0 0 8px}.screen{min-height:45vh}.big{font-size:clamp(26px,5vw,55px);font-weight:850;line-height:1.2}.notice{background:#fff6dc;border-radius:12px;padding:12px}.clue{background:#eef3ff;border-left:4px solid #547ed1;border-radius:12px;padding:14px}.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:9px}.cards button{background:#eef3fb;color:#18365d;text-align:left;border:1px solid #d9e3f2;min-height:85px}.bar{height:8px;border-radius:10px;background:#e3ebf4;overflow:hidden}.bar>div{height:100%;background:#4278bc}.projector{background:#112944;color:#fff;border-radius:18px;padding:clamp(18px,4vw,44px)}.projector .muted{color:#b8cbe3}.projector .tile{background:#1d3b5d;color:white;border-color:#355879}.projector .pill{background:#355879;color:white}.hidden{display:none!important}.emoji{font-size:34px}.two{display:grid;grid-template-columns:1fr 1fr;gap:12px}@media(max-width:650px){.shell{padding:10px}.panel{padding:14px}.two{grid-template-columns:1fr}.grid{grid-template-columns:1fr}.cards{grid-template-columns:1fr 1fr}.tabs{display:grid;grid-template-columns:repeat(3,1fr);width:100%}.tabs button{padding:9px 5px;font-size:13px}.projector{padding:17px}.top .muted{display:none}}@media(min-width:750px){.participant-layout{display:grid;grid-template-columns:1fr 1fr;gap:15px}}@media(prefers-reduced-motion:no-preference){button{transition:transform .12s}button:active{transform:scale(.97)}}

.banana-cat{display:block;margin:18px auto 12px;width:min(260px,76vw);padding:0;min-height:0;border:0;background:transparent;box-shadow:none;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
.banana-cat img{display:block;width:100%;height:auto;border-radius:14px;pointer-events:none;user-select:none}
.banana-cat.banana-pop{animation:bananaBounce .32s ease}
@keyframes bananaBounce{0%{transform:scale(1)}35%{transform:scale(.87) rotate(-4deg)}65%{transform:scale(1.1) rotate(4deg)}100%{transform:scale(1)}}
@media(prefers-reduced-motion:reduce){.banana-cat.banana-pop{animation:none}}

.welcome-screen{max-width:520px;margin:clamp(20px,6vh,70px) auto;text-align:center}
.welcome-kicker{font-size:clamp(30px,7vw,48px);font-weight:900;letter-spacing:-1px}
.welcome-screen h1{font-size:18px;font-weight:600;color:#64758b;margin:4px 0 20px}
.welcome-card{padding:24px}
.welcome-cat{display:block;width:120px;max-width:40vw;margin:0 auto 12px;border-radius:12px}
.welcome-card h2{font-size:27px;margin-bottom:22px}
.welcome-teams{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
.welcome-team{cursor:pointer;position:relative}
.welcome-team input{position:absolute;opacity:0;width:1px;height:1px}
.welcome-team span{display:flex;flex-direction:column;justify-content:center;gap:5px;min-height:72px;padding:10px 4px;background:#f6f8fc;border:2px solid #dce5f0;border-radius:13px;font-size:14px;font-weight:750}
.welcome-team small{font-size:12px;color:#66768b;font-weight:500}
.welcome-team input:checked+span{background:#e4edfc;border-color:#19365d}
.welcome-team input:focus-visible+span{outline:3px solid #87a7e4;outline-offset:2px}
.welcome-team input:disabled+span{opacity:.4;cursor:not-allowed}

.waiting-team h3{margin-top:20px}.waiting-members{display:grid;grid-template-columns:repeat(auto-fit,minmax(92px,1fr));gap:9px}.waiting-member{border:1px solid #e1e8f1;border-radius:12px;padding:12px 5px;text-align:center;background:#f9fbfe;display:grid;gap:4px}.waiting-member span{font-size:28px}.waiting-member small{overflow-wrap:anywhere}
.cat-waiting{text-align:center}.cat-waiting h2{font-size:24px;margin:8px 0}.catbox{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:300px;overflow:hidden}.catbox>small{color:#66768b;font-weight:700;letter-spacing:.06em}.catbox .banana-cat{width:min(280px,76vw)}.pop{position:absolute;left:64%;top:27%;font-size:27px;font-weight:900;color:#e7a219;pointer-events:none;opacity:0;transform:translateY(10px) rotate(8deg)}.pop.show{animation:popBurst .42s ease-out both}@keyframes popBurst{0%{opacity:0;transform:translateY(16px) scale(.6) rotate(8deg)}30%{opacity:1;transform:translateY(-5px) scale(1.2) rotate(-8deg)}100%{opacity:0;transform:translateY(-45px) scale(1) rotate(8deg)}}
.waiting-grid{display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1fr) minmax(0,1.3fr);gap:12px;align-items:start}.waiting-grid>.panel{min-width:0;height:100%;margin-top:14px}.leader-row{display:flex;align-items:center;gap:7px;padding:10px 6px;border-bottom:1px solid #e9edf3;font-size:14px}.leader-row span{width:28px;text-align:center}.leader-row strong{flex:1}.leader-row b{font-variant-numeric:tabular-nums}.leader-top{background:#fff6d5;border-radius:9px;margin-bottom:5px;border:1px solid #f4df94}.score-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:14px 0}.score-grid>div{background:#fff8dc;border:1px solid #f2dd8e;border-radius:12px;padding:12px 7px;text-align:center}.score-grid small{display:block}.score-grid strong{font-size:23px}.cat-waiting{border:5px solid #f9cb30!important;background:#fffbea!important;box-shadow:0 0 0 2px #ffeaa2 inset!important}.cat-waiting .catbox{min-height:310px}.cat-waiting .banana-cat img{border-radius:0}@media(max-width:950px){.waiting-grid{grid-template-columns:1fr 1fr}.cat-waiting{grid-column:1/-1}}@media(max-width:650px){.waiting-grid{grid-template-columns:1fr}.cat-waiting{grid-column:auto}}
/* Compact, one-screen mobile waiting room. Other scenes and projector unchanged. */
@media(max-width:650px){
 body.mobile-waiting{height:100dvh;overflow:hidden}
 body.mobile-waiting .shell{height:100dvh;display:flex;flex-direction:column;padding:env(safe-area-inset-top,4px) 9px env(safe-area-inset-bottom,4px);overflow:hidden}
 body.mobile-waiting .top{flex:0 0 auto;min-height:34px;gap:3px}
 body.mobile-waiting .top .logo{font-size:15px}
 body.mobile-waiting .tabs{display:flex;width:auto;gap:4px}
 body.mobile-waiting .tabs button{min-height:30px;font-size:11px;padding:5px 7px}
 body.mobile-waiting .shell>div.muted{display:none}
 body.mobile-waiting .screen{min-height:0;flex:1;display:flex;flex-direction:column;overflow:hidden}
 body.mobile-waiting .screen>.panel:first-child{display:none}
 body.mobile-waiting .waiting-grid{display:grid;flex:1;min-height:0;grid-template-columns:1fr 1fr;grid-template-rows:auto auto minmax(0,1fr);gap:6px;align-items:stretch}
 body.mobile-waiting .waiting-grid>.panel{margin:0;padding:7px 9px;border-radius:12px;min-height:0}
 body.mobile-waiting .leaderboard-panel{grid-column:1/-1;grid-row:1;display:flex;align-items:center;gap:8px;overflow:hidden}
 body.mobile-waiting .leaderboard-panel h2{font-size:12px;white-space:nowrap;margin:0;gap:3px}
 body.mobile-waiting .leaderboard-panel .pill{display:none}
 body.mobile-waiting .leader-row{padding:3px 5px;margin:0;border:0;background:#fff5d3;border-radius:7px;gap:3px;flex:1;min-width:0;font-size:11px;white-space:nowrap}
 body.mobile-waiting .leader-row:nth-of-type(n+4){display:none}
 body.mobile-waiting .leader-row span{width:auto;font-size:13px}
 body.mobile-waiting .leader-row strong{font-size:11px;overflow:hidden;text-overflow:ellipsis}
 body.mobile-waiting .waiting-team{grid-column:1/-1;grid-row:2;overflow:hidden}
 body.mobile-waiting .waiting-team>small{display:none}
 body.mobile-waiting .waiting-team h2{font-size:13px;margin:0 0 4px}
 body.mobile-waiting .waiting-team h3{font-size:11px;margin:4px 0}
 body.mobile-waiting .score-grid{display:flex;gap:6px;margin:2px 0}
 body.mobile-waiting .score-grid>div{display:flex;align-items:center;justify-content:center;gap:6px;flex:1;padding:4px 6px;border-radius:8px}
 body.mobile-waiting .score-grid small{font-size:10px}
 body.mobile-waiting .score-grid strong{font-size:15px}
 body.mobile-waiting .waiting-members{display:flex;gap:4px;overflow-x:auto;scrollbar-width:none;max-height:43px}
 body.mobile-waiting .waiting-member{min-width:64px;padding:3px 5px;display:flex;align-items:center;gap:2px;border-radius:8px;white-space:nowrap}
 body.mobile-waiting .waiting-member span{font-size:12px}
 body.mobile-waiting .waiting-member small{font-size:10px}
 body.mobile-waiting .cat-waiting{grid-column:1/-1;grid-row:3;display:flex;flex-direction:column;align-items:center;overflow:hidden;border-width:3px!important;padding:7px!important}
 body.mobile-waiting .cat-waiting>small{font-size:10px}
 body.mobile-waiting .cat-waiting h2{font-size:17px;margin:1px 0}
 body.mobile-waiting .cat-waiting .catbox{min-height:0;flex:1;width:100%;gap:0;overflow:hidden}
 body.mobile-waiting .catbox>small{font-size:10px}
 body.mobile-waiting .catbox .banana-cat{height:100%;width:auto;max-height:100%;max-width:95%;margin:0;display:flex;align-items:center;justify-content:center}
 body.mobile-waiting .catbox .banana-cat img{width:auto;height:100%;max-height:100%;max-width:100%;object-fit:contain}
 body.mobile-waiting .cat-waiting>p{font-size:10px;margin:0}
 body.mobile-waiting .pop{top:20%;left:67%}
}
@media(max-width:370px){body.mobile-waiting .leaderboard-panel h2{font-size:0}body.mobile-waiting .leaderboard-panel h2:before{content:'🏆';font-size:15px}body.mobile-waiting .leader-row{font-size:10px;padding:2px}}

/* Projector full-screen mode; keep fullscreen on documentElement so polling rerenders do not exit. */
.projector-tools{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.projector-fullscreen-btn{background:#355879;border:1px solid #7390ad;color:#fff;min-height:40px;padding:7px 15px}
body.projector-fullscreen{background:#112944;overflow:hidden}
body.projector-fullscreen .shell{width:100%;max-width:none;height:100dvh;padding:0;margin:0}
body.projector-fullscreen .shell>.top{display:none!important}
body.projector-fullscreen #app{height:100dvh;overflow:hidden}
body.projector-fullscreen .projector{height:100dvh;min-height:100dvh;width:100%;margin:0;border:0;border-radius:0;box-shadow:none;overflow:auto;padding:clamp(20px,3vw,52px)}
body.projector-fullscreen .projector .big{font-size:clamp(34px,5.5vw,78px)}
@media(max-width:650px){body.projector-fullscreen .projector{padding:18px}}
/* Mystery game layout */
body{background:#f3f6fb}.logo{font-size:19px}.mystery-head{display:flex;align-items:center;justify-content:space-between;gap:10px}.story{max-width:920px;margin:0 auto}.story .panel{padding:22px}.story h1{font-size:clamp(23px,3.8vw,42px);margin:12px 0}.story p{line-height:1.65}.mission-card{background:#f5f8ff;border:1px solid #dce6f5;border-radius:15px;padding:16px}.secret-card{background:#172d4d;color:#fff;border-radius:18px;padding:23px}.secret-card p{font-size:18px}.secret-card small{color:#c2d0e4}.mystery-actions{display:flex;flex-wrap:wrap;gap:8px}.mystery-actions button{flex:1}.hypo-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px}.hypo-card{border-radius:14px;border:1px solid #dbe5f1;padding:13px;min-height:110px;background:#fff;overflow-wrap:anywhere}.hypo-card.sent{background:#eaf4fc}.hypo-card h3{font-size:15px;margin:8px 0}.hypo-card p{font-size:13px;margin:4px 0}.projector .hypo-card{color:#172e4c}.projector .hypo-card .muted{color:#60738a}.progress-mini{font-size:13px;color:#69798b}.story .team-approval{background:#edf6ef;padding:13px;border-radius:12px}.spy-members{display:grid;grid-template-columns:repeat(3,1fr);gap:9px}.spy-choice{background:#edf2f9;color:#18385b;border:2px solid transparent}.spy-choice.selected{border-color:#e7a219;background:#fff6d8}.projector-qr{display:flex;align-items:center;gap:24px;background:#fff;border-radius:18px;padding:22px;color:#1c3454}.projector-qr #qrcode{width:190px;height:190px;flex:0 0 190px;display:grid;place-items:center}.projector-qr #qrcode img{width:190px;height:190px}.projector .mystery-title{font-size:clamp(32px,5vw,70px);font-weight:900;letter-spacing:-.03em}.projector .storyline{font-size:clamp(17px,2vw,27px);line-height:1.5}.projector .hypo-grid{grid-template-columns:repeat(5,minmax(0,1fr))}.discussion-list{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}.discussion-list .tile{color:#1a3353}.reveal-title{font-size:clamp(32px,6vw,80px);font-weight:900;text-align:center;padding:30px 0}.admin-layout{display:grid;grid-template-columns:1.2fr 1fr;gap:15px}.admin-layout .panel{margin-top:0}.hint{border-left:4px solid #f2c64b;padding:10px 14px;background:#fff9e6;border-radius:7px}.qr-note{font-size:13px;color:#6d7890;overflow-wrap:anywhere}.projector .qr-note{color:#566a85}.stage-tag{font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#62748e}.fullscreen-keep{position:sticky;top:0;z-index:5}.projector-fullscreen .projector{overflow:auto}.projector-fullscreen .projector .hypo-grid{grid-template-columns:repeat(5,minmax(0,1fr))}@media(max-width:900px){.hypo-grid,.projector .hypo-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.admin-layout{grid-template-columns:1fr}}@media(max-width:650px){.story .panel{padding:14px}.spy-members{grid-template-columns:repeat(2,1fr)}.hypo-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.projector-qr{flex-direction:column}.mystery-actions{flex-direction:column}}

/* UI refresh: contrast and layered presentation cards */
.waiting-member,.waiting-member small,.waiting-member span{color:#182b43!important;opacity:1!important}
.waiting-member{background:#eef3fa!important;border-color:#c8d6e8!important}
.waiting-team h3,.waiting-team>small,.waiting-team h2{color:#182b43!important}
.projector.panel{background:radial-gradient(ellipse at top right,#28496f 0%,#142d4b 48%,#10243e 100%);color:#fff;display:flex;flex-direction:column;gap:clamp(10px,1.5vh,20px)}
.projector .projector-tools{background:#173451;border:1px solid #54718f;border-radius:18px;padding:10px 16px;position:relative}
.projector .mystery-title{background:#234364;border:1px solid #587695;border-radius:26px;padding:clamp(16px,2.6vw,36px);margin:0!important;line-height:1.12;font-size:clamp(30px,4.3vw,66px);box-shadow:0 10px 30px #08182c35}
.projector .storyline{background:#1b3656;border:1px solid #456583;border-radius:20px;padding:clamp(12px,1.5vw,22px);margin:0;color:#edf4ff}
.projector>.grid,.projector>.discussion-list,.projector>.hypo-grid{background:#132c49;border:1px solid #456583;border-radius:24px;padding:clamp(10px,1.4vw,20px);gap:12px}
.projector .tile{background:#28496d;color:#f4f8ff!important;border:1px solid #6483a1;border-radius:18px;padding:14px;overflow-wrap:anywhere}
.projector .tile p{margin:6px 0 0;color:#e0ebf9}
.projector .hypo-card{border-radius:18px;background:#edf3fa;color:#172e4c;border:1px solid #9fb5cc;min-height:100px}
.projector .hypo-card.sent{background:#fff;border:2px solid #8cb8e8}
.projector>h2{background:#234364;border:1px solid #587695;border-radius:18px;padding:16px;margin:0!important}
.projector .reveal-title{background:#f1f6ff;color:#173451;border-radius:24px;padding:24px;border:2px solid #a8c5e5}
.projector .projector-qr{border:2px solid #a8c5e5;border-radius:24px;box-shadow:0 8px 25px #08182c40}
.projector .projector-qr .muted{color:#435a76}
@media(min-width:1000px){.projector>.grid,.projector>.discussion-list{grid-template-columns:repeat(5,minmax(0,1fr))}}
body.projector-fullscreen .projector{gap:clamp(8px,1.2vh,16px);padding:clamp(14px,2vw,32px)}
body.projector-fullscreen .shell>div.muted{display:none}


/* Light cream projector theme: presentation only. */
body.projector-fullscreen{background:#f3f2ee}
.projector.panel{background:#f3f2ee;color:#19365d;border:1px solid #d8dce2;box-shadow:none}
.projector .projector-tools{background:#fff;border:1px solid #a4b6ce}
.projector .pill{background:#e8eef7;color:#19365d}
.projector .muted{color:#52657c}
.projector .mystery-title{background:#19365d;color:#fff;border:1px solid #19365d;box-shadow:0 5px 14px #19365d15}
.projector .storyline,.projector>h2{background:#fff;color:#19365d;border:1px solid #9aafca}
.projector>.grid,.projector>.discussion-list,.projector>.hypo-grid{background:#eaeef2;border:1px solid #a4b6ce}
.projector .tile{background:#fff;color:#19365d!important;border:1px solid #52749e;box-shadow:0 3px 8px #19365d0a}
.projector .tile p{color:#405a78}
.projector .hypo-card{background:#fff;border:1px solid #52749e;color:#19365d}
.projector .hypo-card.sent{background:#eaf2fc;border:2px solid #52749e}
.projector .reveal-title{background:#fff;color:#19365d;border:2px solid #52749e}
.projector .projector-qr{background:#fff;border:1px solid #52749e;box-shadow:0 4px 12px #19365d12}
.projector .projector-fullscreen-btn{background:#19365d;color:#fff;border:1px solid #19365d}

/* Mobile TOP 3: separate heading and stack name above score. */
@media(max-width:650px){
 body.mobile-waiting .leaderboard-panel{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:4px;overflow:visible;height:auto}
 body.mobile-waiting .leaderboard-panel h2{grid-column:1/-1;font-size:12px;line-height:1.2;margin:0}
 body.mobile-waiting .leaderboard-panel h2:before{content:none}
 body.mobile-waiting .leader-row{display:grid;grid-template-columns:auto minmax(0,1fr);gap:2px 4px;padding:4px;align-items:center;white-space:normal}
 body.mobile-waiting .leader-row:nth-of-type(n+4){display:none}
 body.mobile-waiting .leader-row strong{font-size:11px;overflow:visible;text-overflow:clip;white-space:nowrap;line-height:1.3}
 body.mobile-waiting .leader-row b{grid-column:1/-1;text-align:center;overflow-wrap:anywhere;font-size:11px;line-height:1.2}
}

.projector.welcome-score{display:flex;flex-direction:column;gap:10px;padding:clamp(12px,2vw,26px)}
.welcome-head{display:flex;align-items:center;justify-content:space-between;gap:16px;background:#19365d;color:white;border-radius:20px;padding:12px 20px}.welcome-head h1{font-size:clamp(24px,3.5vw,54px);line-height:1.1;margin:5px 0;color:white}.welcome-head p{margin:4px 0;color:#e3ebf5}.welcome-kicker{font-size:12px;letter-spacing:2px;color:#dce7f5}.welcome-join{display:flex;align-items:center;gap:10px;background:white;color:#19365d;border-radius:12px;padding:8px;font-weight:bold;max-width:42%}.welcome-join small{display:block;overflow-wrap:anywhere;font-size:10px;font-weight:normal}.welcome-join #qrcode{flex:none;width:clamp(70px,11vh,112px);height:clamp(70px,11vh,112px)}.welcome-join #qrcode img,.welcome-join #qrcode canvas{width:100%!important;height:100%!important}.welcome-board{background:white;border:1px solid #9aafca;border-radius:20px;padding:12px 20px;display:flex;flex-direction:column;gap:8px;min-height:0}.welcome-board h2{margin:0;font-size:clamp(18px,2vw,28px);color:#19365d}.welcome-board h2 small{font-size:12px;color:#52749e;margin-left:12px}.welcome-podium{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:end;gap:12px}.podium-slot{text-align:center;color:#19365d}.podium-block{display:flex;flex-direction:column;justify-content:center;border-radius:14px 14px 5px 5px;background:#dce5f0;height:clamp(58px,10vh,100px);gap:2px}.podium-block b{font-size:clamp(18px,2vw,30px)}.podium-block strong{font-size:clamp(17px,2vw,28px)}.rank-1 .podium-block{background:#19365d;color:white;height:clamp(80px,14vh,140px)}.rank-3 .podium-block{background:#eadbc9;height:clamp(48px,8vh,80px)}.welcome-bars{display:grid;gap:5px}.welcome-bar{display:grid;grid-template-columns:24px 80px minmax(0,1fr) 90px 75px;align-items:center;gap:10px;color:#19365d;font-size:clamp(12px,1.4vw,20px)}.welcome-bar b:nth-last-child(2){text-align:right}.welcome-bar small{text-align:right;color:#52657c}.welcome-track{height:clamp(12px,2vh,22px);background:#edf1f6;border-radius:8px;overflow:hidden}.welcome-track>div{height:100%;background:#52749e;border-radius:8px;transition:width .25s}.projector-fullscreen .welcome-score{padding:clamp(10px,1.5vh,22px)}@media(max-width:650px){.welcome-head{flex-wrap:wrap}.welcome-join{max-width:100%}.welcome-bar{grid-template-columns:18px 56px minmax(0,1fr) 52px 48px;gap:4px}.welcome-board{padding:10px}}

/* Welcome projector only: large join QR and compact side leaderboard */
.welcome-split{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:16px;align-items:stretch;min-height:0}
.welcome-score .welcome-head{flex-direction:column;justify-content:center;text-align:center;background:#fff;color:#19365d;border:1px solid #9aafca;padding:16px;gap:14px;min-width:0}
.welcome-score .welcome-head h1{color:#19365d;font-size:clamp(24px,3vw,48px)}.welcome-score .welcome-head p,.welcome-score .welcome-kicker{color:#52749e}
.welcome-score .welcome-join{flex-direction:column;max-width:100%;width:100%;padding:0;gap:10px}.welcome-score .welcome-join #qrcode{width:min(100%,36vh,340px);height:auto;aspect-ratio:1;padding:10px;box-sizing:border-box;background:white;border:1px solid #9aafca;border-radius:12px}.welcome-score .welcome-join small{font-size:12px}
.welcome-score .welcome-board{padding:12px;gap:8px;justify-content:center;min-width:0}.welcome-score .welcome-podium{gap:6px}.welcome-score .podium-block{height:clamp(54px,9vh,84px)}.welcome-score .rank-1 .podium-block{height:clamp(72px,12vh,110px)}.welcome-score .rank-3 .podium-block{height:clamp(48px,7vh,70px)}.welcome-score .podium-block b,.welcome-score .podium-block strong{font-size:clamp(13px,1.4vw,22px)}.welcome-score .podium-block small{font-size:10px}.welcome-score .welcome-bar{grid-template-columns:18px 54px minmax(0,1fr) minmax(38px,auto) 48px;gap:5px;font-size:clamp(11px,1vw,16px)}.welcome-score .welcome-track{height:clamp(9px,1.5vh,16px)}
@media(max-width:700px){.welcome-split{grid-template-columns:1fr}.welcome-score .welcome-join #qrcode{width:min(100%,260px)}}

/* Fullscreen welcome: fill remaining viewport below toolbar. */
body.projector-fullscreen .projector.welcome-score{height:100dvh;min-height:0;box-sizing:border-box;margin:0;overflow:hidden}
body.projector-fullscreen .welcome-score>.projector-tools{flex:0 0 auto}
body.projector-fullscreen .welcome-score>.welcome-split{flex:1 1 0;min-height:0;grid-template-rows:minmax(0,1fr)}
body.projector-fullscreen .welcome-score .welcome-head{gap:clamp(8px,2vh,22px);padding:clamp(12px,2vh,24px)}
body.projector-fullscreen .welcome-score .welcome-join #qrcode{width:min(100%,52dvh,520px);height:auto;aspect-ratio:1;padding:clamp(12px,2vh,22px)}
body.projector-fullscreen .welcome-score .welcome-board{justify-content:space-evenly;padding:clamp(12px,2vh,24px);gap:clamp(6px,1.4vh,16px)}
body.projector-fullscreen .welcome-score .podium-block{height:clamp(76px,13vh,140px);padding:5px;box-sizing:border-box}
body.projector-fullscreen .welcome-score .rank-1 .podium-block{height:clamp(94px,17vh,175px)}
body.projector-fullscreen .welcome-score .rank-3 .podium-block{height:clamp(68px,11vh,115px)}
body.projector-fullscreen .welcome-score .podium-block small{font-size:clamp(10px,1.4vh,15px);line-height:1.2}
body.projector-fullscreen .welcome-score .welcome-bars{gap:clamp(5px,1.5vh,16px)}
body.projector-fullscreen .welcome-score .welcome-track{height:clamp(10px,2vh,22px)}
@media(max-height:650px){body.projector-fullscreen .welcome-score .welcome-join #qrcode{width:min(100%,43dvh,420px)}body.projector-fullscreen .welcome-score .welcome-bars{gap:3px}body.projector-fullscreen .welcome-score .welcome-board{padding:8px;gap:4px}body.projector-fullscreen .welcome-score .podium-block b,body.projector-fullscreen .welcome-score .podium-block strong{font-size:14px}}
</style><style>.amb-panel{color:#19365d!important;background:#f3f2ee!important;text-align:center}.amb-head{display:flex;justify-content:space-between;gap:8px;font-weight:700;font-size:13px}.amb-question{background:white;border:1px solid #d6dfe9;border-radius:18px;padding:clamp(12px,3vw,30px);margin:12px 0}.amb-question h1{color:#19365d!important;font-size:clamp(22px,4vw,52px);margin:0}.amb-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.amb-choice{position:relative;display:flex;align-items:center;justify-content:center;min-height:clamp(92px,19dvh,150px);padding:25px 8px 10px!important;border:1px solid #19365d!important;border-radius:16px!important;background:white!important;color:#19365d!important;font-size:clamp(15px,4vw,22px)!important;white-space:normal;overflow-wrap:anywhere}.amb-choice small{position:absolute;top:8px;left:10px;opacity:.65}.amb-choice.chosen{background:#19365d!important;color:white!important}.amb-choice:disabled{opacity:1}.amb-results{display:grid;gap:10px;text-align:left}.amb-track{height:24px;background:#e1e6ed;border-radius:8px;overflow:hidden}.amb-track div{height:100%;background:#315b8c;animation:ambGrow .65s ease-out;transform-origin:left}.amb-count{font-weight:700}.amb-panel.projector .amb-results{font-size:clamp(16px,2.5vw,32px)}@keyframes ambGrow{from{transform:scaleX(0)}to{transform:scaleX(1)}}</style><style id="amb-projector-height-v2">
.amb-panel.projector:has(.amb-grid){box-sizing:border-box;display:flex;flex-direction:column;gap:clamp(8px,1.5vh,18px);min-height:78dvh;padding:clamp(16px,2.5vw,40px)}
.amb-panel.projector:has(.amb-grid) .amb-question{flex:0 0 auto;margin:0;padding:clamp(12px,2vh,24px)}
.amb-panel.projector .amb-grid{flex:1 1 auto;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));grid-template-rows:repeat(2,minmax(0,1fr));min-height:52dvh}
.amb-panel.projector .amb-grid .amb-choice{box-sizing:border-box;min-height:0!important;height:100%;padding:clamp(20px,3vh,36px) 18px!important;justify-content:center;align-items:center;text-align:center;line-height:1.25;border-width:2px!important;font-size:clamp(18px,2.8vw,42px)!important}
.amb-panel.projector .amb-choice small{font-size:clamp(14px,1.5vw,24px);top:12px;left:16px}
.amb-panel.projector .amb-choice strong{font-size:clamp(16px,2vw,30px)}
.amb-panel.projector .amb-count{margin:0;flex:0 0 auto}
body.projector-fullscreen .amb-panel.projector:has(.amb-grid){height:100dvh;min-height:100dvh;overflow:hidden}
body.projector-fullscreen .amb-panel.projector .amb-grid{min-height:0}
</style>
<!-- live-winner-v1 --><!-- join-guard-v1 --><style id="depth-ui">
@import url('https://fonts.googleapis.com/css2?family=Anuphan:wght@400;600;700&family=Mitr:wght@500;600&display=swap');
:root{font-family:Anuphan,system-ui,sans-serif;--ink:#14294a;--edge:#0c1c38;--gold:#c98f00;--line:#c3d1ec}
body{min-height:100dvh;background:radial-gradient(110% 55% at 0 0,#ffefb0 0,transparent 60%),radial-gradient(90% 60% at 100% 15%,#cfdfff 0,transparent 65%),#eaf0fb}
h1,h2,h3,.logo,.welcome-kicker,.mystery-title,.reveal-title{font-family:Mitr,Anuphan,sans-serif;font-weight:600}
.top .logo{background:#fff;padding:6px 14px;border-radius:14px;box-shadow:0 3px 0 var(--line),0 10px 18px -8px #1f3f6e66}
.panel:not(.projector):not(.amb-panel):not(.cat-waiting){background:linear-gradient(#fff,#f6f9ff);border:1px solid #fff;border-radius:22px;box-shadow:0 1px 3px #1f3f6e1a,0 16px 30px -14px #1f3f6e55}
button:not(.banana-cat){background:linear-gradient(#315d9b,#1d3b68);box-shadow:0 4px 0 var(--edge),0 9px 14px -6px #0c1c3888;margin-bottom:4px;transition:transform .08s,box-shadow .08s}
button:not(.banana-cat):active:not(:disabled){transform:translateY(4px);box-shadow:0 0 0 var(--edge)}
button:not(.banana-cat).secondary{background:linear-gradient(#fff,#e4ecfa);color:var(--ink);--edge:#b7c6e2}
button:not(.banana-cat).danger{background:linear-gradient(#c94a5c,#9c2c3f);--edge:#6d1b2b}
.stack>button:not(.banana-cat):not(.secondary){background:linear-gradient(#ffe27a,#ffc22b);color:var(--ink);--edge:var(--gold);font-weight:700}
button:focus-visible{outline:3px solid #ffb400;outline-offset:3px}
input,textarea,select{border:2px solid #d4dff1;box-shadow:inset 0 3px 6px #1f3f6e17}
input:focus,textarea:focus{outline:4px solid #ffc22b55;border-color:#e5a800}
.welcome-screen .welcome-kicker{color:var(--ink);font-size:clamp(28px,9vw,52px);letter-spacing:0;text-shadow:0 3px 0 #ffcb3d}
.welcome-screen h1{color:#4a5e80}
.welcome-cat{width:170px;max-width:52vw;filter:drop-shadow(0 14px 9px #7a5b0050)}
.welcome-team span{background:linear-gradient(#fff,#ebf1fc);border-color:#fff;box-shadow:0 4px 0 var(--line),0 8px 12px -6px #1f3f6e55}
.welcome-team input:checked+span{background:linear-gradient(#ffe27a,#ffc93d);border-color:#fff;box-shadow:0 1px 0 var(--gold);transform:translateY(3px)}
.cat-waiting{background:radial-gradient(65% 50% at 50% 52%,#fff 0,#fff3bc 60%,#ffd84d 100%)!important;border:3px solid #fff!important;box-shadow:0 5px 0 #d6a100,0 18px 28px -10px #7a5b0070!important}
.cat-waiting .banana-cat img{filter:drop-shadow(0 16px 10px #7a5b0060)}
body.mobile-waiting .waiting-grid{padding:0 2px 7px}
.leader-top,.score-grid>div{background:linear-gradient(#fffdf0,#ffeca0);border:0;box-shadow:0 3px 0 #ddb93f}
.waiting-member,.tile,.hypo-card{border-color:#fff;box-shadow:0 3px 0 var(--line),0 10px 16px -10px #1f3f6e77}
.story>.panel.panel:first-child{background:linear-gradient(135deg,#315d9b,#14294a);color:#fff;border:0;box-shadow:0 6px 0 var(--edge),0 18px 28px -10px #0c1c3899}
.story>.panel:first-child .stage-tag{color:#c5d5f3}
.story>.panel:first-child .pill{background:#ffc93d;color:var(--ink)}
.secret-card{background:linear-gradient(150deg,#2b5089,#0c1c38);border:2px dashed #ffcb3d;margin:8px 5px;transform:rotate(-1deg);box-shadow:0 0 0 6px #0c1c38,0 20px 28px -6px #0c1c3890}
.mission-card{background:#fff;border:0;border-left:6px solid #ffc22b;box-shadow:0 8px 18px -8px #1f3f6e66}
button.spy-choice:not(.banana-cat){background:linear-gradient(#fff,#e6eefb);color:var(--ink);--edge:var(--line)}
button.spy-choice.selected:not(.banana-cat){background:linear-gradient(#ffe27a,#ffc93d);--edge:var(--gold)}
.amb-panel{background:linear-gradient(#fbfcff,#e4ecfb)!important}
.amb-question{border:0;box-shadow:0 5px 0 var(--line),0 14px 22px -10px #1f3f6e66}
.amb-grid{gap:14px}
.amb-grid .amb-choice{background:linear-gradient(#fff,#e9f0fd)!important;border:2px solid #fff!important;box-shadow:0 6px 0 var(--line),0 14px 20px -10px #1f3f6e88!important;font-weight:600}
.amb-grid .amb-choice.chosen{background:linear-gradient(#315d9b,#14294a)!important;box-shadow:0 2px 0 var(--edge),0 0 0 4px #ffc93d!important}
.projector .mystery-title{background:linear-gradient(135deg,#315d9b,#14294a);box-shadow:0 8px 0 var(--edge),0 22px 30px -12px #0c1c3888}
.podium-block{background:linear-gradient(#eef3fc,#c5d4ef);box-shadow:0 6px 0 #93a9d0,0 16px 22px -10px #1f3f6e88;margin-bottom:8px}
.rank-1 .podium-block{background:linear-gradient(#ffe27a,#ffbd1f);color:var(--ink);box-shadow:0 6px 0 var(--gold),0 18px 26px -10px #7a5b0088}
.rank-3 .podium-block{background:linear-gradient(#f6e6d2,#dbbd9a)}
@media(prefers-reduced-motion:no-preference){.welcome-cat{animation:float 3.6s ease-in-out infinite}}
@keyframes float{50%{transform:translateY(-8px)}}
@media(max-width:650px){body.mobile-waiting .top{margin-bottom:8px}body.mobile-waiting .top .logo{padding:3px 12px}body.mobile-waiting .screen{margin:0 -9px -4px;padding:0 9px 4px}body.mobile-waiting .waiting-members{padding-bottom:4px}body.mobile-waiting .catbox .banana-cat{padding-bottom:10px}body.mobile-waiting .cat-waiting .banana-cat img{filter:drop-shadow(0 5px 4px #7a5b0045)}}
.wig .banana-cat img{animation:wig .4s ease-out}
@keyframes wig{20%{transform:scale(1.08,.88) rotate(-7deg)}50%{transform:scale(.92,1.09) rotate(8deg)}75%{transform:rotate(-4deg)}}
</style>
</head><body><div class="shell"><header class="top"><div><div class="logo">🍌 THE UNKNOWN CLIENT</div><div class="muted">Requirements Engineering · ภารกิจลูกค้าปริศนา</div></div></header><main id="app" class="screen"></main><div class="muted" style="text-align:center;padding:14px">ข้อมูลอัปเดตอัตโนมัติทุก 2 วินาที</div></div>
<script>
(function(){const modules={},cache={};
modules['./QR8bitByte']=function(module,exports,require){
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

};
modules['./QRBitBuffer']=function(module,exports,require){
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

};
modules['./QRErrorCorrectLevel']=function(module,exports,require){
module.exports = {
	L : 1,
	M : 0,
	Q : 3,
	H : 2
};


};
modules['./QRMaskPattern']=function(module,exports,require){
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

};
modules['./QRMath']=function(module,exports,require){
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

};
modules['./QRMode']=function(module,exports,require){
module.exports = {
    MODE_NUMBER :       1 << 0,
    MODE_ALPHA_NUM :    1 << 1,
    MODE_8BIT_BYTE :    1 << 2,
    MODE_KANJI :        1 << 3
};

};
modules['./QRPolynomial']=function(module,exports,require){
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

};
modules['./QRRSBlock']=function(module,exports,require){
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

};
modules['./QRUtil']=function(module,exports,require){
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

};
modules['./index']=function(module,exports,require){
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

};
function require(id){if(!cache[id]){let m={exports:{}};cache[id]=m;modules[id](m,m.exports,require);}return cache[id].exports;}
const QR=require("./index"); globalThis.WorkshopQR=function(url){let q=new QR(-1,0);q.addData(Array.from(new TextEncoder().encode(url),b=>String.fromCharCode(b)).join(""));q.make();let n=q.getModuleCount(), path="";for(let y=0;y<n;y++)for(let x=0;x<n;x++)if(q.isDark(y,x))path+=`M${x+4} ${y+4}h1v1h-1z`;return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${n+8} ${n+8}" width="100%" height="100%" shape-rendering="crispEdges" role="img" aria-label="QR Code"><rect width="100%" height="100%" fill="white"/><path d="${path}" fill="black"/></svg>`;};})();


'use strict';
const CAT='workshop.php?asset=cat',STAGES=['waiting','ambiguity','brief','cards','meeting','discussion','hypothesis','spy','reveal','summary'];
const STAGE_NAMES=['ห้องพักทีม','Ambiguity Quiz','มีใครบางคนติดต่อมา...','การ์ดลับถูกส่งแล้ว','ห้องประชุมที่ไม่มีใครไว้ใจใคร','สิบประเด็นเริ่มเชื่อมต่อกัน','มกุลของคุณคิดว่าเป็นระบบอะไร?','ใครคือสปาย?','เปิดเผยความจริง','สิ่งที่เราเรียนรู้'];
const TOPICS=['การเลือกวัน','ราคาและค่าใช้จ่าย','การชำระเงิน','การยกเลิก','จำนวนผู้ใช้บริการ','การค้นหา','การยืนยัน','สิทธิ์พนักงาน','การเปลี่ยนแปลง','ประสบการณ์ใช้งาน'];
const SCRIPT={brief:'บริษัทของเราได้รับคำขอพัฒนาระบบจากลูกค้าปริศนา แต่ไม่มีใครรู้ว่าระบบนั้นคืออะไร! ข้อมูลถูกแบ่งออกเป็น 10 ประเด็น และไม่ใช่ทุกคนที่มีหลักฐานจริง',cards:'ข้อมูลลับถูกส่งไปยังมือถือทุกคนแล้ว ห้ามโชว์การ์ดให้เพื่อนดู! บางคนได้รับข้อมูลจริง แต่บางคนเป็นสปายที่ไม่มีข้อมูลอะไรเลย',meeting:'ทุกมกุลช่วยกันรวบรวมข้อมูล ลองถามว่า สิ่งนี้ลูกค้าพูดจริง หรือเรากำลังคิดแทนลูกค้า? อย่าเพิ่งฟันธง',hypothesis:'ทุกมกุลเสนอชื่อระบบและหลักฐาน ข้อเสนอที่มีคะแนนสูงสุดตั้งแต่ 1 โหวตจะขึ้นจอทันที',discussion:'แต่ละมกุลมีข้อมูลเพียงประเด็นเดียว ให้แต่ละมกุลสกัดความต้องการเอง ข้อเสนอที่มีคะแนนสูงสุดตั้งแต่ 1 โหวตจะขึ้นจอใหญ่ทันที',revision:'เมื่อได้ฟังหลักฐานจากมกุลอื่น ยังมั่นใจในคำตอบแรกไหม? ทุกทีมสามารถแก้สมมติฐานได้อีกหนึ่งรอบ โดยบอกเหตุผลที่เปลี่ยนใจ',spy:'ก่อนเฉลยระบบ มีอีกหนึ่งเรื่องที่ต้องสะสาง! ใครในมกุลของคุณไม่มีการ์ดข้อมูลจริง? โหวตสมาชิกที่สงสัยได้หนึ่งคน',reveal:'ถึงเวลาเปิดเผยความจริง! ข้อมูลทั้งหมดชี้ไปยังระบบจองที่พักออนไลน์ แต่ก่อนหน้านี้มีหลายสมมติฐานที่สมเหตุสมผล เพราะหลักฐานยังไม่ครบ',summary:'เกมนี้คือ Requirements Elicitation: รวบรวมข้อมูลจากหลายฝ่าย แยกข้อเท็จจริงจากการคาดเดา ตรวจความกำกวม และปรับความเข้าใจตามหลักฐานใหม่'};
const app=document.getElementById('app');const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const api=async(a,b={})=>{let r=await fetch('?api='+encodeURIComponent(a),{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(b),cache:'no-store'});let v=await r.json();if(!r.ok)throw Error(v.error||'เกิดข้อผิดพลาด');return v};
let view=new URLSearchParams(location.search).get('view')||'player';if(!['player','admin','projector'].includes(view))view='player';
let joining=false;function joinKey(){let k=localStorage.getItem('mystery_join_key');if(!/^[a-f0-9]{48}$/.test(k||'')){k=Array.from(crypto.getRandomValues(new Uint8Array(24)),x=>x.toString(16).padStart(2,'0')).join('');localStorage.setItem('mystery_join_key',k);}return k;}let requirementText='';let sessionToken=localStorage.getItem('mystery_token')||'',adminPass=sessionStorage.getItem('mystery_admin')||'',state=null,lastRev=-1,busy=false,error='',joinStep=0,welcomeNick='',formTitle='',formEvidence='',lastStage='',publicUrlDraft='';
const panel=(x)=>`<section class="panel">${x}</section>`;
const AMB=[["อาจารย์บอกว่า ง่ายนิดเดียว", ["ง่ายสำหรับนิสิต", "ง่ายสำหรับอาจารย์", "ง่ายแค่นิดเดียว ที่เหลือยาก", "ง่ายตอนพูด ยากตอนทำ"]], ["งานนี้ทำแป๊บเดียวก็เสร็จ", ["แป๊บเดียวของคนสั่ง", "แป๊บเดียวของคนทำ", "แป๊บเดียวก่อนเดดไลน์", "แป๊บเดียว แต่ยังไม่ได้เริ่ม"]], ["เพื่อนบอกว่า กำลังไป", ["กำลังเดินทาง", "กำลังแต่งตัว", "กำลังลุกจากเตียง", "กำลังคิดว่าจะไปหรือไม่ไปดี"]], ["อาจารย์บอกว่า ออกตามที่สอน", ["ตามที่อยู่ในสไลด์", "ตามที่พูดในห้อง", "ตามที่เคยสอนรุ่นพี่", "ตามที่อาจารย์จำได้ว่าสอน"]], ["ลูกค้าบอกว่า ขอแบบเดิมแต่ใหม่กว่าเดิม", ["หน้าตาเดิม ฟังก์ชันใหม่", "หน้าตาใหม่ ฟังก์ชันเดิม", "ใหม่ทั้งหมด แต่งบเท่าเดิม", "ยังไม่รู้ แต่อยากให้ทำก่อน"]], ["ลูกค้าบอกว่า ขอแก้นิดเดียว", ["แก้ตัวหนังสือนิดเดียว", "แก้หน้าจอนิดเดียว", "แก้ทุกหน้าหน้าละนิดเดียว", "เหลือของเดิมนิดเดียว"]], ["ลูกค้าบอกว่า เอาที่ดูแพง แต่ไม่แพง", ["หน้าตาดูหรู", "ค่าพัฒนาถูก", "ค่าใช้งานถูก", "แพงที่คนทำ แต่ถูกที่คนจ้าง"]],["พี่โอ๊ตบอกว่า “อยากให้ทุกคนไปวัด”", ["ไปงานวัดได้ท้ายไอเอฟ", "ไปปาโป่ง โยนบอล ลุ้นของรางวัล", "ไปฟังดนตรีสด ถ่ายรูปกับเพื่อน", "ไปเจอกันวันพฤหัสบดีที่ 17 ธันวาคมนี้"]],];
function ambiguity(s,mode,full=''){let a=s.amb||{q:0,count:0},q=AMB[a.q],total=s.teams.reduce((n,t)=>n+t.count,0),end=!q;let head=`<div class="amb-head"><span>THE UNKNOWN CLIENT · AMBIGUITY QUIZ</span><span>${Math.min(a.q+1,8)}/8</span></div>`;let question=end?`<h1>เรียนห้องเดียวกันยังเข้าใจไม่เหมือนกัน</h1><h2>แล้วจะมั่นใจได้ยังไงว่าเราเข้าใจลูกค้าถูก?</h2>`:`<h1>${esc(q[0])}</h1>`;let blocks=!end&&mode==='player'?`<div class="amb-grid">${q[1].map((x,i)=>`<button class="amb-choice ${a.mine===i?'chosen':''}" data-amb="${i}" ${a.show?'disabled':''}><small>0${i+1}</small><span>${esc(x)}</span></button>`).join('')}</div><p>${a.show?'ปิดรับคำตอบแล้ว':a.mine!=null?'บันทึกคำตอบแล้ว · เปลี่ยนใจได้':'เลือกตามประสบการณ์ชีวิต'}</p>`:'';if(!end&&mode==='projector')blocks=`<div class="amb-grid" style="gap:clamp(10px,2vh,24px)">${q[1].map((x,i)=>{let n=a.counts?.[i]||0,p=a.count?Math.round(n/a.count*100):0;return `<div class="amb-choice" style="flex-direction:column;gap:8px;min-height:clamp(80px,20dvh,210px);font-size:clamp(18px,3vw,42px)!important"><small>${'ABCD'[i]}</small><span>${esc(x)}</span>${a.show?`<strong>${n} คน · ${p}%</strong><div class="amb-track" style="width:90%"><div style="width:${p}%"></div></div>`:''}</div>`}).join('')}</div>`;let results=!end&&(mode==='admin')?`<div class="amb-results">${q[1].map((x,i)=>{let n=a.counts?.[i]||0;return `<div><strong>${esc(x)} · ${n} คน</strong><div class="amb-track"><div style="width:${a.count?n/a.count*100:0}%"></div></div></div>`}).join('')}</div>`:'';let controls=mode==='admin'?`<div class="mystery-actions"><button data-admin="amb_prev" ${a.q===0?'disabled':''}>ย้อนข้อ</button><button data-admin="${a.show?'amb_open':'amb_show'}" ${end?'disabled':''}>${a.show?'เปิดรับคำตอบใหม่':'เปิดผล / ปิดรับคำตอบ'}</button><button data-admin="amb_next" ${end?'disabled':''}>ข้อถัดไป</button><button data-admin="next">เข้าสู่ THE UNKNOWN CLIENT →</button><button data-admin="previous">กลับห้องพัก</button><button id="logout" class="secondary">ออกจากระบบ</button></div>`:'';return `<section class="panel amb-panel ${mode==='projector'?'projector':''}">${full}${head}<div class="amb-question">${question}</div>${blocks}${!end?`<p class="amb-count">ตอบแล้ว ${a.count}/${total} คน</p>`:''}${mode!=='player'?results:''}${controls}</section>`;}
function phaseLabel(s){return STAGE_NAMES[STAGES.indexOf(s)]||s}
function waiting(s){let me=s.me,team=s.teams[me.team];return `<div class="waiting-grid"><section class="panel leaderboard-panel"><h2>🏆 Leaderboard <span class="pill">TOP 3</span></h2>${[...s.teams].sort((a,b)=>b.score-a.score||a.team-b.team).map((t,i)=>`<div class="leader-row ${i<3?'leader-top':''}"><span>${i===0?'🥇':i===1?'🥈':i===2?'🥉':i+1}</span><strong>มกุล ${t.team}</strong><b>${Number(t.score||0).toLocaleString()}</b></div>`).join('')}</section><section class="panel waiting-team"><small>YOUR TEAM</small><h2>มกุล ${me.team}</h2><div class="score-grid"><div><small>คะแนนของคุณ</small><strong>${Number(s.myScore||0).toLocaleString()}</strong></div><div><small>คะแนนรวมทีม</small><strong>${Number(team.score||0).toLocaleString()}</strong></div></div><h3>สมาชิกในทีม (${team.count}/${team.capacity})</h3><div class="waiting-members">${team.members.map(p=>`<div class="waiting-member"><span>🍌</span><small>${esc(p.name)}${p.id===me.id?' · คุณ':''}</small></div>`).join('')}</div></section><section class="panel cat-waiting"><small>WARM-UP GAME</small><h2>กดแมวกล้วย!</h2><div class="catbox"><small>BANANA CAT · TAP!</small><button id="cat" type="button" class="banana-cat" aria-label="จิ้มแมวกล้วย"><img src="${CAT}" alt="แมวกล้วย PNG" draggable="false"></button><span id="pop" class="pop" aria-hidden="true"></span></div><p class="muted">จิ้มแมว +1 คะแนน · รอ Admin เริ่มกิจกรรม</p></section></div>`;}
function player(){if(!state?.me){if(joinStep===0)return `<section class="welcome-screen"><div class="welcome-kicker">WELCOME!</div><h1>พร้อมรับภารกิจหรือยัง?</h1><section class="panel welcome-card"><img class="welcome-cat" src="${CAT}" alt="แมวกล้วย"><h2>LET’S GO!</h2><form id="welcome-next" class="stack"><input name="name" maxlength="24" required autocomplete="nickname" placeholder="ชื่อเล่น" value="${esc(welcomeNick)}"><button type="submit">เข้าสู่ Workshop →</button></form></section></section>`;return `<section class="welcome-screen"><div class="welcome-kicker">เลือกมกุลของคุณ</div><h1>SELECT YOUR TEAM</h1><section class="panel welcome-card"><form id="join" class="stack"><div class="welcome-teams">${(state?.teams||Array.from({length:10},(_,i)=>({team:i,count:0,capacity:9}))).map(t=>`<label class="welcome-team"><input type="radio" name="team" value="${t.team}" ${t.count>=t.capacity?'disabled':''} required><span>🍌 มกุล ${t.team}<small>${t.count}/${t.capacity} คน</small></span></label>`).join('')}</div><button type="submit">เข้าร่วมมกุล →</button><button type="button" class="secondary" id="welcome-back">← ย้อนกลับ</button></form></section></section>`;}
 const s=state,me=s.me,team=s.teams[me.team],stage=s.stage,h=s.hypothesis||{},assignment=s.assignment;
 if(stage==='waiting')return waiting(s);
 if(stage==='ambiguity')return ambiguity(s,'player');
 let intro=panel(`<div class="mystery-head"><span class="pill">มกุล ${me.team} · ${esc(me.name)}</span><span class="stage-tag">${esc(phaseLabel(stage))}</span></div><h1>${esc(phaseLabel(stage))}</h1><p>${esc(SCRIPT[stage]||'')}</p>`);
 if(stage==='brief')return `<div class="story">${intro}${panel('<h2>📩 INCOMING REQUEST</h2><p>หนึ่งลูกค้า · สิบมกุล · สิบปริศนา · สปายแฝงตัวอยู่</p><p class="muted">รอผู้ดำเนินกิจกรรมแจกการ์ดลับ</p>')}</div>`;
 if(stage==='cards'||stage==='meeting')return `<div class="story">${intro}${panel(`<h2>🔐 การ์ดลับของคุณ</h2><div class="secret-card"><small>CONFIDENTIAL · ห้ามเปิดให้เพื่อนดู</small><h2>${assignment?.spy?'🕵️ คุณคือ SPY':'📩 หลักฐานจากลูกค้า'}</h2><p>${assignment?.spy?'คุณไม่มีข้อมูลจริง! ฟังเพื่อนให้ดี และร่วมสนทนาให้กลมกลืน อย่าเปิดเผยตัวตน':esc(assignment?.clue||'กำลังรอแจกการ์ด')}</p></div><div class="hint" style="margin-top:14px">${stage==='meeting'?'เล่าข้อมูลให้เพื่อนฟังโดยไม่โชว์การ์ด แล้วช่วยกันสกัดความต้องการ':'อ่านการ์ดของตัวเอง รอเปิดช่วงประชุมมกุล'}</div>`)}${panel(`<h3>สมาชิกมกุล ${me.team}</h3><div class="row">${team.members.map(p=>`<span class="pill">${esc(p.name)}</span>`).join('')}</div>`)}</div>`;
 if(stage==='hypothesis')return `<div class="story">${intro}${panel(`<h2>💡 เสนอสมมติฐานของมกุล</h2><form id="proposal" class="stack"><label>คิดว่าเป็นระบบอะไร?<input name="title" maxlength="100" required value="${esc(formTitle)}"></label><label>หลักฐาน<textarea name="evidence" maxlength="300">${esc(formEvidence)}</textarea></label><button>เสนอให้มกุลพิจารณา</button></form>`)}${panel(privateBoard(h.privateRevision,me,team,false,h.published))}</div>`;

 if(stage==='discussion'){let r=s.requirement||{},d=r.draft,n=Object.keys(r.approvals||{}).length,need=Math.floor(team.count/2)+1;return `<div class="story">${intro}${panel(`<h2>สกัดความต้องการของมกุล</h2><p>จากการ์ดของทุกคน ลูกค้าต้องการอะไร? ยังไม่ต้องทายชื่อระบบ</p><div class="mission-card"><small>การ์ดส่วนตัว · ห้ามโชว์เพื่อน</small><p>${assignment?.spy?'คุณคือ SPY':esc(assignment?.clue||'')}</p></div><form id="requirement-form" class="stack"><textarea name="text" required maxlength="300" placeholder="ลูกค้าต้องการ...">${esc(requirementText)}</textarea><button>เสนอข้อสรุปให้มกุล</button></form>`)}${panel(privateBoard(r.privateRequirements,me,team,true,r.published))}${panel(requirementCards(s))}</div>`;}

 if(stage==='spy')return `<div class="story">${intro}${panel(`<h2>🕵️ WHO IS THE SPY?</h2><p>โหวตสมาชิกที่คิดว่าไม่ได้รับข้อมูลจริง เลือกได้ 1 คน และเปลี่ยนได้จนกว่าจะปิดโหวต</p><div class="spy-members">${team.members.map(p=>`<button class="spy-choice ${s.spyVote===p.id?'selected':''}" data-spy="${esc(p.id)}" ${p.id===me.id?'disabled':''}>${s.spyVote===p.id?'✓ ':''}${esc(p.name)}${p.id===me.id?' · คุณ':''}<br>🍌 ${s.spyCounts?.[p.id]||0}</button>`).join('')}</div><p class="muted">${s.spyVote?'บันทึกคะแนนโหวตแล้ว · เปลี่ยนได้':'ยังไม่ได้ลงคะแนน'}</p>`)}</div>`;
 if(stage==='reveal'||stage==='summary'){let spies=(s.spyRevealed||[]).filter(p=>p.team===me.team);return `<div class="story">${intro}${panel(`<h2>🔎 เฉลย</h2><div class="reveal-title" style="font-size:28px">ระบบจองที่พักออนไลน์</div><h3>สปายมกุล ${me.team}</h3><p>${spies.map(p=>esc(p.name)).join(', ')||'ไม่มีสปายในมกุลนี้'}</p>`)}${stage==='summary'?panel('<h2>💡 บทเรียน</h2><p>Requirement ต้องมีหลักฐานรองรับ ไม่ใช่เดาจากความคุ้นเคย และเมื่อมีข้อมูลใหม่ เราควรพร้อมปรับความเข้าใจ</p>'):''}</div>`;}
 return intro;
}
function privateBoard(items,me,team,req,published){let need=Math.floor(team.count/2)+1;return `<h2>ข้อเสนอของสมาชิก</h2>${Object.values(items||{}).map(d=>`<div class="mission-card" style="margin-bottom:12px"><h3>${esc(req?d.text:d.title)}</h3>${req?'':`<p>${esc(d.evidence)}</p>`}<small>เสนอโดย ${esc(d.by)}</small><p>เห็นด้วย ${Object.keys(d.votes||{}).length} โหวต</p><button data-private-vote="${esc(d.id)}" data-kind="${req?'requirement_approve':'approve'}" ${d.votes?.[me.id]?'disabled':''}>${d.votes?.[me.id]?'✓ คุณโหวตแล้ว':'เห็นด้วย'}</button></div>`).join('')||'<p>รอสมาชิกเสนอข้อสรุป</p>'}${published?`<p>ส่งขึ้นจอแล้ว: ${esc(req?published.text:published.title)}</p>`:''}`;}
function requirementCards(s){return `<div class="discussion-list">${s.teams.map(t=>`<div class="tile"><strong>มกุล ${t.team}</strong><p style="white-space:pre-wrap;overflow-wrap:anywhere">${t.requirement?esc(t.requirement.text):'กำลังรวบรวมข้อมูล...'}${t.requirement?.voteCount?`<br><small>🍌 ${t.requirement.voteCount} โหวต</small>`:''}</p></div>`).join('')}</div>`;}
function hypoCards(s){return `<div class="hypo-grid">${s.teams.map(t=>{let h=t.published;return `<div class="hypo-card ${h?'sent':''}"><div class="row" style="justify-content:space-between"><b>มกุล ${t.team}</b><span>${h?'✓':'⏳'}</span></div><h3>${h?esc(h.title):'กำลังสืบสวน...'}</h3>${h?.evidence?`<p>${esc(h.evidence)}</p>`:''}${h?.voteCount?`<small>🍌 ${h.voteCount} โหวต</small>`:''}</div>`}).join('')}</div>`;}
function projector(){if(!adminPass)return login('Projector');if(!state)return '';let s=state,stage=s.stage;let full=`<div class="projector-tools fullscreen-keep"><span class="pill">${esc(phaseLabel(stage))}</span><button id="fullscreen" class="projector-fullscreen-btn">${document.fullscreenElement?'⤢ ออกจากเต็มหน้าจอ':'⛶ เต็มหน้าจอ'}</button></div>`;
 if(stage==='waiting'){let url=s.publicUrl||location.origin+location.pathname;let ranked=[...s.teams].sort((a,b)=>b.score-a.score||a.team-b.team),max=Math.max(1,...ranked.map(t=>t.score));return `<section class="projector panel welcome-score">${full}<div class="welcome-split"><div class="welcome-head"><div><div class="welcome-kicker">REQUIREMENTS ENGINEERING</div><h1>THE UNKNOWN CLIENT</h1><p>กดแมวกล้วยระหว่างรอเริ่มกิจกรรม · สมาชิก ${s.teams.reduce((n,t)=>n+t.count,0)} คน</p></div><div class="welcome-join"><div id="qrcode" data-url="${esc(url)}"></div><div>SCAN TO JOIN<small>${url.includes('localhost')||url.includes('127.0.0.1')?'ตั้งลิงก์มือถือใน Admin ก่อนฉาย':esc(url)}</small></div></div></div><div class="welcome-board"><h2>🏆 LEADERBOARD <small>LIVE SCORE</small></h2><div class="welcome-podium">${[1,0,2].map(i=>{let t=ranked[i];return t?`<div class="podium-slot rank-${i+1}"><strong>มกุล ${t.team}</strong><div class="podium-block"><b>${['🥇','🥈','🥉'][i]} ${i+1}</b><strong>${Number(t.score).toLocaleString()}</strong><small>สมาชิก ${t.count}/${t.capacity}</small></div></div>`:''}).join('')}</div><div class="welcome-bars">${ranked.slice(3).map((t,i)=>`<div class="welcome-bar"><b>${i+4}</b><strong>มกุล ${t.team}</strong><div class="welcome-track"><div style="width:${Math.max(0,Number(t.score)/max*100)}%"></div></div><b>${Number(t.score).toLocaleString()}</b><small>${t.count}/${t.capacity} คน</small></div>`).join('')}</div></div></div></section>`;}
 if(stage==='brief')return `<section class="projector panel">${full}<div class="mystery-title">INCOMING REQUEST</div><p class="storyline">มีคำขอพัฒนาระบบเข้ามา... แต่ไม่มีใครรู้ว่าลูกค้าต้องการระบบอะไร</p><h2>หนึ่งลูกค้า · สิบมกุล · สิบปริศนา · สปายที่แฝงตัวอยู่</h2></section>`;
 if(stage==='cards'||stage==='meeting')return `<section class="projector panel">${full}<div class="mystery-title">${stage==='cards'?'SECRET CARDS':'THE INVESTIGATION'}</div><p class="storyline">${esc(SCRIPT[stage])}</p><div class="grid">${s.teams.map(t=>`<div class="tile" style="color:#19365d"><b>มกุล ${t.team}</b><p>${t.count} สมาชิก · 1 ประเด็นลับ</p></div>`).join('')}</div></section>`;
 if(stage==='ambiguity')return ambiguity(s,'projector',full);
 if(stage==='hypothesis'||stage==='revision')return `<section class="projector panel">${full}<div class="mystery-title">WHAT DOES THE CLIENT WANT?</div><p class="storyline">${stage==='revision'?'หลักฐานใหม่ทำให้มกุลไหนเปลี่ยนใจ?':'แต่ละมกุลคิดว่าลูกค้าต้องการระบบอะไร? ข้อเสนอที่มีคะแนนสูงสุดจะปรากฏทันทีตั้งแต่ 1 โหวต'}</p>${hypoCards(s)}</section>`;
 if(stage==='discussion')return `<section class="projector panel">${full}<div class="mystery-title">10 PIECES OF THE PUZZLE</div><p class="storyline">สิบมกุล สิบประเด็น · ส่งแล้ว ${s.teams.filter(t=>t.requirement).length}/10 มกุล</p>${requirementCards(s)}</section>`;
 if(stage==='spy')return `<section class="projector panel">${full}<div class="mystery-title">WHO IS THE SPY?</div><p class="storyline">ใครกันที่ไม่มีข้อมูลจริง? ทุกคนโหวตได้ 1 คน</p><h2>กำลังโหวต... อย่าเพิ่งเปิดเผยตัวตน</h2>${hypoCards(s)}</section>`;
 if(stage==='reveal'||stage==='summary')return `<section class="projector panel">${full}<div class="mystery-title">${stage==='reveal'?'FINAL REVEAL':'WHAT DID WE LEARN?'}</div><div class="reveal-title">ระบบจองที่พักออนไลน์</div><p class="storyline">${esc(SCRIPT[stage])}</p>${stage==='reveal'?`<div class="grid">${Array.from({length:10},(_,i)=>`<div class="tile" style="color:#19365d"><b>มกุล ${i}</b><p>สปาย: ${(s.spyRevealed||[]).filter(p=>p.team===i).map(p=>esc(p.name)).join(', ')||'—'}</p></div>`).join('')}</div>`:'<h2>รวบรวมหลักฐาน → ตรวจสอบความกำกวม → ตั้งสมมติฐาน → ปรับตามข้อมูลใหม่</h2>'}</section>`;return '';
}
function login(name){return panel(`<h1>🔒 ${name}</h1><p class="muted">สำหรับผู้ดูแลเท่านั้น</p><form id="admin-login" class="stack"><input type="password" name="password" placeholder="รหัสผ่านผู้ดูแล" required><button>เข้าสู่ระบบ</button></form>`);}
function admin(){if(!adminPass)return login('Admin Control Room');if(!state)return '';let s=state,stage=s.stage,i=STAGES.indexOf(stage);if(stage==='ambiguity')return ambiguity(s,'admin');return `<section class="panel"><div class="mystery-head"><div><span class="pill">ADMIN · ${i}/${STAGES.length-1}</span><h1>🎛️ ${esc(phaseLabel(stage))}</h1></div><button id="logout" class="secondary">ออกจากระบบ</button></div><p>${esc(SCRIPT[stage]||'รอผู้เข้าร่วมเข้ามกุล')}</p><div class="mystery-actions"><button data-admin="previous" ${i===0?'disabled':''}>← ย้อนฉาก</button><button data-admin="next" ${i===STAGES.length-1?'disabled':''}>${i===0?'▶ เริ่มเล่าเรื่อง':`ฉากถัดไป: ${esc(STAGE_NAMES[i+1]||'')} →`}</button></div><p class="muted">เปลี่ยนฉากแล้วมือถือและ Projector จะอัปเดตอัตโนมัติ</p></section><div class="admin-layout"><section class="panel"><h2>🎙️ บทพากย์ฉากนี้</h2><p>${esc(SCRIPT[stage]||'ให้ทุกคนเลือกมกุลและกดแมวกล้วยรอ')}</p>${stage==='discussion'?requirementCards(s):''}${stage==='waiting'?`<h3>ตั้งค่าก่อนเริ่ม</h3><form id="set-spies" class="row"><label>สปายต่อมกุล <select name="count"><option value="1" ${s.spiesPerTeam===1?'selected':''}>1 คน</option><option value="2" ${s.spiesPerTeam===2?'selected':''}>2 คน</option></select></label><button>บันทึก</button></form><p class="muted">ระบบจะสุ่มสปายเมื่อเข้าสู่ฉากแจกการ์ด</p>`:''}</section><section class="panel"><h2>📱 ลิงก์ QR บนหน้า Welcome ของ Projector</h2><form id="set-url" class="stack"><input type="url" name="url" placeholder="https://.../workshop.php" value="${esc(s.publicUrl||'')}"><button>บันทึกลิงก์ผู้เข้าร่วม</button></form><p class="qr-note">ต้องเป็น URL ที่มือถือเปิดได้จริง ไม่ใช่ localhost บนโน้ตบุ๊ก</p><h3>สถานะสมาชิก</h3><div class="grid">${s.teams.map(t=>`<div class="tile"><strong>มกุล ${t.team}</strong>${t.count}/${t.capacity} คน</div>`).join('')}</div></section></div><section class="panel"><h2>📡 สมมติฐานแบบเรียลไทม์</h2>${hypoCards(s)}</section><section class="panel"><h3>เริ่มกิจกรรมใหม่</h3><p class="muted">ลบข้อมูลเฉพาะเกมลูกค้าปริศนานี้ ไม่กระทบ JSON Workshop เดิม</p><button class="danger" id="reset">ล้างข้อมูลเกมนี้ทั้งหมด</button></section>`;}
function render(){document.body.classList.toggle('mobile-waiting',view==='player'&&!!state?.me&&state.stage==='waiting');app.innerHTML=(view==='player'?player():view==='projector'?projector():admin())+(error?`<div class="notice" role="alert">${esc(error)}</div>`:'');if(view==='projector'&&state?.stage==='waiting'&&adminPass)drawQR();}
function drawQR(){let el=document.getElementById("qrcode");if(!el)return;try{el.innerHTML=WorkshopQR(el.dataset.url);}catch(e){el.textContent="ไม่สามารถสร้าง QR ได้ กรุณาตรวจสอบ URL";console.error(e);}}
async function refresh(force=false){if(busy||joining)return;busy=true;try{let s=await api('state',{token:sessionToken,...(view!=='player'&&adminPass?{password:adminPass}:{})});if(joining)return;if(force||s.revision!==lastRev||!!s.me!==!!state?.me){let focus=document.activeElement,typing=focus&&(focus.tagName==='INPUT'||focus.tagName==='TEXTAREA')&&focus.closest('#proposal,#requirement-form');if(typing&&!force){busy=false;return;}if(state?.stage!==s.stage){formTitle='';formEvidence='';requirementText='';}state=s;lastRev=s.revision;error='';render();}}catch(e){error=e.message;if(force)render();}finally{busy=false;}}
async function act(fn){try{error='';await fn();await refresh(true);}catch(e){error=e.message;render();}}
document.addEventListener('fullscreenchange',()=>{document.body.classList.toggle('projector-fullscreen',!!document.fullscreenElement&&view==='projector');render();});
document.addEventListener('input',e=>{if(e.target.closest('#requirement-form'))requirementText=e.target.value;if(state?.stage==='hypothesis'&&e.target.closest('#proposal')){if(e.target.name==='title')formTitle=e.target.value;if(e.target.name==='evidence')formEvidence=e.target.value;}});
document.addEventListener('click',e=>{let ab=e.target.closest('[data-amb]');if(ab){if(!ab.disabled)act(()=>api('amb_vote',{token:sessionToken,q:state.amb.q,choice:Number(ab.dataset.amb)}));return;}let pv=e.target.closest('[data-private-vote]');if(pv){act(()=>api(pv.dataset.kind,{token:sessionToken,draftId:pv.dataset.privateVote}));return;}if(e.target.closest('#fullscreen')){(async()=>{try{if(document.fullscreenElement)await document.exitFullscreen();else await document.documentElement.requestFullscreen();}catch(err){error=err.message;render();}})();return;}if(e.target.closest('#welcome-back')){joinStep=0;render();return;}let a=e.target.closest('[data-admin]');if(a){act(()=>api('admin',{password:adminPass,command:a.dataset.admin}));return;}if(e.target.closest('#requirement-approve')){act(()=>api('requirement_approve',{token:sessionToken,draftId:e.target.closest('#requirement-approve').dataset.draft}));return;}if(e.target.closest('#approve')){act(()=>api('approve',{token:sessionToken}));return;}let spy=e.target.closest('[data-spy]');if(spy){if(spy.disabled)return;let rect=spy.getBoundingClientRect();act(async()=>{await api('spyvote',{token:sessionToken,target:spy.dataset.spy});let b=document.createElement('span');b.textContent='🍌';b.style.cssText=`position:fixed;left:${rect.left+rect.width/2}px;top:${rect.top+rect.height/2}px;font-size:36px;z-index:9999;pointer-events:none`;document.body.append(b);b.animate([{transform:'translate(-50%,-100px) scale(.5)',opacity:0},{transform:'translate(-50%,-50%) scale(1.3)',opacity:1},{transform:'translate(-50%,-50%) scale(.8)',opacity:0}],{duration:850}).onfinish=()=>b.remove();});return;}if(e.target.closest('#cat')){let c=document.getElementById('cat');c.classList.remove('banana-pop');void c.offsetWidth;c.classList.add('banana-pop');let p=document.getElementById('pop');if(p){p.textContent='+1 🍌';p.classList.remove('show');void p.offsetWidth;p.classList.add('show');}api('tap',{token:sessionToken}).then(()=>refresh(true)).catch(()=>{});return;}if(e.target.closest('#logout')){adminPass='';sessionStorage.removeItem('mystery_admin');render();return;}if(e.target.closest('#reset')){if(confirm('ลบสมาชิก คะแนน และคำตอบของเกมลูกค้าปริศนาทั้งหมดจริงหรือไม่?'))act(()=>api('admin',{password:adminPass,command:'reset',confirm:'RESET_ALL'}));}});
document.addEventListener('submit',e=>{if(e.target.id==='welcome-next'){e.preventDefault();welcomeNick=String(new FormData(e.target).get('name')||'').trim();if(welcomeNick){joinStep=1;render();}}else if(e.target.id==='join'){e.preventDefault();if(joining)return;let f=new FormData(e.target);joining=true;let btn=e.target.querySelector('button[type=submit],button:not([type])');if(btn)btn.disabled=true;(async()=>{try{let r=await api('join',{name:welcomeNick,team:Number(f.get('team')),token:sessionToken,joinKey:joinKey()});sessionToken=r.token;localStorage.setItem('mystery_token',sessionToken);state=r.state;lastRev=state.revision;error='';}catch(e){error=e.message;}finally{joining=false;render();}})();}else if(e.target.id==='requirement-form'){e.preventDefault();let text=String(new FormData(e.target).get('text')||'').trim();act(async()=>{await api('requirement_propose',{token:sessionToken,text});requirementText='';});}else if(e.target.id==='proposal'){e.preventDefault();let f=new FormData(e.target);formTitle=String(f.get('title')||'').trim();formEvidence=String(f.get('evidence')||'').trim();act(async()=>{await api('propose',{token:sessionToken,title:formTitle,evidence:formEvidence});if(state?.stage==='hypothesis'){formTitle='';formEvidence='';}});}else if(e.target.id==='admin-login'){e.preventDefault();adminPass=String(new FormData(e.target).get('password')||'');sessionStorage.setItem('mystery_admin',adminPass);lastRev=-1;refresh(true);}else if(e.target.id==='set-spies'){e.preventDefault();act(()=>api('admin',{password:adminPass,command:'set_spies',count:Number(new FormData(e.target).get('count'))}));}else if(e.target.id==='set-url'){e.preventDefault();act(()=>api('admin',{password:adminPass,command:'set_url',url:String(new FormData(e.target).get('url')||'').trim()}));}});
render();refresh(true);setInterval(()=>{if(document.visibilityState==='visible')refresh();},2000);
</script><script id="tap-fx">(()=>{let ac,last=-1,timer;function tone(type,f,dur,vol,vib){const t=ac.currentTime,o=ac.createOscillator(),g=ac.createGain();o.type=type;o.frequency.setValueAtTime(f[0],t);f.slice(1).forEach((v,i)=>o.frequency.exponentialRampToValueAtTime(v,t+dur*(i+1)/(f.length-1)));if(vib){const l=ac.createOscillator(),d=ac.createGain();l.frequency.value=vib;d.gain.value=f[0]*.25;l.connect(d);d.connect(o.frequency);l.start(t);l.stop(t+dur);}g.gain.setValueAtTime(vol,t);g.gain.exponentialRampToValueAtTime(.001,t+dur);o.connect(g);g.connect(ac.destination);o.start(t);o.stop(t+dur);}const SOUNDS=[['sine',[180,620,140],.38,.4,18],['square',[900,1700,700,1500],.22,.1,0],['triangle',[260,1500],.3,.35,0],['sawtooth',[120,70,100,50],.32,.25,34],['sawtooth',[520,900,430],.42,.12,7]];document.addEventListener('click',e=>{const cat=e.target.closest('#cat');if(!cat)return;try{const AC=window.AudioContext||window.webkitAudioContext;ac=ac||new AC();ac.resume();let n=Math.floor(Math.random()*(SOUNDS.length-1));if(n>=last)n++;last=n;tone(...SOUNDS[n]);}catch(err){console.warn(err);}const r=cat.getBoundingClientRect(),x=e.clientX||r.left+r.width/2,y=e.clientY||r.top+r.height/2;for(let i=0;i<7;i++){const s=document.createElement('span');s.className='fx-banana';s.textContent='🍌';s.style.cssText=`position:fixed;left:${x}px;top:${y}px;z-index:9999;pointer-events:none;font-size:${26+Math.random()*26}px`;document.body.append(s);const dx=(Math.random()-.5)*240,dy=-(150+Math.random()*240),rot=(Math.random()-.5)*260,at=(k,sc)=>`translate(calc(-50% + ${dx*k}px),calc(-50% + ${dy*k}px)) rotate(${rot*k}deg) scale(${sc})`;s.animate([{transform:at(0,.4),opacity:1},{transform:at(.7,1.2),opacity:1,offset:.6},{transform:at(1,1),opacity:0}],{duration:850+Math.random()*500,easing:'ease-out'}).onfinish=()=>s.remove();}document.body.classList.remove('wig');void document.body.offsetWidth;document.body.classList.add('wig');clearTimeout(timer);timer=setTimeout(()=>document.body.classList.remove('wig'),450);},true);})();</script></body></html>
