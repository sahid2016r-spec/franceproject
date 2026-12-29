<?php
require __DIR__ . '/../includes/config.php'; admin_required();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: dashboard.php');exit;}verify_csrf();
$allowed=['New','Confirmed','Completed','Cancelled'];$id=(string)($_POST['id']??'');$status=(string)($_POST['status']??'');
if(!in_array($status,$allowed,true)){exit('Invalid status.');}
$items=read_bookings();foreach($items as &$item){if(($item['id']??'')===$id){$item['status']=$status;break;}}unset($item);
file_put_contents(DATA_FILE,json_encode($items,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX);
$suffix = (($_POST['action'] ?? '') === 'confirm_message' && $status === 'Confirmed') ? '&confirmed=1' : '';
header('Location: view.php?id='.urlencode($id).$suffix);
