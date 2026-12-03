@extends('layouts.app')

@section('title', 'Payment')
@section('page-title', 'Payment')

@section('content')
    <section class="row g-3">
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-cash-stack ic-cyan"></i></div><div><div class="stat-label">Collected</div><div class="stat-value">$42.8k</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-exclamation-circle ic-coral"></i></div><div><div class="stat-label">Pending</div><div class="stat-value">$6.2k</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-receipt ic-slate"></i></div><div><div class="stat-label">Invoices</div><div class="stat-value">1,284</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-graph-up-arrow ic-gold"></i></div><div><div class="stat-label">This Month</div><div class="stat-value">+12%</div></div></div></div>
    </section>

    <section class="sc-card card-body">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="card-title mb-0">Recent Payments</h2>
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Record Payment</button>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Invoice</th><th>Student</th><th>Class</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
          <tbody>
            <tr><td class="text-muted">INV-2026-001</td><td>Amara Olson</td><td>Class V</td><td>$450.00</td><td>Bank Transfer</td><td><span class="badge text-bg-success">Paid</span></td></tr>
            <tr><td class="text-muted">INV-2026-002</td><td>Julie Von</td><td>Class IV</td><td>$450.00</td><td>Cash</td><td><span class="badge text-bg-success">Paid</span></td></tr>
            <tr><td class="text-muted">INV-2026-003</td><td>Jocelyn Walker</td><td>Class II</td><td>$380.00</td><td>Card</td><td><span class="badge text-bg-warning">Pending</span></td></tr>
            <tr><td class="text-muted">INV-2026-004</td><td>Jaiden Zulauf</td><td>Class V</td><td>$450.00</td><td>Bank Transfer</td><td><span class="badge text-bg-success">Paid</span></td></tr>
            <tr><td class="text-muted">INV-2026-005</td><td>Trisha Berge</td><td>Class VI</td><td>$500.00</td><td>Cash</td><td><span class="badge text-bg-danger">Overdue</span></td></tr>
          </tbody>
        </table>
      </div>
    </section>
@endsection
