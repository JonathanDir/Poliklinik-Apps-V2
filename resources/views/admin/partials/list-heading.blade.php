<div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
    <div>
        <h2 class="font-bold text-slate-800">{{ $sectionTitle }}</h2>
        <p class="mt-1 text-xs text-slate-500">{{ $summary ?? number_format($count, 0, ',', '.') . ' ' . $countLabel }}</p>
    </div>
    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700"><i class="fas {{ $icon }}"></i>{{ $category }}</span>
</div>
