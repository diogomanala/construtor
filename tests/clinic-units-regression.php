<?php
declare(strict_types=1);
require __DIR__.'/../clinic-units.php';
require __DIR__.'/../clinic-profile.php';
function esc($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function ok(bool $v,string $m):void{if(!$v)throw new RuntimeException($m);echo "OK: ".$m.PHP_EOL;}
$db=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec("CREATE TABLE clinics(id INTEGER PRIMARY KEY,user_id INTEGER NOT NULL,name TEXT NOT NULL,cnpj TEXT DEFAULT '',city TEXT DEFAULT '',state TEXT DEFAULT '',chairs INTEGER DEFAULT 1)");
$db->exec("CREATE TABLE od_clinic_shared_profile(clinic_id INTEGER PRIMARY KEY,fields_json TEXT NOT NULL)");
$db->exec("CREATE TABLE docs(clinic_id INTEGER NOT NULL,body TEXT NOT NULL)");
$db->exec("INSERT INTO clinics VALUES(1,10,'Original','12345678000199','Rio','RJ',1),(2,20,'Outro','98765432000199','Rio','RJ',1)");
$db->exec("INSERT INTO docs VALUES(1,'Documento original'),(2,'Documento de outro usuário')");
ok(od_units_resolve($db,10)['id']===1,'existing account keeps original clinic');
ok(od_units_resolve($db,10,2)['id']===1,'foreign unit cannot be selected');
ok(od_units_valid_cpf('529.982.247-25')&&!od_units_valid_cpf('111.111.111-11')&&!od_units_valid_cpf('123')&&!od_units_valid_cpf('529.982.247-26'),'CPF checksum');
$id=od_units_create_record($db,10,'Pessoa física','','529.982.247-25','Rua B','Rio','RJ');
ok($id!==1&&$id!==2,'new independent clinic id');
ok(od_units_resolve($db,10,$id)['name']==='Pessoa física','select owned second clinic');
ok(count(od_units_list($db,10))===2&&count(od_units_list($db,20))===1,'list only owned clinics');
ok((int)$db->query('SELECT COUNT(*) FROM docs WHERE clinic_id='.$id)->fetchColumn()===0,'new clinic has no original documents');
ok($db->query('SELECT body FROM docs WHERE clinic_id=1')->fetchColumn()==='Documento original','original document unchanged');
ok(json_decode($db->query('SELECT fields_json FROM od_clinic_shared_profile WHERE clinic_id='.$id)->fetchColumn(),true)['cpf']==='529.982.247-25','CPF stored separately');
try{od_units_create_record($db,10,'Terceira','','','Rua C','Rio','RJ');throw new RuntimeException('limit missing');}catch(DomainException $e){ok(count(od_units_list($db,10))===2,'two units limit');}
$_SESSION=['csrf'=>'old','uid'=>10];od_units_set_active($id);ok(!isset($_SESSION['csrf'])&&$_SESSION['uid']===10&&$_SESSION['od_unit_id']===$id,'switch invalidates old forms without logging out');
$doc=od_profile_apply_document('<p>Razão social: [ ], CNPJ: [ ], endereço: [ ].</p><p>[NOME / CNPJ]</p>',['name'=>'Pessoa física','cpf'=>'529.982.247-25','cnpj'=>'','endereco'=>'Rua B']);
ok(str_contains($doc,'CPF: 529.982.247-25')&&!str_contains($doc,'CNPJ:'),'CPF renders with correct label');
$doc=od_profile_apply_document('<p>CNPJ: [ ]</p><p>[NOME / CNPJ]</p>',['name'=>'Empresa','cnpj'=>'12345678000199','cpf'=>'']);
ok(str_contains($doc,'CNPJ: 12345678000199')&&!str_contains($doc,'CPF:'),'existing company document unchanged');
