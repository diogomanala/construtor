<?php
declare(strict_types=1);
/** Active clinic is session scoped; every lookup independently enforces ownership. */
function od_units_list(PDO $db,int $uid):array {
    $q=$db->prepare('SELECT * FROM clinics WHERE user_id=? ORDER BY id');
    $q->execute([$uid]);return $q->fetchAll(PDO::FETCH_ASSOC);
}
function od_units_resolve(PDO $db,int $uid,int $selected=0):?array {
    if($selected>0){
        $q=$db->prepare('SELECT * FROM clinics WHERE user_id=? AND id=?');
        $q->execute([$uid,$selected]);$row=$q->fetch(PDO::FETCH_ASSOC);
        if($row)return $row;
    }
    $q=$db->prepare('SELECT * FROM clinics WHERE user_id=? ORDER BY id LIMIT 1');
    $q->execute([$uid]);return $q->fetch(PDO::FETCH_ASSOC)?:null;
}
function od_units_valid_cpf(string $cpf):bool {
    if($cpf==='')return true;
    if(!preg_match('/^(?:[0-9]{11}|[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2})$/D',$cpf))return false;
    $d=preg_replace('/\D/','',$cpf);
    if(preg_match('/^(\d)\1{10}$/D',$d))return false;
    for($n=9;$n<=10;$n++){
        $sum=0;for($i=0;$i<$n;$i++)$sum+=(int)$d[$i]*($n+1-$i);
        $check=(11-$sum%11)%11;if($check===10)$check=0;
        if($check!==(int)$d[$n])return false;
    }
    return true;
}
function od_units_set_active(int $id):void {
    $_SESSION['od_unit_id']=$id;
    // Reject forms rendered for the previous clinic, including old browser tabs.
    unset($_SESSION['csrf'],$_SESSION['od_csrf_scope']);
}
function od_units_switch():never {
    $id=filter_var($_POST['unit_id']??null,FILTER_VALIDATE_INT);
    if(!$id||!user()){http_response_code(403);exit('Unidade indisponível.');}
    $row=od_units_resolve(db(),(int)user(),(int)$id);
    if(!$row||(int)$row['id']!==(int)$id){http_response_code(403);exit('Unidade indisponível.');}
    od_units_set_active((int)$id);redirect('?page=painel');
}
function od_units_create_record(PDO $db,int $uid,string $name,string $cnpj,string $cpf,string $address,string $city,string $state):int {
    if($name===''||!od_units_valid_cpf($cpf)||($cnpj!==''&&strlen(preg_replace('/\D/','',$cnpj))!==14)||($cpf!==''&&$cnpj!==''))throw new InvalidArgumentException('Informe um CPF ou CNPJ válido.');
    $db->beginTransaction();
    try {
        $q=$db->prepare('SELECT COUNT(*) FROM clinics WHERE user_id=?');$q->execute([$uid]);
        if((int)$q->fetchColumn()>=2)throw new DomainException('Esta conta permite cadastrar até duas unidades.');
        $q=$db->prepare('INSERT INTO clinics(user_id,name,cnpj,city,state,chairs) VALUES(?,?,?,?,?,1)');
        $q->execute([$uid,$name,$cnpj,$city,$state]);$id=(int)$db->lastInsertId();
        $q=$db->prepare('INSERT INTO od_clinic_shared_profile(clinic_id,fields_json) VALUES(?,?)');
        $q->execute([$id,json_encode(['cpf'=>$cpf,'endereco'=>$address],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
        $db->commit();return $id;
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
function od_units_create():never {
    $v=[];
    foreach(['name'=>180,'cnpj'=>18,'cpf'=>14,'endereco'=>255,'city'=>120,'state'=>2] as $k=>$max){
        $raw=$_POST[$k]??'';if(!is_string($raw)){http_response_code(400);exit('Dados inválidos.');}
        $v[$k]=trim(strip_tags($raw));if(mb_strlen($v[$k])>$max){flash('Confira o tamanho dos campos.');redirect('?page=unidades');}
    }
    try{
        $id=od_units_create_record(od_profile_schema(),(int)user(),$v['name'],$v['cnpj'],$v['cpf'],$v['endereco'],$v['city'],mb_strtoupper($v['state']));
        od_units_set_active($id);flash('Nova unidade cadastrada. Configure os dados e o perfil operacional.');redirect('?page=dados-compartilhados');
    }catch(InvalidArgumentException|DomainException $e){flash($e->getMessage());}
    catch(Throwable $e){error_log('[Odonto] Falha ao cadastrar unidade');flash('Não foi possível cadastrar. Tente novamente.');}
    redirect('?page=unidades');
}
function od_units_page():never {
    $units=od_units_list(db(),(int)user());$active=clinic();
    h('Meus consultórios');
    echo '<p class="lead">Mantenha documentos, registros e identidade visual separados por endereço. Selecione a unidade antes de trabalhar.</p><div class="stack">';
    foreach($units as $unit){
        $on=(int)($active['id']??0)===(int)$unit['id'];
        $extra=od_profile_current($unit);
        echo '<section class="card"><h2>'.esc($unit['name']).'</h2><p>'.esc($extra['endereco']?:trim($unit['city'].' '.$unit['state'])).'</p>';
        if($on)echo '<span class="pill">Unidade atual</span> <a href="?page=dados-compartilhados">Editar cadastro</a>';
        else echo '<form method="post">'.token().'<input type="hidden" name="act" value="unit_switch"><input type="hidden" name="unit_id" value="'.(int)$unit['id'].'"><button type="submit">Acessar esta unidade</button></form>';
        echo '</section>';
    }
    if(count($units)<2){
        echo '<section class="card"><h2>Cadastrar outro consultório</h2><p>Informe CPF ou CNPJ conforme o cadastro desta unidade. Os dois são opcionais; não preencha os dois.</p><form method="post">'.token().'<input type="hidden" name="act" value="unit_create"><label>Nome do estabelecimento<input name="name" maxlength="180" required></label><div class="two"><label>CPF (pessoa física)<input name="cpf" maxlength="14" inputmode="numeric"></label><label>CNPJ (pessoa jurídica)<input name="cnpj" maxlength="18"></label></div><label>Endereço completo<input name="endereco" maxlength="255"></label><div class="two"><label>Cidade<input name="city" maxlength="120"></label><label>UF<input name="state" maxlength="2"></label></div><button type="submit">Cadastrar unidade</button></form></section>';
    }
    echo '</div>';foot();exit;
}
