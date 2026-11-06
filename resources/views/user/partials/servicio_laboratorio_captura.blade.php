<div class="card mb-4">
    <div class="card-header bg-light">
        <strong>Precisión del resultado</strong>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0 align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>Cantidad de análisis solicitados</th>
                        <th>Cantidad de resultados esperados</th>
                        <th>Variación</th>
                        <th>Calificación</th>
                        <th style="width:60px"></th>
                    </tr>
                </thead>
                <tbody id="lab-precision-body">
                    <tr class="lab-precision-row">
                        <td><input type="number" step="1" min="1" class="form-control form-control-sm lab-prec-solicitados" name="laboratorio[precision][0][solicitados]" required></td>
                        <td><input type="number" step="1" min="0" class="form-control form-control-sm lab-prec-esperados" name="laboratorio[precision][0][esperados]" required></td>
                        <td><input type="text" class="form-control form-control-sm lab-prec-var" readonly value="0"></td>
                        <td><input type="number" step="1" min="0" max="50" class="form-control form-control-sm lab-prec-calif" name="laboratorio[precision][0][calificacion]" placeholder="0-50" required></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger lab-remove-precision" disabled><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-2">
            <button type="button" class="btn btn-sm btn-primary" id="lab-add-precision"><i class="fa-solid fa-plus"></i> Agregar análisis</button>
            <span class="ms-3 small">Promedio precisión: <strong id="lab-prom-precision">0</strong> / 50</span>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-light">
        <strong>Tiempo de entrega</strong>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0 align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>Fecha de envío</th>
                        <th>Fecha compromiso</th>
                        <th>Fecha de entrega</th>
                        <th>Variación (días)</th>
                        <th>Calificación</th>
                        <th style="width:60px"></th>
                    </tr>
                </thead>
                <tbody id="lab-tiempo-body">
                    <tr class="lab-tiempo-row">
                        <td><input type="date" class="form-control form-control-sm lab-tiempo-envio" name="laboratorio[tiempo][0][fecha_envio]"></td>
                        <td><input type="date" class="form-control form-control-sm lab-tiempo-comp" name="laboratorio[tiempo][0][fecha_compromiso]" required></td>
                        <td><input type="date" class="form-control form-control-sm lab-tiempo-ent" name="laboratorio[tiempo][0][fecha_entrega]" required></td>
                        <td><input type="text" class="form-control form-control-sm lab-tiempo-var" readonly value="0"></td>
                        <td><input type="text" class="form-control form-control-sm lab-tiempo-calif" readonly value="0"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger lab-remove-tiempo" disabled><i class="fa-solid fa-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="p-2">
            <button type="button" class="btn btn-sm btn-primary" id="lab-add-tiempo"><i class="fa-solid fa-plus"></i> Agregar entrega</button>
            <span class="ms-3 small">Promedio tiempo: <strong id="lab-prom-tiempo">0</strong> / 50</span>
        </div>
    </div>
</div>

<div class="alert alert-secondary">
    <div class="row">
        <div class="col-md-4">Promedio precisión: <strong id="lab-sum-precision">0</strong></div>
        <div class="col-md-4">Promedio tiempo: <strong id="lab-sum-tiempo">0</strong></div>
        <div class="col-md-4">Total: <strong id="lab-total">0</strong> / 100</div>
    </div>
</div>

<script>
(function(){
    function recalcPrecision(){
        var sum=0, count=0;
        document.querySelectorAll('.lab-precision-row').forEach(function(row){
            var sol = parseFloat(row.querySelector('.lab-prec-solicitados').value)||0;
            var esp = parseFloat(row.querySelector('.lab-prec-esperados').value)||0;
            var varEl = row.querySelector('.lab-prec-var');
            var calEl = row.querySelector('.lab-prec-calif');
            if(sol>0 || row.querySelector('.lab-prec-solicitados').value !== '' || row.querySelector('.lab-prec-esperados').value !== ''){
                varEl.value = sol - esp;
            }else{
                varEl.value='0';
            }
            if(sol>0){
                var cal = parseFloat(calEl.value)||0;
                sum+=cal; count++;
            }
        });
        document.querySelectorAll('.lab-remove-precision').forEach(function(btn, idx){
            btn.disabled = document.querySelectorAll('.lab-precision-row').length <=1;
        });
        var prom = count>0 ? sum/count : 0;
        document.getElementById('lab-prom-precision').textContent = prom.toFixed(2);
        document.getElementById('lab-sum-precision').textContent = prom.toFixed(2);
        recalcTotal();
    }
    function recalcTiempo(){
        var sum=0, count=0;
        document.querySelectorAll('.lab-tiempo-row').forEach(function(row){
            var comp = row.querySelector('.lab-tiempo-comp').value;
            var ent = row.querySelector('.lab-tiempo-ent').value;
            var varEl = row.querySelector('.lab-tiempo-var');
            var calEl = row.querySelector('.lab-tiempo-calif');
            if(comp && ent){
                var c=new Date(comp+'T00:00:00');
                var e=new Date(ent+'T00:00:00');
                if(e>=c){
                    var diff = Math.floor((e-c)/(1000*60*60*24));
                    varEl.value = diff;
                    var cal=0;
                    if(diff <=1) cal=50; else if(diff <=4) cal=30; else cal=0;
                    calEl.value = cal;
                    sum+=cal; count++;
                }else{
                    varEl.value='0'; calEl.value='0';
                }
            }else{
                varEl.value='0'; calEl.value='0';
            }
        });
        document.querySelectorAll('.lab-remove-tiempo').forEach(function(btn, idx){
            btn.disabled = document.querySelectorAll('.lab-tiempo-row').length <=1;
        });
        var prom = count>0 ? sum/count : 0;
        document.getElementById('lab-prom-tiempo').textContent = prom.toFixed(2);
        document.getElementById('lab-sum-tiempo').textContent = prom.toFixed(2);
        recalcTotal();
    }
    function recalcTotal(){
        var p = parseFloat(document.getElementById('lab-sum-precision').textContent)||0;
        var t = parseFloat(document.getElementById('lab-sum-tiempo').textContent)||0;
        document.getElementById('lab-total').textContent = (p+t).toFixed(2);
    }
    document.getElementById('lab-add-precision').addEventListener('click', function(){
        var body = document.getElementById('lab-precision-body');
        var idx = body.querySelectorAll('.lab-precision-row').length;
        var tr = document.createElement('tr');
        tr.className = 'lab-precision-row';
        tr.innerHTML = '<td><input type="number" step="1" min="1" class="form-control form-control-sm lab-prec-solicitados" name="laboratorio[precision]['+idx+'][solicitados]" required></td>'+
        '<td><input type="number" step="1" min="0" class="form-control form-control-sm lab-prec-esperados" name="laboratorio[precision]['+idx+'][esperados]" required></td>'+
        '<td><input type="text" class="form-control form-control-sm lab-prec-var" readonly value="0"></td>'+
        '<td><input type="number" step="1" min="0" max="50" class="form-control form-control-sm lab-prec-calif" name="laboratorio[precision]['+idx+'][calificacion]" placeholder="0-50" required></td>'+
        '<td><button type="button" class="btn btn-sm btn-outline-danger lab-remove-precision"><i class="fa-solid fa-trash"></i></button></td>';
        body.appendChild(tr);
        bindPrecision(tr);
        recalcPrecision();
    });
    document.getElementById('lab-add-tiempo').addEventListener('click', function(){
        var body = document.getElementById('lab-tiempo-body');
        var idx = body.querySelectorAll('.lab-tiempo-row').length;
        var tr = document.createElement('tr');
        tr.className = 'lab-tiempo-row';
        tr.innerHTML = '<td><input type="date" class="form-control form-control-sm lab-tiempo-envio" name="laboratorio[tiempo]['+idx+'][fecha_envio]"></td>'+
        '<td><input type="date" class="form-control form-control-sm lab-tiempo-comp" name="laboratorio[tiempo]['+idx+'][fecha_compromiso]" required></td>'+
        '<td><input type="date" class="form-control form-control-sm lab-tiempo-ent" name="laboratorio[tiempo]['+idx+'][fecha_entrega]" required></td>'+
        '<td><input type="text" class="form-control form-control-sm lab-tiempo-var" readonly value="0"></td>'+
        '<td><input type="text" class="form-control form-control-sm lab-tiempo-calif" readonly value="0"></td>'+
        '<td><button type="button" class="btn btn-sm btn-outline-danger lab-remove-tiempo"><i class="fa-solid fa-trash"></i></button></td>';
        body.appendChild(tr);
        bindTiempo(tr);
        recalcTiempo();
    });
    function bindPrecision(tr){
        tr.querySelector('.lab-prec-solicitados').addEventListener('input', recalcPrecision);
        tr.querySelector('.lab-prec-esperados').addEventListener('input', recalcPrecision);
        tr.querySelector('.lab-prec-calif').addEventListener('input', recalcPrecision);
        tr.querySelector('.lab-remove-precision').addEventListener('click', function(){
            if(document.querySelectorAll('.lab-precision-row').length>1){
                tr.remove();
                reindexPrecision();
                recalcPrecision();
            }
        });
    }
    function bindTiempo(tr){
        tr.querySelector('.lab-tiempo-comp').addEventListener('change', recalcTiempo);
        tr.querySelector('.lab-tiempo-ent').addEventListener('change', recalcTiempo);
        tr.querySelector('.lab-tiempo-envio').addEventListener('change', recalcTiempo);
        tr.querySelector('.lab-remove-tiempo').addEventListener('click', function(){
            if(document.querySelectorAll('.lab-tiempo-row').length>1){
                tr.remove();
                reindexTiempo();
                recalcTiempo();
            }
        });
    }
    function reindexPrecision(){
        document.querySelectorAll('.lab-precision-row').forEach(function(row, idx){
            row.querySelector('.lab-prec-solicitados').name = 'laboratorio[precision]['+idx+'][solicitados]';
            row.querySelector('.lab-prec-esperados').name = 'laboratorio[precision]['+idx+'][esperados]';
            row.querySelector('.lab-prec-calif').name = 'laboratorio[precision]['+idx+'][calificacion]';
        });
    }
    function reindexTiempo(){
        document.querySelectorAll('.lab-tiempo-row').forEach(function(row, idx){
            row.querySelector('.lab-tiempo-envio').name = 'laboratorio[tiempo]['+idx+'][fecha_envio]';
            row.querySelector('.lab-tiempo-comp').name = 'laboratorio[tiempo]['+idx+'][fecha_compromiso]';
            row.querySelector('.lab-tiempo-ent').name = 'laboratorio[tiempo]['+idx+'][fecha_entrega]';
        });
    }
    document.querySelectorAll('.lab-precision-row').forEach(bindPrecision);
    document.querySelectorAll('.lab-tiempo-row').forEach(bindTiempo);
    recalcPrecision(); recalcTiempo();
})();
</script>
