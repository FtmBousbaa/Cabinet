@if (session('success') || session('status'))
    <div class="mb-5 rounded-[26px] border border-emerald-200/80 bg-emerald-50/90 px-5 py-4 text-sm font-medium text-emerald-800 shadow-[0_18px_45px_rgba(16,185,129,0.12)] backdrop-blur-xl">
        {{ session('success') ?? session('status') }}
    </div>
@endif
