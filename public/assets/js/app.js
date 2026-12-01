// Calendario: las fases las calcula PHP (CycleCalculator) y llegan en data-phases.
// Así la vista y la predicción usan exactamente la misma lógica (SP-01/SP-02).
document.addEventListener('DOMContentLoaded', () => {
  const cal = document.getElementById('calendar');
  if (cal) {
    let phases = {};
    try { phases = JSON.parse(cal.dataset.phases || '{}'); } catch { phases = {}; }

    const now = new Date();
    const year = parseInt(cal.dataset.year || String(now.getFullYear()), 10);
    const month = parseInt(cal.dataset.month || String(now.getMonth() + 1), 10) - 1; // JS: 0-based
    const first = new Date(year, month, 1);
    const last = new Date(year, month + 1, 0);
    const heads = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
    const classForPhase = {
      'Menstrual': 'phase-menstrual',
      'Folicular': 'phase-folicular',
      'Ovulación': 'phase-ovulacion',
      'Lútea': 'phase-lutea'
    };

    let html = '<div class="calendar">';
    heads.forEach(h => { html += `<div class="cal-head">${h}</div>`; });

    const offset = (first.getDay() + 6) % 7; // Lunes como primer día
    for (let i = 0; i < offset; i++) html += '<div class="cal-day empty"></div>';

    for (let day = 1; day <= last.getDate(); day++) {
      const phase = phases[String(day)] || phases[day] || '';
      const cssClass = classForPhase[phase] || '';
      const title = phase ? ` title="${phase}"` : '';
      html += `<div class="cal-day ${cssClass}"${title}>${day}</div>`;
    }
    html += '</div>';
    cal.innerHTML = html;
  }

  // Conserva borradores de formularios de ciclos/síntomas para que guardar uno
  // no borre lo que la usuaria está escribiendo en el otro.
  document.querySelectorAll('form[data-draft]').forEach((form) => {
    const key = `cyclesync:draft:${location.pathname}:${form.dataset.draft}`;
    const fields = Array.from(form.querySelectorAll('input, textarea, select')).filter((el) => {
      if (!el.name || el.name === '_csrf') return false;
      if (el.type === 'submit' || el.type === 'button' || el.type === 'file') return false;
      return true;
    });

    try {
      const saved = JSON.parse(localStorage.getItem(key) || '{}');
      fields.forEach((el) => {
        if (!(el.name in saved)) return;
        if (el.type === 'checkbox' || el.type === 'radio') {
          el.checked = Boolean(saved[el.name]);
        } else if (el.value === '') {
          el.value = saved[el.name];
        }
      });
    } catch { /* ignore malformed draft */ }

    const persist = () => {
      const data = {};
      fields.forEach((el) => {
        data[el.name] = (el.type === 'checkbox' || el.type === 'radio') ? el.checked : el.value;
      });
      try { localStorage.setItem(key, JSON.stringify(data)); } catch { /* ignore quota */ }
    };

    form.addEventListener('input', persist);
    form.addEventListener('change', persist);
    form.addEventListener('submit', () => { try { localStorage.removeItem(key); } catch { /* ignore */ } });
  });
});
