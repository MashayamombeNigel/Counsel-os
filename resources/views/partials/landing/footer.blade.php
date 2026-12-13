<footer class="bg-ox-deep text-white/75">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6 text-sm">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 text-white self-start sm:self-auto">
            <img src="{{ asset('images/logo/mark-white.png') }}" alt="" class="h-6 w-6 object-contain" width="24" height="24">
            <span class="font-semibold">CounselOS</span>
        </a>
        <nav aria-label="Footer" class="flex gap-6">
            <a href="https://github.com/MashayamombeNigel/Counsel-os" rel="noopener" class="hover:text-white transition-colors">GitHub</a>
            <a href="{{ route('login') }}" class="hover:text-white transition-colors">Sign in</a>
        </nav>
    </div>
    <div class="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 pb-10">
        <p class="pt-6 border-t border-white/10 text-xs leading-relaxed text-white/60"><span class="block max-w-[90ch]">
            CounselOS is a portfolio project: a workflow and document review assistant. AI-generated insights are for professional review support only and do not constitute legal advice. The lease shown is synthetic sample text from the demo dataset.</span>
        </p>
    </div>
</footer>
