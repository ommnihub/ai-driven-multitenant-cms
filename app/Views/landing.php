<!DOCTYPE html>
<html lang="en" data-theme="dark" data-accent="blue">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="OMMNIHUB workspace dashboard">
    <title>OMMNIHUB — Dashboard</title>
    <style>
        :root {
            color-scheme: dark;
            --page: #090d16;
            --topbar: #0b1120;
            --sidebar: #0c1322;
            --surface: #111a2b;
            --surface-raised: #172235;
            --surface-soft: #0e1727;
            --line: #233047;
            --text: #eef3fc;
            --muted: #98a7bd;
            --subtle: #71819b;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --accent-soft: rgba(59, 130, 246, .14);
            --accent-ring: rgba(59, 130, 246, .35);
            --green: #34d399;
            --amber: #fbbf24;
            --rose: #fb7185;
            --radius: 16px;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--page);
            color: var(--text);
        }
        html[data-theme="light"] {
            color-scheme: light;
            --page: #f3f6fb;
            --topbar: #fff;
            --sidebar: #fff;
            --surface: #fff;
            --surface-raised: #f7f9fc;
            --surface-soft: #f1f5fa;
            --line: #dce3ed;
            --text: #172033;
            --muted: #64748b;
            --subtle: #8290a5;
        }
        html[data-accent="indigo"] {
            --accent: #6366f1; --accent-hover: #4f46e5; --accent-soft: rgba(99, 102, 241, .14); --accent-ring: rgba(99, 102, 241, .35);
        }
        html[data-accent="emerald"] {
            --accent: #10b981; --accent-hover: #059669; --accent-soft: rgba(16, 185, 129, .14); --accent-ring: rgba(16, 185, 129, .35);
        }
        html[data-accent="rose"] {
            --accent: #f43f5e; --accent-hover: #e11d48; --accent-soft: rgba(244, 63, 94, .14); --accent-ring: rgba(244, 63, 94, .35);
        }
        html[data-accent="amber"] {
            --accent: #f59e0b; --accent-hover: #d97706; --accent-soft: rgba(245, 158, 11, .14); --accent-ring: rgba(245, 158, 11, .35);
        }
        * { box-sizing: border-box; }
        body { min-width: 340px; min-height: 100vh; margin: 0; background: var(--page); color: var(--text); font-size: 14px; }
        button, input, textarea { font: inherit; }
        button { color: inherit; }
        button:focus-visible, input:focus-visible, textarea:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .icon { width: 18px; height: 18px; flex: 0 0 auto; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .topbar {
            position: sticky; top: 0; z-index: 20; height: 54px; display: flex; align-items: center;
            justify-content: space-between; gap: 12px; padding: 0 20px; background: var(--topbar);
            border-bottom: 1px solid var(--line);
        }
        .top-left, .top-right, .top-actions, .brand, .user-button, .top-icon { display: flex; align-items: center; }
        .top-left { gap: 12px; min-width: 0; }
        .brand { padding: 0; border: 0; background: none; cursor: pointer; font-weight: 850; font-size: 25px; letter-spacing: -.06em; }
        .brand span:last-child { color: var(--accent); }
        .top-actions { gap: 1px; }
        .top-icon, .icon-button {
            width: 36px; height: 36px; justify-content: center; border: 0; border-radius: 10px;
            background: transparent; color: var(--muted); cursor: pointer; position: relative;
        }
        .top-icon:hover, .icon-button:hover { background: var(--surface-raised); color: var(--text); }
        .indicator { position: absolute; top: 7px; right: 7px; width: 7px; height: 7px; border: 1.5px solid var(--topbar); border-radius: 50%; background: var(--accent); }
        .top-right { gap: 8px; }
        .top-right .utility-icon { width: 40px; height: 40px; }
        .top-right .utility-icon .icon { width: 21px; height: 21px; }
        .top-right .settings-icon .icon { width: 24px; height: 24px; }
        .user-button { min-height: 42px; gap: 10px; padding: 3px 9px; border: 1px solid transparent; border-radius: 12px; background: transparent; text-align: left; cursor: pointer; }
        .user-button:hover { border-color: var(--line); background: var(--surface-raised); }
        .user-meta { display: flex; flex-direction: column; gap: 3px; line-height: 1.15; }
        .user-name { color: var(--text); font-size: 12px; font-weight: 700; }
        .user-plan { color: var(--accent); font-size: 10px; font-weight: 700; }
        .user-chevron { width: 14px; height: 14px; color: var(--subtle); }
        .avatar {
            display: grid; width: 36px; height: 36px; place-items: center; flex: 0 0 auto;
            border: 2px solid var(--line); border-radius: 50%; background: linear-gradient(135deg, #263d61, #566f97);
            color: #fff; font-size: 11px; font-weight: 800;
        }
        .shell { min-height: calc(100vh - 54px); display: flex; }
        .sidebar {
            width: 204px; flex: 0 0 204px; display: flex; flex-direction: column; justify-content: space-between;
            padding: 14px 10px; background: var(--sidebar); border-right: 1px solid var(--line);
        }
        .nav-list { display: grid; gap: 4px; }
        .nav-button, .side-bottom button {
            display: flex; width: 100%; min-height: 39px; align-items: center; gap: 11px;
            padding: 0 11px; border: 0; border-radius: 11px; background: transparent; color: var(--muted);
            text-align: left; cursor: pointer; font-size: 12px; font-weight: 550;
        }
        .nav-button:hover, .side-bottom button:hover { background: var(--surface-raised); color: var(--text); }
        .nav-button.active { background: var(--accent-soft); color: var(--accent); font-weight: 700; }
        .nav-button .icon, .side-bottom .icon { width: 17px; height: 17px; }
        .nav-label { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .side-divider { height: 1px; margin: 12px 5px; background: var(--line); }
        .upgrade {
            display: flex; width: calc(100% - 8px); align-items: center; justify-content: center; gap: 7px;
            margin: 10px 4px; padding: 10px 8px; border: 1px solid var(--accent-ring); border-radius: 11px;
            background: var(--accent-soft); color: var(--accent); cursor: pointer; font-size: 11px; font-weight: 700;
        }
        .side-bottom { display: grid; gap: 3px; }
        .content { width: 100%; min-width: 0; padding: 22px clamp(14px, 2.2vw, 32px) 34px; overflow: hidden; }
        .content-inner { width: min(100%, 1440px); margin: 0 auto; }
        .page-heading { display: flex; min-height: 42px; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
        h1 { margin: 0; font-size: 23px; letter-spacing: -.045em; }
        .heading-actions { display: flex; align-items: center; gap: 8px; }
        .pinned-mini { display: flex; align-items: center; gap: 4px; padding: 4px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface); }
        .mini-app {
            display: grid; width: 30px; height: 30px; place-items: center; border: 0; border-radius: 8px;
            color: white; cursor: pointer; transition: transform .15s ease;
        }
        .mini-app:hover { transform: translateY(-2px); }
        .mini-app .icon { width: 15px; height: 15px; }
        .app-writer { background: #7c3aed; } .app-seo { background: #059669; } .app-media { background: #c026d3; }
        .app-flow { background: #d97706; } .app-analytics { background: #e11d48; }
        .apphub-icon { display: grid; width: 38px; height: 38px; grid-template-columns: repeat(2, 7px); place-content: center; gap: 3px; border: 1px solid var(--accent-ring); border-radius: 11px; background: var(--accent-soft); cursor: pointer; }
        .apphub-icon i { width: 7px; height: 7px; border-radius: 2px; background: var(--accent); }
        .apphub-icon i:nth-child(2) { background: #10b981; } .apphub-icon i:nth-child(3) { background: #f59e0b; } .apphub-icon i:nth-child(4) { background: #f43f5e; }
        .action-row { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .action-row > .btn-primary { min-height: 40px; }
        .action-row > .btn-primary .icon { width: 24px; height: 24px; }
        .btn, .square-btn {
            display: inline-flex; min-height: 38px; align-items: center; justify-content: center; gap: 8px;
            padding: 0 13px; border: 1px solid var(--line); border-radius: 11px; background: var(--surface);
            color: var(--text); cursor: pointer; font-size: 12px; font-weight: 650; white-space: nowrap;
        }
        .square-btn { width: 38px; padding: 0; }
        .btn:hover, .square-btn:hover { background: var(--surface-raised); }
        .btn-primary { border-color: var(--accent); background: var(--accent); color: #fff; }
        .btn-primary:hover { border-color: var(--accent-hover); background: var(--accent-hover); }
        .search-wrap { position: relative; flex: 1; min-width: 80px; }
        .search-wrap > .icon { position: absolute; top: 50%; left: 13px; width: 16px; height: 16px; transform: translateY(-50%); color: var(--subtle); pointer-events: none; }
        .search-input { width: 100%; height: 38px; padding: 0 42px; border: 1px solid var(--line); border-radius: 11px; background: var(--surface); color: var(--text); font-size: 12px; }
        .search-input::placeholder { color: var(--subtle); }
        .mic-button { position: absolute; top: 3px; right: 4px; width: 32px; height: 32px; border: 0; border-radius: 9px; background: transparent; color: var(--muted); cursor: pointer; }
        .mic-button:hover { background: var(--surface-raised); color: var(--accent); }
        .dashboard-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 14px; }
        .card { min-width: 0; padding: 16px; border: 1px solid var(--line); border-radius: var(--radius); background: var(--surface); box-shadow: 0 5px 18px rgba(0, 0, 0, .06); }
        .span-3 { grid-column: span 3; } .span-4 { grid-column: span 4; } .span-5 { grid-column: span 5; }
        .span-8 { grid-column: span 8; } .span-12 { grid-column: span 12; }
        .card-title-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
        .card-title { display: flex; align-items: center; gap: 8px; margin: 0; font-size: 13px; font-weight: 750; }
        .card-title .icon { color: var(--accent); width: 17px; height: 17px; }
        .muted { color: var(--muted); } .subtle { color: var(--subtle); }
        .tiny { font-size: 10px; } .small { font-size: 11px; }
        .profile-card { display: flex; min-height: 151px; flex-direction: column; justify-content: space-between; }
        .profile-info { display: flex; align-items: center; gap: 13px; min-width: 0; }
        .avatar-large { width: 54px; height: 54px; border-color: var(--line); font-size: 15px; }
        .profile-name { overflow: hidden; margin: 0 0 4px; font-size: 15px; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
        .plan-pill { display: inline-flex; align-items: center; gap: 5px; margin-top: 7px; padding: 4px 8px; border-radius: 99px; background: var(--accent-soft); color: var(--accent); font-size: 10px; font-weight: 750; }
        .profile-actions { display: flex; gap: 8px; padding-top: 12px; border-top: 1px solid var(--line); }
        .profile-actions .btn { flex: 1; min-height: 33px; padding: 0 8px; border: 0; background: var(--surface-raised); font-size: 11px; }
        .tabs { display: flex; gap: 2px; padding: 3px; border-radius: 9px; background: var(--surface-soft); }
        .tab { padding: 6px 9px; border: 0; border-radius: 7px; background: transparent; color: var(--muted); cursor: pointer; font-size: 10px; font-weight: 700; }
        .tab.active { background: var(--surface); color: var(--accent); box-shadow: 0 1px 4px rgba(0,0,0,.12); }
        .activity-list { display: grid; gap: 5px; }
        .activity-item { display: flex; align-items: flex-start; gap: 9px; padding: 8px 5px; border-radius: 9px; }
        .activity-item:hover { background: var(--surface-raised); }
        .initials { display: grid; width: 31px; height: 31px; flex: 0 0 auto; place-items: center; border-radius: 50%; background: #4f46e5; color: white; font-size: 9px; font-weight: 800; }
        .initials.green { background: #059669; } .initials.rose { background: #e11d48; } .initials.amber { background: #d97706; }
        .activity-copy { min-width: 0; flex: 1; }
        .activity-meta { display: flex; justify-content: space-between; gap: 8px; font-size: 11px; font-weight: 700; }
        .activity-meta span:first-child, .activity-message { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .activity-message { margin: 4px 0 0; color: var(--muted); font-size: 10px; }
        .calendar-top { display: flex; align-items: center; justify-content: space-between; margin: 0 0 10px; }
        .calendar-month { display: flex; align-items: center; gap: 7px; margin: 0; font-size: 13px; font-weight: 750; }
        .calendar-arrows { display: flex; gap: 2px; }
        .calendar-arrows button { display: grid; width: 24px; height: 24px; place-items: center; border: 0; border-radius: 6px; background: transparent; color: var(--muted); cursor: pointer; }
        .calendar-arrows button:hover { background: var(--surface-raised); color: var(--text); }
        .calendar-days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; text-align: center; }
        .weekday { padding: 4px 0; color: var(--subtle); font-size: 9px; font-weight: 800; }
        .day { position: relative; display: grid; width: 28px; height: 28px; place-items: center; justify-self: center; border: 0; border-radius: 8px; background: transparent; color: var(--muted); cursor: pointer; font-size: 10px; }
        .day:hover { background: var(--surface-raised); }
        .day.today { background: var(--accent); color: #fff; font-weight: 800; }
        .day.event::after { position: absolute; bottom: 3px; width: 3px; height: 3px; border-radius: 50%; background: var(--accent); content: ""; }
        .day.today::after { background: white; }
        .storage-layout { display: flex; min-height: 151px; align-items: center; justify-content: space-between; gap: 10px; }
        .storage-numbers { display: grid; gap: 9px; margin: 14px 0; }
        .storage-line { display: flex; align-items: center; gap: 7px; font-size: 11px; }
        .dot { width: 9px; height: 9px; border-radius: 50%; background: var(--accent); }
        .dot.gray { background: #53627a; }
        .donut { position: relative; width: 112px; height: 112px; flex: 0 0 auto; }
        .donut svg { width: 100%; height: 100%; transform: rotate(-90deg); }
        .donut circle { fill: none; stroke-width: 10; }
        .donut .track { stroke: var(--line); }
        .donut .value { stroke: var(--accent); stroke-linecap: round; stroke-dasharray: 251.3; stroke-dashoffset: 80.4; }
        .donut-label { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .donut-label strong { font-size: 19px; } .donut-label span { margin-top: 3px; color: var(--subtle); font-size: 9px; }
        .text-link { padding: 0; border: 0; background: transparent; color: var(--accent); cursor: pointer; font-size: 10px; font-weight: 750; }
        .text-link:hover { text-decoration: underline; }
        .ticket-list, .contact-list { display: grid; gap: 7px; }
        .ticket, .contact { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface-soft); }
        .ticket-name { overflow: hidden; font-size: 10px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .ticket-id { margin-top: 4px; color: var(--subtle); font-family: ui-monospace, monospace; font-size: 9px; }
        .status-pill { flex: 0 0 auto; padding: 4px 7px; border-radius: 99px; background: rgba(251,191,36,.14); color: var(--amber); font-size: 9px; font-weight: 750; }
        .status-pill.blue { background: var(--accent-soft); color: var(--accent); }
        .status-pill.green { background: rgba(52,211,153,.14); color: var(--green); }
        .contact { justify-content: flex-start; border-color: transparent; background: transparent; padding: 5px; }
        .contact .initials { width: 30px; height: 30px; }
        .contact-info { min-width: 0; flex: 1; }
        .contact-name { font-size: 10px; font-weight: 750; }
        .contact-role { overflow: hidden; margin-top: 3px; color: var(--muted); font-size: 9px; text-overflow: ellipsis; white-space: nowrap; }
        .seo-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field { display: grid; gap: 5px; color: var(--muted); font-size: 10px; font-weight: 700; }
        .field input, .field textarea { width: 100%; padding: 9px 10px; border: 1px solid var(--line); border-radius: 9px; background: var(--surface-soft); color: var(--text); font-size: 10px; font-weight: 450; }
        .field textarea { min-height: 56px; resize: vertical; }
        .field input:focus, .field textarea:focus { border-color: var(--accent); outline: 2px solid var(--accent-ring); }
        .field-count { justify-self: end; color: var(--subtle); font-size: 9px; font-weight: 500; }
        .lower-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-top: 14px; }
        .apps-card { border: 1px dashed var(--line); background: color-mix(in srgb, var(--surface) 65%, transparent); }
        .apps-grid { display: grid; grid-template-columns: repeat(5, minmax(80px, 1fr)); gap: 9px; }
        .app-tile { display: grid; justify-items: center; gap: 8px; padding: 12px 5px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface-soft); cursor: pointer; }
        .app-tile:hover { border-color: var(--accent); transform: translateY(-2px); }
        .app-icon { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 10px; color: #fff; }
        .app-icon .icon { width: 19px; height: 19px; }
        .app-tile span:last-child { max-width: 100%; overflow: hidden; font-size: 9px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .market-card { display: flex; align-items: center; justify-content: space-between; gap: 10px; border: 1px dashed var(--line); background: color-mix(in srgb, var(--surface) 65%, transparent); cursor: pointer; }
        .market-card:hover { border-color: var(--accent); }
        .market-brand { display: flex; align-items: center; gap: 10px; }
        .market-grid-icon { display: grid; width: 42px; height: 42px; flex: 0 0 auto; grid-template-columns: repeat(2, 8px); place-content: center; gap: 3px; border: 1px solid var(--accent-ring); border-radius: 12px; background: var(--accent-soft); }
        .market-grid-icon i { width: 8px; height: 8px; border-radius: 2px; background: var(--accent); }
        .market-grid-icon i:nth-child(2) { background: #10b981; } .market-grid-icon i:nth-child(3) { background: #f59e0b; } .market-grid-icon i:nth-child(4) { background: #f43f5e; }
        .market-title { margin: 0; font-size: 12px; font-weight: 850; }
        .market-copy { margin: 4px 0 0; color: var(--muted); font-size: 9px; line-height: 1.5; }
        .dropdown-wrap { position: relative; }
        .dropdown {
            position: absolute; top: calc(100% + 8px); right: 0; z-index: 30; width: 230px; padding: 7px;
            border: 1px solid var(--line); border-radius: 14px; background: var(--surface); box-shadow: 0 18px 45px rgba(0,0,0,.3);
        }
        .dropdown[hidden] { display: none; }
        .dropdown-heading { padding: 8px 9px; border-bottom: 1px solid var(--line); color: var(--muted); font-size: 10px; font-weight: 750; }
        .dropdown-item { display: flex; width: 100%; align-items: center; gap: 9px; padding: 9px; border: 0; border-radius: 8px; background: transparent; color: var(--text); text-align: left; cursor: pointer; font-size: 11px; }
        .dropdown-item:hover { background: var(--surface-raised); }
        .dropdown-item .icon { width: 15px; height: 15px; color: var(--muted); }
        .palette-row { display: flex; gap: 8px; padding: 8px 9px; }
        .swatch { width: 19px; height: 19px; border: 2px solid var(--surface); border-radius: 50%; cursor: pointer; box-shadow: 0 0 0 1px var(--line); }
        .swatch[aria-pressed="true"] { box-shadow: 0 0 0 2px var(--text); }
        .swatch[data-accent="blue"] { background: #3b82f6; } .swatch[data-accent="indigo"] { background: #6366f1; }
        .swatch[data-accent="emerald"] { background: #10b981; } .swatch[data-accent="rose"] { background: #f43f5e; } .swatch[data-accent="amber"] { background: #f59e0b; }
        .modal-backdrop { position: fixed; inset: 0; z-index: 50; display: grid; place-items: center; padding: 18px; background: rgba(2,6,23,.68); backdrop-filter: blur(4px); }
        .modal-backdrop[hidden] { display: none; }
        .modal { width: min(100%, 440px); padding: 20px; border: 1px solid var(--line); border-radius: 16px; background: var(--surface); box-shadow: 0 25px 70px rgba(0,0,0,.4); }
        .modal-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .modal-head h2 { margin: 0; font-size: 16px; }
        .modal .field { margin-bottom: 12px; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
        .toast-stack { position: fixed; right: 18px; bottom: 18px; z-index: 60; display: grid; gap: 8px; pointer-events: none; }
        .toast { padding: 11px 14px; border: 1px solid var(--line); border-radius: 11px; background: var(--surface-raised); color: var(--text); box-shadow: 0 12px 35px rgba(0,0,0,.24); font-size: 11px; animation: toast-in .18s ease-out; }
        @keyframes toast-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .filtered-out { display: none !important; }
        .spin { animation: spin .7s ease; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @media (max-width: 1100px) {
            .sidebar { width: 62px; flex-basis: 62px; padding-right: 7px; padding-left: 7px; }
            .nav-button, .side-bottom button { justify-content: center; padding: 0; }
            .nav-label, .upgrade span, .side-bottom button span { display: none; }
            .upgrade { width: 40px; height: 40px; margin: 10px auto; padding: 0; }
            .span-3, .span-4 { grid-column: span 6; }
            .span-5 { grid-column: span 6; }
            .span-8 { grid-column: span 12; }
            .lower-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 650px) {
            .topbar { height: 50px; padding: 0 10px; }
            .top-left { gap: 7px; } .brand { font-size: 20px; } .top-actions { gap: 0; }
            .top-icon { width: 31px; height: 34px; }
            .user-meta, .top-right > .top-icon { display: none; }
            .shell { min-height: calc(100vh - 50px); }
            .sidebar { width: 52px; flex-basis: 52px; padding: 10px 5px; }
            .nav-button, .side-bottom button { min-height: 38px; }
            .content { padding: 16px 11px 24px; }
            .page-heading { align-items: flex-start; }
            h1 { padding-top: 7px; font-size: 20px; }
            .heading-actions { gap: 5px; }
            .pinned-mini { gap: 2px; padding: 3px; }
            .mini-app { width: 25px; height: 27px; }
            .apphub-icon { width: 33px; height: 33px; }
            .square-btn, .btn { min-height: 36px; }
            .action-row { gap: 6px; }
            .btn-primary { padding: 0 9px; }
            .btn-primary .btn-label { display: none; }
            .span-3, .span-4, .span-5, .span-8, .span-12 { grid-column: span 12; }
            .card { padding: 13px; }
            .seo-fields { grid-template-columns: 1fr; }
            .apps-grid { grid-template-columns: repeat(3, minmax(72px, 1fr)); }
        }
        @media (max-width: 390px) {
            .pinned-mini .mini-app:nth-child(n+4) { display: none; }
            .top-actions .top-icon:first-child { display: none; }
            .search-input { font-size: 10px; padding-right: 36px; }
        }
    </style>
</head>
<body>
<svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m4 7 8 6 8-6"></path></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></symbol>
    <symbol id="i-help" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M9.5 9a2.6 2.6 0 1 1 4.5 1.8c-1.2 1.1-2 1.4-2 3"></path><path d="M12 17h.01"></path></symbol>
    <symbol id="i-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="m19.4 15 .1.1 1.1.9-1.5 2.6-1.4-.5a7.9 7.9 0 0 1-1.5.9l-.2 1.5h-3l-.3-1.5a7.9 7.9 0 0 1-1.5-.9l-1.4.5-1.5-2.6 1.2-.9a7 7 0 0 1 0-1.8l-1.2-.9 1.5-2.6 1.4.5a7.9 7.9 0 0 1 1.5-.9l.3-1.5h3l.2 1.5a7.9 7.9 0 0 1 1.5.9l1.4-.5 1.5 2.6-1.2.9a7 7 0 0 1 0 1.7Z"></path></symbol>
    <symbol id="i-dashboard" viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"></rect><rect x="14" y="3" width="7" height="5" rx="1.5"></rect><rect x="14" y="11" width="7" height="10" rx="1.5"></rect><rect x="3" y="14" width="8" height="7" rx="1.5"></rect></symbol>
    <symbol id="i-bot" viewBox="0 0 24 24"><rect x="4" y="8" width="16" height="12" rx="3"></rect><path d="M12 4v4M2 13h2m16 0h2M9 13v2m6-2v2M8 20v2m8-2v2"></path><circle cx="12" cy="4" r="1"></circle></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path></symbol>
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 20v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path><circle cx="9.5" cy="7" r="4"></circle><path d="M20 20v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"></path></symbol>
    <symbol id="i-drive" viewBox="0 0 24 24"><path d="m3 8 2-4h14l2 4v11H3z"></path><path d="M3 11h18M7 16h.01M11 16h.01"></path></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></symbol>
    <symbol id="i-refresh" viewBox="0 0 24 24"><path d="M20 7v5h-5"></path><path d="M4 17v-5h5"></path><path d="M5.6 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.4-3"></path></symbol>
    <symbol id="i-mic" viewBox="0 0 24 24"><rect x="9" y="2" width="6" height="12" rx="3"></rect><path d="M5 10v2a7 7 0 0 0 14 0v-2M12 19v3m-4 0h8"></path></symbol>
    <symbol id="i-more" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="19" r="1"></circle></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"></path></symbol>
    <symbol id="i-crown" viewBox="0 0 24 24"><path d="m2 7 5 4 5-7 5 7 5-4-2 12H4zM5 22h14"></path></symbol>
    <symbol id="i-pen" viewBox="0 0 24 24"><path d="m15 5 4 4M3 21l3.5-.7L20 6.8 17.2 4 3.7 17.5z"></path></symbol>
    <symbol id="i-trend" viewBox="0 0 24 24"><path d="m3 17 6-6 4 4 8-9M15 6h6v6"></path></symbol>
    <symbol id="i-image" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><path d="m21 15-5-5L5 21"></path></symbol>
    <symbol id="i-flow" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect><path d="M7 10v4a2 2 0 0 0 2 2h5"></path></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18M8 17v-4m5 4V7m5 10v-7"></path></symbol>
    <symbol id="i-support" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><circle cx="12" cy="12" r="3"></circle><path d="m4 4 5 5m6 6 5 5m0-16-5 5m-6 6-5 5"></path></symbol>
</svg>

<header class="topbar">
    <div class="top-left">
        <button class="brand" type="button" aria-label="OMMNIHUB dashboard"><span>OMMNI</span><span>HUB</span></button>
        <nav class="top-actions" aria-label="Quick actions">
            <button class="top-icon" type="button" title="Search" data-focus-search><svg class="icon"><use href="#i-search"></use></svg></button>
            <button class="top-icon" type="button" title="Messenger" data-toast="Messenger preview"><svg class="icon"><use href="#i-mail"></use></svg><i class="indicator"></i></button>
            <button class="top-icon" type="button" title="Notifications" data-toast="You’re all caught up"><svg class="icon"><use href="#i-bell"></use></svg><i class="indicator"></i></button>
        </nav>
    </div>
    <div class="top-right">
        <button class="top-icon utility-icon" type="button" title="Help" data-toast="Help center preview"><svg class="icon"><use href="#i-help"></use></svg></button>
        <button class="top-icon utility-icon settings-icon" type="button" title="Settings" data-open-settings><svg class="icon"><use href="#i-settings"></use></svg></button>
        <div class="dropdown-wrap">
            <button class="user-button" type="button" aria-expanded="false" data-dropdown-toggle="user-menu">
                <span class="avatar" aria-hidden="true">AM</span>
                <span class="user-meta"><span class="user-name">Alex Morgan</span><span class="user-plan">PRO Plan</span></span>
                <svg class="icon user-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"></path></svg>
            </button>
            <div class="dropdown" id="user-menu" hidden>
                <div class="dropdown-heading">Alex Morgan · OMNI-84920</div>
                <button class="dropdown-item" type="button" data-toast="Profile preview"><svg class="icon"><use href="#i-users"></use></svg>Profile</button>
                <button class="dropdown-item" type="button" data-toast="Membership plan preview"><svg class="icon"><use href="#i-crown"></use></svg>Membership plan</button>
                <button class="dropdown-item" type="button" data-open-settings><svg class="icon"><use href="#i-settings"></use></svg>Settings & appearance</button>
                <button class="dropdown-item" type="button" data-toast="Sign-in is not configured in this preview"><svg class="icon"><use href="#i-help"></use></svg>Sign out</button>
            </div>
        </div>
    </div>
</header>

<div class="shell">
    <aside class="sidebar" aria-label="Main navigation">
        <div>
            <nav class="nav-list">
                <button class="nav-button active" type="button" data-nav="Dashboard"><svg class="icon"><use href="#i-dashboard"></use></svg><span class="nav-label">Dashboard</span></button>
                <button class="nav-button" type="button" data-nav="Assistant"><svg class="icon"><use href="#i-bot"></use></svg><span class="nav-label">Assistant</span></button>
                <button class="nav-button" type="button" data-nav="Messenger"><svg class="icon"><use href="#i-mail"></use></svg><span class="nav-label">Messenger</span></button>
                <button class="nav-button" type="button" data-nav="Calendar"><svg class="icon"><use href="#i-calendar"></use></svg><span class="nav-label">Calendar</span></button>
                <button class="nav-button" type="button" data-nav="Apps"><svg class="icon"><use href="#i-grid"></use></svg><span class="nav-label">Apps</span></button>
                <button class="nav-button" type="button" data-nav="APPHUB"><svg class="icon"><use href="#i-grid"></use></svg><span class="nav-label">APPHUB</span></button>
                <button class="nav-button" type="button" data-nav="Contacts"><svg class="icon"><use href="#i-users"></use></svg><span class="nav-label">Contacts</span></button>
                <button class="nav-button" type="button" data-nav="Storage"><svg class="icon"><use href="#i-drive"></use></svg><span class="nav-label">Storage</span></button>
            </nav>
            <button class="upgrade" type="button" data-toast="Plan upgrades will be available here"><svg class="icon" style="width:15px;height:15px"><use href="#i-crown"></use></svg><span>Upgrade plan</span></button>
        </div>
        <div class="side-bottom">
            <div class="side-divider"></div>
            <button type="button" data-toast="Profile preview"><svg class="icon"><use href="#i-users"></use></svg><span>Profile</span></button>
            <button type="button" data-toast="Help center preview"><svg class="icon"><use href="#i-help"></use></svg><span>Help</span></button>
            <button type="button" data-open-settings><svg class="icon"><use href="#i-settings"></use></svg><span>Settings</span></button>
        </div>
    </aside>

    <main class="content">
        <div class="content-inner">
            <div class="page-heading">
                <h1 id="page-title">Dashboard</h1>
                <div class="heading-actions">
                    <div class="pinned-mini" aria-label="Pinned apps">
                        <button class="mini-app app-writer" type="button" title="AI Writer" data-toast="AI Writer preview"><svg class="icon"><use href="#i-pen"></use></svg></button>
                        <button class="mini-app app-seo" type="button" title="SEO Pulse" data-toast="SEO Pulse preview"><svg class="icon"><use href="#i-trend"></use></svg></button>
                        <button class="mini-app app-media" type="button" title="Media Studio" data-toast="Media Studio preview"><svg class="icon"><use href="#i-image"></use></svg></button>
                        <button class="mini-app app-flow" type="button" title="Flow Auto" data-toast="Flow Auto preview"><svg class="icon"><use href="#i-flow"></use></svg></button>
                        <button class="mini-app app-analytics" type="button" title="Analytics X" data-toast="Analytics X preview"><svg class="icon"><use href="#i-chart"></use></svg></button>
                    </div>
                    <button class="apphub-icon" type="button" aria-label="Open APPHUB" title="APPHUB" data-nav-link="APPHUB"><i></i><i></i><i></i><i></i></button>
                    <div class="dropdown-wrap">
                        <button class="square-btn" type="button" aria-label="Page menu" data-dropdown-toggle="page-menu"><svg class="icon"><use href="#i-more"></use></svg></button>
                        <div class="dropdown" id="page-menu" hidden>
                            <div class="dropdown-heading">Dashboard options</div>
                            <button class="dropdown-item" type="button" data-toast="Your installed apps are shown below"><svg class="icon"><use href="#i-grid"></use></svg>Installed apps</button>
                            <button class="dropdown-item" type="button" data-nav-link="APPHUB"><svg class="icon"><use href="#i-grid"></use></svg>Browse APPHUB</button>
                            <button class="dropdown-item" type="button" data-action="print"><svg class="icon"><use href="#i-chart"></use></svg>Print dashboard</button>
                            <button class="dropdown-item" type="button" data-open-settings><svg class="icon"><use href="#i-settings"></use></svg>Appearance & settings</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <button class="btn btn-primary" type="button" data-action="new"><svg class="icon"><use href="#i-plus"></use></svg><span class="btn-label">New</span></button>
                <button class="square-btn" type="button" title="Refresh dashboard" data-action="refresh"><svg class="icon" id="refresh-icon"><use href="#i-refresh"></use></svg></button>
                <label class="search-wrap">
                    <svg class="icon"><use href="#i-search"></use></svg>
                    <input class="search-input" id="global-search" type="search" placeholder="Search apps, contacts, tickets, files, or ask AI..." aria-label="Search dashboard">
                    <button class="mic-button" type="button" title="Voice search" data-action="mic"><svg class="icon"><use href="#i-mic"></use></svg></button>
                </label>
            </div>

            <div class="dashboard-grid" id="dashboard-grid">
                <section class="card profile-card span-4 searchable" data-searchable="user profile alex morgan pro plan">
                    <div class="profile-info">
                        <span class="avatar avatar-large" aria-hidden="true">AM</span>
                        <div style="min-width:0">
                            <h2 class="profile-name">Alex Morgan</h2>
                            <div class="small muted">User ID: OMNI-84920</div>
                            <span class="plan-pill"><svg class="icon" style="width:12px;height:12px"><use href="#i-crown"></use></svg>PRO Plan</span>
                        </div>
                    </div>
                    <div class="profile-actions">
                        <button class="btn" type="button" data-toast="Profile preview">Profile</button>
                        <button class="btn" type="button" data-open-settings>Settings</button>
                    </div>
                </section>

                <section class="card span-5 searchable" data-searchable="activity messenger notifications events elena marcus priya">
                    <div class="card-title-row">
                        <h2 class="card-title"><svg class="icon"><use href="#i-bell"></use></svg>Activity</h2>
                        <div class="tabs" role="tablist" aria-label="Activity">
                            <button class="tab active" type="button" role="tab" aria-selected="true" data-activity="Messenger">Messenger</button>
                            <button class="tab" type="button" role="tab" aria-selected="false" data-activity="Notifications">Notifications</button>
                            <button class="tab" type="button" role="tab" aria-selected="false" data-activity="Events">Events</button>
                        </div>
                    </div>
                    <div class="activity-list" id="activity-list" aria-live="polite"></div>
                </section>

                <section class="card span-3 searchable" data-searchable="calendar dates events">
                    <div class="calendar-top">
                        <h2 class="calendar-month"><svg class="icon" style="color:var(--accent)"><use href="#i-calendar"></use></svg><span id="calendar-month"></span></h2>
                        <div class="calendar-arrows">
                            <button type="button" aria-label="Previous month" data-month-step="-1">‹</button>
                            <button type="button" aria-label="Next month" data-month-step="1">›</button>
                        </div>
                    </div>
                    <div class="calendar-days" id="calendar-days"></div>
                </section>

                <section class="card span-4 searchable" data-searchable="storage used available 68 gb">
                    <div class="storage-layout">
                        <div>
                            <h2 class="card-title"><svg class="icon"><use href="#i-drive"></use></svg>Storage</h2>
                            <div class="storage-numbers">
                                <div class="storage-line"><i class="dot"></i><span class="muted">Used:</span><strong>68 GB</strong></div>
                                <div class="storage-line"><i class="dot gray"></i><span class="muted">Available:</span><strong>32 GB</strong></div>
                            </div>
                            <button class="text-link" type="button" data-nav-link="Storage">Manage storage →</button>
                        </div>
                        <div class="donut" role="img" aria-label="68 percent of 100 gigabytes used">
                            <svg viewBox="0 0 100 100"><circle class="track" cx="50" cy="50" r="40"></circle><circle class="value" cx="50" cy="50" r="40"></circle></svg>
                            <div class="donut-label"><strong>68%</strong><span>of 100 GB</span></div>
                        </div>
                    </div>
                </section>

                <section class="card span-4 searchable" data-searchable="support tickets ssl webhook sso open resolved">
                    <div class="card-title-row">
                        <h2 class="card-title"><svg class="icon"><use href="#i-support"></use></svg>Support tickets</h2>
                        <button class="text-link" type="button" data-toast="New ticket form preview">+ New ticket</button>
                    </div>
                    <div class="ticket-list">
                        <div class="ticket"><div style="min-width:0"><div class="ticket-name">Custom domain SSL renewal</div><div class="ticket-id">#TCK-409</div></div><span class="status-pill">Open</span></div>
                        <div class="ticket"><div style="min-width:0"><div class="ticket-name">Webhook retry configuration</div><div class="ticket-id">#TCK-404</div></div><span class="status-pill blue">In progress</span></div>
                        <div class="ticket"><div style="min-width:0"><div class="ticket-name">Team member SSO invite</div><div class="ticket-id">#TCK-398</div></div><span class="status-pill green">Resolved</span></div>
                    </div>
                </section>

                <section class="card span-4 searchable" data-searchable="contacts team elena marcus priya strategist editor">
                    <div class="card-title-row">
                        <h2 class="card-title"><svg class="icon"><use href="#i-users"></use></svg>Contacts</h2>
                        <button class="text-link" type="button" data-nav-link="Contacts">View all</button>
                    </div>
                    <div class="contact-list">
                        <div class="contact"><span class="initials">ER</span><span class="contact-info"><span class="contact-name">Elena Rostova</span><span class="contact-role">Content Strategist</span></span></div>
                        <div class="contact"><span class="initials green">MC</span><span class="contact-info"><span class="contact-name">Marcus Chen</span><span class="contact-role">SEO Specialist</span></span></div>
                        <div class="contact"><span class="initials rose">PP</span><span class="contact-info"><span class="contact-name">Priya Patel</span><span class="contact-role">Media Manager</span></span></div>
                    </div>
                </section>

                <section class="card span-12 searchable" data-searchable="seo configuration title description keywords">
                    <div class="card-title-row">
                        <h2 class="card-title"><svg class="icon"><use href="#i-search"></use></svg>SEO configuration</h2>
                        <button class="btn btn-primary" type="button" data-action="save-seo"><svg class="icon" style="width:15px;height:15px"><use href="#i-plus"></use></svg>Save SEO</button>
                    </div>
                    <div class="seo-fields">
                        <label class="field">Page title
                            <input id="seo-title" type="text" value="OMMNIHUB | AI-powered CMS and digital workspace" maxlength="70">
                            <span class="field-count"><span id="title-count">0</span>/70</span>
                        </label>
                        <label class="field">Meta description
                            <textarea id="seo-description" maxlength="160">Build, automate, and scale digital experiences with OMMNIHUB — your unified AI-powered CMS and workspace.</textarea>
                            <span class="field-count"><span id="description-count">0</span>/160</span>
                        </label>
                        <label class="field">Keywords
                            <input type="text" value="AI CMS, content management, automation, APPHUB, SEO, analytics">
                        </label>
                        <label class="field">Canonical URL
                            <input type="url" value="https://example.com/">
                        </label>
                    </div>
                </section>
            </div>

            <div class="lower-grid">
                <section class="card apps-card searchable" data-searchable="pinned apps ai writer seo pulse media studio flow auto analytics x">
                    <div class="card-title-row">
                        <h2 class="card-title"><svg class="icon"><use href="#i-grid"></use></svg>Pinned apps <span class="muted small">5 / 5</span></h2>
                        <button class="text-link" type="button" data-nav-link="Apps">Manage apps</button>
                    </div>
                    <div class="apps-grid">
                        <button class="app-tile" type="button" data-toast="AI Writer preview"><span class="app-icon app-writer"><svg class="icon"><use href="#i-pen"></use></svg></span><span>AI Writer</span></button>
                        <button class="app-tile" type="button" data-toast="SEO Pulse preview"><span class="app-icon app-seo"><svg class="icon"><use href="#i-trend"></use></svg></span><span>SEO Pulse</span></button>
                        <button class="app-tile" type="button" data-toast="Media Studio preview"><span class="app-icon app-media"><svg class="icon"><use href="#i-image"></use></svg></span><span>Media Studio</span></button>
                        <button class="app-tile" type="button" data-toast="Flow Auto preview"><span class="app-icon app-flow"><svg class="icon"><use href="#i-flow"></use></svg></span><span>Flow Auto</span></button>
                        <button class="app-tile" type="button" data-toast="Analytics X preview"><span class="app-icon app-analytics"><svg class="icon"><use href="#i-chart"></use></svg></span><span>Analytics X</span></button>
                    </div>
                </section>
                <button class="card market-card searchable" type="button" data-searchable="apphub marketplace apps integrations">
                    <span class="market-brand"><span class="market-grid-icon" aria-hidden="true"><i></i><i></i><i></i><i></i></span><span><span class="market-title">APPHUB</span><span class="market-copy">Discover apps and integrations for your workspace.</span></span></span>
                    <svg class="icon muted"><use href="#i-arrow"></use></svg>
                </button>
            </div>
        </div>
    </main>
</div>

<div class="modal-backdrop" id="new-modal" hidden>
    <section class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-head"><h2 id="modal-title">Create something new</h2><button class="icon-button" type="button" aria-label="Close" data-modal-close>×</button></div>
        <label class="field">What would you like to create?
            <select id="new-kind" class="search-input" style="padding:0 10px">
                <option>Content page</option><option>Blog post</option><option>Support ticket</option><option>Calendar event</option>
            </select>
        </label>
        <label class="field">Name
            <input id="new-name" type="text" placeholder="Enter a name">
        </label>
        <div class="modal-actions"><button class="btn" type="button" data-modal-close>Cancel</button><button class="btn btn-primary" type="button" data-action="create-item">Create</button></div>
    </section>
</div>
<div class="toast-stack" id="toast-stack" aria-live="polite"></div>

<div class="dropdown" id="settings-menu" hidden style="position:fixed;top:62px;right:20px;z-index:35">
    <div class="dropdown-heading">Appearance</div>
    <button class="dropdown-item" type="button" data-action="theme"><svg class="icon"><use href="#i-settings"></use></svg><span id="theme-label">Switch to light mode</span></button>
    <div class="dropdown-heading">Accent palette</div>
    <div class="palette-row">
        <button class="swatch" type="button" title="Blue" aria-label="Blue accent" aria-pressed="true" data-accent="blue"></button>
        <button class="swatch" type="button" title="Indigo" aria-label="Indigo accent" aria-pressed="false" data-accent="indigo"></button>
        <button class="swatch" type="button" title="Emerald" aria-label="Emerald accent" aria-pressed="false" data-accent="emerald"></button>
        <button class="swatch" type="button" title="Rose" aria-label="Rose accent" aria-pressed="false" data-accent="rose"></button>
        <button class="swatch" type="button" title="Amber" aria-label="Amber accent" aria-pressed="false" data-accent="amber"></button>
    </div>
</div>

<script>
(() => {
    const root = document.documentElement;
    const toastStack = document.getElementById('toast-stack');
    const title = document.getElementById('page-title');

    const toast = (message) => {
        const item = document.createElement('div');
        item.className = 'toast';
        item.textContent = message;
        toastStack.append(item);
        window.setTimeout(() => item.remove(), 3000);
    };

    const closeDropdowns = (except = null) => {
        document.querySelectorAll('.dropdown').forEach((menu) => {
            if (menu !== except) menu.hidden = true;
        });
        document.querySelectorAll('[data-dropdown-toggle]').forEach((button) => {
            if (button.dataset.dropdownToggle !== except?.id) button.setAttribute('aria-expanded', 'false');
        });
    };

    const activityData = {
        Messenger: [
            ['ER', 'Elena Rostova', 'Can you review the Q4 homepage copy before launch?', '10m ago', ''],
            ['MC', 'Marcus Chen', 'SEO audit passed with a 98/100 score!', '1h ago', 'green'],
            ['PP', 'Priya Patel', 'Uploaded new hero banners to Media Studio.', '3h ago', 'rose']
        ],
        Notifications: [
            ['!', 'SEO Pulse', 'Your weekly site audit is ready to review.', '12m ago', 'green'],
            ['+', 'New content', 'A draft page was added to your workspace.', '2h ago', ''],
            ['✓', 'Storage', 'Your monthly storage report is available.', 'Yesterday', 'amber']
        ],
        Events: [
            ['ER', 'Editorial review', 'Homepage copy review with Elena Rostova.', 'Today · 2:30 PM', ''],
            ['MC', 'SEO planning', 'Q1 search strategy with Marcus Chen.', 'Tomorrow · 10:00 AM', 'green'],
            ['PP', 'Campaign launch', 'New media campaign goes live.', 'Dec 28 · 9:00 AM', 'rose']
        ]
    };

    const renderActivity = (name) => {
        const list = document.getElementById('activity-list');
        list.replaceChildren();
        activityData[name].forEach(([initials, person, message, time, tone]) => {
            const row = document.createElement('div');
            row.className = 'activity-item';
            const badge = document.createElement('span');
            badge.className = `initials ${tone}`;
            badge.textContent = initials;
            const copy = document.createElement('div');
            copy.className = 'activity-copy';
            const meta = document.createElement('div');
            meta.className = 'activity-meta';
            const nameNode = document.createElement('span');
            nameNode.textContent = person;
            const timeNode = document.createElement('span');
            timeNode.className = 'tiny subtle';
            timeNode.textContent = time;
            const detail = document.createElement('p');
            detail.className = 'activity-message';
            detail.textContent = message;
            meta.append(nameNode, timeNode);
            copy.append(meta, detail);
            row.append(badge, copy);
            list.append(row);
        });
    };

    const monthCursor = new Date();
    const renderCalendar = () => {
        const year = monthCursor.getFullYear();
        const month = monthCursor.getMonth();
        document.getElementById('calendar-month').textContent =
            new Intl.DateTimeFormat(undefined, { month: 'short', year: 'numeric' }).format(monthCursor);
        const grid = document.getElementById('calendar-days');
        grid.replaceChildren();
        ['S', 'M', 'T', 'W', 'T', 'F', 'S'].forEach((day) => {
            const label = document.createElement('span');
            label.className = 'weekday';
            label.textContent = day;
            grid.append(label);
        });
        const offset = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        for (let blank = 0; blank < offset; blank++) grid.append(document.createElement('span'));
        for (let day = 1; day <= daysInMonth; day++) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'day';
            button.textContent = String(day);
            button.setAttribute('aria-label', `${monthCursor.toLocaleString(undefined, { month: 'long' })} ${day}`);
            const isToday = day === new Date().getDate() && month === new Date().getMonth() && year === new Date().getFullYear();
            if (isToday) {
                button.classList.add('today');
                button.setAttribute('aria-current', 'date');
            } else if (day === 23 || day === 28) {
                button.classList.add('event');
            }
            button.addEventListener('click', () => {
                grid.querySelectorAll('.day').forEach((cell) => cell.classList.remove('today'));
                button.classList.add('today');
                toast(`${button.getAttribute('aria-label')} selected`);
            });
            grid.append(button);
        }
    };

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-dropdown-toggle]');
        if (toggle) {
            const menu = document.getElementById(toggle.dataset.dropdownToggle);
            const opening = menu.hidden;
            closeDropdowns(menu);
            menu.hidden = !opening;
            toggle.setAttribute('aria-expanded', String(opening));
            return;
        }
        if (event.target.closest('[data-open-settings]')) {
            const menu = document.getElementById('settings-menu');
            const opening = menu.hidden;
            closeDropdowns(menu);
            menu.hidden = !opening;
            return;
        }
        if (!event.target.closest('.dropdown')) closeDropdowns();

        const navButton = event.target.closest('[data-nav]');
        const navLink = event.target.closest('[data-nav-link]');
        if (navButton || navLink) {
            const section = navButton?.dataset.nav || navLink.dataset.navLink;
            document.querySelectorAll('[data-nav]').forEach((button) => button.classList.toggle('active', button.dataset.nav === section));
            title.textContent = section;
            if (section !== 'Dashboard') toast(`${section} selected · dashboard preview`);
            else toast('Dashboard');
        }

        const activityTab = event.target.closest('[data-activity]');
        if (activityTab) {
            document.querySelectorAll('[data-activity]').forEach((tab) => {
                const active = tab === activityTab;
                tab.classList.toggle('active', active);
                tab.setAttribute('aria-selected', String(active));
            });
            renderActivity(activityTab.dataset.activity);
        }

        const monthButton = event.target.closest('[data-month-step]');
        if (monthButton) {
            monthCursor.setMonth(monthCursor.getMonth() + Number(monthButton.dataset.monthStep));
            renderCalendar();
        }

        const accent = event.target.closest('[data-accent]');
        if (accent) {
            root.dataset.accent = accent.dataset.accent;
            document.querySelectorAll('.swatch').forEach((swatch) => swatch.setAttribute('aria-pressed', String(swatch === accent)));
            toast(`${accent.title} accent applied`);
        }

        const action = event.target.closest('[data-action]')?.dataset.action;
        if (action === 'new') {
            document.getElementById('new-modal').hidden = false;
            document.getElementById('new-name').focus();
        } else if (action === 'refresh') {
            const icon = document.getElementById('refresh-icon');
            icon.classList.remove('spin');
            void icon.getBoundingClientRect();
            icon.classList.add('spin');
            toast('Dashboard refreshed');
        } else if (action === 'print') {
            window.print();
        } else if (action === 'theme') {
            root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            document.getElementById('theme-label').textContent = root.dataset.theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
            toast(`${root.dataset.theme === 'dark' ? 'Dark' : 'Light'} mode enabled`);
        } else if (action === 'save-seo') {
            toast('SEO settings saved for this preview');
        } else if (action === 'create-item') {
            const name = document.getElementById('new-name').value.trim();
            if (!name) {
                document.getElementById('new-name').focus();
                toast('Enter a name to continue');
            } else {
                document.getElementById('new-modal').hidden = true;
                toast(`${document.getElementById('new-kind').value} “${name}” created in preview`);
                document.getElementById('new-name').value = '';
            }
        } else if (action === 'mic') {
            toast('Voice search is not available in this browser');
        }

        if (event.target.closest('[data-modal-close]')) document.getElementById('new-modal').hidden = true;
        if (event.target.id === 'new-modal') event.target.hidden = true;

        const toastButton = event.target.closest('[data-toast]');
        if (toastButton) toast(toastButton.dataset.toast);
        if (event.target.closest('[data-focus-search]')) document.getElementById('global-search').focus();
    });

    document.getElementById('global-search').addEventListener('input', (event) => {
        const query = event.target.value.trim().toLowerCase();
        document.querySelectorAll('.searchable').forEach((item) => {
            item.classList.toggle('filtered-out', query !== '' && !`${item.dataset.searchable} ${item.textContent}`.toLowerCase().includes(query));
        });
    });

    ['seo-title', 'seo-description'].forEach((id) => {
        const input = document.getElementById(id);
        const count = document.getElementById(id === 'seo-title' ? 'title-count' : 'description-count');
        const update = () => { count.textContent = String(input.value.length); };
        input.addEventListener('input', update);
        update();
    });

    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            document.getElementById('global-search').focus();
        }
        if (event.key === 'Escape') {
            document.getElementById('new-modal').hidden = true;
            closeDropdowns();
        }
    });

    renderActivity('Messenger');
    renderCalendar();
})();
</script>
</body>
</html>
