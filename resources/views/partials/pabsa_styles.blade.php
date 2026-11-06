<style>
    .pabsa-bg { background-color: #e9ecef; padding: 1.5rem 0; min-height: calc(100vh - 180px); }
    .pabsa-doc {
        max-width: 1050px;
        margin: 0 auto;
        background: white;
        padding: 2.5rem;
        box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        border-radius: 8px;
    }
    .col-border { border: 1px solid #dee2e6; margin-top: -1px; margin-left: -1px; }
    .text-x-small { font-size: 0.7rem; }
    .bg-header { background-color: #4d4d4d; color: #fff; }

    .eval-radio {
        appearance: none;
        width: 18px;
        height: 18px;
        border: 2px solid #adb5bd;
        border-radius: 50%;
        margin-right: 6px;
        vertical-align: middle;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .eval-radio:checked {
        border-color: #0d6efd;
        background-color: #0d6efd;
        box-shadow: inset 0 0 0 4px white;
    }
    .eval-radio:hover { border-color: #0d6efd; }
    .radio-label {
        display: flex;
        align-items: center;
        padding: 6px 10px;
        cursor: pointer;
        transition: background 0.15s ease;
        margin: 0;
        gap: 6px;
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .radio-label:hover { background: #f1f3f5; }
    .radio-label.selected { background: #e7f1ff; font-weight: 500; }
    .radio-label.selected .eval-radio { border-color: #0d6efd; }

    .radio-label--locked { background: #f8f9fa; opacity: 0.9; cursor: not-allowed; }
    .radio-label--locked input { cursor: not-allowed; }
    .row-criterio--pendiente { background-color: #f8f9fa; }
    .bg-light-success { background-color: #f6fff9; }

    .eval-option-row { display: flex; align-items: stretch; }
    .eval-option-row + .eval-option-row { border-top: 1px solid #dee2e6; }
    .eval-option-row .radio-label { flex: 1 1 0; align-self: stretch; }
    .eval-option-points { flex: 0 0 50%; display: flex; align-items: center; justify-content: center; text-align: center; border-left: 1px solid #dee2e6; font-weight: 600; padding: 6px 8px; }
    .eval-option-row--evaluador .eval-option-points { flex-basis: 25%; }
    .eval-option-numeric-left { flex: 1 1 0; min-width: 0; }
    .eval-option-numeric-right { flex: 0 0 50%; display: flex; align-items: center; justify-content: center; text-align: center; border-left: 1px solid #dee2e6; font-weight: 600; padding: 6px 8px; }
    .eval-option-row--evaluador .eval-option-numeric-right { flex-basis: 25%; }

    .total-box { font-size: 1.5rem; transition: all 0.3s ease; }
    .total-box.approved { color: #198754; }
    .total-box.conditional { color: #b8860b; }
    .total-box.failed { color: #dc3545; }

    .status-box { cursor: default; transition: all 0.2s ease; }
    .status-box.active.approved { border-color: #198754; background: #d1e7dd; }
    .status-box.active.conditional { border-color: #b8860b; background: #fff3cd; }
    .status-box.active.failed { border-color: #dc3545; background: #f8d7da; }

    .eval-table { min-width: 700px; }

    .calif-input { max-width: 90px; display: inline-block; }

    @page { size: letter; margin: 0.4in; }

    @media print {
        html, body { background: white; width: 100%; margin: 0; padding: 0; font-size: 9pt; }
        .pabsa-bg { background: white; padding: 0; min-height: 0; }
        .pabsa-doc { max-width: 100%; box-shadow: none; border-radius: 0; padding: 0.3rem 0; margin: 0; width: 100%; }
        .print-hide { display: none !important; }
        .eval-radio { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        .radio-label.selected { background: #e7f1ff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .radio-label.selected .eval-radio { border-color: #0d6efd; background-color: #0d6efd; box-shadow: inset 0 0 0 4px white; }
        .no-print { display: none !important; }
        .row { margin: 0; }
        .border, .border-start, .border-end, .border-bottom, .col-border, .bg-header { border-color: #333 !important; }
        h5 { font-size: 11pt; }
        h6 { font-size: 8pt; }
        .text-x-small { font-size: 6.5pt; }
        .small, .fw-bold.small { font-size: 7pt; }
        .radio-label { padding: 2px 6px; gap: 4px; }
        .eval-radio { width: 11px; height: 11px; }
        .p-1 { padding: 2px !important; }
        .p-2 { padding: 3px !important; }
        .p-3 { padding: 4px !important; }
        .py-2 { padding-top: 3px !important; padding-bottom: 3px !important; }
        .mb-4 { margin-bottom: 5px !important; }
        .mb-5 { margin-bottom: 6px !important; }
        .total-box { font-size: 13pt; }
        .status-box i { font-size: 12px; }
        .eval-table { min-width: 100%; }
        .overflow-auto { overflow: visible !important; }
        .info-row .form-control { border: none !important; border-bottom: 1px solid #333 !important; background: transparent !important; padding-left: 1px !important; }
        .eval-option-row + .eval-option-row { border-top: 1px solid #333 !important; }
        .eval-option-points { border-left: 1px solid #333 !important; padding: 2px 4px; font-size: 7pt; }
        .eval-option-numeric-right { border-left: 1px solid #333 !important; padding: 2px 4px; font-size: 7pt; }
    }
</style>