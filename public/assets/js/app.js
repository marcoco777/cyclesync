// Calendario: las fases las calcula PHP (CycleCalculator) y llegan en data-phases.
// Así la vista y la predicción usan exactamente la misma lógica (SP-01/SP-02).
document.addEventListener('DOMContentLoaded', () => {
  const cal = document.getElementById('calendar');
  if (!cal) return;

  let phases = {};
  try { phases = JSON.parse(cal.dataset.phases || '{}'); } catch { phases = {}; }

  const now = new Date();
  const year = now.getFullYear();
  const month = now.getMonth();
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
});
