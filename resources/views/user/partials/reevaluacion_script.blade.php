<script>
(function () {
    var selectProveedorEl = document.getElementById('select_proveedor');
    if (selectProveedorEl && typeof Choices !== 'undefined') {
        new Choices('#select_proveedor', {
            searchEnabled: true,
            searchPlaceholderValue: 'Buscar proveedor...',
            itemSelectText: '',
            shouldSort: false
        });
    }

    var contenido = document.getElementById('form_reevaluacion');
    if (!contenido) return;

    var tipoFormato = contenido.getAttribute('data-tipo');
    var umbralAprobado = parseFloat(contenido.getAttribute('data-umbral-aprobado'));
    var umbralCondicionadoRaw = contenido.getAttribute('data-umbral-condicionado');
    var umbralCondicionado = umbralCondicionadoRaw === '' || umbralCondicionadoRaw === null ? null : parseFloat(umbralCondicionadoRaw);

    var fechaEl = document.getElementById('fecha');
    if (fechaEl) {
        var hoy = new Date().toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' });
        fechaEl.textContent = 'Fecha: ' + hoy;
    }

    function aporteCriterio(row) {
        var tipo = row.getAttribute('data-tipo-entrada');
        var peso = parseFloat(row.getAttribute('data-peso')) || 0;

        if (tipo === 'radio') {
            var seleccionado = row.querySelector('.eval-radio:checked');
            if (!seleccionado) return null;
            var valor = parseFloat(seleccionado.getAttribute('data-valor')) || 0;
            return tipoFormato === 'ponderado' ? (valor / 100) * peso : valor;
        }

        var suma = 0, n = 0;
        row.querySelectorAll('.numero-input').forEach(function (inp) {
            var v = parseFloat(inp.value);
            if (!isNaN(v)) { suma += v; n++; }
        });
        return n > 0 ? suma / n : null;
    }

    function aplicarEstado(total) {
        var boxes = document.querySelectorAll('.status-box');
        boxes.forEach(function (b) {
            b.classList.remove('active', 'approved', 'conditional', 'failed');
            var icon = b.querySelector('i');
            if (icon) icon.className = 'far fa-square fa-lg me-2';
        });

        var totalBox = document.getElementById('totalDisplay');
        if (!totalBox) return;
        totalBox.className = 'col-2 text-center p-2 fw-bold total-box';
        if (!(total > 0)) {
            totalBox.textContent = '--';
            return;
        }

        totalBox.textContent = (Math.round(total * 100) / 100).toString();
        if (total >= umbralAprobado) {
            totalBox.classList.add('approved');
            activar('statusAprobado', 'success');
        } else if (umbralCondicionado !== null && total >= umbralCondicionado) {
            totalBox.classList.add('conditional');
            activar('statusCondicionado', 'warning');
        } else {
            totalBox.classList.add('failed');
            activar('statusNoAprobado', 'danger');
        }
    }

    function activar(id, tono) {
        var box = document.getElementById(id);
        if (!box) return;
        box.classList.add('active', id === 'statusAprobado' ? 'approved' : id === 'statusCondicionado' ? 'conditional' : 'failed');
        var icon = box.querySelector('i');
        if (icon) icon.className = 'fas fa-check-square fa-lg ' + (tono === 'success' ? 'text-success' : tono === 'warning' ? 'text-warning' : 'text-danger') + ' me-2';
    }

    function recalcular() {
        var total = 0;
        var hayRespuestas = false;

        document.querySelectorAll('.row-criterio').forEach(function (row) {
            var id = row.getAttribute('data-criterio-id');
            var peso = parseFloat(row.getAttribute('data-peso')) || 0;
            var app = aporteCriterio(row);

            var score = document.getElementById('score' + id);
            var result = document.getElementById('result' + id);

            if (app === null) {
                if (score) score.textContent = '--';
                if (result) result.textContent = '';
                return;
            }

            hayRespuestas = true;
            total += app;

            if (tipoFormato === 'ponderado') {
                var seleccionado = row.querySelector('.eval-radio:checked');
                var valorCrudo = seleccionado ? parseFloat(seleccionado.getAttribute('data-valor')) || 0 : 0;
                if (score) score.textContent = (Math.round(app * 100) / 100) + '%';
                if (result) result.textContent = Math.round(valorCrudo);
            } else {
                if (score) score.textContent = (Math.round(app * 100) / 100).toString();
                if (result) result.textContent = peso > 0 ? (Math.round((app / peso) * 1000) / 10) + '%' : '';
            }
        });

        aplicarEstado(hayRespuestas ? total : 0);
    }

    document.querySelectorAll('.eval-radio').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var name = this.getAttribute('name');
            document.querySelectorAll('input[name="' + name + '"]').forEach(function (r) {
                var label = r.closest('.radio-label');
                if (label) label.classList.remove('selected');
            });
            if (this.checked) {
                var own = this.closest('.radio-label');
                if (own) own.classList.add('selected');
            }
            recalcular();
        });
    });

    function agregarFila(btn) {
        var criterioId = btn.getAttribute('data-criterio');
        var peso = btn.getAttribute('data-peso');
        var contenedor = document.querySelector('.numero-rows[data-criterio="' + criterioId + '"]');
        if (!contenedor) return;

        var input = document.createElement('input');
        input.type = 'number';
        input.step = '1';
        input.min = '0';
        input.max = peso;
        input.name = 'numeros[' + criterioId + '][]';
        input.className = 'form-control form-control-sm text-center calif-input numero-input';
        input.placeholder = '0 - ' + peso;

        var btnQuitar = document.createElement('button');
        btnQuitar.type = 'button';
        btnQuitar.className = 'btn btn-outline-danger btn-sm btn-quitar-fila';
        btnQuitar.innerHTML = '<i class="fas fa-xmark"></i>';

        var wrap = document.createElement('span');
        wrap.className = 'd-inline-flex gap-1';
        wrap.appendChild(input);
        wrap.appendChild(btnQuitar);

        contenedor.appendChild(wrap);

        input.addEventListener('input', recalcular);
        btnQuitar.addEventListener('click', function () {
            wrap.remove();
            recalcular();
        });
    }

    document.querySelectorAll('.btn-agregar-fila').forEach(function (btn) {
        btn.addEventListener('click', function () { agregarFila(btn); });
    });

    document.querySelectorAll('.numero-input').forEach(function (inp) {
        inp.addEventListener('input', recalcular);
    });
    document.querySelectorAll('.btn-quitar-fila').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var wrap = btn.closest('span');
            if (wrap) wrap.remove();
            recalcular();
        });
    });

    recalcular();
})();
</script>
