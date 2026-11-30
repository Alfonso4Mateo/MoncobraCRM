@push('css')
<style>
@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap');
:root {
    --ledger-primary: #173e67;
    --ledger-ink: #0f2237;
    --ledger-surface: #f4f7fb;
    --ledger-low: #f8fafc;
    --ledger-muted: #667085;
    --ledger-line: #dbe3ef;
    --ledger-shadow: 0 12px 28px rgba(15, 23, 42, 0.05);
}
body, .content-wrapper { font-family: 'Manrope', 'Segoe UI', sans-serif; background: var(--ledger-surface); color: var(--ledger-ink); }
.main-header, .main-sidebar, .content-wrapper .met-tabs, .content-wrapper .plant-tabs, .content-wrapper .it-tabs {
    background: rgba(244, 247, 251, 0.9);
}
.met-heading h1, .plant-heading h1, .it-header h1, .asset-detail-head h1, .met-form-head h1, .plant-form-head h1, .it-form-heading h1, .catalog-head h1 {
    color: var(--ledger-primary);
    font-weight: 800;
}
.met-heading p, .plant-heading p, .it-header p, .asset-detail-head p, .met-form-head p, .plant-form-head p, .it-form-heading p, .catalog-head p {
    color: var(--ledger-muted);
}
.met-kpi, .plant-kpi, .it-kpi, .asset-stat, .met-filters, .plant-filters, .it-toolbar, .asset-toolbar, .met-card, .plant-card, .it-card, .asset-card, .met-bottom, .plant-bottom, .it-bottom, .detail-panel, .asset-form-ux .ux-step-panel, .asset-form-ux .ux-step-actions, .met-form, .plant-form, .it-form-card, .catalog-form, .family-dialog, .detail-dialog {
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    box-shadow: var(--ledger-shadow) !important;
}
.met-btn, .plant-btn, .it-btn, .detail-btn, .met-form .btn, .plant-form .btn, .it-form-card .btn, .catalog-form .btn {
    border-radius: 10px !important;
    font-weight: 700;
}
.met-btn-main, .plant-btn-main, .it-btn-primary, .detail-btn-main, .met-submit, .plant-submit, .it-primary, .catalog-submit, .asset-form-ux .ux-save {
    background: linear-gradient(135deg, #173e67, #2f6b9c) !important;
    border: 0 !important;
    box-shadow: 0 8px 18px rgba(23, 62, 103, 0.18) !important;
    color: #fff !important;
}
.met-btn-soft, .plant-btn-soft, .it-btn-light, .detail-btn-soft, .met-form .btn-light, .plant-form .btn-light, .it-form-card .btn-light, .catalog-form .btn-light {
    background: #eef3f8 !important;
    border: 1px solid var(--ledger-line) !important;
    color: var(--ledger-primary) !important;
}
.met-filters .form-control, .plant-filters .form-control, .it-toolbar .form-control, .met-form .form-control, .plant-form .form-control, .it-form-card .form-control, .catalog-form .form-control, .detail-dialog .form-control {
    border: 1px solid var(--ledger-line) !important;
    border-radius: 10px !important;
    background: #ffffff;
    color: var(--ledger-ink);
}
.met-filters .form-control:focus, .plant-filters .form-control:focus, .it-toolbar .form-control:focus, .met-form .form-control:focus, .plant-form .form-control:focus, .it-form-card .form-control:focus, .catalog-form .form-control:focus, .detail-dialog .form-control:focus {
    outline: 0;
    border-color: var(--ledger-primary) !important;
    box-shadow: 0 0 0 3px rgba(23, 62, 103, 0.10) !important;
    background: #fff;
}
.met-kpi .label, .plant-kpi .label, .it-kpi .label, .asset-stat .label, .met-detail label, .plant-detail label, .it-detail label, .detail-summary dt, .detail-spec-list span, .met-form label, .plant-form label, .it-form-card label, .catalog-form label {
    font-size: 0.74rem;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: #64748b;
    font-weight: 800;
}
.met-tabs, .plant-tabs, .it-tabs, .dash-tabs {
    border-bottom: 1px solid #e2e8f0 !important;
}
.met-tabs a.active, .plant-tabs a.active, .it-tabs a.active, .dash-tabs a.active {
    color: var(--ledger-primary) !important;
    border-bottom: 3px solid var(--ledger-primary) !important;
    background: transparent !important;
}
.asset-form-ux .form-control, .asset-toolbar .form-control, .events-filter {
    border: 1px solid var(--ledger-line) !important;
    border-radius: 10px !important;
    background: #ffffff;
    color: var(--ledger-ink);
}
.asset-form-ux .form-control:focus, .asset-toolbar .form-control:focus, .events-filter:focus {
    outline: 0;
    border-color: var(--ledger-primary) !important;
    box-shadow: 0 0 0 3px rgba(23, 62, 103, 0.10) !important;
    background: #fff;
}
</style>
@endpush
