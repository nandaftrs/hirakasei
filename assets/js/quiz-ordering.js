/* Hirakasei 5.2.1 — Susun Kalimat. Mendukung klik/tap, drag, dan keyboard. */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.hk-ordering').forEach((root) => {
      const pool = root.querySelector('.hk-ordering-pool');
      const target = root.querySelector('.hk-ordering-target');
      const hidden = root.querySelector('.hk-ordering-inputs');
      const counter = root.querySelector('.hk-ordering-count');
      const reset = root.querySelector('.hk-ordering-reset');
      const qid = root.dataset.questionId;
      if (!pool || !target || !hidden || !qid) return;
      const total = root.querySelectorAll('.hk-ordering-token').length;
  
      function sync() {
        hidden.replaceChildren();
        Array.from(target.querySelectorAll('.hk-ordering-token')).forEach((item) => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = `answers[${qid}][]`;
          input.value = item.dataset.tokenIndex;
          hidden.appendChild(input);
        });
        if (counter) counter.textContent = `${target.querySelectorAll('.hk-ordering-token').length} / ${total} kata disusun`;
      }
      // Klik adalah fallback untuk layar sentuh/keyboard. Tombol secara semantik dapat difokus.
      root.addEventListener('click', (event) => {
        const item = event.target.closest('.hk-ordering-token');
        if (!item || !root.contains(item)) return;
        (target.contains(item) ? pool : target).appendChild(item);
        sync();
      });
      if (reset) reset.addEventListener('click', () => {
        Array.from(target.querySelectorAll('.hk-ordering-token')).forEach((item) => pool.appendChild(item));
        sync();
      });
      root.addEventListener('dragstart', (event) => {
        const item = event.target.closest('.hk-ordering-token');
        if (!item || !event.dataTransfer) return;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', item.dataset.tokenIndex);
      });
      [pool, target].forEach(zone => {
        zone.addEventListener('dragover', event => event.preventDefault());
        zone.addEventListener('drop', (event) => {
          event.preventDefault();
          if (!event.dataTransfer) return;
          const index = event.dataTransfer.getData('text/plain');
          const item = Array.from(root.querySelectorAll('.hk-ordering-token'))
            .find(button => button.dataset.tokenIndex === index);
          if (!item) return;
          const beforeItem = event.target.closest('.hk-ordering-token');
          if (beforeItem && zone.contains(beforeItem) && beforeItem !== item) {
            zone.insertBefore(item, beforeItem);
          } else {
            zone.appendChild(item);
          }
          sync();
        });
      });
      sync();
    });
  });
  