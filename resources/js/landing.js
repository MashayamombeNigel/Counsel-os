/**
 * Landing page "matter binder".
 *
 * Exhibit tabs switch the margin panel; whichever finding is selected
 * redlines its source clause in the lease and a leader line is drawn from
 * that clause to the finding. Registered before app.js calls Alpine.start().
 */
const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('alpine:init', () => {
    window.Alpine.data('binder', () => ({
        tabs: ['risks', 'deadlines', 'tasks', 'research'],
        tab: 'risks',
        // The finding currently linked to the lease, per tab.
        selected: { risks: 'termination', deadlines: 'renewal', tasks: 'task', research: 'insurance' },
        clauseOf: {
            termination: '12', penalty: '4', maintenance: '7',
            renewal: '15', rent: '4', inspection: '18',
            task: '15',
            insurance: '9', rentLiability: '4', interior: '7', terminationRisk: '12',
        },
        leader: { d: '', x1: 0, y1: 0, x2: 0, y2: 0, visible: false },
        intro: true,
        expanded: false,
        wide: window.matchMedia('(min-width: 1024px)').matches,

        init() {
            const mq = window.matchMedia('(min-width: 1024px)');
            mq.addEventListener('change', () => (this.wide = mq.matches));
            const redraw = () => this.measure(false);
            new ResizeObserver(redraw).observe(this.$refs.page);
            document.fonts?.ready.then(redraw);
            // The intro sequence (log prints, clause sweeps, leader draws) runs once,
            // after the splash cover has opened when one is showing.
            const start = () => setTimeout(() => { this.intro = false; this.measure(true); }, reduceMotion() ? 0 : 1100);
            if (document.documentElement.classList.contains('splash-active')) {
                window.addEventListener('splash:open', start, { once: true });
            } else {
                start();
            }
        },

        get activeKey() { return this.selected[this.tab]; },
        get activeClause() { return this.clauseOf[this.activeKey]; },
        isClause(n) { return !this.intro && this.activeClause === n; },

        show(tab, viaKeyboard = false) {
            if (this.tab === tab) return;
            this.tab = tab;
            this.$nextTick(() => this.measure(!viaKeyboard));
        },

        pick(key) {
            this.selected[this.tab] = key;
            this.$nextTick(() => this.measure(true));
        },

        onTabKey(e) {
            const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
            if (!step) return;
            e.preventDefault();
            const next = this.tabs[(this.tabs.indexOf(this.tab) + step + this.tabs.length) % this.tabs.length];
            this.show(next, true);
            this.$nextTick(() => this.$refs['tab-' + next]?.focus());
        },

        /** Elbow path from the redlined clause's right edge to the selected finding. */
        measure(animate) {
            if (this.intro) return;
            const page = this.$refs.page;
            const clause = page.querySelector(`[data-clause="${this.activeClause}"]`);
            const anchor = page.querySelector(`[data-panel="${this.tab}"] [data-anchor="${this.activeKey}"]`);
            const wide = window.matchMedia('(min-width: 1024px)').matches;
            if (!clause || !anchor || !wide) { this.leader.visible = false; return; }

            const p = page.getBoundingClientRect();
            const c = clause.getBoundingClientRect();
            const a = anchor.getBoundingClientRect();
            const x1 = c.right - p.left + 10;
            const y1 = c.top - p.top + 13;
            const x2 = a.left - p.left - 10;
            const y2 = a.top - p.top + 13;
            const mid = x1 + (x2 - x1) * 0.45;
            this.leader = { d: `M ${x1} ${y1} H ${mid} V ${y2} H ${x2}`, x1, y1, x2, y2, visible: true };
            if (animate && !reduceMotion()) {
                this.$nextTick(() => {
                    // Restart the draw on the path and both endpoint dots.
                    for (const [el, cls] of [[this.$refs.leaderPath, 'leader-draw'], [this.$refs.dotStart, 'leader-dot'], [this.$refs.dotEnd, 'leader-dot']]) {
                        el.classList.remove(cls);
                        void el.getBoundingClientRect();
                        el.classList.add(cls);
                    }
                });
            }
        },
    }));

    window.Alpine.data('splash', () => ({
        opening: false,

        init() {
            // Move focus to the CTA once it has arrived.
            setTimeout(() => this.$refs.cta?.focus({ preventScroll: true }), reduceMotion() ? 0 : 1200);
        },

        open() {
            const root = document.documentElement;
            if (this.opening || !root.classList.contains('splash-active')) return;
            this.opening = true;
            try { sessionStorage.setItem('counselos-splash', '1'); } catch (e) {}

            // Fold into the hero's cover column when it lines up (desktop, page top); otherwise lift away.
            const aligned = window.matchMedia('(min-width: 1024px)').matches && window.scrollY < 8;
            const el = this.$root;
            el.classList.add('is-opening', aligned ? 'to-cover' : 'to-top');

            // Release the page as the fold lands, so the binder slides out from under the cover.
            const release = () => {
                root.classList.remove('splash-active');
                window.dispatchEvent(new Event('splash:open'));
            };
            if (reduceMotion()) {
                release();
                setTimeout(() => el.remove(), 250);
                return;
            }
            setTimeout(release, aligned ? 320 : 200);
            // Once folded onto the hero's cover, crossfade so the hero's own text takes over.
            setTimeout(() => el.classList.add('is-done'), aligned ? 820 : 720);
            setTimeout(() => el.remove(), aligned ? 1100 : 1000);
        },
    }));

    window.Alpine.data('copyField', () => ({
        copied: null,
        timer: null,
        copy(key, value) {
            navigator.clipboard?.writeText(value);
            this.copied = key;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => (this.copied = null), 1600);
        },
    }));
});
