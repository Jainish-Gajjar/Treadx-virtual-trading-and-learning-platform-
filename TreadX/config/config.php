<?php
if (session_status() === PHP_SESSION_NONE) session_start();

const DB_HOST = '127.0.0.1';
const DB_NAME = 'treadx';
const DB_USER = 'root';
const DB_PASS = '';

function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect($url){ header('Location: '.$url); exit; }
function is_post(){ return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function flash($key,$value=null){
    if($value !== null){ $_SESSION['flash'][$key]=$value; return; }
    $v=$_SESSION['flash'][$key]??null; unset($_SESSION['flash'][$key]); return $v;
}
function db(){
    static $pdo=null;
    if($pdo instanceof PDO) return $pdo;
    try{
        $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false
        ]);
        return $pdo;
    }catch(Throwable $e){ return null; }
}
function require_database(){
    if(!db()) redirect('../install.php');
}
function require_login(){
    require_database();
    if(empty($_SESSION['user_id'])) redirect('../auth/login.php');
    if(user()===null){ unset($_SESSION['user_id']); redirect('../auth/login.php'); }
}
function money($n){ return '₹'.number_format((float)$n,2); }
function market_status(){
    $tz = new DateTimeZone('Asia/Kolkata');
    $now = new DateTime('now', $tz);
    $date = $now->format('Y-m-d');
    $time = $now->format('H:i');
    $weekday = (int)$now->format('N');

    // NSE equity holidays for 2026. Update this list each year from the exchange calendar.
    $holidays = [
        '2026-01-15','2026-01-26','2026-02-19','2026-03-03','2026-03-19',
        '2026-03-26','2026-03-31','2026-04-01','2026-04-03','2026-04-14',
        '2026-05-01','2026-05-28','2026-06-26','2026-08-26','2026-09-14',
        '2026-10-02','2026-10-20','2026-11-10','2026-11-24','2026-12-25'
    ];

    if (in_array($date, $holidays, true)) {
        return ['open'=>false,'state'=>'HOLIDAY','label'=>'Market closed • Exchange holiday','time'=>$now->format('H:i:s'),'date'=>$date,'tz'=>'Asia/Kolkata'];
    }
    if ($weekday >= 6) {
        return ['open'=>false,'state'=>'WEEKEND','label'=>'Market closed • Weekend','time'=>$now->format('H:i:s'),'date'=>$date,'tz'=>'Asia/Kolkata'];
    }
    if ($time < '09:00') {
        return ['open'=>false,'state'=>'PREOPEN','label'=>'Market closed • Pre-open starts 09:00 IST','time'=>$now->format('H:i:s'),'date'=>$date,'tz'=>'Asia/Kolkata'];
    }
    if ($time < '09:15') {
        return ['open'=>false,'state'=>'PREOPEN','label'=>'Pre-open session • Regular trading starts 09:15 IST','time'=>$now->format('H:i:s'),'date'=>$date,'tz'=>'Asia/Kolkata'];
    }
    if ($time <= '15:30') {
        return ['open'=>true,'state'=>'OPEN','label'=>'Market OPEN • NSE equity session','time'=>$now->format('H:i:s'),'date'=>$date,'tz'=>'Asia/Kolkata'];
    }
    if ($time <= '16:00') {
        return ['open'=>false,'state'=>'CLOSING','label'=>'Regular market closed • Closing session','time'=>$now->format('H:i:s'),'date'=>$date,'tz'=>'Asia/Kolkata'];
    }
    return ['open'=>false,'state'=>'CLOSED','label'=>'Market closed • Opens next trading day at 09:15 IST','time'=>$now->format('H:i:s'),'date'=>$date,'tz'=>'Asia/Kolkata'];
}
function user(){
    if(empty($_SESSION['user_id'])) return null;
    $st=db()->prepare('SELECT id,name,email,balance,created_at FROM users WHERE id=? LIMIT 1');
    $st->execute([(int)$_SESSION['user_id']]);
    return $st->fetch() ?: null;
}
function stock($symbol){
    $st=db()->prepare('SELECT symbol,name,exchange,base_price,change_pct,tv_symbol FROM stocks WHERE symbol=? LIMIT 1');
    $st->execute([strtoupper($symbol)]); return $st->fetch() ?: null;
}
function stocks(){ return db()->query('SELECT symbol,name,exchange,base_price,change_pct,tv_symbol FROM stocks ORDER BY sort_order,symbol')->fetchAll(); }
function current_price($symbol){
    $s=stock($symbol); if(!$s) return null;
    // Deterministic 20-second virtual price movement for the simulator.
    $bucket=(int)floor(time()/20);
    $seed=crc32(strtoupper($symbol))+($bucket*97);
    $delta=((($seed % 51)-25)/10000);
    return round((float)$s['base_price']*(1+$delta),2);
}
function user_holdings($uid){
    $st=db()->prepare('SELECT h.id,h.symbol,h.qty,h.avg_price,s.name,s.exchange FROM holdings h JOIN stocks s ON s.symbol=h.symbol WHERE h.user_id=? AND h.qty>0 ORDER BY h.symbol');
    $st->execute([(int)$uid]); return $st->fetchAll();
}
function user_orders($uid,$limit=null){
    $sql='SELECT id,symbol,side,qty,price,total,order_type,status,created_at FROM orders WHERE user_id=? ORDER BY id DESC';
    if($limit!==null) $sql.=' LIMIT '.(int)$limit;
    $st=db()->prepare($sql); $st->execute([(int)$uid]); return $st->fetchAll();
}
function user_watchlist($uid){
    $st=db()->prepare('SELECT w.id,w.symbol,s.name,s.exchange,s.change_pct,s.tv_symbol FROM watchlist w JOIN stocks s ON s.symbol=w.symbol WHERE w.user_id=? ORDER BY w.id DESC');
    $st->execute([(int)$uid]); return $st->fetchAll();
}
function watched($uid,$symbol){
    $st=db()->prepare('SELECT id FROM watchlist WHERE user_id=? AND symbol=? LIMIT 1');
    $st->execute([(int)$uid,strtoupper($symbol)]); return (bool)$st->fetchColumn();
}
function portfolio_value($uid){
    $total=0; foreach(user_holdings($uid) as $h) $total += (int)$h['qty']*current_price($h['symbol']); return round($total,2);
}
function base_path(){
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $projectRoot  = realpath(__DIR__ . '/..');

    if ($documentRoot && $projectRoot) {
        $documentRoot = str_replace('\\', '/', $documentRoot);
        $projectRoot  = str_replace('\\', '/', $projectRoot);

        if (strpos($projectRoot, $documentRoot) === 0) {
            $relative = substr($projectRoot, strlen($documentRoot));
            return '/' . trim($relative, '/');
        }
    }

    return '/projects/TreadX';
}
?>