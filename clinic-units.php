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
const OD_UNITS_UF=['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
/** Aceita CPF digitado com ou sem pontuação e devolve no formato 000.000.000-00 (ou o texto original se não tiver 11 dígitos). */
function od_units_norm_cpf(string $cpf):string {
    $d=preg_replace('/\D/','',$cpf)??'';
    if($d==='')return '';
    return strlen($d)===11?substr($d,0,3).'.'.substr($d,3,3).'.'.substr($d,6,3).'-'.substr($d,9,2):$cpf;
}
function od_units_norm_cnpj(string $cnpj):string {
    $d=preg_replace('/\D/','',$cnpj)??'';
    if($d==='')return '';
    return strlen($d)===14?substr($d,0,2).'.'.substr($d,2,3).'.'.substr($d,5,3).'/'.substr($d,8,4).'-'.substr($d,12,2):$cnpj;
}
function od_units_create_record(PDO $db,int $uid,string $name,string $cnpj,string $cpf,string $address,string $city,string $state):int {
    $cpf=od_units_norm_cpf($cpf);$cnpj=od_units_norm_cnpj($cnpj);
    if($name==='')throw new InvalidArgumentException('Informe o nome do estabelecimento.');
    if($cpf!==''&&$cnpj!=='')throw new InvalidArgumentException('Preencha só um documento: CPF (pessoa física) ou CNPJ (pessoa jurídica). Deixe o outro em branco.');
    if(!od_units_valid_cpf($cpf))throw new InvalidArgumentException('O CPF informado não é válido. Confira os 11 números.');
    if($cnpj!==''&&strlen(preg_replace('/\D/','',$cnpj)??'')!==14)throw new InvalidArgumentException('O CNPJ precisa ter 14 números. Confira o que foi digitado.');
    if($state!==''&&!in_array($state,OD_UNITS_UF,true))throw new InvalidArgumentException('Escolha a UF na lista (ex.: SP, GO).');
    $db->beginTransaction();
    try {
        $q=$db->prepare('SELECT COUNT(*) FROM clinics WHERE user_id=?');$q->execute([$uid]);
        if((int)$q->fetchColumn()>=2)throw new DomainException('Esta conta permite cadastrar até duas unidades.');
        $q=$db->prepare('INSERT INTO clinics(user_id,name,cnpj,city,state,chairs) VALUES(?,?,?,?,?,1)');
        $q->execute([$uid,$name,$cnpj,$city,$state]);$id=(int)$db->lastInsertId();
        $q=$db->prepare('INSERT OR REPLACE INTO od_clinic_shared_profile(clinic_id,fields_json) VALUES(?,?)');
        $q->execute([$id,json_encode(['cpf'=>$cpf,'endereco'=>$address],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
        $db->commit();return $id;
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
}
function od_units_create():never {
    $v=[];
    foreach(['name'=>180,'cnpj'=>18,'cpf'=>14,'endereco'=>255,'city'=>120,'state'=>2] as $k=>$max){
        $raw=$_POST[$k]??'';if(!is_string($raw)){http_response_code(400);exit('Dados inválidos.');}
        $v[$k]=trim(strip_tags($raw));
    }
    $_SESSION['od_unit_form']=$v;
    $labels=['name'=>'Nome do estabelecimento','cnpj'=>'CNPJ','cpf'=>'CPF','endereco'=>'Endereço','city'=>'Cidade','state'=>'UF'];
    foreach(['name'=>180,'cnpj'=>18,'cpf'=>14,'endereco'=>255,'city'=>120,'state'=>2] as $k=>$max){
        if(mb_strlen($v[$k])>$max){flash('O campo '.$labels[$k].' passou do limite de '.$max.' caracteres.');redirect('?page=unidades');}
    }
    try{
        $id=od_units_create_record(od_profile_schema(),(int)user(),$v['name'],$v['cnpj'],$v['cpf'],$v['endereco'],$v['city'],mb_strtoupper($v['state']));
        unset($_SESSION['od_unit_form']);od_units_set_active($id);flash('Nova unidade cadastrada. Configure os dados e o perfil operacional.');redirect('?page=dados-compartilhados');
    }catch(InvalidArgumentException|DomainException $e){flash($e->getMessage());}
    catch(Throwable $e){error_log('[Odonto] Falha ao cadastrar unidade (usuario '.(int)user().'): '.get_class($e).' '.$e->getMessage());flash('Não foi possível cadastrar a unidade por um erro do sistema. Nossa equipe foi avisada; se continuar, fale com o suporte.');}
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
        $old=is_array($_SESSION['od_unit_form']??null)?$_SESSION['od_unit_form']:[];unset($_SESSION['od_unit_form']);
        $o=static fn(string $k):string=>esc((string)($old[$k]??''));
        $uf='<option value="">Selecione</option>';
        foreach(OD_UNITS_UF as $sigla)$uf.='<option value="'.$sigla.'"'.(($old['state']??'')===$sigla?' selected':'').'>'.$sigla.'</option>';
        echo '<section class="card"><h2>Cadastrar outro consultório</h2><p>Sua compra permite até duas unidades na mesma conta. Informe o CPF <strong>ou</strong> o CNPJ desta unidade (os dois são opcionais; não preencha os dois).</p><form method="post">'.token().'<input type="hidden" name="act" value="unit_create"><label>Nome do estabelecimento<input name="name" maxlength="180" required value="'.$o('name').'"></label><div class="two"><label>CPF (pessoa física)<input name="cpf" maxlength="14" inputmode="numeric" placeholder="000.000.000-00" value="'.$o('cpf').'"></label><label>CNPJ (pessoa jurídica)<input name="cnpj" maxlength="18" placeholder="00.000.000/0000-00" value="'.$o('cnpj').'"></label></div><label>Endereço completo<input name="endereco" maxlength="255" value="'.$o('endereco').'"></label><div class="two"><label>Cidade<input name="city" maxlength="120" value="'.$o('city').'"></label><label>UF<select name="state">'.$uf.'</select></label></div><button type="submit">Cadastrar unidade</button></form></section>';
    } else {
        echo '<section class="card"><h2>Limite de unidades atingido</h2><p>Esta conta já tem as duas unidades permitidas pela compra. Para mudar o nome ou os dados de uma delas, acesse a unidade e clique em “Editar cadastro”. Se precisar de mais unidades, fale com o suporte.</p></section>';
    }
    echo '</div>';foot();exit;
}
