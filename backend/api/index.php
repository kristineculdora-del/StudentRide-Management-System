<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
$method = $_SERVER['REQUEST_METHOD'];
$path = trim((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$pos = strpos($path, 'api/');
$route = $pos === false ? '' : substr($path, $pos + 4);
$parts = array_values(array_filter(explode('/', $route), 'strlen'));
$resource = $parts[0] ?? '';
$id = isset($parts[1]) && ctype_digit($parts[1]) ? (int)$parts[1] : null;
$input = body();
$studentApproved = static function () use ($pdo): bool {
    if (empty($_SESSION['student_account_id'])) return false;
    $q = $pdo->prepare("SELECT COUNT(*) FROM student_accounts a JOIN registrations r ON r.student_id=a.student_id WHERE a.id=? AND r.status='approved' AND a.student_id IS NOT NULL");
    $q->execute([$_SESSION['student_account_id']]);
    return (int)$q->fetchColumn() > 0;
};

// Public student registration form. This route intentionally does not require an admin session.
// Saved separately so registration still works if the sex column has not been added yet.
function saveSex($pdo,$table,$id,$sex){if(!$id||!in_array($sex,['Female','Male'],true))return;try{$pdo->prepare("UPDATE `$table` SET sex=? WHERE id=?")->execute([$sex,$id]);}catch(PDOException $e){error_log($e->getMessage());}}
if ($resource === 'public' && ($parts[1] ?? '') === 'registrations' && $method === 'POST') {
    $required = ['student_name','parent_name','parent_phone','parent_email','school_year','route_name','pickup_address'];
    foreach ($required as $field) if (trim((string)($input[$field] ?? '')) === '') respond(['error' => "Please provide {$field}."], 422);
    if(!filter_var((string)$input['parent_email'],FILTER_VALIDATE_EMAIL))respond(['error'=>'Please provide a valid guardian email address.'],422);
    if(empty($_SESSION['student_account_id'])) respond(['error'=>'Please log in to your student account before submitting a ride registration.'],401);
    $controlQ=$pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key='registration_control'");
    $controlQ->execute();$control=json_decode((string)($controlQ->fetchColumn()?:'{}'),true)?:[];
    if(array_key_exists('is_open',$control) && !$control['is_open'])respond(['error'=>'Registration is currently closed by the administrator.'],403);
    $maxPassengers=max(1,(int)($control['max_passengers']??20));
    $occupied=(int)$pdo->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn()+(int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='pending'")->fetchColumn();
    if($occupied >= $maxPassengers)respond(['error'=>'The passenger limit has been reached. Registration is full.'],403);
    $email=(string)($_SESSION['student_email']??'');
    $existing=$pdo->prepare('SELECT id,status FROM registrations WHERE LOWER(account_email)=LOWER(?) ORDER BY id DESC LIMIT 1');$existing->execute([$email]);$prior=$existing->fetch();if($prior)respond(['error'=>'Your account already has a registration. Please review your existing registration details.','registration_id'=>(int)$prior['id'],'status'=>$prior['status']],409);
    $q = $pdo->prepare("INSERT INTO registrations(student_name,student_no,grade_level,section,school_year,parent_email,route_name,preferred_trip,registration_month,parent_name,parent_phone,pickup_address,monthly_fare,status,account_email) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?, 'pending',?)");
    $q->execute([trim($input['student_name']),trim((string)($input['student_no'] ?? '')),trim((string)($input['grade_level'] ?? '')),trim((string)($input['section'] ?? '')),trim((string)($input['school_year'] ?? '')),trim((string)($input['parent_email'] ?? '')),trim((string)($input['route_name'] ?? '')),trim((string)($input['preferred_trip'] ?? '')),trim((string)($input['registration_month'] ?? '')),trim($input['parent_name']),trim($input['parent_phone']),trim($input['pickup_address']),max(0,(float)($input['monthly_fare'] ?? 1100)),$email]);
    $newId=(int)$pdo->lastInsertId();saveSex($pdo,'registrations',$newId,$input['sex']??null);
    respond(['ok'=>true,'id'=>$newId,'message'=>'Registration submitted successfully.'],201);
}

// Student-facing public announcement feed. Archived/draft notices are excluded.
if ($resource === 'public' && ($parts[1] ?? '') === 'announcements' && $method === 'GET') {
    if (!$studentApproved()) respond(['data'=>[]]);
    if(!empty($_SESSION['student_account_id'])){$q=$pdo->prepare("SELECT a.id,a.title,a.body,a.category,a.created_at FROM announcements a WHERE a.status='published' AND (a.publish_at IS NULL OR a.publish_at<=NOW()) AND NOT EXISTS(SELECT 1 FROM student_notification_dismissals d WHERE d.student_account_id=? AND d.announcement_id=a.id) ORDER BY a.created_at DESC LIMIT 100");$q->execute([$_SESSION['student_account_id']]);$rows=$q->fetchAll();}
    else {$rows=$pdo->query("SELECT id,title,body,category,created_at FROM announcements WHERE status='published' AND (publish_at IS NULL OR publish_at<=NOW()) ORDER BY created_at DESC LIMIT 100")->fetchAll();}
    respond(['data'=>$rows]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'notifications' && $method === 'DELETE' && isset($parts[2]) && ctype_digit($parts[2])) { if(empty($_SESSION['student_account_id']))respond(['error'=>'Please log in.'],401);$notificationId=(int)$parts[2];$q=$pdo->prepare('INSERT IGNORE INTO student_notification_dismissals(student_account_id,announcement_id) SELECT ?,id FROM announcements WHERE id=?');$q->execute([$_SESSION['student_account_id'],$notificationId]);respond(['ok'=>true]); }

if ($resource==='public' && ($parts[1]??'')==='location' && $method==='GET') {
 if (!$studentApproved()) respond(['location'=>null]);
 $row=$pdo->query("SELECT latitude,longitude,accuracy,recorded_at,trip_status FROM trip_locations WHERE trip_status='active' ORDER BY id DESC LIMIT 1")->fetch();
 respond(['location'=>$row?:null]);
}

// Authenticated student endpoints. Only records belonging to the logged-in student are returned.
if ($resource === 'student' && empty($_SESSION['student_account_id'])) respond(['error'=>'Please log in.'],401);
$studentIsApproved = $studentApproved();
if ($resource === 'student' && ($parts[1] ?? '') === 'registrations' && $method === 'GET') {
 $q=$pdo->prepare('SELECT id,student_id,student_name,student_no,grade_level,section,school_year,parent_email,route_name,preferred_trip,registration_month,parent_name,parent_phone,pickup_address,monthly_fare,status,submitted_at,reviewed_at FROM registrations WHERE LOWER(account_email)=LOWER(?) ORDER BY id DESC');$q->execute([$_SESSION['student_email']]);respond(['data'=>$q->fetchAll()]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'registrations' && isset($parts[2]) && ctype_digit($parts[2]) && $method === 'PUT') {
 $registrationId=(int)$parts[2];$email=(string)$_SESSION['student_email'];
 $q=$pdo->prepare('SELECT * FROM registrations WHERE id=? AND LOWER(account_email)=LOWER(?) LIMIT 1');$q->execute([$registrationId,$email]);$reg=$q->fetch();if(!$reg)respond(['error'=>'Registration record not found for this account.'],404);
 $fields=['student_name','student_no','grade_level','section','school_year','parent_email','route_name','preferred_trip','registration_month','parent_name','parent_phone','pickup_address'];$updates=[];$values=[];foreach($fields as $field){if(array_key_exists($field,$input)){$updates[]="`$field`=?";$values[]=trim((string)$input[$field]);}}
 if(!$updates)respond(['error'=>'No registration fields provided.'],422);
 $pdo->beginTransaction();try{$values[]=$registrationId;$pdo->prepare('UPDATE registrations SET '.implode(',',$updates).' WHERE id=?')->execute($values);saveSex($pdo,'registrations',$registrationId,$input['sex']??null);saveSex($pdo,'students',$reg['student_id']??0,$input['sex']??null);
  if($reg['status']==='approved'){$name=trim((string)($input['student_name']??$reg['student_name']));$partsName=preg_split('/\\s+/', $name, 2);$first=$partsName[0]??$name;$last=$partsName[1]??'';$studentNo=trim((string)($input['student_no']??$reg['student_no']));$grade=trim((string)($input['grade_level']??$reg['grade_level']));$section=trim((string)($input['section']??$reg['section']));$guardian=trim((string)($input['parent_name']??$reg['parent_name']));$phone=trim((string)($input['parent_phone']??$reg['parent_phone']));$parentEmail=trim((string)($input['parent_email']??$reg['parent_email']??''));$schoolYear=trim((string)($input['school_year']??$reg['school_year']??''));$routeName=trim((string)($input['route_name']??$reg['route_name']??''));$pickup=trim((string)($input['pickup_address']??$reg['pickup_address']));$studentId=(int)($reg['student_id']??0);if(!$studentId){$find=$pdo->prepare('SELECT id FROM students WHERE student_no=? LIMIT 1');$find->execute([$studentNo]);$studentId=(int)($find->fetchColumn()?:0);}if($studentId){$pdo->prepare('UPDATE students SET student_no=?,first_name=?,last_name=?,grade_level=?,section=?,parent_name=?,parent_phone=?,pickup_address=?,status=\'active\' WHERE id=?')->execute([$studentNo,$first,$last,$grade,$section,$schoolYear,$guardian,$phone,$parentEmail,$routeName,$pickup,$studentId]);}else{$ins=$pdo->prepare("INSERT INTO students(student_no,first_name,last_name,grade_level,section,school_year,parent_name,parent_phone,parent_email,route_name,pickup_address,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,'active')");$ins->execute([$studentNo,$first,$last,$grade,$section,$schoolYear,$guardian,$phone,$parentEmail,$routeName,$pickup]);$studentId=(int)$pdo->lastInsertId();}$pdo->prepare('UPDATE registrations SET student_id=? WHERE id=?')->execute([$studentId,$registrationId]);$pdo->prepare('UPDATE student_accounts SET student_id=? WHERE LOWER(email)=LOWER(?)')->execute([$studentId,$email]);}
  $pdo->commit();respond(['ok'=>true,'message'=>'Registration details updated.']);
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($e instanceof PDOException && $e->getCode()==='23000')respond(['error'=>'That student ID is already in use.'],409);throw $e;}
}
if ($resource === 'student' && ($parts[1] ?? '') === 'payments' && $method === 'GET') {
 $q=$pdo->prepare('SELECT p.id,p.amount,p.payment_method,p.reference_no,p.payment_date,p.billing_month,p.status,p.notes FROM payments p JOIN student_accounts a ON a.student_id=p.student_id WHERE a.id=? ORDER BY p.payment_date DESC');$q->execute([$_SESSION['student_account_id']]);respond(['data'=>$q->fetchAll()]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'payments' && $method === 'POST') {
 $methodPay=strtolower(trim((string)($input['payment_method']??''))); $paymentType=strtolower(trim((string)($input['payment_type']??'partial')));if(!in_array($paymentType,['partial','advance','full'],true))$paymentType='partial'; $amount=(float)($input['amount']??0); $month=trim((string)($input['billing_month']??date('Y-m'))); $reference=trim((string)($input['reference_no']??''));
 if(!in_array($methodPay,['cash','gcash'],true)||$amount<=0||!preg_match('/^\d{4}-\d{2}$/',$month))respond(['error'=>'Enter a valid amount, payment method, and billing month.'],422);
 if($methodPay==='gcash'&&$reference==='')respond(['error'=>'Enter your GCash transaction/reference number.'],422);
  if($methodPay==='gcash'&&$reference!==''){$dupe=$pdo->prepare("SELECT id FROM payments WHERE payment_method='gcash' AND reference_no=? LIMIT 1");$dupe->execute([$reference]);if($dupe->fetchColumn())respond(['error'=>'This GCash reference number has already been submitted.'],409);}
 // Registration status is the single source of truth for payment eligibility.
 $regQ=$pdo->prepare('SELECT * FROM registrations WHERE LOWER(account_email)=LOWER(?) ORDER BY id DESC LIMIT 1');
 $regQ->execute([$_SESSION['student_email']]);$registration=$regQ->fetch();
 if(!$registration)respond(['error'=>'Please complete your student registration before submitting a payment.'],409);
 if(strtolower((string)$registration['status'])!=='approved')respond(['error'=>'Your registration status is '.strtoupper((string)$registration['status']).'. Payment is available only after Admin approval.','registration_status'=>$registration['status']],409);
 $studentId=(int)($registration['student_id']??0);
 if(!$studentId){
  $studentNo=trim((string)($registration['student_no']??''));
  if($studentNo!==''){$find=$pdo->prepare('SELECT id FROM students WHERE student_no=? LIMIT 1');$find->execute([$studentNo]);$studentId=(int)($find->fetchColumn()?:0);}
  if(!$studentId){
   $name=trim((string)$registration['student_name']);$nameParts=preg_split('/\s+/', $name, 2);$first=$nameParts[0]??$name;$last=$nameParts[1]??'';
   $insert=$pdo->prepare("INSERT INTO students(student_no,first_name,last_name,grade_level,section,school_year,parent_name,parent_phone,parent_email,route_name,pickup_address,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,'active')");
   $insert->execute([$studentNo,$first,$last,$registration['grade_level'],$registration['section'],$registration['parent_name'],$registration['parent_phone'],$registration['pickup_address']]);$studentId=(int)$pdo->lastInsertId();
  }
  $pdo->prepare('UPDATE registrations SET student_id=? WHERE id=?')->execute([$studentId,$registration['id']]);
  saveSex($pdo,'students',$studentId,$registration['sex']??null);
 }
 $pdo->prepare('UPDATE student_accounts SET student_id=? WHERE id=?')->execute([$studentId,$_SESSION['student_account_id']]);
 $notes=($methodPay==='cash'?'Cash':'GCash').' '.$paymentType.' payment request submitted for admin verification';
 $q=$pdo->prepare("INSERT INTO payments(student_id,amount,payment_method,reference_no,payment_date,billing_month,status,notes) VALUES(?,?,?,?,CURDATE(),?,'unpaid',?)");$q->execute([(int)$studentId,$amount,$methodPay,$reference?:null,$month,$notes]);respond(['ok'=>true,'message'=>'Payment request submitted. It will show as unpaid until Admin verifies it.'],201);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'schedule' && $method === 'GET') {
 if (!$studentIsApproved) respond(['data'=>[],'history'=>[]]);
 $trips=$pdo->query('SELECT trip_name,trip_period,departure_time,pickup_location,dropoff_location,route_name,trip_date FROM trips WHERE is_active=1 ORDER BY trip_period,departure_time')->fetchAll();
 $history=[];$q=$pdo->prepare('SELECT a.attendance_date,a.trip_period,a.status,a.remarks,COALESCE(t.departure_time,(SELECT st.departure_time FROM trips st WHERE st.trip_period=a.trip_period AND st.is_active=1 ORDER BY st.id LIMIT 1)) AS departure_time,t.trip_name FROM attendance a LEFT JOIN trips t ON t.id=a.trip_id JOIN student_accounts sa ON sa.student_id=a.student_id WHERE sa.id=? ORDER BY a.attendance_date DESC,a.trip_period LIMIT 50');$q->execute([$_SESSION['student_account_id']]);$history=$q->fetchAll();
 respond(['data'=>$trips,'history'=>$history]);
}
if ($resource==='student' && ($parts[1]??'')==='photo' && $method==='POST') {
 if(empty($_FILES['photo'])||$_FILES['photo']['error']!==UPLOAD_ERR_OK)respond(['error'=>'Choose a profile image.'],422);
 $f=$_FILES['photo'];if($f['size']>3*1024*1024)respond(['error'=>'Image must be 3 MB or smaller.'],422);$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;if(!$ext)respond(['error'=>'Use JPG, PNG, or WEBP.'],422);
 $dir=dirname(__DIR__,2).'/uploads/profiles';if(!is_dir($dir)&&!mkdir($dir,0755,true))respond(['error'=>'Unable to create profile upload folder.'],500);$name='student-'.$_SESSION['student_account_id'].'-'.bin2hex(random_bytes(8)).'.'.$ext;if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$name))respond(['error'=>'Unable to save image.'],500);$path='uploads/profiles/'.$name;
 $pdo->prepare('UPDATE student_accounts SET profile_image=? WHERE id=?')->execute([$path,$_SESSION['student_account_id']]);$q=$pdo->prepare('UPDATE students s JOIN student_accounts a ON a.student_id=s.id SET s.profile_image=? WHERE a.id=?');$q->execute([$path,$_SESSION['student_account_id']]);respond(['ok'=>true,'profile_image'=>$path]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'profile' && $method === 'GET') {
 $q=$pdo->prepare('SELECT a.full_name,a.email,s.id AS linked_student_id,s.student_no,COALESCE(s.grade_level,a.grade_level) AS grade_level,COALESCE(s.section,a.section) AS section,COALESCE(s.school_year,a.school_year) AS school_year,COALESCE(s.parent_name,a.parent_name) AS parent_name,COALESCE(s.parent_phone,a.parent_phone) AS parent_phone,s.parent_email AS parent_email,COALESCE(s.pickup_address,a.pickup_address) AS pickup_address,s.route_name,s.graduating,s.sex,COALESCE(s.profile_image,a.profile_image) AS profile_image FROM student_accounts a LEFT JOIN students s ON s.id=a.student_id WHERE a.id=?');$q->execute([$_SESSION['student_account_id']]);$profile=$q->fetch();
 if(!$profile || empty($profile['student_no'])){$r=$pdo->prepare('SELECT student_no,grade_level,section,school_year,parent_name,parent_phone,parent_email,route_name,pickup_address,sex FROM registrations WHERE LOWER(account_email)=LOWER(?) ORDER BY id DESC LIMIT 1');$r->execute([$_SESSION['student_email']]);$reg=$r->fetch();if($reg)$profile=array_merge($profile?:[], $reg);}
 respond(['profile'=>$profile]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'profile' && $method === 'PUT') {
 $name=trim((string)($input['full_name']??''));$email=strtolower(trim((string)($input['email']??'')));$oldEmail=(string)($_SESSION['student_email']??'');
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))respond(['error'=>'Provide a valid name and email.'],422);
 $year=trim((string)($input['grade_level']??''));$allowedYears=['Grade 7','Grade 8','Grade 9','Grade 10','Grade 11','Grade 12','1st Year','2nd Year','3rd Year','4th Year'];
 if($year!==''&&!in_array($year,$allowedYears,true))respond(['error'=>'Choose a valid school level or year level.'],422);
 $graduating=$year==='4th Year'?1:0;
 $sex=trim((string)($input['sex']??''));if($sex!==''&&!in_array($sex,['Male','Female'],true))respond(['error'=>'Sex must be Male or Female.'],422);
 try {
  $pdo->beginTransaction();
  $q=$pdo->prepare('UPDATE student_accounts SET full_name=?,email=?,grade_level=?,section=?,school_year=?,parent_name=?,parent_phone=?,pickup_address=? WHERE id=?');$q->execute([$name,$email,$year,$input['section']??null,$input['school_year']??null,$input['parent_name']??null,$input['parent_phone']??null,$input['pickup_address']??null,$_SESSION['student_account_id']]);
  $pdo->prepare('UPDATE registrations SET account_email=? WHERE LOWER(account_email)=LOWER(?)')->execute([$email,$oldEmail]);
  $a=$pdo->prepare('SELECT student_id FROM student_accounts WHERE id=?');$a->execute([$_SESSION['student_account_id']]);$studentId=(int)($a->fetchColumn()?:0);
  $partsName=preg_split('/\s+/', $name, 2);$first=$partsName[0]??$name;$last=$partsName[1]??'';
  $values=[$year,$input['section']??null,$input['school_year']??null,$input['parent_name']??null,$input['parent_phone']??null,$input['parent_email']??null,$input['pickup_address']??null,$input['route_name']??null];
  if($studentId){
   $u=$pdo->prepare('UPDATE students SET first_name=?,last_name=?,grade_level=?,section=?,school_year=?,parent_name=?,parent_phone=?,parent_email=?,pickup_address=?,route_name=?,graduating=? WHERE id=?');
   $u->execute([$first,$last,$values[0],$values[1],$values[2],$values[3],$values[4],$values[5],$values[6],$values[7],$graduating,$studentId]);if($sex!==''){$pdo->prepare('UPDATE students SET sex=? WHERE id=?')->execute([$sex,$studentId]);$pdo->prepare('UPDATE registrations SET sex=? WHERE student_id=?')->execute([$sex,$studentId]);}
   $pdo->prepare('UPDATE registrations SET student_name=?,grade_level=?,section=?,school_year=?,parent_name=?,parent_phone=?,parent_email=?,pickup_address=?,route_name=? WHERE student_id=?')->execute([$name,$year,$values[1],$values[2],$values[3],$values[4],$values[5],$values[6],$values[7],$studentId]);
  } else {
   $u=$pdo->prepare('UPDATE registrations SET student_name=?,grade_level=?,section=?,school_year=?,parent_name=?,parent_phone=?,parent_email=?,pickup_address=?,route_name=? WHERE LOWER(account_email)=LOWER(?) ORDER BY id DESC LIMIT 1');
   $u->execute([$name,$year,$values[1],$values[2],$values[3],$values[4],$values[5],$values[6],$values[7],$email]);if($sex!=='')$pdo->prepare('UPDATE registrations SET sex=? WHERE LOWER(account_email)=LOWER(?)')->execute([$sex,$email]);
  }
  $pdo->commit();
 } catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();if($e->getCode()==='23000')respond(['error'=>'Email already in use.'],409);throw $e;} catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 $_SESSION['student_name']=$name;$_SESSION['student_email']=$email;respond(['ok'=>true,'message'=>'Profile updated.','graduating'=>$graduating]);
}

if ($resource === 'student' && ($parts[1] ?? '') === 'billing' && $method === 'GET') {
 if (!$studentIsApproved) respond(['billing_month'=>date('Y-m'),'ride_days'=>0,'fare'=>70,'charges'=>0,'paid'=>0,'partial'=>0,'advance'=>0,'balance'=>0,'credit'=>0]);
 $q=$pdo->prepare('SELECT student_id FROM student_accounts WHERE id=?');$q->execute([$_SESSION['student_account_id']]);$sid=(int)($q->fetchColumn()?:0);
 $month=preg_match('/^\d{4}-\d{2}$/',(string)($_GET['month']??''))?$_GET['month']:date('Y-m');
 if(!$sid)respond(['billing_month'=>$month,'ride_days'=>0,'fare'=>70,'charges'=>0,'paid'=>0,'partial'=>0,'advance'=>0,'balance'=>0,'credit'=>0]);
 $q=$pdo->prepare("SELECT COUNT(DISTINCT attendance_date) FROM attendance WHERE student_id=? AND attendance_date LIKE ? AND status IN ('present','late') AND rode=1 AND DAYOFWEEK(attendance_date) NOT IN (1,7)");$q->execute([$sid,$month.'%']);$days=(int)$q->fetchColumn();$charges=$days*70;
 $q=$pdo->prepare("SELECT COALESCE(SUM(CASE WHEN status IN ('paid','partial') THEN amount ELSE 0 END),0) paid,COALESCE(SUM(CASE WHEN status IN ('paid','partial') AND LOWER(notes) LIKE '%partial%' THEN amount ELSE 0 END),0) partial,COALESCE(SUM(CASE WHEN status IN ('paid','partial') AND LOWER(notes) LIKE '%advance%' THEN amount ELSE 0 END),0) advance FROM payments WHERE student_id=? AND billing_month=?");$q->execute([$sid,$month]);$totals=$q->fetch();$paid=(float)$totals['paid'];
 respond(['billing_month'=>$month,'ride_days'=>$days,'fare'=>70,'charges'=>$charges,'paid'=>$paid,'partial'=>(float)$totals['partial'],'advance'=>(float)$totals['advance'],'balance'=>max(0,$charges-$paid),'credit'=>max(0,$paid-$charges)]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'admin-profile' && $method === 'GET') {
 $row=$pdo->query("SELECT full_name,email,phone,role,profile_image FROM admins WHERE is_active=1 ORDER BY id LIMIT 1")->fetch();respond(['profile'=>$row?:null]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'messages' && $method === 'GET') {
 if (!$studentIsApproved) respond(['data'=>[]]);
 $q=$pdo->prepare("SELECT m.id,m.sender_role,m.message,m.created_at FROM messages m JOIN student_accounts a ON a.student_id=m.student_id LEFT JOIN message_conversation_clears c ON c.student_id=m.student_id AND c.viewer_role='student' AND c.viewer_id=a.id WHERE a.id=? AND m.id>COALESCE(c.cleared_through_message_id,0) ORDER BY m.id DESC LIMIT 100");$q->execute([$_SESSION['student_account_id']]);respond(['data'=>$q->fetchAll()]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'messages' && ($parts[2] ?? '') === 'clear' && $method === 'POST') {
 if (!$studentIsApproved) respond(['error'=>'Messaging is available after registration approval.'],403);
 $q=$pdo->prepare('SELECT student_id FROM student_accounts WHERE id=?');$q->execute([$_SESSION['student_account_id']]);$sid=(int)($q->fetchColumn()?:0);
 if(!$sid)respond(['error'=>'Student record not found.'],404);
 $q=$pdo->prepare('SELECT COALESCE(MAX(id),0) FROM messages WHERE student_id=?');$q->execute([$sid]);$last=(int)$q->fetchColumn();
 $pdo->prepare("INSERT INTO message_conversation_clears(student_id,viewer_role,viewer_id,cleared_through_message_id) VALUES(?,'student',?,?) ON DUPLICATE KEY UPDATE cleared_through_message_id=VALUES(cleared_through_message_id),cleared_at=CURRENT_TIMESTAMP")->execute([$sid,$_SESSION['student_account_id'],$last]);
 respond(['ok'=>true,'cleared_through_message_id'=>$last]);
}
if ($resource === 'student' && ($parts[1] ?? '') === 'messages' && $method === 'POST') {
 if (!$studentIsApproved) respond(['error'=>'Messaging is available after registration approval.'],403);
 $message=trim((string)($input['message']??''));if($message==='')respond(['error'=>'Message is required.'],422);
 $q=$pdo->prepare('SELECT student_id FROM student_accounts WHERE id=?');$q->execute([$_SESSION['student_account_id']]);$sid=(int)($q->fetchColumn()?:0);if(!$sid)respond(['error'=>'Your account is not linked to an approved student record yet.'],409);
 $pdo->prepare("INSERT INTO messages(student_id,sender_role,sender_id,message) VALUES(?,'student',?,?)")->execute([$sid,$_SESSION['student_account_id'],$message]);respond(['ok'=>true],201);
}
// Student self-service account registration and authentication. Student accounts never receive admin privileges.
if ($resource === 'auth' && ($parts[1] ?? '') === 'student-register' && $method === 'POST') {
 // Creating a portal account is separate from submitting a ride registration.
 // Registration Open and passenger capacity are enforced only by /public/registrations.
 $name=trim((string)($input['full_name']??''));$email=strtolower(trim((string)($input['email']??'')));$password=(string)($input['password']??'');
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8)respond(['error'=>'Enter your full name, a valid email, and a password with at least 8 characters.'],422);
 try{$q=$pdo->prepare('INSERT INTO student_accounts(full_name,email,password_hash) VALUES(?,?,?)');$q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);}catch(PDOException $e){if($e->getCode()==='23000')respond(['error'=>'That email address is already registered.'],409);throw $e;}
 $newId=(int)$pdo->lastInsertId(); session_regenerate_id(true); $_SESSION['student_account_id']=$newId; $_SESSION['student_name']=$name; $_SESSION['student_email']=$email;
 respond(['ok'=>true,'student'=>['id'=>$newId,'name'=>$name,'email'=>$email],'message'=>'Account created and signed in.'],201);
}
if ($resource === 'auth' && ($parts[1] ?? '') === 'student-login' && $method === 'POST') {
 $email=strtolower(trim((string)($input['email']??'')));$password=(string)($input['password']??'');$q=$pdo->prepare('SELECT id,full_name,email,password_hash,is_active FROM student_accounts WHERE email=? LIMIT 1');$q->execute([$email]);$u=$q->fetch();
 if(!$u||!(int)$u['is_active']||!password_verify($password,(string)$u['password_hash']))respond(['error'=>'Invalid email or password.'],422);
 session_regenerate_id(true);$_SESSION['student_account_id']=(int)$u['id'];$_SESSION['student_name']=$u['full_name'];$_SESSION['student_email']=$u['email'];respond(['student'=>['id'=>(int)$u['id'],'name'=>$u['full_name'],'email'=>$u['email']]]);
}
if ($resource === 'auth' && ($parts[1] ?? '') === 'student-logout' && $method === 'POST') { unset($_SESSION['student_account_id'],$_SESSION['student_name'],$_SESSION['student_email']);respond(['ok'=>true]); }
if ($resource === 'auth' && ($parts[1] ?? '') === 'student-me' && $method === 'GET') { if(empty($_SESSION['student_account_id']))respond(['error'=>'Unauthenticated'],401);respond(['student'=>['id'=>(int)$_SESSION['student_account_id'],'name'=>$_SESSION['student_name'],'email'=>$_SESSION['student_email'],'is_approved'=>$studentApproved()]]); }
if ($resource === 'auth' && ($parts[1] ?? '') === 'student-change-password' && $method === 'POST') { if(empty($_SESSION['student_account_id']))respond(['error'=>'Please log in.'],401); $old=(string)($input['current_password']??'');$new=(string)($input['new_password']??'');if(strlen($new)<8)respond(['error'=>'New password must be at least 8 characters.'],422);$q=$pdo->prepare('SELECT password_hash FROM student_accounts WHERE id=?');$q->execute([$_SESSION['student_account_id']]);$row=$q->fetch();if(!$row||!password_verify($old,$row['password_hash']))respond(['error'=>'Current password is incorrect.'],422);$q=$pdo->prepare('UPDATE student_accounts SET password_hash=? WHERE id=?');$q->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['student_account_id']]);respond(['ok'=>true,'message'=>'Password updated.']); }
if ($resource === 'student' && ($parts[1] ?? '') === 'nav-counts' && $method === 'GET') {
 if(empty($_SESSION['student_account_id']))respond(['error'=>'Please log in.'],401);
 $sidQ=$pdo->prepare('SELECT student_id FROM student_accounts WHERE id=?');$sidQ->execute([$_SESSION['student_account_id']]);$sid=(int)($sidQ->fetchColumn()?:0);
 $ann=(int)$pdo->query("SELECT COUNT(*) FROM announcements a WHERE a.status='published' AND (a.publish_at IS NULL OR a.publish_at<=NOW()) AND a.created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY) AND NOT EXISTS(SELECT 1 FROM student_notification_dismissals d WHERE d.student_account_id=".(int)$_SESSION['student_account_id']." AND d.announcement_id=a.id)")->fetchColumn();
 $sched=(int)$pdo->query("SELECT COUNT(*) FROM announcements WHERE status='published' AND category='Schedule' AND created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY)")->fetchColumn();
 $loc=(int)$pdo->query("SELECT COUNT(*) FROM trip_locations WHERE trip_status='active' AND recorded_at>=DATE_SUB(NOW(),INTERVAL 10 MINUTE)")->fetchColumn();
 $unread=0;if($sid){$q=$pdo->prepare("SELECT COUNT(*) FROM messages m LEFT JOIN message_conversation_clears c ON c.student_id=m.student_id AND c.viewer_role='student' AND c.viewer_id=? WHERE m.student_id=? AND m.sender_role='admin' AND m.id>COALESCE(c.cleared_through_message_id,0)");$q->execute([$_SESSION['student_account_id'],$sid]);$unread=(int)$q->fetchColumn();}
 $versions=[
  'schedule'=>(string)$pdo->query("SELECT COALESCE(MAX(id),0) FROM announcements WHERE status='published' AND category='Schedule'")->fetchColumn(),
  'announcements'=>(string)$pdo->query("SELECT COALESCE(MAX(id),0) FROM announcements WHERE status='published'")->fetchColumn(),
  'location'=>(string)$pdo->query("SELECT COALESCE(MAX(id),0) FROM trip_locations WHERE trip_status='active'")->fetchColumn(),
  'messages'=>'0'
 ];
 if($sid){$q=$pdo->prepare("SELECT COALESCE(MAX(id),0) FROM messages WHERE student_id=? AND sender_role='admin'");$q->execute([$sid]);$versions['messages']=(string)$q->fetchColumn();}
 respond(['schedule'=>$sched,'announcements'=>$ann,'location'=>$loc,'messages'=>$unread,'_versions'=>$versions]);
}
if ($resource === 'auth' && ($parts[1] ?? '') === 'login' && $method === 'POST') {
    $email = strtolower(trim((string)($input['email'] ?? ''))); $password = (string)($input['password'] ?? '');
    $q=$pdo->prepare('SELECT id,full_name,email,password_hash,role,is_active FROM admins WHERE email=? LIMIT 1'); $q->execute([$email]); $a=$q->fetch();
    if (!$a || !(int)$a['is_active'] || !password_verify($password,(string)$a['password_hash'])) respond(['error'=>'Invalid email or password'],422);
    session_regenerate_id(true); $_SESSION['admin_id']=(int)$a['id']; $_SESSION['admin_name']=$a['full_name']; $_SESSION['admin_email']=$a['email']; $_SESSION['admin_role']=$a['role'];
    audit($pdo,(int)$a['id'],'login','admin',(int)$a['id']); respond(['admin'=>['id'=>(int)$a['id'],'name'=>$a['full_name'],'email'=>$a['email'],'role'=>$a['role']]]);
}
if ($resource === 'auth' && ($parts[1] ?? '') === 'logout' && $method === 'POST') { if(!empty($_SESSION['admin_id'])) audit($pdo,(int)$_SESSION['admin_id'],'logout','admin',(int)$_SESSION['admin_id']); $_SESSION=[]; session_destroy(); respond(['ok'=>true]); }
if ($resource === 'auth' && ($parts[1] ?? '') === 'me' && $method === 'GET') { $a=require_admin(); respond(['admin'=>$a,'role'=>$_SESSION['admin_role']??'admin']); }
$admin = require_admin();
// Backup and restore of the whole database (admin only).
if ($resource==='backup' && $method==='GET') {
 $out=[];
 foreach($pdo->query("SHOW FULL TABLES WHERE Table_type='BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN) as $t){$out[$t]=$pdo->query("SELECT * FROM `$t`")->fetchAll();}
 respond(['app'=>'studentride','created_at'=>date('c'),'tables'=>$out]);
}
if ($resource==='restore' && $method==='POST') {
 if(stripos($_SERVER['CONTENT_TYPE']??'','application/json')!==0||($input['app']??'')!=='studentride'||!is_array($input['tables']??null)||empty($input['tables']['admins']))respond(['error'=>'This is not a valid StudentRide backup file.'],422);
 $names=$pdo->query("SHOW FULL TABLES WHERE Table_type='BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);
 $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
 $pdo->beginTransaction();
 try{
  foreach($names as $t){
   if(!isset($input['tables'][$t])||!is_array($input['tables'][$t]))continue;
   $cols=[];foreach($pdo->query("SHOW COLUMNS FROM `$t`")->fetchAll() as $c){if(!preg_match('/(VIRTUAL|STORED) GENERATED/i',$c['Extra']))$cols[]=$c['Field'];}
   $pdo->exec("DELETE FROM `$t`");
   foreach($input['tables'][$t] as $row){
    $use=array_values(array_intersect($cols,array_keys((array)$row)));if(!$use)throw new RuntimeException('Invalid row in '.$t);
    $q=$pdo->prepare("INSERT INTO `$t` (`".implode('`,`',$use)."`) VALUES(".implode(',',array_fill(0,count($use),'?')).")");
    $q->execute(array_map(fn($k)=>$row[$k],$use));
   }
  }
  $pdo->commit();
 }catch(Throwable $e){$pdo->rollBack();$pdo->exec('SET FOREIGN_KEY_CHECKS=1');error_log('Restore failed: '.$e->getMessage());respond(['error'=>'Restore failed. Your data was not changed.'],500);}
 $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
 $_SESSION=[];session_destroy();
 respond(['ok'=>true]);
}
if ($resource==='billing' && $method==='GET') {
 $month=preg_match('/^\d{4}-\d{2}$/',(string)($_GET['month']??''))?$_GET['month']:date('Y-m');
 $q=$pdo->prepare("SELECT s.id,s.student_no,CONCAT(s.first_name,' ',s.last_name) student_name,s.grade_level,s.graduating,
 (SELECT COUNT(DISTINCT a.attendance_date) FROM attendance a WHERE a.student_id=s.id AND a.attendance_date LIKE ? AND a.status IN ('present','late') AND a.rode=1 AND DAYOFWEEK(a.attendance_date) NOT IN (1,7)) ride_days,
 (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.student_id=s.id AND p.billing_month=? AND p.status IN ('paid','partial')) paid,
  (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.student_id=s.id AND p.billing_month=? AND p.status IN ('paid','partial') AND LOWER(p.notes) LIKE '%partial%') partial,
  (SELECT COALESCE(SUM(p.amount),0) FROM payments p WHERE p.student_id=s.id AND p.billing_month=? AND p.status IN ('paid','partial') AND LOWER(p.notes) LIKE '%advance%') advance
 FROM students s WHERE s.status='active' ORDER BY s.last_name,s.first_name");
 $q->execute([$month.'%',$month,$month,$month]);$rows=$q->fetchAll();foreach($rows as &$r){$r['charges']=(int)$r['ride_days']*70;$r['balance']=max(0,$r['charges']-(float)$r['paid']);$r['credit']=max(0,(float)$r['paid']-$r['charges']);}unset($r);respond(['billing_month'=>$month,'data'=>$rows]);
}

if ($resource==='profile' && ($parts[1]??'')==='photo' && $method==='POST') {
 if(empty($_FILES['photo'])||$_FILES['photo']['error']!==UPLOAD_ERR_OK)respond(['error'=>'Choose a profile image.'],422);
 $f=$_FILES['photo'];if($f['size']>3*1024*1024)respond(['error'=>'Image must be 3 MB or smaller.'],422);
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;if(!$ext)respond(['error'=>'Use JPG, PNG, or WEBP.'],422);
 $dir=dirname(__DIR__,2).'/uploads/profiles';if(!is_dir($dir)&&!mkdir($dir,0755,true))respond(['error'=>'Unable to create profile upload folder.'],500);
 $name='admin-'.$admin['id'].'-'.bin2hex(random_bytes(8)).'.'.$ext;$dest=$dir.'/'.$name;if(!move_uploaded_file($f['tmp_name'],$dest))respond(['error'=>'Unable to save image.'],500);
 $path='uploads/profiles/'.$name;$q=$pdo->prepare('UPDATE admins SET profile_image=? WHERE id=?');$q->execute([$path,$admin['id']]);respond(['ok'=>true,'profile_image'=>$path]);
}
if ($resource==='profile' && $method==='GET') {
 $q=$pdo->prepare('SELECT id,full_name,email,phone,role,profile_image FROM admins WHERE id=?');$q->execute([$admin['id']]);respond(['profile'=>$q->fetch()]);
}
if ($resource==='registration-control' && $method==='GET') {
 $q=$pdo->query("SELECT setting_value FROM system_settings WHERE setting_key='registration_control'");$v=json_decode((string)($q->fetchColumn()?:'{}'),true)?:['is_open'=>true,'max_passengers'=>20];
 $active=(int)$pdo->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();$pending=(int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='pending'")->fetchColumn();respond(['settings'=>$v,'occupied'=>$active+$pending,'available'=>max(0,(int)($v['max_passengers']??20)-$active-$pending)]);
}
if ($resource==='registration-control' && $method==='PUT') {
 $max=max(1,min(500,(int)($input['max_passengers']??20)));$open=!empty($input['is_open']);
 $v=json_encode(['is_open'=>$open,'max_passengers'=>$max]);$q=$pdo->prepare("INSERT INTO system_settings(setting_key,setting_value,updated_by) VALUES('registration_control',?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value),updated_by=VALUES(updated_by)");$q->execute([$v,$admin['id']]);respond(['ok'=>true]);
}
if ($resource==='location' && $method==='POST') {
 $lat=(float)($input['latitude']??0);$lng=(float)($input['longitude']??0);if(abs($lat)>90||abs($lng)>180)respond(['error'=>'Invalid GPS coordinates.'],422);
 $active=$pdo->query("SELECT id FROM trip_locations WHERE trip_status='active' ORDER BY id DESC LIMIT 1")->fetchColumn();
 if($active){$q=$pdo->prepare('UPDATE trip_locations SET latitude=?,longitude=?,accuracy=?,recorded_at=NOW() WHERE id=?');$q->execute([$lat,$lng,$input['accuracy']??null,$active]);$tripId=(int)$active;}
 else{$q=$pdo->prepare("INSERT INTO trip_locations(admin_id,trip_status,latitude,longitude,accuracy) VALUES(?,'active',?,?,?)");$q->execute([$admin['id'],$lat,$lng,$input['accuracy']??null]);$tripId=(int)$pdo->lastInsertId();}
 respond(['ok'=>true,'trip_id'=>$tripId]);
}
if ($resource==='location' && $method==='PUT' && ($parts[1]??'')==='end') {$pdo->exec("UPDATE trip_locations SET trip_status='ended',ended_at=NOW() WHERE trip_status='active'");respond(['ok'=>true]);}
if ($resource==='location' && $method==='GET') {$row=$pdo->query("SELECT latitude,longitude,accuracy,recorded_at,trip_status FROM trip_locations ORDER BY id DESC LIMIT 1")->fetch();respond(['location'=>$row?:null]);}
if ($resource==='messages' && ($parts[1] ?? '')==='clear' && $method==='POST') {
 $sid=(int)($input['student_id']??0);if(!$sid)respond(['error'=>'Choose a student conversation.'],422);
 $q=$pdo->prepare('SELECT id FROM students WHERE id=?');$q->execute([$sid]);if(!$q->fetchColumn())respond(['error'=>'Student not found.'],404);
 $q=$pdo->prepare('SELECT COALESCE(MAX(id),0) FROM messages WHERE student_id=?');$q->execute([$sid]);$last=(int)$q->fetchColumn();
 $pdo->prepare("INSERT INTO message_conversation_clears(student_id,viewer_role,viewer_id,cleared_through_message_id) VALUES(?,'admin',?,?) ON DUPLICATE KEY UPDATE cleared_through_message_id=VALUES(cleared_through_message_id),cleared_at=CURRENT_TIMESTAMP")->execute([$sid,$admin['id'],$last]);
 respond(['ok'=>true,'cleared_through_message_id'=>$last]);
}
if ($resource==='messages' && $method==='GET') {
 if(isset($_GET['student_id'])){
  $sid=(int)$_GET['student_id'];
  $q=$pdo->prepare("SELECT m.id,m.student_id,m.sender_role,m.message,m.created_at,CONCAT(s.first_name,' ',s.last_name) student_name FROM messages m JOIN students s ON s.id=m.student_id LEFT JOIN message_conversation_clears c ON c.student_id=m.student_id AND c.viewer_role='admin' AND c.viewer_id=? WHERE m.student_id=? AND m.id>COALESCE(c.cleared_through_message_id,0) ORDER BY m.id ASC LIMIT 500");
  $q->execute([$admin['id'],$sid]);
 } else {
  $q=$pdo->prepare("SELECT s.id student_id,s.profile_image,CONCAT(s.first_name,' ',s.last_name) student_name,COALESCE((SELECT m.message FROM messages m LEFT JOIN message_conversation_clears c ON c.student_id=m.student_id AND c.viewer_role='admin' AND c.viewer_id=? WHERE m.student_id=s.id AND m.id>COALESCE(c.cleared_through_message_id,0) ORDER BY m.id DESC LIMIT 1),'Start a conversation') message,(SELECT m.created_at FROM messages m LEFT JOIN message_conversation_clears c ON c.student_id=m.student_id AND c.viewer_role='admin' AND c.viewer_id=? WHERE m.student_id=s.id AND m.id>COALESCE(c.cleared_through_message_id,0) ORDER BY m.id DESC LIMIT 1) created_at FROM students s WHERE s.status='active' ORDER BY created_at IS NULL,created_at DESC,s.last_name,s.first_name LIMIT 250");
  $q->execute([$admin['id'],$admin['id']]);
 }
 respond(['data'=>$q->fetchAll()]);
}
if ($resource==='messages' && $method==='POST') {$sid=(int)($input['student_id']??0);$msg=trim((string)($input['message']??''));if(!$sid||$msg==='')respond(['error'=>'Student and message are required.'],422);$pdo->prepare("INSERT INTO messages(student_id,sender_role,sender_id,message) VALUES(?,'admin',?,?)")->execute([$sid,$admin['id'],$msg]);respond(['ok'=>true],201);}
if ($resource==='students' && ($parts[1]??'')==='count' && $method==='GET') {
 $counts=$pdo->query("SELECT COUNT(*) total,COALESCE(SUM(status='active'),0) active,COALESCE(SUM(status='inactive'),0) inactive FROM students")->fetch();
 respond(['total'=>(int)$counts['total'],'active'=>(int)$counts['active'],'inactive'=>(int)$counts['inactive']]);
}
if ($resource==='students' && $method==='GET' && !$id) {
 $limit=max(1,min(250,(int)($_GET['limit']??100)));
 $q=$pdo->prepare("SELECT s.*,CONCAT(s.first_name,' ',s.last_name) full_name FROM students s ORDER BY s.last_name,s.first_name LIMIT $limit");$q->execute();respond(['data'=>$q->fetchAll()]);
}
if ($resource==='attendance' && $method==='GET' && !$id) {
 $q=$pdo->query("SELECT a.*,CONCAT(s.first_name,' ',s.last_name) student_name,s.grade_level,s.section,s.parent_phone,s.profile_image,s.graduating FROM attendance a JOIN students s ON s.id=a.student_id ORDER BY a.attendance_date DESC,a.id DESC LIMIT 250");respond(['data'=>$q->fetchAll()]);
}

// Explicit permanent-delete action for admin announcements (archive remains the normal DELETE behavior).
if ($resource === 'announcements' && $id && ($parts[2] ?? '') === 'delete' && $method === 'POST') {
    $q = $pdo->prepare('DELETE FROM announcements WHERE id=?');
    $q->execute([$id]);
    audit($pdo, $admin['id'], 'permanent-delete', 'announcements', $id);
    respond(['ok'=>true,'message'=>'Announcement permanently deleted.']);
}
if ($resource === 'auth' && ($parts[1] ?? '') === 'admin-change-password' && $method === 'POST') { $old=(string)($input['current_password']??'');$new=(string)($input['new_password']??'');if(strlen($new)<8)respond(['error'=>'New password must be at least 8 characters.'],422);$q=$pdo->prepare('SELECT password_hash FROM admins WHERE id=?');$q->execute([$admin['id']]);$row=$q->fetch();if(!$row||!password_verify($old,$row['password_hash']))respond(['error'=>'Current password is incorrect.'],422);$q=$pdo->prepare('UPDATE admins SET password_hash=? WHERE id=?');$q->execute([password_hash($new,PASSWORD_DEFAULT),$admin['id']]);audit($pdo,$admin['id'],'change-password','admin',$admin['id']);respond(['ok'=>true,'message'=>'Password updated.']); }

if ($resource === 'nav-counts' && $method === 'GET') {
 $pendingReg=(int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='pending'")->fetchColumn();
 $pendingPay=(int)$pdo->query("SELECT COUNT(*) FROM payments WHERE status IN ('pending','unpaid')")->fetchColumn();
 $newNotices=(int)$pdo->query("SELECT COUNT(*) FROM announcements WHERE status='published' AND created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY)")->fetchColumn();
 $unreadMsg=(int)$pdo->query("SELECT COUNT(*) FROM messages m LEFT JOIN message_conversation_clears c ON c.student_id=m.student_id AND c.viewer_role='admin' AND c.viewer_id={$admin['id']} WHERE m.sender_role='student' AND m.id>COALESCE(c.cleared_through_message_id,0)")->fetchColumn();
 $versions=[
  'registration'=>(string)$pdo->query('SELECT COALESCE(MAX(id),0) FROM registrations')->fetchColumn(),
  'payments'=>(string)$pdo->query('SELECT COALESCE(MAX(id),0) FROM payments')->fetchColumn(),
  'announcements'=>(string)$pdo->query("SELECT COALESCE(MAX(id),0) FROM announcements WHERE status='published'")->fetchColumn(),
  'messages'=>(string)$pdo->query("SELECT COALESCE(MAX(id),0) FROM messages WHERE sender_role='student'")->fetchColumn()
 ];
 respond(['registration'=>$pendingReg,'payments'=>$pendingPay,'announcements'=>$newNotices,'messages'=>$unreadMsg,'_versions'=>$versions]);
}

if ($resource === 'dashboard' && $method === 'GET') {
 $students=(int)$pdo->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();
 $pending=(int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='pending'")->fetchColumn();
 $paid=(float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status IN ('paid','partial') AND billing_month=DATE_FORMAT(CURDATE(),'%Y-%m')")->fetchColumn();
 $today=$pdo->query("SELECT (SELECT COUNT(*) FROM students WHERE status='active') total,(SELECT COUNT(DISTINCT student_id) FROM attendance WHERE attendance_date=CURDATE() AND status IN ('present','late')) present")->fetch();
  $today['absent']=max(0,(int)$today['total']-(int)$today['present']);
 $recent=$pdo->query("SELECT id,student_name,grade_level,parent_name,monthly_fare,status,submitted_at FROM registrations ORDER BY id DESC LIMIT 6")->fetchAll();
 $notices=$pdo->query("SELECT id,title,body,category,status,created_at FROM announcements WHERE status='published' ORDER BY id DESC LIMIT 4")->fetchAll();
 $week=[0,0,0,0,0];
 $rows=$pdo->query("SELECT WEEKDAY(attendance_date) d,COUNT(DISTINCT student_id) c FROM attendance WHERE status IN ('present','late') AND attendance_date BETWEEN DATE_SUB(CURDATE(),INTERVAL WEEKDAY(CURDATE()) DAY) AND DATE_ADD(CURDATE(),INTERVAL 4-WEEKDAY(CURDATE()) DAY) GROUP BY d")->fetchAll();
 foreach($rows as $r){$week[(int)$r['d']]=(int)$r['c'];}
 $sex=['female'=>0,'male'=>0,'unspecified'=>0];
 try{foreach($pdo->query("SELECT sex,COUNT(*) c FROM students WHERE status='active' GROUP BY sex")->fetchAll() as $r){$k=strtolower((string)$r['sex']);$sex[$k==='female'||$k==='male'?$k:'unspecified']+=(int)$r['c'];}}
 catch(PDOException $e){$sex['unspecified']=$students;} // students.sex column not added yet
 respond(['weekly_attendance'=>$week,'sex_counts'=>$sex,'students'=>$students,'pending_registrations'=>$pending,'collected_this_month'=>$paid,'attendance_today'=>$today,'recent_registrations'=>$recent,'announcements'=>$notices]);
}
if ($resource === 'reports' && $method === 'GET') {
 $rows=$pdo->query("SELECT billing_month, SUM(amount) collected, COUNT(*) transactions FROM payments WHERE status IN ('paid','partial') GROUP BY billing_month ORDER BY billing_month DESC LIMIT 12")->fetchAll();
 $active=(int)$pdo->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();
 $attendance=$pdo->query("SELECT COUNT(*) total, COALESCE(SUM(status='present'),0) present, COALESCE(SUM(status='absent'),0) absent, COALESCE(SUM(status='late'),0) late FROM attendance")->fetch();
 $paymentRecords=$pdo->query("SELECT p.id,p.billing_month,p.payment_date,p.amount,p.payment_method,p.reference_no,p.status,p.notes,CONCAT(s.first_name,' ',s.last_name) student_name FROM payments p JOIN students s ON s.id=p.student_id ORDER BY p.payment_date DESC,p.id DESC LIMIT 1000")->fetchAll();
 $attendanceMonths=$pdo->query("SELECT DATE_FORMAT(attendance_date,'%Y-%m') report_month,COUNT(*) records,COALESCE(SUM(status='present'),0) present,COALESCE(SUM(status='absent'),0) absent,COALESCE(SUM(status='late'),0) late FROM attendance GROUP BY DATE_FORMAT(attendance_date,'%Y-%m') ORDER BY report_month DESC LIMIT 12")->fetchAll();
 respond(['monthly_collections'=>$rows,'active_students'=>$active,'attendance'=>$attendance,'payment_records'=>$paymentRecords,'attendance_months'=>$attendanceMonths,'generated_at'=>date('Y-m-d H:i:s')]);
}
if ($resource === 'registrations' && $id && in_array($parts[2] ?? '', ['approve','reject'], true) && $method === 'POST') {
 $pdo->beginTransaction();
 try {
  $q=$pdo->prepare('SELECT * FROM registrations WHERE id=? FOR UPDATE');$q->execute([$id]);$reg=$q->fetch();
  if(!$reg || $reg['status']!=='pending'){ $pdo->rollBack(); respond(['error'=>'Registration not found or already reviewed'],404); }
  $status=$parts[2]==='approve'?'approved':'rejected'; $studentId=null;$graduating=(trim((string)($reg['grade_level']??''))==='4th Year')?1:0;
  if($status==='approved') {
   $name=trim((string)$reg['student_name']);$names=preg_split('/\\s+/', $name, 2);$first=$names[0]??$name;$last=$names[1]??'';
   $studentNo=trim((string)($reg['student_no'] ?? '')) ?: ('SR-'.date('ym').'-'.str_pad((string)$id,5,'0',STR_PAD_LEFT));
   $find=$pdo->prepare('SELECT id FROM students WHERE student_no=? LIMIT 1');$find->execute([$studentNo]);$existingStudent=$find->fetchColumn();
   if($existingStudent){$studentId=(int)$existingStudent;$upd=$pdo->prepare("UPDATE students SET first_name=?,last_name=?,grade_level=?,section=?,school_year=?,parent_name=?,parent_phone=?,parent_email=?,pickup_address=?,route_name=?,graduating=?,status='active' WHERE id=?");$upd->execute([$first,$last,$reg['grade_level'],$reg['section'],$reg['school_year']??null,$reg['parent_name'],$reg['parent_phone'],$reg['parent_email']??null,$reg['pickup_address'],$reg['route_name']??null,$graduating,$studentId]);}
   else{$ins=$pdo->prepare("INSERT INTO students(student_no,first_name,last_name,grade_level,section,school_year,parent_name,parent_phone,parent_email,pickup_address,route_name,graduating,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,'active')");$ins->execute([$studentNo,$first,$last,$reg['grade_level'],$reg['section'],$reg['school_year']??null,$reg['parent_name'],$reg['parent_phone'],$reg['parent_email']??null,$reg['pickup_address'],$reg['route_name']??null,$graduating]);$studentId=(int)$pdo->lastInsertId();}
  }
  if($status==='approved')saveSex($pdo,'students',$studentId,$reg['sex']??null);
   $up=$pdo->prepare('UPDATE registrations SET status=?,student_id=?,reviewed_at=NOW(),reviewed_by=? WHERE id=?');$up->execute([$status,$studentId,$admin['id'],$id]);if($studentId && !empty($reg['account_email'])){$link=$pdo->prepare('UPDATE student_accounts SET student_id=?,is_active=1 WHERE LOWER(email)=LOWER(?)');$link->execute([$studentId,strtolower(trim($reg['account_email']))]);$photoQ=$pdo->prepare('SELECT profile_image FROM student_accounts WHERE LOWER(email)=LOWER(?)');$photoQ->execute([strtolower(trim($reg['account_email']))]);$photo=$photoQ->fetchColumn();if($photo)$pdo->prepare('UPDATE students SET profile_image=? WHERE id=?')->execute([$photo,$studentId]);}
  audit($pdo,$admin['id'],$status,'registration',$id);$pdo->commit();respond(['ok'=>true,'status'=>$status,'student_id'=>$studentId]);
 } catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
}
if ($resource === 'settings' && $method === 'GET') { $rows=$pdo->query('SELECT setting_key,setting_value FROM system_settings')->fetchAll();$out=[];foreach($rows as $r)$out[$r['setting_key']]=json_decode($r['setting_value'],true);respond(['settings'=>(object)$out]); }
if ($resource === 'settings' && $method === 'PUT') { foreach(($input['settings']??[]) as $key=>$value){$q=$pdo->prepare('INSERT INTO system_settings(setting_key,setting_value,updated_by) VALUES(?,?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value),updated_by=VALUES(updated_by)');$q->execute([$key,json_encode($value),$admin['id']]);}audit($pdo,$admin['id'],'update','settings');respond(['ok'=>true]); }
if ($resource === 'profile' && $method === 'GET') { $q=$pdo->prepare('SELECT id,full_name,email,phone,role FROM admins WHERE id=?');$q->execute([$admin['id']]);respond(['profile'=>$q->fetch()]); }
if ($resource === 'profile' && $method === 'PUT') { $name=trim((string)($input['full_name']??''));$email=strtolower(trim((string)($input['email']??'')));$phone=trim((string)($input['phone']??''));if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))respond(['error'=>'A valid name and email are required.'],422);$q=$pdo->prepare('UPDATE admins SET full_name=?,email=?,phone=? WHERE id=?');$q->execute([$name,$email,$phone,$admin['id']]);$_SESSION['admin_name']=$name;$_SESSION['admin_email']=$email;audit($pdo,$admin['id'],'update','profile',$admin['id']);respond(['ok'=>true]); }

if ($resource === 'students' && $id && ($parts[2] ?? '') === 'permanent-delete' && $method === 'POST') {
 $pdo->beginTransaction();try{$q=$pdo->prepare("SELECT status FROM students WHERE id=? FOR UPDATE");$q->execute([$id]);$status=$q->fetchColumn();if($status===false){$pdo->rollBack();respond(['error'=>'Student not found.'],404);}if($status!=='inactive'){$pdo->rollBack();respond(['error'=>'Only deactivated students can be permanently deleted.'],409);}
  $pdo->prepare('DELETE FROM attendance WHERE student_id=?')->execute([$id]);$pdo->prepare('DELETE FROM payments WHERE student_id=?')->execute([$id]);$emailQ=$pdo->prepare('SELECT account_email FROM registrations WHERE student_id=?');$emailQ->execute([$id]);$linkedEmails=$emailQ->fetchAll(PDO::FETCH_COLUMN);$accountQ=$pdo->prepare('SELECT email FROM student_accounts WHERE student_id=?');$accountQ->execute([$id]);$linkedEmails=array_unique(array_merge($linkedEmails,$accountQ->fetchAll(PDO::FETCH_COLUMN)));$pdo->prepare('DELETE FROM registrations WHERE student_id=?')->execute([$id]);foreach($linkedEmails as $linkedEmail){if($linkedEmail){$pdo->prepare('DELETE FROM registrations WHERE LOWER(account_email)=LOWER(?)')->execute([$linkedEmail]);$pdo->prepare('DELETE FROM student_accounts WHERE LOWER(email)=LOWER(?)')->execute([$linkedEmail]);}}$pdo->prepare('DELETE FROM student_accounts WHERE student_id=?')->execute([$id]);$pdo->prepare('DELETE FROM students WHERE id=?')->execute([$id]);audit($pdo,$admin['id'],'permanent-delete','student',$id);$pdo->commit();respond(['ok'=>true,'message'=>'Inactive student and related payment/attendance records deleted.']);
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
}
$tables = [
 'students'=>['student_no','first_name','last_name','grade_level','section','school_year','parent_name','parent_phone','parent_email','pickup_address','route_name','status','graduating','sex'],
 'registrations'=>['student_id','student_name','student_no','grade_level','section','school_year','parent_email','route_name','preferred_trip','registration_month','parent_name','parent_phone','pickup_address','monthly_fare','status'],
 'payments'=>['student_id','amount','payment_method','reference_no','payment_date','billing_month','status','notes'],
 'trips'=>['trip_name','trip_period','departure_time','pickup_location','dropoff_location','route_name','trip_date','is_active'],
 'attendance'=>['student_id','trip_id','attendance_date','trip_period','status','remarks','rode'],
 'announcements'=>['title','body','category','status','publish_at'],
];
if ($resource === 'backup') {
 $names=$pdo->query("SHOW FULL TABLES WHERE Table_type='BASE TABLE'")->fetchAll(PDO::FETCH_NUM);$names=array_column($names,0);
 if($method==='GET'){$dump=[];foreach($names as $t)$dump[$t]=$pdo->query("SELECT * FROM `$t`")->fetchAll(PDO::FETCH_ASSOC);audit($pdo,$admin['id'],'backup','database',0);respond(['app'=>'StudentRide','created_at'=>date('c'),'tables'=>$dump]);}
 if($method==='POST'){
  $dump=$input['tables']??null;
  if(($input['app']??'')!=='StudentRide'||!is_array($dump)||empty($dump['admins'])||!isset($dump['students']))respond(['error'=>'This is not a valid StudentRide backup file.'],422);
  try{
   $pdo->exec('SET FOREIGN_KEY_CHECKS=0');$pdo->beginTransaction();
   foreach($names as $t){
    if(!isset($dump[$t]))continue;
    $cols=array_column($pdo->query("SHOW COLUMNS FROM `$t`")->fetchAll(PDO::FETCH_ASSOC),'Field');
    $pdo->exec("DELETE FROM `$t`");
    foreach($dump[$t] as $row){$use=array_values(array_intersect($cols,array_keys($row)));if(!$use)continue;
     $pdo->prepare("INSERT INTO `$t`(`".implode('`,`',$use)."`) VALUES(".implode(',',array_fill(0,count($use),'?')).")")->execute(array_map(fn($c)=>$row[$c],$use));}
   }
   $pdo->commit();$pdo->exec('SET FOREIGN_KEY_CHECKS=1');
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$pdo->exec('SET FOREIGN_KEY_CHECKS=1');error_log($e->getMessage());respond(['error'=>'Restore failed. No data was changed.'],500);}
  respond(['ok'=>true]);
 }
 respond(['error'=>'Method not allowed'],405);
}
if (!isset($tables[$resource])) respond(['error'=>'Endpoint not found'],404);
$allowed=$tables[$resource];
if ($method==='GET' && !$id) {
 $limit=max(1,min(250,(int)($_GET['limit']??100)));$where='';$params=[];
 if($resource==='students' && isset($_GET['q'])){$where=' WHERE student_no LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR parent_name LIKE ?';$q='%'.$_GET['q'].'%';$params=[$q,$q,$q,$q];}
 if($resource==='students' && isset($_GET['status'])){$where.=($where?' AND ':' WHERE ').'status=?';$params[]=$_GET['status'];}
 if($resource==='registrations' && isset($_GET['status'])){$where=' WHERE status=?';$params[]=$_GET['status'];}
 if($resource==='announcements' && !isset($_GET['all']))$where=" WHERE status='published'";
 $joins=['payments'=>'SELECT p.*, CONCAT(s.first_name, \' \', s.last_name) AS student_name FROM payments p JOIN students s ON s.id=p.student_id','attendance'=>'SELECT a.*, CONCAT(s.first_name, \' \', s.last_name) AS student_name,s.student_no FROM attendance a JOIN students s ON s.id=a.student_id'];
 $base=$joins[$resource]??"SELECT * FROM `$resource`";
 if($where && isset($joins[$resource]))$where=str_replace(' WHERE ',' WHERE ', $where);
 $order=isset($joins[$resource])?($resource==='payments'?'p.id':'a.id'):'id';
 $stmt=$pdo->prepare("$base$where ORDER BY $order DESC LIMIT $limit");$stmt->execute($params);respond(['data'=>$stmt->fetchAll()]);
}
if ($method==='GET' && $id) { $q=$pdo->prepare("SELECT * FROM `$resource` WHERE id=?");$q->execute([$id]);$row=$q->fetch();if(!$row)respond(['error'=>'Record not found'],404);respond(['data'=>$row]); }
if ($method==='POST' && !$id) {
 $fields=array_values(array_intersect($allowed,array_keys($input)));if(!$fields)respond(['error'=>'No valid fields supplied'],422);
 if($resource==='students' && empty($input['student_no']))respond(['error'=>'Student number is required.'],422);
 if($resource==='announcements'){$fields[]='created_by';$input['created_by']=$admin['id'];}
 $vals=array_map(fn($k)=>$input[$k],$fields);if(in_array($resource,['payments','attendance'],true)){$fields[]='recorded_by';$vals[]=$admin['id'];}
 $cols=implode(',',array_map(fn($f)=>"`$f`",$fields));$marks=implode(',',array_fill(0,count($fields),'?'));if($resource==='attendance'){$q=$pdo->prepare("INSERT INTO attendance($cols) VALUES($marks) ON DUPLICATE KEY UPDATE status=VALUES(status),trip_id=VALUES(trip_id),remarks=VALUES(remarks),rode=VALUES(rode),recorded_by=VALUES(recorded_by)");$q->execute($vals);$new=(int)$pdo->lastInsertId();}else{$q=$pdo->prepare("INSERT INTO `$resource`($cols) VALUES($marks)");$q->execute($vals);$new=(int)$pdo->lastInsertId();}audit($pdo,$admin['id'],'create',$resource,$new);respond(['ok'=>true,'id'=>$new],201);
}
if ($method==='PUT' && $id) { $fields=array_values(array_intersect($allowed,array_keys($input)));if(!$fields)respond(['error'=>'No valid fields supplied'],422);$sets=implode(',',array_map(fn($f)=>"`$f`=?",$fields));$vals=array_map(fn($k)=>$input[$k],$fields);$vals[]=$id;$q=$pdo->prepare("UPDATE `$resource` SET $sets WHERE id=?");$q->execute($vals);if($resource==='students' && array_key_exists('status',$input) && $input['status']==='active'){$link=$pdo->prepare('UPDATE student_accounts SET is_active=1 WHERE student_id=? OR LOWER(email) IN (SELECT LOWER(account_email) FROM registrations WHERE student_id=?)');$link->execute([$id,$id]);}audit($pdo,$admin['id'],'update',$resource,$id);respond(['ok'=>true]); }
if ($method==='DELETE' && $id) { if($resource==='students'){$q=$pdo->prepare("UPDATE students SET status='inactive' WHERE id=?");$q->execute([$id]);$link=$pdo->prepare('UPDATE student_accounts SET is_active=0 WHERE student_id=? OR LOWER(email) IN (SELECT LOWER(account_email) FROM registrations WHERE student_id=?)');$link->execute([$id,$id]);}elseif($resource==='announcements'){$q=$pdo->prepare("UPDATE announcements SET status='archived' WHERE id=?");$q->execute([$id]);}else{$q=$pdo->prepare("DELETE FROM `$resource` WHERE id=?");$q->execute([$id]);}audit($pdo,$admin['id'],'delete',$resource,$id);respond(['ok'=>true]); }
respond(['error'=>'Method not allowed'],405);
