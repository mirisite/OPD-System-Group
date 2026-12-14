<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews - Admin | LLCC3rd Healthcare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: #f8fafc; color: #333; line-height: 1.6; }

        .dashboard-container { display: flex; min-height: 100vh; }

        /* Sidebar (kept consistent with other admin pages) */
        .sidebar {
            width: 280px;
            min-width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar-header { padding: 30px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .logo { display: flex; align-items: center; gap: 15px; }
        .logo-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .logo-text { font-size: 20px; font-weight: 700; }
        .sidebar-nav { padding: 20px 0; }
        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 3px solid transparent;
        }
        .nav-item:hover, .nav-item.active { background: rgba(255, 255, 255, 0.1); border-left-color: #fff; }
        .nav-item i:first-child { margin-right: 15px; width: 20px; text-align: center; }
        .sidebar-footer { padding: 20px; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.1); margin-top: auto; }

        .main-content { flex: 1; margin-left: 280px; min-width: 0; transition: margin-left 0.3s ease; }
        .top-header {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header-left { display: flex; align-items: center; gap: 20px; }
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
            padding: 8px;
        }
        .top-header h1 { font-size: 24px; font-weight: 600; color: #333; }
        .dashboard-content { padding: 30px; }

        .page-header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            flex-wrap: wrap;
        }
        .page-title { font-size: 28px; font-weight: 700; color: #333; margin-bottom: 8px; }
        .page-subtitle { color: #666; font-size: 16px; max-width: 820px; }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 600;
            font-size: 12px;
            border: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .filters {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e8eaed;
            padding: 18px;
            margin-bottom: 18px;
        }
        .filters-row {
            display: grid;
            grid-template-columns: 1.4fr 0.6fr 0.8fr 0.6fr auto;
            gap: 12px;
            align-items: end;
        }
        .field label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; }
        .input, .select {
            width: 100%;
            padding: 12px 12px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            background: #f8fafc;
            font-weight: 600;
            color: #0f172a;
            transition: all 0.2s ease;
        }
        .input:focus, .select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.12);
        }
        .btn {
            border: none;
            border-radius: 10px;
            padding: 12px 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            justify-content: center;
        }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(102, 126, 234, 0.25); }
        .btn-ghost { background: #f1f5f9; color: #0f172a; border: 1px solid #e2e8f0; }
        .btn-ghost:hover { background: #e2e8f0; }

        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e8eaed;
            overflow: hidden;
        }
        .table-header {
            padding: 16px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }
        .table-header strong { color: #0f172a; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 880px; }
        th, td { padding: 14px 14px; border-bottom: 1px solid #eef2f7; vertical-align: top; }
        th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.06em; color: #64748b; background: white; position: sticky; top: 0; z-index: 1; }
        tr:hover td { background: #fafbff; }
        .muted { color: #64748b; font-size: 12px; }
        .name { font-weight: 800; color: #0f172a; }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 800;
            font-size: 12px;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .chip.visible { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        .chip.hidden { background: #fff1f2; color: #9f1239; border-color: #fecdd3; }
        .rating { display: flex; gap: 3px; align-items: center; }
        .star { color: #fbbf24; }
        .star.empty { color: #e2e8f0; }
        .comment {
            max-width: 520px;
            color: #0f172a;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .pagination {
            padding: 16px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .pager { display: flex; gap: 8px; flex-wrap: wrap; }
        .page-link {
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #0f172a;
            text-decoration: none;
            font-weight: 800;
            font-size: 12px;
        }
        .page-link:hover { background: #f1f5f9; }
        .page-link.active { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-color: transparent; }
        .empty-state {
            text-align: center;
            padding: 70px 20px;
            color: #64748b;
        }
        .empty-state i { font-size: 54px; color: #667eea; opacity: 0.35; margin-bottom: 14px; }
        .empty-state h3 { color: #0f172a; font-size: 20px; margin-bottom: 6px; }

        @media (max-width: 980px) {
            .filters-row { grid-template-columns: 1fr 1fr; }
            .filters-row .field:nth-child(1) { grid-column: 1 / -1; }
            .filters-row .field:nth-child(4) { grid-column: 1 / -1; }
            .filters-row .actions-inline { grid-column: 1 / -1; display: flex; gap: 10px; }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.sidebar-open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: inline-flex; }
            .dashboard-content { padding: 15px; }
        }
        </style>
</head>
<body>
    <div class="dashboard-container">
        @include('admin.sidebar-admin')
        <div class="main-content">
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><i class="fas fa-star"></i> Reviews</h1>
                </div>
                <div class="pill">
                    <i class="fas fa-database"></i>
                    {{ number_format($totalRows) }} total
                </div>
            </header>

            <div class="dashboard-content">
                <div class="page-header">
                    <div>
                        <h2 class="page-title">Patient Reviews</h2>
                        <p class="page-subtitle">View all reviews submitted by patients. Use search and filters to quickly find feedback.</p>
                    </div>
                </div>

                <form class="filters" method="GET" action="{{ route('admin.reviews') }}">
                    <div class="filters-row">
                        <div class="field">
                            <label for="q">Search</label>
                            <input class="input" id="q" name="q" value="{{ $q }}" placeholder="Review ID, Appointment ID, patient/doctor name, comment...">
                        </div>
                        <div class="field">
                            <label for="rating">Rating</label>
                            <select class="select" id="rating" name="rating">
                                <option value="">All</option>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" @selected($rating === (string) $i)>{{ $i }} stars</option>
                                @endfor
                            </select>
                        </div>
                        <div class="field">
                            <label for="visibility">Visibility</label>
                            <select class="select" id="visibility" name="visibility">
                                <option value="">All</option>
                                <option value="visible" @selected($visibility === 'visible')>Visible</option>
                                <option value="hidden" @selected($visibility === 'hidden')>Hidden</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="per_page">Per page</label>
                            <select class="select" id="per_page" name="per_page">
                                @foreach ($allowedPerPage as $n)
                                    <option value="{{ $n }}" @selected($perPage === $n)>{{ $n }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="actions-inline">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-filter"></i> Apply
                            </button>
                            <a class="btn btn-ghost" href="{{ route('admin.reviews') }}">
                                <i class="fas fa-rotate-left"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>

                <div class="table-card">
                    <div class="table-header">
                        <div>
                            <strong>Results</strong>
                            <span class="muted">Showing {{ number_format(min($totalRows, $offset + 1)) }}–{{ number_format(min($totalRows, $offset + $perPage)) }} of {{ number_format($totalRows) }}</span>
                        </div>
                        <div class="muted">Sorted by newest first</div>
                    </div>

                    @if ($reviews->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-face-frown"></i>
                            <h3>No reviews found</h3>
                            <p>Try adjusting your search or filters.</p>
                        </div>
                    @else
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Review</th>
                                        <th>Patient</th>
                                        <th>Doctor</th>
                                        <th>Rating</th>
                                        <th>Comment</th>
                                        <th>Visibility</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reviews as $r)
                                        <tr>
                                            <td>
                                                <div class="name">#{{ (int) $r->id }}</div>
                                                <div class="muted">Appointment: #{{ (int) $r->appointment_id }}</div>
                                                <div class="muted">Created: {{ $r->created_at ? \Carbon\Carbon::parse($r->created_at)->format('M j, Y g:i A') : '' }}</div>
                                            </td>
                                            <td>
                                                <div class="name">{{ trim($r->patient_first_name . ' ' . $r->patient_last_name) }}</div>
                                                <div class="muted">{{ $r->patient_email }}</div>
                                                <div class="muted">ID: {{ (int) $r->patient_id }}</div>
                                            </td>
                                            <td>
                                                <div class="name">Dr. {{ trim($r->doctor_first_name . ' ' . $r->doctor_last_name) }}</div>
                                                <div class="muted">{{ $r->category_name ?? '' }}</div>
                                                <div class="muted">ID: {{ (int) $r->doctor_id }}</div>
                                            </td>
                                            <td>
                                                <div class="rating">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span class="{{ $i <= max(0, min(5, (int) $r->rating)) ? 'star' : 'star empty' }}"><i class="fas fa-star"></i></span>
                                                    @endfor
                                                </div>
                                                <div class="muted">{{ (int) $r->rating }}/5</div>
                                            </td>
                                            <td>
                                                <div class="comment">
                                                    @if (($r->comment ?? '') !== '')
                                                        {!! nl2br(e($r->comment)) !!}
                                                    @else
                                                        <span class="muted">No comment</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if ((int) $r->is_visible === 1)
                                                    <span class="chip visible"><i class="fas fa-eye"></i> Visible</span>
                                                @else
                                                    <span class="chip hidden"><i class="fas fa-eye-slash"></i> Hidden</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="pagination">
                            <div class="muted">
                                Page <strong>{{ $page }}</strong> of <strong>{{ $totalPages }}</strong>
                            </div>
                            <div class="pager">
                                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => 1]) }}">First</a>
                                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => max(1, $page - 1)]) }}">Prev</a>

                                @php
                                    $window = 2;
                                    $start = max(1, $page - $window);
                                    $end = min($totalPages, $page + $window);
                                @endphp
                                @for ($p = $start; $p <= $end; $p++)
                                    <a class="page-link {{ $p === $page ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['page' => $p]) }}">{{ $p }}</a>
                                @endfor

                                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => min($totalPages, $page + 1)]) }}">Next</a>
                                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $totalPages]) }}">Last</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('menuToggle')?.addEventListener('click', function () {
            document.querySelector('.sidebar')?.classList.toggle('sidebar-open');
        });
        document.addEventListener('click', function (e) {
            var sidebar = document.querySelector('.sidebar');
            var toggle = document.getElementById('menuToggle');
            if (window.innerWidth <= 768 && sidebar && toggle && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('sidebar-open');
            }
        });
    </script>
</body>
</html>
