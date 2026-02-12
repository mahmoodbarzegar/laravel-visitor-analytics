<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>

    <div class="container my-5">
        <h2>Visit analysis</h2>

        <div class="row my-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">Total Visits: {{ $stats['total_visits'] }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">Unique Visits (IP): {{ $stats['unique_ips'] }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">Today visits: {{ $stats['today_visits'] }}</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card p-3">
                    <canvas id="visitChart"></canvas>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <h5> Most visited pages</h5>
                    <table class="table">
                        <thead><tr><th>URL</th><th>تعداد</th></tr></thead>
                        <tbody>
                        @foreach($topPages as $page)
                            <tr><td>{{ Str::limit($page->url, 30) }}</td><td>{{ $page->total }}</td></tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('visitChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($visitData->keys()) !!},
                datasets: [{
                    label: 'تعداد بازدید روزانه',
                    data: {!! json_encode($visitData->values()) !!},
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            }
        });
    </script>
</body>
</html>
