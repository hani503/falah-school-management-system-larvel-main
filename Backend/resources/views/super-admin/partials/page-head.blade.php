<section class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <span class="badge-console mb-2">
            <i class="bi bi-{{ $icon ?? 'grid' }} me-1"></i>{{ strtoupper($badge ?? $heading) }}
        </span>
        <h1 class="greeting mb-0">{{ $heading }}</h1>
        @if (!empty($subtitle))
            <div class="text-muted small">{{ $subtitle }}</div>
        @endif
    </div>
    @if (!empty($action))
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ $action }}</button>
    @endif
</section>
