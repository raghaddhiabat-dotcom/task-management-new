
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | TaskFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #0c1020;
            --panel: #1a2035;
            --border: rgba(255,255,255,.1);
            --muted: #a5aec8;
            --purple: #aa91ff;
            --pink: #ff809e;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: #f5f6ff;
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            background:
                radial-gradient(ellipse at 0% 5%, rgba(255,95,125,.2), transparent 40%),
                radial-gradient(ellipse at 95% 25%, rgba(117,79,255,.2), transparent 42%);
        }
        .sidebar {
            background: rgba(19,24,42,.94);
            border-right: 1px solid var(--border);
            min-height: 100vh;
            padding: 32px 22px;
        }
        .brand {
            font-size: 27px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }
        .brand span { color: var(--pink); }
        .side-link {
            display: block;
            padding: 14px 17px;
            margin-top: 9px;
            border-radius: 13px;
            color: var(--muted);
            text-decoration: none;
            transition: .2s;
        }
        .side-link:hover, .side-link.active {
            background: rgba(165,140,255,.15);
            color: #d6caff;
        }
        .main-content { padding: 42px 38px; }
        .heading h1 { font-weight: 800; font-size: 35px; }
        .heading p { color: var(--muted); }
        .glass-card {
            background: rgba(28,34,58,.8);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 27px;
            height: 100%;
        }
        .stat-label { color: var(--muted); font-size: 14px; }
        .stat-number { font-size: 38px; font-weight: 800; margin: 10px 0 0; }
        .purple { color: #c4b5fd; }
        .pink { color: #fda4af; }
        .blue { color: #93c5fd; }
        .green { color: #6ee7b7; }
        .task-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }
        .task-table th {
            color: var(--muted);
            font-weight: 500;
            padding: 10px 18px;
        }
        .task-table td {
            background: rgba(255,255,255,.045);
            padding: 18px;
        }
        .task-table td:first-child {
            border-radius: 12px 0 0 12px;
        }
        .task-table td:last-child {
            border-radius: 0 12px 12px 0;
        }
        .status {
            display: inline-block;
            border-radius: 30px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .completed {
            color: #6ee7b7;
            background: rgba(52,211,153,.13);
        }
        .progress-status {
            color: #93c5fd;
            background: rgba(96,165,250,.13);
        }
        .pending {
            color: #fcd34d;
            background: rgba(251,191,36,.13);
        }
        .section-title { font-weight: 750; margin-bottom: 20px; }
        @media (max-width: 767px) {
            .sidebar { min-height: auto; padding: 20px; }
            .main-content { padding: 25px 15px; }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 sidebar">
                <a href="/" class="brand">Task<span>Flow.</span></a>
                <p class="small mt-2 mb-4" style="color:var(--muted)">TEAM WORKSPACE</p>

                <nav>
                    <a class="side-link active" href="/dashboard">◈ &nbsp; Dashboard</a>
                    <a class="side-link" href="/tasks">☷ &nbsp; Tasks</a>
                    <a class="side-link" href="#overview">◉ &nbsp; Overview</a>
                    <a class="side-link" href="/">⌂ &nbsp; Home</a>
                </nav>
            </aside>

            <main class="col-md-9 col-lg-10 main-content">
                <div class="heading mb-5">
                    <h1>Workspace Dashboard</h1>
                    <p>Welcome to your team's productivity overview.</p>
                </div>

                <section id="overview" class="row g-4 mb-5">
                    <div class="col-sm-6 col-xl-3">
                        <div class="glass-card">
                            <div class="stat-label">Total Tasks</div>
                            <div class="stat-number purple">24</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="glass-card">
                            <div class="stat-label">Completed</div>
                            <div class="stat-number green">16</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="glass-card">
                            <div class="stat-label">In Progress</div>
                            <div class="stat-number blue">5</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="glass-card">
                            <div class="stat-label">Pending</div>
                            <div class="stat-number pink">3</div>
                        </div>
                    </div>
                </section>

                <section id="tasks">
                    <h3 class="section-title">Recent Tasks</h3>
                    <div class="glass-card">
                        <div class="table-responsive">
                            <table class="task-table">
                                <thead>
                                    <tr>
                                        <th>Task</th>
                                        <th>Assigned To</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Website Redesign</td>
                                        <td>Design Team</td>
                                        <td class="pink">High</td>
                                        <td><span class="status completed">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>Database Integration</td>
                                        <td>Development Team</td>
                                        <td class="blue">Medium</td>
                                        <td><span class="status progress-status">In Progress</span></td>
                                    </tr>
                                    <tr>
                                        <td>Testing &amp; Review</td>
                                        <td>QA Team</td>
                                        <td class="green">Low</td>
                                        <td><span class="status pending">Pending</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <p class="small mt-3" style="color:var(--muted)">
                        Demo data for the project initialization stage.
                    </p>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
