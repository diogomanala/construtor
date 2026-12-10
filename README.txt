ODONTO EM DIA | ESTADO TÉCNICO | 06/11/2026
Projeto isolado: https://odontonegocios.com/rdc/
GitHub: diogomanala/construtor, branch odonto-em-dia-hostinger.
Nunca modificar main (outro projeto) nem os arquivos do site principal.

ENTREGÁVEL
- 30 modelos de referência (18 POPs, 7 planos, 2 SDBPF, 2 formulários, 1 guia).
- DocSystem Premium com biblioteca, preenchimento guiado, prévia visual, histórico e edição dentro da plataforma.
- Os 30 modelos possuem roteiros de campos e mapas visuais individualizados: seis casos diretamente no motor, seis planos em document-plan-config.php e os demais 18 em data/document-guides.json. Em documentos recém-especializados os campos legados permanecem acessíveis.
- Registros operacionais: esterilização, limpeza de ambientes, manutenção e entrega de EPI.
- Não depender de download de ZIP, DOCX, PDF ou Canva para a experiência principal.
- Conteúdo técnico são MINUTAS de referência; NÃO existe aprovação automática ou certificação sanitária. Revisão pelo RT e jurídica quando pertinente permanece pendente.

ARQUITETURA
- PHP 8.2 na Hostinger. Dados locais em SQLite dentro de /rdc/data, protegidos por .htaccess.
- Arquivos-chave: index.php, document-engine.php, document-plan-config.php, data/document-guides.json, document-engine.css/js, operational-records.php, payments.php e webhook.php.
- O cadastro piloto existente cria apenas a primeira conta proprietária com convite exclusivo e senha definida pelo usuário. Após cadastro, cria clínica fictícia, inicia a sessão e abre a biblioteca. NÃO há perfil admin com painel de usuários separado.
- Pagamento: Mercado Pago Orders + webhook; proprietário informou configurar chaves externas. Não consta QA de compra real e ativação confirmados no checkpoint.
- Credenciais e segredos permanecem fora do webroot, nunca no código ou no Notion.
- Diretório /rdc/data/ não pode ser sobrescrito ou apagado durante deploy.

QA
- Testes CLI locais: tests/ops-smoke.php, tests/tenant-regression.php, tests/document-history-regression.php e tests/plan-config-regression.php. Simulação NÃO equivale a E2E na produção.
- Testes de login com duas clínicas, persistência em produção, permissões, Mercado Pago e documentos precisam de validação autenticada.
- Detalhes e limitações: docs/DOCSYSTEM-PREMIUM-V1-STATUS.md e docs/QA-ACESSO-CLINICAS.md.
- Cérebro privado no Notion: https://app.notion.com/p/410739c88b0a81f8a436d82129ff205a

OBSERVAÇÃO
O preço anunciado é R$ 67, com acesso online de 12 meses; Autoinspeção 360 opcional R$ 37. Confirmar o estado comercial antes de mudar preços.

GERAÇÃO EM LOTE E REFINAR COM IA (10/12/2026, branch geracao-lote-pendente)
- ?page=gerar-documentos: entrevista de 12 perguntas; preenche só campos vazios dos 30 modelos com textos por cenário (geracao-lote-textos.php). Sem IA. Campos gerados ficam em fields_json._auto e exigem "Conferi". Demonstração pública sem gravação: ?page=demo-geracao.
- Refinar com IA (ia-refinar.php): upsell de R$ 27 (od_upsell_orders, separado do pedido do kit; webhook.php sincroniza). Modelo gpt-6-luna, chave OPENAI_API_TOKEN (ou OD_OPENAI_KEY) em odonto-env.php. Identificadores removidos antes do envio; respostas com termos de aprovação ou números novos são bloqueadas. Limite 40/dia por clínica. Desligar: OD_AI_REFINE_ENABLED='0'. Status da chave (só proprietário): ?page=ia-status.
- Teste: php tests/geracao-lote-regression.php
