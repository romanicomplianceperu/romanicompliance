import sys
COURSES = {
 'mercantil': dict(name='Derecho Mercantil II', sub='Sociedades', win='7:30 a 9:00 a. m.'),
 'informatico': dict(name='Derecho Informático', sub='', win='10:30 a 12:00 m.'),
}
def bar(x,y,w,h=11,c='#CBD3E3'): return f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{h/2}" fill="{c}"/>'
def mock():
    s=[]
    # window frame
    s.append('<rect x="0" y="0" width="900" height="640" rx="18" fill="#fff" stroke="#C9D2E6" stroke-width="2"/>')
    s.append('<path d="M0 18a18 18 0 0 1 18-18h864a18 18 0 0 1 18 18v52H0z" fill="#F4F6FB"/><line x1="0" y1="70" x2="900" y2="70" stroke="#DCE2F0" stroke-width="2"/>')
    s.append(bar(26,22,230,13,'#0B1730')+bar(26,44,150,9,'#AAB4CB'))
    s.append('<rect x="366" y="20" width="150" height="34" rx="17" fill="#EAF0FB"/><text x="441" y="43" text-anchor="middle" font-size="14" font-weight="700" fill="#0B1730">0 de 15 respondidas</text>')
    s.append('<rect x="530" y="20" width="122" height="34" rx="17" fill="#EAF0FB"/><text x="591" y="43" text-anchor="middle" font-size="14" font-weight="700" fill="#0B1730">Inactividad: 3 s</text>')
    s.append('<rect x="664" y="20" width="112" height="34" rx="17" fill="#FADCDC"/><text x="720" y="43" text-anchor="middle" font-size="14" font-weight="800" fill="#B3262E">Incidencias: 1</text>')
    s.append('<rect x="790" y="17" width="88" height="40" rx="20" fill="#0B1730"/><text x="834" y="43" text-anchor="middle" font-size="16" font-weight="800" fill="#fff">0:44:16</text>')
    # part I
    s.append('<text x="30" y="112" font-size="21" font-weight="800" fill="#0B1730">Parte I · Opción múltiple</text>')
    s.append(bar(30,126,360,9))
    s.append('<rect x="30" y="148" width="840" height="214" rx="14" fill="#fff" stroke="#DCE2F0" stroke-width="2"/>')
    s.append('<text x="50" y="176" font-size="11.5" font-weight="800" letter-spacing="1" fill="#1F4FD8">PREGUNTA 1</text>')
    s.append(bar(50,190,760,13,'#2B3752')+bar(50,212,420,13,'#2B3752'))
    for i,w in enumerate([560,620,470,540]):
        y=238+i*30
        s.append(f'<rect x="50" y="{y}" width="800" height="26" rx="9" fill="#fff" stroke="#DCE2F0" stroke-width="1.6"/><circle cx="68" cy="{y+13}" r="6" fill="none" stroke="#8F9BB5" stroke-width="1.6"/>'+bar(88,y+8,w,10,'#CBD3E3'))
    # part II
    s.append('<text x="30" y="404" font-size="21" font-weight="800" fill="#0B1730">Parte II · Listas desplegables</text>')
    s.append('<rect x="30" y="420" width="840" height="92" rx="14" fill="#fff" stroke="#DCE2F0" stroke-width="2"/>')
    s.append('<text x="50" y="446" font-size="11.5" font-weight="800" letter-spacing="1" fill="#1F4FD8">PREGUNTA 6</text>')
    x=50
    for t in [('t',150),('s',96),('t',120),('s',96),('t',90),('s',96)]:
        if t[0]=='t': s.append(bar(x,466,t[1],12,'#2B3752')); x+=t[1]+10
        else:
            s.append(f'<rect x="{x}" y="456" width="{t[1]}" height="30" rx="8" fill="#F4F6FB" stroke="#1F4FD8" stroke-width="1.6"/><path d="M{x+t[1]-22} 468l6 7 6-7" fill="none" stroke="#1F4FD8" stroke-width="2"/>'+bar(x+10,466,40,9,'#AAB4CB')); x+=t[1]+10
    s.append(bar(50,494,330,12,'#2B3752'))
    # part III
    s.append('<text x="30" y="548" font-size="21" font-weight="800" fill="#0B1730">Parte III · Preguntas abiertas</text>')
    s.append('<rect x="30" y="562" width="840" height="64" rx="14" fill="#fff" stroke="#DCE2F0" stroke-width="2"/>')
    s.append(bar(50,580,700,12,'#2B3752')+'<rect x="50" y="600" width="800" height="18" rx="6" fill="#F4F6FB" stroke="#DCE2F0"/>')
    # red bar
    s.append('<path d="M0 604h900v18a18 18 0 0 1-18 18H18A18 18 0 0 1 0 622z" fill="#C81C1C" opacity="0"/>')
    return ''.join(s)

def page(key):
    c=COURSES[key]
    title=c['name']+(': '+c['sub'] if c['sub'] else '')
    return f'''<!doctype html><html lang="es"><meta charset="utf-8"><style>
*{{box-sizing:border-box;margin:0}}
body{{width:1080px;height:1527px;font-family:Inter,'DejaVu Sans',sans-serif;color:#0B1730;background:#F7F4EC;position:relative;overflow:hidden}}
.top{{padding:54px 64px 0;display:flex;justify-content:space-between;align-items:flex-start}}
.tag{{font-size:17px;font-weight:700;letter-spacing:.08em;color:#1F4FD8;text-transform:uppercase}}
h1{{font-size:62px;line-height:1.02;font-weight:800;letter-spacing:-.035em;margin-top:12px}}
h1 small{{display:block;font-size:34px;font-weight:600;letter-spacing:-.02em;color:#44506B;margin-top:8px}}
.when{{background:#0B1730;color:#fff;border-radius:16px;padding:16px 22px;text-align:right}}
.when b{{display:block;font-size:30px;letter-spacing:-.02em}}.when span{{font-size:15px;opacity:.75}}
.lead{{margin:26px 64px 0;font-size:21px;line-height:1.5;color:#2B3752;max-width:900px}}
.mock{{position:absolute;left:90px;top:330px;transform-origin:0 0;transform:scale(.8)}}
.mark{{position:absolute;left:690px;top:372px}}
.note{{position:absolute;font-size:17px;line-height:1.35;font-weight:600;color:#B3262E;width:230px}}
.cap{{position:absolute;left:90px;width:720px;top:852px;font-size:14.5px;line-height:1.4;font-weight:600;color:#44506B}}
.sec{{position:absolute;left:64px;right:64px;top:942px}}
.sec h2{{font-size:30px;letter-spacing:-.02em;font-weight:800}}
.cols{{display:flex;gap:34px;margin-top:16px}}
.cols>div{{flex:1}}
.cols p,.cols li{{font-size:16.5px;line-height:1.45;color:#1D2A47}}
.cols ul{{padding-left:20px}} .cols li{{margin-bottom:7px}}
.steps{{counter-reset:s}} .steps li{{list-style:none;position:relative;padding-left:34px}}
.steps li::before{{counter-increment:s;content:counter(s);position:absolute;left:0;top:1px;width:23px;height:23px;border-radius:50%;background:#1F4FD8;color:#fff;font-size:13.5px;font-weight:800;text-align:center;line-height:23px}}
.inc{{background:#fff;border:2px solid #B3262E;border-radius:20px;padding:18px 22px}}
.inc h3{{font-size:21px;color:#B3262E;margin-bottom:8px}}
.chips{{display:flex;gap:8px;margin:10px 0 10px}}
.chip{{padding:6px 12px;border-radius:999px;background:#FADCDC;color:#B3262E;font-weight:800;font-size:14.5px}}
.chip.z{{background:#E8EDF7;color:#44506B}} .chip.x{{background:#B3262E;color:#fff}}
.foot{{position:absolute;left:0;right:0;bottom:0;height:56px;background:#1F4FD8;color:#fff;display:flex;align-items:center;justify-content:center;font-size:17px;font-weight:600}}
</style><body>
<div class="top"><div><div class="tag">Examen final · Universidad Nacional de Piura</div><h1>{c['name']}{('<small>'+c['sub']+'</small>') if c['sub'] else ''}</h1></div>
<div class="when"><b>{c['win']}</b><span>45 minutos · 20 puntos</span></div></div>
<p class="lead">Lee esto antes de entrar. Así se ve el examen y estas son las cosas que la plataforma anota mientras lo rindes. Las preguntas de la imagen están tapadas a propósito.</p>
<svg class="mock" width="900" height="640" viewBox="0 0 900 640" font-family="Inter,DejaVu Sans,sans-serif">{mock()}</svg>
<svg style="position:absolute;left:0;top:0;overflow:visible" width="1080" height="1527" viewBox="0 0 1080 1527">
 <ellipse cx="667" cy="360" rx="58" ry="25" fill="#FFE75C" opacity=".45" transform="rotate(-2 669 377)"/>
 <ellipse cx="667" cy="360" rx="58" ry="25" fill="none" stroke="#C81C1C" stroke-width="3.5" transform="rotate(-3 669 377)"/>
 <path d="M838 452 C 800 440, 760 405, 722 372" fill="none" stroke="#C81C1C" stroke-width="3" stroke-linecap="round"/>
 <path d="M734 366 L721 372 L732 384" fill="none" stroke="#C81C1C" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
<div class="note" style="left:838px;top:440px;width:190px">Aquí arriba se cuenta el número de incidencias. Míralo durante todo el examen.</div>
<div class="note" style="left:90px;top:752px;color:#44506B;width:150px;display:none"></div>
<div class="cap">Parte I: 5 de marcar (1 punto cada una) · Parte II: 5 con listas desplegables (0,5 cada una) · Parte III: 5 abiertas, las que más valen (2,5 cada una)</div>
<div class="sec"><h2>Cómo funciona</h2><div class="cols">
<div><ol class="steps" style="padding:0"><li>Entra con tu nombre completo y tu correo o código de estudiante. Solo hay un intento.</li><li>Lee las reglas una por una y acéptalas. Después empieza a correr tu tiempo.</li><li>Tienes 45 minutos desde que empiezas, aunque llegues tarde. Si llegas tarde te lo indicamos.</li><li>Pulsa «Enviar examen» antes de que el cronómetro llegue a 0:00. Si no lo envías, tu intento no se cuenta.</li><li>Tu nombre aparece en pantalla en todo momento, en rojo y en marca de agua.</li></ol></div>
<div><div class="inc"><h3>Las incidencias</h3><p>La plataforma cuenta cada cosa sospechosa y la muestra arriba, en «Incidencias». Se anota la hora de cada una:</p>
<ul style="margin:8px 0 0"><li>copiar o pegar texto</li><li>tomar captura de pantalla o fotografiar</li><li>quedarte inactivo un tiempo sospechoso</li><li>salir de la página o de la pestaña</li></ul>
<div class="chips"><span class="chip z">0</span><span class="chip">1</span><span class="chip">2</span><span class="chip x">3</span></div>
<p><b>Al llegar a 3 incidencias se reduce el puntaje de tu examen.</b> Y todo queda registrado: a qué hora entraste, cuándo aceptaste las reglas, cuándo empezaste y cuándo saliste.</p></div></div>
</div></div>
<div class="foot">Dudas antes del examen: escribe a tu docente. Durante el examen no se atienden consultas.</div>
</body></html>'''
for k in COURSES: open(f'flyer-{k}.html','w').write(page(k))
