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
  gap: 0.5rem;
  padding: 0.62rem 1.25rem;
  border: 0;
  border-radius: var(--radius-pill);
  background: transparent;
  color: var(--txt-sub);
  font-size: 0.88em;
  font-weight: 600;
  font-family: inherit;
  line-height: 1;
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
.mode-tab svg {
  display: block;
  flex-shrink: 0;
}

/* Voice Recorder UI */
.voice-recorder-box {
  background: var(--bg-subtle);
  border: 1.5px solid var(--border-color);
  border-radius: var(--radius-lg);
  padding: 1.8rem 1.2rem;
  text-align: center;
  margin-bottom: 1.2rem;
  transition: border-color var(--transition-fast);
}
.voice-recorder-box.recording {
  border-color: rgba(37, 99, 235, 0.45);
}
.voice-wave-bars {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  height: 22px;
  margin-bottom: 0.55rem;
}
.voice-wave-bars span {
  width: 3.5px;
  height: 6px;
  border-radius: 999px;
  background: var(--border-color);
  transition: background-color var(--transition-fast), height var(--transition-fast);
}
.voice-recorder-box.recording .voice-wave-bars span {
  background: var(--primary);
  animation: eqPulse 0.9s ease-in-out infinite;
}
.voice-recorder-box.recording .voice-wave-bars span:nth-child(2) { animation-delay: 0.12s; }
.voice-recorder-box.recording .voice-wave-bars span:nth-child(3) { animation-delay: 0.24s; }
.voice-recorder-box.recording .voice-wave-bars span:nth-child(4) { animation-delay: 0.36s; }
.voice-recorder-box.recording .voice-wave-bars span:nth-child(5) { animation-delay: 0.18s; }
.voice-recorder-box.paused .voice-wave-bars span {
  background: var(--warning);
  height: 8px;
}
@keyframes eqPulse {
  0%, 100% { height: 6px; opacity: 0.55; }
  50% { height: 20px; opacity: 1; }
}
.rec-timer {
  font-size: 0.84em;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
  color: var(--txt-muted);
  letter-spacing: 0.5px;
  margin-bottom: 0.35rem;
}
.voice-recorder-box.recording .rec-timer {
  color: var(--primary);
}
.voice-recorder-box.paused .rec-timer {
  color: var(--warning);
}

/* Tampilan HP: 2 tombol tersusun rapi & lega */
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
  .mode-tab.active {
    background: var(--primary);
    color: #ffffff;
    border-color: var(--primary);
    box-shadow: var(--shadow-btn);
  }
  .player-controls-bar {
    border-radius: var(--radius-lg) !important;
    padding: 0.65rem 0.9rem !important;
  }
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
    Pilih mode: rekam suara atau ketik teks untuk mulai menerjemahkan ke BISINDO.
  </p>
</div>

<!-- Card Utama Input -->
<div class="card" style="padding: 1.6rem; border-radius: var(--radius-xl);">

  <!-- ===== TAB 2 PILIHAN ===== -->
  <div class="mode-tabs" role="tablist" aria-label="Mode Input">
    <button type="button" id="tabVoice" class="mode-tab active" role="tab" aria-selected="true">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
      <span class="mode-tab-label">Suara</span>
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
    <div id="voiceRecorderBox" class="voice-recorder-box">
      <div id="micRing" style="width: 72px; height: 72px; border-radius: 50%; background: var(--bg-card); border: 2px solid var(--border-color); display: flex; align-items: center; justify-content: center; margin: 0 auto 0.85rem; box-shadow: var(--shadow-sm); transition: all 0.3s ease; color: var(--txt-sub);">
        <span id="micIcon" style="display: flex; align-items: center; justify-content: center;">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
        </span>
      </div>
      <div class="voice-wave-bars" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span>
      </div>
      <div id="recTimer" class="rec-timer">00:00</div>
      <div id="status" style="font-weight: 600; color: var(--txt-sub); font-size: 0.96em; margin-bottom: 1.2rem;">Siap Mendengarkan ...</div>
      <div id="voiceWarn" class="hidden" style="display:none; margin: 0 auto 1rem; max-width: 480px; padding: 0.75rem 1rem; background: var(--danger-light); border: 1px solid rgba(239,68,68,0.35); border-radius: var(--radius-md); color: var(--danger); font-size: 0.88em; font-weight: 600; text-align: left; align-items: flex-start; gap: 0.55rem;">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span id="voiceWarnText"></span>
      </div>
      <div style="display: flex; justify-content: center; gap: 0.55rem; flex-wrap: wrap;">
        <button id="mulai" class="btn" style="padding: 0.6rem 1.3rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          <span>Mulai</span>
        </button>
        <button id="jeda" class="btn sec" disabled style="padding: 0.6rem 1.2rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
          <span>Jeda</span>
        </button>
        <button id="stop" class="btn sec" disabled style="padding: 0.6rem 1.2rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="4" width="16" height="16" rx="2"/></svg>
          <span>Stop</span>
        </button>
        <button id="resetSuara" type="button" class="btn sec" style="padding: 0.6rem 1.2rem;">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
          <span>Reset</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ============================================================ -->
  <!-- PANEL 2: Ketik Teks Manual                                    -->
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
    <div id="teks" style="min-height: 48px; padding: 0.8rem 1.1rem; background: var(--bg-page); border: 1px dashed var(--border-color); border-radius: var(--radius-md); color: var(--txt-muted); opacity: 0.78; font-size: 0.93em; display: flex; align-items: center; cursor: default; user-select: text;">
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
let rec       = null;
let isPaused  = false;
let queue     = Promise.resolve();
let recSecs   = 0;
let recIntv   = null;

function fmtRecTime(sec) {
  const m = String(Math.floor(sec / 60)).padStart(2, '0');
  const s = String(sec % 60).padStart(2, '0');
  return `${m}:${s}`;
}

function startRecTimer(reset = false) {
  clearInterval(recIntv);
  if (reset) {
    recSecs = 0;
    $('recTimer').textContent = '00:00';
  }
  recIntv = setInterval(() => {
    recSecs++;
    $('recTimer').textContent = fmtRecTime(recSecs);
  }, 1000);
}

function stopRecTimer(reset = false) {
  clearInterval(recIntv);
  recIntv = null;
  if (reset) {
    recSecs = 0;
    $('recTimer').textContent = '00:00';
  }
}

$('prev').onclick = P.prev;
$('next').onclick = () => { P.playing = false; P.next(); };
$('play').onclick = P.toggle;

// ================================================================
// TAB SWITCHER
// ================================================================
const tabVoice      = $('tabVoice');
const tabManual     = $('tabManual');
const voiceSection  = $('voiceSection');
const manualSection = $('manualSection');

function stopAllRec() {
  if (rec) { try { rec.stop(); } catch(e) {} }
  isPaused = false;
  setVoiceUI(false);
}

function switchTab(mode) {
  stopAllRec();
  [tabVoice, tabManual].forEach(t => {
    t.classList.remove('active');
    t.setAttribute('aria-selected', 'false');
  });
  voiceSection.style.display  = 'none';
  manualSection.style.display = 'none';

  if (mode === 'voice') {
    tabVoice.classList.add('active'); tabVoice.setAttribute('aria-selected','true');
    voiceSection.style.display = 'block';
  } else {
    tabManual.classList.add('active'); tabManual.setAttribute('aria-selected','true');
    manualSection.style.display = 'block';
    setTimeout(() => $('manualText').focus(), 50);
  }
}

tabVoice.onclick  = () => switchTab('voice');
tabManual.onclick = () => switchTab('manual');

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
  $('jeda').disabled  = !listening || paused;
  $('stop').disabled  = !listening && !paused;
  const ring = $('micRing');
  const box  = $('voiceRecorderBox');
  box.classList.remove('recording', 'paused');
  if (listening && !paused) {
    box.classList.add('recording');
    $('status').textContent = 'Mendengarkan ucapan Anda...';
    $('status').style.color = 'var(--primary)';
    $('micIcon').innerHTML  = SVG_MIC_ACTIVE;
    ring.style.borderColor  = 'var(--primary)';
    ring.style.animation    = 'pulseMic 1.8s infinite';
  } else if (paused) {
    box.classList.add('paused');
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

function showVoiceWarn(msg) {
  $('warn').textContent = msg || '';
  const box = $('voiceWarn');
  const txt = $('voiceWarnText');
  if (!box || !txt) return;
  if (msg) {
    txt.textContent = msg;
    box.classList.remove('hidden');
    box.style.display = 'flex';
  } else {
    txt.textContent = '';
    box.classList.add('hidden');
    box.style.display = 'none';
  }
}

if (!SR) {
  showVoiceWarn('Browser tidak mendukung Web Speech API. Gunakan Google Chrome. Mode dialihkan ke Ketik Teks.');
  $('mulai').disabled = true;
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
          $('teks').style.color = 'var(--txt-main)';
          $('teks').style.opacity = '1';
          queue = queue.then(() => kirim(t, r[0].confidence));
        } else {
          interim += r[0].transcript;
        }
      }
      if (interim) {
        $('teks').textContent = interim + ' ...';
        $('teks').style.color = 'var(--txt-sub)';
        $('teks').style.opacity = '1';
      }
    };

    rec.onerror = e => {
      if (['not-allowed','service-not-allowed'].includes(e.error)) {
        showVoiceWarn('Izin mikrofon ditolak. Aktifkan izin mikrofon di pengaturan browser atau gunakan tab Ketik Teks.');
      } else if (e.error === 'audio-capture') {
        showVoiceWarn('Mikrofon tidak ditemukan atau sedang dipakai aplikasi lain.');
      } else if (e.error !== 'no-speech') {
        showVoiceWarn('Error pengenalan suara: ' + e.error);
      }
      stopRecTimer(false);
      setVoiceUI(false);
    };

    rec.onend = () => {
      if (!isPaused) {
        stopRecTimer(false);
        setVoiceUI(false);
      }
    };

    $('mulai').onclick = async () => {
      showVoiceWarn('');
      const wasPaused = isPaused;

      // Pastikan izin mikrofon dicek/diminta secara eksplisit agar penolakan langsung terdeteksi
      if (navigator.permissions && navigator.permissions.query) {
        try {
          const perm = await navigator.permissions.query({ name: 'microphone' });
          if (perm.state === 'denied') {
            showVoiceWarn('Izin mikrofon ditolak. Aktifkan izin mikrofon di ikon gembok/pengaturan browser atau gunakan tab Ketik Teks.');
            setVoiceUI(false);
            return;
          }
        } catch(e) {}
      }

      if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        try {
          const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
          stream.getTracks().forEach(t => t.stop());
        } catch(err) {
          if (err && ['NotAllowedError', 'PermissionDeniedError', 'SecurityError'].includes(err.name)) {
            showVoiceWarn('Izin mikrofon ditolak. Aktifkan izin mikrofon di pengaturan browser atau gunakan tab Ketik Teks.');
          } else {
            showVoiceWarn('Gagal mengakses mikrofon: ' + (err?.message || 'Periksa perangkat audio Anda.'));
          }
          setVoiceUI(false);
          return;
        }
      }

      isPaused = false;
      try {
        rec.start();
        setVoiceUI(true);
        startRecTimer(!wasPaused);
      } catch(err) {
        stopRecTimer(false);
        setVoiceUI(false);
        showVoiceWarn('Gagal memulai pengenalan suara: ' + (err?.message || err));
      }
    };
    $('jeda').onclick = () => {
      if (rec) {
        rec.stop();
        isPaused = true;
        stopRecTimer(false);
        setVoiceUI(true, true);
      }
    };
    $('stop').onclick = () => {
      if (rec) rec.stop();
      isPaused = false;
      stopRecTimer(false);
      setVoiceUI(false);
    };
  } catch(err) { switchTab('manual'); }
}

$('resetSuara').onclick = () => {
  if (rec) { try { rec.stop(); } catch(e) {} }
  isPaused = false;
  stopRecTimer(true);
  setVoiceUI(false);
  $('teks').textContent = 'Hasil ucapan akan muncul di sini ...';
  $('teks').style.color = 'var(--txt-muted)';
  $('teks').style.opacity = '0.78';
  $('teksHasilBar').textContent = '— Belum ada terjemahan aktif —';
  showVoiceWarn('');
  $('notFoundBox').classList.add('hidden');
  $('notFoundBox').style.display = 'none';
  $('notFoundWords').textContent = '';
  P.clear();
};

// ================================================================
// MODE 2: KETIK TEKS MANUAL
// ================================================================
$('btnTerjemahManual').onclick = () => {
  const text = $('manualText').value.trim();
  if (!text) { $('warn').textContent = 'Silakan ketik kalimat terlebih dahulu.'; return; }
  $('teks').textContent = text;
  $('teks').style.color = 'var(--txt-main)';
  $('teks').style.opacity = '1';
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
