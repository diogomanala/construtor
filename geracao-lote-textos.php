<?php
/**
 * Odonto em Dia | Geração em lote: banco de textos por cenário.
 * Textos administrativos montados a partir das respostas da clínica. Regras:
 * - não prescrevem parâmetros técnicos (tempo, temperatura, diluição, concentração, marca);
 * - o que a plataforma não sabe vira [CONFIRMAR: ...] para a clínica completar;
 * - não citam artigos nem afirmam conformidade, aprovação ou certificação;
 * - todo texto entra como sugestão pendente de conferência e revisão do RT.
 */
declare(strict_types=1);

/** Valores derivados das respostas, usados como trechos de frase. */
function od_gl_context(array $a, array $clinic, array $profile): array {
    $chairs=max(1,(int)($clinic['chairs']??1));
    $ex=is_array($a['extra']??null)?$a['extra']:[];
    $e=static fn(string $k):string=>trim((string)($ex[$k]??''));
    $equipeMap=['dentistas'=>'cirurgiões-dentistas','asb'=>'auxiliares de saúde bucal','tsb'=>'técnicos em saúde bucal','recepcao'=>'recepção','limpeza'=>'profissionais de limpeza'];
    $equipe=[];foreach((array)($a['equipe']??[]) as $k)if(isset($equipeMap[$k]))$equipe[]=$equipeMap[$k];
    if(!$equipe)$equipe=['cirurgiões-dentistas'];
    $equipeTxt=count($equipe)>1?implode(', ',array_slice($equipe,0,-1)).' e '.end($equipe):$equipe[0];
    $apoio=array_values(array_intersect(['asb','tsb'],(array)($a['equipe']??[])));
    $apoioTxt=$apoio?($apoio===['asb']?'ASB':($apoio===['tsb']?'TSB':'ASB e TSB')):'equipe assistencial';
    $coord=[
        'rt'=>'o responsável técnico (RT)',
        'gestor'=>'a gerência administrativa da clínica',
        'apoio'=>'o profissional de apoio designado pela clínica (ASB/TSB)',
    ][$a['coordenacao']??'rt']??'o responsável técnico (RT)';
    $local=[
        'fisica'=>'em pasta física identificada, guardada em local de acesso restrito na clínica',
        'digital'=>'em pasta digital com acesso restrito por usuário e cópia de segurança',
        'ambos'=>'em pasta física identificada na clínica e em cópia digital com acesso restrito',
    ][$a['registros']??'fisica']??'em pasta física identificada, guardada em local de acesso restrito na clínica';
    $revisao=[
        'anual'=>'anualmente e sempre que houver mudança de rotina, equipamento, produto ou equipe',
        'semestral'=>'a cada seis meses e sempre que houver mudança de rotina, equipamento, produto ou equipe',
        'mudanca'=>'sempre que houver mudança de rotina, equipamento, produto ou equipe [CONFIRMAR: periodicidade mínima de revisão definida pelo RT]',
    ][$a['revisao']??'anual']??'anualmente e sempre que houver mudança de rotina, equipamento, produto ou equipe';
    $ster=(string)($clinic['sterilization']??'interna');
    $proc=[
        'interna'=>'O processamento dos instrumentais é realizado na própria clínica.',
        'terceirizada'=>'O processamento dos instrumentais é realizado por empresa contratada [CONFIRMAR: nome da empresa e contrato vigente].',
        'mista'=>'Parte do processamento é realizada na clínica e parte por empresa contratada [CONFIRMAR: quais itens vão para a empresa e contrato vigente].',
    ][$ster]??'O processamento dos instrumentais é realizado na própria clínica.';
    $limpezaTerc=($a['limpeza']??'propria')==='terceirizada';
    $limpeza=$limpezaTerc
        ?($e('emp_limpeza')!==''?'pela empresa de limpeza contratada ('.$e('emp_limpeza').'), com acompanhamento da clínica':'pela empresa de limpeza contratada [CONFIRMAR: nome da empresa], com acompanhamento da clínica')
        :'pela equipe da própria clínica designada para a limpeza';
    $residuos=[
        'empresa'=>'A coleta externa dos resíduos de serviço de saúde é feita por empresa contratada [CONFIRMAR: nome da empresa, licença ambiental e frequência da coleta].',
        'publica'=>'A coleta externa é feita pelo serviço público municipal [CONFIRMAR: como a coleta de resíduos de serviço de saúde é solicitada e comprovada no município].',
        'definir'=>'[CONFIRMAR: quem faz a coleta externa dos resíduos de serviço de saúde, contrato e licença ambiental do prestador].',
    ][$a['residuos']??'definir']??'';
    if($e('emp_residuos')!=='' && ($a['residuos']??'definir')!=='publica')$residuos='A coleta externa dos resíduos de serviço de saúde é feita pela empresa contratada: '.$e('emp_residuos').'. O contrato e a licença ambiental do prestador ficam arquivados com os registros da clínica.';
    $agua=[
        'laboratorio'=>'As análises da água são feitas por laboratório contratado [CONFIRMAR: nome do laboratório, pontos coletados e frequência definida pelo RT].',
        'definir'=>'[CONFIRMAR: se a clínica contrata análise da água, qual laboratório e com que frequência, conforme definição do RT].',
    ][$a['agua']??'definir']??'';
    if($e('lab_agua')!=='')$agua='As análises da água são feitas pelo laboratório contratado: '.$e('lab_agua').'. Os pontos coletados e a frequência seguem a definição do RT.';
    $manut=[
        'empresa'=>'As manutenções são feitas por empresa contratada [CONFIRMAR: nome da empresa e equipamentos cobertos pelo contrato].',
        'autonomo'=>'As manutenções são feitas por técnico contratado sob demanda [CONFIRMAR: nome do técnico e forma de comprovação dos serviços].',
        'definir'=>'[CONFIRMAR: quem realiza as manutenções dos equipamentos e como os serviços são comprovados].',
    ][$a['manutencao']??'definir']??'';
    if($e('emp_manutencao')!=='')$manut='As manutenções dos equipamentos são feitas por: '.$e('emp_manutencao').'. Cada serviço é comprovado por ordem de serviço ou relatório.';
    $servicos=trim((string)($profile['servicos']??''));
    if($servicos===''){$sv=od_gl_services_text((array)($a['servicos']??[]));if($sv!=='')$servicos=$sv;}
    $xray=!empty($clinic['has_xray']);$sed=!empty($clinic['has_sedation']);
    return [
        'chairs'=>$chairs,
        'consultorios'=>$chairs===1?'o consultório':'os consultórios',
        'noCons'=>$chairs===1?'no consultório':'nos consultórios',
        'doCons'=>$chairs===1?'do consultório':'dos consultórios',
        'aoCons'=>$chairs===1?'ao consultório':'aos consultórios',
        'consultoriosN'=>$chairs===1?'1 consultório':$chairs.' consultórios',
        'equipe'=>$equipeTxt,
        'apoio'=>$apoioTxt,
        'coord'=>$coord,
        'aCoord'=>(str_starts_with($coord,'a ')?'à ':'ao ').substr($coord,2),
        'porCoord'=>(str_starts_with($coord,'a ')?'pela ':'pelo ').substr($coord,2),
        'Coord'=>od_gl_ucfirst($coord),
        'local'=>$local,
        'revisao'=>$revisao,
        'Revisao'=>od_gl_ucfirst($revisao),
        'ster'=>$ster,
        'proc'=>$proc,
        'temCme'=>$ster!=='terceirizada',
        'porLimpeza'=>$limpeza,
        'limpezaTerc'=>$limpezaTerc,
        'residuos'=>$residuos,
        'agua'=>$agua,
        'manut'=>$manut,
        'servicos'=>$servicos!==''?$servicos:'[CONFIRMAR: serviços efetivamente prestados na unidade]',
        'xray'=>$xray,
        'sed'=>$sed,
        'xraySent'=>$xray?' A clínica realiza radiologia odontológica, que entra no escopo deste documento [CONFIRMAR: tipo de equipamento e se o processamento das imagens é digital ou químico].':'',
        'sedSent'=>$sed?' A clínica realiza procedimentos com sedação, que exigem atenção específica neste documento [CONFIRMAR: tipo de sedação e profissionais habilitados].':'',
        'autoclave'=>$e('autoclave'),
        'emergencia'=>$e('emergencia'),
        'prestadores'=>array_filter([
            'coleta de resíduos'=>($a['residuos']??'')!=='publica'?$e('emp_residuos'):'',
            'manutenção de equipamentos'=>$e('emp_manutencao'),
            'análise de água'=>$e('lab_agua'),
            'limpeza'=>$limpezaTerc?$e('emp_limpeza'):'',
        ],static fn($v)=>$v!==''),
        'areas'=>($chairs===1?'consultório':'consultórios').', recepção, sanitários'.($ster!=='terceirizada'?', área de processamento de materiais':'').' e área de guarda de resíduos',
    ];
}
function od_gl_services_map(): array {
    return ['geral'=>'clínica geral','prevencao'=>'prevenção','orto'=>'ortodontia','endo'=>'endodontia','perio'=>'periodontia','implante'=>'implantes','protese'=>'prótese','estetica'=>'estética','odontoped'=>'odontopediatria','cirurgia'=>'cirurgia oral'];
}
function od_gl_services_text(array $keys): string {
    $map=od_gl_services_map();$out=[];foreach($keys as $k)if(is_string($k)&&isset($map[$k]))$out[]=$map[$k];
    if(!$out)return '';
    $t=count($out)>1?implode(', ',array_slice($out,0,-1)).' e '.end($out):$out[0];
    return od_gl_ucfirst($t);
}
function od_gl_ucfirst(string $s): string {return mb_strtoupper(mb_substr($s,0,1)).mb_substr($s,1);}

/**
 * Textos por documento e campo. Só os campos listados aqui são preenchidos.
 * Campos comuns dos POPs: setor, executor e frequencia.
 */
function od_gl_bank(array $x): array {
    $areas=$x['areas'];$reg=$x['local'];$coord=$x['coord'];$Coord=$x['Coord'];$rev=$x['revisao'];$Rev=$x['Revisao'];
    $pop=function(string $setor,string $executor,?string $freq=null)use($Rev):array{
        return ['setor'=>$setor,'executor'=>$executor,'frequencia'=>$freq??$Rev.', com revisão do RT.'];
    };
    $cme=$x['temCme']?'área de processamento de materiais da clínica':'área de recebimento e guarda dos materiais processados pela empresa contratada';
    $b=[];
    $b[1]=[
        'setor'=>'Toda a clínica: '.$areas.'.',
        'executor'=>$Coord.', com apoio da equipe.',
        'frequencia'=>'Na implantação. Depois, revisado '.$rev.'.',
        'guia_contexto'=>'Clínica com '.$x['consultoriosN'].'. Serviços: '.$x['servicos'].'. '.$x['proc'].$x['xraySent'].$x['sedSent'],
        'guia_pessoas'=>'Coordenação: '.$coord.'. Participam '.$x['equipe'].'. A revisão técnica final de cada documento cabe ao RT.',
        'guia_primeiros'=>'Sequência adotada: cadastro da clínica, Manual de Boas Práticas, POPs de higiene das mãos, EPI, limpeza e processamento de materiais, PGRSS e, em seguida, os planos.',
        'guia_marcos'=>'[CONFIRMAR: datas previstas para concluir cada etapa e responsável por acompanhar as pendências].',
    ];
    $b[2]=[
        'setor'=>'Toda a clínica: '.$areas.'.',
        'executor'=>$Coord.'.',
        'frequencia'=>$Rev.'.',
        'mapa_estrutura'=>'Clínica com '.$x['consultoriosN'].'. Serviços: '.$x['servicos'].'. '.$x['proc'].$x['xraySent'].$x['sedSent'],
        'mapa_aplicacao'=>'Frentes que se aplicam à unidade, a confirmar pelo RT: documentação e responsabilidades, limpeza, EPI, processamento de materiais, resíduos, água, equipamentos, segurança do paciente e capacitação'.($x['xray']?', radiologia':'').($x['sed']?', sedação e urgências':'').'.',
        'mapa_localizacao'=>'Os registros ficam '.$reg.'.',
        'mapa_pendencias'=>'Acompanhamento '.$x['porCoord'].'. [CONFIRMAR: pendências atuais, responsável e prazo de cada frente].',
    ];
    $b[3]=[
        'setor'=>'Toda a clínica: '.$areas.'.',
        'executor'=>'Toda a equipe: '.$x['equipe'].'.',
        'frequencia'=>$Rev.'.',
        'escopo'=>'Atendimento odontológico em '.$x['consultoriosN'].'. Serviços: '.$x['servicos'].'. '.$x['proc'].$x['xraySent'].$x['sedSent'],
        'governanca'=>'O responsável legal responde pela estrutura e pelos recursos da clínica. O RT responde pela orientação técnica e pela revisão dos documentos. A coordenação das rotinas do dia a dia fica com '.$coord.', com supervisão do RT. A equipe, formada por '.$x['equipe'].', executa as rotinas descritas nos POPs.',
        'evidencias'=>'Os registros e evidências ficam '.$reg.'. Cada registro traz data e responsável.',
        'capacitacao'=>'A equipe recebe orientação na admissão e sempre que um POP é atualizado, com registro de participação. [CONFIRMAR: quem conduz as orientações].',
    ];
    $b[4]=$pop('Recepção e '.$x['consultorios'].', nos momentos de cadastro, chamada e início do atendimento.','Recepção e profissionais que realizam o atendimento, cada um na sua etapa.')+[
        'ident_pontos'=>'A identificação é confirmada no cadastro, na chamada do paciente e antes de cada procedimento, usando pelo menos dois identificadores definidos pela clínica [CONFIRMAR: quais identificadores são usados].',
        'ident_responsavel'=>'A recepção confere os dados no cadastro. O profissional que atende confirma a identidade antes do procedimento.',
        'ident_divergencias'=>'Ao perceber divergência, o atendimento é pausado até a confirmação, e a ocorrência é comunicada '.$x['aCoord'].'.',
        'ident_evidencias'=>'Orientações e alterações desta rotina ficam '.$reg.'.',
    ];
    $b[5]=$pop('Consultórios, '.($x['temCme']?'área de processamento de materiais, ':'').'sanitários e demais pontos de higiene das mãos da clínica.','Toda a equipe: '.$x['equipe'].'.','Em todos os momentos de higiene das mãos previstos no protocolo adotado pela clínica.')+[
        'equipamentos_insumos'=>'Pia com sabonete líquido, papel-toalha e preparação alcoólica nos pontos de atendimento [CONFIRMAR: itens efetivamente disponíveis em cada ponto].',
        'maos_setores'=>'Atendimento clínico, manuseio de materiais'.($x['temCme']?', processamento de instrumentais':'').' e limpeza de superfícies.',
        'maos_recursos'=>'Pontos de higiene das mãos '.$x['noCons'].' [CONFIRMAR: localização de cada pia e dispensador].',
        'maos_orientacoes'=>'Orientação da equipe na admissão e na atualização deste POP, conduzida '.$x['porCoord'].'.',
        'maos_registros'=>'Verificações e orientações ficam registradas '.$reg.'.',
    ];
    $b[6]=$pop('Consultórios'.($x['temCme']?', área de processamento de materiais':'').', limpeza e manuseio de resíduos, conforme a avaliação de riscos.','Profissionais que usam EPI: '.$x['equipe'].'. Entrega e reposição controladas '.$x['porCoord'].'.')+[
        'epis'=>'Itens definidos pela avaliação de riscos de cada atividade, conforme orientação do RT [CONFIRMAR: lista de EPIs por função e atividade].',
        'entrega'=>'A entrega é registrada com data, item e assinatura do profissional. A reposição é solicitada '.$x['aCoord'].' sempre que houver desgaste ou dano.',
        'orientacoes'=>'Os profissionais recebem orientação sobre uso, retirada e guarda dos EPIs na admissão e na atualização deste POP.',
        'evidencias_epi'=>'Fichas de entrega e registros de orientação ficam '.$reg.'.',
    ];
    $b[7]=$pop('Ambientes da clínica: '.$areas.'.','A limpeza é feita '.$x['porLimpeza'].'. A limpeza das superfícies do equipo entre atendimentos é feita pela equipe assistencial.')+[
        'ambientes'=>'Pisos, bancadas, superfícies do equipo e cadeira, maçanetas, sanitários e recepção, '.$x['noCons'].' e áreas comuns.',
        'produtos'=>'[CONFIRMAR: produtos de limpeza e desinfecção utilizados, com registro e instruções de uso do fabricante].',
        'rotina_limpeza'=>'Limpeza das superfícies entre atendimentos e limpeza dos ambientes conforme o plano da clínica [CONFIRMAR: frequência de cada ambiente definida pelo RT].',
        'controle_limpeza'=>'Cada limpeza é registrada no controle de limpeza da plataforma, com data e responsável. Falhas são comunicadas '.$x['aCoord'].'.',
    ];
    $b[8]=$pop('Trajeto entre '.$x['consultorios'].' e a '.$cme.'.','Profissionais de apoio ('.$x['apoio'].').')+[
        'transport_origens'=>'Instrumentais usados '.$x['noCons'].'.',
        'transport_percurso'=>($x['temCme']?'Os materiais usados seguem em recipiente fechado e identificado até a área de processamento, sem passar pela recepção.':'Os materiais usados são acondicionados em recipiente fechado e identificado até a retirada pela empresa contratada.').' [CONFIRMAR: percurso real e tipo de recipiente].',
        'transport_equipe'=>'Transporte feito por '.$x['apoio'].', usando os EPIs definidos para a atividade.',
        'transport_desvios'=>'Quedas, vazamentos ou acidentes no transporte são registrados e comunicados '.$x['aCoord'].'.',
    ];
    $b[9]=$pop('Área de processamento de materiais.','Profissionais de apoio capacitados ('.$x['apoio'].').')+[
        'inspecao_materiais'=>'Instrumentais odontológicos reutilizáveis usados na clínica. '.$x['proc'],
        'inspecao_instrucao'=>'A limpeza e a inspeção seguem as instruções dos fabricantes dos instrumentais e dos produtos usados [CONFIRMAR: onde ficam essas instruções].',
        'inspecao_controle'=>'A conferência visual após a limpeza é feita por quem processa o material, com registro '.$reg.'.',
        'inspecao_desvios'=>'Material com sujidade, dano ou corrosão volta para limpeza ou é retirado de uso, com registro da ocorrência.',
    ];
    $b[10]=$pop('Área de processamento de materiais.','Profissionais de apoio capacitados ('.$x['apoio'].').')+[
        'embalagem_materiais'=>'[CONFIRMAR: tipo de embalagem usada, compatível com o equipamento de esterilização, conforme instruções do fabricante].',
        'embalagem_campos'=>'Cada pacote recebe identificação com data do processamento, responsável e identificação do ciclo ou lote [CONFIRMAR: campos usados na etiqueta].',
        'embalagem_rastreio'=>'A identificação do pacote liga o material ao registro do ciclo no controle de esterilização da plataforma.',
        'embalagem_desvios'=>'Pacote com embalagem danificada, úmida ou sem identificação volta para reprocessamento, com registro da ocorrência.',
    ];
    $b[11]=$pop('Área de processamento de materiais.','Profissionais capacitados para operar o equipamento ('.$x['apoio'].'), com supervisão do RT.')+[
        'equipamento'=>$x['autoclave']!==''?'Autoclave: '.$x['autoclave'].'.':'[CONFIRMAR: marca, modelo e número de série da autoclave].',
        'processo'=>'O ciclo segue as instruções do fabricante do equipamento e a rotina definida pelo RT [CONFIRMAR: ciclos utilizados conforme o manual].',
        'monitoramento'=>'Cada ciclo é acompanhado pelos indicadores definidos pelo RT [CONFIRMAR: indicadores usados e frequência de cada um].',
        'registros'=>'Os ciclos são registrados no controle de esterilização da plataforma. A liberação do material é feita pelo profissional responsável pelo processamento, conforme os critérios definidos pelo RT.',
    ];
    $b[12]=$pop('Área de guarda dos materiais processados.','Profissionais de apoio ('.$x['apoio'].').')+[
        'armazen_areas'=>'Armário ou área fechada, limpa e seca, exclusiva para materiais processados [CONFIRMAR: local de guarda].',
        'armazen_ident'=>'Os pacotes mantêm a etiqueta do processamento até o uso.',
        'armazen_controle'=>'O material mais antigo é usado primeiro. Pacotes são conferidos antes do uso quanto à integridade e identificação.',
        'armazen_ocorr'=>'Pacote danificado, úmido ou sem identificação é retirado e reprocessado, com registro.',
    ];
    $b[13]=$pop('Área de processamento de materiais, somente para itens em que a desinfecção é o método indicado.','Profissionais de apoio capacitados ('.$x['apoio'].'), com supervisão do RT.')+[
        'desinf_escopo'=>'[CONFIRMAR: quais itens passam por desinfecção em vez de esterilização, conforme avaliação do RT].',
        'desinf_referencia'=>'[CONFIRMAR: produto usado, registro e local onde ficam as instruções do fabricante].',
        'desinf_registros'=>'A execução é registrada com data, item e responsável, '.$reg.'.',
        'desinf_anomalias'=>'Ocorrências são comunicadas '.$x['aCoord'].'. Nenhum parâmetro é alterado sem orientação do fabricante e do RT.',
    ];
    $b[14]=$pop('Consultórios'.($x['temCme']?', área de processamento de materiais':'').' e área de guarda de resíduos.','Toda a equipe na separação. Guarda e entrega para coleta '.$x['porLimpeza'].'.')+[
        'residuos_origens'=>'Resíduos gerados '.$x['noCons'].($x['temCme']?' e na área de processamento':'').', conforme os grupos identificados no PGRSS da clínica.'.($x['xray']?' Incluir os resíduos da radiologia, se houver processamento químico.':''),
        'residuos_coletores'=>'Coletores identificados para cada tipo de resíduo, com recipiente rígido para perfurocortantes [CONFIRMAR: coletores usados em cada ambiente].',
        'residuos_coleta'=>$x['residuos'],
        'residuos_ocorrencias'=>'Comprovantes de coleta e destinação ficam '.$reg.'. Acidentes e vazamentos são registrados e comunicados '.$x['aCoord'].'.',
    ];
    $b[15]=$pop('Toda a clínica.','Profissional exposto e '.$coord.'.','Imediatamente após qualquer exposição. A rotina é revisada '.$rev.'.')+[
        'exposicao_canais'=>$x['emergencia']!==''?'Serviço de referência para atendimento após exposição: '.$x['emergencia'].'.':'[CONFIRMAR: serviço de saúde de referência para atendimento após exposição e telefone de contato].',
        'exposicao_papeis'=>'O profissional exposto comunica o ocorrido imediatamente '.$x['aCoord'].', que orienta o encaminhamento ao serviço de referência.',
        'exposicao_registro'=>'A ocorrência é registrada com data, atividade e encaminhamento, em registro de acesso restrito, sem expor dados de pacientes.',
        'exposicao_revisao'=>$Coord.' acompanha o encaminhamento até a conclusão e revisa a rotina quando necessário.',
    ];
    $b[16]=$pop('Toda a clínica, com atenção '.$x['aoCons'].'.','Toda a equipe, conforme atribuições definidas no plano.')+[
        'urgencia_cenarios'=>'Intercorrências compatíveis com os atendimentos realizados na clínica, conforme avaliação do RT.'.($x['sed']?' Inclui as situações ligadas aos procedimentos com sedação.':'').' [CONFIRMAR: cenários definidos pelo RT].',
        'urgencia_equipe'=>'O cirurgião-dentista conduz o primeiro atendimento. A equipe de apoio aciona o serviço de emergência e organiza o espaço.',
        'urgencia_contatos'=>$x['emergencia']!==''?'Serviço de referência para emergências: '.$x['emergencia'].'. [CONFIRMAR: local do kit de emergência].':'[CONFIRMAR: local do kit de emergência, telefones do serviço de emergência e do hospital de referência].',
        'urgencia_evidencias'=>'Treinamentos e conferências do kit de emergência ficam registrados '.$reg.'.',
    ];
    $b[17]=$pop('Toda a clínica.','Toda a equipe comunica. A análise fica com '.$coord.'.')+[
        'incidentes_canal'=>'Qualquer profissional comunica incidentes e situações de risco '.$x['aCoord'].', verbalmente e por registro escrito.',
        'incidentes_responsaveis'=>$Coord.' recebe, analisa e define as ações, com participação do RT.',
        'incidentes_providencias'=>'Cada ocorrência é registrada com data, descrição, ação definida, responsável e prazo, '.$reg.'.',
        'incidentes_revisao'=>'Mudanças de rotina decorrentes das análises são comunicadas à equipe e incorporadas aos POPs na revisão seguinte.',
    ];
    $b[18]=$pop('Pontos de uso de água dos equipos e da área de processamento.','[CONFIRMAR: responsável pela coleta das amostras e pela manutenção dos reservatórios].')+[
        'agua_pontos_pop'=>'Saídas de água dos equipos '.$x['doCons'].($x['temCme']?' e pontos da área de processamento':'').' [CONFIRMAR: pontos efetivamente monitorados].',
        'agua_referencia_pop'=>$x['agua'],
        'agua_resultados_pop'=>'Os laudos ficam '.$reg.' e são conferidos '.$x['porCoord'].'.',
        'agua_desvios_pop'=>'Resultado fora do esperado é comunicado ao RT, que define as ações. As ações ficam registradas junto ao laudo.',
    ];
    $svc=array_values(array_filter([
        $x['ster']!=='interna'?'processamento de materiais':'',
        $x['limpezaTerc']?'limpeza':'',
        'coleta de resíduos','manutenção de equipamentos','análise de água',
    ]));
    $faltam=array_values(array_filter($svc,static fn($k)=>!isset($x['prestadores'][$k])));
    $nomeados=array_map(static fn($k)=>$x['prestadores'][$k].' ('.$k.')',array_values(array_filter($svc,static fn($k)=>isset($x['prestadores'][$k]))));
    $b[19]=$pop('Gestão administrativa da clínica.',$Coord.'.')+[
        'terceiros_servicos'=>($nomeados?'Prestadores contratados: '.implode('; ',$nomeados).'.':'').($faltam?($nomeados?' ':'').'Serviços contratados, a confirmar: '.implode('; ',$faltam).'. [CONFIRMAR: '.($nomeados?'nome dos demais prestadores':'nomes dos prestadores').'].':''),
        'terceiros_requisitos'=>'Para cada prestador: contrato vigente e documentos exigidos para o serviço, como licenças e comprovantes [CONFIRMAR: documentos exigidos de cada prestador].',
        'terceiros_gestao'=>$Coord.' confere os contratos e solicita os comprovantes.',
        'terceiros_pendencias'=>'Os vencimentos de contratos e licenças são controlados em lista única, conferida '.$rev.'.',
    ];
    $b[20]=$pop('Toda a clínica.',$Coord.'.')+[
        'ciencia_publico'=>'Toda a equipe: '.$x['equipe'].'.',
        'ciencia_conteudos'=>'POPs e planos da clínica, na versão vigente salva na plataforma.',
        'ciencia_evidencias'=>'Lista de presença e termo de ciência assinados, guardados '.$reg.'.',
        'ciencia_atualizacao'=>'Sempre que um POP muda, a equipe recebe nova orientação e assina nova ciência.',
    ];
    $b[21]=$pop('Todos os ambientes com equipamentos.',$Coord.'.')+[
        'inventario'=>'Inventário com equipamento, identificação, local e situação, guardado '.$reg.' [CONFIRMAR: lista de equipamentos].',
        'cronograma'=>'Manutenção conforme recomendação de cada fabricante [CONFIRMAR: periodicidade de cada equipamento].',
        'prestadores'=>$x['manut'],
        'evidencia_manut'=>'Ordens de serviço e relatórios são registrados no controle de manutenção da plataforma. Equipamento com falha é identificado e retirado de uso até o reparo.',
    ];
    $b[22]=$pop('Toda a clínica.',$Coord.'.')+[
        'psp_governanca'=>'A segurança do paciente é coordenada '.$x['porCoord'].', com participação de '.$x['equipe'].'.',
        'psp_riscos'=>'Riscos acompanhados: identificação do paciente, infecções, quedas, intercorrências clínicas e falhas de equipamentos.'.($x['sed']?' Inclui também os riscos dos procedimentos com sedação.':'').' [CONFIRMAR: outros riscos levantados pela equipe].',
        'psp_notificacao'=>'Incidentes são comunicados e registrados conforme o POP de vigilância de incidentes da clínica.',
        'psp_acoes'=>'Cada ação tem responsável e prazo, acompanhados '.$x['porCoord'].' e revisados '.$rev.'.',
    ];
    $b[23]=$pop('Toda a clínica.',$Coord.'.')+[
        'iras_escopo'=>'Atendimento odontológico em '.$x['consultoriosN'].', higiene das mãos, EPI, limpeza, '.($x['temCme']?'processamento de materiais na clínica':'recebimento de materiais processados por empresa contratada').' e resíduos.',
        'iras_responsaveis'=>'Execução pela equipe ('.$x['equipe'].'). Monitoramento '.$x['porCoord'].'. Revisão técnica pelo RT.',
        'iras_evidencias'=>'Registros de limpeza, esterilização, EPI e capacitação, mantidos na plataforma e '.$reg.'.',
        'iras_revisao'=>'Desvios são registrados, corrigidos e analisados pelo RT, com revisão do plano '.$rev.'.',
    ];
    $b[24]=$pop('Toda a clínica, com foco '.$x['noCons'].' e na área de guarda de resíduos.',$Coord.'.')+[
        'geracao'=>'Resíduos gerados '.$x['noCons'].($x['temCme']?' e na área de processamento':'').', recepção e sanitários.'.($x['xray']?' Inclui resíduos da radiologia, conforme o tipo de processamento das imagens.':'').' [CONFIRMAR: grupos de resíduos presentes em cada ambiente].',
        'segregacao'=>'Separação no momento da geração, em coletores identificados, e guarda em local exclusivo até a coleta [CONFIRMAR: coletores e local de guarda].',
        'coleta'=>$x['residuos'],
        'registro'=>'Contrato, licenças do prestador e comprovantes de coleta e destinação ficam '.$reg.'.',
    ];
    $b[25]=$pop('Todos os ambientes com equipamentos e tecnologias.',$Coord.'.')+[
        'pgts_inventario'=>'Inventário atualizado de equipamentos e tecnologias, guardado '.$reg.'.',
        'pgts_responsavel'=>$Coord.' acompanha aquisição, uso, manutenção e desativação, com revisão técnica do RT.',
        'pgts_manutencao'=>'Manutenções e verificações são registradas no controle de manutenção da plataforma. '.$x['manut'],
        'pgts_eventos'=>'Equipamento com falha é retirado de uso, identificado e só volta após reparo comprovado.'.($x['xray']?' Equipamentos de radiologia seguem também as regras específicas de proteção radiológica, a confirmar pelo RT.':''),
    ];
    $b[26]=$pop('Pontos de uso de água da clínica.',$Coord.'.')+[
        'agua_pontos'=>'Saídas de água dos equipos '.$x['doCons'].($x['temCme']?' e pontos da área de processamento':'').' [CONFIRMAR: pontos monitorados].',
        'agua_criterios'=>'[CONFIRMAR: parâmetros e referências definidos pelo RT para avaliar a água].',
        'agua_rotina'=>$x['agua'],
        'agua_acao'=>'Os laudos ficam '.$reg.'. Resultados fora do esperado são levados ao RT, que define as ações.',
    ];
    $b[27]=$pop('Toda a equipe.',$Coord.'.')+[
        'edu_necessidades'=>'Temas prioritários: higiene das mãos, EPI, limpeza, '.($x['temCme']?'processamento de materiais, ':'').'resíduos, identificação do paciente e urgências'.($x['sed']?', incluindo sedação':'').'.',
        'edu_programacao'=>'[CONFIRMAR: datas previstas, responsável por cada tema e participantes].',
        'edu_evidencias'=>'Listas de presença e materiais usados ficam '.$reg.'.',
        'edu_acompanhamento'=>'O plano é revisado '.$rev.', incluindo novos temas levantados pela equipe.',
    ];
    $b[28]=$pop('Todos os ambientes com equipamentos.',$Coord.'.')+[
        'manut_inventario'=>'Equipamentos do inventário da clínica, incluindo cadeiras e equipos '.$x['doCons'].($x['temCme']?', autoclave':'').', compressor'.($x['xray']?', aparelho de raio X':'').' [CONFIRMAR: lista completa].',
        'manut_programacao'=>'Conforme recomendação de cada fabricante [CONFIRMAR: periodicidade por equipamento].',
        'manut_prestadores'=>$x['manut'].' Relatórios e comprovantes ficam '.$reg.'.',
        'manut_pendencias'=>'Falhas são registradas no controle de manutenção da plataforma. O equipamento sai de uso até o reparo.',
    ];
    $b[29]=$pop('Recepção, consultórios e áreas de apoio que usam formulários.',$Coord.'.')+[
        'formularios_tipos'=>'Formulários adotados: controle de limpeza, esterilização, entrega de EPI, manutenção, ciência da equipe e registro de incidentes [CONFIRMAR: outros formulários usados].',
        'formularios_preench'=>'Cada formulário é preenchido por quem executa a atividade e conferido '.$x['porCoord'].'.',
        'formularios_guarda'=>'Os formulários ficam '.$reg.'. Registros com dados de saúde têm acesso restrito.',
        'formularios_revisao'=>'Os modelos são revisados '.$rev.', e a nova versão é comunicada à equipe.',
    ];
    $b[30]=$pop('Toda a clínica.',$Coord.'.')+[
        'termo_publico'=>'Toda a equipe: '.$x['equipe'].'.',
        'termo_versoes'=>'POPs e planos na versão vigente salva na plataforma.',
        'termo_comunicacao'=>'Apresentação dos documentos à equipe, com espaço para dúvidas, conduzida '.$x['porCoord'].'.',
        'termo_comprovantes'=>'Termos assinados ficam '.$reg.'.',
    ];
    return $b;
}
