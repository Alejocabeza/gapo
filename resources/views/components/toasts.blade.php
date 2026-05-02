<div
    x-data="{
        notifications: [],
        add(notification) {
            this.notifications.push({
                id: Date.now(),
                type: notification.type || 'info',
                message: notification.message,
                show: false
            });
            this.$nextTick(() => {
                const n = this.notifications[this.notifications.length - 1];
                n.show = true;
                setTimeout(() => {
                    this.remove(n.id);
                }, 5000);
            });
        },
        remove(id) {
            const index = this.notifications.findIndex(n => n.id === id);
            if (index !== -1) {
                this.notifications[index].show = false;
                setTimeout(() => {
                    this.notifications = this.notifications.filter(n => n.id !== id);
                }, 500);
            }
        }
    }"
    @toast.window="add($event.detail[0] || $event.detail)"
    x-init="
        @auth
            window.Echo.private('App.Models.User.{{ auth()->id() }}')
                .listen('SubscriptionActivated', (e) => {
                    add({ type: 'success', message: e.message });
                });
        @endauth

        window.Echo.channel('pain-points')
            .listen('PainPointReserved', (e) => {
                // If we are in the feed, we might want to refresh, but for now just a subtle toast if someone else reserved it
                // Actually, Section 10.4 only mentions toasts for payment validation.
            });
    "
    class="fixed top-6 right-6 z-[110] flex flex-col gap-3 w-full max-w-sm pointer-events-none"
>
    <template x-for="n in notifications" :key="n.id">
        <div
            x-show="n.show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-20 opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="pointer-events-auto bg-white rounded-2xl shadow-xl border border-slate-200 p-4 flex items-start gap-4"
        >
            <div :class="{
                'w-10 h-10 rounded-xl flex items-center justify-center shrink-0': true,
                'bg-emerald-50 text-emerald-600': n.type === 'success',
                'bg-rose-50 text-rose-600': n.type === 'error',
                'bg-amber-50 text-amber-600': n.type === 'warning',
                'bg-indigo-50 text-indigo-600': n.type === 'info',
            }">
                <svg x-show="n.type === 'success'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <svg x-show="n.type === 'error'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <svg x-show="n.type === 'info' || n.type === 'warning'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-grow pt-1">
                <p class="text-sm font-bold text-slate-900 leading-tight" x-text="n.message"></p>
            </div>
            <button @click="remove(n.id)" class="text-slate-300 hover:text-slate-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </template>
</div>
