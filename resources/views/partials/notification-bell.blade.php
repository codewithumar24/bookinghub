{{-- Live notification bell — polls on open + listens on the user's private channel --}}
<div x-data="notifBell()" x-init="init()" class="relative">
  <button @click="toggle()" class="relative grid h-9 w-9 place-items-center rounded-lg text-ink-soft transition hover:bg-ink/5 dark:text-paper/70 dark:hover:bg-paper/10">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
    <span x-show="unread > 0" x-cloak x-text="unread > 9 ? '9+' : unread"
          class="absolute -right-0.5 -top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-pulse px-1 text-[10px] font-bold text-white"></span>
  </button>

  <div x-show="open" x-cloak @click.outside="open=false" x-transition
       class="absolute right-0 mt-2 w-80 overflow-hidden rounded-xl border border-ink/10 bg-paper-raised shadow-lift dark:border-paper/10 dark:bg-night-raised">
    <div class="flex items-center justify-between border-b border-ink/10 px-4 py-3 dark:border-paper/10">
      <span class="font-display text-sm font-semibold text-ink dark:text-paper">Notifications</span>
      <button @click="markAll()" class="text-xs font-medium text-iris hover:underline">Mark all read</button>
    </div>
    <div class="max-h-96 overflow-y-auto">
      <template x-for="n in items" :key="n.id">
        <a :href="n.url" class="flex gap-3 border-b border-ink/5 px-4 py-3 transition hover:bg-ink/5 dark:border-paper/5 dark:hover:bg-paper/5">
          <span :class="n.read ? 'bg-ink/20' : 'bg-iris'" class="mt-1.5 h-2 w-2 shrink-0 rounded-full"></span>
          <span class="min-w-0">
            <span class="block text-sm font-medium text-ink dark:text-paper" x-text="n.title"></span>
            <span class="block truncate text-xs text-ink-faint" x-text="n.message"></span>
            <span class="text-[11px] text-ink-faint" x-text="n.ago"></span>
          </span>
        </a>
      </template>
      <p x-show="items.length === 0" class="px-4 py-8 text-center text-sm text-ink-faint">You're all caught up.</p>
    </div>
  </div>
</div>

<script>
  function notifBell() {
    return {
      open: false, unread: 0, items: [],
      async load() {
        try {
          const r = await fetch('{{ route('notifications.index') }}', { headers: { 'Accept': 'application/json' } });
          const d = await r.json(); this.unread = d.unread; this.items = d.items;
        } catch (e) {}
      },
      toggle() { this.open = !this.open; if (this.open) this.load(); },
      async markAll() {
        await fetch('{{ route('notifications.readAll') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
        this.unread = 0; this.items = this.items.map(i => ({ ...i, read: true }));
      },
      init() {
        this.load();
        const id = {{ auth()->id() ?? 'null' }};
        const tryEcho = setInterval(() => {
          if (window.Echo && id) {
            clearInterval(tryEcho);
            window.Echo.private('App.Models.User.' + id)
              .notification(() => { this.unread++; this.load(); });
          }
        }, 400);
      },
    };
  }
</script>
