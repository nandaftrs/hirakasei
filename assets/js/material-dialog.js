/* Hirakasei · Dialog Interaktif, Tahap 5.1 tambahan
 * Enhancement progressive: HTML percakapan tetap terbaca bila JS atau audio mati.
 * TTS via Web Speech API; file MP3/OGG/WAV/M4A lokal opsional pada assets/audio/.
 */
(function () {
    'use strict';
    const scriptUrl = document.currentScript && document.currentScript.src;
    // Root situs selalu diturunkan dari lokasi assets/js/material-dialog.js.
    const siteRoot = scriptUrl ? new URL('../../', scriptUrl) : new URL('/', location.href);
    const speech = window.speechSynthesis || null;
    const canSpeak = Boolean(speech && window.SpeechSynthesisUtterance);
    let generation = 0;
    let currentAudio = null;
    let currentElement = null;
    let currentDialog = null;
  
    function element(tag, className, text) {
      const el = document.createElement(tag);
      if (className) el.className = className;
      if (typeof text === 'string') el.textContent = text;
      return el;
    }
    function status(dialog, message) {
      const s = dialog.querySelector('.hk-dialog-status');
      if (s) s.textContent = message;
    }
    function clearHighlight() {
      if (currentElement) currentElement.classList.remove('hk-dialog-speaking');
      currentElement = null;
      if (currentDialog) currentDialog.querySelectorAll('.hk-dialog-button-play').forEach(btn => {
        btn.setAttribute('aria-pressed', 'false');
      });
      currentDialog = null;
    }
    function stop() {
      ++generation;
      if (speech) speech.cancel();
      if (currentAudio) {
        currentAudio.pause();
        currentAudio.removeAttribute('src');
        currentAudio.load();
        currentAudio = null;
      }
      clearHighlight();
    }
    function localAudioUrl(line) {
      const anchor = line.querySelector('a.hk-dialog-audio[href]');
      if (!anchor) return null;
      const raw = anchor.getAttribute('href') || '';
      if (!raw || /[\x00-\x20\\]/.test(raw)) return null;
      try {
        const url = new URL(raw, siteRoot);
        const allowedPath = new URL('assets/audio/', siteRoot);
        if (url.origin !== location.origin || !url.pathname.startsWith(allowedPath.pathname)) return null;
        if (!/\.(?:mp3|ogg|wav|m4a)$/i.test(url.pathname)) return null;
        return url.href;
      } catch (_) { return null; }
    }
    function japaneseVoice() {
      if (!canSpeak) return null;
      const voices = speech.getVoices();
      return voices.find(v => /^ja(?:-|_)/i.test(v.lang) && v.default) ||
        voices.find(v => /^ja(?:-|_)/i.test(v.lang)) || null;
    }
    function playLine(line, token, onEnd, onError) {
      if (token !== generation) return;
      const dialog = line.closest('.hk-dialog');
      const label = (line.querySelector('.hk-dialog-speaker')?.textContent || 'Pembicara').trim();
      const ja = (line.querySelector('.hk-dialog-japanese[lang="ja"]')?.textContent || '').trim();
      const url = localAudioUrl(line);
      if (!url && (!canSpeak || !ja)) { onError('Audio tidak tersedia untuk pesan ini.'); return; }
      clearHighlight();
      currentDialog = dialog;
      currentElement = line;
      line.classList.add('hk-dialog-speaking');
      const playButton = line.querySelector('.hk-dialog-button-play');
      if (playButton) playButton.setAttribute('aria-pressed', 'true');
      status(dialog, 'Memutar suara ' + label + '…');
      if (url) {
        const audio = new Audio(url);
        currentAudio = audio;
        audio.onended = () => {
          if (generation === token) { currentAudio = null; onEnd(); }
        };
        audio.onerror = () => {
          if (generation === token) { currentAudio = null; onError('File audio tidak dapat diputar. Periksa nama dan lokasi MP3.'); }
        };
        audio.play().catch(() => {
          if (generation === token) { currentAudio = null; onError('Browser menolak pemutaran audio. Klik lagi untuk mencoba.'); }
        });
        return;
      }
      try {
        const utterance = new SpeechSynthesisUtterance(ja);
        utterance.lang = 'ja-JP';
        utterance.rate = 0.87;
        utterance.pitch = 1;
        const voice = japaneseVoice();
        if (voice) utterance.voice = voice;
        utterance.onend = () => { if (generation === token) onEnd(); };
        utterance.onerror = event => {
          if (generation === token) {
            onError(event.error === 'not-allowed'
              ? 'Browser memblokir suara. Coba putar kembali.'
              : 'Suara Jepang belum tersedia atau gagal diputar pada perangkat ini.');
          }
        };
        speech.speak(utterance);
      } catch (_) { onError('Fitur suara browser tidak tersedia pada perangkat ini.'); }
    }
    function playSequence(dialog, lines) {
      stop();
      const token = generation;
      if (lines.length === 0) { status(dialog, 'Tidak ada kalimat untuk diputar.'); return; }
      let i = 0;
      const next = () => {
        if (generation !== token) return;
        if (i >= lines.length) {
          clearHighlight();
          status(dialog, 'Selesai diputar.');
          return;
        }
        const current = lines[i++];
        playLine(current, token, next, message => {
          clearHighlight();
          status(dialog, message);
        });
      };
      next();
    }
    function init(dialog) {
      if (dialog.dataset.hkReady === '1') return;
      dialog.dataset.hkReady = '1';
      const lines = [...dialog.querySelectorAll(':scope > .hk-dialog-item')];
      if (!lines.length) return;
      const toolbar = element('div', 'hk-dialog-toolbar');
      const heading = element('div', 'hk-dialog-toolbar-title');
      const chatIcon = element('i', 'fas fa-comments');
      chatIcon.setAttribute('aria-hidden','true');
      heading.append(chatIcon, document.createTextNode('Dialog Interaktif'));
      const actions = element('div', 'hk-dialog-actions');
      const playAll = element('button', 'hk-dialog-button hk-dialog-button-play', '▶ Putar Semua');
      playAll.type = 'button';
      playAll.setAttribute('aria-label', 'Putar seluruh percakapan berurutan');
      playAll.addEventListener('click', () => playSequence(dialog, lines));
      const stopAll = element('button', 'hk-dialog-button', '■ Berhenti');
      stopAll.type = 'button';
      stopAll.addEventListener('click', () => { stop(); status(dialog, 'Pemutaran dihentikan.'); });
      actions.append(playAll, stopAll);
      toolbar.append(heading, actions);
      dialog.prepend(toolbar);
      const s = element('p', 'hk-dialog-status', 'Klik tombol speaker untuk mendengarkan kalimat bahasa Jepang.');
      s.setAttribute('role', 'status');
      s.setAttribute('aria-live', 'polite');
      dialog.insertBefore(s, toolbar.nextSibling);
      lines.forEach((line, index) => {
        if (index % 2 && !line.classList.contains('hk-dialog-left') && !line.classList.contains('hk-dialog-right')) {
          line.classList.add('hk-dialog-right');
        }
        const ja = line.querySelector('.hk-dialog-japanese[lang="ja"]');
        const hasAudio = Boolean(localAudioUrl(line));
        const controls = element('div', 'hk-dialog-speech-controls');
        const button = element('button', 'hk-dialog-button hk-dialog-button-play', '🔊 Dengarkan');
        button.type = 'button';
        button.setAttribute('aria-label','Dengarkan kalimat ' + (index + 1));
        button.setAttribute('aria-pressed','false');
        button.disabled = !(hasAudio || (canSpeak && ja && ja.textContent.trim()));
        button.addEventListener('click', () => playSequence(dialog, [line]));
        controls.appendChild(button);
        line.appendChild(controls);
      });
      playAll.disabled = !lines.some(line => localAudioUrl(line) || (canSpeak && line.querySelector('.hk-dialog-japanese[lang="ja"]')?.textContent.trim()));
      if (!canSpeak && !lines.some(localAudioUrl)) {
        status(dialog, 'Browser ini tidak menyediakan audio otomatis. Teks percakapan tetap dapat dibaca.');
      }
    }
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.hk-dialog').forEach(init);
    });
    window.addEventListener('pagehide', stop);
  })();
  