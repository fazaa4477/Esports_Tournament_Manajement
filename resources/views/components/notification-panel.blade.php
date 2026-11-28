@props(['role'])
@php($items = auth()->user()->notifications()->latest()->take(8)->get())
@php($unreadCount = auth()->user()->unreadNotifications()->count())
<div class="contents" data-notification-panel-root style="display:contents">
    <button type="button" data-notification-open aria-expanded="false" aria-controls="notification-drawer-{{ $role }}" aria-label="Notifikasi{{ $unreadCount ? ', '.$unreadCount.' belum dibaca' : '' }}" class="mt-transition relative inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[#1769AA] hover:bg-blue-50 hover:text-[#3B82F6] focus:outline-none focus:ring-2 focus:ring-[#1769AA]" title="Notifikasi">
        <span class="material-symbols-rounded text-[24px]" aria-hidden="true">notifications</span>
        @if($unreadCount)<span class="absolute right-0.5 top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-600 px-1 text-[9px] font-bold leading-none text-white ring-2 ring-white">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>@endif
    </button>
    <div data-notification-overlay class="fixed inset-0 z-[1000] hidden bg-slate-950/50 transition-opacity" style="position:fixed;inset:0;z-index:1000;display:none;background:rgba(15,23,42,.52)" aria-hidden="true"></div>
    <aside id="notification-drawer-{{ $role }}" data-notification-drawer class="fixed inset-y-0 right-0 z-[1001] flex w-full max-w-md translate-x-full flex-col border-l border-slate-200 bg-white shadow-2xl transition-transform duration-300" style="position:fixed;inset-block:0;right:0;z-index:1001;display:flex;flex-direction:column;width:min(420px,100vw);max-width:100vw;height:100vh;height:100dvh;box-sizing:border-box;overflow-x:hidden;transform:translateX(100%);visibility:hidden;pointer-events:none;transition:transform 300ms ease" role="dialog" aria-modal="true" aria-label="Panel notifikasi" aria-hidden="true">
        <header class="flex shrink-0 items-center justify-between border-b border-slate-200 px-5 py-4"><div><h2 class="font-black text-slate-900">Notifikasi</h2><p class="text-xs text-slate-500">{{ $unreadCount }} belum dibaca</p></div><button type="button" data-notification-close class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup notifikasi"><span class="material-symbols-rounded">close</span></button></header>
        <div class="min-h-0 flex-1 space-y-3 overflow-y-auto overflow-x-hidden p-4">
            @forelse($items as $item)
                <a href="{{ route($role.'.notifications.open',$item->id) }}" class="block rounded-xl border p-4 transition hover:border-blue-300 hover:bg-blue-50 {{ $item->read_at?'border-slate-200 bg-white':'border-blue-200 bg-blue-50' }}"><div class="flex items-start justify-between gap-3"><b class="text-sm text-slate-900">{{ ucfirst(str_replace('_',' ',$item->data['event']??'Pembaruan')) }}</b>@unless($item->read_at)<span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-blue-600"></span>@endunless</div><p class="mt-1 text-xs text-slate-600">{{ $item->data['tournament']??'Pembaruan turnamen' }} · {{ $item->data['invoice_code']??'' }}</p>@if(!empty($item->data['reason']))<p class="mt-2 text-xs text-rose-700">Alasan: {{ $item->data['reason'] }}</p>@endif<p class="mt-2 text-[10px] text-slate-400">{{ $item->created_at?->diffForHumans() }}</p></a>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">Belum ada notifikasi.</div>
            @endforelse
        </div>
        <footer class="shrink-0 border-t border-slate-200 p-4"><a class="block rounded-xl bg-slate-100 px-4 py-3 text-center text-xs font-bold text-slate-700 hover:bg-slate-200" href="{{ route($role.'.notifications') }}">Lihat semua notifikasi</a></footer>
    </aside>
</div>
<script>
(() => {
    const root=document.querySelector('[data-notification-panel-root]');
    if(!root)return;
    const open=root.querySelector('[data-notification-open]');
    const overlay=root.querySelector('[data-notification-overlay]');
    const drawer=root.querySelector('[data-notification-drawer]');
    const close=root.querySelector('[data-notification-close]');
    if(!open||!overlay||!drawer||!close)return;
    let previousBodyOverflow='';
    const set=(visible)=>{
        overlay.style.display=visible?'block':'none';
        drawer.style.transform=visible?'translateX(0)':'translateX(100%)';
        drawer.style.visibility=visible?'visible':'hidden';
        drawer.style.pointerEvents=visible?'auto':'none';
        overlay.classList.toggle('hidden',!visible);
        drawer.classList.toggle('translate-x-full',!visible);
        drawer.setAttribute('aria-hidden',String(!visible));
        overlay.setAttribute('aria-hidden',String(!visible));
        open.setAttribute('aria-expanded',String(visible));
        if(visible){previousBodyOverflow=document.body.style.overflow;document.body.style.overflow='hidden';close.focus()}
        else{document.body.style.overflow=previousBodyOverflow}
    };
    open.addEventListener('click',()=>set(true));
    close.addEventListener('click',()=>{set(false);open.focus()});
    overlay.addEventListener('click',()=>{set(false);open.focus()});
    document.addEventListener('keydown',event=>{if(event.key==='Escape'&&drawer.getAttribute('aria-hidden')==='false'){set(false);open.focus()}});
})();
</script>
