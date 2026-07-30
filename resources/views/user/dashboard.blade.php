<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom Styles -->
    <style>
        body {
            background: #f8fafc;
            color: #111827;
        }

        html {
            scroll-behavior: smooth;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #111827;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: .3s;
        }

        .sidebar a:hover {
            background: #1e293b;
            color: white;
        }

        .main {
            margin-left: 260px;
            padding: 25px;
        }

        .stat-card {
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .table {
            margin-bottom: 0;
        }

        @media(max-width:768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h3 class="fw-bold text-white mb-5">Resume Analyzer</h3>

        <a href="#dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="/"><i class="bi bi-upload"></i> Upload Resume</a>
        <a href="#history"><i class="bi bi-clock-history"></i> History</a>
        <a href="#charts"><i class="bi bi-bar-chart"></i> Charts</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100 mt-4">Logout</button>
        </form>

    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- HEADER -->
        <div id="dashboard" class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-0">Resume Dashboard</h2>
                <small class="text-secondary">Analyze and improve your resume</small>
            </div>

            <span class="badge bg-primary p-3">
                {{ Auth::user()->name }}
            </span>

        </div>

        <!-- STATS -->
        <div class="row g-4">

            <div class="col-md-3">
                <div class="card stat-card p-4">
                    <i class="bi bi-file-earmark-text fs-2 text-primary"></i>
                    <h3 class="mt-3">{{ $totalResumes }}</h3>
                    <p class="text-muted">Total Resumes</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-4">
                    <i class="bi bi-trophy fs-2 text-success"></i>
                    <h3 class="mt-3">{{ $highestScore }}%</h3>
                    <p class="text-muted">Highest ATS</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-4">
                    <i class="bi bi-graph-up-arrow fs-2 text-info"></i>
                    <h3 class="mt-3">{{ $averageScore }}%</h3>
                    <p class="text-muted">Average ATS</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card p-4">
                    <i class="bi bi-cloud-upload fs-2 text-warning"></i>
                    <h3 class="mt-3">{{ $remainingUploads }}</h3>
                    <p class="text-muted">Uploads Left</p>
                </div>
            </div>

        </div>

        <!-- ATS BREAKDOWN (UI ONLY) -->
        <div id="ats-breakdown" class="card p-4 mt-4">

            <h5 class="mb-4">ATS Breakdown Analysis</h5>

            <div class="mb-2 d-flex justify-content-between">
                <span>Skills</span><span>90%</span>
            </div>
            <div class="progress mb-3">
                <div class="progress-bar bg-success" style="width:90%"></div>
            </div>

            <div class="mb-2 d-flex justify-content-between">
                <span>Experience</span><span>80%</span>
            </div>
            <div class="progress mb-3">
                <div class="progress-bar bg-primary" style="width:80%"></div>
            </div>

            <div class="mb-2 d-flex justify-content-between">
                <span>Education</span><span>70%</span>
            </div>
            <div class="progress mb-3">
                <div class="progress-bar bg-info" style="width:70%"></div>
            </div>

            <div class="mb-2 d-flex justify-content-between">
                <span>Projects</span><span>60%</span>
            </div>
            <div class="progress">
                <div class="progress-bar bg-warning" style="width:60%"></div>
            </div>

        </div>

        <!-- ATS BREAKDOWN CHART -->
        <div id="charts" class="card p-4 mt-4">

            <h5 class="mb-4">ATS Breakdown Chart</h5>
            <canvas id="breakdownChart"></canvas>

        </div>

        <!-- HISTORY -->
        <div id="history" class="card p-4 mt-4">

            <h5 class="mb-3">Resume History</h5>

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Resume</th>
                            <th>ATS Score</th>
                            <th>Skills</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($resumes as $r)
                            <tr>
                                <td>{{ basename($r->resume) }}</td>

                                <td>
                                    @if ($r->ats_score >= 80)
                                        <span class="badge bg-success">{{ $r->ats_score }}%</span>
                                    @elseif($r->ats_score >= 50)
                                        <span class="badge bg-warning text-dark">{{ $r->ats_score }}%</span>
                                    @else
                                        <span class="badge bg-danger">{{ $r->ats_score }}%</span>
                                    @endif
                                </td>

                                <td>{{ $r->skills }}</td>
                                <td>{{ $r->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- CHART JS -->
    <script>
        new Chart(document.getElementById('breakdownChart'), {
            type: 'bar',
            data: {
                labels: ['Skills', 'Experience', 'Education', 'Projects', 'Structure', 'Contact'],
                datasets: [{
                    label: 'Score',
                    data: [25, 18, 8, 10, 7, 5]
                }]
            }
        });

        new Chart(document.getElementById('atsChart'), {
            type: 'line',
            data: {
                labels: [
                    @foreach ($resumes as $r)
                        "{{ $r->created_at->format('d M') }}",
                    @endforeach
                ],
                datasets: [{
                    label: 'ATS Score',
                    data: [
                        @foreach ($resumes as $r)
                            {{ $r->ats_score }},
                        @endforeach
                    ],
                    fill: true,
                    tension: 0.4
                }]
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
