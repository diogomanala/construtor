# Only for disposable CI checkout. Never run against production.
import sqlite3, subprocess, pathlib, urllib.request, urllib.parse, http.cookiejar, re, time
root=pathlib.Path.cwd()
dbpath=root/'data'/'odonto_em_dia.sqlite'
assert not dbpath.exists(), 'Refusing to overwrite database'
pw='UnitQA-Password-2026!'
hashed=subprocess.check_output(['php','-r','echo password_hash($argv[1], PASSWORD_DEFAULT);',pw],text=True)
db=sqlite3.connect(dbpath)
db.executescript("""CREATE TABLE users(id INTEGER PRIMARY KEY,email TEXT UNIQUE NOT NULL,password TEXT NOT NULL,created_at TEXT DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE clinics(id INTEGER PRIMARY KEY,user_id INTEGER NOT NULL,name TEXT NOT NULL,cnpj TEXT DEFAULT '',city TEXT DEFAULT '',state TEXT DEFAULT '',rt_name TEXT DEFAULT '',rt_cro TEXT DEFAULT '',chairs INTEGER DEFAULT 1,has_xray INTEGER DEFAULT 0,has_sedation INTEGER DEFAULT 0,sterilization TEXT DEFAULT 'interna',created_at TEXT DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE od_entitlements(user_id INTEGER PRIMARY KEY,order_id TEXT NOT NULL,addon INTEGER NOT NULL DEFAULT 0,status TEXT NOT NULL DEFAULT 'active',started_at TEXT DEFAULT CURRENT_TIMESTAMP,expires_at TEXT);
INSERT INTO clinics(id,user_id,name,cnpj,city,state) VALUES (1,10,'Unidade Original','12345678000199','Rio','RJ'),(2,20,'Unidade Externa','','Rio','RJ');
INSERT INTO od_entitlements(user_id,order_id) VALUES(10,'qa1'),(20,'qa2'),(30,'qa3');""")
db.executemany('INSERT INTO users(id,email,password) VALUES(?,?,?)',[(i,f'qa{i}@example.test',hashed) for i in (10,20,30)])
db.commit()
base='http://127.0.0.1:8765/rdc/'
webroot=pathlib.Path('/tmp/odonto-http-qa')
webroot.mkdir(exist_ok=False)
(webroot/'rdc').symlink_to(root,target_is_directory=True)
log=open('/tmp/odonto-http-qa.log','w')
srv=subprocess.Popen(['php','-S','127.0.0.1:8765','-t',str(webroot)],stdout=log,stderr=log)
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def get(c,page):
    with c.open(base+'?'+page,timeout=15) as r:return r.read().decode()
def post(c,data,expected=200):
    req=urllib.request.Request(base,urllib.parse.urlencode(data).encode())
    try:
        with c.open(req,timeout=15) as r:
            assert r.status==expected,(r.status,expected)
            return r.read().decode()
    except urllib.error.HTTPError as e:
        assert e.code==expected,(e.code,expected,e.read().decode())
        return e.read().decode()
def csrf(html):
    m=re.search(r'name="csrf" value="([^"]+)"',html);assert m,'missing csrf';return m.group(1)
def login(c,i):
    return post(c,{'act':'login','csrf':csrf(get(c,'page=entrar')),'email':f'qa{i}@example.test','password':pw})
def check(x,msg):
    assert x,msg
    print('PASS:',msg,flush=True)
try:
    time.sleep(0.7)
    a,b,c=client(),client(),client()
    login(a,10)
    original=get(a,'page=unidades')
    check('Unidade Original' in original and 'Unidade Externa' not in original,'existing account and isolation')
    old=csrf(original)
    created=post(a,{'act':'unit_create','csrf':old,'name':'Unidade CPF','cpf':'529.982.247-25','cnpj':'','endereco':'Rua B','city':'Rio','state':'RJ'})
    second=db.execute("SELECT id FROM clinics WHERE user_id=10 AND name='Unidade CPF'").fetchone()[0]
    check('Unidade CPF' in created and '529.982.247-25' in created,'second clinic opens own CPF profile')
    post(a,{'act':'task','csrf':old,'number':'1','status':'concluido'},403)
    check(True,'stale form rejected')
    current=get(a,'page=unidades')
    post(a,{'act':'unit_switch','csrf':csrf(current),'unit_id':2},403)
    check(True,'foreign clinic cannot be selected')
    body='<h2>Minuta de teste</h2><p>Este é um documento de teste em ambiente isolado, para verificar o histórico de cada unidade.</p>'
    editor=get(a,'page=editar&id=3')
    check('Unidade CPF' in editor and '529.982.247-25' in editor,'CPF unit editor renders')
    post(a,{'act':'premium_save','csrf':csrf(editor),'id':3,'body_html':body,'stage':'rascunho'})
    check(db.execute('SELECT version FROM od_documents WHERE clinic_id=? AND template_id=3',(second,)).fetchone()==(1,),'second unit saves version')
    original=post(a,{'act':'unit_switch','csrf':csrf(get(a,'page=unidades')),'unit_id':1})
    check('Unidade Original' in original,'switch back')
    editor=get(a,'page=editar&id=3')
    check('Unidade Original' in editor and '529.982.247-25' not in editor,'original editor remains separate')
    post(a,{'act':'premium_save','csrf':csrf(editor),'id':3,'body_html':body+'<p>Original</p>','stage':'rascunho'})
    check(db.execute('SELECT version FROM od_documents WHERE clinic_id=1 AND template_id=3').fetchone()==(1,),'original version independent')
    login(b,20)
    check('Unidade Original' not in get(b,'page=unidades'),'other buyer cannot list units')
    login(c,30)
    onboarding=get(c,'page=diagnostico')
    check('CPF (pessoa física)' in onboarding,'onboarding supports CPF')
    response=post(c,{'act':'clinic','csrf':csrf(onboarding),'name':'Autonomo QA','cpf':'529.982.247-25','cnpj':'','city':'Rio','state':'RJ','chairs':'1','sterilization':'interna','rt_name':'RT QA','rt_cro':'CRO QA'})
    check('Autonomo QA' in response and '529.982.247-25' in get(c,'page=dados-compartilhados'),'new customer CPF onboarding')
finally:
    srv.terminate();srv.wait(timeout=5);log.close()
    print(pathlib.Path('/tmp/odonto-http-qa.log').read_text()[-3500:])
