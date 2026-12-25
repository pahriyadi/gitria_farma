<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<style>
    /* ========================================================================= */
    /* FULL-WIDTH SPACIOUS VERTICAL CLINICAL EMR (CLEAN & STREAMLINED SIDEBAR)   */
    /* ========================================================================= */
    
    /* Sticky Sidebar Container (Terkunci & Tidak ikut ter-scroll) */
    .emr-sidebar-sticky {
        position: -webkit-sticky;
        position: sticky;
        top: 75px;
        max-height: calc(100vh - 85px);
        display: flex;
        flex-direction: column;
    }
    .emr-sidebar-card {
        border-radius: 14px !important;
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 85px);
        overflow: hidden;
    }
    body:not(.dark-mode) .emr-sidebar-card {
        border: 1px solid rgba(255, 255, 255, 0.65) !important;
        background: rgba(255, 254, 251, 0.34) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }
    body.dark-mode .emr-sidebar-card,
    .dark-mode .emr-sidebar-card {
        border: 1px solid rgba(212, 168, 67, 0.25) !important;
        background: rgba(15, 23, 42, 0.55) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35) !important;
    }

    .emr-sidebar-card .card-header-streamlined {
        flex-shrink: 0;
        padding: 8px 10px;
    }
    body:not(.dark-mode) .emr-sidebar-card .card-header-streamlined {
        background: linear-gradient(90deg, rgba(11, 111, 104, 0.10) 0%, rgba(255, 254, 251, 0.40) 55%, rgba(241, 189, 38, 0.14) 100%) !important;
        border-bottom: 1px solid rgba(11, 111, 104, 0.15) !important;
    }
    body.dark-mode .emr-sidebar-card .card-header-streamlined,
    .dark-mode .emr-sidebar-card .card-header-streamlined {
        background: rgba(20, 24, 28, 0.55) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.10) !important;
    }
    body.dark-mode .card-header-streamlined h6,
    .dark-mode .card-header-streamlined h6 {
        color: #f3f4f6 !important;
    }

    .sidebar-queue-scroll {
        flex: 1;
        overflow-y: auto;
        padding: 8px 10px;
        max-height: calc(100vh - 210px);
        min-height: 300px;
        scrollbar-width: thin;
    }
    body:not(.dark-mode) .sidebar-queue-scroll {
        background: transparent !important;
        scrollbar-color: rgba(11, 111, 104, 0.35) transparent;
    }
    body.dark-mode .sidebar-queue-scroll,
    .dark-mode .sidebar-queue-scroll {
        background: transparent !important;
        scrollbar-color: #374151 transparent !important;
    }
    .sidebar-queue-scroll::-webkit-scrollbar {
        width: 6px;
    }
    body:not(.dark-mode) .sidebar-queue-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    body:not(.dark-mode) .sidebar-queue-scroll::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 4px;
    }
    body:not(.dark-mode) .sidebar-queue-scroll::-webkit-scrollbar-thumb:hover {
        background-color: #94a3b8;
    }
    body.dark-mode .sidebar-queue-scroll::-webkit-scrollbar-track,
    .dark-mode .sidebar-queue-scroll::-webkit-scrollbar-track {
        background: #181b1f !important;
    }
    body.dark-mode .sidebar-queue-scroll::-webkit-scrollbar-thumb,
    .dark-mode .sidebar-queue-scroll::-webkit-scrollbar-thumb {
        background-color: #374151 !important;
        border-radius: 4px;
    }
    body.dark-mode .sidebar-queue-scroll::-webkit-scrollbar-thumb:hover,
    .dark-mode .sidebar-queue-scroll::-webkit-scrollbar-thumb:hover {
        background-color: #4b5563 !important;
    }

    /* Queue Patient Item Card Styling (Kompak & Bersih) */
    .visit-item {
        border-radius: 10px !important;
        transition: all 0.15s ease-in-out;
        padding: 6px 8px !important;
        margin-bottom: 5px !important;
        cursor: pointer;
        display: block;
        text-decoration: none !important;
        box-sizing: border-box !important;
        position: relative !important;
        overflow: visible !important;
    }
    body:not(.dark-mode) .visit-item {
        border: 1px solid rgba(212, 168, 67, 0.25) !important;
        background: rgba(255, 254, 251, 0.24) !important;
    }
    body:not(.dark-mode) .visit-item:hover {
        background-color: rgba(241, 189, 38, 0.16) !important;
        border-color: rgba(11, 111, 104, 0.35) !important;
    }
    body:not(.dark-mode) .visit-item.active {
        background-color: rgba(11, 111, 104, 0.12) !important;
        border-color: #0B6F68 !important;
        border-left: 4px solid #F1BD26 !important;
        box-shadow: 0 4px 12px rgba(6, 63, 60, 0.10);
    }
    body.dark-mode .visit-item,
    .dark-mode .visit-item {
        border: 1px solid #374151 !important;
        background: #1f2328 !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode .visit-item:hover,
    .dark-mode .visit-item:hover {
        background-color: #262b32 !important;
        border-color: #4b5563 !important;
    }
    body.dark-mode .visit-item.active,
    .dark-mode .visit-item.active {
        background-color: rgba(13, 148, 136, 0.15) !important;
        border-color: #0d9488 !important;
        border-left: 4px solid #14b8a6 !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
    }
    .visit-item.visit-item-revision {
        border-left: 4px solid #dc2626 !important;
    }
    body:not(.dark-mode) .visit-item.visit-item-revision {
        background: rgba(254, 226, 226, 0.32) !important;
    }
    body.dark-mode .visit-item.visit-item-revision,
    .dark-mode .visit-item.visit-item-revision {
        background: rgba(127, 29, 29, 0.28) !important;
    }
    body:not(.dark-mode) #soap-revision-alert {
        background: rgba(254, 226, 226, 0.45) !important;
        border: 1.5px solid rgba(220, 38, 38, 0.45) !important;
        border-left: 5px solid #dc2626 !important;
        border-radius: 12px;
        color: #7f1d1d !important;
    }
    body.dark-mode #soap-revision-alert,
    .dark-mode #soap-revision-alert {
        background: rgba(127, 29, 29, 0.35) !important;
        border: 1.5px solid rgba(248, 113, 113, 0.40) !important;
        border-left: 5px solid #ef4444 !important;
        border-radius: 12px;
        color: #fecaca !important;
    }
    body:not(.dark-mode) #existing-racik-box {
        background: rgba(254, 243, 199, 0.26) !important;
        border: 1px solid rgba(212, 168, 67, 0.38) !important;
        border-radius: 10px;
    }
    body.dark-mode #existing-racik-box,
    .dark-mode #existing-racik-box {
        background: rgba(30, 41, 59, 0.55) !important;
        border: 1px solid rgba(212, 168, 67, 0.28) !important;
        border-radius: 10px;
        color: #f3f4f6 !important;
    }
    body.dark-mode .visit-item strong,
    body.dark-mode .visit-item h6,
    body.dark-mode .visit-item .text-dark,
    .dark-mode .visit-item strong,
    .dark-mode .visit-item h6,
    .dark-mode .visit-item .text-dark {
        color: #f3f4f6 !important;
    }
    body.dark-mode .visit-item .text-muted,
    body.dark-mode .visit-item .text-secondary,
    .dark-mode .visit-item .text-muted,
    .dark-mode .visit-item .text-secondary {
        color: #9ca3af !important;
    }

    /* Micro Action Buttons in Queue Item */
    .btn-micro-action {
        height: 21px !important;
        line-height: 19px !important;
        padding: 0 5px !important;
        font-size: 10px !important;
        border-radius: 3px !important;
        font-weight: 600 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 3px;
        transition: all 0.15s ease;
    }

    .emr-workspace-card {
        border-radius: 14px !important;
        overflow: visible !important;
    }
    body:not(.dark-mode) .card.emr-workspace-card,
    body:not(.dark-mode) .emr-workspace-card {
        border: 1px solid rgba(255, 255, 255, 0.65) !important;
        background: rgba(255, 254, 251, 0.34) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04) !important;
    }
    body:not(.dark-mode) #workspace-card > .card-body {
        background-color: transparent !important;
        padding: 10px 12px !important;
    }
    body.dark-mode .emr-workspace-card,
    .dark-mode .emr-workspace-card {
        border: 1px solid rgba(212, 168, 67, 0.25) !important;
        background: rgba(15, 23, 42, 0.55) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35) !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode #workspace-card > .card-body,
    .dark-mode #workspace-card > .card-body {
        background-color: transparent !important;
        padding: 10px 12px !important;
    }

    /* ZONE A: Compact EMR Patient Banner & Inline Vitals Strip */
    .emr-patient-hero {
        padding: 8px 12px;
        border-top-left-radius: 13px;
        border-top-right-radius: 13px;
    }
    body:not(.dark-mode) .emr-patient-hero {
        background: linear-gradient(90deg, rgba(13, 148, 136, 0.08) 0%, rgba(255, 254, 251, 0.30) 55%, rgba(254, 243, 199, 0.28) 100%) !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.28) !important;
    }
    body.dark-mode .emr-patient-hero,
    .dark-mode .emr-patient-hero {
        background: rgba(15, 23, 42, 0.45) !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.22) !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode .emr-patient-hero strong,
    body.dark-mode .emr-patient-hero .text-dark,
    .dark-mode .emr-patient-hero strong,
    .dark-mode .emr-patient-hero .text-dark {
        color: #f3f4f6 !important;
    }

    /* Single-Line Vitals Strip */
    .emr-vitals-strip {
        border-radius: 8px;
        padding: 4px 10px;
        margin-top: 6px;
    }
    body:not(.dark-mode) .emr-vitals-strip {
        background: rgba(255, 254, 251, 0.26) !important;
        border: 1px solid rgba(212, 168, 67, 0.28) !important;
    }
    body.dark-mode .emr-vitals-strip,
    .dark-mode .emr-vitals-strip {
        background: rgba(30, 41, 59, 0.55) !important;
        border: 1px solid rgba(212, 168, 67, 0.22) !important;
        color: #f3f4f6 !important;
    }

    /* ZONE B: Slim Tab Navigasi RME & Quick Clinical Presets Strip */
    .emr-nav-tabs {
        padding: 4px 12px 0 12px;
    }
    body:not(.dark-mode) .emr-nav-tabs {
        background: rgba(255, 254, 251, 0.24) !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.25) !important;
    }
    body.dark-mode .emr-nav-tabs,
    .dark-mode .emr-nav-tabs {
        background: rgba(15, 23, 42, 0.45) !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.20) !important;
    }
    .emr-nav-tabs .nav-link {
        border: none !important;
        font-weight: 600 !important;
        background: transparent !important;
        padding: 6px 12px !important;
        font-size: 12.5px !important;
        border-bottom: 2.5px solid transparent !important;
        transition: all 0.15s ease;
    }
    body:not(.dark-mode) .emr-nav-tabs .nav-link {
        color: #64748b !important;
    }
    body:not(.dark-mode) .emr-nav-tabs .nav-link:hover {
        color: #0d9488 !important;
    }
    body:not(.dark-mode) .emr-nav-tabs .nav-link.active {
        color: #0d9488 !important;
        border-bottom: 2.5px solid #0d9488 !important;
        background: rgba(255, 254, 251, 0.35) !important;
        font-weight: 700 !important;
    }
    body.dark-mode .emr-nav-tabs .nav-link,
    .dark-mode .emr-nav-tabs .nav-link {
        color: #9ca3af !important;
    }
    body.dark-mode .emr-nav-tabs .nav-link:hover,
    .dark-mode .emr-nav-tabs .nav-link:hover {
        color: #2dd4bf !important;
    }
    body.dark-mode .emr-nav-tabs .nav-link.active,
    .dark-mode .emr-nav-tabs .nav-link.active {
        color: #2dd4bf !important;
        border-bottom: 2.5px solid #0d9488 !important;
        background: rgba(30, 41, 59, 0.45) !important;
        font-weight: 700 !important;
    }

    .quick-presets-strip {
        padding: 5px 10px;
        border-radius: 10px;
    }
    body:not(.dark-mode) .quick-presets-strip {
        background: rgba(255, 254, 251, 0.24) !important;
        border: 1px solid rgba(212, 168, 67, 0.28) !important;
    }
    body.dark-mode .quick-presets-strip,
    .dark-mode .quick-presets-strip {
        background: rgba(30, 41, 59, 0.50) !important;
        border: 1px solid rgba(212, 168, 67, 0.22) !important;
    }

    /* ZONE C & D: Compact Sub-Cards inside Cockpit */
    .emr-section-card {
        border-radius: 11px !important;
        margin-bottom: 10px !important;
        overflow: visible !important;
    }
    body:not(.dark-mode) .emr-section-card {
        border: 1px solid rgba(212, 168, 67, 0.30) !important;
        background: rgba(255, 254, 251, 0.24) !important;
        box-shadow: none !important;
    }
    body.dark-mode .emr-section-card,
    .dark-mode .emr-section-card {
        border: 1px solid rgba(212, 168, 67, 0.22) !important;
        background: rgba(30, 41, 59, 0.50) !important;
        box-shadow: none !important;
        color: #f3f4f6 !important;
    }
    .emr-section-card > .card-body {
        background-color: transparent !important;
        overflow: visible !important;
    }

    .emr-section-header {
        padding: 6px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }
    body:not(.dark-mode) .emr-section-header {
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.38), rgba(204, 251, 241, 0.30)) !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.24) !important;
    }
    body.dark-mode .emr-section-header,
    .dark-mode .emr-section-header {
        background: rgba(15, 23, 42, 0.48) !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.20) !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode .emr-section-header h6,
    body.dark-mode .emr-section-header strong,
    body.dark-mode .emr-section-header .text-dark,
    .dark-mode .emr-section-header h6,
    .dark-mode .emr-section-header strong,
    .dark-mode .emr-section-header .text-dark {
        color: #f3f4f6 !important;
    }
    body.dark-mode .emr-section-header small,
    body.dark-mode .emr-section-header .text-muted,
    .dark-mode .emr-section-header small,
    .dark-mode .emr-section-header .text-muted {
        color: #9ca3af !important;
    }

    .emr-section-header-s { border-left: 4px solid #10b981; }
    .emr-section-header-o { border-left: 4px solid #0284c7; }
    .emr-section-header-a { border-left: 4px solid #7c3aed; }
    .emr-section-header-p { border-left: 4px solid #ea580c; }
    .emr-section-header-rx { border-left: 4px solid #0d9488; }

    /* e-Resep Prescription Section Spacious & 100% Responsive */
    .prescription-table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: visible;
        position: relative;
        border-radius: 6px;
        scrollbar-width: thin;
        box-sizing: border-box;
    }
    .prescription-table-wrapper.macos-select-parent-elevated,
    .prescription-table-wrapper:has(.macos-select-wrapper.is-open) {
        overflow: visible !important;
        z-index: 1085 !important;
    }
    .prescription-table-wrapper::-webkit-scrollbar {
        height: 6px;
    }
    body:not(.dark-mode) .prescription-table-wrapper::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    body:not(.dark-mode) .prescription-table-wrapper::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 4px;
    }
    body.dark-mode .prescription-table-wrapper::-webkit-scrollbar-track,
    .dark-mode .prescription-table-wrapper::-webkit-scrollbar-track {
        background: #181b1f !important;
    }
    body.dark-mode .prescription-table-wrapper::-webkit-scrollbar-thumb,
    .dark-mode .prescription-table-wrapper::-webkit-scrollbar-thumb {
        background-color: #374151 !important;
        border-radius: 4px;
    }

    #prescription-table {
        margin-bottom: 0;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        width: 100% !important;
        max-width: 100%;
        border-radius: 6px;
        box-sizing: border-box;
    }
    body:not(.dark-mode) #prescription-table {
        border: 1px solid rgba(212, 168, 67, 0.30);
    }
    body.dark-mode #prescription-table,
    .dark-mode #prescription-table {
        border: 1px solid rgba(212, 168, 67, 0.24) !important;
        background: rgba(15, 23, 42, 0.45) !important;
    }
    #prescription-table th,
    #prescription-table td {
        overflow: visible !important;
        position: relative;
    }
    #prescription-table td.macos-select-parent-elevated,
    #prescription-table tr.macos-select-parent-elevated,
    #prescription-table td:has(.macos-select-wrapper.is-open),
    #prescription-table tr:has(.macos-select-wrapper.is-open) {
        overflow: visible !important;
        z-index: 1085 !important;
    }
    #prescription-table thead th {
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.2px;
        padding: 6px 6px;
        vertical-align: middle;
        white-space: nowrap;
    }
    body:not(.dark-mode) #prescription-table thead th {
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.52), rgba(204, 251, 241, 0.42)) !important;
        color: #063F3C !important;
        border-bottom: 1.5px solid rgba(212, 168, 67, 0.30) !important;
    }
    body.dark-mode #prescription-table thead th,
    .dark-mode #prescription-table thead th {
        background: rgba(15, 23, 42, 0.72) !important;
        color: #cbd5e1 !important;
        border-bottom: 1.5px solid rgba(212, 168, 67, 0.24) !important;
    }
    #prescription-table tbody tr {
        transition: background 0.15s ease;
    }
    body:not(.dark-mode) #prescription-table tbody tr:hover td {
        background-color: rgba(254, 243, 199, 0.35) !important;
    }
    body.dark-mode #prescription-table tbody tr,
    .dark-mode #prescription-table tbody tr {
        background: transparent !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode #prescription-table tbody tr:hover td,
    .dark-mode #prescription-table tbody tr:hover td {
        background-color: rgba(13, 148, 136, 0.16) !important;
    }
    #prescription-table td {
        padding: 5px 8px;
        vertical-align: middle;
        position: relative;
    }
    body:not(.dark-mode) #prescription-table td {
        background-color: rgba(255, 254, 251, 0.22) !important;
        border-top: 1px solid rgba(212, 168, 67, 0.25) !important;
    }
    body.dark-mode #prescription-table td,
    .dark-mode #prescription-table td {
        background-color: rgba(15, 23, 42, 0.42) !important;
        border-top: 1px solid rgba(212, 168, 67, 0.20) !important;
        color: #f3f4f6 !important;
    }

    #prescription-table .macos-select-wrapper {
        min-width: 0;
        width: 100%;
    }
    #prescription-table .macos-select-trigger {
        min-height: 32px !important;
        height: 32px !important;
        padding: 4px 10px !important;
        font-size: 12.5px !important;
    }
    #prescription-table .macos-select-menu {
        min-width: 100% !important;
        max-width: 480px !important;
        max-height: 300px !important;
        z-index: 1090 !important;
    }
    #prescription-table .macos-select-options-list {
        max-height: 240px !important;
    }
    #prescription-table .input-qty {
        height: 32px;
        font-size: 12.5px;
        padding: 4px 6px;
    }
    #prescription-table .input-dosage {
        height: 32px;
        font-size: 12.5px;
        padding: 4px 10px;
    }

    .triage-compact-badge {
        border-radius: 6px;
        padding: 7px 12px;
        font-size: 12px;
        margin-bottom: 10px;
    }
    body:not(.dark-mode) .triage-compact-badge {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }
    body.dark-mode .triage-compact-badge,
    .dark-mode .triage-compact-badge {
        background: rgba(16, 185, 129, 0.15) !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
        color: #a7f3d0 !important;
    }

    .form-control-spacious {
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 12.5px;
        line-height: 1.4;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    body:not(.dark-mode) .form-control-spacious,
    body:not(.dark-mode) textarea.form-control.form-control-spacious {
        border: 1px solid rgba(13, 148, 136, 0.25) !important;
        background-color: rgba(255, 254, 251, 0.38) !important;
        color: #16302F !important;
    }
    body:not(.dark-mode) .form-control-spacious:focus,
    body:not(.dark-mode) textarea.form-control.form-control-spacious:focus {
        border-color: #0d9488 !important;
        background-color: rgba(255, 255, 255, 0.70) !important;
        box-shadow: 0 0 0 0.18rem rgba(13, 148, 136, 0.15);
    }
    body.dark-mode .form-control-spacious,
    .dark-mode .form-control-spacious {
        border: 1px solid rgba(212, 168, 67, 0.24) !important;
        background-color: rgba(30, 41, 59, 0.65) !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode .form-control-spacious:focus,
    .dark-mode .form-control-spacious:focus {
        border-color: #0d9488 !important;
        box-shadow: 0 0 0 0.18rem rgba(13, 148, 136, 0.25) !important;
    }

    .sticky-submit-bar {
        padding: 8px 12px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-radius: 10px;
    }
    body:not(.dark-mode) .sticky-submit-bar {
        background: rgba(254, 243, 199, 0.28) !important;
        border: 1px solid rgba(212, 168, 67, 0.30) !important;
    }
    body.dark-mode .sticky-submit-bar,
    .dark-mode .sticky-submit-bar {
        background: rgba(20, 24, 28, 0.60) !important;
        border: 1px solid rgba(212, 168, 67, 0.22) !important;
    }

    /* Bee Honey Glass helpers for EHR, Odontogram & Welcome Pane */
    body:not(.dark-mode) #welcome-pane .welcome-pill,
    body:not(.dark-mode) .triage-call-glass,
    body:not(.dark-mode) .odontogram-legend-glass,
    body:not(.dark-mode) .odontogram-chart-wrapper,
    body:not(.dark-mode) .ehr-history-card {
        background: rgba(255, 254, 251, 0.26) !important;
        border: 1px solid rgba(212, 168, 67, 0.30) !important;
        border-radius: 12px !important;
    }
    body:not(.dark-mode) .ehr-history-card .card-header {
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.38), rgba(204, 251, 241, 0.30)) !important;
        border-bottom: 1px solid rgba(212, 168, 67, 0.24) !important;
    }
    body:not(.dark-mode) .odontogram-chart-wrapper .tooth-box {
        background: rgba(255, 254, 251, 0.45) !important;
        border-color: rgba(13, 148, 136, 0.25) !important;
    }

    /* EMR Dark Mode Overrides for Forms, Welcome Pane, Search, and Odontogram */
    body.dark-mode #welcome-pane,
    .dark-mode #welcome-pane {
        background: #1f2328 !important;
        border: 1px solid #374151 !important;
    }
    body.dark-mode #welcome-pane h4,
    .dark-mode #welcome-pane h4 {
        color: #f3f4f6 !important;
    }
    body.dark-mode #welcome-pane p,
    .dark-mode #welcome-pane p {
        color: #9ca3af !important;
    }
    body.dark-mode #welcome-pane .bg-light,
    .dark-mode #welcome-pane .bg-light {
        background: #181b1f !important;
        border: 1px solid #374151 !important;
        color: #9ca3af !important;
    }

    body.dark-mode #search-queue-input,
    .dark-mode #search-queue-input {
        background-color: #262b32 !important;
        border-color: #374151 !important;
        color: #ffffff !important;
    }
    body.dark-mode #filter-doctor-select,
    .dark-mode #filter-doctor-select {
        background-color: #262b32 !important;
        border-color: #374151 !important;
        color: #ffffff !important;
    }
    body.dark-mode .card-header-streamlined .input-group-text,
    .dark-mode .card-header-streamlined .input-group-text {
        background-color: #262b32 !important;
        border-color: #374151 !important;
        color: #9ca3af !important;
    }

    body.dark-mode .odontogram-chart-wrapper,
    .dark-mode .odontogram-chart-wrapper {
        background: #181b1f !important;
        border-color: #374151 !important;
    }
    body.dark-mode .tooth-box,
    .dark-mode .tooth-box {
        background: #262b32 !important;
        border-color: #374151 !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode .tooth-box.active,
    .dark-mode .tooth-box.active {
        background: rgba(13, 148, 136, 0.25) !important;
        border-color: #0d9488 !important;
    }

    body.dark-mode #soap-tabs-content .card,
    .dark-mode #soap-tabs-content .card {
        background-color: #1f2328 !important;
        border-color: #374151 !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode #soap-tabs-content .card-header,
    .dark-mode #soap-tabs-content .card-header {
        background-color: #181b1f !important;
        border-color: #374151 !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode #soap-tabs-content .bg-light,
    body.dark-mode #soap-tabs-content .bg-white,
    .dark-mode #soap-tabs-content .bg-light,
    .dark-mode #soap-tabs-content .bg-white {
        background-color: #1f2328 !important;
        border-color: #374151 !important;
        color: #f3f4f6 !important;
    }
    body.dark-mode #soap-tabs-content .text-dark,
    .dark-mode #soap-tabs-content .text-dark {
        color: #f3f4f6 !important;
    }
    body.dark-mode #soap-tabs-content .text-muted,
    body.dark-mode #soap-tabs-content .text-secondary,
    .dark-mode #soap-tabs-content .text-muted,
    .dark-mode #soap-tabs-content .text-secondary {
        color: #9ca3af !important;
    }

    /* ========================================================================= */
    /* EXPANDABLE & AUTO-GROWING RACIK WRITING PAD (IPAD PEN / STYLUS / TOUCH)   */
    /* ========================================================================= */
    #racik-pad-wrapper {
        border-radius: 12px !important;
        transition: box-shadow 0.2s ease;
    }
    body:not(.dark-mode) #racik-pad-wrapper {
        background: rgba(255, 254, 251, 0.28) !important;
        border: 1.5px dashed rgba(13, 148, 136, 0.40) !important;
    }
    body.dark-mode #racik-pad-wrapper,
    .dark-mode #racik-pad-wrapper {
        background: rgba(26, 30, 35, 0.72) !important;
        border: 1.5px dashed rgba(45, 212, 191, 0.35) !important;
        color: #f3f4f6 !important;
    }
    #racik-pad-wrapper.racik-pad-fullscreen {
        position: fixed !important;
        top: 12px !important;
        left: 12px !important;
        right: 12px !important;
        bottom: 12px !important;
        z-index: 2060 !important;
        margin: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        padding: 14px 18px !important;
        border-radius: 16px !important;
        border-style: solid !important;
    }
    body:not(.dark-mode) #racik-pad-wrapper.racik-pad-fullscreen {
        background: rgba(255, 254, 251, 0.92) !important;
        backdrop-filter: blur(18px) saturate(165%) !important;
        -webkit-backdrop-filter: blur(18px) saturate(165%) !important;
        border: 1.5px solid rgba(13, 148, 136, 0.45) !important;
        box-shadow: 0 24px 48px rgba(6, 63, 60, 0.24) !important;
    }
    body.dark-mode #racik-pad-wrapper.racik-pad-fullscreen,
    .dark-mode #racik-pad-wrapper.racik-pad-fullscreen {
        background: rgba(15, 23, 42, 0.94) !important;
        backdrop-filter: blur(18px) saturate(165%) !important;
        -webkit-backdrop-filter: blur(18px) saturate(165%) !important;
        border: 1.5px solid rgba(45, 212, 191, 0.35) !important;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.65) !important;
        color: #f3f4f6 !important;
    }
    body.racik-fullscreen-lock {
        overflow: hidden !important;
    }
    #racik-paper-scroll-box {
        position: relative;
        background: #fffefb;
        border: 1px solid rgba(212, 168, 67, 0.45);
        border-radius: 10px 10px 0 0;
        overflow-x: auto;
        overflow-y: auto;
        max-height: 68vh;
        scrollbar-width: thin;
    }
    #racik-pad-wrapper.racik-pad-fullscreen #racik-paper-scroll-box {
        flex: 1 1 auto;
        min-height: 0;
        max-height: none;
    }
    #racik-bottom-bar {
        border: 1px solid rgba(212, 168, 67, 0.40);
        border-top: 0;
        border-radius: 0 0 10px 10px;
        padding: 6px 10px;
    }
    body:not(.dark-mode) #racik-bottom-bar {
        background: rgba(254, 243, 199, 0.34) !important;
    }
    body.dark-mode #racik-bottom-bar,
    .dark-mode #racik-bottom-bar {
        background: rgba(30, 41, 59, 0.65) !important;
        border-color: rgba(212, 168, 67, 0.25) !important;
        color: #e2e8f0 !important;
    }
    #racik-resize-handle {
        cursor: ns-resize;
        touch-action: none;
        user-select: none;
        font-size: 11px;
    }
    body #racik-pad-wrapper select#racik-pen-size {
        width: 88px !important;
        min-width: 82px !important;
        max-width: 96px !important;
        flex: 0 0 auto !important;
        display: inline-block !important;
    }
    body.dark-mode #racik-resize-handle,
    .dark-mode #racik-resize-handle {
        background: rgba(15, 23, 42, 0.72) !important;
        border-color: rgba(212, 168, 67, 0.35) !important;
        color: #e2e8f0 !important;
    }
</style>

<div class="row">
    <!-- ========================================================================= -->
    <!-- KOLOM KIRI: DAFTAR ANTREAN KONSULTASI PASIEN (STICKY & COMPACT)           -->
    <!-- ========================================================================= -->
    <div class="col-lg-3 col-md-4 mb-3 mb-md-0" id="soap-queue-col">
        <div class="emr-sidebar-sticky">
            <div class="card emr-sidebar-card">
                
                <!-- Header Toolbar Ringkas & Tidak Menumpuk -->
                <div class="card-header-streamlined">
                    <div class="d-flex justify-content-between align-items-center mb-1.5">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-users-line text-teal mr-1"></i>
                            <h6 class="font-weight-bold text-dark mb-0" style="font-size: 13.5px;">Antrean Pasien</h6>
                        </div>
                        <span class="badge badge-teal font-weight-bold px-2 py-1" id="lbl-total-queue" style="font-size: 11px;"><?= count($visits) ?> Pasien</span>
                    </div>
                    
                    <!-- Search Input Ringkas -->
                    <div class="input-group input-group-sm mb-1.5">
                        <div class="input-group-prepend">
                            <span class="input-group-text border-right-0" style="padding: 3px 8px;"><i class="fas fa-search text-muted" style="font-size: 11px;"></i></span>
                        </div>
                        <input type="text" id="search-queue-input" class="form-control form-control-sm border-left-0" style="height: 27px; font-size: 11.5px;" placeholder="Cari nama / RM / antrean...">
                    </div>

                    <!-- Filter Dokter Dropdown Bersih -->
                    <div class="d-flex align-items-center">
                        <small class="text-muted mr-1" style="font-size: 11px; white-space: nowrap;"><i class="fas fa-user-doctor text-secondary mr-1"></i>Dokter:</small>
                        <select id="filter-doctor-select" data-native="true" class="form-control form-control-sm no-select2 border" style="font-size: 11.5px; height: 27px; padding: 2px 6px;" onchange="window.location.href = '<?= (strpos(current_url(), 'rekam-medis') !== false) ? base_url('klinik/rekam-medis') : base_url('klinik/soap') ?>?doctor_id=' + this.value;">
                            <option value="all" <?= (empty($selected_doctor_id) || $selected_doctor_id === 'all') ? 'selected' : '' ?>>Semua Dokter</option>
                            <?php if (!empty($doctors)): foreach ($doctors as $doc): ?>
                                <option value="<?= $doc->id ?>" <?= ($selected_doctor_id == $doc->id) ? 'selected' : '' ?>>
                                    Dr. <?= esc($doc->name) ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                </div>

                <!-- Scroll List Antrean Pasien -->
                <div class="sidebar-queue-scroll" id="queue-list-container">
                    <div id="queue-list">
                        <?php if (empty($visits)): ?>
                            <div class="text-center text-muted p-4">
                                <i class="fas fa-user-clock fa-2x mb-2 text-secondary"></i>
                                <p class="mb-0 text-sm">Tidak ada antrean konsultasi aktif untuk filter ini.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($visits as $idx => $v): 
                                $hasTriage = isset($triages[$v->id]);
                                $tData = $hasTriage ? $triages[$v->id] : null;
                            ?>
                                <?php 
                                    $vStatus = strtolower($v->status ?? 'waiting');
                                    $prescStatus = strtolower($v->presc_status ?? '');
                                    $isRevision = ($prescStatus === 'revision');
                                    $vBadge = [
                                        'waiting'   => ['secondary', 'Menunggu'],
                                        'called'    => ['primary', 'Dipanggil'],
                                        'examining' => ['info', 'Diperiksa'],
                                        'triage'    => ['warning', 'Triage']
                                    ][$vStatus] ?? ['secondary', strtoupper($vStatus)];
                                    if ($isRevision) {
                                        $vBadge = ['danger', 'Revisi Resep'];
                                    }
                                ?>
                                <div class="visit-item<?= $isRevision ? ' visit-item-revision' : '' ?>" 
                                   data-id="<?= $v->id ?>" 
                                   data-name="<?= esc($v->patient_name) ?>" 
                                   data-rm="<?= esc($v->no_rm) ?>" 
                                   data-allergies="<?= esc($v->patient_allergies ?? '') ?>"
                                   data-poly="<?= esc($v->polyclinic_name ?? '-') ?>" 
                                   data-tindakan="<?= esc($v->tindakan_name ?? '-') ?>" 
                                   data-parent="<?= esc($v->parent_tindakan_name ?? '') ?>" 
                                   data-doctor="<?= esc($v->doctor_name ?? 'Dokter Jaga') ?>" 
                                   data-patientid="<?= $v->patient_id ?>"
                                   data-queue="<?= esc($v->queue_no ?? '') ?>"
                                   data-hastriage="<?= $hasTriage ? '1' : '0' ?>"
                                   data-satusehat="<?= !empty($v->satusehat_encounter_id) ? '1' : '0' ?>"
                                   data-encounterid="<?= esc($v->satusehat_encounter_id ?? '') ?>"
                                   data-presc-status="<?= esc($v->presc_status ?? '') ?>"
                                   data-revision-note="<?= esc($v->presc_revision_note ?? '') ?>">
                                     
                                     <!-- Baris 1: Urutan, No Antrean, Nama Pasien & Status -->
                                     <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                         <div class="d-flex align-items-center text-truncate mr-1">
                                             <span class="badge badge-warning text-dark font-weight-bold mr-1" style="font-size:9px; padding: 2px 4px;" title="Urutan Pendaftar #<?= esc($v->arrival_seq ?? ($idx+1)) ?>">#<?= esc($v->arrival_seq ?? ($idx+1)) ?></span>
                                             <span class="badge badge-teal mr-1 font-weight-bold text-white" style="font-size:10px; padding: 2px 5px;"><?= esc($v->queue_no ?? '-') ?></span>
                                             <strong class="text-dark patient-name-text text-truncate" style="max-width: 135px; font-size: 12px;" title="<?= esc($v->patient_name) ?>"><?= esc($v->patient_name) ?></strong>
                                             <?php if (!empty($v->satusehat_encounter_id)): ?>
                                                 <i class="fas fa-heart-circle-check text-success ml-1 icon-ss-synced" title="Tersinkron SATUSEHAT" style="font-size:11px;"></i>
                                             <?php endif; ?>
                                         </div>
                                         <span class="badge badge-<?= $vBadge[0] ?> font-weight-bold" style="font-size: 8.5px; padding: 2px 4px;"><?= strtoupper($vBadge[1]) ?></span>
                                     </div>

                                     <!-- Baris 2: Layanan Medis & No RM & Status TTV -->
                                     <div class="d-flex justify-content-between align-items-center text-xs text-secondary mt-1">
                                         <div class="text-truncate mr-1" style="max-width: 140px;">
                                             <?php if (!empty($v->tindakan_name)): ?>
                                                 <span class="badge badge-info py-0 px-1 font-weight-normal" style="font-size:9px;"><i class="fas fa-syringe mr-1"></i><?= esc($v->tindakan_name) ?></span>
                                             <?php else: ?>
                                                 <span class="badge badge-light border text-teal py-0 px-1 font-weight-bold" style="font-size:9px;"><i class="fas fa-stethoscope mr-1"></i><?= esc($v->polyclinic_name ?? 'Umum') ?></span>
                                             <?php endif; ?>
                                             <span class="text-muted ml-1" style="font-size: 9.5px;"><?= esc($v->no_rm) ?></span>
                                         </div>
                                         <div class="d-flex align-items-center" style="gap: 3px;">
                                             <?php
                                                 $visitStartStr = (!empty($v->visit_date) ? $v->visit_date : date('Y-m-d')) . ' ' . (!empty($v->visit_time) ? $v->visit_time : '08:00:00');
                                                 if (!empty($v->created_at)) {
                                                     $visitStartStr = $v->created_at;
                                                 }
                                                 $elapsedHours = max(0, (int)floor((time() - strtotime($visitStartStr)) / 3600));
                                             ?>
                                             <?php if ($elapsedHours >= 24): ?>
                                                 <span class="badge badge-danger py-0 px-1" style="font-size: 8.5px;" title="Batas waktu input RME 1x24 jam terlampaui (SE RS 8399/2026)"><i class="fas fa-clock mr-0.5"></i>&gt;24j</span>
                                             <?php elseif ($elapsedHours >= 18): ?>
                                                 <span class="badge badge-warning text-dark py-0 px-1" style="font-size: 8.5px;" title="Mendekati batas input RME 1x24 jam"><i class="fas fa-clock mr-0.5"></i><?= $elapsedHours ?>j</span>
                                             <?php endif; ?>
                                             <?php if ($hasTriage): ?>
                                                 <span class="badge badge-success py-0 px-1" style="font-size: 8.5px;"><i class="fas fa-check mr-1"></i>TTV Ok</span>
                                             <?php else: ?>
                                                 <span class="badge badge-warning text-dark py-0 px-1" style="font-size: 8.5px;"><i class="fas fa-heartbeat mr-1"></i>Belum TTV</span>
                                             <?php endif; ?>
                                         </div>
                                     </div>

                                     <!-- Baris 3: Jam Kedatangan & Tombol Panggil Aksi -->
                                     <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top" style="border-top-color: #f1f5f9 !important;">
                                         <small class="text-muted" style="font-size: 10px;">
                                             <i class="fas fa-user-doctor text-secondary mr-1"></i><?= esc($v->doctor_name ?? 'Dokter Jaga') ?>
                                         </small>
                                         
                                         <div class="d-flex align-items-center" style="gap: 3px;">
                                             <button type="button" class="btn btn-teal btn-xs py-0 px-2 font-weight-bold btn-sidebar-call-voice" title="Panggil Pasien ke Ruang Periksa Dokter" style="font-size: 10px; height: 22px; line-height: 20px; border-radius: 4px;">
                                                 <i class="fas fa-volume-high mr-1"></i> Panggil
                                             </button>
                                             <button type="button" class="btn btn-outline-warning text-dark btn-xs py-0 px-2 font-weight-bold btn-sidebar-start-ttv" title="Panggil ke Ruang TTV Perawat" style="font-size: 10px; height: 22px; line-height: 20px; border-radius: 4px;">
                                                 <i class="fas fa-heartbeat mr-1"></i> TTV
                                             </button>
                                             <button type="button" class="btn btn-outline-danger btn-xs py-0 px-1 font-weight-bold btn-sidebar-cancel-queue" data-id="<?= $v->id ?>" data-name="<?= esc($v->patient_name) ?>" data-queue="<?= esc($v->queue_no) ?>" title="Batalkan antrean konsultasi" style="font-size: 10px; height: 22px; line-height: 20px; border-radius: 4px;">
                                                 <i class="fas fa-times"></i>
                                             </button>
                                         </div>
                                     </div>
                                 </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- KOLOM KANAN: COMPACT CLINICAL COCKPIT (KONSISTEN DENGAN APOTEK RESEP)     -->
    <!-- ========================================================================= -->
    <div class="col-lg-9 col-md-8" id="soap-workspace-col">
        
        <!-- Panel Selamat Datang saat Belum Ada Pasien Dipilih -->
        <div class="card emr-workspace-card p-4 text-center" id="welcome-pane">
            <div class="my-4">
                <i class="fas fa-stethoscope text-teal" style="font-size: 44px;"></i>
                <h5 class="text-dark font-weight-bold mt-3">Rekam Medis Elektronik (RME) &amp; SOAP</h5>
                <p class="text-secondary mx-auto mb-3" style="max-width: 480px; font-size: 13.5px;">
                    Pilih salah satu antrean pasien di sebelah kiri atau klik tombol <strong>Panggil</strong> untuk membuka lembar kerja pemeriksaan dokter.
                </p>
                <div class="d-inline-flex align-items-center px-3 py-2 welcome-pill text-xs text-muted">
                    <i class="fas fa-shield-alt text-teal mr-2"></i> Rekam Medis terintegrasi ICD-10, ICD-9, e-Resep Apotek, dan Kasir.
                </div>
            </div>
        </div>

        <!-- Kartu Kerja Utama Pasien Terpilih (Compact Clinical Cockpit) -->
        <div class="card emr-workspace-card" id="workspace-card" style="display:none;">
            
            <!-- ZONE A: Single-Row Patient Identity & Utilities + Single-Line TTV Strip -->
            <div class="emr-patient-hero">
                <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                    <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                        <i class="fas fa-user-injured text-teal"></i>
                        <span class="badge badge-dark font-weight-bold" id="lbl-queue">-</span>
                        <strong class="text-teal" style="font-size: 14.5px;" id="lbl-patient">-</strong>
                        <span class="badge badge-secondary" id="lbl-rm">-</span>
                        <span class="text-xs text-secondary" id="lbl-poly"></span>
                        <span class="text-muted text-xs">| Dokter: <strong id="lbl-doctor" class="text-dark">-</strong></span>
                        <span id="box-patient-allergies" style="display:none;">
                            <span class="badge badge-danger font-weight-bold" style="font-size: 10.5px;">
                                <i class="fas fa-allergies mr-1"></i>Alergi: <span id="lbl-patient-allergies"></span>
                            </span>
                        </span>
                    </div>
                    <div class="d-flex align-items-center flex-wrap no-compact ml-auto" style="gap: 4px;">
                        <div id="box-satusehat-header" class="d-inline-flex align-items-center" style="gap: 4px;">
                            <span id="badge-satusehat-synced" class="badge badge-success px-2 py-1 font-weight-bold" style="display:none; font-size:10.5px;">
                                <i class="fas fa-check-circle mr-1"></i> SATUSEHAT OK
                            </span>
                            <button type="button" class="btn btn-xs btn-info text-white font-weight-bold" id="btn-header-sync-satusehat" title="Kirim data rekam medis ke SATUSEHAT Kemenkes RI">
                                <i class="fas fa-cloud-arrow-up mr-1"></i> Kirim SATUSEHAT
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-header-view-satusehat" title="Lihat Riwayat &amp; Payload FHIR R4" style="display:none;">
                                <i class="fas fa-file-code mr-1"></i> Log FHIR
                            </button>
                        </div>
                        <button type="button" class="btn btn-xs btn-teal font-weight-bold" id="btn-header-call-doctor" title="Panggil pasien ke ruang periksa dokter">
                            <i class="fas fa-volume-high mr-1"></i> Panggil
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-warning text-dark font-weight-bold" id="btn-header-call-ttv" title="Panggil ke ruang TTV perawat">
                            <i class="fas fa-heartbeat mr-1"></i> TTV
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-primary font-weight-bold" id="btn-open-soap-order-lab" title="Order Pemeriksaan Laboratorium untuk Pasien Ini">
                            <i class="fas fa-vials mr-1"></i> Order Lab
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-success font-weight-bold" id="btn-open-soap-consent" title="Edukasi &amp; Persetujuan Tindakan Medis (Informed Consent)">
                            <i class="fas fa-file-signature mr-1"></i> Consent
                        </button>
                        <a href="<?= base_url('resto/pos') ?>" target="_blank" class="btn btn-xs btn-outline-info font-weight-bold" title="Order Diet / Gizi Pasien ke Dapur (NutritionOrder)">
                            <i class="fas fa-utensils mr-1"></i> Gizi
                        </a>
                        <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-toggle-expand-soap" title="Perluas / Normal Area Kerja SOAP">
                            <i class="fas fa-expand-alt mr-1"></i> <span>Perluas</span>
                        </button>
                    </div>
                </div>

                <!-- Single-Line TTV Strip -->
                <div class="emr-vitals-strip d-flex flex-wrap justify-content-between align-items-center" style="gap: 6px;">
                    <div class="d-flex flex-wrap align-items-center text-xs" style="gap: 8px;">
                        <strong class="text-teal"><i class="fas fa-heartbeat text-danger mr-1"></i>TTV:</strong>
                        <span>TD: <strong class="text-dark" id="live-o-bp">-</strong> <small class="text-muted">mmHg</small></span>
                        <span class="text-muted">&bull;</span>
                        <span>Suhu: <strong class="text-dark" id="live-o-temp">-</strong> <small class="text-muted">&deg;C</small></span>
                        <span class="text-muted">&bull;</span>
                        <span>Nadi: <strong class="text-dark" id="live-o-pulse">-</strong> <small class="text-muted">bpm</small></span>
                        <span class="text-muted">&bull;</span>
                        <span>RR: <strong class="text-dark" id="live-o-resp">-</strong> <small class="text-muted">x/m</small></span>
                        <span class="text-muted">&bull;</span>
                        <span>BB/TB: <strong class="text-dark" id="live-o-bbtb">-</strong></span>
                        <span class="text-muted">&bull;</span>
                        <span>IMT: <strong class="text-dark" id="live-o-imt">-</strong></span>
                        <span class="text-muted">&bull;</span>
                        <span>SpO2: <strong class="text-dark" id="live-o-spo2">-</strong> <small class="text-muted">%</small></span>
                        <span class="text-muted">&bull;</span>
                        <span>AVPU: <strong class="text-dark" id="live-o-avpu">-</strong></span>
                        <span class="text-muted">&bull;</span>
                        <span>Nyeri: <strong class="text-dark" id="live-o-pain">-</strong></span>
                        <span class="text-muted">&bull;</span>
                        <span>Jatuh: <strong class="text-dark" id="live-o-fall">-</strong></span>
                    </div>
                    <div class="d-flex align-items-center no-compact ml-auto" style="gap: 4px;">
                        <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-copy-nurse-o" title="Salin TTV ke Catatan Fisik (O)">
                            <i class="fas fa-copy mr-1 text-info"></i> Salin TTV
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-edit-triage-from-soap" title="Buka Form Skrining TTV Perawat">
                            <i class="fas fa-edit mr-1"></i> Edit TTV
                        </button>
                    </div>
                </div>
            </div>

            <!-- ZONE B: Slim Tab Navigasi RME -->
            <div class="emr-nav-tabs">
                <ul class="nav nav-tabs border-bottom-0" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-btn-soap" href="javascript:void(0)">
                            <i class="fas fa-stethoscope mr-1 text-teal"></i> SOAP &amp; e-Resep
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-btn-triage" href="javascript:void(0)">
                            <i class="fas fa-heartbeat mr-1 text-danger"></i> Skrining TTV
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-btn-history" href="javascript:void(0)">
                            <i class="fas fa-history mr-1 text-info"></i> Riwayat EHR
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-btn-odontogram" href="javascript:void(0)">
                            <i class="fas fa-tooth mr-1 text-warning"></i> Odontogram
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                
                <!-- ============================================================= -->
                <!-- 1. TAB: PEMERIKSAAN DOKTER (COMPACT CLINICAL COCKPIT)         -->
                <!-- ============================================================= -->
                <div id="soap-pane">
                    <form action="<?= current_url() ?>" method="post" id="form-soap-doctor">
                        <input type="hidden" name="action" value="save_soap">
                        <input type="hidden" name="visit_id" class="input-visit-id">
                        <input type="hidden" name="clear_existing_racik" id="clear_existing_racik" value="0">
                        <?= csrf_field() ?>

                        <!-- Banner Permintaan Tinjau & Revisi Resep dari Farmasi -->
                        <div id="soap-revision-alert" class="py-2 px-3 mb-2" style="display: none;">
                            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                                <div>
                                    <div class="font-weight-bold" style="font-size: 12.5px;">
                                        <i class="fas fa-rotate-left text-danger mr-1"></i>
                                        PERMINTAAN TINJAU &amp; REVISI RESEP DARI FARMASI:
                                        <span id="lbl-soap-revision-note" class="ml-1"></span>
                                    </div>
                                    <small class="d-block opacity-75" style="font-size: 11px;">Data SOAP &amp; resep sebelumnya telah dimuat otomatis. Silakan sesuaikan lalu klik simpan untuk mengirim kembali ke Farmasi.</small>
                                </div>
                                <button type="button" class="btn btn-xs btn-danger font-weight-bold" id="btn-jump-to-eresep">
                                    <i class="fas fa-prescription-bottle-medical mr-1"></i> Tinjau e-Resep
                                </button>
                            </div>
                        </div>

                        <!-- Strip Ringkas Order/Hasil Lab & Nilai Kritis + Status Informed Consent -->
                        <div id="soap-lab-consent-strip" class="px-2.5 py-1.5 mb-2 rounded" style="display: none; background: rgba(255, 254, 251, 0.28); border: 1px solid rgba(13, 148, 136, 0.30); font-size: 11.5px;"></div>

                        <!-- Inline Quick Clinical Presets Strip -->
                        <?php if (!empty($clinicalTemplates)): ?>
                            <div class="quick-presets-strip mb-2 d-flex flex-wrap align-items-center" style="gap: 4px;">
                                <span class="text-xs font-weight-bold text-teal mr-1">
                                    <i class="fas fa-bolt text-warning mr-1"></i>Template:
                                </span>
                                <?php foreach ($clinicalTemplates as $tpl): ?>
                                    <button type="button" class="btn btn-outline-<?= esc($tpl['badge']) ?> btn-xs font-weight-bold btn-clinical-tpl shadow-none py-0.5 px-2"
                                            style="font-size: 11px;"
                                            data-id="<?= esc($tpl['id']) ?>"
                                            data-name="<?= esc($tpl['name']) ?>"
                                            data-s="<?= esc($tpl['subjective']) ?>"
                                            data-o="<?= esc($tpl['objective']) ?>"
                                            data-a="<?= esc($tpl['assessment']) ?>"
                                            data-icd="<?= esc($tpl['icd10_code']) ?>"
                                            data-p="<?= esc($tpl['plan']) ?>"
                                            data-med="<?= esc($tpl['med_keyword']) ?>">
                                        <?= esc($tpl['name']) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- ZONE C: 2x2 Compact Clinical SOAP Grid -->
                        <div class="form-row">
                            <!-- [ S ] 1. ANAMNESIS & KELUHAN (SUBJECTIVE) -->
                            <div class="col-lg-6 d-flex mb-2">
                                <div class="emr-section-card w-100 d-flex flex-column mb-0">
                                    <div class="emr-section-header emr-section-header-s">
                                        <div class="d-flex align-items-center text-truncate">
                                            <span class="badge badge-success mr-1">S</span>
                                            <strong class="text-xs text-dark">1. Anamnesis &amp; Keluhan (Subjective) <span class="text-danger">*</span></strong>
                                        </div>
                                        <div class="d-flex align-items-center no-compact ml-1" style="gap: 4px;">
                                            <span class="text-xs text-muted text-truncate d-none d-xl-inline-block" style="max-width: 175px;" id="nurse-s-live-box" title="Catatan Skrining Perawat">
                                                <i class="fas fa-user-nurse text-teal mr-1"></i><span id="live-s-complaints">-</span>
                                            </span>
                                            <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-copy-nurse-s" title="Salin Keluhan Perawat">
                                                <i class="fas fa-copy mr-1 text-teal"></i> Salin
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-2 flex-grow-1">
                                        <textarea name="subjective" id="doc-subjective" class="form-control form-control-spacious h-100" rows="3" placeholder="Keluhan utama, RPS, RPD, riwayat alergi obat/makanan..."></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- [ O ] 2. PEMERIKSAAN FISIK (OBJECTIVE) -->
                            <div class="col-lg-6 d-flex mb-2">
                                <div class="emr-section-card w-100 d-flex flex-column mb-0">
                                    <div class="emr-section-header emr-section-header-o">
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-info mr-1">O</span>
                                            <strong class="text-xs text-dark">2. Pemeriksaan Fisik (Objective) <span class="text-danger">*</span></strong>
                                        </div>
                                        <small class="text-muted" style="font-size: 10.5px;">Status generalis &amp; lokalis</small>
                                    </div>
                                    <div class="card-body p-2 flex-grow-1">
                                        <textarea name="objective" id="doc-objective" class="form-control form-control-spacious h-100" rows="3" placeholder="Hasil pemeriksaan fisik umum &amp; status lokalis pasien..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <!-- [ A ] 3. DIAGNOSA MEDIS & ICD-10 (ASSESSMENT) -->
                            <div class="col-lg-6 d-flex mb-2">
                                <div class="emr-section-card w-100 d-flex flex-column mb-0">
                                    <div class="emr-section-header emr-section-header-a">
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-primary mr-1" style="background:#7c3aed;">A</span>
                                            <strong class="text-xs text-dark">3. Diagnosa Kerja &amp; ICD-10 (Assessment) <span class="text-danger">*</span></strong>
                                        </div>
                                    </div>
                                    <div class="card-body p-2 flex-grow-1 d-flex flex-column justify-content-between">
                                        <textarea name="assessment" id="doc-assessment" class="form-control form-control-spacious mb-1.5" rows="2" placeholder="Diagnosa kerja medis utama &amp; diagnosa banding..."></textarea>
                                        <div class="form-row">
                                            <div class="col-4">
                                                <input type="text" name="icd10_code" id="input-icd10-code" list="icd10-datalist" class="form-control form-control-sm font-weight-bold" placeholder="ICD-10 (mis: I10)">
                                                <datalist id="icd10-datalist">
                                                    <?php if (!empty($masterIcd10)): ?>
                                                        <?php foreach ($masterIcd10 as $icd): ?>
                                                            <option value="<?= esc($icd->code) ?>" data-desc="<?= esc($icd->name_id) ?>">
                                                                <?= esc($icd->code) ?> - <?= esc($icd->name_id) ?> (<?= esc($icd->category ?? 'Umum') ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </datalist>
                                            </div>
                                            <div class="col-8">
                                                <input type="text" name="icd10_desc" id="input-icd10-desc" class="form-control form-control-sm" placeholder="Deskripsi ICD-10 otomatis...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- [ P ] 4. RENCANA PENATALAKSANAAN & ICD-9 (PLAN) -->
                            <div class="col-lg-6 d-flex mb-2">
                                <div class="emr-section-card w-100 d-flex flex-column mb-0">
                                    <div class="emr-section-header emr-section-header-p">
                                        <div class="d-flex align-items-center">
                                            <span class="badge mr-1" style="background:#ea580c; color:#fff !important;">P</span>
                                            <strong class="text-xs text-dark">4. Rencana Terapi &amp; Tindakan (Plan) <span class="text-danger">*</span></strong>
                                        </div>
                                    </div>
                                    <div class="card-body p-2 flex-grow-1 d-flex flex-column justify-content-between">
                                        <textarea name="plan" id="doc-plan" class="form-control form-control-spacious mb-1.5" rows="2" placeholder="Rencana terapi, edukasi, diet, anjuran kontrol..."></textarea>
                                        <div class="form-row">
                                            <div class="col-3">
                                                <input type="text" name="icd9_code" id="input-icd9-code" list="icd9-datalist" class="form-control form-control-sm font-weight-bold" placeholder="ICD-9">
                                                <datalist id="icd9-datalist">
                                                    <?php if (!empty($masterIcd9)): ?>
                                                        <?php foreach ($masterIcd9 as $icd): ?>
                                                            <option value="<?= esc($icd->code) ?>" data-desc="<?= esc($icd->name_id) ?>">
                                                                <?= esc($icd->code) ?> - <?= esc($icd->name_id) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </datalist>
                                            </div>
                                            <div class="col-4">
                                                <input type="text" name="icd9_desc" id="input-icd9-desc" class="form-control form-control-sm" placeholder="Deskripsi ICD-9">
                                            </div>
                                            <div class="col-5">
                                                <select name="service_id" id="doc-service-id" class="form-control form-control-sm select-searchable font-weight-bold" data-search-placeholder="🔍 Cari tindakan...">
                                                    <option value="">-- Tindakan Tambahan --</option>
                                                    <?php 
                                                    $groupedServices = [];
                                                    foreach ($services as $srv) {
                                                        if ($srv->price === null) continue;
                                                        $grp = $srv->parent_name ?: 'Tindakan Umum / Standalone';
                                                        $groupedServices[$grp][] = $srv;
                                                    }
                                                    foreach ($groupedServices as $grpName => $items):
                                                    ?>
                                                        <optgroup label="<?= esc($grpName) ?>">
                                                            <?php foreach ($items as $srv): ?>
                                                                <option value="<?= $srv->id ?>">
                                                                    <?= esc($srv->name) ?> (Rp <?= number_format($srv->price, 0, ',', '.') ?>)
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </optgroup>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ZONE D: Compact e-Resep & Collapsible/Expandable iPad Racik Pad -->
                        <div class="emr-section-card mb-2" id="eresep-section-card">
                            <div class="emr-section-header emr-section-header-rx">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-prescription-bottle-medical text-teal mr-1"></i>
                                    <strong class="text-xs text-dark">5. e-Resep Obat &amp; Racikan Apotek</strong>
                                </div>
                                <div class="d-flex align-items-center no-compact" style="gap: 5px;">
                                    <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-toggle-racik-collapse-soap" title="Lipat / Buka Kanvas Resep Racik">
                                        <i class="fas fa-chevron-up mr-1"></i> <span>Lipat Kanvas Racik</span>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-teal font-weight-bold" id="add-medicine-row">
                                        <i class="fas fa-plus mr-1"></i> Tambah Baris Obat
                                    </button>
                                </div>
                            </div>

                            <div class="card-body p-2" style="overflow: visible !important;">
                                <!-- Drug-Allergy Safety Alert Banner -->
                                <div id="alert-drug-allergy" class="alert alert-danger font-weight-bold mb-2 py-1.5 px-2.5 border-danger" style="display:none; font-size:12px; border-left: 4px solid #dc3545 !important;">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-shield-virus text-danger mr-2"></i>
                                        <div id="msg-drug-allergy">PERINGATAN: Potensi alergi obat terdeteksi!</div>
                                    </div>
                                </div>

                                <div class="prescription-table-wrapper mb-2">
                                    <table class="table mb-0" id="prescription-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 44%;">Nama Obat &amp; Satuan (Stok Apotek)</th>
                                                <th style="width: 9%;" class="text-center">Qty</th>
                                                <th style="width: 36%;">Aturan Pakai (Signa)</th>
                                                <th style="width: 11%;" class="text-center">Kontrol</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="med-presc-row" data-index="0" id="med-presc-row-0">
                                                <td>
                                                    <select name="medicines[0][medicine_id]" class="form-control form-control-sm select-searchable select-med font-weight-bold" data-index="0" data-search-placeholder="🔍 Ketik nama obat...">
                                                        <option value="" data-price="0" data-unit="" data-stock="0">-- Pilih Obat dari Apotek --</option>
                                                        <?php foreach ($medicines as $m): 
                                                            $stk = (int)($m->total_stock ?? 0);
                                                            $isOut = $stk <= 0;
                                                        ?>
                                                            <option value="<?= $m->id ?>" 
                                                                    data-price="<?= $m->price ?>" 
                                                                    data-unit="<?= esc($m->unit) ?>" 
                                                                    data-stock="<?= $stk ?>"
                                                                    <?= $isOut ? 'data-out="1"' : '' ?>>
                                                                <?= $isOut ? '🔴 [KOSONG: 0 ' . esc($m->unit) . '] ' : '🟢 ' ?><?= esc($m->name) ?> (Stok: <?= $stk ?> <?= esc($m->unit) ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <div class="stock-warning-container mt-1" id="stock-warning-0" style="display:none;"></div>
                                                </td>
                                                <td>
                                                    <input type="number" name="medicines[0][qty]" class="form-control form-control-sm text-center font-weight-bold input-qty" data-index="0" placeholder="Qty" min="1" value="1">
                                                </td>
                                                <td>
                                                    <input type="text" name="medicines[0][dosage]" class="form-control form-control-sm input-dosage" list="dosage-suggestions" placeholder="Contoh: 3 x 1 tablet sesudah makan">
                                                </td>
                                                <td class="text-center no-compact">
                                                    <button type="button" class="btn btn-outline-danger btn-xs remove-row" title="Hapus"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Datalist Saran Signa / Aturan Pakai Dokter -->
                                <datalist id="dosage-suggestions">
                                    <option value="3 x 1 tablet sesudah makan">
                                    <option value="3 x 1 tablet sebelum makan">
                                    <option value="2 x 1 tablet sesudah makan">
                                    <option value="2 x 1 tablet sebelum makan">
                                    <option value="1 x 1 tablet malam hari">
                                    <option value="1 x 1 tablet pagi hari">
                                    <option value="3 x 1 sendok teh (5 ml) sesudah makan">
                                    <option value="3 x 1 sendok makan (15 ml) sesudah makan">
                                    <option value="1 x 1 tetes pada mata yang sakit">
                                    <option value="2 x 1 oles tipis pada area kulit yang sakit">
                                    <option value="Jika perlu (p.r.n) / saat demam / nyeri hebat">
                                </datalist>

                                <!-- Area Tulis Resep Obat Racik (iPad Pen / Stylus / Touch) -->
                                <div id="racik-pad-anchor" style="display: none;"></div>
                                <input type="hidden" name="racik_image_data" id="racik_image_data" value="">
                                <div id="racik-pad-wrapper" class="p-2.5 rounded mb-0">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 8px;">
                                        <div>
                                            <span class="font-weight-bold text-dark" style="font-size: 13px;">
                                                <i class="fas fa-pen-nib text-teal mr-1"></i> Resep Obat Racik (Tulis Tangan iPad / Pen)
                                            </span>
                                            <span class="badge badge-secondary ml-1" id="racik-canvas-status" style="font-size: 10.5px;">Kosong</span>
                                            <small class="d-block text-muted" style="font-size: 11px;">Gunakan Apple Pencil / stylus / jari untuk menulis resep racikan. Area tulis luas &amp; otomatis memanjang mengikuti kebutuhan.</small>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center" style="gap: 4px;">
                                            <button type="button" class="btn btn-xs btn-dark racik-color-btn active" data-color="#0f172a" title="Tinta Hitam" style="width: 24px; height: 24px; border-radius: 50%; padding: 0;"></button>
                                            <button type="button" class="btn btn-xs btn-primary racik-color-btn" data-color="#1d4ed8" title="Tinta Biru" style="width: 24px; height: 24px; border-radius: 50%; padding: 0;"></button>
                                            <button type="button" class="btn btn-xs btn-danger racik-color-btn" data-color="#dc2626" title="Tinta Merah" style="width: 24px; height: 24px; border-radius: 50%; padding: 0;"></button>
                                            <select id="racik-pen-size" data-native="true" class="form-control form-control-sm no-select2 ml-1" style="width: 88px !important; max-width: 88px !important; flex: 0 0 auto; display: inline-block !important; height: 26px; font-size: 11px; padding: 1px 6px;">
                                                <option value="2">Tipis</option>
                                                <option value="3" selected>Sedang</option>
                                                <option value="5">Tebal</option>
                                            </select>
                                            <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold ml-1" id="btn-racik-touch-mode" title="Mode sentuhan iPad: Tulis Semua vs Geser Kertas dengan Jari">
                                                <i class="fas fa-pen mr-1"></i> <span>Sentuh: Tulis</span>
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-racik-undo" title="Batalkan goresan terakhir">
                                                <i class="fas fa-undo mr-1"></i> Undo
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-danger font-weight-bold" id="btn-racik-clear" title="Bersihkan Kanvas">
                                                <i class="fas fa-eraser mr-1"></i> Bersihkan
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-teal font-weight-bold" id="btn-racik-toggle-fullscreen" title="Perluas area tulis resep ke layar penuh">
                                                <i class="fas fa-expand-alt mr-1"></i> <span>Perluas Area Tulis</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="racik-paper-scroll-box">
                                        <canvas id="racik-canvas" style="width: 100%; height: 380px; display: block; touch-action: none; cursor: crosshair;"></canvas>
                                    </div>
                                    <div id="racik-bottom-bar" class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 6px;">
                                        <small class="text-muted" style="font-size: 11px;">
                                            <i class="fas fa-arrows-alt-v text-teal mr-1"></i> Kertas otomatis memanjang saat tulisan mendekati batas bawah
                                        </small>
                                        <span id="racik-resize-handle" class="badge badge-light border px-3 py-1" title="Tarik ke bawah/atas untuk mengatur panjang area tulis">
                                            <i class="fas fa-grip-lines mr-1 text-teal"></i> Tarik Panjang (<span id="racik-height-badge">380px</span>)
                                        </span>
                                        <div class="d-flex align-items-center" style="gap: 4px;">
                                            <button type="button" class="btn btn-xs btn-outline-secondary font-weight-bold" id="btn-racik-fit-height" title="Ringkas sisa kertas kosong di bawah tulisan">
                                                <i class="fas fa-compress-arrows-alt mr-1"></i> Ringkas
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-teal font-weight-bold" id="btn-racik-add-height" title="Tambah panjang area tulis ke bawah (+240px)">
                                                <i class="fas fa-plus mr-1"></i> Tambah Panjang
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Lampiran Gambar Resep Racik Sebelumnya (Saat Revisi / Edit) -->
                                    <div id="existing-racik-box" class="p-2 mt-2" style="display: none;">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-1.5" style="gap: 6px;">
                                            <span class="text-xs font-weight-bold text-teal">
                                                <i class="fas fa-image mr-1"></i> Lampiran Resep Racik Sebelumnya
                                                <span id="existing-racik-state-badge" class="badge badge-info ml-1">Tetap Dilampirkan</span>
                                            </span>
                                            <div class="d-flex flex-wrap align-items-center" style="gap: 5px;">
                                                <button type="button" class="btn btn-xs btn-outline-teal font-weight-bold" id="btn-load-racik-to-canvas">
                                                    <i class="fas fa-pen-nib mr-1"></i> Muat ke Kanvas untuk Dicoret / Revisi
                                                </button>
                                                <button type="button" class="btn btn-xs btn-outline-danger font-weight-bold" id="btn-toggle-clear-existing-racik">
                                                    <i class="fas fa-times mr-1"></i> Lepas Lampiran Racik Lama
                                                </button>
                                            </div>
                                        </div>
                                        <div class="text-center p-1 rounded" style="background: rgba(255, 254, 251, 0.65); border: 1px solid rgba(212, 168, 67, 0.30);">
                                            <img id="existing-racik-img" src="" alt="Resep Racik Sebelumnya" style="max-height: 220px; max-width: 100%; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ZONE E: Single-Row Balanced Submit Bar with Disposition -->
                        <div class="sticky-submit-bar mt-1 no-compact flex-wrap" style="gap: 8px;">
                            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                                <label class="mb-0 text-xs font-weight-bold text-teal" for="doc-disposition"><i class="fas fa-route mr-1"></i>Tindak Lanjut:</label>
                                <select name="disposition" id="doc-disposition" data-native="true" class="form-control form-control-sm no-select2 font-weight-bold" style="width: auto; min-width: 145px; height: 30px; font-size: 11.5px;">
                                    <option value="Pulang">Pulang</option>
                                    <option value="Kontrol Ulang">Kontrol Ulang</option>
                                    <option value="Rujuk">Rujuk Fasilitas Lain</option>
                                    <option value="Observasi / Rawat Inap">Observasi / Rawat Inap</option>
                                </select>
                                <input type="date" name="follow_up_date" id="doc-follow-up-date" class="form-control form-control-sm" style="width: 138px; height: 30px; font-size: 11.5px; display: none;" title="Tanggal Kontrol Ulang">
                                <input type="text" name="referral_note" id="doc-referral-note" class="form-control form-control-sm" style="width: 170px; height: 30px; font-size: 11.5px; display: none;" placeholder="Tujuan rujukan / catatan...">
                            </div>
                            <button type="submit" class="btn btn-teal btn-sm font-weight-bold px-4 shadow-sm" id="btn-submit-soap">
                                <i class="fas fa-check-circle mr-1"></i> Simpan SOAP &amp; Arahkan ke Kasir / Farmasi
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ============================================================= -->
                <!-- 2. TAB: ASESMEN TTV PERAWAT                                   -->
                <!-- ============================================================= -->
                <div id="triage-pane" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h6 class="font-weight-bold text-dark mb-0">
                                <i class="fas fa-heartbeat text-teal mr-1"></i> Pengukuran Tanda-Tanda Vital &amp; Skrining Perawat
                            </h6>
                            <small class="text-muted">Skrining awal pasien sebelum masuk ke ruang dokter.</small>
                        </div>
                        <div id="triage-autosave-status">
                            <span class="badge badge-light border text-muted"><i class="fas fa-bolt text-warning mr-1"></i> Auto-sync aktif</span>
                        </div>
                    </div>

                    <!-- Nurse Call Banner -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center p-2.5 mb-3 triage-call-glass">
                        <div class="mb-2 mb-md-0">
                            <h6 class="font-weight-bold text-dark mb-1"><i class="fas fa-volume-high text-warning mr-1"></i> Panggil Pasien ke Ruang TTV</h6>
                            <small class="text-secondary">Panggil pasien <strong id="triage-call-patient-name" class="text-dark">-</strong> (<span id="triage-call-queue-no" class="badge badge-secondary">-</span>) untuk skrining awal.</small>
                        </div>
                        <div>
                            <button type="button" class="btn btn-warning btn-sm font-weight-bold shadow-sm" id="btn-triage-call-voice">
                                <i class="fas fa-volume-high mr-1"></i> Siarkan Panggilan TTV
                            </button>
                        </div>
                    </div>

                    <form id="form-triage" action="<?= base_url('klinik/soap') ?>" method="post">
                        <input type="hidden" name="action" value="save_triage">
                        <input type="hidden" name="visit_id" class="input-visit-id">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="text-xs font-weight-bold text-dark">Tekanan Darah (mmHg)</label>
                                <input type="text" name="blood_pressure" id="tr-bp" class="form-control form-control-sm" placeholder="120/80">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="text-xs font-weight-bold text-dark">Berat Badan (kg)</label>
                                <input type="number" step="0.1" name="weight" id="tr-weight" class="form-control form-control-sm" placeholder="60.0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="text-xs font-weight-bold text-dark">Tinggi Badan (cm)</label>
                                <input type="number" step="0.1" name="height" id="tr-height" class="form-control form-control-sm" placeholder="165">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="text-xs font-weight-bold text-dark">Suhu Tubuh (&deg;C)</label>
                                <input type="number" step="0.1" name="temperature" id="tr-temp" class="form-control form-control-sm" placeholder="36.5">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="text-xs font-weight-bold text-dark">Denyut Nadi (bpm)</label>
                                <input type="number" name="pulse" id="tr-pulse" class="form-control form-control-sm" placeholder="80">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="text-xs font-weight-bold text-dark">Laju Pernapasan (x/mnt)</label>
                                <input type="number" name="respiration" id="tr-resp" class="form-control form-control-sm" placeholder="18">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="text-xs font-weight-bold text-dark">Saturasi O2 / SpO2 (%)</label>
                                <input type="number" min="50" max="100" name="spo2" id="tr-spo2" class="form-control form-control-sm" placeholder="98">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="text-xs font-weight-bold text-dark">Kesadaran (AVPU - KMK 1423)</label>
                                <select name="consciousness" id="tr-consciousness" data-native="true" class="form-control form-control-sm no-select2">
                                    <option value="Alert">A - Alert (Sadar Penuh)</option>
                                    <option value="Verbal">V - Verbal (Respon Suara)</option>
                                    <option value="Pain">P - Pain (Respon Nyeri)</option>
                                    <option value="Unresponsive">U - Unresponsive</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="text-xs font-weight-bold text-dark">Skala Nyeri (0 - 10)</label>
                                <input type="number" min="0" max="10" name="pain_scale" id="tr-pain" class="form-control form-control-sm" placeholder="0" value="0">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="text-xs font-weight-bold text-dark">Risiko Jatuh (KMK 1423)</label>
                                <select name="fall_risk" id="tr-fall-risk" data-native="true" class="form-control form-control-sm no-select2">
                                    <option value="Tidak Berisiko">Tidak Berisiko</option>
                                    <option value="Risiko Rendah">Risiko Rendah</option>
                                    <option value="Risiko Tinggi">Risiko Tinggi</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="text-xs font-weight-bold text-dark">Riwayat Alergi Obat / Makanan (KMK 1423/2022)</label>
                            <input type="text" name="patient_allergies" id="tr-allergies" class="form-control form-control-sm" placeholder="Contoh: Amoxicillin, Udang (kosongkan atau isi Tidak Ada jika nihil)">
                        </div>

                        <div class="form-group mb-3">
                            <label class="text-xs font-weight-bold text-dark">Keluhan Utama Pasien</label>
                            <textarea name="complaints" id="tr-complaints" class="form-control form-control-sm" rows="2" placeholder="Keluhan utama saat skrining awal..."></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-xs font-weight-bold text-dark">Anamnesa Awal &amp; Riwayat Alergi</label>
                            <textarea name="anamnesis" id="tr-anamnesis" class="form-control form-control-sm" rows="2" placeholder="Riwayat alergi, riwayat penyakit terdahulu..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <button type="button" class="btn btn-outline-secondary btn-sm btn-return-to-soap">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Lembar Dokter
                            </button>
                            <button type="submit" class="btn btn-teal btn-sm font-weight-bold px-3">
                                <i class="fas fa-save mr-1"></i> Simpan &amp; Teruskan ke Dokter
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ============================================================= -->
                <!-- 3. TAB: RIWAYAT REKAM MEDIS PASIEN (EHR TIMELINE)             -->
                <!-- ============================================================= -->
                <div id="history-pane" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h6 class="font-weight-bold text-dark mb-0">
                                <i class="fas fa-history text-teal mr-1"></i> Riwayat Rekam Medis Pasien Terdahulu
                            </h6>
                            <small class="text-muted font-weight-normal text-xs">Arsip kunjungan, diagnosa ICD, dan terapi obat masa lalu.</small>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-xs btn-return-to-soap">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke SOAP
                        </button>
                    </div>

                    <div id="patient-history-container">
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-spinner fa-spin mr-1"></i> Memuat riwayat rekam medis...
                        </div>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- 4. TAB: ODONTOGRAM POLI GIGI                                  -->
                <!-- ============================================================= -->
                <div id="odontogram-pane" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h6 class="font-weight-bold text-dark mb-0">
                                <i class="fas fa-tooth text-warning mr-1"></i> Diagram Odontogram Visual (FDI 32 Gigi Standar Kemenkes)
                            </h6>
                            <small class="text-muted font-weight-normal text-xs">Klik nomor gigi untuk mencatat karies, tambalan, atau tindakan gigi.</small>
                        </div>
                        <div>
                            <button type="button" class="btn btn-teal btn-xs font-weight-bold mr-1" id="btn-save-all-odontogram">
                                <i class="fas fa-save mr-1"></i> Simpan Odontogram
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-xs btn-return-to-soap">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali ke SOAP
                            </button>
                        </div>
                    </div>

                    <!-- Indikator Legenda Warna Odontogram -->
                    <div class="p-2 mb-3 odontogram-legend-glass text-xs d-flex flex-wrap align-items-center justify-content-between">
                        <strong class="text-secondary mr-2"><i class="fas fa-palette mr-1"></i> Legenda Kondisi Gigi:</strong>
                        <span class="badge badge-light border mr-1"><span class="d-inline-block rounded-circle mr-1" style="width:10px; height:10px; background:#e2e8f0;"></span> Normal</span>
                        <span class="badge badge-light border mr-1"><span class="d-inline-block rounded-circle mr-1" style="width:10px; height:10px; background:#dc2626;"></span> Karies (C)</span>
                        <span class="badge badge-light border mr-1"><span class="d-inline-block rounded-circle mr-1" style="width:10px; height:10px; background:#2563eb;"></span> Tambalan (F)</span>
                        <span class="badge badge-light border mr-1"><span class="d-inline-block rounded-circle mr-1" style="width:10px; height:10px; background:#475569;"></span> Hilang (M)</span>
                        <span class="badge badge-light border mr-1"><span class="d-inline-block rounded-circle mr-1" style="width:10px; height:10px; background:#eab308;"></span> Mahkota (CR)</span>
                        <span class="badge badge-light border mr-1"><span class="d-inline-block rounded-circle mr-1" style="width:10px; height:10px; background:#9333ea;"></span> Sisa Akar (RR)</span>
                        <span class="badge badge-light border"><span class="d-inline-block rounded-circle mr-1" style="width:10px; height:10px; background:#ea580c;"></span> Cabut (EXT)</span>
                    </div>

                    <!-- Interactive Teeth Chart Grid -->
                    <div class="odontogram-chart-wrapper text-center p-3 mb-3">
                        <div class="font-weight-bold text-xs text-secondary mb-2 uppercase tracking-wide">
                            &uarr; RAHANG ATAS (MAXILLA) &uarr;
                        </div>
                        <div class="d-flex justify-content-center align-items-center mb-4 flex-wrap">
                            <!-- Kuadran 1 (Kanan Atas: 18 - 11) -->
                            <div class="d-flex justify-content-end mr-2 kuadran-box">
                                <?php for ($t = 18; $t >= 11; $t--): ?>
                                    <div class="tooth-item mx-1 text-center" data-tooth="<?= $t ?>" style="cursor: pointer;">
                                        <div class="tooth-box border rounded p-1" id="tooth-box-<?= $t ?>" style="width: 38px; height: 46px; transition: all 0.2s;">
                                            <i class="fas fa-tooth tooth-icon" id="tooth-icon-<?= $t ?>" style="font-size: 18px; color: #94a3b8;"></i>
                                            <span class="d-block text-xs font-weight-bold text-dark mt-1" style="font-size: 10px; line-height: 1;"><?= $t ?></span>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <div class="border-right mx-2" style="height: 48px; border-width: 2px !important; border-color: #cbd5e1 !important;"></div>
                            <!-- Kuadran 2 (Kiri Atas: 21 - 28) -->
                            <div class="d-flex justify-content-start ml-2 kuadran-box">
                                <?php for ($t = 21; $t <= 28; $t++): ?>
                                    <div class="tooth-item mx-1 text-center" data-tooth="<?= $t ?>" style="cursor: pointer;">
                                        <div class="tooth-box border rounded p-1" id="tooth-box-<?= $t ?>" style="width: 38px; height: 46px; transition: all 0.2s;">
                                            <i class="fas fa-tooth tooth-icon" id="tooth-icon-<?= $t ?>" style="font-size: 18px; color: #94a3b8;"></i>
                                            <span class="d-block text-xs font-weight-bold text-dark mt-1" style="font-size: 10px; line-height: 1;"><?= $t ?></span>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="font-weight-bold text-xs text-secondary mb-2 uppercase tracking-wide">
                            &darr; RAHANG BAWAH (MANDIBULA) &darr;
                        </div>
                        <div class="d-flex justify-content-center align-items-center flex-wrap">
                            <!-- Kuadran 4 (Kanan Bawah: 48 - 41) -->
                            <div class="d-flex justify-content-end mr-2 kuadran-box">
                                <?php for ($t = 48; $t >= 41; $t--): ?>
                                    <div class="tooth-item mx-1 text-center" data-tooth="<?= $t ?>" style="cursor: pointer;">
                                        <div class="tooth-box border rounded p-1" id="tooth-box-<?= $t ?>" style="width: 38px; height: 46px; transition: all 0.2s;">
                                            <span class="d-block text-xs font-weight-bold text-dark mb-1" style="font-size: 10px; line-height: 1;"><?= $t ?></span>
                                            <i class="fas fa-tooth tooth-icon" id="tooth-icon-<?= $t ?>" style="font-size: 18px; color: #94a3b8;"></i>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <div class="border-right mx-2" style="height: 48px; border-width: 2px !important; border-color: #cbd5e1 !important;"></div>
                            <!-- Kuadran 3 (Kiri Bawah: 31 - 38) -->
                            <div class="d-flex justify-content-start ml-2 kuadran-box">
                                <?php for ($t = 31; $t <= 38; $t++): ?>
                                    <div class="tooth-item mx-1 text-center" data-tooth="<?= $t ?>" style="cursor: pointer;">
                                        <div class="tooth-box border rounded p-1" id="tooth-box-<?= $t ?>" style="width: 38px; height: 46px; transition: all 0.2s;">
                                            <span class="d-block text-xs font-weight-bold text-dark mb-1" style="font-size: 10px; line-height: 1;"><?= $t ?></span>
                                            <i class="fas fa-tooth tooth-icon" id="tooth-icon-<?= $t ?>" style="font-size: 18px; color: #94a3b8;"></i>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Form Popup Diagnosa Gigi Terpilih -->
                    <div id="tooth-detail-card" class="card triage-call-glass p-3 mb-3" style="display:none;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="font-weight-bold text-dark mb-0">
                                <i class="fas fa-tooth text-teal mr-1"></i> Edit Kondisi Gigi No. <span id="lbl-selected-tooth" class="badge badge-teal font-weight-bold">-</span>
                            </h6>
                            <button type="button" class="btn btn-xs btn-outline-secondary" id="btn-close-tooth-detail">&times; Tutup</button>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="text-xs font-weight-bold">Kondisi Gigi:</label>
                                <select id="sel-tooth-condition" class="form-control form-control-sm">
                                    <option value="normal" data-name="Normal / Sehat">⚪ Normal / Sehat</option>
                                    <option value="caries" data-name="Karies / Berlubang (C)">🔴 Karies / Berlubang (C)</option>
                                    <option value="filling" data-name="Tumpatan / Tambalan (F)">🔵 Tumpatan / Tambalan (F)</option>
                                    <option value="missing" data-name="Hilang / Ompong (M)">⚫ Hilang / Ompong (M)</option>
                                    <option value="crown" data-name="Mahkota Tiruan (CR)">🟡 Mahkota Tiruan (CR)</option>
                                    <option value="radix" data-name="Sisa Akar / Radix (RR)">🟣 Sisa Akar / Radix (RR)</option>
                                    <option value="extract" data-name="Perlu Dicabut (EXT)">🟠 Perlu Dicabut (EXT)</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="text-xs font-weight-bold">Catatan Klinis Gigi:</label>
                                <input type="text" id="txt-tooth-notes" class="form-control form-control-sm" placeholder="Catatan karies oklusal, tambalan komposit, dll...">
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-teal btn-xs font-weight-bold px-3" id="btn-apply-tooth">
                                <i class="fas fa-check mr-1"></i> Terapkan ke Diagram
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL AUDIT LOG SATUSEHAT KEMENKES (HL7 FHIR R4)                         -->
<!-- ========================================================================= -->
<div class="modal fade" id="modal-satusehat-logs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-teal text-white py-2 px-3">
                <h6 class="modal-title font-weight-bold text-white mb-0">
                    <i class="fas fa-heart-pulse mr-2"></i> Log Audit SATUSEHAT Kemenkes (HL7 FHIR R4)
                </h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3">
                <div class="card mb-3 shadow-none">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <strong id="modal-ss-patient-name" class="text-dark d-block" style="font-size:14px;">Pasien</strong>
                                <small class="text-muted" id="modal-ss-patient-info">-</small>
                            </div>
                            <div class="mt-1 mt-md-0">
                                <span class="badge badge-success px-2 py-1 font-weight-bold" id="modal-ss-encounter-badge">Encounter ID: -</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="modal-ss-logs-container">
                    <!-- Logs list generated dynamically -->
                </div>
            </div>
            <div class="modal-footer py-2 px-3 bg-white d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-shield-alt text-teal mr-1"></i> Kepatuhan Interoperabilitas Permenkes No. 24 Tahun 2022
                </small>
                <button type="button" class="btn btn-secondary btn-sm font-weight-bold" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT LOGIC & LIVE SYNC DATA BINDING                                 -->
<!-- ========================================================================= -->
<script>
    const triagesData = <?= json_encode($triages ?? []) ?>;
    window.triagesData = triagesData;
    const patientHistoryData = <?= json_encode($patientHistory ?? []) ?>;
    window.patientHistoryData = patientHistoryData;
    window.soapDraftsData = <?= json_encode($soapDrafts ?? []) ?>;
    window.soapMedicineRowCount = 1;

    let medicinesOptionsHtml = `
        <option value="" data-price="0" data-unit="" data-stock="0">-- Pilih Obat dari Apotek --</option>
        <?php if (!empty($medicines)): foreach ($medicines as $m): 
            $stk = (int)($m->total_stock ?? 0);
            $isOut = $stk <= 0;
        ?>
            <option value="<?= $m->id ?>" 
                    data-price="<?= $m->price ?>" 
                    data-unit="<?= esc($m->unit) ?>" 
                    data-stock="<?= $stk ?>"
                    <?= $isOut ? 'data-out="1"' : '' ?>>
                <?= $isOut ? '🔴 [KOSONG: 0 ' . esc($m->unit) . '] ' : '🟢 ' ?><?= esc($m->name) ?> (Stok: <?= $stk ?> <?= esc($m->unit) ?>) - Rp <?= number_format($m->price, 0, ',', '.') ?>
            </option>
        <?php endforeach; endif; ?>
    `;
    window.soapMedicinesOptionsHtml = medicinesOptionsHtml;

    function calculateMedicineRow(idx) {
        const row = $(`#med-presc-row-${idx}`);
        if (!row.length) return;

        const sel = $(`select[name="medicines[${idx}][medicine_id]"] option:selected`);
        const price = parseFloat(sel.data('price')) || 0;
        const unit = sel.data('unit') || '';
        const stock = parseInt(sel.data('stock')) || 0;
        const isOut = sel.data('out') == '1' || stock <= 0;
        const qty = parseInt($(`input[name="medicines[${idx}][qty]"]`).val()) || 0;
        const medId = sel.val();

        if (medId) {
            $(`#lbl-unitprice-${idx}`).text('Rp ' + price.toLocaleString('id-ID'));
            $(`#lbl-subtotal-${idx}`).text('Rp ' + (price * qty).toLocaleString('id-ID'));

            if (isOut) {
                $(`#stock-warning-${idx}`).show().html(`
                    <small class="text-danger font-weight-bold d-block" style="font-size:11px;">
                        <i class="fas fa-exclamation-circle mr-1"></i> Stok 0 di Apotek Internal. Tetap dapat diresepkan sebagai Resep Luar.
                    </small>
                `);
            } else if (qty > stock) {
                $(`#stock-warning-${idx}`).show().html(`
                    <small class="text-warning font-weight-bold d-block" style="font-size:11px;">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Jumlah (${qty}) melebihi stok internal (${stock}). Sisa akan dialihkan ke Resep Luar.
                    </small>
                `);
            } else {
                $(`#stock-warning-${idx}`).hide().empty();
            }
        } else {
            $(`#lbl-unitprice-${idx}`).text('Rp 0');
            $(`#lbl-subtotal-${idx}`).text('Rp 0');
            $(`#stock-warning-${idx}`).hide().empty();
        }

        let grand = 0;
        $('.med-presc-row').each(function() {
            const rowIdx = $(this).data('index');
            const rowSel = $(`select[name="medicines[${rowIdx}][medicine_id]"] option:selected`);
            const rowStock = parseInt(rowSel.data('stock')) || 0;
            const rowIsOut = rowSel.data('out') == '1' || rowStock <= 0;
            const rowMedId = rowSel.val();

            if (rowMedId && !rowIsOut) {
                const rowPrice = parseFloat(rowSel.data('price')) || 0;
                const rowQty = parseInt($(`input[name="medicines[${rowIdx}][qty]"]`).val()) || 0;
                grand += (rowPrice * rowQty);
            }
        });

        $('#lbl-grand-medicine-total').text('Rp ' + grand.toLocaleString('id-ID'));
    }

    $(document).ready(function() {
        window.soapMedicineRowCount = 1;

        function buildSoapMedicineRowHtml(idx, item) {
            const qty = item && item.qty ? Math.max(1, parseInt(item.qty, 10) || 1) : 1;
            const dosage = (item && item.dosage) ? String(item.dosage).replace(/"/g, '&quot;') : '';
            return `
                <tr class="med-presc-row" data-index="${idx}" id="med-presc-row-${idx}">
                    <td>
                        <select name="medicines[${idx}][medicine_id]" class="form-control form-control-sm select-searchable select-med font-weight-bold" data-index="${idx}" data-search-placeholder="🔍 Ketik nama obat...">
                            ${window.soapMedicinesOptionsHtml}
                        </select>
                        <div class="stock-warning-container mt-1" id="stock-warning-${idx}" style="display:none;"></div>
                    </td>
                    <td>
                        <input type="number" name="medicines[${idx}][qty]" class="form-control form-control-sm text-center font-weight-bold input-qty" data-index="${idx}" placeholder="Qty" min="1" value="${qty}">
                    </td>
                    <td>
                        <input type="text" name="medicines[${idx}][dosage]" class="form-control form-control-sm input-dosage" list="dosage-suggestions" placeholder="Contoh: 3 x 1 tablet sesudah makan" value="${dosage}">
                    </td>
                    <td class="text-center no-compact">
                        <button type="button" class="btn btn-outline-danger btn-xs remove-row" title="Hapus"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        }

        window.applySoapDraftToForm = function(visitId, draft, triageFallback, itemEl) {
            if (typeof window.resetSoapRacikCanvas === 'function') {
                window.resetSoapRacikCanvas();
            }
            $('#clear_existing_racik').val('0');
            $('#btn-toggle-clear-existing-racik').removeClass('btn-outline-secondary').addClass('btn-outline-danger').html('<i class="fas fa-times mr-1"></i> Lepas Lampiran Racik Lama');
            $('#existing-racik-state-badge').removeClass('badge-danger').addClass('badge-info').text('Tetap Dilampirkan');

            const mr = (draft && draft.medical_record) ? draft.medical_record : null;
            if (mr) {
                $('#doc-subjective').val(mr.subjective || '');
                $('#doc-objective').val(mr.objective || '');
                $('#doc-assessment').val(mr.assessment || '');
                $('#doc-plan').val(mr.plan || '');
                $('#input-icd10-code').val(mr.icd10_code || '').trigger('change');
                if (!mr.icd10_code) $('#input-icd10-desc').val('');
                $('#input-icd9-code').val(mr.icd9_code || '').trigger('change');
                if (!mr.icd9_code) $('#input-icd9-desc').val('');
                $('#doc-disposition').val(mr.disposition || 'Pulang').trigger('change');
                $('#doc-follow-up-date').val(mr.follow_up_date || '');
                $('#doc-referral-note').val(mr.referral_note || '');
            } else {
                $('#doc-subjective, #doc-objective, #doc-assessment, #doc-plan, #input-icd10-code, #input-icd10-desc, #input-icd9-code, #input-icd9-desc, #doc-follow-up-date, #doc-referral-note').val('');
                $('#doc-disposition').val('Pulang').trigger('change');
                if (triageFallback && typeof window.updateLiveSoapPanelsFromTriage === 'function') {
                    window.updateLiveSoapPanelsFromTriage(triageFallback);
                }
            }

            // Rebuild e-Resep table rows from previous prescription
            const pr = (draft && draft.prescription) ? draft.prescription : null;
            const items = (pr && Array.isArray(pr.items) && pr.items.length > 0) ? pr.items : [];
            const $tbody = $('#prescription-table tbody');
            $tbody.empty();

            if (items.length > 0) {
                items.forEach(function(it, idx) {
                    $tbody.append(buildSoapMedicineRowHtml(idx, it));
                    $tbody.find(`select[name="medicines[${idx}][medicine_id]"]`).val(String(it.medicine_id || ''));
                });
                window.soapMedicineRowCount = items.length;
            } else {
                $tbody.append(buildSoapMedicineRowHtml(0, null));
                window.soapMedicineRowCount = 1;
            }

            if (window.initSearchableSelects) {
                window.initSearchableSelects($('#prescription-table'));
            }
            items.forEach(function(it, idx) {
                calculateMedicineRow(idx);
            });
            if (typeof checkDrugAllergySafety === 'function') {
                checkDrugAllergySafety();
            }

            // Existing Racik Image preview
            const racikUrl = (pr && pr.racik_image_url) ? pr.racik_image_url : '';
            if (racikUrl) {
                $('#existing-racik-img').attr('src', racikUrl);
                $('#existing-racik-box').show();
                $('#racik-pad-wrapper').show();
                $('#btn-toggle-racik-collapse-soap').find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $('#btn-toggle-racik-collapse-soap').find('span').text('Lipat Kanvas Racik');
            } else {
                $('#existing-racik-img').attr('src', '');
                $('#existing-racik-box').hide();
            }

            // Pharmacist Revision Alert Banner & Submit Button Label
            const $vItem = itemEl || $(`.visit-item[data-id="${visitId}"]`);
            const prescStatus = ((pr && pr.status) ? pr.status : ($vItem.attr('data-presc-status') || '')).toLowerCase();
            const revNote = (pr && pr.revision_note) ? pr.revision_note : ($vItem.attr('data-revision-note') || '');
            if (prescStatus === 'revision') {
                $('#lbl-soap-revision-note').text(revNote || 'Mohon tinjau dan perbarui resep pasien ini.');
                $('#soap-revision-alert').slideDown(150);
                $('#btn-submit-soap').html('<i class="fas fa-paper-plane mr-1"></i> Simpan Revisi SOAP &amp; Kirim Ulang ke Farmasi');
            } else {
                $('#soap-revision-alert').hide();
                $('#btn-submit-soap').html('<i class="fas fa-check-circle mr-1"></i> Simpan SOAP &amp; Arahkan ke Kasir / Farmasi');
            }

            // Render Order/Hasil Lab (termasuk Nilai Kritis) & Status Informed Consent
            renderSoapLabAndConsentStrip(draft ? draft.lab_results : [], draft ? draft.consents : []);
        };

        function renderSoapLabAndConsentStrip(labs, consents) {
            const $strip = $('#soap-lab-consent-strip');
            const parts = [];
            if (Array.isArray(labs) && labs.length > 0) {
                const labHtml = labs.slice(0, 4).map(function(l) {
                    const isReq = (l.order_status === 'requested');
                    const isCrit = (l.status === 'critical');
                    const cls = isCrit ? 'badge-danger' : (isReq ? 'badge-info' : (l.status === 'normal' ? 'badge-success' : 'badge-warning text-dark'));
                    const valText = isReq ? 'Menunggu Hasil' : ((l.result_value || '-') + ' ' + (l.unit || ''));
                    const critTag = isCrit ? ' [KRITIS!]' : '';
                    return `<span class="badge ${cls} mr-1">${l.test_type}: ${valText}${critTag}</span>`;
                }).join('');
                parts.push(`<span><i class="fas fa-vials text-teal mr-1"></i><strong>Lab:</strong> ${labHtml}</span>`);
            }
            if (Array.isArray(consents) && consents.length > 0) {
                const c = consents[0];
                const cLabel = (c.consent_type === 'refuse') ? 'Menolak' : 'Setuju';
                const cCls = (c.consent_type === 'refuse') ? 'badge-danger' : 'badge-success';
                parts.push(`<span><i class="fas fa-file-signature text-teal mr-1"></i><strong>Consent:</strong> <span class="badge ${cCls}">${cLabel} (${c.procedure_name || 'Tindakan'})</span> <a href="<?= base_url('klinik/cetak-informed-consent') ?>/${c.id}" target="_blank" class="ml-1 text-teal font-weight-bold"><i class="fas fa-print"></i> Cetak</a></span>`);
            }
            if (parts.length > 0) {
                $strip.html('<div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 6px;">' + parts.join('') + '</div>').show();
            } else {
                $strip.hide().empty();
            }
        }

        // Nav Tab Switchers
        $('#tab-btn-soap').click(function() {
            $('.emr-nav-tabs .nav-link').removeClass('active');
            $(this).addClass('active');
            $('#soap-pane').slideDown(150);
            $('#triage-pane, #history-pane, #odontogram-pane').slideUp(150);
        });

        $('#tab-btn-triage').click(function() {
            $('.emr-nav-tabs .nav-link').removeClass('active');
            $(this).addClass('active');
            $('#triage-pane').slideDown(150);
            $('#soap-pane, #history-pane, #odontogram-pane').slideUp(150);
        });

        $('#tab-btn-history').click(function() {
            $('.emr-nav-tabs .nav-link').removeClass('active');
            $(this).addClass('active');
            $('#history-pane').slideDown(150);
            $('#soap-pane, #triage-pane, #odontogram-pane').slideUp(150);
        });

        $('#tab-btn-odontogram').click(function() {
            $('.emr-nav-tabs .nav-link').removeClass('active');
            $(this).addClass('active');
            $('#odontogram-pane').slideDown(150);
            $('#soap-pane, #triage-pane, #history-pane').slideUp(150);
        });

        $('#btn-edit-triage-from-soap').click(function() {
            $('#tab-btn-triage').trigger('click');
        });

        $('.btn-return-to-soap').click(function() {
            $('#tab-btn-soap').trigger('click');
        });

        // Search queue list filter
        $('#search-queue-input').on('keyup input', function() {
            const val = $(this).val().toLowerCase().trim();
            $('.visit-item').each(function() {
                const name = $(this).data('name').toString().toLowerCase();
                const rm = $(this).data('rm').toString().toLowerCase();
                const queue = $(this).data('queue').toString().toLowerCase();
                if (name.includes(val) || rm.includes(val) || queue.includes(val)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Recalculate row on medicine change or qty change & Drug Allergy Alert
        $(document).on('change', '.select-med', function() {
            const idx = $(this).data('index');
            const opt = $(this).find(':selected');
            const stock = parseInt(opt.data('stock')) || 0;
            const isOut = opt.data('out') == '1' || stock <= 0;

            calculateMedicineRow(idx);
            checkDrugAllergySafety();

            if (opt.val() && isOut) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning(`Stok obat di apotek internal kosong (0). Obat ini dialihkan sebagai Resep Luar.`, 'Perhatian Stok Obat');
                }
            }
        });

        // Verifikasi Riwayat Alergi Pasien vs Obat yang Dipilih di e-Resep
        function checkDrugAllergySafety() {
            const allergies = (window.currentSoapPatientAllergies || '').trim().toLowerCase();
            const $alertBox = $('#alert-drug-allergy');
            const $alertMsg = $('#msg-drug-allergy');

            if (!allergies || allergies === '-' || allergies === 'tidak ada' || allergies === 'tidak ada catatan alergi') {
                $alertBox.hide();
                return;
            }

            let triggeredAllergies = [];

            $('.select-med').each(function() {
                const opt = $(this).find(':selected');
                const medName = (opt.text() || '').toLowerCase();
                const medVal = opt.val();

                if (medVal && medName) {
                    // Split keywords alergi
                    const allergyKeywords = allergies.split(/[,;\/\s]+/).filter(k => k.length >= 3);
                    
                    for (let kw of allergyKeywords) {
                        if (medName.includes(kw) || kw.includes(medName.split(' ')[0])) {
                            triggeredAllergies.push({
                                med: opt.text().split('(')[0].trim(),
                                allergy: kw
                            });
                            break;
                        }
                    }
                }
            });

            if (triggeredAllergies.length > 0) {
                const listStr = triggeredAllergies.map(t => `<strong>"${t.med}"</strong> (Alergi: <span class="badge badge-warning text-dark">${t.allergy}</span>)`).join(', ');
                $alertMsg.html(`<strong>⚠️ PERINGATAN KESELAMATAN OBAT (DRUG-ALLERGY ALERT):</strong> Pasien memiliki catatan alergi: <span class="badge badge-light border text-danger font-weight-bold">${window.currentSoapPatientAllergies}</span>. Obat terpilih ${listStr} berpotensi menimbulkan reaksi kontraindikasi alergi!`);
                $alertBox.slideDown(200);

                if (typeof toastr !== 'undefined') {
                    toastr.error(`Pasien alergi terhadap riwayat terkait (${window.currentSoapPatientAllergies})! Evaluasi kembali resep obat.`, '⚠️ Drug-Allergy Warning', { timeOut: 8000 });
                }
            } else {
                $alertBox.slideUp(200);
            }
        }

        $(document).on('input change', '.input-qty', function() {
            const idx = $(this).data('index');
            calculateMedicineRow(idx);
        });

        // Add new row for medicine prescription
        $('#add-medicine-row').click(function() {
            const currentIdx = window.soapMedicineRowCount;
            $('#prescription-table tbody').append(buildSoapMedicineRowHtml(currentIdx, null));
            if (window.initSearchableSelects) {
                window.initSearchableSelects($(`#med-presc-row-${currentIdx}`));
            }
            window.soapMedicineRowCount++;
        });

        // Remove row
        $(document).on('click', '.remove-row', function() {
            if ($('#prescription-table tbody tr').length > 1) {
                $(this).closest('tr').remove();
            } else {
                const firstRow = $(this).closest('tr');
                firstRow.find('.select-med').val('').trigger('change');
                firstRow.find('input').val('');
                firstRow.find('.input-qty').val(1);
            }
            calculateMedicineRow(0);
        });

        // Form SOAP Doctor Submit Validation
        $('#form-soap-doctor').on('submit', function(e) {
            const subj = $('#doc-subjective').val().trim();
            const assess = $('#doc-assessment').val().trim();
            const plan = $('#doc-plan').val().trim();

            if (!subj) {
                e.preventDefault();
                if (typeof toastr !== 'undefined') toastr.warning('Mohon isi Keluhan / Anamnesis Pasien (Subjective).', 'Validasi Rekam Medis');
                $('#doc-subjective').focus();
                return false;
            }
            if (!assess) {
                e.preventDefault();
                if (typeof toastr !== 'undefined') toastr.warning('Mohon isi Diagnosa Medis Pasien (Assessment).', 'Validasi Rekam Medis');
                $('#doc-assessment').focus();
                return false;
            }
            if (!plan) {
                e.preventDefault();
                if (typeof toastr !== 'undefined') toastr.warning('Mohon isi Rencana Terapi & Edukasi (Plan).', 'Validasi Rekam Medis');
                $('#doc-plan').focus();
                return false;
            }

            $('#btn-submit-soap').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan SOAP...');
        });

        // Quick Copy Buttons (Perawat S & O -> Dokter S & O)
        $('#btn-copy-nurse-s').click(function() {
            const comp = $('#tr-complaints').val() || $('#live-s-complaints').text();
            const anam = $('#tr-anamnesis').val() || $('#live-s-anamnesis').text();
            let text = '';
            if (comp && comp !== '-') text += 'Keluhan: ' + comp;
            if (anam && anam !== '-') text += (text ? '\n' : '') + 'Riwayat / Catatan: ' + anam;
            
            if (text) {
                $('#doc-subjective').val(text);
                if (typeof toastr !== 'undefined') toastr.success('Data skrining perawat berhasil disalin ke Subjective dokter.');
            } else {
                alert('Belum ada data keluhan atau skrining perawat.');
            }
        });

        $('#btn-copy-nurse-o').click(function() {
            const bp = $('#tr-bp').val() || $('#live-o-bp').text();
            const temp = $('#tr-temp').val() || $('#live-o-temp').text();
            const pulse = $('#tr-pulse').val() || $('#live-o-pulse').text();
            const resp = $('#tr-resp').val() || $('#live-o-resp').text();
            const w = $('#tr-weight').val();
            const h = $('#tr-height').val();
            const spo2 = $('#tr-spo2').val() || $('#live-o-spo2').text();
            const avpu = $('#tr-consciousness').val() || $('#live-o-avpu').text();
            const pain = $('#tr-pain').val();
            const fall = $('#tr-fall-risk').val();

            let text = `TTV: TD ${bp || '-'} mmHg, Suhu ${temp || '-'} °C, Nadi ${pulse || '-'} bpm, Nafas ${resp || '-'} x/mnt`;
            if (spo2 && spo2 !== '-') text += `, SpO2 ${spo2}%`;
            if (avpu && avpu !== '-') text += `, Kesadaran ${avpu}`;
            if (pain !== undefined && pain !== '') text += `, Skala Nyeri ${pain}/10`;
            if (fall) text += `, Risiko Jatuh: ${fall}`;
            if (w || h) text += `, BB ${w || '-'} kg / TB ${h || '-'} cm`;
            
            const existing = $('#doc-objective').val();
            if (existing && !existing.includes('TTV:')) {
                $('#doc-objective').val(text + '\n' + existing);
            } else {
                $('#doc-objective').val(text);
            }
            if (typeof toastr !== 'undefined') toastr.success('TTV perawat berhasil disalin ke Objective dokter.');
        });

        // 1-Klik Quick Clinical Presets Auto-Fill Handler
        $('.btn-clinical-tpl').click(function() {
            const name = $(this).data('name');
            const s = $(this).data('s');
            const o = $(this).data('o');
            const a = $(this).data('a');
            const icd = $(this).data('icd');
            const p = $(this).data('p');
            const med = $(this).data('med');

            $('#doc-subjective').val(s);
            $('#doc-objective').val(o);
            $('#doc-assessment').val(a);
            $('#doc-plan').val(p);

            // Auto-fill ICD-10 if field exists
            const $icdInput = $('input[name="icd10_code"], #input-icd10-code, select[name="icd10_code"]');
            if ($icdInput.length) {
                $icdInput.val(icd).trigger('change');
            }

            if (typeof toastr !== 'undefined') {
                toastr.success(`Template ${name} (${icd}) berhasil diterapkan ke form SOAP.`, '⚡ Auto-Fill Berhasil');
            }
        });

        let currentQueueNo = '', currentPatientName = '', currentTargetName = '', currentDoctorName = '';

        // Global Patient Selector for Static & Real-Time LiveSync Elements
        window.selectSoapPatient = function($item) {
            if (!$item || !$item.length) return;

            $('.visit-item').removeClass('active');
            $item.addClass('active');

            const id = $item.data('id');
            const patientId = $item.data('patientid');
            const name = $item.data('name');
            const rm = $item.data('rm');
            const poly = $item.data('poly');
            const tindakan = $item.data('tindakan');
            const parent = $item.data('parent');
            const doctor = $item.data('doctor');
            const queueNo = $item.data('queue');

            currentQueueNo = queueNo;
            currentPatientName = name;
            currentTargetName = (tindakan && tindakan !== '-') ? 'Ruang Tindakan ' + tindakan : 'Poliklinik ' + poly;
            currentDoctorName = doctor;

            $('#welcome-pane').hide();
            $('#workspace-card').fadeIn(200);
            if ($(window).width() < 992) {
                $('html, body').animate({
                    scrollTop: $('#workspace-card').offset().top - 70
                }, 300);
            }
            $('.input-visit-id').val(id);
            
            // Labels
            $('#lbl-queue').text(queueNo || '-');
            $('#lbl-patient').text(name || 'Pasien');
            $('#lbl-rm').text('No RM: ' + (rm || '-'));
            $('#lbl-doctor').text(doctor || 'Dokter Jaga');
            
            // Riwayat Alergi Pasien
            const patientAllergies = $item.data('allergies') || '';
            window.currentSoapPatientAllergies = patientAllergies;

            if (patientAllergies && patientAllergies !== '-' && patientAllergies.toLowerCase() !== 'tidak ada catatan alergi') {
                $('#lbl-patient-allergies').text(patientAllergies);
                $('#box-patient-allergies').show();
            } else {
                $('#box-patient-allergies').hide();
            }

            // Reset Allergy Alert on Switch
            $('#alert-drug-allergy').hide();
            
            // Nurse TTV Caller widget labels
            $('#triage-call-patient-name').text(name || 'Pasien');
            $('#triage-call-queue-no').text(queueNo || '-');
            
            if (tindakan && tindakan !== '-') {
                $('#lbl-poly').html('<span class="badge badge-info mr-1">TINDAKAN</span> ' + (parent ? parent + ' &raquo; ' : '') + tindakan);
            } else {
                $('#lbl-poly').html('<span class="badge badge-teal mr-1">POLI</span> ' + (poly || 'Umum'));
            }

            // Status & Tombol SATUSEHAT
            const ssSynced = $item.data('satusehat') == '1' || Boolean($item.data('encounterid'));
            const ssEncounterId = $item.data('encounterid') || '';
            if (ssSynced) {
                $('#badge-satusehat-synced').show().html(`<i class="fas fa-check-circle mr-1"></i> Terkirim ke SATUSEHAT`);
                $('#btn-header-sync-satusehat').html('<i class="fas fa-rotate mr-1"></i> Sinkron Ulang').removeClass('btn-info text-white').addClass('btn-outline-info');
                $('#btn-header-view-satusehat').show();
            } else {
                $('#badge-satusehat-synced').hide();
                $('#btn-header-sync-satusehat').html('<i class="fas fa-cloud-arrow-up mr-1"></i> Kirim SATUSEHAT').removeClass('btn-outline-info').addClass('btn-info text-white');
                $('#btn-header-view-satusehat').hide();
            }

            // Function to render EHR Cards
            function renderEhrCards(historyList) {
                if (!historyList || historyList.length === 0) {
                    $('#patient-history-container').html(`
                        <div class="alert alert-light border text-center py-4 text-muted">
                            <i class="fas fa-info-circle mr-1"></i> Ini adalah kunjungan pertama pasien (belum ada riwayat rekam medis terdahulu).
                        </div>
                    `);
                    return;
                }

                let histHtml = '';
                historyList.forEach(function(h) {
                    let medsHtml = '';
                    if (h.medicines && h.medicines.length > 0) {
                        medsHtml = '<div class="mt-2 pt-2 border-top"><strong class="text-xs text-secondary d-block"><i class="fas fa-pills mr-1"></i> Resep yang Diberikan:</strong><ul class="mb-0 pl-3 text-xs">';
                        h.medicines.forEach(function(m) {
                            medsHtml += `<li><strong>${m.medicine_name}</strong> (${m.qty} ${m.unit}) - <em>${m.dosage || '-'}</em></li>`;
                        });
                        medsHtml += '</ul></div>';
                    }

                    histHtml += `
                        <div class="card ehr-history-card mb-3">
                            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold text-dark text-sm"><i class="fas fa-calendar-alt text-teal mr-1"></i> Kunjungan: ${h.visit_date} (${h.polyclinic_name || 'Layanan Medis'})</span>
                                <span class="badge badge-secondary font-weight-normal">Dokter: ${h.doctor_name || '-'}</span>
                            </div>
                            <div class="card-body p-3 text-sm">
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <strong class="text-xs text-muted d-block">Subjective (S):</strong>
                                        <div class="text-dark">${h.subjective || '-'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong class="text-xs text-muted d-block">Objective (O):</strong>
                                        <div class="text-dark">${h.objective || '-'}</div>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <strong class="text-xs text-muted d-block">Assessment / Diagnosa (A):</strong>
                                        <div class="text-dark font-weight-bold">${h.assessment || '-'} <span class="badge badge-teal">${h.icd10_code || ''}</span></div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong class="text-xs text-muted d-block">Plan / Terapi (P):</strong>
                                        <div class="text-dark">${h.plan || '-'}</div>
                                    </div>
                                </div>
                                ${medsHtml}
                            </div>
                        </div>
                    `;
                });
                $('#patient-history-container').html(histHtml);
            }

            // Check if patient history is already in memory or fetch via AJAX
            if (window.patientHistoryData && window.patientHistoryData[patientId]) {
                renderEhrCards(window.patientHistoryData[patientId]);
            } else if (patientId) {
                $.getJSON('<?= base_url("klinik/patient-rme-json") ?>/' + patientId, function(res) {
                    if (res && res.status === 'success' && res.data) {
                        window.patientHistoryData[patientId] = res.data.visits || [];
                        renderEhrCards(res.data.visits);
                    } else {
                        renderEhrCards([]);
                    }
                }).fail(function() {
                    renderEhrCards([]);
                });
            } else {
                renderEhrCards([]);
            }

            // Populate Triage & Reference Data
            const tr = (window.triagesData && window.triagesData[id]) ? window.triagesData[id] : null;
            if (tr) {
                $('#tr-bp').val(tr.blood_pressure || '');
                $('#tr-weight').val(tr.weight || '');
                $('#tr-height').val(tr.height || '');
                $('#tr-temp').val(tr.temperature || '');
                $('#tr-pulse').val(tr.pulse || '');
                $('#tr-resp').val(tr.respiration || '');
                $('#tr-spo2').val(tr.spo2 || '');
                $('#tr-consciousness').val(tr.consciousness || 'Alert');
                $('#tr-pain').val(tr.pain_scale !== undefined && tr.pain_scale !== null ? tr.pain_scale : 0);
                $('#tr-fall-risk').val(tr.fall_risk || 'Tidak Berisiko');
                $('#tr-allergies').val($item.data('allergies') || tr.patient_allergies || '');
                $('#tr-complaints').val(tr.complaints || '');
                $('#tr-anamnesis').val(tr.anamnesis || '');

                updateLiveSoapPanelsFromTriage(tr);
            } else {
                $('#tr-bp, #tr-weight, #tr-height, #tr-temp, #tr-pulse, #tr-resp, #tr-spo2, #tr-complaints, #tr-anamnesis').val('');
                $('#tr-consciousness').val('Alert');
                $('#tr-pain').val(0);
                $('#tr-fall-risk').val('Tidak Berisiko');
                $('#tr-allergies').val($item.data('allergies') || '');
                resetLiveSoapPanels();
            }

            // Pre-fill SOAP & e-Resep sebelumnya (jika sudah pernah diisi atau dikembalikan farmasi untuk revisi)
            const cachedDraft = (window.soapDraftsData && window.soapDraftsData[id]) ? window.soapDraftsData[id] : null;
            window.applySoapDraftToForm(id, cachedDraft, tr, $item);

            const isRev = String($item.attr('data-presc-status') || '').toLowerCase() === 'revision';
            if (isRev || !cachedDraft) {
                $.getJSON('<?= base_url("klinik/visit-soap-json") ?>/' + id, function(res) {
                    if (res && res.status === 'success' && res.data) {
                        window.soapDraftsData[id] = res.data;
                        if (String($('.input-visit-id').val()) === String(id)) {
                            window.applySoapDraftToForm(id, res.data, tr, $item);
                        }
                    }
                });
            }

            // Activate Doctor's SOAP tab by default
            $('#tab-btn-soap').trigger('click');

            if (window.initSearchableSelects) {
                window.initSearchableSelects($('#prescription-table'));
            }
        };

        $('#btn-jump-to-eresep').on('click', function() {
            const $target = $('#eresep-section-card');
            if ($target.length) {
                $('html, body').animate({ scrollTop: $target.offset().top - 80 }, 300);
            }
        });

        $('#btn-load-racik-to-canvas').on('click', function() {
            const imgUrl = $('#existing-racik-img').attr('src');
            if (imgUrl && typeof window.loadImageToSoapRacikCanvas === 'function') {
                window.loadImageToSoapRacikCanvas(imgUrl);
                $('#clear_existing_racik').val('0');
                if (typeof toastr !== 'undefined') {
                    toastr.info('Gambar resep racik sebelumnya dimuat ke kanvas. Silakan coret/tambahkan revisi.');
                }
            }
        });

        $('#btn-toggle-clear-existing-racik').on('click', function() {
            const isCleared = ($('#clear_existing_racik').val() === '1');
            if (isCleared) {
                $('#clear_existing_racik').val('0');
                $('#existing-racik-state-badge').removeClass('badge-danger').addClass('badge-info').text('Tetap Dilampirkan');
                $(this).removeClass('btn-outline-secondary').addClass('btn-outline-danger').html('<i class="fas fa-times mr-1"></i> Lepas Lampiran Racik Lama');
            } else {
                $('#clear_existing_racik').val('1');
                $('#existing-racik-state-badge').removeClass('badge-info').addClass('badge-danger').text('Akan Dilepas Saat Simpan');
                $(this).removeClass('btn-outline-danger').addClass('btn-outline-secondary').html('<i class="fas fa-undo mr-1"></i> Pertahankan Lampiran Lama');
            }
        });

        // Perluas / Normal Cockpit SOAP (sinkron dengan /apotek/resep)
        $('#btn-toggle-expand-soap').on('click', function() {
            const $qCol = $('#soap-queue-col');
            const $wCol = $('#soap-workspace-col');
            const isExpanded = $wCol.hasClass('col-12');
            if (isExpanded) {
                $qCol.show();
                $wCol.removeClass('col-12').addClass('col-lg-9 col-md-8');
                $(this).find('i').removeClass('fa-compress-alt').addClass('fa-expand-alt');
                $(this).find('span').text('Perluas');
            } else {
                $qCol.hide();
                $wCol.removeClass('col-lg-9 col-md-8').addClass('col-12');
                $(this).find('i').removeClass('fa-expand-alt').addClass('fa-compress-alt');
                $(this).find('span').text('Tampilkan Antrean');
            }
            setTimeout(function() { $(window).trigger('resize'); }, 60);
        });

        // Lipat / Buka Kanvas Resep Racik
        $('#btn-toggle-racik-collapse-soap').on('click', function() {
            const $pad = $('#racik-pad-wrapper');
            const willHide = $pad.is(':visible');
            $pad.slideToggle(150, function() {
                if (!willHide) {
                    $(window).trigger('resize');
                }
            });
            if (willHide) {
                $(this).find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                $(this).find('span').text('Buka Kanvas Racik');
            } else {
                $(this).find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $(this).find('span').text('Lipat Kanvas Racik');
            }
        });

        // Delegated Click Patient Queue Item
        $(document).on('click', '.visit-item', function(e) {
            e.preventDefault();
            window.selectSoapPatient($(this));
        });

        // Keyboard navigation (Enter / Space)
        $(document).on('keydown', '.visit-item', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                window.selectSoapPatient($(this));
            }
        });

        // Trigger Sync SATUSEHAT Kemenkes RI (AJAX)
        $(document).on('click', '#btn-header-sync-satusehat', function(e) {
            e.preventDefault();
            const visitId = $('.input-visit-id').val();
            if (!visitId) {
                alert('Pilih pasien antrean terlebih dahulu.');
                return;
            }

            const $btn = $(this);
            const originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim ke SATUSEHAT...');

            fetch('<?= base_url('klinik/satusehat-sync') ?>/' + visitId, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                $btn.prop('disabled', false).html(originalHtml);
                if (data.status === 'success') {
                    // Update active visit item data & badge
                    const activeItem = $('.visit-item.active');
                    activeItem.attr('data-satusehat', '1');
                    activeItem.data('satusehat', 1);
                    if (data.encounter && data.encounter.id) {
                        activeItem.attr('data-encounterid', data.encounter.id);
                        activeItem.data('encounterid', data.encounter.id);
                    }
                    if (!activeItem.find('.icon-ss-synced').length) {
                        activeItem.find('.patient-name-text').after(' <i class="fas fa-heart-circle-check text-success ml-1 icon-ss-synced" title="Tersinkron SATUSEHAT" style="font-size:11px;"></i>');
                    }

                    $('#badge-satusehat-synced').show().html(`<i class="fas fa-check-circle mr-1"></i> Terkirim ke SATUSEHAT`);
                    $('#btn-header-sync-satusehat').html('<i class="fas fa-rotate mr-1"></i> Sinkron Ulang').removeClass('btn-info text-white').addClass('btn-outline-info');
                    $('#btn-header-view-satusehat').show();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil Terkirim ke SATUSEHAT!',
                            html: `
                                <div class="text-left text-sm">
                                    <p class="mb-1"><strong>Status:</strong> ${data.message}</p>
                                    <p class="mb-1"><strong>Mode:</strong> <span class="badge badge-teal">${(data.mode || 'sandbox').toUpperCase()}</span></p>
                                    <p class="mb-1"><strong>Encounter ID:</strong> <code>${data.encounter?.id || '-'}</code></p>
                                    <p class="mb-0"><strong>Kepatuhan:</strong> HL7 FHIR R4 (Permenkes 24/2022)</p>
                                </div>
                            `,
                            confirmButtonColor: '#0d9488'
                        });
                    } else if (typeof toastr !== 'undefined') {
                        toastr.success(data.message, 'SATUSEHAT Kemenkes Berhasil');
                    } else {
                        alert(data.message);
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Perhatian SATUSEHAT',
                            text: data.message || 'Gagal memproses pengiriman.',
                            confirmButtonColor: '#eab308'
                        });
                    } else {
                        alert(data.message);
                    }
                }
            })
            .catch(err => {
                $btn.prop('disabled', false).html(originalHtml);
                alert('Gagal menghubungi endpoint SATUSEHAT: ' + err.message);
            });
        });

        // Tampilkan Modal Log Audit HL7 FHIR R4
        $(document).on('click', '#btn-header-view-satusehat', function(e) {
            e.preventDefault();
            const visitId = $('.input-visit-id').val();
            if (!visitId) return;

            $('#modal-satusehat-logs').modal('show');
            $('#modal-ss-logs-container').html('<div class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin fa-2x mb-2 text-teal"></i><br>Memuat riwayat log HL7 FHIR R4...</div>');

            fetch('<?= base_url('klinik/satusehat-logs') ?>/' + visitId)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const visit = data.visit || {};
                    $('#modal-ss-patient-name').text(visit.patient_name || 'Pasien');
                    $('#modal-ss-patient-info').text(`NIK: ${visit.nik || '-'} | No RM: ${visit.no_rm || '-'} | IHS: ${visit.satusehat_ihs_id || 'Belum Terdaftar'}`);
                    $('#modal-ss-encounter-badge').text(`Encounter ID: ${visit.satusehat_encounter_id || '-'}`);

                    const logs = data.logs || [];
                    if (logs.length === 0) {
                        $('#modal-ss-logs-container').html('<div class="alert alert-light border text-center py-3 text-muted">Belum ada riwayat payload FHIR untuk kunjungan ini.</div>');
                        return;
                    }

                    let html = '';
                    logs.forEach((log) => {
                        let reqObj = null;
                        let resObj = null;
                        try { reqObj = JSON.parse(log.request_payload); } catch(e) { reqObj = log.request_payload; }
                        try { resObj = JSON.parse(log.response_payload); } catch(e) { resObj = log.response_payload; }

                        const isOk = log.status === 'success' || (log.http_status >= 200 && log.http_status < 300);
                        const badgeColor = isOk ? 'badge-success' : 'badge-danger';

                        html += `
                            <div class="card border mb-3 shadow-none">
                                <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge ${badgeColor} mr-2 font-weight-bold">HTTP ${log.http_status}</span>
                                        <strong class="text-dark font-weight-bold text-uppercase">${log.resource_type || 'Resource'}</strong>
                                        <small class="text-muted ml-2">${log.created_at || ''}</small>
                                    </div>
                                    <small class="text-secondary font-weight-bold">ID: <code>${log.resource_id || '-'}</code></small>
                                </div>
                                <div class="card-body p-2 bg-light">
                                    <div class="row">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <small class="text-xs font-weight-bold text-dark d-block mb-1">HL7 FHIR R4 Request Payload:</small>
                                            <pre class="bg-white p-2 border rounded text-xs mb-0" style="max-height: 200px; overflow-y:auto;">${JSON.stringify(reqObj, null, 2)}</pre>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-xs font-weight-bold text-dark d-block mb-1">SATUSEHAT Response Gateway:</small>
                                            <pre class="bg-white p-2 border rounded text-xs mb-0" style="max-height: 200px; overflow-y:auto;">${JSON.stringify(resObj, null, 2)}</pre>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    $('#modal-ss-logs-container').html(html);
                }
            })
            .catch(err => {
                $('#modal-ss-logs-container').html(`<div class="alert alert-danger py-2 text-xs"><i class="fas fa-times mr-1"></i> Gagal memuat log: ${err.message}</div>`);
            });
        });

        // Function to update S & O Live Panels in Doctor's SOAP tab in Real-Time
        window.updateLiveSoapPanelsFromTriage = function(tr) {
            if (!tr) return;

            $('#live-s-complaints').text(tr.complaints || '-');
            $('#live-s-anamnesis').text(tr.anamnesis || '-');

            $('#live-o-bp').text(tr.blood_pressure || '-');
            $('#live-o-temp').text(tr.temperature || '-');
            $('#live-o-pulse').text(tr.pulse || '-');
            $('#live-o-resp').text(tr.respiration || '-');
            $('#live-o-spo2').text(tr.spo2 || '-');
            $('#live-o-avpu').text(tr.consciousness || 'Alert');
            $('#live-o-pain').text((tr.pain_scale !== undefined && tr.pain_scale !== null && tr.pain_scale !== '') ? (tr.pain_scale + '/10') : '-');
            $('#live-o-fall').text(tr.fall_risk || 'Tidak Berisiko');

            let bbtbStr = '-';
            let imtStr = '-';
            const w = parseFloat(tr.weight);
            const h = parseFloat(tr.height);

            if (!isNaN(w) && !isNaN(h) && h > 0) {
                bbtbStr = `${tr.weight} kg / ${tr.height} cm`;
                const hM = h / 100;
                const bmi = (w / (hM * hM)).toFixed(1);
                let cat = 'Normal';
                let cls = 'badge-success';
                if (bmi < 18.5) { cat = 'Kurus'; cls = 'badge-warning'; }
                else if (bmi >= 25 && bmi < 30) { cat = 'Overweight'; cls = 'badge-warning'; }
                else if (bmi >= 30) { cat = 'Obesitas'; cls = 'badge-danger'; }
                imtStr = `<span class="badge ${cls} text-xs">${bmi} (${cat})</span>`;
            } else if (!isNaN(w) && w > 0) {
                bbtbStr = `${tr.weight} kg`;
            }

            $('#live-o-bbtb').html(bbtbStr);
            $('#live-o-imt').html(imtStr);

            // Pre-fill Doctor S & O if empty
            if (!$('#doc-subjective').val() && tr.complaints) {
                $('#doc-subjective').val('Keluhan: ' + tr.complaints + (tr.anamnesis ? ' | Catatan: ' + tr.anamnesis : ''));
            }
            if (!$('#doc-objective').val() && (tr.blood_pressure || tr.temperature)) {
                $('#doc-objective').val(`TD: ${tr.blood_pressure || '-'} mmHg, Suhu: ${tr.temperature || '-'} °C, Nadi: ${tr.pulse || '-'} bpm, BB: ${tr.weight || '-'} kg`);
            }
        };

        function resetLiveSoapPanels() {
            $('#live-s-complaints, #live-s-anamnesis').text('-');
            $('#live-o-bp, #live-o-temp, #live-o-pulse, #live-o-resp, #live-o-bbtb, #live-o-imt, #live-o-spo2, #live-o-avpu, #live-o-pain, #live-o-fall').text('-');
        }

        // Form Triage AJAX Submit
        $('#form-triage').on('submit', function(e) {
            e.preventDefault();
            performTriageAutosave();
            $('#tab-btn-soap').trigger('click');
        });

        // Auto-save logic for nurse triage
        let triageAutosaveTimer = null;
        function performTriageAutosave() {
            const visitId = $('.input-visit-id').val();
            if (!visitId) return;

            const tData = {
                blood_pressure: $('#tr-bp').val(),
                weight: $('#tr-weight').val(),
                height: $('#tr-height').val(),
                temperature: $('#tr-temp').val(),
                pulse: $('#tr-pulse').val(),
                respiration: $('#tr-resp').val(),
                spo2: $('#tr-spo2').val(),
                consciousness: $('#tr-consciousness').val(),
                pain_scale: $('#tr-pain').val(),
                fall_risk: $('#tr-fall-risk').val(),
                patient_allergies: $('#tr-allergies').val(),
                complaints: $('#tr-complaints').val(),
                anamnesis: $('#tr-anamnesis').val(),
                nurse_notes: ''
            };

            window.updateLiveSoapPanelsFromTriage(tData);

            const postData = {
                action: 'save_triage',
                is_ajax: '1',
                visit_id: visitId,
                ...tData
            };

            $('#triage-autosave-status').html('<span class="text-teal font-weight-bold text-xs"><i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...</span>');

            $.ajax({
                url: '<?= base_url('klinik/soap') ?>',
                method: 'POST',
                data: postData,
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.status === 'success') {
                        $('#triage-autosave-status').html('<span class="badge badge-success px-2 py-1" style="font-size: 10px;"><i class="fas fa-check-circle mr-1"></i> Tersinkron ke SOAP</span>');
                        triagesData[visitId] = resp.data;
                        window.updateLiveSoapPanelsFromTriage(resp.data);

                        const activeItem = $(`.visit-item[data-id="${visitId}"]`);
                        if (activeItem.length > 0) {
                            activeItem.find('.badge-warning').removeClass('badge-warning text-dark').addClass('badge-success').html('<i class="fas fa-check-circle mr-1"></i> TTV Lengkap');
                            activeItem.attr('data-hastriage', '1');
                        }
                    }
                },
                error: function() {
                    $('#triage-autosave-status').html('<span class="text-danger text-xs"><i class="fas fa-exclamation-triangle mr-1"></i> Gagal menyimpan</span>');
                }
            });
        }

        $('#tr-bp, #tr-weight, #tr-height, #tr-temp, #tr-pulse, #tr-resp, #tr-spo2, #tr-consciousness, #tr-pain, #tr-fall-risk, #tr-allergies, #tr-complaints, #tr-anamnesis').on('input change keyup', function() {
            const immediateData = {
                blood_pressure: $('#tr-bp').val(),
                weight: $('#tr-weight').val(),
                height: $('#tr-height').val(),
                temperature: $('#tr-temp').val(),
                pulse: $('#tr-pulse').val(),
                respiration: $('#tr-resp').val(),
                spo2: $('#tr-spo2').val(),
                consciousness: $('#tr-consciousness').val(),
                pain_scale: $('#tr-pain').val(),
                fall_risk: $('#tr-fall-risk').val(),
                complaints: $('#tr-complaints').val(),
                anamnesis: $('#tr-anamnesis').val()
            };
            window.updateLiveSoapPanelsFromTriage(immediateData);

            clearTimeout(triageAutosaveTimer);
            $('#triage-autosave-status').html('<span class="text-secondary text-xs"><i class="fas fa-pencil-alt mr-1"></i> Mengetik...</span>');
            triageAutosaveTimer = setTimeout(performTriageAutosave, 450);
        });

        // Auto-fill ICD-10 description from Datalist
        $('#input-icd10-code').on('input change', function() {
            const val = $(this).val().trim().toUpperCase();
            const option = $(`#icd10-datalist option[value="${val}"]`);
            if (option.length && option.data('desc')) {
                $('#input-icd10-desc').val(option.data('desc'));
            }
        });

        // Auto-fill ICD-9 description from Datalist
        $('#input-icd9-code').on('input change', function() {
            const val = $(this).val().trim();
            const option = $(`#icd9-datalist option[value="${val}"]`);
            if (option.length && option.data('desc')) {
                $('#input-icd9-desc').val(option.data('desc'));
            }
        });

        // Odontogram JS
        let selectedToothNo = null;
        let currentPatientOdontogram = {};

        function resetToothChartUI() {
            $('.tooth-box').css({'background': '#f8fafc', 'border-color': '#cbd5e1'});
            $('.tooth-icon').css('color', '#94a3b8');
        }

        function paintTooth(toothNo, code) {
            const box = $(`#tooth-box-${toothNo}`);
            const icon = $(`#tooth-icon-${toothNo}`);
            if (!box.length) return;

            let bg = '#f8fafc', border = '#cbd5e1', iconColor = '#94a3b8';
            if (code === 'caries') { bg = '#fee2e2'; border = '#dc2626'; iconColor = '#dc2626'; }
            else if (code === 'filling') { bg = '#dbeafe'; border = '#2563eb'; iconColor = '#2563eb'; }
            else if (code === 'missing') { bg = '#f1f5f9'; border = '#475569'; iconColor = '#475569'; }
            else if (code === 'crown') { bg = '#fef9c3'; border = '#eab308'; iconColor = '#ca8a04'; }
            else if (code === 'radix') { bg = '#f3e8ff'; border = '#9333ea'; iconColor = '#9333ea'; }
            else if (code === 'extract') { bg = '#ffedd5'; border = '#ea580c'; iconColor = '#ea580c'; }

            box.css({'background': bg, 'border-color': border});
            icon.css('color', iconColor);
        }

        $(document).on('click', '.tooth-item', function() {
            selectedToothNo = $(this).data('tooth');
            $('#lbl-selected-tooth').text(selectedToothNo);
            
            const existing = currentPatientOdontogram[selectedToothNo] || { code: 'normal', name: 'Normal / Sehat', notes: '' };
            $('#sel-tooth-condition').val(existing.code || 'normal');
            $('#txt-tooth-notes').val(existing.notes || '');

            $('.tooth-box').removeClass('shadow-sm').css('outline', 'none');
            $(`#tooth-box-${selectedToothNo}`).css('outline', '2px solid #0d9f4f');
            $('#tooth-detail-card').slideDown(150);
        });

        $('#btn-close-tooth-detail').click(function() {
            $('#tooth-detail-card').slideUp(150);
            $('.tooth-box').css('outline', 'none');
        });

        $('#btn-apply-tooth').click(function() {
            if (!selectedToothNo) return;
            const code = $('#sel-tooth-condition').val();
            const name = $('#sel-tooth-condition option:selected').data('name');
            const notes = $('#txt-tooth-notes').val();

            currentPatientOdontogram[selectedToothNo] = {
                tooth: selectedToothNo,
                code: code,
                name: name,
                notes: notes
            };

            paintTooth(selectedToothNo, code);
            $('#tooth-detail-card').slideUp(150);
            $('.tooth-box').css('outline', 'none');
        });

        $('#btn-save-all-odontogram').click(function() {
            const activeItem = $('.visit-item.active');
            if (!activeItem.length) {
                alert('Pilih pasien terlebih dahulu.');
                return;
            }
            const patientId = activeItem.data('patientid');
            const visitId = activeItem.data('id');

            const teethArray = Object.values(currentPatientOdontogram);
            if (teethArray.length === 0) {
                alert('Belum ada data diagnosa gigi yang dipilih.');
                return;
            }

            const btn = $(this);
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

            $.ajax({
                url: '<?= base_url('klinik/save-odontogram') ?>',
                method: 'POST',
                data: {
                    patient_id: patientId,
                    visit_id: visitId,
                    teeth: teethArray,
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                },
                dataType: 'json',
                success: function(resp) {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Odontogram');
                    if (resp && resp.status === 'success') {
                        alert('Odontogram pasien berhasil disimpan.');
                    } else {
                        alert(resp.message || 'Gagal menyimpan odontogram.');
                    }
                },
                error: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Odontogram');
                    alert('Terjadi kesalahan saat menyimpan odontogram.');
                }
            });
        });

        // 1. Core Function to Call Patient to Doctor's Room
        // 1. Core Function to Call Patient to Doctor's Room
        window.callPatientToDoctor = function(visitId, queueNo, patientName, targetName) {
            // Auto-select first queue item if none is currently selected
            if (!visitId || !queueNo) {
                const $targetItem = $('.visit-item.active').length ? $('.visit-item.active') : $('.visit-item:visible').first();
                if ($targetItem.length) {
                    window.selectSoapPatient($targetItem);
                    visitId = $targetItem.data('id');
                    queueNo = $targetItem.data('queue');
                    patientName = $targetItem.data('name');
                    const doctor = $targetItem.data('doctor');
                    const poly = $targetItem.data('poly');
                    const tindakan = $targetItem.data('tindakan');
                    targetName = (tindakan && tindakan !== '-') ? 'Ruang Tindakan ' + tindakan : 'Poliklinik ' + poly;
                    if (doctor && doctor !== '-') targetName += ' (' + doctor + ')';
                }
            }

            if (!visitId || !queueNo) {
                if (typeof toastr !== 'undefined') {
                    toastr.info('Tidak ada antrean pasien yang menunggu saat ini.', 'ℹ Antrean Kosong');
                }
                return;
            }

            const destination = (targetName && targetName !== '-') ? targetName : (currentTargetName || 'Ruang Pemeriksaan Dokter');

            if (window.VCM && typeof window.VCM.triggerServerCall === 'function') {
                window.VCM.triggerServerCall({
                    service_type: 'poliklinik',
                    counter_name: destination,
                    queue_number: queueNo,
                    patient_name: patientName,
                    visit_id: visitId,
                    call_action: 'call',
                    call_priority: 1
                }, function() {
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Nomor antrean <strong>' + queueNo + ' (' + patientName + ')</strong> dipanggil ke ' + destination + '.', '📢 Panggilan Pasien Dokter');
                    }
                });
            }

            $('#tab-btn-soap').trigger('click');
        };

        // 2. Core Function to Start TTV and Call Display
        window.startTtvAndCallDisplay = function(visitId, queueNo, patientName, targetName) {
            // Auto-select first queue item if none is currently selected
            if (!visitId || !queueNo) {
                const $targetItem = $('.visit-item.active').length ? $('.visit-item.active') : $('.visit-item:visible').first();
                if ($targetItem.length) {
                    window.selectSoapPatient($targetItem);
                    visitId = $targetItem.data('id');
                    queueNo = $targetItem.data('queue');
                    patientName = $targetItem.data('name');
                }
            }

            if (!visitId || !queueNo) {
                if (typeof toastr !== 'undefined') {
                    toastr.info('Tidak ada antrean pasien yang menunggu saat ini.', 'ℹ Antrean Kosong');
                }
                return;
            }

            const destination = 'Ruang Pemeriksaan Tanda Vital Perawat';

            if (window.VCM && typeof window.VCM.triggerServerCall === 'function') {
                window.VCM.triggerServerCall({
                    service_type: 'triage',
                    counter_name: destination,
                    queue_number: queueNo,
                    patient_name: patientName,
                    visit_id: visitId,
                    call_action: 'call',
                    call_priority: 1
                }, function() {
                    if (typeof toastr !== 'undefined') {
                        toastr.success('Nomor antrean <strong>' + queueNo + ' (' + patientName + ')</strong> dipanggil ke Ruang TTV.', '📢 Panggilan Pasien Perawat');
                    }
                });
            }

            $('#tab-btn-triage').trigger('click');
        };

        // Click Panggil Dokter from sidebar queue item
        $(document).on('click', '.btn-sidebar-call-voice', function(e) {
            e.stopPropagation();
            const $item = $(this).closest('.visit-item');
            window.selectSoapPatient($item);
            
            const visitId = $item.data('id');
            const queueNo = $item.data('queue');
            const patientName = $item.data('name');
            const targetName = (currentDoctorName && currentDoctorName !== '-') ? (currentTargetName + ' (' + currentDoctorName + ')') : currentTargetName;

            window.callPatientToDoctor(visitId, queueNo, patientName, targetName);
        });

        // Click Mulai TTV from sidebar queue item
        $(document).on('click', '.btn-sidebar-start-ttv', function(e) {
            e.stopPropagation();
            const $item = $(this).closest('.visit-item');
            window.selectSoapPatient($item);
            
            const visitId = $item.data('id');
            const queueNo = $item.data('queue');
            const patientName = $item.data('name');
            const targetName = 'Ruang Pemeriksaan Tanda Vital Perawat';

            window.startTtvAndCallDisplay(visitId, queueNo, patientName, targetName);
        });

        // Header Action Buttons
        $('#btn-header-call-doctor').click(function() {
            let visitId = $('.input-visit-id').val();
            let queueNo = currentQueueNo;
            let patientName = currentPatientName;
            let targetName = (currentDoctorName && currentDoctorName !== '-') ? (currentTargetName + ' (' + currentDoctorName + ')') : currentTargetName;

            if (!visitId || !queueNo) {
                const $targetItem = $('.visit-item.active').length ? $('.visit-item.active') : $('.visit-item:visible').first();
                if ($targetItem.length) {
                    window.selectSoapPatient($targetItem);
                    visitId = $targetItem.data('id');
                    queueNo = $targetItem.data('queue');
                    patientName = $targetItem.data('name');
                    const doctor = $targetItem.data('doctor');
                    const poly = $targetItem.data('poly');
                    const tindakan = $targetItem.data('tindakan');
                    targetName = (tindakan && tindakan !== '-') ? 'Ruang Tindakan ' + tindakan : 'Poliklinik ' + poly;
                    if (doctor && doctor !== '-') targetName += ' (' + doctor + ')';
                }
            }

            window.callPatientToDoctor(visitId, queueNo, patientName, targetName);
        });

        $('#btn-header-call-ttv, #btn-triage-call-voice').click(function() {
            let visitId = $('.input-visit-id').val();
            let queueNo = currentQueueNo;
            let patientName = currentPatientName;

            if (!visitId || !queueNo) {
                const $targetItem = $('.visit-item.active').length ? $('.visit-item.active') : $('.visit-item:visible').first();
                if ($targetItem.length) {
                    window.selectSoapPatient($targetItem);
                    visitId = $targetItem.data('id');
                    queueNo = $targetItem.data('queue');
                    patientName = $targetItem.data('name');
                }
            }

            window.startTtvAndCallDisplay(visitId, queueNo, patientName, 'Ruang Pemeriksaan Tanda Vital Perawat');
        });

        // Click Batalkan Antrean from SOAP sidebar queue item
        $(document).on('click', '.btn-sidebar-cancel-queue', function(e) {
            e.stopPropagation();
            const $btn = $(this);
            const visitId = $btn.data('id');
            const patientName = $btn.data('name');
            const queueNo = $btn.data('queue');

            if (!confirm('Apakah Anda yakin ingin membatalkan antrean pasien ' + patientName + ' (' + queueNo + ')? Data antrean akan dikeluarkan dari daftar periksa.')) {
                return;
            }

            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            const csrfName = $('meta[name="csrf-name"]').attr('content') || '<?= csrf_token() ?>';
            const csrfHash = $('meta[name="csrf-token"]').attr('content') || '<?= csrf_hash() ?>';
            const postData = {
                action: 'delete_queue',
                queue_id: visitId,
                is_ajax: '1'
            };
            postData[csrfName] = csrfHash;

            $.ajax({
                url: '<?= base_url('klinik/antrean') ?>',
                type: 'POST',
                data: postData,
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.status === 'success') {
                        const $item = $btn.closest('.visit-item');
                        const isCurrentActive = ($item.hasClass('active') || $('.input-visit-id').val() == visitId);
                        
                        $item.fadeOut(300, function() {
                            $(this).remove();
                            const remaining = $('#queue-list .visit-item').length;
                            $('#lbl-total-queue').text(remaining + ' Pasien');
                            if (remaining === 0) {
                                $('#queue-list').html(
                                    '<div class="text-center text-muted p-4">' +
                                    '<i class="fas fa-user-clock fa-2x mb-2 text-secondary"></i>' +
                                    '<p class="mb-0 text-sm">Tidak ada antrean konsultasi medis aktif saat ini.</p>' +
                                    '</div>'
                                );
                            }
                        });

                        if (isCurrentActive) {
                            $('#workspace-card').hide();
                            $('#welcome-pane').show();
                            currentQueueNo = '';
                            currentPatientName = '';
                            currentTargetName = '';
                            $('.input-visit-id').val('');
                        }

                        if (typeof toastr !== 'undefined') {
                            toastr.success(resp.message || 'Antrean berhasil dibatalkan.');
                        }
                    } else {
                        alert(resp.message || 'Gagal membatalkan antrean.');
                        $btn.prop('disabled', false).html('<i class="fas fa-times"></i>');
                    }
                },
                error: function(xhr) {
                    const err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan jaringan atau server saat membatalkan antrean.';
                    alert(err);
                    $btn.prop('disabled', false).html('<i class="fas fa-times"></i>');
                }
            });
        });

        // Toggle Queue Action Dropdown Menu
        $(document).on('click', '.btn-queue-action-toggle', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const $menu = $(this).siblings('.dropdown-menu');
            $('.sidebar-queue-scroll .dropdown-menu').not($menu).removeClass('show');
            $menu.toggleClass('show');
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.dropdown').length) {
                $('.sidebar-queue-scroll .dropdown-menu').removeClass('show');
            }
        });

        $(document).on('click', '.sidebar-queue-scroll .dropdown-item', function(e) {
            $(this).closest('.dropdown-menu').removeClass('show');
        });

        // Auto-select pasien aktif pertama saat halaman dibuka jika ada antrean
        setTimeout(function() {
            const $activeOrFirst = $('#queue-list .visit-item[data-id]').first();
            if ($activeOrFirst.length > 0 && !$('.visit-item.active').length) {
                window.selectSoapPatient($activeOrFirst);
            }
        }, 100);

        // Trigger Panggilan Suara Otomatis ke Kasir Pasca Dokter Selesai Simpan SOAP
        <?php 
            $vTrigger = session()->getFlashdata('voice_trigger');
            if (!empty($vTrigger) && is_array($vTrigger)): 
                $qNumber = $vTrigger['queue_number'] ?? 'A-001';
                $pName   = $vTrigger['patient_name'] ?? 'Pasien';
                if (($vTrigger['action'] ?? '') === 'to_cashier'):
        ?>
            setTimeout(function() {
                const qNo = <?= json_encode($qNumber) ?>;
                const pName = <?= json_encode($pName) ?>;

                function executeVoiceCall() {
                    try {
                        if ('speechSynthesis' in window) {
                            if (window.speechSynthesis.paused) {
                                window.speechSynthesis.resume();
                            }
                        }

                        if (window.VCM) {
                            window.VCM.unlockAudio();
                            window.VCM.callToCashier(qNo, pName);
                        } else if (typeof callPatientToCashier === 'function') {
                            callPatientToCashier(qNo, pName);
                        } else if ('speechSynthesis' in window) {
                            const spokenQ = qNo.replace(/-/g, ' ');
                            const speechText = 'Nomor antrean ' + spokenQ + ', atas nama ' + pName + ', pemeriksaan dokter telah selesai. Silakan menuju ke Kasir Pembayaran untuk administrasi. Terima kasih.';
                            const utt = new SpeechSynthesisUtterance(speechText);
                            utt.lang = 'id-ID';
                            utt.rate = 0.85;
                            window.speechSynthesis.speak(utt);
                        }
                    } catch(e) {
                        console.warn('[SOAP Voice] Error triggering cashier call:', e);
                    }
                }

                executeVoiceCall();

                // Visual Toastr Notification with Re-Play Button
                if (typeof toastr !== 'undefined') {
                    toastr.success(
                        '📢 <strong>Pemeriksaan Selesai:</strong> Pasien <strong>' + qNo + ' (' + pName + ')</strong> telah diarahkan ke Kasir Pembayaran.<br><button class="btn btn-xs btn-light mt-1 font-weight-bold" id="btn-replay-soap-finish-voice"><i class="fas fa-volume-high mr-1"></i> Putar Ulang Panggilan</button>',
                        'Pemeriksaan Dokter Selesai',
                        { timeOut: 10000, closeButton: true }
                    );

                    $(document).on('click', '#btn-replay-soap-finish-voice', function(e) {
                        e.preventDefault();
                        executeVoiceCall();
                    });
                }
            }, 300);
        <?php endif; endif; ?>

        // =========================================================================
        // KANVAS TULIS RESEP OBAT RACIK (IPAD PEN / STYLUS / TOUCH / MOUSE)
        // =========================================================================
        (function initRacikCanvas() {
            const canvas = document.getElementById('racik-canvas');
            const wrapper = document.getElementById('racik-pad-wrapper');
            const anchor = document.getElementById('racik-pad-anchor');
            const scrollBox = document.getElementById('racik-paper-scroll-box');
            if (!canvas || !wrapper || !scrollBox) return;
            const ctx = canvas.getContext('2d');
            const $input = $('#racik_image_data');
            const $status = $('#racik-canvas-status');
            const $heightBadge = $('#racik-height-badge');
            const $form = $('#form-soap-doctor');

            const DEFAULT_HEIGHT = 380;
            const GROW_STEP = 240;
            const MAX_HEIGHT = 2800;
            const AUTO_GROW_THRESHOLD = 80;

            let drawing = false;
            let penColor = '#0f172a';
            let penSize = 3;
            let strokes = [];
            let currentStroke = null;
            let bgImage = null;
            let bgDrawMetrics = null;
            let canvasLogicalHeight = DEFAULT_HEIGHT;
            let isFullscreen = false;
            let fingerPanOnly = false;
            let resizingDrag = false;
            let resizeStartY = 0;
            let resizeStartHeight = DEFAULT_HEIGHT;

            function getContentBounds() {
                let maxX = 0;
                let maxY = 0;
                if (bgDrawMetrics) {
                    maxX = Math.max(maxX, bgDrawMetrics.w || 0);
                    maxY = Math.max(maxY, bgDrawMetrics.h || 0);
                }
                strokes.forEach(function(st) {
                    if (!st.points) return;
                    st.points.forEach(function(pt) {
                        if (pt.x > maxX) maxX = pt.x;
                        if (pt.y > maxY) maxY = pt.y;
                    });
                });
                return { maxX: maxX, maxY: maxY };
            }

            function applyCanvasCssDimensions() {
                const containerW = Math.max(scrollBox.clientWidth || 0, 300);
                const bounds = getContentBounds();
                const targetWidth = Math.max(containerW, Math.ceil(bounds.maxX + 40));
                canvas.style.width = (targetWidth > containerW) ? (targetWidth + 'px') : '100%';
                canvas.style.height = canvasLogicalHeight + 'px';
                if ($heightBadge.length) {
                    $heightBadge.text(canvasLogicalHeight + 'px');
                }
            }

            function resizeCanvas() {
                applyCanvasCssDimensions();
                const rect = canvas.getBoundingClientRect();
                if (!rect.width || !rect.height) return;
                let dpr = Math.min(window.devicePixelRatio || 1, 2);
                const maxPixels = 12000000;
                if (rect.width * rect.height * dpr * dpr > maxPixels) {
                    dpr = Math.max(1, Math.sqrt(maxPixels / (rect.width * rect.height)));
                }
                canvas.width = Math.round(rect.width * dpr);
                canvas.height = Math.round(rect.height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                redrawAll();
            }

            function redrawAll() {
                const rect = canvas.getBoundingClientRect();
                const w = rect.width || canvas.width;
                const h = rect.height || canvas.height;
                ctx.clearRect(0, 0, w, h);
                // White-cream paper background so exported PNG is crisp and legible
                ctx.fillStyle = '#fffefb';
                ctx.fillRect(0, 0, w, h);

                // Subtle clinical ruled paper guide lines (helps neat iPad handwriting)
                ctx.save();
                ctx.strokeStyle = 'rgba(13, 148, 136, 0.10)';
                ctx.lineWidth = 1;
                for (let y = 36; y < h; y += 36) {
                    ctx.beginPath();
                    ctx.moveTo(0, y + 0.5);
                    ctx.lineTo(w, y + 0.5);
                    ctx.stroke();
                }
                ctx.strokeStyle = 'rgba(220, 38, 38, 0.14)';
                ctx.beginPath();
                ctx.moveTo(44.5, 0);
                ctx.lineTo(44.5, h);
                ctx.stroke();
                ctx.restore();

                if (bgImage && bgImage.naturalWidth > 0 && bgImage.naturalHeight > 0) {
                    const scale = Math.min(1, w / bgImage.naturalWidth);
                    const dw = bgImage.naturalWidth * scale;
                    const dh = bgImage.naturalHeight * scale;
                    const dx = Math.max(0, (w - dw) / 2);
                    const dy = 0;
                    bgDrawMetrics = { w: dx + dw, h: dy + dh };
                    ctx.drawImage(bgImage, dx, dy, dw, dh);
                } else {
                    bgDrawMetrics = null;
                }

                strokes.forEach(function(st) {
                    if (!st.points || st.points.length === 0) return;
                    ctx.strokeStyle = st.color;
                    ctx.lineWidth = st.size;
                    ctx.lineCap = 'round';
                    ctx.lineJoin = 'round';
                    ctx.beginPath();
                    ctx.moveTo(st.points[0].x, st.points[0].y);
                    for (let i = 1; i < st.points.length; i++) {
                        ctx.lineTo(st.points[i].x, st.points[i].y);
                    }
                    if (st.points.length === 1) {
                        ctx.lineTo(st.points[0].x + 0.1, st.points[0].y + 0.1);
                    }
                    ctx.stroke();
                });
            }

            function syncExport() {
                if (strokes.length === 0 && !bgImage) {
                    $input.val('');
                    $status.removeClass('badge-teal').addClass('badge-secondary').text('Kosong');
                } else {
                    $input.val(canvas.toDataURL('image/png'));
                    $status.removeClass('badge-secondary').addClass('badge-teal').text(bgImage ? ('Revisi (' + strokes.length + ' goresan baru)') : ('Tersimpan (' + strokes.length + ' goresan)'));
                }
            }

            function setFullscreenMode(enable) {
                isFullscreen = Boolean(enable);
                const $btn = $('#btn-racik-toggle-fullscreen');
                if (isFullscreen) {
                    if (wrapper.parentNode !== document.body) {
                        document.body.appendChild(wrapper);
                    }
                    wrapper.classList.add('racik-pad-fullscreen');
                    document.body.classList.add('racik-fullscreen-lock');
                    const minFsHeight = Math.max(DEFAULT_HEIGHT, Math.min(MAX_HEIGHT, window.innerHeight - 190));
                    if (canvasLogicalHeight < minFsHeight) {
                        canvasLogicalHeight = minFsHeight;
                    }
                    $btn.removeClass('btn-outline-teal').addClass('btn-teal').html('<i class="fas fa-compress-alt mr-1"></i> <span>Selesai &amp; Kembali ke SOAP</span>');
                } else {
                    wrapper.classList.remove('racik-pad-fullscreen');
                    document.body.classList.remove('racik-fullscreen-lock');
                    if (anchor && anchor.parentNode) {
                        anchor.parentNode.insertBefore(wrapper, anchor.nextSibling);
                    }
                    const b = getContentBounds();
                    if (b.maxY === 0 && !bgImage) {
                        canvasLogicalHeight = DEFAULT_HEIGHT;
                    } else {
                        canvasLogicalHeight = Math.max(DEFAULT_HEIGHT, Math.min(MAX_HEIGHT, Math.max(canvasLogicalHeight, Math.ceil((b.maxY + 90) / 40) * 40)));
                    }
                    $btn.removeClass('btn-teal').addClass('btn-outline-teal').html('<i class="fas fa-expand-alt mr-1"></i> <span>Perluas Area Tulis</span>');
                }
                setTimeout(resizeCanvas, 30);
            }

            window.resetSoapRacikCanvas = function() {
                if (isFullscreen) setFullscreenMode(false);
                strokes = [];
                bgImage = null;
                bgDrawMetrics = null;
                canvasLogicalHeight = DEFAULT_HEIGHT;
                resizeCanvas();
                syncExport();
            };

            window.loadImageToSoapRacikCanvas = function(imgUrl) {
                if (!imgUrl) return;
                const img = new Image();
                img.onload = function() {
                    const containerW = Math.max(scrollBox.clientWidth || 0, 800);
                    const neededH = Math.round(img.naturalHeight * Math.min(1, containerW / Math.max(1, img.naturalWidth)));
                    canvasLogicalHeight = Math.min(MAX_HEIGHT, Math.max(canvasLogicalHeight, DEFAULT_HEIGHT, neededH + 40));
                    bgImage = img;
                    strokes = [];
                    resizeCanvas();
                    syncExport();
                };
                img.src = imgUrl;
            };

            function getPoint(e) {
                const rect = canvas.getBoundingClientRect();
                return {
                    x: e.clientX - rect.left,
                    y: e.clientY - rect.top
                };
            }

            canvas.addEventListener('pointerdown', function(e) {
                if (fingerPanOnly && e.pointerType === 'touch') return;
                if (e.button !== 0 && e.pointerType === 'mouse') return;
                e.preventDefault();
                canvas.setPointerCapture(e.pointerId);
                drawing = true;
                const pt = getPoint(e);
                currentStroke = { color: penColor, size: penSize, points: [pt] };
                strokes.push(currentStroke);
                redrawAll();
            });

            canvas.addEventListener('pointermove', function(e) {
                if (!drawing || !currentStroke) return;
                e.preventDefault();
                const pt = getPoint(e);
                currentStroke.points.push(pt);
                const pts = currentStroke.points;
                const n = pts.length;
                ctx.strokeStyle = currentStroke.color;
                ctx.lineWidth = currentStroke.size;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.beginPath();
                ctx.moveTo(pts[n - 2].x, pts[n - 2].y);
                ctx.lineTo(pts[n - 1].x, pts[n - 1].y);
                ctx.stroke();
            });

            function finishStroke() {
                if (!drawing) return;
                drawing = false;
                currentStroke = null;
                const bounds = getContentBounds();
                if (bounds.maxY >= (canvasLogicalHeight - AUTO_GROW_THRESHOLD) && canvasLogicalHeight < MAX_HEIGHT) {
                    canvasLogicalHeight = Math.min(MAX_HEIGHT, Math.max(canvasLogicalHeight + GROW_STEP, Math.ceil(bounds.maxY + GROW_STEP)));
                    resizeCanvas();
                }
                syncExport();
            }

            canvas.addEventListener('pointerup', finishStroke);
            canvas.addEventListener('pointercancel', finishStroke);

            $('.racik-color-btn').on('click', function() {
                $('.racik-color-btn').removeClass('active');
                $(this).addClass('active');
                penColor = $(this).data('color') || '#0f172a';
            });

            $('#racik-pen-size').on('change', function() {
                penSize = parseInt($(this).val(), 10) || 3;
            });

            $('#btn-racik-touch-mode').on('click', function() {
                fingerPanOnly = !fingerPanOnly;
                if (fingerPanOnly) {
                    canvas.style.touchAction = 'pan-y';
                    $(this).removeClass('btn-outline-secondary').addClass('btn-outline-info')
                           .html('<i class="fas fa-hand-paper mr-1"></i> <span>Sentuh: Geser Kertas (Pen Tetap Tulis)</span>');
                } else {
                    canvas.style.touchAction = 'none';
                    $(this).removeClass('btn-outline-info').addClass('btn-outline-secondary')
                           .html('<i class="fas fa-pen mr-1"></i> <span>Sentuh: Tulis</span>');
                }
            });

            $('#btn-racik-undo').on('click', function() {
                if (strokes.length > 0) {
                    strokes.pop();
                    redrawAll();
                    syncExport();
                }
            });

            $('#btn-racik-clear').on('click', function() {
                strokes = [];
                bgImage = null;
                bgDrawMetrics = null;
                redrawAll();
                syncExport();
            });

            $('#btn-racik-add-height').on('click', function() {
                if (canvasLogicalHeight >= MAX_HEIGHT) {
                    if (typeof toastr !== 'undefined') toastr.info('Panjang maksimum area tulis (' + MAX_HEIGHT + 'px) telah tercapai.');
                    return;
                }
                canvasLogicalHeight = Math.min(MAX_HEIGHT, canvasLogicalHeight + GROW_STEP);
                resizeCanvas();
                syncExport();
                scrollBox.scrollTop = Math.min(scrollBox.scrollHeight, scrollBox.scrollTop + 160);
            });

            $('#btn-racik-fit-height').on('click', function() {
                const b = getContentBounds();
                const minNeeded = isFullscreen ? Math.max(DEFAULT_HEIGHT, window.innerHeight - 190) : DEFAULT_HEIGHT;
                canvasLogicalHeight = Math.max(minNeeded, Math.min(MAX_HEIGHT, Math.ceil((b.maxY + 90) / 40) * 40));
                resizeCanvas();
                syncExport();
            });

            $('#btn-racik-toggle-fullscreen').on('click', function() {
                if (!isFullscreen) {
                    $('#racik-pad-wrapper').show();
                    $('#btn-toggle-racik-collapse-soap').find('i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                    $('#btn-toggle-racik-collapse-soap').find('span').text('Lipat Kanvas Racik');
                }
                setFullscreenMode(!isFullscreen);
            });

            $(document).on('keydown.racikFullscreen', function(e) {
                if (e.key === 'Escape' && isFullscreen) {
                    setFullscreenMode(false);
                }
            });

            const resizeHandle = document.getElementById('racik-resize-handle');
            if (resizeHandle) {
                resizeHandle.addEventListener('pointerdown', function(e) {
                    e.preventDefault();
                    resizeHandle.setPointerCapture(e.pointerId);
                    resizingDrag = true;
                    resizeStartY = e.clientY;
                    resizeStartHeight = canvasLogicalHeight;
                });
                resizeHandle.addEventListener('pointermove', function(e) {
                    if (!resizingDrag) return;
                    const dy = e.clientY - resizeStartY;
                    const minAllowed = Math.max(DEFAULT_HEIGHT, Math.ceil(getContentBounds().maxY + 60));
                    const nextH = Math.max(minAllowed, Math.min(MAX_HEIGHT, Math.round(resizeStartHeight + dy)));
                    if (nextH !== canvasLogicalHeight) {
                        canvasLogicalHeight = nextH;
                        resizeCanvas();
                    }
                });
                function stopResizeDrag() {
                    if (!resizingDrag) return;
                    resizingDrag = false;
                    syncExport();
                }
                resizeHandle.addEventListener('pointerup', stopResizeDrag);
                resizeHandle.addEventListener('pointercancel', stopResizeDrag);
            }

            $form.on('submit', function() {
                syncExport();
                if (isFullscreen) {
                    setFullscreenMode(false);
                }
            });

            setTimeout(resizeCanvas, 200);
            $(window).on('resize', resizeCanvas);
        })();

        // =========================================================================
        // ORDER LAB & INFORMED CONSENT LANGSUNG DARI SOAP DOKTER (SIMRS KHANZA)
        // =========================================================================
        $('#btn-open-soap-order-lab').on('click', function() {
            const visitId = $('.input-visit-id').val();
            if (!visitId) { alert('Pilih pasien terlebih dahulu.'); return; }
            $('#soap-lab-visit-id').val(visitId);
            $('#soap-lab-patient-label').text($('#lbl-patient').text() + ' (' + $('#lbl-rm').text() + ')');
            $('#soap-lab-notes').val('');
            $('#modalSoapOrderLab').modal('show');
        });

        $('#btn-confirm-soap-order-lab').on('click', function() {
            const visitId = $('#soap-lab-visit-id').val();
            const testId = $('#soap-lab-test-id').val();
            const notes = $('#soap-lab-notes').val();
            if (!testId) { alert('Pilih jenis pemeriksaan laboratorium terlebih dahulu.'); return; }
            const $btn = $(this);
            const orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengirim...');
            $.ajax({
                url: '<?= base_url('klinik/order-lab-ajax') ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                    visit_id: visitId,
                    lab_test_id: testId,
                    notes: notes
                },
                dataType: 'json',
                success: function(res) {
                    if (res && res.csrf_hash) $('input[name="<?= csrf_token() ?>"]').val(res.csrf_hash);
                    if (res && res.status === 'success') {
                        $('#modalSoapOrderLab').modal('hide');
                        if (!window.soapDraftsData[visitId]) window.soapDraftsData[visitId] = {};
                        window.soapDraftsData[visitId].lab_results = res.lab_results || [];
                        renderSoapLabAndConsentStrip(res.lab_results || [], window.soapDraftsData[visitId].consents || []);
                        if (typeof toastr !== 'undefined') toastr.success(res.message);
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal mengirim order lab.');
                    }
                },
                error: function(xhr) {
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menghubungi server.');
                },
                complete: function() { $btn.prop('disabled', false).html(orig); }
            });
        });

        // Toggle follow-up date & referral note based on Tindak Lanjut (disposition)
        $('#doc-disposition').on('change', function() {
            const val = $(this).val();
            $('#doc-follow-up-date').toggle(val === 'Kontrol Ulang');
            $('#doc-referral-note').toggle(val === 'Rujuk' || val === 'Observasi / Rawat Inap');
        });

        // Reusable mini signature pad helper for Informed Consent modal
        function initConsentSigPad(canvasId) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return null;
            const ctx = canvas.getContext('2d');
            let drawing = false;
            let hasInk = false;

            function getPos(e) {
                const rect = canvas.getBoundingClientRect();
                const scaleX = canvas.width / rect.width;
                const scaleY = canvas.height / rect.height;
                const src = e.touches && e.touches.length ? e.touches[0] : e;
                return { x: (src.clientX - rect.left) * scaleX, y: (src.clientY - rect.top) * scaleY };
            }

            function start(e) {
                drawing = true;
                hasInk = true;
                const p = getPos(e);
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                e.preventDefault();
            }
            function move(e) {
                if (!drawing) return;
                const p = getPos(e);
                ctx.lineWidth = 2.2;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.strokeStyle = '#0f172a';
                ctx.lineTo(p.x, p.y);
                ctx.stroke();
                e.preventDefault();
            }
            function end() { drawing = false; }

            canvas.addEventListener('pointerdown', start);
            canvas.addEventListener('pointermove', move);
            window.addEventListener('pointerup', end);
            canvas.addEventListener('touchstart', start, { passive: false });
            canvas.addEventListener('touchmove', move, { passive: false });
            canvas.addEventListener('touchend', end);

            return {
                clear: function() { ctx.clearRect(0, 0, canvas.width, canvas.height); hasInk = false; },
                toDataURL: function() { return hasInk ? canvas.toDataURL('image/png') : ''; }
            };
        }

        const patientSigPad = initConsentSigPad('consent-patient-sig-canvas');
        const doctorSigPad  = initConsentSigPad('consent-doctor-sig-canvas');
        $('#btn-clear-consent-patient-sig').on('click', function() { if (patientSigPad) patientSigPad.clear(); });
        $('#btn-clear-consent-doctor-sig').on('click', function() { if (doctorSigPad) doctorSigPad.clear(); });

        $('#btn-open-soap-consent').on('click', function() {
            const $active = $('.visit-item.active');
            const visitId = $('.input-visit-id').val();
            const patientId = $active.data('patientid') || '';
            if (!visitId || !patientId) { alert('Pilih pasien terlebih dahulu.'); return; }
            $('#consent-visit-id').val(visitId);
            $('#consent-patient-id').val(patientId);
            $('#consent-patient-label').text($('#lbl-patient').text() + ' (' + $('#lbl-rm').text() + ')');
            $('#consent-diagnosis').val($('#doc-assessment').val() || '');
            $('#consent-authorized-name').val($('#lbl-patient').text().trim());
            if (patientSigPad) patientSigPad.clear();
            if (doctorSigPad) doctorSigPad.clear();
            $('#modalSoapConsent').modal('show');
        });

        $('#btn-confirm-soap-consent').on('click', function() {
            const visitId = $('#consent-visit-id').val();
            const procName = $('#consent-procedure-name').val().trim();
            const authName = $('#consent-authorized-name').val().trim();
            if (!procName || !authName) {
                alert('Mohon isi Nama Tindakan Medis dan Nama Penerima Informasi / Pasien.');
                return;
            }
            const $btn = $(this);
            const orig = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
            $.ajax({
                url: '<?= base_url('klinik/save-informed-consent') ?>',
                type: 'POST',
                data: {
                    '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').first().val(),
                    patient_id: $('#consent-patient-id').val(),
                    visit_id: visitId,
                    procedure_name: procName,
                    diagnosis: $('#consent-diagnosis').val(),
                    indication: $('#consent-indication').val(),
                    prognosis: $('#consent-prognosis').val() || 'Baik (Dubia ad Bonam)',
                    risks_complications: $('#consent-risks').val(),
                    consent_type: $('#consent-type').val(),
                    authorized_person_name: authName,
                    authorized_person_relation: $('#consent-relation').val(),
                    authorized_person_signature: patientSigPad ? patientSigPad.toDataURL() : '',
                    doctor_signature: doctorSigPad ? doctorSigPad.toDataURL() : '',
                    witness_name: $('#consent-witness').val(),
                    notes: $('#consent-notes').val()
                },
                dataType: 'json',
                success: function(res) {
                    if (res && res.status === 'success') {
                        $('#modalSoapConsent').modal('hide');
                        if (!window.soapDraftsData[visitId]) window.soapDraftsData[visitId] = {};
                        const cArr = window.soapDraftsData[visitId].consents || [];
                        cArr.unshift({ id: res.id, procedure_name: procName, consent_type: $('#consent-type').val() });
                        window.soapDraftsData[visitId].consents = cArr;
                        renderSoapLabAndConsentStrip(window.soapDraftsData[visitId].lab_results || [], cArr);
                        if (typeof toastr !== 'undefined') toastr.success(res.message);
                    } else {
                        alert((res && res.message) ? res.message : 'Gagal menyimpan Informed Consent.');
                    }
                },
                error: function() { alert('Terjadi kesalahan saat menyimpan Informed Consent.'); },
                complete: function() { $btn.prop('disabled', false).html(orig); }
            });
        });
    });
</script>

<!-- Modal Order Lab dari SOAP Dokter -->
<div class="modal fade" id="modalSoapOrderLab" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header py-2 border-bottom">
                <h6 class="modal-title font-weight-bold mb-0"><i class="fas fa-vials text-teal mr-1"></i> Order Pemeriksaan Laboratorium</h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="soap-lab-visit-id">
                <div class="mb-2 text-xs">Pasien: <strong id="soap-lab-patient-label" class="text-teal">-</strong></div>
                <div class="form-group mb-2">
                    <label class="text-xs font-weight-bold">Jenis Pemeriksaan Lab <span class="text-danger">*</span></label>
                    <select id="soap-lab-test-id" data-native="true" class="form-control form-control-sm no-select2">
                        <option value="">-- Pilih Tes Lab --</option>
                        <?php foreach (($labTests ?? []) as $lt): ?>
                            <option value="<?= $lt->id ?>"><?= esc($lt->name) ?> (<?= esc($lt->category ?? 'Lab') ?> - Rp <?= number_format((float)$lt->price, 0, ',', '.') ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="text-xs font-weight-bold">Catatan Klinis / Indikasi</label>
                    <input type="text" id="soap-lab-notes" class="form-control form-control-sm" placeholder="Contoh: Cek darah rutin / curiga infeksi...">
                </div>
            </div>
            <div class="modal-footer py-2 border-top d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="button" id="btn-confirm-soap-order-lab" class="btn btn-sm btn-teal font-weight-bold"><i class="fas fa-paper-plane mr-1"></i> Kirim Order ke Lab</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edukasi & Persetujuan Tindakan (Informed Consent) -->
<div class="modal fade" id="modalSoapConsent" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header py-2 border-bottom">
                <h6 class="modal-title font-weight-bold mb-0"><i class="fas fa-file-signature text-teal mr-1"></i> Edukasi &amp; Persetujuan Tindakan Medis (Informed Consent)</h6>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="consent-visit-id">
                <input type="hidden" id="consent-patient-id">
                <div class="mb-2 text-xs">Pasien: <strong id="consent-patient-label" class="text-teal">-</strong></div>
                <div class="form-row">
                    <div class="col-md-6 form-group mb-2">
                        <label class="text-xs font-weight-bold">Nama Tindakan Medis <span class="text-danger">*</span></label>
                        <input type="text" id="consent-procedure-name" class="form-control form-control-sm" placeholder="Contoh: Pemasangan Infus / Hecting / Ekstraksi Gigi">
                    </div>
                    <div class="col-md-6 form-group mb-2">
                        <label class="text-xs font-weight-bold">Diagnosa / Indikasi</label>
                        <input type="text" id="consent-diagnosis" class="form-control form-control-sm" placeholder="Diagnosa kerja...">
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="text-xs font-weight-bold">Keputusan Pasien / Keluarga</label>
                        <select id="consent-type" data-native="true" class="form-control form-control-sm no-select2">
                            <option value="agree">SETUJU Dilakukan Tindakan</option>
                            <option value="refuse">MENOLAK Tindakan</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="text-xs font-weight-bold">Penerima Informasi / Penyetuju <span class="text-danger">*</span></label>
                        <input type="text" id="consent-authorized-name" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="text-xs font-weight-bold">Hubungan dengan Pasien</label>
                        <select id="consent-relation" data-native="true" class="form-control form-control-sm no-select2">
                            <option value="Diri Sendiri">Diri Sendiri</option>
                            <option value="Suami / Istri">Suami / Istri</option>
                            <option value="Orang Tua / Anak">Orang Tua / Anak</option>
                            <option value="Wali / Keluarga">Wali / Keluarga</option>
                        </select>
                    </div>
                </div>
                <div class="form-row mb-2">
                    <div class="col-md-6 form-group mb-2">
                        <label class="text-xs font-weight-bold">Indikasi Tindakan</label>
                        <input type="text" id="consent-indication" class="form-control form-control-sm" placeholder="Dasar medis dilakukannya tindakan...">
                    </div>
                    <div class="col-md-6 form-group mb-2">
                        <label class="text-xs font-weight-bold">Prognosis</label>
                        <input type="text" id="consent-prognosis" class="form-control form-control-sm" value="Baik (Dubia ad Bonam)">
                    </div>
                </div>
                <div class="form-row mb-2">
                    <div class="col-md-6 form-group mb-0">
                        <label class="text-xs font-weight-bold">Risiko / Komplikasi yang Dijelaskan</label>
                        <input type="text" id="consent-risks" class="form-control form-control-sm" placeholder="Perdarahan ringan, nyeri lokal, reaksi alergi...">
                    </div>
                    <div class="col-md-3 form-group mb-0">
                        <label class="text-xs font-weight-bold">Saksi (Perawat / Keluarga)</label>
                        <input type="text" id="consent-witness" class="form-control form-control-sm" placeholder="Nama saksi">
                    </div>
                    <div class="col-md-3 form-group mb-0">
                        <label class="text-xs font-weight-bold">Catatan Tambahan</label>
                        <input type="text" id="consent-notes" class="form-control form-control-sm" placeholder="Opsional">
                    </div>
                </div>
                <div class="form-row pt-2 border-top">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="text-xs font-weight-bold mb-0"><i class="fas fa-signature text-teal mr-1"></i> Tanda Tangan Pasien / Keluarga</label>
                            <button type="button" id="btn-clear-consent-patient-sig" class="btn btn-xs btn-outline-secondary py-0 px-2">Hapus</button>
                        </div>
                        <canvas id="consent-patient-sig-canvas" width="380" height="110" style="width:100%; height:110px; background:#fffefb; border:1px dashed rgba(13,148,136,0.55); border-radius:8px; touch-action:none; cursor:crosshair;"></canvas>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="text-xs font-weight-bold mb-0"><i class="fas fa-user-doctor text-teal mr-1"></i> Tanda Tangan Dokter / PPA</label>
                            <button type="button" id="btn-clear-consent-doctor-sig" class="btn btn-xs btn-outline-secondary py-0 px-2">Hapus</button>
                        </div>
                        <canvas id="consent-doctor-sig-canvas" width="380" height="110" style="width:100%; height:110px; background:#fffefb; border:1px dashed rgba(13,148,136,0.55); border-radius:8px; touch-action:none; cursor:crosshair;"></canvas>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 border-top d-flex justify-content-between">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="button" id="btn-confirm-soap-consent" class="btn btn-sm btn-teal font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan &amp; Catat Persetujuan</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
