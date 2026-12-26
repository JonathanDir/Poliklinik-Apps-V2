<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-2 text-xs font-bold uppercase tracking-[.18em] text-blue-600">Administrasi klinik</p>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">{{ $title }}</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">{{ $description }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.exports.excel', $dataset) }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 focus:outline-none focus:ring-4 focus:ring-emerald-100">
            <i class="fas fa-file-excel"></i><span>Unduh Excel</span>
        </a>
        <a href="{{ route('admin.exports.pdf', $dataset) }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-rose-200 bg-white px-4 py-2 text-sm font-bold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-4 focus:ring-rose-100">
            <i class="fas fa-file-pdf"></i><span>Unduh PDF</span>
        </a>
        @if(!empty($createRouteName))
            <a href="{{ route($createRouteName) }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-primary/90 focus:outline-none focus:ring-4 focus:ring-blue-100">
                <i class="fas fa-plus"></i><span>{{ $createLabel }}</span>
            </a>
        @endif
    </div>
</div>
