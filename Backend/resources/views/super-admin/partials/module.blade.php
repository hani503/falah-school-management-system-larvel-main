@if (!empty($stats))
    <section class="row g-3">
        @foreach ($stats as $stat)
            <div class="col-6 col-xl-3">
                <div class="sc-card stat-card">
                    <div class="stat-icon"><i class="bi bi-{{ $stat['icon'] }} {{ $stat['color'] ?? 'ic-cyan' }}"></i></div>
                    <div>
                        <div class="stat-label">{{ $stat['label'] }}</div>
                        <div class="stat-value">{{ $stat['value'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </section>
@endif

@if (!empty($cards))
    <section class="row g-3">
        @foreach ($cards as $card)
            <div class="col-sm-6 col-xl-4">
                <div class="sc-card card-body h-100 d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon"><i class="bi bi-{{ $card['icon'] }} {{ $card['color'] ?? 'ic-cyan' }}"></i></div>
                        <div>
                            <h2 class="card-title mb-0">{{ $card['title'] }}</h2>
                            <div class="stat-label">{{ $card['subtitle'] ?? '' }}</div>
                        </div>
                    </div>
                    @if (!empty($card['meta']))
                        <div class="text-muted small">{{ $card['meta'] }}</div>
                    @endif
                    <a href="{{ $card['href'] ?? '#' }}" class="btn btn-primary w-100 mt-auto">{{ $card['action'] ?? 'Open' }}</a>
                </div>
            </div>
        @endforeach
    </section>
@endif

@if (!empty($columns))
    <section class="sc-card card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h2 class="card-title mb-0">{{ $tableTitle ?? 'Records' }}</h2>
            @if (!empty($tableAction))
                <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ $tableAction }}</button>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        @foreach ($columns as $column)
                            <th>{{ $column }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            @foreach ($row as $cell)
                                <td>{!! $cell !!}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif
