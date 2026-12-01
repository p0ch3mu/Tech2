<?php
require __DIR__.'/fields.php';
$c=require __DIR__.'/config.php';
$db=new PDO($c['dsn'],$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s;}
function rows($sql,$p=[]){return q($sql,$p)->fetchAll(PDO::FETCH_ASSOC);}
function one($sql,$p=[]){return q($sql,$p)->fetch(PDO::FETCH_ASSOC);}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function j($a){return json_encode($a,JSON_UNESCAPED_UNICODE);}
function fail($s){throw new RuntimeException($s);}
function p($k,$default=''){return isset($_POST[$k])&&is_scalar($_POST[$k])?trim((string)$_POST[$k]):$default;}
function g($k,$default=''){return isset($_GET[$k])&&is_scalar($_GET[$k])?(string)$_GET[$k]:$default;}
function eventlog($id,$action,$before,$after,$actor,$invoice=null){q('INSERT INTO events(equipment_id,invoice_id,actor,action,before_data,after_data) VALUES(?,?,?,?,?,?)',[$id,$invoice,$actor,$action,$before===null?null:j($before),$after===null?null:j($after)]);}
const EF=['inventory'=>'Инвентарный номер','serial'=>'Серийный номер','model'=>'Модель / состав','supplied'=>'Дата поставки','location'=>'Кабинет / расположение','person'=>'ФИО пользователя','login'=>'Учётная запись','phone'=>'Телефон','present'=>'Наличие','balance'=>'Баланс','vks'=>'ВКС','radmin'=>'Радмин','office'=>'МС Офис','purpose'=>'Назначение','note'=>'Примечание'];
const CAT=['warehouse'=>'Склад','reserve'=>'Резерв','department'=>'Подразделение','any'=>'Любое','same'=>'Без перемещения'];
function equipment($id,$lock=false){$r=one('SELECT e.*,k.name AS kind,l.name AS place,l.category FROM equipment e JOIN kinds k ON k.id=e.kind_id JOIN places l ON l.id=e.place_id WHERE e.id=?'.($lock?' FOR UPDATE OF e':''),[$id]);if(!$r)fail('Оборудование не найдено');return $r;}
function allowed($e,$m,$dest){if($e['archived']||!$m||!$dest||!$m['active']||!$dest['active'])return false;if($m['src']!=='any'&&$m['src']!==$e['category'])return false;if($m['dst']==='same')return (string)$dest['id']===(string)$e['place_id'];return $m['dst']===$dest['category']&&(string)$dest['id']!==(string)$e['place_id'];}

function movement_rules(){ $out=[];foreach(['warehouse','reserve','department'] as $src){foreach(['warehouse','reserve','department','same'] as $dst){$out[$src.':'.$dst]=CAT[$src].' → '.($dst===$src?'другое место той же категории':CAT[$dst]);}}$out['any:same']='Изменение данных — без смены места';return $out; }
