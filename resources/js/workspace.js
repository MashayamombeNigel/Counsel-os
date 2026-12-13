/*
 * Alpine components shared by the landing page, auth screens and the workspace.
 * Registered before Alpine.start() in app.js.
 */
const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export default function registerWorkspace(Alpine) {
    // Copy a credential and confirm for a moment.
    Alpine.data('copyField', () => ({
        copied: null,
        timer: null,
        copy(key, value) {
            navigator.clipboard?.writeText(value);
            this.copied = key;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => (this.copied = null), 1600);
        },
    }));

    // A form whose submit button shows a working state (server round trips can take seconds).
    Alpine.data('busyForm', () => ({
        busy: false,
        submit(event) {
            if (this.busy) {
                event.preventDefault();
                return;
            }
            this.busy = true;
        },
    }));

    /*
     * Document reader: the margin (findings) and the page (clauses) point at each other.
     * findings: { key: { tab, clause } }, tabs: ordered tab keys.
     */
    Alpine.data('docReader', (state) => ({
        tab: state.tab,
        active: state.active,
        findings: state.findings,
        tabs: state.tabs,

        get clause() {
            return this.findings[this.active]?.clause ?? null;
        },

        show(tab, focus = false) {
            this.tab = tab;
            const first = Object.keys(this.findings).find((k) => this.findings[k].tab === tab);
            if (first && this.findings[this.active]?.tab !== tab) this.active = first;
            if (focus) this.$nextTick(() => document.getElementById(`reader-tab-${tab}`)?.focus());
        },

        onTabKey(event) {
            const i = this.tabs.indexOf(this.tab);
            const map = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: this.tabs.length - 1 };
            if (!(event.key in map)) return;
            event.preventDefault();
            const next = this.tabs[(map[event.key] + this.tabs.length) % this.tabs.length];
            this.show(next, true);
        },

        pick(key) {
            this.active = key;
            const clause = this.findings[key]?.clause;
            if (clause) this.reveal(clause);
        },

        // Clicking a clause selects the finding that cites it, preferring the open tab.
        fromClause(clause) {
            const keys = Object.keys(this.findings).filter((k) => this.findings[k].clause === clause);
            if (!keys.length) return;
            const key = keys.find((k) => this.findings[k].tab === this.tab) ?? keys[0];
            this.tab = this.findings[key].tab;
            this.active = key;
            this.$nextTick(() => {
                const el = document.getElementById(`finding-${key}`);
                el?.scrollIntoView({ block: 'nearest', behavior: reduceMotion() ? 'auto' : 'smooth' });
            });
        },

        reveal(clause) {
            const el = document.getElementById(`clause-${clause}`);
            if (!el) return;
            const r = el.getBoundingClientRect();
            if (r.top < 72 || r.bottom > window.innerHeight - 32) {
                el.scrollIntoView({ block: 'center', behavior: reduceMotion() ? 'auto' : 'smooth' });
            }
        },
    }));
}
