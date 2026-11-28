@extends('layouts.app')
@section('title','Beranda - SI-BISA')

@push('head')
<style>
/* ================================================================
   TAB MODE INPUT (Desktop: segmented pill | Mobile: grid rapi)
   ================================================================ */
.mode-tabs {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--bg-subtle);
  border: 1px solid var(--border-color);
  border-radius: var(--radius-pill);
  padding: 5px;
  margin-bottom: 1.25rem;
  max-width: 100%;
  box-sizing: border-box;
}
.mode-tab {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  padding: 0.6rem 1.15rem;
  border: 0;
  border-radius: var(--radius-pill);
  background: transparent;
  color: var(--txt-sub);
  font-size: 0.88em;
  font-weight: 600;
  font-family: inherit;
  cursor: pointer;
  transition: background var(--transition-fast), color var(--transition-fast), box-shadow var(--transition-fast), border-color var(--transition-fast);
  white-space: nowrap;
}
.mode-tab:hover {
  color: var(--txt-main);
}
.mode-tab.active {
  background: var(--bg-card);
  color: var(--primary);
  box-shadow: var(--shadow-sm);
}
.mode-tab svg { flex-shrink: 0; }
.mode-badge {
  font-size: 0.68em;
  background: var(--primary);
  color: #fff;
  border-radius: var(--radius-pill);
  padding: 0.1rem 0.45rem;
  font-weight: 700;
  letter-spacing: 0.3px;
  flex-shrink: 0;
}

/* Tampilan HP: 3 tombol tersusun rapi & lega, tidak mengumpul */
@media (max-width: 600px) {
  .mode-tabs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.55rem;
    width: 100%;
    background: transparent;
    border: 0;
    padding: 0;
    border-radius: 0;
  }
  .mode-tab {
    width: 100%;
    padding: 0.72rem 0.75rem;
    border-radius: var(--radius-md);
    border: 1.5px solid var(--border-color);
    background: var(--bg-subtle);
    font-size: 0.86em;
  }
  .mode-tab:last-child {
    grid-column: 1 / -1;
  }
  .mode-tab.active {
    background: var(--primary);
    color: #ffffff;
    border-color: var(--primary);
    box-shadow: var(--shadow-btn);
  }
  .mode-tab.active .mode-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
  }
  .player-controls-bar {
    border-radius: var(--radius-lg) !important;
    padding: 0.65rem 0.9rem !important;
  }
}

/* Trail kata real-time: scroll horizontal */
#rtWordList {
  display: flex;
  flex-wrap: nowrap;
  gap: 0.4rem;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  padding-bottom: 4px;
  min-height: 36px;
  align-items: center;
}
#rtWordList::-webkit-scrollbar { height: 3px; }
#rtWordList::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 2px; }

/* Chip animasi */
@keyframes chipIn {
  from { opacity: 0; transform: scale(0.8); }
  to   { opacity: 1; transform: scale(1); }
}
.rt-chip {
  display: inline-flex;
  align-items: center;
  gap: 3px;
  padding: 0.22rem 0.6rem;
  border-radius: var(--radius-pill);
  font-size: 0.8em;
  font-weight: 600;
  flex-shrink: 0;
  animation: chipIn 0.2s ease;
}
.rt-chip.found {
  background: #DBEAFE;
  color: var(--primary);
  border: 1px solid rgba(37,99,235,.2);
}
.rt-chip.miss {
  background: #FEF3C7;
  color: #92400e;
  border: 1px solid rgba(217,119,6,.2);
}
[data-theme="gelap"] .rt-chip.found { background: rgba(37,99,235,.2); }
[data-theme="gelap"] .rt-chip.miss  { background: rgba(217,119,6,.2); color: #fbbf24; }

/* Statistik angka */
.rt-stat-num {
  font-size: 1.5em;
  font-weight: 800;
  line-height: 1;
}
</style>
@endpush

@section('content')

<!-- Judul Halaman -->
<div style="margin-bottom: 1.5rem;">
  <h2 style="font-size: 1.7em; font-weight: 700; color: var(--txt-main); margin-bottom: 0.25rem;">
    Penerjemah Suara ke Bahasa Isyarat
  </h2>
  <p style="color: var(--txt-sub); font-size: 0.95em;">
    Pilih mode: rekam suara, real-time langsung saat bicara, atau ketik teks untuk mulai menerjemahkan ke BISINDO.
  </p>
</div>

<!-- Card Utama Input -->
<div class="card" style="padding: 1.6rem; border-radius: var(--radius-xl);">

  <!-- ===== TAB 3 PILIHAN (grid rata) ===== -->
  <div class="mode-tabs" role="tablist" aria-label="Mode Input">
    <button type="button" id="tabVoice" class="mode-tab active" role="tab" aria-selected="true">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
      <span class="mode-tab-label">Suara</span>
    </button>
    <button type="button" id="tabRealtime" class="mode-tab" role="tab" aria-selected="false">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8" fill="currentColor" stroke="none"/></svg>
      <span class="mode-tab-label">Real-time</span>
      <span class="mode-badge">BARU</span>
    </button>
    <button type="button" id="tabManual" class="mode-tab" role="tab" aria-selected="false">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="6" y1="12" x2="6.01" y2="12"/><line x1="10" y1="12" x2="10.01" y2="12"/><line x1="14" y1="12" x2="14.01" y2="12"/><line x1="7" y1="16" x2="17" y2="16"/></svg>
      <span class="mode-tab-label">Ketik Teks</span>
    </button>
  </div>

  <!-- Pilihan Bahasa Input -->
  <div style="margin-bottom: 1.2rem;">
    <label style="margin-top:0">Bahasa Input</label>
    <div style="position: relative;">
      <input type="text" value="Bahasa Indonesia" class="input-pill" disabled style="padding-right: 2.5rem; font-weight: 600; background: var(--bg-subtle);">
      <span style="position: absolute; right: 1.1rem; top: 50%; transform: translateY(-50%); color: var(--success); display: flex; align-items: center;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
      </span>
    </div>
  </div>

  <!-- ============================================================ -->
  <!-- PANEL 1: Masukan Suara                                        -->
  <!-- ============================================================ -->
  <div id="voiceSection" role="tabpanel">
    <div style="background: var(--bg-subtle); border: 1.5px solid var(--border-color); border-radius: var(--radius-lg); padding: 2rem 1.2rem; text-align: center; margin-bottom: 1.2rem;">
      <div id="micRing" style="width: 72px; height: 72px; border-radius: 50%; background: var(--bg-card); border: 2px solid var(--border-color); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: var(--shadow-sm); transition: all 0.3s ease; color: var(--txt-sub);">
        <span id="micIcon" style="display: flex; align-items: center; justify-content: center;">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
        </span>
      </div>
      <div id="status" style="font-weight: 600; color: var(--txt-sub); font-size: 1em; margin-bottom: 1.2rem;">Siap Mendengarkan ...</div>
      <div style="display: flex; justify-content: center; gap: 0.6rem; flex-wrap: wrap;">
        <button id="mulai" class="btn sec" style="padding: 0.6rem 1.3rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          <span>Mulai</span>
        </button>
        <button id="jeda" class="btn sec" disabled style="padding: 0.6rem 1.3rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
          <span>Jeda</span>
        </button>
        <button id="stop" class="btn sec" disabled style="padding: 0.6rem 1.3rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="4" width="16" height="16" rx="2"/></svg>
          <span>Stop</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ============================================================ -->
  <!-- PANEL 2: Real-time                                            -->
  <!-- ============================================================ -->
  <div id="realtimeSection" style="display: none;" role="tabpanel">

    <!-- Info banner -->
    <div style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); border: 1.5px solid #BFDBFE; border-radius: var(--radius-lg); padding: 0.9rem 1.1rem; margin-bottom: 1rem; display: flex; align-items: flex-start; gap: 0.7rem;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <div style="font-size: 0.86em; color: #1e40af; line-height: 1.5;">
        <b>Mode Real-time:</b> Bahasa isyarat langsung muncul setiap kata terdeteksi — tanpa perlu berhenti bicara dulu.
      </div>
    </div>

    <div style="background: var(--bg-subtle); border: 1.5px solid var(--border-color); border-radius: var(--radius-lg); padding: 2rem 1.2rem; text-align: center; margin-bottom: 1.2rem;">
      <!-- Mic ring -->
      <div id="rtMicRing" style="width: 72px; height: 72px; border-radius: 50%; background: var(--bg-card); border: 2px solid var(--border-color); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.8rem; box-shadow: var(--shadow-sm); transition: all 0.3s ease; color: var(--txt-sub);">
        <span id="rtMicIcon" style="display: flex; align-items: center; justify-content: center;">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
        </span>
      </div>

      <!-- Live kata -->
      <div id="rtLiveWord" style="font-size: 0.9em; color: var(--primary); font-weight: 600; min-height: 1.4em; margin-bottom: 0.4rem;"></div>

      <div id="rtStatus" style="font-weight: 600; color: var(--txt-sub); font-size: 1em; margin-bottom: 1.2rem;">Siap untuk Real-time ...</div>

      <!-- Tombol aksi -->
      <div style="display: flex; justify-content: center; gap: 0.6rem; flex-wrap: wrap;">
        <button id="rtMulai" class="btn sec" style="padding: 0.6rem 1.3rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          <span>Mulai Real-time</span>
        </button>
        <button id="rtStop" class="btn sec" disabled style="padding: 0.6rem 1.3rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="4" width="16" height="16" rx="2"/></svg>
          <span>Stop</span>
        </button>
      </div>

      <!-- Statistik -->
      <div id="rtStats" style="display:none; margin-top: 1.2rem; justify-content: center; gap: 1.5rem; flex-wrap: wrap;">
        <div style="text-align: center;">
          <div id="rtWordCount" class="rt-stat-num" style="color: var(--primary);">0</div>
          <div style="font-size: 0.75em; color: var(--txt-muted); margin-top: 2px;">Kata dideteksi</div>
        </div>
        <div style="text-align: center;">
          <div id="rtFoundCount" class="rt-stat-num" style="color: var(--success, #16a34a);">0</div>
          <div style="font-size: 0.75em; color: var(--txt-muted); margin-top: 2px;">Ditemukan</div>
        </div>
        <div style="text-align: center;">
          <div id="rtMissCount" class="rt-stat-num" style="color: #d97706;">0</div>
          <div style="font-size: 0.75em; color: var(--txt-muted); margin-top: 2px;">Belum di kamus</div>
        </div>
      </div>
    </div>

    <!-- Trail kata -->
    <div id="rtWordTrail" style="display:none; margin-bottom: 1.2rem;">
      <label style="margin-top: 0;">Kata yang sudah diterjemahkan</label>
      <div style="padding: 0.65rem; background: var(--bg-input); border: 1.5px solid var(--border-color); border-radius: var(--radius-md);">
        <div id="rtWordList"></div>
      </div>
    </div>
  </div>

  <!-- ============================================================ -->
  <!-- PANEL 3: Ketik Teks Manual                                    -->
  <!-- ============================================================ -->
  <div id="manualSection" style="display: none; margin-bottom: 1.2rem;" role="tabpanel">
    <label style="margin-top:0">Ketik Kalimat untuk Diterjemahkan</label>
    <textarea id="manualText" rows="3" placeholder="Ketik kata atau kalimat di sini (contoh: halo selamat pagi)..." style="border-radius: var(--radius-md); padding: 0.9rem; resize: vertical; width: 100%; box-sizing: border-box;"></textarea>
    <div style="margin-top: 0.8rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.6rem;">
      <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <button id="btnTerjemahManual" class="btn" style="padding: 0.6rem 1.2rem;">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          <span>Terjemahkan</span>
        </button>
        <button id="btnResetManual" class="btn sec" style="padding: 0.6rem 1.2rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
          <span>Bersihkan</span>
        </button>
      </div>
      <span style="color: var(--txt-muted); font-size: 0.82em;">Ctrl + Enter untuk kirim</span>
    </div>
  </div>

  <!-- Teks yang Dikenali (voice & manual) -->
  <div id="teksBox" style="margin-bottom: 1.2rem;">
    <label>Teks yang Dikenali</label>
    <div id="teks" style="min-height: 48px; padding: 0.8rem 1.1rem; background: var(--bg-input); border: 1.5px solid var(--border-color); border-radius: var(--radius-md); color: var(--txt-sub); font-size: 0.93em; display: flex; align-items: center;">
      Hasil ucapan akan muncul di sini ...
    </div>
  </div>

  <!-- Pilihan Bahasa Isyarat -->
  <div>
    <label>Pilihan Bahasa Isyarat</label>
    <div style="position: relative;">
      <input type="text" value="BISINDO" class="input-pill" disabled style="font-weight: 600; background: var(--bg-subtle);">
      <span style="position: absolute; right: 1.1rem; top: 50%; transform: translateY(-50%); font-size: 0.75em; background: var(--primary-light); color: var(--primary); padding: 0.2rem 0.6rem; border-radius: var(--radius-pill); font-weight: 700; letter-spacing: 0.5px;">AKTIF</span>
    </div>
  </div>

  <!-- Loading -->
  <div id="loadingIndicator" style="display:none; margin-top: 1.1rem; color: var(--primary); font-weight: 600; text-align: center;">
    <div style="display:inline-flex; align-items:center; gap:0.5rem;">
      <svg class="animate-spin" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
      <span>Memproses terjemahan BISINDO...</span>
    </div>
  </div>
</div>

<!-- Hasil Terjemahan -->
<div style="margin-top: 1.8rem;">
  <h3 style="font-size: 1.3em; font-weight: 700; color: var(--txt-main); margin-bottom: 0.8rem;">Hasil Terjemahan</h3>
  <div class="card" style="padding: 1.4rem; border-radius: var(--radius-xl);">

    <div id="teksHasilBar" style="padding: 0.75rem 1.1rem; background: var(--bg-subtle); border: 1px solid var(--border-color); border-radius: var(--radius-pill); font-weight: 600; color: var(--txt-main); margin-bottom: 0.9rem; text-align: center; font-size: 0.95em;">
      — Belum ada terjemahan aktif —
    </div>

    <div id="kata" style="font-weight: 700; min-height: 1.5em; text-align: center; color: var(--primary); font-size: 1.05em; margin-bottom: 0.4rem;"></div>

    <div id="stage" class="stage" style="border-radius: var(--radius-lg);">
      <div style="color: var(--txt-muted); text-align: center; padding: 2rem 1rem;">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:0.5rem; opacity:0.6;"><path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0"/><path d="M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2"/><path d="M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/></svg>
        <div style="font-size: 0.9em;">Visualisasi bahasa isyarat BISINDO akan ditampilkan di sini</div>
      </div>
    </div>

    <!-- Player Controls -->
    <div class="player-controls-bar" style="background: var(--bg-subtle); border: 1px solid var(--border-color); border-radius: var(--radius-pill); padding: 0.45rem 1rem; margin-top: 0.9rem; display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; flex-wrap: wrap;">
      <div style="display: flex; align-items: center; gap: 0.4rem;">
        <button id="play" class="icon-btn sm" style="width: 34px; height: 34px;" title="Putar / Jeda">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
        </button>
        <span id="videoTime" style="font-size: 0.82em; color: var(--txt-sub); font-variant-numeric: tabular-nums;">0:00 / 0:00</span>
      </div>
      <div style="display: flex; align-items: center; gap: 0.5rem;">
        <button id="prev" class="icon-btn sm" style="width: 34px; height: 34px;" title="Sebelumnya">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <span id="hitung" style="font-size: 0.88em; font-weight: 600; color: var(--txt-main);">Gerakan 0 dari 0</span>
        <button id="next" class="icon-btn sm" style="width: 34px; height: 34px;" title="Selanjutnya">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
      </div>
    </div>

    <!-- Kata tidak ditemukan -->
    <div id="notFoundBox" class="hidden" style="display:none; margin-top: 1rem; padding: 0.85rem 1.1rem; background: var(--warning-light); border: 1.5px solid var(--warning); border-radius: var(--radius-md); color: #92400e; font-size: 0.9em; align-items:flex-start; gap:0.6rem;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      <div><b>Kata belum tersedia di kamus:</b> <span id="notFoundWords"></span></div>
    </div>

    <div id="warn" class="warn" style="margin-top: 0.7rem; text-align: center;"></div>
  </div>
</div>

@push('scripts')
<script>
// ================================================================
// INISIALISASI PLAYER
// ================================================================
const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
const P  = Player($('stage'), $('kata'), $('hitung'));

let sessionId = localStorage.getItem('sibisa_session_id')
  ? parseInt(localStorage.getItem('sibisa_session_id')) : null;
let rec      = null;
let isPaused = false;
let queue    = Promise.resolve();

let rtRec           = null;
let rtActive        = false;
let rtWordCount     = 0, rtFoundCount = 0, rtMissCount = 0;
let rtUtteranceSent = {}; // jumlah kata sudah dikirim per resultIndex sesi aktif
let rtIdleTimer     = null;
let rtRestartTimer  = null;
let rtQueue         = Promise.resolve();
let rtLastInterim   = '';

$('prev').onclick = P.prev;
$('next').onclick = () => { P.playing = false; P.next(); };
$('play').onclick = P.toggle;

// ================================================================
// TAB SWITCHER
// ================================================================
const tabVoice    = $('tabVoice');
const tabRealtime = $('tabRealtime');
const tabManual   = $('tabManual');
const voiceSection    = $('voiceSection');
const realtimeSection = $('realtimeSection');
const manualSection   = $('manualSection');
const teksBox         = $('teksBox');

function stopAllRec() {
  if (rec) { try { rec.stop(); } catch(e) {} }
  if (rtRec) { try { rtRec.stop(); } catch(e) {} rtRec = null; rtActive = false; setRtUI(false); }
  isPaused = false;
  setVoiceUI(false);
}

function switchTab(mode) {
  stopAllRec();
  [tabVoice, tabRealtime, tabManual].forEach(t => {
    t.classList.remove('active');
    t.setAttribute('aria-selected', 'false');
  });
  voiceSection.style.display    = 'none';
  realtimeSection.style.display = 'none';
  manualSection.style.display   = 'none';
  teksBox.style.display         = 'block';

  if (mode === 'voice') {
    tabVoice.classList.add('active'); tabVoice.setAttribute('aria-selected','true');
    voiceSection.style.display = 'block';
  } else if (mode === 'realtime') {
    tabRealtime.classList.add('active'); tabRealtime.setAttribute('aria-selected','true');
    realtimeSection.style.display = 'block';
    teksBox.style.display = 'none';
  } else {
    tabManual.classList.add('active'); tabManual.setAttribute('aria-selected','true');
    manualSection.style.display = 'block';
    setTimeout(() => $('manualText').focus(), 50);
  }
}

tabVoice.onclick    = () => switchTab('voice');
tabRealtime.onclick = () => switchTab('realtime');
tabManual.onclick   = () => switchTab('manual');

// ================================================================
// SVG MIC ICONS
// ================================================================
const SVG_MIC_IDLE   = '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>';
const SVG_MIC_ACTIVE = '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>';
const SVG_MIC_PAUSED = '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';

// ================================================================
// MODE 1: MASUKAN SUARA (batch)
// ================================================================
function setVoiceUI(listening, paused = false) {
  $('mulai').disabled = listening && !paused;
  $('jeda').disabled  = !listening;
  $('stop').disabled  = !listening && !paused;
  const ring = $('micRing');
  if (listening && !paused) {
    $('status').textContent = 'Mendengarkan ucapan Anda...';
    $('status').style.color = 'var(--primary)';
    $('micIcon').innerHTML  = SVG_MIC_ACTIVE;
    ring.style.borderColor  = 'var(--primary)';
    ring.style.animation    = 'pulseMic 1.8s infinite';
  } else if (paused) {
    $('status').textContent = 'Perekaman dijeda';
    $('status').style.color = 'var(--warning)';
    $('micIcon').innerHTML  = SVG_MIC_PAUSED;
    ring.style.borderColor  = 'var(--warning)';
    ring.style.animation    = 'none';
  } else {
    $('status').textContent = 'Siap Mendengarkan ...';
    $('status').style.color = 'var(--txt-sub)';
    $('micIcon').innerHTML  = SVG_MIC_IDLE;
    ring.style.borderColor  = 'var(--border-color)';
    ring.style.animation    = 'none';
  }
}

if (!SR) {
  $('warn').textContent = 'Browser tidak mendukung Web Speech API. Gunakan Google Chrome. Mode dialihkan ke Ketik Teks.';
  $('mulai').disabled = true;
  $('rtMulai').disabled = true;
  switchTab('manual');
} else {
  try {
    rec = new SR();
    rec.lang = 'id-ID';
    rec.continuous = true;
    rec.interimResults = true;

    rec.onresult = e => {
      let interim = '';
      for (let i = e.resultIndex; i < e.results.length; i++) {
        const r = e.results[i];
        if (r.isFinal) {
          const t = r[0].transcript.trim();
          $('teks').textContent = t;
          queue = queue.then(() => kirim(t, r[0].confidence));
        } else {
          interim += r[0].transcript;
        }
      }
      if (interim) $('teks').textContent = interim + ' ...';
    };

    rec.onerror = e => {
      if (['not-allowed','service-not-allowed'].includes(e.error)) {
        $('warn').textContent = 'Izin mikrofon ditolak. Aktifkan izin atau gunakan tab Ketik Teks.';
      } else if (e.error !== 'no-speech') {
        $('warn').textContent = 'Error pengenalan suara: ' + e.error;
      }
      setVoiceUI(false);
    };

    rec.onend = () => { if (!isPaused) setVoiceUI(false); };

    $('mulai').onclick = () => {
      $('warn').textContent = ''; isPaused = false;
      try { rec.start(); setVoiceUI(true); } catch(err) { setVoiceUI(false); }
    };
    $('jeda').onclick = () => {
      if (rec) { rec.stop(); isPaused = true; setVoiceUI(true, true); }
    };
    $('stop').onclick = () => {
      if (rec) rec.stop(); isPaused = false; setVoiceUI(false);
    };
  } catch(err) { switchTab('manual'); }
}

// ================================================================
// MODE 2: REAL-TIME (Desktop & Mobile Browser Friendly)
// ================================================================
function setRtUI(active) {
  $('rtMulai').disabled = active;
  $('rtStop').disabled  = !active;
  const ring = $('rtMicRing');
  if (active) {
    $('rtStatus').textContent      = 'Mendengarkan secara real-time...';
    $('rtStatus').style.color      = 'var(--primary)';
    $('rtMicIcon').innerHTML       = SVG_MIC_ACTIVE;
    ring.style.borderColor         = 'var(--primary)';
    ring.style.animation           = 'pulseMic 1.8s infinite';
    $('rtStats').style.display     = 'flex';
    $('rtWordTrail').style.display = 'block';
  } else {
    $('rtStatus').textContent      = rtWordCount > 0 ? `Selesai — ${rtWordCount} kata dideteksi` : 'Siap untuk Real-time ...';
    $('rtStatus').style.color      = 'var(--txt-sub)';
    $('rtMicIcon').innerHTML       = SVG_MIC_IDLE;
    ring.style.borderColor         = 'var(--border-color)';
    ring.style.animation           = 'none';
    $('rtLiveWord').textContent    = '';
  }
}

function rtReset() {
  clearTimeout(rtIdleTimer);
  clearTimeout(rtRestartTimer);
  rtWordCount = rtFoundCount = rtMissCount = 0;
  rtUtteranceSent = {};
  rtLastInterim = '';
  $('rtWordCount').textContent   = '0';
  $('rtFoundCount').textContent  = '0';
  $('rtMissCount').textContent   = '0';
  $('rtWordList').innerHTML      = '';
  $('rtStats').style.display     = 'none';
  $('rtWordTrail').style.display = 'none';
  $('rtLiveWord').textContent    = '';
  P.clear();
  $('teksHasilBar').textContent  = '— Belum ada terjemahan aktif —';
}

function addChip(kata, found) {
  const c = document.createElement('span');
  c.className = 'rt-chip ' + (found ? 'found' : 'miss');
  c.textContent = kata;
  $('rtWordList').appendChild(c);
  $('rtWordList').scrollLeft = $('rtWordList').scrollWidth;
}

async function rtKirimKata(kata) {
  if (!kata || kata.length < 2) return;
  rtWordCount++;
  $('rtWordCount').textContent  = rtWordCount;
  $('rtLiveWord').textContent   = `Memproses: "${kata}"`;
  $('teksHasilBar').textContent = `"${kata}"`;
  try {
    const d = await api('/api/translate', {
      method: 'POST',
      json: { text: kata, confidence: null, session_id: sessionId, simpan: S.simpan }
    });
    if (d.session_id) {
      sessionId = d.session_id;
      localStorage.setItem('sibisa_session_id', sessionId);
    }
    const found = (d.items || []).filter(i => i.found);
    if (found.length > 0) {
      rtFoundCount++;
      $('rtFoundCount').textContent = rtFoundCount;
      addChip(kata, true);
      P.add(found);
    } else {
      rtMissCount++;
      $('rtMissCount').textContent = rtMissCount;
      addChip(kata, false);
    }
  } catch(e) {
    addChip(kata, false);
  } finally {
    if ($('rtLiveWord').textContent === `Memproses: "${kata}"`)
      $('rtLiveWord').textContent = '';
  }
}

function tokenize(text) {
  return text.toLowerCase().replace(/[^\w\s]/g,' ').split(/\s+/).filter(w => w.length >= 2);
}

function rtEnqueueWords(resultIdx, words, uptoCount) {
  const already = rtUtteranceSent[resultIdx] || 0;
  if (uptoCount <= already) return;
  for (let wi = already; wi < uptoCount; wi++) {
    const w = words[wi];
    rtQueue = rtQueue.then(() => rtKirimKata(w));
  }
  rtUtteranceSent[resultIdx] = uptoCount;
}

function rtStartSession() {
  if (!rtActive || !SR) return;
  rtUtteranceSent = {};
  try {
    rtRec = new SR();
    rtRec.lang = 'id-ID';
    rtRec.continuous = true;
    rtRec.interimResults = true;

    rtRec.onresult = e => {
      clearTimeout(rtIdleTimer);
      for (let i = e.resultIndex; i < e.results.length; i++) {
        const res  = e.results[i];
        const text = (res[0]?.transcript || '').trim();
        if (!text) continue;

        const words = tokenize(text);
        if (words.length === 0) continue;

        if (res.isFinal) {
          $('rtLiveWord').textContent = '';
          rtLastInterim = '';
          rtEnqueueWords(i, words, words.length);
        } else {
          const last = words[words.length - 1];
          if (last !== rtLastInterim) {
            rtLastInterim = last;
            $('rtLiveWord').textContent = `Mendengar: "${last}"`;
          }
          // Kirim semua kata lengkap sebelum kata terakhir
          if (words.length > 1) {
            rtEnqueueWords(i, words, words.length - 1);
          }
          // Fallback HP: jika user jeda 850ms pada kata terakhir sebelum isFinal, langsung terjemahkan
          const snapIdx   = i;
          const snapWords = words.slice();
          rtIdleTimer = setTimeout(() => {
            if (rtActive) rtEnqueueWords(snapIdx, snapWords, snapWords.length);
          }, 850);
        }
      }
    };

    rtRec.onerror = e => {
      if (['not-allowed', 'service-not-allowed'].includes(e.error)) {
        $('warn').textContent = 'Izin mikrofon ditolak atau butuh HTTPS di HP. Aktifkan izin mikrofon lalu coba lagi.';
        rtActive = false;
        setRtUI(false);
      } else if (e.error === 'audio-capture') {
        $('warn').textContent = 'Mikrofon tidak ditemukan atau sedang dipakai aplikasi lain.';
        rtActive = false;
        setRtUI(false);
      } else if (!['no-speech', 'aborted'].includes(e.error)) {
        $('warn').textContent = 'Error real-time: ' + e.error;
      }
    };

    rtRec.onend = () => {
      clearTimeout(rtIdleTimer);
      if (rtActive) {
        // Jeda singkat 180ms sebelum restart agar tidak kena InvalidStateError di Chrome Android
        clearTimeout(rtRestartTimer);
        rtRestartTimer = setTimeout(() => {
          if (rtActive) rtStartSession();
        }, 180);
      }
    };

    rtRec.start();
  } catch(err) {
    rtActive = false;
    $('warn').textContent = 'Gagal memulai real-time: ' + (err.message || err);
    setRtUI(false);
  }
}

if (SR) {
  $('rtMulai').onclick = () => {
    if (rtActive) return;
    $('warn').textContent = '';
    rtReset();
    rtActive = true;
    setRtUI(true);
    rtStartSession();
  };

  $('rtStop').onclick = () => {
    rtActive = false;
    clearTimeout(rtIdleTimer);
    clearTimeout(rtRestartTimer);
    if (rtRec) { try { rtRec.stop(); } catch(e) {} rtRec = null; }
    setRtUI(false);
  };
}

// ================================================================
// MODE 3: KETIK TEKS MANUAL
// ================================================================
$('btnTerjemahManual').onclick = () => {
  const text = $('manualText').value.trim();
  if (!text) { $('warn').textContent = 'Silakan ketik kalimat terlebih dahulu.'; return; }
  $('teks').textContent = text;
  kirim(text, null);
};

$('btnResetManual').onclick = () => {
  $('manualText').value = '';
  $('warn').textContent = '';
  $('notFoundBox').classList.add('hidden');
  $('notFoundBox').style.display = 'none';
  $('notFoundWords').textContent = '';
  P.clear();
};

$('manualText').addEventListener('keydown', e => {
  if (e.key === 'Enter' && e.ctrlKey) { e.preventDefault(); $('btnTerjemahManual').click(); }
});

// ================================================================
// API TRANSLATE (voice & manual)
// ================================================================
async function kirim(text, confidence) {
  if (!text) return;
  $('warn').textContent = '';
  $('notFoundBox').classList.add('hidden');
  $('notFoundBox').style.display = 'none';
  $('notFoundWords').textContent = '';
  $('loadingIndicator').style.display = 'block';
  $('teksHasilBar').textContent = '"' + text + '"';
  try {
    const d = await api('/api/translate', {
      method: 'POST',
      json: { text, confidence, session_id: sessionId, simpan: S.simpan }
    });
    if (d.session_id) {
      sessionId = d.session_id;
      localStorage.setItem('sibisa_session_id', sessionId);
    }
    if (d.tidak_ditemukan?.length > 0) {
      $('notFoundWords').textContent = d.tidak_ditemukan.join(', ');
      $('notFoundBox').classList.remove('hidden');
      $('notFoundBox').style.display = 'flex';
    }
    const found = (d.items || []).filter(i => i.found);
    if (found.length > 0) {
      P.clear(); P.add(found);
    } else {
      $('stage').innerHTML = '<div style="color:var(--txt-muted);text-align:center;padding:2rem 1rem;"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:0.4rem;color:var(--warning);"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg><div style="font-size:0.9em;">Kata belum tersedia di kamus BISINDO</div></div>';
      $('kata').textContent   = text;
      $('hitung').textContent = 'Gerakan 0 dari 0';
    }
  } catch(e) {
    $('warn').textContent = 'Gagal memproses terjemahan: ' + e.message;
  } finally {
    $('loadingIndicator').style.display = 'none';
  }
}
</script>
@endpush
@endsection
