@extends('layouts.app')
@section('title', 'Kalender Acara')
@section('page-title', 'Kalender')

@section('content')

{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Kalender Acara</h2>
        <p class="text-gray-500 text-sm mt-1">Tampilan visual semua acara kampus</p>
    </div>
    <a href="{{ route('events.create') }}"
       class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
        <i class="fa-solid fa-plus"></i> Buat Acara
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-5">

    {{-- ── Kalender (dark card) ──────────────────────────────── --}}
    <div class="lg:col-span-3 rounded-2xl overflow-hidden shadow-xl" style="background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);">

        {{-- Header bar --}}
        <div class="px-6 pt-5 pb-4" style="background: linear-gradient(135deg, #1e40af22, #7c3aed22);">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-4">
                    <button id="cal-prev"
                            class="w-8 h-8 rounded-lg flex items-center justify-center transition-all hover:bg-white/10 text-white/70 hover:text-white border border-white/10">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button id="cal-next"
                            class="w-8 h-8 rounded-lg flex items-center justify-center transition-all hover:bg-white/10 text-white/70 hover:text-white border border-white/10">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                    <button id="cal-today"
                            class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-white/20 text-white/70 hover:text-white hover:bg-white/10 transition-all">
                        Hari ini
                    </button>
                </div>
                <div id="cal-title" class="text-white font-bold text-lg tracking-wide"></div>
                <div class="flex gap-1 bg-white/10 rounded-lg p-1">
                    <button id="btn-month"
                            class="cal-view-btn text-xs font-semibold px-3 py-1.5 rounded-md text-white/70 hover:text-white transition-all active-view">
                        Bulan
                    </button>
                    <button id="btn-list"
                            class="cal-view-btn text-xs font-semibold px-3 py-1.5 rounded-md text-white/70 hover:text-white transition-all">
                        List
                    </button>
                </div>
            </div>

            {{-- Legend --}}
            <div class="flex gap-5 text-xs text-white/50">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-400 inline-block"></span>Akan Datang
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>Aktif
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-white/30 inline-block"></span>Selesai
                </span>
            </div>
        </div>

        {{-- Calendar body --}}
        <div class="px-4 pb-5" id="calendar-body">
            {{-- Month view --}}
            <div id="view-month">
                <div class="grid grid-cols-7 mb-1">
                    @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)
                    <div class="text-center text-xs font-bold text-white/30 uppercase tracking-widest py-3">{{ $d }}</div>
                    @endforeach
                </div>
                <div id="cal-grid" class="grid grid-cols-7 gap-1"></div>
            </div>

            {{-- List view --}}
            <div id="view-list" class="hidden py-2">
                <div id="cal-list" class="space-y-2"></div>
            </div>
        </div>
    </div>

    {{-- ── Panel Kanan ───────────────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Detail acara --}}
        <div id="event-detail-card"
             class="hidden rounded-2xl overflow-hidden shadow-lg border border-white/5"
             style="background: linear-gradient(145deg, #1e293b, #0f172a);">
            <div class="h-1 w-full bg-gradient-to-r from-blue-500 to-indigo-500"></div>
            <div class="p-5">
                <p class="text-white/40 text-xs font-semibold uppercase tracking-widest mb-3">Detail Acara</p>
                <div id="event-detail-content"></div>
            </div>
        </div>

        {{-- Acara Mendatang --}}
        <div class="rounded-2xl overflow-hidden shadow-lg border border-white/5"
             style="background: linear-gradient(145deg, #1e293b, #0f172a);">
            <div class="h-1 w-full bg-gradient-to-r from-orange-400 to-pink-500"></div>
            <div class="p-5">
                <p class="text-white/40 text-xs font-semibold uppercase tracking-widest mb-4">Acara Mendatang</p>
                @forelse($upcomingEvents as $event)
                <a href="{{ route('events.show', $event) }}"
                   class="flex items-start gap-3 py-3 border-b border-white/5 last:border-0 hover:bg-white/5 -mx-2 px-2 rounded-xl transition-colors group">
                    <div class="flex-shrink-0 w-10 text-center rounded-xl py-1.5"
                         style="background: linear-gradient(135deg, #1e40af44, #7c3aed44); border: 1px solid #ffffff15;">
                        <div class="text-sm font-bold text-blue-300 leading-none">{{ $event->event_date->format('d') }}</div>
                        <div class="text-xs text-blue-400/60 uppercase mt-0.5">{{ $event->event_date->format('M') }}</div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-white/80 text-xs truncate group-hover:text-white transition-colors">{{ $event->name }}</div>
                        <div class="text-xs text-white/30 mt-0.5">{{ substr($event->start_time,0,5) }} · {{ $event->location }}</div>
                        <span class="category-badge cat-{{ strtolower($event->category) }} mt-1.5 inline-block text-xs">
                            {{ $event->category }}
                        </span>
                    </div>
                </a>
                @empty
                <div class="text-center py-6">
                    <i class="fa-regular fa-calendar text-3xl mb-2 block text-white/10"></i>
                    <p class="text-xs text-white/30">Tidak ada acara mendatang</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Ringkasan Kategori --}}
        <div class="rounded-2xl overflow-hidden shadow-lg border border-white/5"
             style="background: linear-gradient(145deg, #1e293b, #0f172a);">
            <div class="h-1 w-full bg-gradient-to-r from-emerald-400 to-cyan-500"></div>
            <div class="p-5">
                <p class="text-white/40 text-xs font-semibold uppercase tracking-widest mb-3">Ringkasan Kategori</p>
                @foreach($categorySummary as $cat => $count)
                <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                    <span class="category-badge cat-{{ strtolower($cat) }} text-xs">{{ $cat }}</span>
                    <span class="text-white/50 text-xs font-semibold">{{ $count }} acara</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

<script>
const RAW_EVENTS = @json($calendarEvents);
</script>
@endsection

@push('scripts')
<style>
/* ── Day cells ─────────────────────────────────── */
.cal-day {
    min-height: 80px;
    border-radius: 10px;
    padding: 6px;
    transition: background 0.15s;
    cursor: default;
    border: 1px solid transparent;
}
.cal-day:hover { background: rgba(255,255,255,0.04); }
.cal-day.today {
    background: rgba(59,130,246,0.12);
    border-color: rgba(59,130,246,0.3);
}
.cal-day.other-month .day-num { color: rgba(255,255,255,0.12) !important; }
.day-num {
    font-size: 12px;
    font-weight: 600;
    color: rgba(255,255,255,0.35);
    line-height: 1;
    margin-bottom: 4px;
}
.cal-day.today .day-num {
    color: #fff !important;
    background: #2563eb;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
}
/* ── Event pills ───────────────────────────────── */
.ev-pill {
    font-size: 10px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    cursor: pointer;
    transition: opacity 0.15s;
    margin-bottom: 2px;
    display: block;
}
.ev-pill:hover { opacity: 0.75; }
.ev-blue  { background: rgba(59,130,246,0.25); color: #93c5fd; border-left: 2px solid #3b82f6; }
.ev-green { background: rgba(16,185,129,0.25); color: #6ee7b7; border-left: 2px solid #10b981; }
.ev-gray  { background: rgba(255,255,255,0.08); color: rgba(255,255,255,0.3); border-left: 2px solid rgba(255,255,255,0.15); }

/* ── View toggle active ────────────────────────── */
.active-view { background: rgba(255,255,255,0.15) !important; color: white !important; }

/* ── List view items ───────────────────────────── */
.list-item {
    border-radius: 12px;
    padding: 12px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    border: 1px solid rgba(255,255,255,0.06);
    background: rgba(255,255,255,0.03);
    cursor: pointer;
    transition: background 0.15s;
}
.list-item:hover { background: rgba(255,255,255,0.07); }

/* ── Detail card contents ──────────────────────── */
.detail-row {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255,255,255,0.5);
    font-size: 12px;
    margin-bottom: 6px;
}
.detail-row i { color: #60a5fa; width: 14px; text-align: center; }
</style>

<script>
(function () {
    const colorMap = { 'Akan Datang': 'blue', 'Aktif': 'green', 'Selesai': 'gray' };
    const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

    let currentYear  = new Date().getFullYear();
    let currentMonth = new Date().getMonth();
    let viewMode     = 'month';

    const grid      = document.getElementById('cal-grid');
    const listEl    = document.getElementById('cal-list');
    const titleEl   = document.getElementById('cal-title');
    const viewMonth = document.getElementById('view-month');
    const viewList  = document.getElementById('view-list');
    const detailCard = document.getElementById('event-detail-card');
    const detailContent = document.getElementById('event-detail-content');

    function render() {
        titleEl.textContent = MONTHS_ID[currentMonth] + ' ' + currentYear;
        if (viewMode === 'month') renderMonth();
        else renderList();
    }

    function renderMonth() {
        grid.innerHTML = '';
        const today = new Date();
        const firstDay = new Date(currentYear, currentMonth, 1);
        let startDow = firstDay.getDay(); // 0=Sun
        startDow = startDow === 0 ? 6 : startDow - 1; // Mon-based

        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        const daysInPrev  = new Date(currentYear, currentMonth, 0).getDate();
        const totalCells  = Math.ceil((startDow + daysInMonth) / 7) * 7;

        for (let i = 0; i < totalCells; i++) {
            const cell = document.createElement('div');
            cell.className = 'cal-day';

            let day, month, year, otherMonth = false;
            if (i < startDow) {
                day = daysInPrev - startDow + i + 1;
                month = currentMonth === 0 ? 11 : currentMonth - 1;
                year  = currentMonth === 0 ? currentYear - 1 : currentYear;
                otherMonth = true;
            } else if (i >= startDow + daysInMonth) {
                day = i - startDow - daysInMonth + 1;
                month = currentMonth === 11 ? 0 : currentMonth + 1;
                year  = currentMonth === 11 ? currentYear + 1 : currentYear;
                otherMonth = true;
            } else {
                day = i - startDow + 1;
                month = currentMonth;
                year  = currentYear;
            }

            if (otherMonth) cell.classList.add('other-month');

            const isToday = !otherMonth &&
                day   === today.getDate() &&
                month === today.getMonth() &&
                year  === today.getFullYear();
            if (isToday) cell.classList.add('today');

            const numEl = document.createElement('div');
            numEl.className = 'day-num';
            numEl.textContent = day;
            cell.appendChild(numEl);

            // Events on this day
            const dateStr = year + '-' + String(month+1).padStart(2,'0') + '-' + String(day).padStart(2,'0');
            RAW_EVENTS.filter(e => e.event_date === dateStr).forEach(ev => {
                const pill = document.createElement('span');
                const c = colorMap[ev.status] || 'blue';
                pill.className = `ev-pill ev-${c}`;
                pill.textContent = ev.name;
                pill.addEventListener('click', () => showDetail(ev));
                cell.appendChild(pill);
            });

            grid.appendChild(cell);
        }
    }

    function renderList() {
        listEl.innerHTML = '';
        const monthEvents = RAW_EVENTS.filter(e => {
            const d = new Date(e.event_date);
            return d.getFullYear() === currentYear && d.getMonth() === currentMonth;
        }).sort((a,b) => a.event_date.localeCompare(b.event_date));

        if (monthEvents.length === 0) {
            listEl.innerHTML = '<div class="text-center py-10 text-white/25 text-sm">Tidak ada acara bulan ini</div>';
            return;
        }

        monthEvents.forEach(ev => {
            const c = colorMap[ev.status] || 'blue';
            const dotColor = c === 'blue' ? '#3b82f6' : c === 'green' ? '#10b981' : '#6b7280';
            const item = document.createElement('div');
            item.className = 'list-item';
            item.innerHTML = `
                <div style="width:10px;height:10px;border-radius:50%;background:${dotColor};flex-shrink:0;"></div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;color:rgba(255,255,255,0.85);font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${ev.name}</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.3);margin-top:2px;">${ev.event_date_formatted} · ${ev.start_time} · ${ev.location}</div>
                </div>
                <span style="font-size:10px;font-weight:600;padding:3px 8px;border-radius:20px;background:${dotColor}22;color:${dotColor};">${ev.status}</span>
            `;
            item.addEventListener('click', () => showDetail(ev));
            listEl.appendChild(item);
        });
    }

    function showDetail(e) {
        const c = colorMap[e.status] || 'blue';
        const gradFrom = c === 'blue' ? '#3b82f6' : c === 'green' ? '#10b981' : '#9ca3af';
        const gradTo   = c === 'blue' ? '#6366f1' : c === 'green' ? '#06b6d4' : '#6b7280';

        detailContent.innerHTML = `
            <div style="font-weight:700;color:white;font-size:15px;margin-bottom:8px;">${e.name}</div>
            <div style="margin-bottom:12px;display:flex;gap:6px;flex-wrap:wrap;">
                <span class="category-badge cat-${(e.category||'').toLowerCase()}">${e.category}</span>
                <span style="font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;background:${gradFrom}22;color:${gradFrom};">${e.status}</span>
            </div>
            <div class="detail-row"><i class="fa-regular fa-calendar"></i><span>${e.event_date_formatted}</span></div>
            <div class="detail-row"><i class="fa-regular fa-clock"></i><span>${e.start_time} – ${e.end_time}</span></div>
            <div class="detail-row"><i class="fa-solid fa-location-dot"></i><span>${e.location}</span></div>
            <div class="detail-row" style="margin-bottom:14px;"><i class="fa-solid fa-users"></i><span>${e.approved_bookings} / ${e.max_participants} peserta</span></div>
            <a href="${e.url}" style="display:flex;align-items:center;justify-content:center;gap:6px;width:100%;padding:9px;background:linear-gradient(135deg,${gradFrom},${gradTo});color:white;border-radius:10px;font-size:12px;font-weight:700;text-decoration:none;transition:opacity .15s;" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                <i class="fa-solid fa-eye"></i> Lihat Detail
            </a>
        `;

        detailCard.classList.remove('hidden');
        detailCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    // Controls
    document.getElementById('cal-prev').addEventListener('click', () => {
        currentMonth--;
        if (currentMonth < 0) { currentMonth = 11; currentYear--; }
        render();
    });
    document.getElementById('cal-next').addEventListener('click', () => {
        currentMonth++;
        if (currentMonth > 11) { currentMonth = 0; currentYear++; }
        render();
    });
    document.getElementById('cal-today').addEventListener('click', () => {
        currentYear  = new Date().getFullYear();
        currentMonth = new Date().getMonth();
        render();
    });

    document.getElementById('btn-month').addEventListener('click', () => {
        viewMode = 'month';
        viewMonth.classList.remove('hidden');
        viewList.classList.add('hidden');
        document.getElementById('btn-month').classList.add('active-view');
        document.getElementById('btn-list').classList.remove('active-view');
        render();
    });
    document.getElementById('btn-list').addEventListener('click', () => {
        viewMode = 'list';
        viewList.classList.remove('hidden');
        viewMonth.classList.add('hidden');
        document.getElementById('btn-list').classList.add('active-view');
        document.getElementById('btn-month').classList.remove('active-view');
        render();
    });

    render();
})();
</script>
@endpush