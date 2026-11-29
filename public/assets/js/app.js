document.addEventListener('DOMContentLoaded', () => {
  const cal = document.getElementById('calendar');
  if (!cal) return;
  let cycles = [];
  try { cycles = JSON.parse(cal.dataset.cycles || '[]'); } catch { cycles = []; }
  const now = new Date();
  const year = now.getFullYear();
  const month = now.getMonth();
  const first = new Date(year, month, 1);
  const last = new Date(year, month + 1, 0);
  const heads = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];

  const toDate = (s) => new Date(s + 'T00:00:00');
  const sameOrBefore = (a, b) => a.getTime() <= b.getTime();
  const inMonth = (d) => d.getFullYear() === year && d.getMonth() === month;

  // Use the latest cycle start that is on/before each day as reference.
  const sorted = [...cycles].filter(c => c.fecha_inicio).sort((a,b) => a.fecha_inicio.localeCompare(b.fecha_inicio));
  const periodDays = new Set();
  const phaseByDay = new Map(); // day -> phase class

  const phaseForDay = (dayDate) => {
    let ref = null;
    for (const c of sorted) {
      const s = toDate(c.fecha_inicio);
      if (sameOrBefore(s, dayDate)) ref = c; else break;
    }
    if (!ref) return null;
    const start = toDate(ref.fecha_inicio);
    const diff = Math.floor((dayDate - start) / 86400000);
    if (diff < 0) return null;
    const len = Math.max(15, Math.min(60, parseInt(ref.duracion_ciclo_dias || 28, 10) || 28));
    const dayInCycle = (diff % len) + 1;
    const periodLen = Math.max(1, Math.min(10, parseInt(ref.duracion_dias || 5, 10) || 5));

    // Registered period range wins as menstrual.
    if (ref.fecha_fin) {
      const end = toDate(ref.fecha_fin);
      if (dayDate >= start && dayDate <= end) return 'phase-menstrual';
    } else if (dayInCycle <= periodLen) {
      return 'phase-menstrual';
    }

    // Provisional phase estimate (SP-02 pending).
    const ovulation = len - 14; // approx
    if (dayInCycle <= periodLen) return 'phase-menstrual';
    if (dayInCycle < ovulation) return 'phase-folicular';
    if (dayInCycle === ovulation) return 'phase-ovulacion';
    return 'phase-lutea';
  };

  cycles.forEach(c => {
    if (!c.fecha_inicio) return;
    const start = toDate(c.fecha_inicio);
    const end = toDate(c.fecha_fin || c.fecha_inicio);
    for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
      if (inMonth(d)) periodDays.add(d.getDate());
    }
  });

  for (let day = 1; day <= last.getDate(); day++) {
    const d = new Date(year, month, day);
    const phase = phaseForDay(d);
    if (phase) phaseByDay.set(day, phase);
    if (periodDays.has(day)) phaseByDay.set(day, 'phase-menstrual');
  }

  let html = '<div class="calendar">';
  heads.forEach(h => html += `<div class="cal-head">${h}</div>`);
  let offset = (first.getDay() + 6) % 7; // Monday start
  for (let i = 0; i < offset; i++) html += '<div class="cal-day empty"></div>';
  for (let day = 1; day <= last.getDate(); day++) {
    const phaseClass = phaseByDay.get(day) || '';
    html += `<div class="cal-day ${phaseClass}">${day}</div>`;
  }
  html += '</div>';
  cal.innerHTML = html;
});
