@props(['role'])

@php
    $userNotifications = auth()->user()->notifications();
    $items = $userNotifications->orderByDesc('created_at')->orderByDesc('id')->take(8)->get();
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp

<div class="contents" data-notification-panel-root style="display:contents">
    <button type="button" data-notification-open aria-expanded="false" aria-controls="notification-drawer-{{ $role }}" aria-label="Notifikasi{{ $unreadCount ? ', '.$unreadCount.' belum dibaca' : '' }}" class="mt-transition relative inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[#1769AA] hover:bg-blue-50 hover:text-[#3B82F6] focus:outline-none focus:ring-2 focus:ring-[#1769AA]" title="Notifikasi">
        <span class="material-symbols-rounded text-[24px]" aria-hidden="true">notifications</span>
        @if ($unreadCount)
            <span class="absolute right-0.5 top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-600 px-1 text-[9px] font-bold leading-none text-white ring-2 ring-white">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
        @endif
    </button>

    <div data-notification-layer style="position:fixed;inset:0;z-index:1000;display:none;overflow:clip;pointer-events:none">
        <div data-notification-overlay class="absolute inset-0 hidden bg-slate-950/50 transition-opacity" style="position:absolute;inset:0;z-index:0;display:none;background:rgba(15,23,42,.52)" aria-hidden="true"></div>

        <aside id="notification-drawer-{{ $role }}" data-notification-drawer class="fixed inset-y-0 right-0 z-[1001] flex w-full max-w-[500px] translate-x-full flex-col overflow-hidden border-l border-slate-200 bg-white shadow-2xl transition-transform duration-300" style="position:fixed;inset-block:0;right:0;z-index:1;display:none;flex-direction:column;width:min(500px,100vw);max-width:100vw;height:100vh;height:100dvh;box-sizing:border-box;overflow:hidden;transform:translateX(100%);visibility:hidden;pointer-events:none;transition:transform 300ms ease" role="dialog" aria-modal="true" aria-label="Panel notifikasi" aria-hidden="true">
            <header class="flex shrink-0 items-center justify-between bg-[#0A192F] px-5 py-5 text-white sm:px-7">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-sky-300">MyTournament</p>
                    <h2 class="mt-1 text-lg font-extrabold sm:text-xl">Pemberitahuan</h2>
                    <p class="mt-1 text-xs text-slate-300">Aktivitas terbaru akun dan turnamenmu</p>
                </div>
                <button type="button" data-notification-close class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-sky-300" aria-label="Tutup notifikasi">
                    <span class="material-symbols-rounded" aria-hidden="true">close</span>
                </button>
            </header>

            <div class="flex shrink-0 items-center gap-3 border-b border-slate-200 bg-white px-4 py-3 sm:px-6">
                <label class="sr-only" for="notification-filter-{{ $role }}">Filter notifikasi</label>
                <select id="notification-filter-{{ $role }}" data-notification-filter class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-800 shadow-sm outline-none transition focus:border-[#1769AA] focus:ring-2 focus:ring-blue-100">
                    <option value="all">Semua</option>
                    <option value="unread">Belum dibaca</option>
                    <option value="read">Sudah dibaca</option>
                </select>

                <div class="relative shrink-0">
                    <button type="button" data-notification-menu-button aria-expanded="false" aria-controls="notification-actions-{{ $role }}" aria-label="Menu notifikasi" class="inline-flex h-12 w-12 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <span class="material-symbols-rounded" aria-hidden="true">more_horiz</span>
                    </button>
                    <div id="notification-actions-{{ $role }}" data-notification-menu style="position:absolute;top:calc(100% + 8px);right:0;z-index:2;display:none;min-width:220px">
                        <a href="{{ route($role.'.notifications') }}" class="block rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-xl transition hover:bg-blue-50 hover:text-[#1769AA]">
                            <span class="material-symbols-rounded mr-2 align-middle text-[20px]" aria-hidden="true">history</span>Lihat semua notifikasi
                        </a>
                    </div>
                </div>
            </div>

            <div data-notification-list class="min-h-0 flex-1 space-y-3 overflow-y-auto overflow-x-hidden bg-slate-100/80 p-4 sm:space-y-4 sm:p-6">
                @forelse ($items as $item)
                    @php
                        $event = $item->data['event'] ?? 'other';
                        $tournamentTitle = $item->data['tournament'] ?? 'turnamen';
                        $invoiceCode = $item->data['invoice_code'] ?? null;
                        [$notificationTitle, $notificationDescription, $notificationIcon] = match ($event) {
                            'proof_uploaded' => ['Bukti pembayaran diunggah', "Bukti pembayaran untuk {$tournamentTitle} telah dikirim dan menunggu verifikasi.", 'receipt_long'],
                            'approved' => ['Pembayaran disetujui', 'Pembayaran'.($invoiceCode ? " {$invoiceCode}" : '')." untuk {$tournamentTitle} telah disetujui.", 'check_circle'],
                            'rejected' => ['Pembayaran ditolak', 'Pembayaran'.($invoiceCode ? " {$invoiceCode}" : '')." untuk {$tournamentTitle} ditolak.", 'cancel'],
                            'expired' => ['Pembayaran kedaluwarsa', "Batas pembayaran untuk {$tournamentTitle} telah berakhir.", 'schedule'],
                            'verification_cancelled' => ['Verifikasi dibatalkan', "Verifikasi pembayaran untuk {$tournamentTitle} dibatalkan dan kembali menunggu pemeriksaan.", 'undo'],
                            'announcement_published' => ['Pengumuman baru', ($item->data['title'] ?? 'Pengumuman baru').' · '.$tournamentTitle, 'campaign'],
                            default => [ucfirst(str_replace('_', ' ', (string) $event)), $item->data['message'] ?? "Ada pembaruan aktivitas {$tournamentTitle}.", 'notifications'],
                        };
                    @endphp

                    <a href="{{ route($role.'.notifications.open', $item->id) }}" data-notification-card data-read="{{ $item->read_at ? 'true' : 'false' }}" class="block rounded-2xl border p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md sm:p-5 {{ $item->read_at ? 'border-slate-200 bg-slate-50' : 'border-emerald-200 bg-emerald-50' }}">
                        <div class="flex items-start gap-3">
                            @unless ($item->read_at)
                                <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-[#1769AA]" aria-label="Belum dibaca"></span>
                            @else
                                <span class="mt-1.5 h-2.5 w-2.5 shrink-0" aria-hidden="true"></span>
                            @endunless
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="text-sm font-extrabold leading-5 text-[#0A192F] sm:text-base">{{ $notificationTitle }}</h3>
                                    <span class="material-symbols-rounded shrink-0 text-[20px] {{ $item->read_at ? 'text-slate-400' : 'text-[#1769AA]' }}" aria-hidden="true">{{ $notificationIcon }}</span>
                                </div>
                                <p class="mt-1.5 text-sm leading-6 text-slate-600">{{ $notificationDescription }}</p>
                                @if ($invoiceCode)
                                    <p class="mt-2 text-xs font-bold text-slate-500">Invoice <span class="font-mono text-slate-700">{{ $invoiceCode }}</span></p>
                                @endif
                                @if (!empty($item->data['reason']))
                                    <p class="mt-2 rounded-lg border border-rose-100 bg-white/70 px-3 py-2 text-xs leading-5 text-rose-700"><strong>Alasan:</strong> {{ $item->data['reason'] }}</p>
                                @endif
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                                    <time datetime="{{ $item->created_at?->toIso8601String() }}">{{ $item->created_at?->locale('id')->diffForHumans() ?? 'Waktu tidak tersedia' }}</time>
                                    <span class="font-semibold {{ $item->read_at ? 'text-slate-400' : 'text-[#1769AA]' }}">{{ $item->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div data-notification-no-history class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada notifikasi.</div>
                @endforelse

                <div data-notification-filter-empty style="display:none" class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Tidak ada notifikasi pada filter ini.</div>
            </div>
        </aside>
    </div>
</div>

<script>
(() => {
    const root=document.querySelector('[data-notification-panel-root]');
    if(!root)return;
    const open=root.querySelector('[data-notification-open]');
    const layer=root.querySelector('[data-notification-layer]');
    const overlay=root.querySelector('[data-notification-overlay]');
    const drawer=root.querySelector('[data-notification-drawer]');
    const close=root.querySelector('[data-notification-close]');
    const filter=root.querySelector('[data-notification-filter]');
    const menuButton=root.querySelector('[data-notification-menu-button]');
    const menu=root.querySelector('[data-notification-menu]');
    const filterEmpty=root.querySelector('[data-notification-filter-empty]');
    if(!open||!layer||!overlay||!drawer||!close||!filter||!menuButton||!menu)return;

    // Keep the fixed overlay out of the navbar's backdrop-filter containing block.
    document.body.appendChild(layer);

    let previousBodyOverflow='';
    let previousBodyPaddingRight='';
    let closeTimer;
    let panelOpen=false;
    const closeMenu=()=>{
        menu.style.display='none';
        menuButton.setAttribute('aria-expanded','false');
    };
    const set=(visible)=>{
        if(visible===panelOpen)return;
        panelOpen=visible;
        window.clearTimeout(closeTimer);
        closeMenu();
        if(visible){
            layer.style.display='block';
            layer.style.pointerEvents='auto';
            overlay.style.display='block';
            drawer.style.display='flex';
            drawer.style.transform='translateX(100%)';
            window.requestAnimationFrame(()=>window.requestAnimationFrame(()=>{drawer.style.transform='translateX(0)'}));
        }else{
            drawer.style.transform='translateX(100%)';
            closeTimer=window.setTimeout(()=>{
                if(drawer.getAttribute('aria-hidden')==='true'){
                    layer.style.pointerEvents='none';
                    layer.style.display='none';
                    overlay.style.display='none';
                    drawer.style.display='none';
                    drawer.style.visibility='hidden';
                }
            },300);
        }
        overlay.classList.toggle('hidden',!visible);
        drawer.classList.toggle('translate-x-full',!visible);
        drawer.style.visibility='visible';
        drawer.style.pointerEvents=visible?'auto':'none';
        drawer.setAttribute('aria-hidden',String(!visible));
        overlay.setAttribute('aria-hidden',String(!visible));
        open.setAttribute('aria-expanded',String(visible));
        if(visible){
            previousBodyOverflow=document.body.style.overflow;
            previousBodyPaddingRight=document.body.style.paddingRight;
            const scrollbarWidth=window.innerWidth-document.documentElement.clientWidth;
            document.body.style.overflow='hidden';
            if(scrollbarWidth>0){
                const currentPadding=parseFloat(window.getComputedStyle(document.body).paddingRight)||0;
                document.body.style.paddingRight=`${currentPadding+scrollbarWidth}px`;
            }
            close.focus();
        }else{
            document.body.style.overflow=previousBodyOverflow;
            document.body.style.paddingRight=previousBodyPaddingRight;
        }
    };

    const applyFilter=()=>{
        const cards=drawer.querySelectorAll('[data-notification-card]');
        let visibleCount=0;
        cards.forEach(card=>{
            const matches=filter.value==='all'||(filter.value==='unread'&&card.dataset.read==='false')||(filter.value==='read'&&card.dataset.read==='true');
            card.style.display=matches?'block':'none';
            if(matches)visibleCount++;
        });
        if(filterEmpty)filterEmpty.style.display=cards.length>0&&visibleCount===0?'block':'none';
    };

    open.addEventListener('click',()=>set(true));
    close.addEventListener('click',()=>{set(false);open.focus()});
    overlay.addEventListener('click',()=>{set(false);open.focus()});
    filter.addEventListener('change',applyFilter);
    menuButton.addEventListener('click',event=>{
        event.stopPropagation();
        const expanded=menuButton.getAttribute('aria-expanded')==='true';
        menu.style.display=expanded?'none':'block';
        menuButton.setAttribute('aria-expanded',String(!expanded));
    });
    document.addEventListener('click',event=>{
        if(!menu.contains(event.target)&&!menuButton.contains(event.target))closeMenu();
    });
    document.addEventListener('keydown',event=>{
        if(event.key==='Escape'&&drawer.getAttribute('aria-hidden')==='false'){
            set(false);
            open.focus();
        }
    });
})();
</script>
