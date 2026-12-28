<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AURELIA — Atelier & Concert Pass</title>
  
  <!-- Google Fonts: Playfair Display untuk estetika editorial & Plus Jakarta Sans untuk antarmuka modern -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* ==========================================================================
       DESIGN TOKENS & VARIABLES
       Palet editorial mewah: Off-white hangat, putih bersih, charcoal, dan aksen emas.
       ========================================================================== */
    :root {
      --bg-cream: #FAF9F6;
      --bg-card: #FFFFFF;
      --bg-subtle: #F4F2ED;
      --border-light: #E5E2DC;
      --border-focus: #B48A3E;
      --text-primary: #1A1A1A;
      --text-secondary: #5C5A55;
      --text-muted: #8E8B84;
      --accent-gold: #B48A3E;
      --accent-gold-hover: #9A7430;
      --accent-gold-tint: rgba(180, 138, 62, 0.1);
      --accent-navy: #0F172A;
      --status-green-bg: #ECFDF5;
      --status-green-text: #065F46;
      --status-green-border: #A7F3D0;
      --danger-text: #B91C1C;
      --danger-bg: #FEF2F2;
      --radius-sm: 8px;
      --radius-md: 14px;
      --radius-lg: 20px;
      --shadow-soft: 0 10px 30px -10px rgba(26, 26, 26, 0.05);
      --shadow-hover: 0 14px 35px -10px rgba(26, 26, 26, 0.09);
      --transition-smooth: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* ==========================================================================
       RESET & BASE STYLES
       ========================================================================== */
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--bg-cream);
      color: var(--text-primary);
      line-height: 1.6;
      min-height: 100vh;
      -webkit-font-smoothing: antialiased;
      padding: 2.5rem 1.25rem 4rem;
    }

    /* ==========================================================================
       LAYOUT CONTAINER
       ========================================================================== */
    .container {
      max-width: 1120px;
      margin: 0 auto;
      width: 100%;
    }

    /* ==========================================================================
       MINIMALIST HEADER (TANPA NAVIGASI)
       ========================================================================== */
    .editorial-header {
      text-align: center;
      max-width: 680px;
      margin: 0 auto 3.25rem;
      padding-bottom: 2rem;
      border-bottom: 1px solid var(--border-light);
      position: relative;
    }

    .editorial-header::after {
      content: "✦";
      position: absolute;
      bottom: -11px;
      left: 50%;
      transform: translateX(-50%);
      background-color: var(--bg-cream);
      padding: 0 14px;
      color: var(--accent-gold);
      font-size: 0.9rem;
    }

    .eyebrow {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--accent-gold);
      margin-bottom: 0.65rem;
    }

    .main-title {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: clamp(2rem, 4vw, 2.85rem);
      font-weight: 600;
      color: var(--text-primary);
      letter-spacing: -0.02em;
      line-height: 1.15;
      margin-bottom: 0.75rem;
    }

    .subtitle {
      font-size: 0.975rem;
      color: var(--text-secondary);
      font-weight: 400;
    }

    /* ==========================================================================
       TWO-COLUMN MAIN GRID
       ========================================================================== */
    .main-grid {
      display: grid;
      grid-template-columns: 1fr 1.25fr;
      gap: 2.25rem;
      align-items: start;
    }

    /* ==========================================================================
       CARDS & PANELS
       ========================================================================== */
    .panel {
      background-color: var(--bg-card);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-lg);
      padding: 2rem;
      box-shadow: var(--shadow-soft);
    }

    .panel-header {
      margin-bottom: 1.75rem;
      padding-bottom: 1.15rem;
      border-bottom: 1px solid var(--border-light);
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      flex-wrap: wrap;
      gap: 0.5rem;
    }

    .panel-title {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.45rem;
      font-weight: 600;
      color: var(--text-primary);
    }

    .panel-step {
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--text-muted);
    }

    /* ==========================================================================
       FORM STYLES (KOLOM KIRI)
       ========================================================================== */
    .form-group {
      margin-bottom: 1.25rem;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    label {
      display: block;
      font-size: 0.825rem;
      font-weight: 600;
      color: var(--text-primary);
      margin-bottom: 0.45rem;
    }

    input[type="text"],
    input[type="email"],
    input[type="date"],
    select {
      width: 100%;
      padding: 0.75rem 0.95rem;
      font-family: inherit;
      font-size: 0.925rem;
      color: var(--text-primary);
      background-color: var(--bg-cream);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-sm);
      transition: var(--transition-smooth);
      outline: none;
    }

    input:focus,
    select:focus {
      background-color: var(--bg-card);
      border-color: var(--border-focus);
      box-shadow: 0 0 0 3px var(--accent-gold-tint);
    }

    /* Quantity Stepper Control */
    .qty-control {
      display: flex;
      align-items: center;
      background-color: var(--bg-cream);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-sm);
      overflow: hidden;
      height: 44px;
    }

    .qty-btn {
      width: 42px;
      height: 100%;
      border: none;
      background: transparent;
      color: var(--text-primary);
      font-size: 1.15rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition-smooth);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .qty-btn:hover {
      background-color: var(--bg-subtle);
      color: var(--accent-gold);
    }

    .qty-value {
      flex: 1;
      text-align: center;
      font-weight: 600;
      font-size: 0.95rem;
      user-select: none;
    }

    /* Category Radio Cards */
    .tier-options {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.65rem;
    }

    .tier-card {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.85rem 1rem;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-sm);
      background-color: var(--bg-cream);
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .tier-card:hover {
      border-color: #CFCBC2;
    }

    .tier-card.active {
      background-color: var(--bg-card);
      border-color: var(--accent-gold);
      box-shadow: 0 0 0 1px var(--accent-gold);
    }

    .tier-card input[type="radio"] {
      position: absolute;
      opacity: 0;
      pointer-events: none;
    }

    .tier-info {
      display: flex;
      flex-direction: column;
    }

    .tier-name {
      font-weight: 600;
      font-size: 0.9rem;
      color: var(--text-primary);
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .tier-desc {
      font-size: 0.775rem;
      color: var(--text-muted);
    }

    .tier-price {
      font-weight: 700;
      font-size: 0.925rem;
      color: var(--accent-gold);
    }

    /* Price Summary Box */
    .summary-box {
      background-color: var(--bg-subtle);
      border-radius: var(--radius-md);
      padding: 1.15rem 1.25rem;
      margin: 1.5rem 0;
      border: 1px dashed #D6D2C9;
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.85rem;
      color: var(--text-secondary);
      margin-bottom: 0.45rem;
    }

    .summary-total {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      padding-top: 0.75rem;
      margin-top: 0.65rem;
      border-top: 1px solid var(--border-light);
    }

    .summary-total-label {
      font-size: 0.85rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--text-primary);
    }

    .summary-total-amount {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text-primary);
    }

    /* Primary Submit Button */
    .btn-submit {
      width: 100%;
      padding: 0.95rem 1.5rem;
      background-color: var(--accent-navy);
      color: #FFFFFF;
      font-family: inherit;
      font-size: 0.925rem;
      font-weight: 600;
      letter-spacing: 0.03em;
      border: none;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: var(--transition-smooth);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .btn-submit:hover {
      background-color: var(--accent-gold);
      transform: translateY(-1px);
      box-shadow: 0 8px 20px -6px rgba(180, 138, 62, 0.45);
    }

    .btn-submit:active {
      transform: translateY(0);
    }

    /* ==========================================================================
       ORDER LIST & STATS (KOLOM KANAN)
       ========================================================================== */
    .stats-bar {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.85rem;
      margin-bottom: 1.75rem;
    }

    .stat-item {
      background-color: var(--bg-cream);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 0.95rem 1rem;
    }

    .stat-label {
      font-size: 0.72rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--text-muted);
      margin-bottom: 0.25rem;
    }

    .stat-value {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--text-primary);
    }

    .stat-value.gold {
      color: var(--accent-gold);
    }

    /* Filter & Search Bar */
    .list-controls {
      display: flex;
      gap: 0.75rem;
      margin-bottom: 1.25rem;
    }

    .search-input {
      flex: 1;
      padding: 0.6rem 0.9rem !important;
      font-size: 0.85rem !important;
    }

    .filter-select {
      width: auto !important;
      min-width: 145px;
      padding: 0.6rem 0.85rem !important;
      font-size: 0.85rem !important;
    }

    /* Ticket Cards List */
    .orders-list {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      max-height: 640px;
      overflow-y: auto;
      padding-right: 0.25rem;
    }

    /* Custom subtle scrollbar */
    .orders-list::-webkit-scrollbar {
      width: 5px;
    }
    .orders-list::-webkit-scrollbar-track {
      background: transparent;
    }
    .orders-list::-webkit-scrollbar-thumb {
      background: #DCD8CE;
      border-radius: 10px;
    }

    /* Individual Ticket Pass Card */
    .ticket-card {
      position: relative;
      background-color: var(--bg-cream);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 1.25rem 1.35rem;
      transition: var(--transition-smooth);
      animation: slideFadeIn 0.35s ease forwards;
    }

    .ticket-card:hover {
      background-color: var(--bg-card);
      border-color: #D2CEC4;
      box-shadow: var(--shadow-soft);
    }

    @keyframes slideFadeIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .ticket-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.85rem;
      padding-bottom: 0.75rem;
      border-bottom: 1px dashed var(--border-light);
      gap: 0.5rem;
    }

    .booking-code {
      font-family: 'Plus Jakarta Sans', monospace;
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      color: var(--accent-gold);
      background-color: var(--accent-gold-tint);
      padding: 0.25rem 0.6rem;
      border-radius: 6px;
    }

    .ticket-badges {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .status-badge {
      font-size: 0.72rem;
      font-weight: 600;
      padding: 0.22rem 0.65rem;
      border-radius: 999px;
      background-color: var(--status-green-bg);
      color: var(--status-green-text);
      border: 1px solid var(--status-green-border);
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
    }

    .status-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background-color: #10B981;
    }

    .btn-delete {
      background: transparent;
      border: 1px solid transparent;
      color: var(--text-muted);
      width: 28px;
      height: 28px;
      border-radius: 6px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition-smooth);
    }

    .btn-delete:hover {
      color: var(--danger-text);
      background-color: var(--danger-bg);
      border-color: #FECACA;
    }

    .btn-edit {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 28px;
      padding: 0 0.7rem;
      border: 1px solid var(--border-light);
      border-radius: 6px;
      background: var(--bg-card);
      color: var(--text-secondary);
      font: inherit;
      font-size: 0.72rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition-smooth);
    }

    .btn-edit:hover {
      color: var(--accent-gold-hover);
      background-color: var(--accent-gold-tint);
      border-color: var(--accent-gold);
    }

    .btn-edit:focus-visible {
      outline: 2px solid var(--accent-gold);
      outline-offset: 2px;
    }

    .ticket-body {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 1rem;
    }

    .guest-name {
      font-size: 1.025rem;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 0.15rem;
    }

    .guest-meta {
      font-size: 0.8rem;
      color: var(--text-secondary);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.45rem;
    }

    .meta-sep {
      color: var(--border-light);
    }

    .ticket-pricing {
      text-align: right;
      flex-shrink: 0;
    }

    .ticket-tier-tag {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--text-secondary);
      margin-bottom: 0.2rem;
    }

    .ticket-total-price {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--text-primary);
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 3rem 1.5rem;
      color: var(--text-muted);
      border: 1px dashed var(--border-light);
      border-radius: var(--radius-md);
    }

    .empty-state-icon {
      font-size: 2rem;
      margin-bottom: 0.5rem;
      opacity: 0.5;
    }

    /* ==========================================================================
       CUSTOM TOAST NOTIFICATION (PENGGANTI ALERT)
       ========================================================================== */
    .toast-container {
      position: fixed;
      bottom: 1.5rem;
      right: 1.5rem;
      z-index: 1000;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
      pointer-events: none;
    }

    .toast {
      background-color: var(--accent-navy);
      color: #FFFFFF;
      padding: 0.9rem 1.25rem;
      border-radius: var(--radius-sm);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
      font-size: 0.85rem;
      display: flex;
      align-items: center;
      gap: 0.65rem;
      border-left: 4px solid var(--accent-gold);
      animation: toastIn 0.3s ease forwards;
      pointer-events: auto;
    }

    @keyframes toastIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ==========================================================================
       MINIMALIST FOOTER
       ========================================================================== */
    .editorial-footer {
      text-align: center;
      margin-top: 3.5rem;
      padding-top: 1.5rem;
      border-top: 1px solid var(--border-light);
      font-size: 0.8rem;
      color: var(--text-muted);
    }

    /* ==========================================================================
       RESPONSIVE BREAKPOINTS
       ========================================================================== */
    @media (max-width: 920px) {
      .main-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .orders-list {
        max-height: none;
      }
    }

    @media (max-width: 560px) {
      body {
        padding: 1.75rem 1rem 3rem;
      }

      .panel {
        padding: 1.45rem;
      }

      .form-row {
        grid-template-columns: 1fr;
      }

      .stats-bar {
        grid-template-columns: 1fr;
        gap: 0.6rem;
      }

      .stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1rem;
      }

      .stat-label {
        margin-bottom: 0;
      }

      .list-controls {
        flex-direction: column;
      }

      .ticket-body {
        flex-direction: column;
        align-items: flex-start;
      }

      .ticket-pricing {
        text-align: left;
        width: 100%;
        padding-top: 0.65rem;
        border-top: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <!-- HEADER EDITORIAL MINIMALIS (TANPA NAVIGASI) -->
    <header class="editorial-header">
      <span class="eyebrow">Symphony &amp; Intimate Evening 2026</span>
      <h1 class="main-title">AURELIA — Atelier &amp; Concert Pass</h1>
      <p class="subtitle">Reservasi tiket eksklusif untuk pertunjukan akustik malam dan pameran seni ruang terbatas.</p>
      @if (session('success'))
        <div class="toast-container">
          <div class="toast">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>{{ session('success') }}</span>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
        </button>
          
      @endif
      @if ($errors -> any())
        @foreach( $errors->all() as $error)
          <div class="toast-container">
            <div class="toast">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-circle"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
              <span>{{ $error }}</span>
            </div>
          </div>
        @endforeach
      
      @endif
    </header>

    <!-- KONTEN UTAMA: 2 KOLOM (PEMESANAN & DAFTAR PESANAN) -->
     @php 
          
          $isEdit = isset($tiketDetail);
           $selectedCategoryId = old(
            'category_id',
            $isEdit ? $tiketDetail->category_id : $categories->first()?->id
        );
        @endphp
    <main class="main-grid">
      
      <!-- KOLOM KIRI: FORMULIR PEMESANAN TIKET -->
      <section class="panel" aria-labelledby="form-heading">
        <div class="panel-header">
          <h2 id="form-heading" class="panel-title">{{ $isEdit ? "Edit Pemesanan" : "Pemesanan Tiket" }}</h2>
          <span class="panel-step">Formulir Reservasi</span>
        </div>
        
        <!--- FORMULIR PEMESANAN --->
       
        <form id="bookingForm" method="post" action="{{ $isEdit ? route('tiket.update', $tiketDetail->id) : route('tiket.store') }}" novalidate>
          <!-- Nama Lengkap -->
          @csrf
          @if ($isEdit)
            @method('put')
          @endif
          <div class="form-group">
            <label for="customerName">Nama Lengkap Pemesan</label>
            <input type="text" id="customerName" name="customer_name" placeholder="Contoh: Nadira Kusuma" required autocomplete="name" value="{{ old('customer_name', $isEdit ? $tiketDetail->customer_name : '') }}">
          </div>

          <!-- Email -->
          <div class="form-group">
            <label for="customerEmail">Alamat Email (Pengiriman E-Ticket)</label>
            <input type="email" id="customerEmail" name="customer_email" placeholder="nadira@domain.com" required autocomplete="email" value="{{ old('customer_email', $isEdit ? $tiketDetail->customer_email : '') }}">
          </div>

          <!-- Pilihan Kategori Tiket -->
          <div class="form-group">
            <label>Kategori Tiket &amp; Akses</label>

            <div class="tier-options" id="tierOptions">

              @foreach ($categories as $category)
              <label class="tier-card active">
                <input type="radio" name="category_id"  value="{{ $category->id }}" @checked((string) $selectedCategoryId === (string) $category->id)>
                <div class="tier-info">
                  <span class="tier-name">{{ $category->name }}</span>
                  <span class="tier-desc">{{ $category->description }}</span>
                </div>
                <span class="tier-price">Rp {{ number_format($category->price, 0, ',', '.') }}</span>
              </label>
              @endforeach
            </div>
          </div>

          <!-- Tanggal Acara & Jumlah Tiket -->
          <div class="form-row">
            <div class="form-group">
              <label for="eventDate">Tanggal Pertunjukan</label>
              <input type="date" id="eventDate" name="event_date" value="{{ old('event_date', $isEdit ? $tiketDetail->event_date : '2026-12-28') }}" required>
            </div>

            <div class="form-group">
              <label for="quantity">Jumlah Tiket</label>
              <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $isEdit ? $tiketDetail->quantity : '1') }}" min="1" max="10" required>
            </div>
          </div>


          <!-- Tombol Submit -->
          <button type="submit" class="btn-submit">
            <span>{{ $isEdit ? "Update Pemesanan" : "Pesan Tiket Sekarang" }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </button>
        </form>
      </section>

      <!-- KOLOM KANAN: DAFTAR SELURUH PESANAN TIKET -->
      <section class="panel" aria-labelledby="orders-heading">
        <div class="panel-header">
          <h2 id="orders-heading" class="panel-title">Daftar Seluruh Pesanan</h2>
          <span class="panel-step">Buku Tamu &amp; Manifest</span>
        </div>

        <!-- Ringkasan Statistik Kecil (Data Dummy Statis) -->
        <div class="stats-bar">
          <div class="stat-item">
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-value" id="statOrders">4</div>
          </div>
          <div class="stat-item">
            <div class="stat-label">Tiket Terjual</div>
            <div class="stat-value" id="statTickets">8 Tiket</div>
          </div>
          <div class="stat-item">
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value gold" id="statRevenue">Rp 6.600.000</div>
          </div>
        </div>

        <!-- Pencarian & Filter Kategori -->
        <div class="list-controls">
          <input type="text" id="searchInput" class="search-input" placeholder="Cari nama pemesan atau kode booking...">
          <select id="filterTier" class="filter-select" aria-label="Filter berdasarkan kategori">
            <option value="ALL">Semua Kategori</option>
            <option value="Reguler">Reguler Pass</option>
            <option value="VIP">VIP Lounge</option>
            <option value="VVIP Backstage">VVIP &amp; Backstage</option>
          </select>
        </div>

        <!-- Daftar Kartu Pesanan Tiket (Data Dummy HTML Statis) -->
        <div class="orders-list" id="ordersList">
          @foreach ($tiket as $item)
          <article class="ticket-card">
            <div class="ticket-top">
              <div class="ticket-badges">
                <span class="status-badge">
                  <span class="status-dot"></span>
                  {{ $item->status }}
                </span>
                <a href="{{ route('tiket.edit', $item->id) }}" class="btn-edit">Edit</a>
                <form action="{{ route('tiket.delete', $item->id) }}" method="POST" style="display: inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-delete" data-id="AUR-8942" title="Batalkan / Hapus Pesanan" aria-label="Hapus pesanan">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </button>
                </form>
              </div>
            </div>
            <div class="ticket-body">
              <div>
                <h3 class="guest-name">{{ $item->customer_name }}</h3>
                <div class="guest-meta">
                  <span>{{ $item->customer_email }}</span>
                  <span class="meta-sep">•</span>
                  <span>{{ $item->event_date }}</span>
                </div>
              </div>
              
              <div class="ticket-pricing">
                <span class="ticket-tier-tag">{{ $item->quantity }}× {{ $item->category_id }}</span>
                <div class="ticket-total-price">Rp {{ number_format($item->total_price, 0, ',', '.') }}</div>
              </div>
            </div>
          </article>
          @endforeach
        </div>
      </section>

    </main>

    <!-- FOOTER MINIMALIS -->
    <footer class="editorial-footer">
      &copy; 2026 AURELIA Concert &amp; Cultural Atelier. Seluruh tiket diterbitkan secara digital.
    </footer>
  </div>

  <!-- Container Notifikasi Toast -->
  <div class="toast-container" id="toastContainer"></div>
</body>
</html>
