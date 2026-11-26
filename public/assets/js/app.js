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
  const heads = ['Lun','Mar','Mi?','Jue','Vie','S?b','Dom'];
  const periodDays = new Set();
  cycles.forEach(c => {
    if (!c.fecha_inicio) return;
    const start = new Date(c.fecha_inicio + 'T00:00:00');
    const end = new Date((c.fecha_fin || c.fecha_inicio) + 'T00:00:00');
    for (let d = new Date(start); d <= end; d.setDate(d.getDate()+1)) {
      if (d.getFullYear()===year && d.getMonth()===month) periodDays.add(d.getDate());
    }
  });
  let html = '<div class="calendar">';
  heads.forEach(h => html += `<div class="cal-head">${h}</div>`);
  let offset = (first.getDay() + 6) % 7; // Monday start
  for (let i=0;i<offset;i++) html += '<div class="cal-day empty"></div>';
  for (let day=1; day<=last.getDate(); day++) {
    const cls = periodDays.has(day) ? 'cal-day period' : 'cal-day';
    html += `<div class="${cls}">${day}</div>`;
  }
  html += '</div>';
  cal.innerHTML = html;
});
