# Aplicar estilo control_plagas a fumigacion.html

**Session ID:** ses_19ee5bf70ffeCpZOg16mz4lWIZ
**Created:** 5/25/2026, 3:46:10 PM
**Updated:** 5/25/2026, 3:46:50 PM

---

## User

mejora el html control_plagas_fumigacion_.html usa el estilo de control_plagas

---

## Assistant (Build · Big Pickle · 2.0s)

_Thinking:_

The user wants me to improve the HTML file `control_plagas_fumigacion_.html` using the style from `control_plagas`. Let me first read both files to understand what needs to be done.

**Tool: read**

**Input:**
```json
{
  "filePath": "/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion"
}
```

**Output:**
```
<path>/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion</path>
<type>directory</type>
<entries>
.git/
.vscode/
complemento_fumigacion.html
control_plagas_fumigacion_.html
control_plagas_fumigacion.html
control_plagas.html
emision_dictamenes_estudios.html
evaluacion_proveedore_fletes.html
img/
index.html
mantenimiento_equipos_laboratorio.html
nuevo_formato.html
proveedore_detergente_desinfectantes.htm
proveedores_reactivos.html
recepcion_mp_y_empaques.html
servicio_calibracion.html
servicio_capacitacion.html
servicio_mantenimiento.html
servicios_laboratorio.html

(19 entries)
</entries>
```

---

## Assistant (Build · Big Pickle · 1.8s)

_Thinking:_

Let me read both files to understand the differences.

**Tool: read**

**Input:**
```json
{
  "filePath": "/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion/control_plagas_fumigacion_.html"
}
```

**Output:**
```
<path>/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion/control_plagas_fumigacion_.html</path>
<type>file</type>
<content>
1: <!DOCTYPE html>
2: <html lang="es">
3: <head>
4:     <meta charset="UTF-8">
5:     <meta name="viewport" content="width=device-width, initial-scale=1.0">
6:     <title>PABSA - Control de Plagas [MDBootstrap]</title>
7:     
8:     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
9:     <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
10:     <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
11:     
12:     <style>
13:         body {
14:             background-color: #f4f5f7;
15:         }
16:         .header-box {
17:             border: 1px solid #dee2e6;
18:         }
19:         .header-box .col-md-3, .header-box .col-md-6 {
20:             border-right: 1px solid #dee2e6;
21:         }
22:         .signature-line {
23:             border-top: 1px solid #000;
24:             margin-top: 50px;
25:             padding-top: 5px;
26:             font-weight: 500;
27:         }
28:     </style>
29: </head>
30: <body>
31: 
32:     <div class="container py-5">
33:         <div class="card shadow-4">
34:             <div class="card-body p-5">
35:                 
36:                 <div class="row header-box mb-5 text-center align-items-center rounded">
37:                     <div class="col-md-3 py-3">
38:                         <h3 class="fw-bold mb-0 text-primary">PABSA</h3>
39:                         <small class="text-muted">El Poder de la Nutrición</small>
40:                     </div>
41:                     <div class="col-md-6 py-3">
42:                         <h5 class="fw-bold mb-1">LISTA DE VERIFICACIÓN</h5>
43:                         <h6 class="mb-0 text-uppercase">Control de Plagas (Fumigacion)</h6>
44:                     </div>
45:                     <div class="col-md-3 text-start py-3 ps-4">
46:                         <ul class="list-unstyled mb-0 small">
47:                             <li><strong>Código:</strong> FO/GP/CP/005/17</li>
48:                             <li><strong>Versión:</strong> 01</li>
49:                             <li><strong>Vigencia:</strong> Abril 2027</li>
50:                             <li><strong>Página:</strong> 1 de 1</li>
51:                         </ul>
52:                     </div>
53:                 </div>
54: 
55:                 <div class="row g-4 mb-5">
56:                     <div class="col-md-5">
57:                         <div class="form-outline" data-mdb-input-init>
58:                             <input type="text" id="proveedor" class="form-control" />
59:                             <label class="form-label" for="proveedor">Nombre del proveedor</label>
60:                         </div>
61:                     </div>
62:                     <div class="col-md-3">
63:                         <div class="form-outline" data-mdb-input-init>
64:                             <input type="date" id="fecha" class="form-control active" />
65:                             <label class="form-label" for="fecha">Fecha</label>
66:                         </div>
67:                     </div>
68:                     <div class="col-md-4">
69:                         <div class="form-outline" data-mdb-input-init>
70:                             <input type="text" id="planta" class="form-control" />
71:                             <label class="form-label" for="planta">Planta</label>
72:                         </div>
73:                     </div>
74:                 </div>
75: 
76:                 <div class="table-responsive mb-3">
77:                     <table class="table table-bordered border-dark align-middle">
78:                         <thead class="table-light text-center">
79:                             <tr>
80:                                 <th>Concepto a verificar</th>
81:                                 <th style="width: 250px;">Puntos</th>
82:                                 <th style="width: 150px;">Calificación</th>
83:                             </tr>
84:                         </thead>
85:                         <tbody>
86:                             <tr>
87:                                 <td>Entrega del reporte completo y en tiempo</td>
88:                                 <td>
89:                                     <div class="form-check mb-2">
90:                                         <input class="form-check-input" type="radio" name="criterio1" id="c1_completos" value="30">
91:                                         <label class="form-check-label" for="c1_completos">Completos (30)</label>
92:                                     </div>
93:                                     <div class="form-check">
94:                                         <input class="form-check-input" type="radio" name="criterio1" id="c1_incompletos" value="0">
95:                                         <label class="form-check-label" for="c1_incompletos">Incompletos (0)</label>
96:                                     </div>
97:                                 </td>
98:                                 <td class="text-center fw-bold fs-5 bg-light" id="calif1">-</td>
99:                             </tr>
100:                             <tr>
101:                                 <td>Dosis adecuada de producto a emplear</td>
102:                                 <td>
103:                                     <div class="form-check mb-2">
104:                                         <input class="form-check-input" type="radio" name="criterio2" id="c2_cumple" value="40">
105:                                         <label class="form-check-label" for="c2_cumple">Cumple (40)</label>
106:                                     </div>
107:                                     <div class="form-check">
108:                                         <input class="form-check-input" type="radio" name="criterio2" id="c2_nocumple" value="0">
109:                                         <label class="form-check-label" for="c2_nocumple">No cumple (0)</label>
110:                                     </div>
111:                                 </td>
112:                                 <td class="text-center fw-bold fs-5 bg-light" id="calif2">-</td>
113:                             </tr>
114:                             <tr>
115:                                 <td>Correcta cubicación y hermetizado</td>
116:                                 <td>
117:                                     <div class="form-check mb-2">
118:                                         <input class="form-check-input" type="radio" name="criterio3" id="c3_cumple" value="30">
119:                                         <label class="form-check-label" for="c3_cumple">Cumple (30)</label>
120:                                     </div>
121:                                     <div class="form-check">
122:                                         <input class="form-check-input" type="radio" name="criterio3" id="c3_nocumple" value="0">
123:                                         <label class="form-check-label" for="c3_nocumple">No cumple (0)</label>
124:                                     </div>
125:                                 </td>
126:                                 <td class="text-center fw-bold fs-5 bg-light" id="calif3">-</td>
127:                             </tr>
128:                             <tr class="table-primary">
129:                                 <td colspan="2" class="text-end fw-bold text-uppercase">Calificación total</td>
130:                                 <td class="text-center fw-bold fs-4 text-primary" id="total">0</td>
131:                             </tr>
132:                         </tbody>
133:                     </table>
134:                 </div>
135: 
136:                 <p class="small text-muted mb-4">
137:                     <i class="fas fa-info-circle me-1"></i> La calificación total de esta lista corresponde a un 100%. <br>
138:                     <strong>Nota:</strong> N/A significa que no aplica al punto mencionado y no se reflejará en la calificación.
139:                 </p>
140: 
141:                 <div class="row text-center mb-5 p-3 rounded-5" style="background-color: #f8f9fa; border: 1px dashed #ced4da;">
142:                     <div class="col-md-4 mb-2 mb-md-0">
143:                         <div class="form-check form-check-inline d-flex justify-content-center">
144:                             <input class="form-check-input me-2" type="radio" name="dictamen" id="aprobado" disabled>
145:                             <label class="form-check-label text-success fw-bold" for="aprobado">Aprobado (≥ 80 pts)</label>
146:                         </div>
147:                     </div>
148:                     <div class="col-md-4 mb-2 mb-md-0">
149:                         <div class="form-check form-check-inline d-flex justify-content-center">
150:                             <input class="form-check-input me-2" type="radio" name="dictamen" id="condicionado" disabled>
151:                             <label class="form-check-label text-warning fw-bold" for="condicionado">Condicionado (60 - 79 pts)</label>
152:                         </div>
153:                     </div>
154:                     <div class="col-md-4">
155:                         <div class="form-check form-check-inline d-flex justify-content-center">
156:                             <input class="form-check-input me-2" type="radio" name="dictamen" id="reprobado" disabled>
157:                             <label class="form-check-label text-danger fw-bold" for="reprobado">No Aprobado (< 60 pts)</label>
158:                         </div>
159:                     </div>
160:                 </div>
161: 
162:                 <div class="form-outline mb-5" data-mdb-input-init>
163:                     <textarea class="form-control" id="observaciones" rows="4"></textarea>
164:                     <label class="form-label" for="observaciones">Observaciones</label>
165:                 </div>
166: 
167:                 <div class="row text-center mt-5 px-4">
168:                     <div class="col-md-4 px-3">
169:                         <div class="signature-line text-muted">Elaboró</div>
170:                     </div>
171:                     <div class="col-md-4 px-3">
172:                         <div class="signature-line text-muted">Puesto</div>
173:                     </div>
174:                     <div class="col-md-4 px-3">
175:                         <div class="signature-line text-muted">Firma</div>
176:                     </div>
177:                 </div>
178: 
179:             </div>
180:         </div>
181:     </div>
182: 
183:     <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js"></script>
184:     
185:     <script>
186:         const radios = document.querySelectorAll('.form-check-input[type="radio"]');
187:         const spanTotal = document.getElementById('total');
188:         
189:         function calcularCalificacion() {
190:             let puntajeTotal = 0;
191:             let contestadas = 0; 
192: 
193:             for (let i = 1; i <= 3; i++) {
194:                 const seleccionado = document.querySelector(`input[name="criterio${i}"]:checked`);
195:                 const celdaCalificacion = document.getElementById(`calif${i}`);
196:                 
197:                 if (seleccionado) {
198:                     const valor = parseInt(seleccionado.value);
199:                     celdaCalificacion.textContent = valor;
200:                     puntajeTotal += valor;
201:                     contestadas++;
202:                 }
203:             }
204: 
205:             spanTotal.textContent = puntajeTotal;
206: 
207:             const chkAprobado = document.getElementById('aprobado');
208:             const chkCondicionado = document.getElementById('condicionado');
209:             const chkReprobado = document.getElementById('reprobado');
210: 
211:             chkAprobado.checked = false;
212:             chkCondicionado.checked = false;
213:             chkReprobado.checked = false;
214: 
215:             if (contestadas > 0) {
216:                 if (puntajeTotal >= 80) {
217:                     chkAprobado.checked = true;
218:                 } else if (puntajeTotal >= 60 && puntajeTotal <= 79) {
219:                     chkCondicionado.checked = true;
220:                 } else {
221:                     chkReprobado.checked = true;
222:                 }
223:             }
224:         }
225: 
226:         // Asignamos el evento 'change' a los radios de criterios (excluyendo los del dictamen)
227:         radios.forEach(radio => {
228:             if(radio.name.startsWith("criterio")) {
229:                 radio.addEventListener('change', calcularCalificacion);
230:             }
231:         });
232:     </script>
233: </body>
234: </html>

(End of file - total 234 lines)
</content>
```

**Tool: read**

**Input:**
```json
{
  "filePath": "/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion/control_plagas.html"
}
```

**Output:**
```
<path>/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion/control_plagas.html</path>
<type>file</type>
<content>
1: <!DOCTYPE html>
2: <html lang="es">
3: <head>
4:     <meta charset="UTF-8">
5:     <meta name="viewport" content="width=device-width, initial-scale=1.0">
6:     <title>Lista de Verificación - Control de Plagas - PABSA</title>
7:     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
8:     <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
9:     <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
10:     <style>
11:         body { background-color: #e9ecef; font-family: 'Roboto', sans-serif; }
12:         .document-container {
13:             max-width: 1000px;
14:             margin: 2rem auto;
15:             background: white;
16:             padding: 2.5rem;
17:             box-shadow: 0 4px 24px rgba(0,0,0,0.12);
18:             border-radius: 8px;
19:         }
20:         .text-x-small { font-size: 0.75rem; }
21:         .row-table { margin-right: 0; margin-left: 0; }
22:         .col-border { border: 1px solid #dee2e6; margin-top: -1px; margin-left: -1px; }
23: 
24:         .eval-radio {
25:             appearance: none;
26:             width: 18px;
27:             height: 18px;
28:             border: 2px solid #adb5bd;
29:             border-radius: 50%;
30:             margin-right: 6px;
31:             vertical-align: middle;
32:             cursor: pointer;
33:             transition: all 0.15s ease;
34:             flex-shrink: 0;
35:         }
36:         .eval-radio:checked {
37:             border-color: #0d6efd;
38:             background-color: #0d6efd;
39:             box-shadow: inset 0 0 0 4px white;
40:         }
41:         .eval-radio:hover { border-color: #0d6efd; }
42:         .radio-label {
43:             display: flex;
44:             align-items: center;
45:             padding: 6px 10px;
46:             cursor: pointer;
47:             transition: background 0.15s ease;
48:             margin: 0;
49:             gap: 6px;
50:         }
51:         .radio-label:hover { background: #f1f3f5; }
52:         .radio-label.selected { background: #e7f1ff; font-weight: 500; }
53:         .radio-label.selected .eval-radio { border-color: #0d6efd; }
54: 
55:         .total-box {
56:             font-size: 1.5rem;
57:             transition: all 0.3s ease;
58:         }
59:         .total-box.approved { color: #198754; }
60:         .total-box.conditional { color: #ffc107; }
61:         .total-box.failed { color: #dc3545; }
62: 
63:         .status-box { cursor: default; transition: all 0.2s ease; }
64:         .status-box.active { background: #f8f9fa; }
65:         .status-box.active.approved { border-color: #198754; background: #d1e7dd; }
66:         .status-box.active.conditional { border-color: #ffc107; background: #fff3cd; }
67:         .status-box.active.failed { border-color: #dc3545; background: #f8d7da; }
68: 
69:         .score-cell { min-height: 100%; }
70:         .eval-table { min-width: 640px; }
71: 
72:         @page {
73:             size: letter;
74:             margin: 0.4in;
75:         }
76:         @media print {
77:             html, body {
78:                 background: white;
79:                 width: 100%;
80:                 margin: 0;
81:                 padding: 0;
82:                 font-size: 9pt;
83:             }
84:             .container { max-width: 100%; padding: 0; margin: 0; }
85:             .document-container {
86:                 max-width: 100%;
87:                 box-shadow: none;
88:                 border-radius: 0;
89:                 padding: 0.3rem 0;
90:                 margin: 0;
91:                 width: 100%;
92:             }
93:             .eval-radio { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
94:             .radio-label.selected { background: #e7f1ff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
95:             .radio-label.selected .eval-radio { border-color: #0d6efd; background-color: #0d6efd; box-shadow: inset 0 0 0 4px white; }
96:             .no-print { display: none !important; }
97:             .row { margin: 0; }
98:             .border, .border-start, .border-end, .border-bottom, .border-top, .col-border { border-color: #333 !important; }
99:             h5 { font-size: 11pt; }
100:             h6 { font-size: 9pt; }
101:             .text-x-small { font-size: 7pt; }
102:             .small, .fw-bold.small { font-size: 7.5pt; }
103:             .radio-label { padding: 3px 6px; gap: 4px; }
104:             .eval-radio { width: 12px; height: 12px; }
105:             .p-1 { padding: 2px !important; }
106:             .p-2 { padding: 4px !important; }
107:             .p-3 { padding: 6px !important; }
108:             .py-2 { padding-top: 4px !important; padding-bottom: 4px !important; }
109:             .mb-4 { margin-bottom: 6px !important; }
110:             .mb-5 { margin-bottom: 8px !important; }
111:             .mt-5 { margin-top: 8px !important; }
112:             .pt-3 { padding-top: 4px !important; }
113:             .total-box { font-size: 14pt; }
114:             .status-box i { font-size: 14px; }
115:             .eval-table { min-width: 100%; }
116:             .overflow-auto { overflow: visible !important; }
117:         }
118:     </style>
119: </head>
120: <body>
121: 
122: <div class="container">
123:     <div class="document-container">
124: 
125:         <!-- Header -->
126:         <div class="row row-table align-items-stretch mb-4 d-flex header-row">
127:             <div class="col-3 col-border d-flex align-items-center justify-content-center p-3">
128:                 <img class="img-fluid " src="img/pabsa.png" alt="">
129:             </div>
130:             <div class="col-6 col-border text-center p-3">
131:                 <h5 class="fw-bold mb-1">LISTA DE VERIFICACIÓN</h5>
132:                 <h6 class="fw-bold mb-0 text-uppercase small">Control de Plagas</h6>
133:             </div>
134:             <div class="col-3 col-border p-2 text-x-small">
135:                 <div class="row g-0"><div class="col-6 fw-bold">Código:</div><div class="col-6">FO/GP/CP/005/10</div></div>
136:                 <div class="row g-0"><div class="col-6 fw-bold">Versión:</div><div class="col-6">04</div></div>
137:                 <div class="row g-0"><div class="col-6 fw-bold">Vigencia:</div><div class="col-6 text-danger">Abril 2026</div></div>
138:                 <div class="row g-0"><div class="col-6 fw-bold">Página:</div><div class="col-6">1 de 1</div></div>
139:             </div>
140:         </div>
141: 
142:         <!-- Proveedor / Fecha -->
143:         <div class="row mb-4 info-row">
144:             <div class="col-8 border-bottom py-1">
145:                 <span class="fw-bold small text-uppercase">Nombre del proveedor:</span>
146:                 <input type="text" class="form-control">
147:             </div>
148:             <div class="col-4 border-bottom py-1">
149:                 <span class="fw-bold small text-uppercase">Fecha:</span>
150:                 <input type="date" class="form-control">
151:             </div>
152:         </div>
153: 
154:         <!-- Tabla responsive -->
155:         <div class="overflow-auto">
156:             <div class="eval-table">
157: 
158:                 <div class="row row-table bg-light text-center fw-bold small border">
159:                     <div class="col-3 py-2 border-end">Concepto a verificar</div>
160:                     <div class="col-3 py-2 border-end">Criterio</div>
161:                     <div class="col-2 py-2 border-end">Puntos</div>
162:                     <div class="col-2 py-2 border-end">Calificación</div>
163:                     <div class="col-2 py-2">Resultado</div>
164:                 </div>
165: 
166:                 <!-- 1. Bien preservado (30%) -->
167:                 <div class="row row-table border-start border-end border-bottom align-items-stretch">
168:                     <div class="col-3 border-end p-2 d-flex align-items-center small">Bien preservado <span class="fw-bold">(30%)</span></div>
169:                     <div class="col-3 border-end p-0 small">
170:                         <label class="radio-label selected" data-weight="30" data-value="100">
171:                             <input type="radio" name="r1" value="100" class="eval-radio" checked data-weight="30"> Si
172:                         </label>
173:                         <label class="radio-label" data-weight="30" data-value="0">
174:                             <input type="radio" name="r1" value="0" class="eval-radio" data-weight="30"> No
175:                         </label>
176:                     </div>
177:                     <div class="col-2 border-end p-0 text-center small">
178:                         <div class="p-1 border-bottom">100</div>
179:                         <div class="p-1">0</div>
180:                     </div>
181:                     <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell" id="score1">30%</div>
182:                     <div class="col-2 d-flex align-items-center justify-content-center small" id="puntos1">30</div>
183:                 </div>
184: 
185:                 <!-- 2. Tiempo de entrega (15%) -->
186:                 <div class="row row-table border-start border-end border-bottom align-items-stretch">
187:                     <div class="col-3 border-end p-2 d-flex align-items-center small">Tiempo de entrega <span class="fw-bold">(15%)</span></div>
188:                     <div class="col-3 border-end p-0 small">
189:                         <label class="radio-label selected" data-weight="15" data-value="100">
190:                             <input type="radio" name="r2" value="100" class="eval-radio" checked data-weight="15"> Cumple en el día comprometido
191:                         </label>
192:                         <label class="radio-label" data-weight="15" data-value="80">
193:                             <input type="radio" name="r2" value="80" class="eval-radio" data-weight="15"> Desfase no mayor a dos días
194:                         </label>
195:                         <label class="radio-label" data-weight="15" data-value="60">
196:                             <input type="radio" name="r2" value="60" class="eval-radio" data-weight="15"> Desfase mayor a dos días
197:                         </label>
198:                     </div>
199:                     <div class="col-2 border-end p-0 text-center small">
200:                         <div class="p-1 border-bottom">100</div>
201:                         <div class="p-1 border-bottom">80</div>
202:                         <div class="p-1">60</div>
203:                     </div>
204:                     <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell" id="score2">15%</div>
205:                     <div class="col-2 d-flex align-items-center justify-content-center small" id="puntos2">15</div>
206:                 </div>
207: 
208:                 <!-- 3. Documentación completa y correcta (30%) -->
209:                 <div class="row row-table border-start border-end border-bottom align-items-stretch">
210:                     <div class="col-3 border-end p-2 d-flex align-items-center small">Documentación completa y correcta <span class="fw-bold">(30%)</span></div>
211:                     <div class="col-3 border-end p-0 small">
212:                         <label class="radio-label selected" data-weight="15" data-value="50">
213:                             <input type="radio" name="r3a" value="50" class="eval-radio" checked data-weight="15"> Certificado / Hoja de seguridad
214:                         </label>
215:                         <label class="radio-label" data-weight="15" data-value="0">
216:                             <input type="radio" name="r3a" value="0" class="eval-radio" data-weight="15"> No cumple
217:                         </label>
218:                     </div>
219:                     <div class="col-2 border-end p-0 text-center small">
220:                         <div class="p-1 border-bottom">50</div>
221:                         <div class="p-1">0</div>
222:                     </div>
223:                     <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell" id="score3a">15%</div>
224:                     <div class="col-2 d-flex align-items-center justify-content-center small" id="puntos3a">15</div>
225:                 </div>
226:                 <div class="row row-table border-start border-end border-bottom align-items-stretch" style="margin-top: -1px;">
227:                     <div class="col-3 border-end p-2 d-flex align-items-center small" style="visibility:hidden;">Documentación</div>
228:                     <div class="col-3 border-end p-0 small">
229:                         <label class="radio-label selected" data-weight="15" data-value="50">
230:                             <input type="radio" name="r3b" value="50" class="eval-radio" checked data-weight="15"> Factura del producto
231:                         </label>
232:                         <label class="radio-label" data-weight="15" data-value="0">
233:                             <input type="radio" name="r3b" value="0" class="eval-radio" data-weight="15"> No cumple
234:                         </label>
235:                     </div>
236:                     <div class="col-2 border-end p-0 text-center small">
237:                         <div class="p-1 border-bottom">50</div>
238:                         <div class="p-1">0</div>
239:                     </div>
240:                     <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell" id="score3b">15%</div>
241:                     <div class="col-2 d-flex align-items-center justify-content-center small" id="puntos3b">15</div>
242:                 </div>
243: 
244:                 <!-- 4. Respetar precio pactado (25%) -->
245:                 <div class="row row-table border-start border-end border-bottom align-items-stretch">
246:                     <div class="col-3 border-end p-2 d-flex align-items-center small">Respetar precio pactado <span class="fw-bold">(25%)</span></div>
247:                     <div class="col-3 border-end p-0 small">
248:                         <label class="radio-label selected" data-weight="25" data-value="100">
249:                             <input type="radio" name="r4" value="100" class="eval-radio" checked data-weight="25"> Cumple
250:                         </label>
251:                         <label class="radio-label" data-weight="25" data-value="0">
252:                             <input type="radio" name="r4" value="0" class="eval-radio" data-weight="25"> No cumple
253:                         </label>
254:                     </div>
255:                     <div class="col-2 border-end p-0 text-center small">
256:                         <div class="p-1 border-bottom">100</div>
257:                         <div class="p-1">0</div>
258:                     </div>
259:                     <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell" id="score4">25%</div>
260:                     <div class="col-2 d-flex align-items-center justify-content-center small" id="puntos4">25</div>
261:                 </div>
262: 
263:                 <!-- CALIFICACIÓN TOTAL -->
264:                 <div class="row row-table border-start border-end border-bottom bg-light align-items-center">
265:                     <div class="col-8 text-end p-2 fw-bold small">CALIFICACIÓN TOTAL</div>
266:                     <div class="col-2 text-center p-2 fw-bold border-end total-box" id="totalDisplay">100%</div>
267:                     <div class="col-2 text-center p-2 fw-bold small" id="totalPuntos">100</div>
268:                 </div>
269: 
270:             </div>
271:         </div>
272: 
273:         <p class="text-x-small mt-2 mb-4">
274:             La calificación total de esta lista corresponde a un 100%<br>
275:             Nota: N/A significa que no aplica al punto mencionado y no se reflejará en la calificación
276:         </p>
277: 
278:         <!-- Observaciones -->
279:         <div class="mb-4">
280:             <label class="fw-bold small mb-1">OBSERVACIONES:</label>
281:             <textarea class="form-control" rows="3" style="resize: none;" placeholder="Escriba aquí..."></textarea>
282:         </div>
283: 
284:         <!-- Resultado -->
285:         <div class="row mb-5 status-row">
286:             <div class="col-4">
287:                 <div class="border p-2 d-flex align-items-center justify-content-between status-box approved" id="statusAprobado">
288:                     <div>
289:                         <div class="fw-bold small">Aprobado:</div>
290:                         <div class="text-x-small">Igual o Mayor a 80 puntos</div>
291:                     </div>
292:                     <i class="fas fa-check-square fa-lg text-success"></i>
293:                 </div>
294:             </div>
295:             <div class="col-4">
296:                 <div class="border p-2 d-flex align-items-center justify-content-between text-muted status-box conditional" id="statusCondicionado">
297:                     <div>
298:                         <div class="fw-bold small">Condicionado:</div>
299:                         <div class="text-x-small">De 60 a 79 puntos</div>
300:                     </div>
301:                     <i class="far fa-square fa-lg"></i>
302:                 </div>
303:             </div>
304:             <div class="col-4">
305:                 <div class="border p-2 d-flex align-items-center justify-content-between text-muted status-box failed" id="statusNoAprobado">
306:                     <div>
307:                         <div class="fw-bold small">No Aprobado:</div>
308:                         <div class="text-x-small">Menor a 60 puntos</div>
309:                     </div>
310:                     <i class="far fa-square fa-lg"></i>
311:                 </div>
312:             </div>
313:         </div>
314: 
315:         <!-- Firmas -->
316:         <div class="row mt-5 pt-3 signature-row">
317:             <div class="col-6 text-center">
318:                 <div class="border-top border-dark mx-4 pt-2">
319:                     <p class="mb-0 fw-bold small">Elaboró:</p>
320:                     <p class="mb-0 fw-bold">[Nombre de quien elaboro]</p>
321:                 </div>
322:             </div>
323:             <div class="col-6 text-center">
324:                 <div class="border-top border-dark mx-4 pt-2">
325:                     <p class="mb-0 fw-bold small">Firma</p>
326:                 </div>
327:             </div>
328:         </div>
329: 
330:         <div class="text-center mt-4 no-print">
331:             <button class="btn btn-outline-primary btn-sm me-2" onclick="window.print()">
332:                 <i class="fas fa-print"></i> Imprimir
333:             </button>
334:         </div>
335: 
336:     </div>
337: </div>
338: 
339: <script>
340: document.addEventListener('DOMContentLoaded', function () {
341:     const radios = document.querySelectorAll('.eval-radio');
342: 
343:     radios.forEach(radio => {
344:         radio.addEventListener('change', function () {
345:             const name = this.getAttribute('name');
346:             document.querySelectorAll(`input[name="${name}"]`).forEach(r => {
347:                 r.closest('.radio-label').classList.remove('selected');
348:             });
349:             if (this.checked) {
350:                 this.closest('.radio-label').classList.add('selected');
351:             }
352:             calcularTotal();
353:         });
354:     });
355: 
356:     function calcularTotal() {
357:         const grupos = {};
358: 
359:         document.querySelectorAll('.eval-radio:checked').forEach(radio => {
360:             const peso = parseFloat(radio.getAttribute('data-weight')) || 0;
361:             const valor = parseFloat(radio.value) || 0;
362:             const name = radio.getAttribute('name');
363:             if (!grupos[name]) grupos[name] = { peso: 0, valor: 0 };
364:             grupos[name] = { peso, valor };
365:         });
366: 
367:         let sumaPonderada = 0;
368:         let pesoTotal = 0;
369: 
370:         Object.values(grupos).forEach(g => {
371:             sumaPonderada += (g.valor / 100) * g.peso;
372:             pesoTotal += g.peso;
373:         });
374: 
375:         document.querySelectorAll('.eval-radio:checked').forEach(radio => {
376:             const name = radio.getAttribute('name');
377:             const peso = parseFloat(radio.getAttribute('data-weight')) || 0;
378:             const valor = parseFloat(radio.value) || 0;
379:             let scoreCell, puntosCell;
380:             if (name === 'r3a') { scoreCell = document.getElementById('score3a'); puntosCell = document.getElementById('puntos3a'); }
381:             else if (name === 'r3b') { scoreCell = document.getElementById('score3b'); puntosCell = document.getElementById('puntos3b'); }
382:             else { const idx = name.replace('r', ''); scoreCell = document.getElementById('score' + idx); puntosCell = document.getElementById('puntos' + idx); }
383:             if (scoreCell) { const parcial = ((valor / 100) * peso).toFixed(1); scoreCell.textContent = parcial + '%'; }
384:             if (puntosCell) { const pts = ((valor / 100) * peso).toFixed(1); puntosCell.textContent = pts; }
385:         });
386: 
387:         let total = 0;
388:         if (pesoTotal > 0) total = (sumaPonderada / pesoTotal) * 100;
389: 
390:         const totalDisplay = document.getElementById('totalDisplay');
391:         const totalPuntos = document.getElementById('totalPuntos');
392:         totalDisplay.textContent = total.toFixed(1) + '%';
393:         totalPuntos.textContent = total.toFixed(1);
394:         totalDisplay.className = 'col-2 text-center p-2 fw-bold border-end total-box';
395:         if (total >= 80) totalDisplay.classList.add('approved');
396:         else if (total >= 60) totalDisplay.classList.add('conditional');
397:         else totalDisplay.classList.add('failed');
398: 
399:         document.querySelectorAll('.status-box').forEach(b => { b.classList.remove('active', 'approved', 'conditional', 'failed'); const icon = b.querySelector('i'); icon.className = 'far fa-square fa-lg'; });
400:         if (total >= 80) { document.getElementById('statusAprobado').classList.add('active', 'approved'); document.getElementById('statusAprobado').querySelector('i').className = 'fas fa-check-square fa-lg text-success'; }
401:         else if (total >= 60) { document.getElementById('statusCondicionado').classList.add('active', 'conditional'); document.getElementById('statusCondicionado').querySelector('i').className = 'fas fa-check-square fa-lg text-warning'; }
402:         else { document.getElementById('statusNoAprobado').classList.add('active', 'failed'); document.getElementById('statusNoAprobado').querySelector('i').className = 'fas fa-check-square fa-lg text-danger'; }
403:     }
404: 
405:     calcularTotal();
406: });
407: </script>
408: 
409: <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.js"></script>
410: </body>
411: </html>

(End of file - total 411 lines)
</content>
```

---

## Assistant (Build · Big Pickle · 10.1s)

_Thinking:_

Now I understand both files. The user wants me to make `control_plagas_fumigacion_.html` match the style of `control_plagas.html`. Let me analyze the key differences:

1. **Layout**: `control_plagas.html` uses a custom `document-container` with box shadow and rounded corners, while the fumigacion version uses MDBootstrap's `card shadow-4`.

2. **Header**: 
   - `control_plagas.html` uses a row-table structure with col-border for the header (image, title, code info)
   - fumigacion version uses a simpler row with border/background

3. **Form fields**: 
   - `control_plagas.html` uses label + input styling (inline labels with border-bottom)
   - fumigacion version uses MDB form-outline

4. **Table structure**: 
   - `control_plagas.html` uses a div-based table layout with rows and columns (col-3, col-2, etc.)
   - fumigacion version uses a standard HTML table

5. **Radio buttons**: 
   - `control_plagas.html` has custom styled radio buttons (eval-radio) with radio-label containers
   - fumigacion version uses standard form-check

6. **Scoring system**:
   - `control_plagas.html` has a weighted scoring system (data-weight attributes, calculates percentages)
   - fumigacion version uses a simpler point-based system (30, 40, 30 = 100 total)

7. **Status display**:
   - `control_plagas.html` shows status boxes (Aprobado, Condicionado, No Aprobado) with icons
   - fumigacion version uses disabled radio buttons for dictamen

8. **Print styles**: `control_plagas.html` has detailed print styles

9. **Firmas**: 
   - `control_plagas.html` has elaborated name + firma sections
   - fumigacion version has elaboró, puesto, firma

10. **Print button**: present in control_plagas.html, not in fumigacion version

I need to apply the `control_plagas.html` styling to the fumigacion version while keeping the fumigacion-specific content (conceptos, scoring values).

Let me plan the changes:

1. Copy the style block from `control_plagas.html`
2. Change the layout to use `document-container` instead of `card shadow-4`
3. Use the header with the img logo
4. Change form fields to label + input with border-bottom
5. Convert table to div-based row-table layout similar to control_plagas
6. Use custom styled radio buttons (eval-radio, radio-label)
7. Update the scoring/calculation JavaScript to match the weighted system
8. Update the status display to use status-boxes
9. Add print styles and print button
10. Update the signature section

Actually, let me think about this more carefully. The user says "mejora el html control_plagas_fumigacion_.html usa el estilo de control_plagas" - improve the fumigacion HTML using the style of control_plagas. So I need to restyle the fumigacion file to look like control_plagas, but keep the fumigacion-specific content and scoring logic.

Let me rewrite the file with the same styling approach as control_plagas.html but adapted for the fumigacion content.

The fumigacion version has 3 criteria with points: 30, 40, 30 = 100 total. The scoring is simpler - each radio has a point value directly (30/0, 40/0, 30/0).

Let me adapt the styling:

- Same document-container layout
- Same header style with img
- Same form field style (label + border-bottom input)
- Same div-based table layout
- Same custom radio buttons
- Same status boxes
- Same print styles
- Same signature section style
- Keep fumigacion-specific: title "Control de Plagas (Fumigacion)", criteria, codigo, version, vigencia
- Adapt JS to work with direct point values

Let me write the complete new file.

Actually, let me think about the scoring. In control_plagas.html, it uses weighted scoring (data-weight, percentage-based). The fumigacion version uses direct point values that sum to 100. I should keep the fumigacion scoring logic but apply the visual style. So I'll keep the simpler scoring but use the same visual table structure.

Wait, looking more carefully at the fumigacion version:
- Criterio 1: 30 pts (Completos) or 0 pts (Incompletos)
- Criterio 2: 40 pts (Cumple) or 0 pts (No cumple)  
- Criterio 3: 30 pts (Cumple) or 0 pts (No cumple)
- Total: 100 pts max

For the status:
- Aprobado: >= 80
- Condicionado: 60-79
- No Aprobado: < 60

Let me create a new version that uses the visual style of control_plagas.html but with the fumigacion content and scoring.

I'll restructure it to use:
- The same document-container layout
- Same header with image
- Same info fields styling
- Same div-based table with rows/columns
- Same custom radio buttons
- Same status boxes
- Same signature area
- Same print styles and button

Let me write this now.

**Tool: read**

**Input:**
```json
{
  "filePath": "/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion/control_plagas_fumigacion_.html"
}
```

**Output:**
```
<path>/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion/control_plagas_fumigacion_.html</path>
<type>file</type>
<content>
1: <!DOCTYPE html>
2: <html lang="es">
3: <head>
4:     <meta charset="UTF-8">
5:     <meta name="viewport" content="width=device-width, initial-scale=1.0">
6:     <title>PABSA - Control de Plagas [MDBootstrap]</title>
7:     
8:     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
9:     <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
10:     <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
11:     
12:     <style>
13:         body {
14:             background-color: #f4f5f7;
15:         }
16:         .header-box {
17:             border: 1px solid #dee2e6;
18:         }
19:         .header-box .col-md-3, .header-box .col-md-6 {
20:             border-right: 1px solid #dee2e6;
21:         }
22:         .signature-line {
23:             border-top: 1px solid #000;
24:             margin-top: 50px;
25:             padding-top: 5px;
26:             font-weight: 500;
27:         }
28:     </style>
29: </head>
30: <body>
31: 
32:     <div class="container py-5">
33:         <div class="card shadow-4">
34:             <div class="card-body p-5">
35:                 
36:                 <div class="row header-box mb-5 text-center align-items-center rounded">
37:                     <div class="col-md-3 py-3">
38:                         <h3 class="fw-bold mb-0 text-primary">PABSA</h3>
39:                         <small class="text-muted">El Poder de la Nutrición</small>
40:                     </div>
41:                     <div class="col-md-6 py-3">
42:                         <h5 class="fw-bold mb-1">LISTA DE VERIFICACIÓN</h5>
43:                         <h6 class="mb-0 text-uppercase">Control de Plagas (Fumigacion)</h6>
44:                     </div>
45:                     <div class="col-md-3 text-start py-3 ps-4">
46:                         <ul class="list-unstyled mb-0 small">
47:                             <li><strong>Código:</strong> FO/GP/CP/005/17</li>
48:                             <li><strong>Versión:</strong> 01</li>
49:                             <li><strong>Vigencia:</strong> Abril 2027</li>
50:                             <li><strong>Página:</strong> 1 de 1</li>
51:                         </ul>
52:                     </div>
53:                 </div>
54: 
55:                 <div class="row g-4 mb-5">
56:                     <div class="col-md-5">
57:                         <div class="form-outline" data-mdb-input-init>
58:                             <input type="text" id="proveedor" class="form-control" />
59:                             <label class="form-label" for="proveedor">Nombre del proveedor</label>
60:                         </div>
61:                     </div>
62:                     <div class="col-md-3">
63:                         <div class="form-outline" data-mdb-input-init>
64:                             <input type="date" id="fecha" class="form-control active" />
65:                             <label class="form-label" for="fecha">Fecha</label>
66:                         </div>
67:                     </div>
68:                     <div class="col-md-4">
69:                         <div class="form-outline" data-mdb-input-init>
70:                             <input type="text" id="planta" class="form-control" />
71:                             <label class="form-label" for="planta">Planta</label>
72:                         </div>
73:                     </div>
74:                 </div>
75: 
76:                 <div class="table-responsive mb-3">
77:                     <table class="table table-bordered border-dark align-middle">
78:                         <thead class="table-light text-center">
79:                             <tr>
80:                                 <th>Concepto a verificar</th>
81:                                 <th style="width: 250px;">Puntos</th>
82:                                 <th style="width: 150px;">Calificación</th>
83:                             </tr>
84:                         </thead>
85:                         <tbody>
86:                             <tr>
87:                                 <td>Entrega del reporte completo y en tiempo</td>
88:                                 <td>
89:                                     <div class="form-check mb-2">
90:                                         <input class="form-check-input" type="radio" name="criterio1" id="c1_completos" value="30">
91:                                         <label class="form-check-label" for="c1_completos">Completos (30)</label>
92:                                     </div>
93:                                     <div class="form-check">
94:                                         <input class="form-check-input" type="radio" name="criterio1" id="c1_incompletos" value="0">
95:                                         <label class="form-check-label" for="c1_incompletos">Incompletos (0)</label>
96:                                     </div>
97:                                 </td>
98:                                 <td class="text-center fw-bold fs-5 bg-light" id="calif1">-</td>
99:                             </tr>
100:                             <tr>
101:                                 <td>Dosis adecuada de producto a emplear</td>
102:                                 <td>
103:                                     <div class="form-check mb-2">
104:                                         <input class="form-check-input" type="radio" name="criterio2" id="c2_cumple" value="40">
105:                                         <label class="form-check-label" for="c2_cumple">Cumple (40)</label>
106:                                     </div>
107:                                     <div class="form-check">
108:                                         <input class="form-check-input" type="radio" name="criterio2" id="c2_nocumple" value="0">
109:                                         <label class="form-check-label" for="c2_nocumple">No cumple (0)</label>
110:                                     </div>
111:                                 </td>
112:                                 <td class="text-center fw-bold fs-5 bg-light" id="calif2">-</td>
113:                             </tr>
114:                             <tr>
115:                                 <td>Correcta cubicación y hermetizado</td>
116:                                 <td>
117:                                     <div class="form-check mb-2">
118:                                         <input class="form-check-input" type="radio" name="criterio3" id="c3_cumple" value="30">
119:                                         <label class="form-check-label" for="c3_cumple">Cumple (30)</label>
120:                                     </div>
121:                                     <div class="form-check">
122:                                         <input class="form-check-input" type="radio" name="criterio3" id="c3_nocumple" value="0">
123:                                         <label class="form-check-label" for="c3_nocumple">No cumple (0)</label>
124:                                     </div>
125:                                 </td>
126:                                 <td class="text-center fw-bold fs-5 bg-light" id="calif3">-</td>
127:                             </tr>
128:                             <tr class="table-primary">
129:                                 <td colspan="2" class="text-end fw-bold text-uppercase">Calificación total</td>
130:                                 <td class="text-center fw-bold fs-4 text-primary" id="total">0</td>
131:                             </tr>
132:                         </tbody>
133:                     </table>
134:                 </div>
135: 
136:                 <p class="small text-muted mb-4">
137:                     <i class="fas fa-info-circle me-1"></i> La calificación total de esta lista corresponde a un 100%. <br>
138:                     <strong>Nota:</strong> N/A significa que no aplica al punto mencionado y no se reflejará en la calificación.
139:                 </p>
140: 
141:                 <div class="row text-center mb-5 p-3 rounded-5" style="background-color: #f8f9fa; border: 1px dashed #ced4da;">
142:                     <div class="col-md-4 mb-2 mb-md-0">
143:                         <div class="form-check form-check-inline d-flex justify-content-center">
144:                             <input class="form-check-input me-2" type="radio" name="dictamen" id="aprobado" disabled>
145:                             <label class="form-check-label text-success fw-bold" for="aprobado">Aprobado (≥ 80 pts)</label>
146:                         </div>
147:                     </div>
148:                     <div class="col-md-4 mb-2 mb-md-0">
149:                         <div class="form-check form-check-inline d-flex justify-content-center">
150:                             <input class="form-check-input me-2" type="radio" name="dictamen" id="condicionado" disabled>
151:                             <label class="form-check-label text-warning fw-bold" for="condicionado">Condicionado (60 - 79 pts)</label>
152:                         </div>
153:                     </div>
154:                     <div class="col-md-4">
155:                         <div class="form-check form-check-inline d-flex justify-content-center">
156:                             <input class="form-check-input me-2" type="radio" name="dictamen" id="reprobado" disabled>
157:                             <label class="form-check-label text-danger fw-bold" for="reprobado">No Aprobado (< 60 pts)</label>
158:                         </div>
159:                     </div>
160:                 </div>
161: 
162:                 <div class="form-outline mb-5" data-mdb-input-init>
163:                     <textarea class="form-control" id="observaciones" rows="4"></textarea>
164:                     <label class="form-label" for="observaciones">Observaciones</label>
165:                 </div>
166: 
167:                 <div class="row text-center mt-5 px-4">
168:                     <div class="col-md-4 px-3">
169:                         <div class="signature-line text-muted">Elaboró</div>
170:                     </div>
171:                     <div class="col-md-4 px-3">
172:                         <div class="signature-line text-muted">Puesto</div>
173:                     </div>
174:                     <div class="col-md-4 px-3">
175:                         <div class="signature-line text-muted">Firma</div>
176:                     </div>
177:                 </div>
178: 
179:             </div>
180:         </div>
181:     </div>
182: 
183:     <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js"></script>
184:     
185:     <script>
186:         const radios = document.querySelectorAll('.form-check-input[type="radio"]');
187:         const spanTotal = document.getElementById('total');
188:         
189:         function calcularCalificacion() {
190:             let puntajeTotal = 0;
191:             let contestadas = 0; 
192: 
193:             for (let i = 1; i <= 3; i++) {
194:                 const seleccionado = document.querySelector(`input[name="criterio${i}"]:checked`);
195:                 const celdaCalificacion = document.getElementById(`calif${i}`);
196:                 
197:                 if (seleccionado) {
198:                     const valor = parseInt(seleccionado.value);
199:                     celdaCalificacion.textContent = valor;
200:                     puntajeTotal += valor;
201:                     contestadas++;
202:                 }
203:             }
204: 
205:             spanTotal.textContent = puntajeTotal;
206: 
207:             const chkAprobado = document.getElementById('aprobado');
208:             const chkCondicionado = document.getElementById('condicionado');
209:             const chkReprobado = document.getElementById('reprobado');
210: 
211:             chkAprobado.checked = false;
212:             chkCondicionado.checked = false;
213:             chkReprobado.checked = false;
214: 
215:             if (contestadas > 0) {
216:                 if (puntajeTotal >= 80) {
217:                     chkAprobado.checked = true;
218:                 } else if (puntajeTotal >= 60 && puntajeTotal <= 79) {
219:                     chkCondicionado.checked = true;
220:                 } else {
221:                     chkReprobado.checked = true;
222:                 }
223:             }
224:         }
225: 
226:         // Asignamos el evento 'change' a los radios de criterios (excluyendo los del dictamen)
227:         radios.forEach(radio => {
228:             if(radio.name.startsWith("criterio")) {
229:                 radio.addEventListener('change', calcularCalificacion);
230:             }
231:         });
232:     </script>
233: </body>
234: </html>

(End of file - total 234 lines)
</content>
```

---

## Assistant (Build · Big Pickle · 21.1s)

_Thinking:_

Now I'll rewrite the fumigacion file to match the style of control_plagas.html. Key changes:

1. Same CSS styles (eval-radio, radio-label, document-container, status-boxes, print styles, etc.)
2. Same layout structure (document-container instead of card)
3. Same header with logo image
4. Same info fields (label + border-bottom input)
5. Same div-based row-table for criteria
6. Same custom radio buttons
7. Same status boxes
8. Same signature layout
9. Same print button
10. Keep fumigacion-specific: conceptos, codigo/version/vigencia, scoring values
11. Update JS for fumigacion scoring

Let me write the complete file now.

**Tool: write**

**Input:**
```json
{
  "filePath": "/home/resendiz/Escritorio/laravel_projects/formatos_reevaluacion/control_plagas_fumigacion_.html",
  "content": "<!DOCTYPE html>\n<html lang=\"es\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Lista de Verificación - Control de Plagas (Fumigación) - PABSA</title>\n    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css\" rel=\"stylesheet\" />\n    <link href=\"https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap\" rel=\"stylesheet\" />\n    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css\" rel=\"stylesheet\" />\n    <style>\n        body { background-color: #e9ecef; font-family: 'Roboto', sans-serif; }\n        .document-container {\n            max-width: 1000px;\n            margin: 2rem auto;\n            background: white;\n            padding: 2.5rem;\n            box-shadow: 0 4px 24px rgba(0,0,0,0.12);\n            border-radius: 8px;\n        }\n        .text-x-small { font-size: 0.75rem; }\n        .row-table { margin-right: 0; margin-left: 0; }\n        .col-border { border: 1px solid #dee2e6; margin-top: -1px; margin-left: -1px; }\n\n        .eval-radio {\n            appearance: none;\n            width: 18px;\n            height: 18px;\n            border: 2px solid #adb5bd;\n            border-radius: 50%;\n            margin-right: 6px;\n            vertical-align: middle;\n            cursor: pointer;\n            transition: all 0.15s ease;\n            flex-shrink: 0;\n        }\n        .eval-radio:checked {\n            border-color: #0d6efd;\n            background-color: #0d6efd;\n            box-shadow: inset 0 0 0 4px white;\n        }\n        .eval-radio:hover { border-color: #0d6efd; }\n        .radio-label {\n            display: flex;\n            align-items: center;\n            padding: 6px 10px;\n            cursor: pointer;\n            transition: background 0.15s ease;\n            margin: 0;\n            gap: 6px;\n        }\n        .radio-label:hover { background: #f1f3f5; }\n        .radio-label.selected { background: #e7f1ff; font-weight: 500; }\n        .radio-label.selected .eval-radio { border-color: #0d6efd; }\n\n        .total-box {\n            font-size: 1.5rem;\n            transition: all 0.3s ease;\n        }\n        .total-box.approved { color: #198754; }\n        .total-box.conditional { color: #ffc107; }\n        .total-box.failed { color: #dc3545; }\n\n        .status-box { cursor: default; transition: all 0.2s ease; }\n        .status-box.active { background: #f8f9fa; }\n        .status-box.active.approved { border-color: #198754; background: #d1e7dd; }\n        .status-box.active.conditional { border-color: #ffc107; background: #fff3cd; }\n        .status-box.active.failed { border-color: #dc3545; background: #f8d7da; }\n\n        .score-cell { min-height: 100%; }\n        .eval-table { min-width: 640px; }\n\n        @page {\n            size: letter;\n            margin: 0.4in;\n        }\n        @media print {\n            html, body {\n                background: white;\n                width: 100%;\n                margin: 0;\n                padding: 0;\n                font-size: 9pt;\n            }\n            .container { max-width: 100%; padding: 0; margin: 0; }\n            .document-container {\n                max-width: 100%;\n                box-shadow: none;\n                border-radius: 0;\n                padding: 0.3rem 0;\n                margin: 0;\n                width: 100%;\n            }\n            .eval-radio { print-color-adjust: exact; -webkit-print-color-adjust: exact; }\n            .radio-label.selected { background: #e7f1ff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }\n            .radio-label.selected .eval-radio { border-color: #0d6efd; background-color: #0d6efd; box-shadow: inset 0 0 0 4px white; }\n            .no-print { display: none !important; }\n            .row { margin: 0; }\n            .border, .border-start, .border-end, .border-bottom, .border-top, .col-border { border-color: #333 !important; }\n            h5 { font-size: 11pt; }\n            h6 { font-size: 9pt; }\n            .text-x-small { font-size: 7pt; }\n            .small, .fw-bold.small { font-size: 7.5pt; }\n            .radio-label { padding: 3px 6px; gap: 4px; }\n            .eval-radio { width: 12px; height: 12px; }\n            .p-1 { padding: 2px !important; }\n            .p-2 { padding: 4px !important; }\n            .p-3 { padding: 6px !important; }\n            .py-2 { padding-top: 4px !important; padding-bottom: 4px !important; }\n            .mb-4 { margin-bottom: 6px !important; }\n            .mb-5 { margin-bottom: 8px !important; }\n            .mt-5 { margin-top: 8px !important; }\n            .pt-3 { padding-top: 4px !important; }\n            .total-box { font-size: 14pt; }\n            .status-box i { font-size: 14px; }\n            .eval-table { min-width: 100%; }\n            .overflow-auto { overflow: visible !important; }\n        }\n    </style>\n</head>\n<body>\n\n<div class=\"container\">\n    <div class=\"document-container\">\n\n        <!-- Header -->\n        <div class=\"row row-table align-items-stretch mb-4 d-flex header-row\">\n            <div class=\"col-3 col-border d-flex align-items-center justify-content-center p-3\">\n                <img class=\"img-fluid\" src=\"img/pabsa.png\" alt=\"PABSA\">\n            </div>\n            <div class=\"col-6 col-border text-center p-3\">\n                <h5 class=\"fw-bold mb-1\">LISTA DE VERIFICACIÓN</h5>\n                <h6 class=\"fw-bold mb-0 text-uppercase small\">Control de Plagas (Fumigación)</h6>\n            </div>\n            <div class=\"col-3 col-border p-2 text-x-small\">\n                <div class=\"row g-0\"><div class=\"col-6 fw-bold\">Código:</div><div class=\"col-6\">FO/GP/CP/005/17</div></div>\n                <div class=\"row g-0\"><div class=\"col-6 fw-bold\">Versión:</div><div class=\"col-6\">01</div></div>\n                <div class=\"row g-0\"><div class=\"col-6 fw-bold\">Vigencia:</div><div class=\"col-6 text-danger\">Abril 2027</div></div>\n                <div class=\"row g-0\"><div class=\"col-6 fw-bold\">Página:</div><div class=\"col-6\">1 de 1</div></div>\n            </div>\n        </div>\n\n        <!-- Proveedor / Fecha / Planta -->\n        <div class=\"row mb-4 info-row\">\n            <div class=\"col-5 border-bottom py-1\">\n                <span class=\"fw-bold small text-uppercase\">Nombre del proveedor:</span>\n                <input type=\"text\" class=\"form-control\" id=\"proveedor\">\n            </div>\n            <div class=\"col-3 border-bottom py-1\">\n                <span class=\"fw-bold small text-uppercase\">Fecha:</span>\n                <input type=\"date\" class=\"form-control\" id=\"fecha\">\n            </div>\n            <div class=\"col-4 border-bottom py-1\">\n                <span class=\"fw-bold small text-uppercase\">Planta:</span>\n                <input type=\"text\" class=\"form-control\" id=\"planta\">\n            </div>\n        </div>\n\n        <!-- Tabla responsive -->\n        <div class=\"overflow-auto\">\n            <div class=\"eval-table\">\n\n                <div class=\"row row-table bg-light text-center fw-bold small border\">\n                    <div class=\"col-3 py-2 border-end\">Concepto a verificar</div>\n                    <div class=\"col-3 py-2 border-end\">Criterio</div>\n                    <div class=\"col-2 py-2 border-end\">Puntos</div>\n                    <div class=\"col-2 py-2 border-end\">Calificación</div>\n                    <div class=\"col-2 py-2\">Resultado</div>\n                </div>\n\n                <!-- 1. Entrega del reporte completo y en tiempo (30 pts) -->\n                <div class=\"row row-table border-start border-end border-bottom align-items-stretch\">\n                    <div class=\"col-3 border-end p-2 d-flex align-items-center small\">Entrega del reporte completo y en tiempo <span class=\"fw-bold\">(30 pts)</span></div>\n                    <div class=\"col-3 border-end p-0 small\">\n                        <label class=\"radio-label selected\" data-points=\"30\">\n                            <input type=\"radio\" name=\"criterio1\" value=\"30\" class=\"eval-radio\" checked> Completos (30)\n                        </label>\n                        <label class=\"radio-label\" data-points=\"0\">\n                            <input type=\"radio\" name=\"criterio1\" value=\"0\" class=\"eval-radio\"> Incompletos (0)\n                        </label>\n                    </div>\n                    <div class=\"col-2 border-end p-0 text-center small\">\n                        <div class=\"p-1 border-bottom\">30</div>\n                        <div class=\"p-1\">0</div>\n                    </div>\n                    <div class=\"col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell\" id=\"calif1\">30</div>\n                    <div class=\"col-2 d-flex align-items-center justify-content-center small\" id=\"puntos1\">30</div>\n                </div>\n\n                <!-- 2. Dosis adecuada de producto a emplear (40 pts) -->\n                <div class=\"row row-table border-start border-end border-bottom align-items-stretch\">\n                    <div class=\"col-3 border-end p-2 d-flex align-items-center small\">Dosis adecuada de producto a emplear <span class=\"fw-bold\">(40 pts)</span></div>\n                    <div class=\"col-3 border-end p-0 small\">\n                        <label class=\"radio-label selected\" data-points=\"40\">\n                            <input type=\"radio\" name=\"criterio2\" value=\"40\" class=\"eval-radio\" checked> Cumple (40)\n                        </label>\n                        <label class=\"radio-label\" data-points=\"0\">\n                            <input type=\"radio\" name=\"criterio2\" value=\"0\" class=\"eval-radio\"> No cumple (0)\n                        </label>\n                    </div>\n                    <div class=\"col-2 border-end p-0 text-center small\">\n                        <div class=\"p-1 border-bottom\">40</div>\n                        <div class=\"p-1\">0</div>\n                    </div>\n                    <div class=\"col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell\" id=\"calif2\">40</div>\n                    <div class=\"col-2 d-flex align-items-center justify-content-center small\" id=\"puntos2\">40</div>\n                </div>\n\n                <!-- 3. Correcta cubicación y hermetizado (30 pts) -->\n                <div class=\"row row-table border-start border-end border-bottom align-items-stretch\">\n                    <div class=\"col-3 border-end p-2 d-flex align-items-center small\">Correcta cubicación y hermetizado <span class=\"fw-bold\">(30 pts)</span></div>\n                    <div class=\"col-3 border-end p-0 small\">\n                        <label class=\"radio-label selected\" data-points=\"30\">\n                            <input type=\"radio\" name=\"criterio3\" value=\"30\" class=\"eval-radio\" checked> Cumple (30)\n                        </label>\n                        <label class=\"radio-label\" data-points=\"0\">\n                            <input type=\"radio\" name=\"criterio3\" value=\"0\" class=\"eval-radio\"> No cumple (0)\n                        </label>\n                    </div>\n                    <div class=\"col-2 border-end p-0 text-center small\">\n                        <div class=\"p-1 border-bottom\">30</div>\n                        <div class=\"p-1\">0</div>\n                    </div>\n                    <div class=\"col-2 border-end d-flex align-items-center justify-content-center fw-bold score-cell\" id=\"calif3\">30</div>\n                    <div class=\"col-2 d-flex align-items-center justify-content-center small\" id=\"puntos3\">30</div>\n                </div>\n\n                <!-- CALIFICACIÓN TOTAL -->\n                <div class=\"row row-table border-start border-end border-bottom bg-light align-items-center\">\n                    <div class=\"col-8 text-end p-2 fw-bold small\">CALIFICACIÓN TOTAL</div>\n                    <div class=\"col-2 text-center p-2 fw-bold border-end total-box\" id=\"totalDisplay\">100</div>\n                    <div class=\"col-2 text-center p-2 fw-bold small\" id=\"totalPuntos\">100</div>\n                </div>\n\n            </div>\n        </div>\n\n        <p class=\"text-x-small mt-2 mb-4\">\n            La calificación total de esta lista corresponde a un 100%<br>\n            <strong>Nota:</strong> N/A significa que no aplica al punto mencionado y no se reflejará en la calificación.\n        </p>\n\n        <!-- Observaciones -->\n        <div class=\"mb-4\">\n            <label class=\"fw-bold small mb-1\">OBSERVACIONES:</label>\n            <textarea class=\"form-control\" rows=\"3\" style=\"resize: none;\" id=\"observaciones\" placeholder=\"Escriba aquí...\"></textarea>\n        </div>\n\n        <!-- Resultado -->\n        <div class=\"row mb-5 status-row\">\n            <div class=\"col-4\">\n                <div class=\"border p-2 d-flex align-items-center justify-content-between status-box approved\" id=\"statusAprobado\">\n                    <div>\n                        <div class=\"fw-bold small\">Aprobado:</div>\n                        <div class=\"text-x-small\">Igual o Mayor a 80 puntos</div>\n                    </div>\n                    <i class=\"fas fa-check-square fa-lg text-success\"></i>\n                </div>\n            </div>\n            <div class=\"col-4\">\n                <div class=\"border p-2 d-flex align-items-center justify-content-between text-muted status-box conditional\" id=\"statusCondicionado\">\n                    <div>\n                        <div class=\"fw-bold small\">Condicionado:</div>\n                        <div class=\"text-x-small\">De 60 a 79 puntos</div>\n                    </div>\n                    <i class=\"far fa-square fa-lg\"></i>\n                </div>\n            </div>\n            <div class=\"col-4\">\n                <div class=\"border p-2 d-flex align-items-center justify-content-between text-muted status-box failed\" id=\"statusNoAprobado\">\n                    <div>\n                        <div class=\"fw-bold small\">No Aprobado:</div>\n                        <div class=\"text-x-small\">Menor a 60 puntos</div>\n                    </div>\n                    <i class=\"far fa-square fa-lg\"></i>\n                </div>\n            </div>\n        </div>\n\n        <!-- Firmas -->\n        <div class=\"row mt-5 pt-3 signature-row\">\n            <div class=\"col-4 text-center\">\n                <div class=\"border-top border-dark mx-2 pt-2\">\n                    <p class=\"mb-0 fw-bold small\">Elaboró:</p>\n                    <p class=\"mb-0 fw-bold\">[Nombre]</p>\n                </div>\n            </div>\n            <div class=\"col-4 text-center\">\n                <div class=\"border-top border-dark mx-2 pt-2\">\n                    <p class=\"mb-0 fw-bold small\">Puesto:</p>\n                    <p class=\"mb-0 fw-bold\">[Puesto]</p>\n                </div>\n            </div>\n            <div class=\"col-4 text-center\">\n                <div class=\"border-top border-dark mx-2 pt-2\">\n                    <p class=\"mb-0 fw-bold small\">Firma</p>\n                </div>\n            </div>\n        </div>\n\n        <div class=\"text-center mt-4 no-print\">\n            <button class=\"btn btn-outline-primary btn-sm me-2\" onclick=\"window.print()\">\n                <i class=\"fas fa-print\"></i> Imprimir\n            </button>\n        </div>\n\n    </div>\n</div>\n\n<script>\ndocument.addEventListener('DOMContentLoaded', function () {\n    const radios = document.querySelectorAll('.eval-radio');\n\n    radios.forEach(radio => {\n        radio.addEventListener('change', function () {\n            const name = this.getAttribute('name');\n            document.querySelectorAll(`input[name=\"${name}\"]`).forEach(r => {\n                r.closest('.radio-label').classList.remove('selected');\n            });\n            if (this.checked) {\n                this.closest('.radio-label').classList.add('selected');\n            }\n            calcularTotal();\n        });\n    });\n\n    function calcularTotal() {\n        let suma = 0;\n\n        document.querySelectorAll('.eval-radio:checked').forEach(radio => {\n            const valor = parseFloat(radio.value) || 0;\n            const name = radio.getAttribute('name');\n            const idx = name.replace('criterio', '');\n            const califCell = document.getElementById('calif' + idx);\n            const puntosCell = document.getElementById('puntos' + idx);\n            if (califCell) califCell.textContent = valor;\n            if (puntosCell) puntosCell.textContent = valor;\n            suma += valor;\n        });\n\n        const totalDisplay = document.getElementById('totalDisplay');\n        const totalPuntos = document.getElementById('totalPuntos');\n        totalDisplay.textContent = suma;\n        totalPuntos.textContent = suma;\n        totalDisplay.className = 'col-2 text-center p-2 fw-bold border-end total-box';\n        if (suma >= 80) totalDisplay.classList.add('approved');\n        else if (suma >= 60) totalDisplay.classList.add('conditional');\n        else totalDisplay.classList.add('failed');\n\n        document.querySelectorAll('.status-box').forEach(b => {\n            b.classList.remove('active', 'approved', 'conditional', 'failed');\n            const icon = b.querySelector('i');\n            icon.className = 'far fa-square fa-lg';\n        });\n        if (suma >= 80) {\n            document.getElementById('statusAprobado').classList.add('active', 'approved');\n            document.getElementById('statusAprobado').querySelector('i').className = 'fas fa-check-square fa-lg text-success';\n        } else if (suma >= 60) {\n            document.getElementById('statusCondicionado').classList.add('active', 'conditional');\n            document.getElementById('statusCondicionado').querySelector('i').className = 'fas fa-check-square fa-lg text-warning';\n        } else {\n            document.getElementById('statusNoAprobado').classList.add('active', 'failed');\n            document.getElementById('statusNoAprobado').querySelector('i').className = 'fas fa-check-square fa-lg text-danger';\n        }\n    }\n\n    calcularTotal();\n});\n</script>\n\n<script type=\"text/javascript\" src=\"https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.js\"></script>\n</body>\n</html>\n"
}
```

**Output:**
```
Wrote file successfully.
```

---

## Assistant (Build · Big Pickle · 5.0s)

_Thinking:_

The file has been written successfully. Let me summarize the changes I made:

1. **Style**: Replaced the minimal style block with the full style block from `control_plagas.html`, including custom radio buttons, status boxes, print styles, etc.

2. **Layout**: Changed from MDB `card shadow-4` to the `document-container` layout with box-shadow and rounded corners.

3. **Header**: Now uses the same row-table/col-border structure with the PABSA logo image, matching `control_plagas.html`.

4. **Form fields**: Changed from MDB `form-outline` to label + input with border-bottom style.

5. **Table**: Converted from HTML `<table>` to div-based `.row-table` / `.col-*` layout matching `control_plagas.html`, with columns for Concepto, Criterio, Puntos, Calificación, and Resultado.

6. **Radio buttons**: Replaced standard form-check radios with custom `.eval-radio` and `.radio-label` styled radios.

7. **Status display**: Replaced disabled dictamen radio buttons with `.status-box` panels (Aprobado, Condicionado, No Aprobado) that highlight based on score.

8. **Signature area**: Now uses border-top styling matching `control_plagas.html`.

9. **Print support**: Added complete `@media print` styles and a print button.

10. **JavaScript**: Updated to use `data-points` attributes and match the new ID structure while keeping the same scoring logic (30+40+30 = 100, thresholds 80/60).

Listo. Apliqué el estilo completo de `control_plagas.html`:

- Misma estructura de layout (`document-container` con sombra y bordes redondeados)
- Mismo header con logo, col-border, y código/versión/vigencia
- Campos de formulario con label + input estilo borde inferior
- Tabla convertida a filas div con columnas Concepto / Criterio / Puntos / Calificación / Resultado
- Radios personalizados (`eval-radio` + `radio-label`)
- Paneles de resultado (Aprobado/Condicionado/No Aprobado) con resaltado dinámico
- Misma sección de firmas y botón de impresión
- Estilos de impresión completos
- JS actualizado manteniendo la lógica de puntuación original (30+40+30=100)

---

