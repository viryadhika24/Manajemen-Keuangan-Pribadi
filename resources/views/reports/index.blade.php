@extends('layouts.app')

@section('title','Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Laporan & Grafik</h4>
</div>

<div class="row">
  <div class="col-md-4">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h6>Total Pemasukan</h6>
        <h3>Rp {{ number_format($income,0,',','.') }}</h3>
        <hr>
        <h6>Total Pengeluaran</h6>
        <h3>Rp {{ number_format($expense,0,',','.') }}</h3>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <canvas id="reportChart" height="120"></canvas>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const labels = @json($months);
  const incomeData = @json($incomeSeries);
  const expenseData = @json($expenseSeries);

  const ctx = document.getElementById('reportChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Pemasukan',
          data: incomeData,
          backgroundColor: 'rgba(54, 162, 235, 0.7)'
        },
        {
          label: 'Pengeluaran',
          data: expenseData,
          backgroundColor: 'rgba(255, 99, 132, 0.7)'
        }
      ]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return 'Rp ' + value.toLocaleString();
            }
          }
        }
      },
      interaction: { mode: 'index', intersect: false },
      responsive: true,
      plugins: {
        tooltip: {
          callbacks: {
            label: function(context) {
              return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString();
            }
          }
        }
      }
    }
  });
</script>
@endpush

@endsection
