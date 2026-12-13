<section class="bg-ox text-white">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-20 lg:py-28 grid lg:grid-cols-12 gap-x-12 gap-y-12 items-end">
        <div class="lg:col-span-6">
            <h2 class="text-4xl sm:text-5xl xl:text-6xl font-semibold tracking-[-0.035em] leading-[1.02] text-balance">
                The demo binder is already open.
            </h2>
            <p class="mt-6 text-lg text-white/80 leading-relaxed max-w-[46ch]">
                No signup and no card. Sign in and the Riverside matter is waiting: the analyzed lease, the converted task, and a saved research answer.
            </p>
        </div>

        <div class="lg:col-span-5 lg:col-start-8" x-data="copyField">
            <p class="text-sm text-white/75 mb-3">Public demo credentials</p>
            <dl class="border border-white/20 bg-black/10 divide-y divide-white/15 mb-5">
                @foreach (['Email' => 'demo@counselos.test', 'Password' => 'password'] as $label => $value)
                    <div class="flex items-center gap-4 pl-4 pr-1.5 py-1.5">
                        <dt class="w-20 text-sm text-white/75">{{ $label }}</dt>
                        <dd class="flex-1 min-w-0 truncate font-medium tabular-nums">{{ $value }}</dd>
                        <button type="button" @click="copy('{{ $label }}', '{{ $value }}')"
                                class="press h-9 px-3 text-sm font-medium text-white/80 hover:text-white hover:bg-white/10 focus-visible:outline-white"
                                :aria-label="copied === '{{ $label }}' ? '{{ $label }} copied' : 'Copy {{ strtolower($label) }}'">
                            <span x-text="copied === '{{ $label }}' ? 'Copied' : 'Copy'">Copy</span>
                        </button>
                    </div>
                @endforeach
            </dl>
            <a href="{{ route('login') }}" class="press flex sm:inline-flex items-center justify-center gap-2 h-12 px-6 bg-white text-ox-deep font-semibold hover:bg-paper">
                Open the demo binder
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
            </a>
        </div>
    </div>
</section>
