@if ($paginator->hasPages())
  <nav class="flex flex-wrap items-center justify-between gap-3" aria-label="Pagination">
    <p class="text-[12.5px] text-ink-500">
      Showing <span class="font-semibold text-ink-300">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-ink-300">{{ $paginator->lastItem() }}</span>
      of <span class="font-semibold text-ink-300">{{ $paginator->total() }}</span>
    </p>

    <div class="flex flex-wrap items-center gap-1">
      @if ($paginator->onFirstPage())
        <span class="grid h-9 w-9 place-items-center rounded-lg text-ink-700">
          <span class="material-symbols-outlined text-[18px]">chevron_left</span>
        </span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
           class="grid h-9 w-9 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white" aria-label="Previous page">
          <span class="material-symbols-outlined text-[18px]">chevron_left</span>
        </a>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <span class="px-2 text-[13px] text-ink-600">{{ $element }}</span>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <span aria-current="page"
                    class="grid h-9 min-w-9 place-items-center rounded-lg bg-brand-500 px-2 text-[13px] font-bold text-white">{{ $page }}</span>
            @else
              <a href="{{ $url }}"
                 class="grid h-9 min-w-9 place-items-center rounded-lg px-2 text-[13px] font-semibold text-ink-400 transition hover:bg-white/8 hover:text-white">{{ $page }}</a>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
           class="grid h-9 w-9 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white" aria-label="Next page">
          <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </a>
      @else
        <span class="grid h-9 w-9 place-items-center rounded-lg text-ink-700">
          <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </span>
      @endif
    </div>
  </nav>
@endif
