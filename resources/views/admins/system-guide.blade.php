
  <!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ar', 'ckb','ku']) ? 'rtl' : 'ltr' }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@lang('word.dadmin_guide_title')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --red:      #C8102E;
    --red-mid:  #8B0C22;
    --red-soft: #F8E8EB;
    --ink:      #1A0A0D;
    --ink-2:    #3D2028;
    --muted:    #7A5560;
    --rule:     #E2C8CC;
    --bg:       #FDF8F8;
    --white:    #FFFFFF;
    --green:    #1C6B4A;
    --amber:    #9A5C00;
    --mono: 'DM Mono', monospace;
    --serif: 'DM Serif Display', serif;
    --sans: 'Instrument Sans', sans-serif;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html { scroll-behavior: smooth; }

  body {
    background: var(--bg);
    color: var(--ink);
    font-family: var(--sans);
    font-size: 15px;
    line-height: 1.7;
    min-height: 100vh;
  }

  /* ── HERO ── */
  .hero {
    background: var(--red);
    color: var(--white);
    padding: 64px 48px 52px;
    position: relative;
    overflow: hidden;
  }
  .hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse 70% 90% at 110% 120%, rgba(139,12,34,.55) 0%, transparent 65%),
      radial-gradient(ellipse 50% 60% at -10% -10%, rgba(255,255,255,.06) 0%, transparent 55%);
  }
  .hero-inner { position: relative; max-width: 860px; }
  .hero-tag {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--mono); font-size: 11px; letter-spacing: .12em; text-transform: uppercase;
    background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.22);
    border-radius: 3px; padding: 5px 12px; margin-bottom: 20px;
  }
  .hero-tag span { width: 7px; height: 7px; border-radius: 50%; background: #fff; display: block; }
  h1 {
    font-family: var(--serif); font-size: clamp(2.2rem, 5vw, 3.8rem);
    font-weight: 400; line-height: 1.1; margin-bottom: 16px;
  }
  h1 em { font-style: italic; opacity: .75; }
  .hero-sub {
    font-size: 15px; opacity: .82; max-width: 560px; line-height: 1.65; margin-bottom: 32px;
  }
  .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
  .btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 22px; border-radius: 4px; font-size: 13px; font-weight: 600;
    text-decoration: none; cursor: pointer; border: none;
    font-family: var(--sans); letter-spacing: .01em; transition: opacity .15s;
  }
  .btn:hover { opacity: .86; }
  .btn-white { background: var(--white); color: var(--red); }
  .btn-outline { background: transparent; color: var(--white); border: 1.5px solid rgba(255,255,255,.5); }

  /* ── SCOPE BAR ── */
  .scope-bar {
    border-bottom: 1px solid var(--rule);
    background: var(--white);
    padding: 14px 48px;
    display: flex; align-items: center; gap: 12px;
    font-size: 12px; color: var(--muted); font-family: var(--mono);
  }
  .scope-label { font-weight: 500; color: var(--ink-2); }

  /* ── LAYOUT ── */
  .layout { display: grid; grid-template-columns: 220px 1fr; max-width: 1140px; margin: 0 auto; }

  /* ── SIDEBAR ── */
  .sidebar {
    position: sticky; top: 0; height: 100vh; overflow-y: auto;
    border-right: 1px solid var(--rule);
    padding: 36px 0 80px;
    background: var(--white);
  }
  .sidebar::-webkit-scrollbar { width: 4px; }
  .sidebar::-webkit-scrollbar-thumb { background: var(--rule); border-radius: 2px; }
  .nav-title {
    font-family: var(--mono); font-size: 10px; letter-spacing: .14em; text-transform: uppercase;
    color: var(--muted); padding: 0 24px 10px; display: block;
  }
  .nav-link {
    display: flex; align-items: center; gap: 10px;
    padding: 9px 24px; text-decoration: none; color: var(--ink-2);
    font-size: 13px; font-weight: 500; border-left: 2.5px solid transparent;
    transition: all .15s;
  }
  .nav-link:hover, .nav-link.active {
    color: var(--red); border-left-color: var(--red);
    background: var(--red-soft);
  }
  .nav-link svg { flex-shrink: 0; }
  .nav-divider { height: 1px; background: var(--rule); margin: 12px 24px; }

  /* ── MAIN ── */
  main { padding: 52px 56px 100px; }

  /* ── SECTION BLOCKS ── */
  .flow-section, .daily-section, .roles-section {
    margin-bottom: 60px;
  }
  .section-label {
    font-family: var(--mono); font-size: 10px; letter-spacing: .14em; text-transform: uppercase;
    color: var(--red); margin-bottom: 8px;
  }
  h2 {
    font-family: var(--serif); font-size: 1.85rem; font-weight: 400; margin-bottom: 20px; color: var(--ink);
  }
  h3 {
    font-family: var(--serif); font-size: 1.25rem; font-weight: 400; margin-bottom: 6px; color: var(--ink);
  }

  /* Flow steps */
  .flow-steps { display: flex; flex-direction: column; gap: 0; }
  .flow-step {
    display: flex; gap: 20px; padding: 18px 0;
    border-bottom: 1px solid var(--rule);
    animation: fadein .5s both;
  }
  .flow-step:first-child { border-top: 1px solid var(--rule); }
  .step-num {
    flex-shrink: 0; width: 32px; height: 32px; border-radius: 50%;
    background: var(--red); color: #fff; display: flex; align-items: center; justify-content: center;
    font-family: var(--mono); font-size: 12px; font-weight: 500; margin-top: 2px;
  }
  .step-text { font-size: 14px; color: var(--ink-2); padding-top: 5px; }

  /* Daily workflow */
  .daily-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
  .daily-card {
    border: 1px solid var(--rule); border-radius: 6px; padding: 20px;
    background: var(--white); position: relative; overflow: hidden;
    transition: box-shadow .2s;
  }
  .daily-card:hover { box-shadow: 0 4px 16px rgba(200,16,46,.08); }
  .daily-card::before {
    content: attr(data-n);
    position: absolute; top: -6px; right: 12px;
    font-family: var(--serif); font-size: 4rem; color: var(--red-soft);
    font-weight: 400; line-height: 1; pointer-events: none;
  }
  .daily-card p { font-size: 13.5px; color: var(--ink-2); position: relative; }

  /* Roles */
  .roles-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; }
  .role-card {
    border-radius: 6px; padding: 24px; border-top: 3px solid var(--red);
    background: var(--white); border: 1px solid var(--rule); border-top: 3px solid var(--red);
  }
  .role-name {
    font-family: var(--mono); font-size: 11px; letter-spacing: .1em; text-transform: uppercase;
    color: var(--red); margin-bottom: 8px;
  }
  .role-text { font-size: 13px; color: var(--muted); line-height: 1.65; }

  /* ── SECTION DETAILS ── */
  .section-block {
    scroll-margin-top: 24px;
    margin-bottom: 52px;
    border-left: 3px solid var(--rule);
    padding-left: 28px;
    transition: border-color .2s;
  }
  .section-block:hover { border-left-color: var(--red); }
  .section-summary { font-size: 14px; color: var(--muted); margin-bottom: 14px; }
  .section-items { list-style: none; display: flex; flex-direction: column; gap: 8px; }
  .section-items li {
    display: flex; gap: 10px; align-items: flex-start;
    font-size: 13.5px; color: var(--ink-2);
  }
  .section-items li::before {
    content: '→'; color: var(--red); font-family: var(--mono);
    font-size: 12px; margin-top: 3px; flex-shrink: 0;
  }

  /* ── STATUS TABLE ── */
  .status-section { margin-bottom: 60px; }
  .status-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0; border: 1px solid var(--rule); border-radius: 6px; overflow: hidden; }
  .status-row {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 14px 18px; border-bottom: 1px solid var(--rule);
    border-right: 1px solid var(--rule); font-size: 13px;
  }
  .status-row:nth-child(even) { border-right: none; }
  .status-row:last-child, .status-row:nth-last-child(2):nth-child(odd) { border-bottom: none; }
  .status-badge {
    flex-shrink: 0; font-family: var(--mono); font-size: 10.5px; letter-spacing: .06em;
    padding: 3px 9px; border-radius: 3px; font-weight: 500; margin-top: 1px;
  }
  .badge-collected  { background: #EEF2FF; color: #3730A3; }
  .badge-testing    { background: #FEF9C3; color: #713F12; }
  .badge-stored     { background: #DCFCE7; color: #14532D; }
  .badge-rejected   { background: #FFE4E6; color: #881337; }
  .badge-disposed   { background: #F3F4F6; color: #374151; }
  .badge-expired    { background: #FEF3C7; color: #78350F; }
  .badge-requested  { background: #EDE9FE; color: #4C1D95; }
  .badge-accepted   { background: #D1FAE5; color: #064E3B; }
  .badge-denied     { background: #FEE2E2; color: #7F1D1D; }
  .badge-fulfilled  { background: #CFFAFE; color: #164E63; }
  .badge-cancelled  { background: #F3F4F6; color: #374151; }
  .status-desc { color: var(--muted); line-height: 1.55; }

  /* ── SAFETY ── */
  .safety-section {
    background: #FFF0F2; border: 1px solid #F5C6CC; border-radius: 8px;
    padding: 28px 32px; margin-bottom: 60px;
  }
  .safety-header { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
  .safety-icon {
    width: 36px; height: 36px; background: var(--red); border-radius: 50%;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
  }
  .safety-items { list-style: none; display: flex; flex-direction: column; gap: 10px; }
  .safety-items li {
    display: flex; gap: 10px; font-size: 13.5px; color: var(--ink-2);
    padding: 10px 14px; background: rgba(255,255,255,.65); border-radius: 5px;
    border-left: 3px solid var(--red);
  }
  .safety-items li::before { content: '!'; color: var(--red); font-weight: 700; flex-shrink: 0; }

  /* ── PAGE RULE ── */
  .page-rule { height: 1px; background: var(--rule); margin-bottom: 52px; }

  /* ── ANIMATIONS ── */
  @keyframes fadein { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }

  /* ── RESPONSIVE ── */
  @media (max-width: 860px) {
    .layout { grid-template-columns: 1fr; }
    .sidebar { display: none; }
    main { padding: 32px 24px 80px; }
    .hero { padding: 48px 24px 40px; }
    .scope-bar { padding: 14px 24px; }
    .daily-grid, .roles-grid { grid-template-columns: 1fr; }
    .status-grid { grid-template-columns: 1fr; }
    .status-row { border-right: none; }
  }

  @media print {
    .sidebar, .hero-actions, .scope-bar { display: none; }
    .layout { display: block; }
    main { padding: 0; }
    .section-block { break-inside: avoid; }
  }
</style>
</head>
<body>

<!-- HERO -->
<header class="hero">
  <div class="hero-inner">
    <div class="hero-tag"><span></span> @lang('word.admin_reference')</div>
    <h1>@lang('word.admin_guide_h1') <em>@lang('word.admin_guide_h1_em')</em></h1>
    <p class="hero-sub">@lang('word.admin_guide_sub')</p>
    <div class="hero-actions">
      <a href="#dashboard" class="btn btn-white">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="1" y="1" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="9" y="1" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="1" y="9" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="9" y="9" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.5"/></svg>
        @lang('word.get_started')
      </a>
    </div>
  </div>
</header>

<!-- SCOPE BAR -->
<div class="scope-bar">
  <span class="scope-label">@lang('word.guide_scope_label') —</span>
  @lang('word.guide_scope_text')
</div>

<div class="layout">

  <!-- SIDEBAR NAV -->
  <nav class="sidebar">
    <span class="nav-title">@lang('word.nav_quick')</span>

    <a href="#overview" class="nav-link">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.4"/><path d="M8 5v4l2.5 1.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
      @lang('word.nav_flow')
    </a>
    <a href="#daily" class="nav-link">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="2" y="3" width="12" height="11" rx="1.5" stroke="currentColor" stroke-width="1.4"/><path d="M5 1v3M11 1v3M2 7h12" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
      @lang('word.nav_daily')
    </a>
    <a href="#roles" class="nav-link">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="5" r="2.5" stroke="currentColor" stroke-width="1.4"/><path d="M3 13c0-2.76 2.24-5 5-5s5 2.24 5 5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
      @lang('word.nav_roles')
    </a>

    <div class="nav-divider"></div>
    <span class="nav-title">@lang('word.nav_sections')</span>

    <a href="#dashboard" class="nav-link">@lang('word.nav_dashboard')</a>
    <a href="#users" class="nav-link">@lang('word.nav_users')</a>
    <a href="#donations" class="nav-link">@lang('word.nav_donations')</a>
    <a href="#recipients" class="nav-link">@lang('word.nav_recipients')</a>
    <a href="#inventory" class="nav-link">@lang('word.nav_inventory')</a>
    <a href="#handover" class="nav-link">@lang('word.nav_handover')</a>
    <a href="#emergency" class="nav-link">@lang('word.nav_emergency')</a>
    <a href="#hospitals" class="nav-link">@lang('word.nav_hospitals')</a>
    <a href="#posts" class="nav-link">@lang('word.nav_posts')</a>
    <a href="#reports" class="nav-link">@lang('word.nav_reports')</a>
    <a href="#settings" class="nav-link">@lang('word.nav_settings')</a>
    <a href="#messages" class="nav-link">@lang('word.nav_messages')</a>

    <div class="nav-divider"></div>
    <a href="#statuses" class="nav-link">@lang('word.nav_statuses')</a>
    <a href="#safety" class="nav-link">@lang('word.nav_safety')</a>
  </nav>

  <!-- MAIN CONTENT -->
  <main>

    <!-- SYSTEM FLOW -->
    <section class="flow-section" id="overview">
      <p class="section-label">@lang('word.section_flow')</p>
      <h2>@lang('word.flow_title')</h2>
      <div class="flow-steps">
        <div class="flow-step" style="animation-delay:.05s">
          <div class="step-num">1</div>
          <p class="step-title"><strong>@lang('word.flow_1_title')</strong></p>
          <p class="step-text">@lang('word.flow_1_text')</p>
        </div>
        <div class="flow-step" style="animation-delay:.1s">
          <div class="step-num">2</div>
          <p class="step-title"><strong>@lang('word.flow_2_title')</strong></p>
          <p class="step-text">@lang('word.flow_2_text')</p>
        </div>
        <div class="flow-step" style="animation-delay:.15s">
          <div class="step-num">3</div>
          <p class="step-title"><strong>@lang('word.flow_3_title')</strong></p>
          <p class="step-text">@lang('word.flow_3_text')</p>
        </div>
        <div class="flow-step" style="animation-delay:.2s">
          <div class="step-num">4</div>
          <p class="step-title"><strong>@lang('word.flow_4_title')</strong></p>
          <p class="step-text">@lang('word.flow_4_text')</p>
        </div>
        <div class="flow-step" style="animation-delay:.25s">
          <div class="step-num">5</div>
          <p class="step-title"><strong>@lang('word.flow_5_title')</strong></p>
          <p class="step-text">@lang('word.flow_5_text')</p>
        </div>
      </div>
    </section>

    <div class="page-rule"></div>

    <!-- DAILY WORKFLOW -->
    <section class="daily-section" id="daily">
      <p class="section-label">@lang('word.section_daily')</p>
      <h2>@lang('word.daily_title')</h2>
      <div class="daily-grid">
        <div class="daily-card" >
          <strong>@lang('word.daily_1_h')</strong>
          <p>@lang('word.daily_1_p')</p>
        </div>
        <div class="daily-card" >
          <strong>@lang('word.daily_2_h')</strong>
          <p>@lang('word.daily_2_p')</p>
        </div>
        <div class="daily-card" >
          <strong>@lang('word.daily_3_h')</strong>
          <p>@lang('word.daily_3_p')</p>
        </div>
        <div class="daily-card" >
          <strong>@lang('word.daily_4_h')</strong>
          <p>@lang('word.daily_4_p')</p>
        </div>
        <div class="daily-card" >
          <strong>@lang('word.daily_5_h')</strong>
          <p>@lang('word.daily_5_p')</p>
        </div>
        <div class="daily-card" >
          <strong>@lang('word.daily_6_h')</strong>
          <p>@lang('word.daily_6_p')</p>
        </div>
      </div>
    </section>

    <div class="page-rule"></div>

    <!-- ROLES -->
    <section class="roles-section" id="roles">
      <p class="section-label">@lang('word.section_roles')</p>
      <h2>@lang('word.roles_title')</h2>
      <div class="roles-grid">
        <div class="role-card">
          <div class="role-name">@lang('word.role_super')</div>
          <p class="role-text">@lang('word.role_super_text')</p>
        </div>
        <div class="role-card">
          <div class="role-name">@lang('word.role_hospital')</div>
          <p class="role-text">@lang('word.role_hospital_text')</p>
        </div>
        <div class="role-card">
          <div class="role-name">@lang('word.role_staff')</div>
          <p class="role-text">@lang('word.role_staff_text')</p>
        </div>
      </div>
    </section>

    <div class="page-rule"></div>

    <!-- SECTION DETAILS -->
    <p class="section-label" style="margin-bottom:20px">@lang('word.section_reference')</p>

    <div class="section-block" id="dashboard">
      <h3>@lang('word.block_dashboard_title')</h3>
      <p class="section-summary">@lang('word.block_dashboard_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_dashboard_1')</li>
        <li>@lang('word.block_dashboard_2')</li>
        <li>@lang('word.block_dashboard_3')</li>
      </ul>
    </div>

    <div class="section-block" id="users">
      <h3>@lang('word.block_users_title')</h3>
      <p class="section-summary">@lang('word.block_users_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_users_1')</li>
        <li>@lang('word.block_users_2')</li>
        <li>@lang('word.block_users_3')</li>
        <li>@lang('word.block_users_4')</li>
      </ul>
    </div>

    <div class="section-block" id="donations">
      <h3>@lang('word.block_donations_title')</h3>
      <p class="section-summary">@lang('word.block_donations_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_donations_1')</li>
        <li>@lang('word.block_donations_2')</li>
        <li>@lang('word.block_donations_3')</li>
        <li>@lang('word.block_donations_4')</li>
        <li>@lang('word.block_donations_5')</li>
      </ul>
    </div>

    <div class="section-block" id="recipients">
      <h3>@lang('word.block_recipients_title')</h3>
      <p class="section-summary">@lang('word.block_recipients_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_recipients_1')</li>
        <li>@lang('word.block_recipients_2')</li>
        <li>@lang('word.block_recipients_3')</li>
        <li>@lang('word.block_recipients_4')</li>
        <li>@lang('word.block_recipients_5')</li>
      </ul>
    </div>

    <div class="section-block" id="inventory">
      <h3>@lang('word.block_inventory_title')</h3>
      <p class="section-summary">@lang('word.block_inventory_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_inventory_1')</li>
        <li>@lang('word.block_inventory_2')</li>
        <li>@lang('word.block_inventory_3')</li>
        <li>@lang('word.block_inventory_4')</li>
      </ul>
    </div>

    <div class="section-block" id="handover">
      <h3>@lang('word.block_handover_title')</h3>
      <p class="section-summary">@lang('word.block_handover_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_handover_1')</li>
        <li>@lang('word.block_handover_2')</li>
        <li>@lang('word.block_handover_3')</li>
        <li>@lang('word.block_handover_4')</li>
        <li>@lang('word.block_handover_5')</li>
      </ul>
    </div>

    <div class="section-block" id="emergency">
      <h3>@lang('word.block_emergency_title')</h3>
      <p class="section-summary">@lang('word.block_emergency_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_emergency_1')</li>
        <li>@lang('word.block_emergency_2')</li>
        <li>@lang('word.block_emergency_3')</li>
        <li>@lang('word.block_emergency_4')</li>
      </ul>
    </div>

    <div class="section-block" id="hospitals">
      <h3>@lang('word.block_hospitals_title')</h3>
      <p class="section-summary">@lang('word.block_hospitals_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_hospitals_1')</li>
        <li>@lang('word.block_hospitals_2')</li>
        <li>@lang('word.block_hospitals_3')</li>
      </ul>
    </div>

    <div class="section-block" id="posts">
      <h3>@lang('word.block_posts_title')</h3>
      <p class="section-summary">@lang('word.block_posts_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_posts_1')</li>
        <li>@lang('word.block_posts_2')</li>
        <li>@lang('word.block_posts_3')</li>
      </ul>
    </div>

    <div class="section-block" id="reports">
      <h3>@lang('word.block_reports_title')</h3>
      <p class="section-summary">@lang('word.block_reports_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_reports_1')</li>
        <li>@lang('word.block_reports_2')</li>
        <li>@lang('word.block_reports_3')</li>
        <li>@lang('word.block_reports_4')</li>
      </ul>
    </div>

    <div class="section-block" id="settings">
      <h3>@lang('word.block_settings_title')</h3>
      <p class="section-summary">@lang('word.block_settings_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_settings_1')</li>
        <li>@lang('word.block_settings_2')</li>
        <li>@lang('word.block_settings_3')</li>
      </ul>
    </div>

    <div class="section-block" id="messages">
      <h3>@lang('word.block_messages_title')</h3>
      <p class="section-summary">@lang('word.block_messages_summary')</p>
      <ul class="section-items">
        <li>@lang('word.block_messages_1')</li>
        <li>@lang('word.block_messages_2')</li>
        <li>@lang('word.block_messages_3')</li>
      </ul>
    </div>

    <div class="page-rule"></div>

    <!-- STATUS TABLE -->
    <section class="status-section" id="statuses">
      <p class="section-label">@lang('word.section_statuses')</p>
      <h2>@lang('word.statuses_title')</h2>
      <div class="status-grid">
        <div class="status-row"><span class="status-badge badge-collected">@lang('word.status_collected')</span><span class="status-desc">@lang('word.meaning_collected')</span></div>
        <div class="status-row"><span class="status-badge badge-testing">@lang('word.status_testing')</span><span class="status-desc">@lang('word.meaning_testing')</span></div>
        <div class="status-row"><span class="status-badge badge-stored">@lang('word.status_stored')</span><span class="status-desc">@lang('word.meaning_stored')</span></div>
        <div class="status-row"><span class="status-badge badge-rejected">@lang('word.status_rejected')</span><span class="status-desc">@lang('word.meaning_rejected')</span></div>
        <div class="status-row"><span class="status-badge badge-disposed">@lang('word.status_disposed')</span><span class="status-desc">@lang('word.meaning_disposed')</span></div>
        <div class="status-row"><span class="status-badge badge-expired">@lang('word.status_expired')</span><span class="status-desc">@lang('word.meaning_expired')</span></div>
        <div class="status-row"><span class="status-badge badge-requested">@lang('word.status_requested')</span><span class="status-desc">@lang('word.meaning_requested')</span></div>
        <div class="status-row"><span class="status-badge badge-accepted">@lang('word.status_accepted')</span><span class="status-desc">@lang('word.meaning_accepted')</span></div>
        <div class="status-row"><span class="status-badge badge-denied">@lang('word.status_denied')</span><span class="status-desc">@lang('word.meaning_denied')</span></div>
        <div class="status-row"><span class="status-badge badge-fulfilled">@lang('word.status_fulfilled')</span><span class="status-desc">@lang('word.meaning_fulfilled')</span></div>
        <div class="status-row"><span class="status-badge badge-cancelled">@lang('word.status_cancelled')</span><span class="status-desc">@lang('word.meaning_cancelled')</span></div>
      </div>
    </section>

    <!-- SAFETY -->
    <section class="safety-section" id="safety">
      <div class="safety-header">
        <div class="safety-icon">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 2L2 5v4c0 3.31 2.55 6.41 6 7 3.45-.59 6-3.69 6-7V5L8 2z" stroke="white" stroke-width="1.5" stroke-linejoin="round"/><path d="M8 6v3M8 10.5v.5" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <h2 style="margin-bottom:0">@lang('word.safety_title')</h2>
      </div>
      <ul class="safety-items">
        <li>@lang('word.safety_1')</li>
        <li>@lang('word.safety_2')</li>
        <li>@lang('word.safety_3')</li>
        <li>@lang('word.safety_4')</li>
        <li>@lang('word.safety_5')</li>
      </ul>
    </section>

  </main>
</div>

<script>
  // Active nav highlight on scroll
  const sections = document.querySelectorAll('[id]');
  const links = document.querySelectorAll('.nav-link[href^="#"]');
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        links.forEach(l => l.classList.remove('active'));
        const active = document.querySelector(`.nav-link[href="#${e.target.id}"]`);
        if (active) active.classList.add('active');
      }
    });
  }, { threshold: 0.25, rootMargin: '-60px 0px -60% 0px' });
  sections.forEach(s => obs.observe(s));
</script>

</body>
</html>
