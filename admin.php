<?php
require __DIR__.'/common.php';
if(PHP_SAPI!=='cli')exit(1);
if(count($argv)<2)exit("php admin.php LOGIN\n");
fwrite(STDOUT,'ФИО: ');$name=trim(fgets(STDIN));fwrite(STDOUT,'Должность: ');$pos=trim(fgets(STDIN));fwrite(STDOUT,'Пароль (не менее 10 символов): ');system('stty -echo');$pw=trim(fgets(STDIN));system('stty echo');echo "\n";if(strlen($pw)<10||!$name)exit("Некорректные данные\n");q('INSERT INTO users(login,password,fullname,position,role) VALUES(?,?,?,?,?)',[$argv[1],password_hash($pw,PASSWORD_DEFAULT),$name,$pos,'admin']);echo "Создан администратор\n";
