
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow | Smart Task Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #0c1020;
            --card: rgba(28, 34, 58, 0.72);
            --border: rgba(255,255,255,0.11);
            --text: #f5f6ff;
            --muted: #a5aec8;
            --purple: #a58cff;
            --pink: #ff809e;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Soft glowing background */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 0% 12%,
                    rgba(255, 95, 125, .25), transparent 38%),
                radial-gradient(ellipse at 90% 28%,
                    rgba(117, 79, 255, .23), transparent 40%),
                radial-gradient(ellipse at 50% 100%,
                    rgba(44, 87, 170, .14), transparent 45%);
        }

        .navbar {
            padding: 24px 0;
            border-bottom: 1px solid var(--border);
            background: rgba(12,16,32,.65);
            backdrop-filter: blur(15px);
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            color: white;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand span { color: var(--pink); }

        .nav-menu a {
            color: var(--muted);
            text-decoration: none;
            margin-left: 25px;
            font-size: 14px;
            transition: .3s;
        }

        .nav-menu a:hover { color: white; }

        .hero {
            padding: 105px 0 90px;
            text-align: center;
        }

        .eyebrow {
            display: inline-block;
            padding: 9px 18px;
            border: 1px solid rgba(165,140,255,.35);
            border-radius: 50px;
            background: rgba(165,140,255,.1);
            color: #c5b6ff;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 76px);
            font-weight: 800;
            letter-spacing: -2.5px;
            line-height: 1.12;
            margin: 28px auto;
        }

        .gradient-text {
            background: linear-gradient(90deg,
                #ff8ca7, #b7a1ff, #8bbcff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            color: var(--muted);
            max-width: 620px;
            margin: 0 auto 32px;
            font-size: 17px;
            line-height: 1.8;
        }

        .main-btn {
            display: inline-block;
            padding: 15px 30px;
            border-radius: 13px;
            background: linear-gradient(110deg,
                #ff7798, #8874f7);
            color: white;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 12px 35px rgba(155,102,230,.25);
            transition: .3s;
        }

        .main-btn:hover {
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 16px 40px rgba(155,102,230,.4);
        }

        .section-heading {
            margin-bottom: 35px;
        }

        .section-heading h2 {
            font-weight: 800;
            font-size: 34px;
            letter-spacing: -.7px;
        }

        .section-heading p { color: var(--muted); }

        .glass-card {
            height: 100%;
            padding: 32px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            backdrop-filter: blur(15px);
            transition: .3s;
        }

        .glass-card:hover {
            transform: translateY(-6px);
            border-color: rgba(165,140,255,.45);
            box-shadow: 0 15px 40px rgba(0,0,0,.15);
        }

        .icon-box {
            display: grid;
            place-items: center;
            width: 60px;
            height: 60px;
            border-radius: 17px;
            margin-bottom: 25px;
            font-size: 27px;
        }

        .icon-purple {
            background: rgba(165,140,255,.15);
            color: #c4b5fd;
        }

        .icon-pink {
            background: rgba(255,128,158,.15);
            color: #ff9bb3;
        }

        .icon-blue {
            background: rgba(96,165,250,.15);
            color: #93c5fd;
        }

        .glass-card h3 {
            font-size: 22px;
            font-weight: 750;
            margin-bottom: 14px;
        }

        .glass-card p {
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 0;
        }

        .task-panel {
            background: rgba(23,29,49,.85);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 30px;
        }

        .task-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 21px;
            background: rgba(255,255,255,.035);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 15px;
            margin-top: 14px;
        }

        .task-item h5 {
            font-size: 16px;
            font-weight: 650;
            margin: 0 0 6px;
        }

        .task-item small { color: var(--muted); }

        .status {
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .done {
            background: rgba(52,211,153,.13);
            color: #6ee7b7;
        }

        .progress-task {
            background: rgba(96,165,250,.14);
            color: #93c5fd;
        }

        .pending {
            background: rgba(251,191,36,.13);
            color: #fcd34d;
        }

        .stats-box {
            padding: 25px;
            background: rgba(255,255,255,.035);
            border: 1px solid var(--border);
            border-radius: 18px;
            text-align: center;
        }

        .stats-box h3 {
            font-size: 34px;
            font-weight: 800;
            color: #c4b5fd;
        }

        .stats-box p {
            color: var(--muted);
            margin: 0;
        }

        footer {
            border-top: 1px solid var(--border);
            color: var(--muted);
            padding: 30px 0;
            margin-top: 90px;
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero { padding: 75px 0; }
            .hero h1 { letter-spacing: -1px; }
            .nav-menu a { margin-left: 12px; }
            .task-panel { padding: 16px; }
            .task-item { padding: 15px; }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="/" class="brand">Task<span>Flow.</span></a>
            <div class="nav-menu">
                <a href="#features">Features</a>
                <a href="#tasks">Tasks</a>
                <a href="#overview">Overview</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero container">
        <span class="eyebrow">YOUR SMART WORKSPACE</span>

        <h1>
            Work smarter.<br>
            <span class="gradient-text">Achieve together.</span>
        </h1>

        <p>
            Bring your team, tasks, and goals together.
            A beautifully organized workspace designed
            to make every project easier to manage.
        </p>

        <a href="/dashboard" class="main-btn">
            Explore Workspace &rarr;
        </a>
    </section>

    <!-- User Roles -->
    <section id="features" class="container py-5">
        <div class="section-heading">
            <h2>Built for every role.</h2>
            <p>One platform. Different responsibilities. Better teamwork.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card">
                    <div class="icon-box icon-purple">&#9881;</div>
                    <h3>Administrator</h3>
                    <p>
                        Manage system users, departments,
                        and overall platform settings.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card">
                    <div class="icon-box icon-pink">&#9776;</div>
                    <h3>Manager</h3>
                    <p>
                        Assign responsibilities, set deadlines,
                        and monitor team performance.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card">
                    <div class="icon-box icon-blue">&#10003;</div>
                    <h3>Employee</h3>
                    <p>
                        Stay focused on assigned tasks,
                        track progress, and meet deadlines.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Task Preview -->
    <section id="tasks" class="container py-5">
        <div class="section-heading">
            <h2>Everything in one place.</h2>
            <p>A preview of how your team can organize daily work.</p>
        </div>

        <div class="task-panel">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">Task Overview</h4>
                <span class="eyebrow">DEMO PREVIEW</span>
            </div>

            <div class="task-item">
                <div>
                    <h5>Website Interface Design</h5>
                    <small>Design Team · High Priority</small>
                </div>
                <span class="status done">Completed</span>
            </div>

            <div class="task-item">
                <div>
                    <h5>Database Integration</h5>
                    <small>Development Team · Medium Priority</small>
                </div>
                <span class="status progress-task">In Progress</span>
            </div>

            <div class="task-item">
                <div>
                    <h5>Project Documentation</h5>
                    <small>Management Team · Low Priority</small>
                </div>
                <span class="status pending">Pending</span>
            </div>
        </div>
    </section>

    <!-- Statistics Preview -->
    <section id="overview" class="container py-5">
        <div class="section-heading">
            <h2>Progress at a glance.</h2>
            <p>Example statistics for the future dashboard.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="stats-box">
                    <h3>12</h3>
                    <p>Total Tasks</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-box">
                    <h3>8</h3>
                    <p>Completed Tasks</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-box">
                    <h3>4</h3>
                    <p>Active Tasks</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            &copy; <span id="year"></span>
            TaskFlow. All rights reserved.
            <div class="mt-2">Task Management System | Project Initialization</div>
        </div>
    </footer>

    <script>
        document.getElementById('year').textContent =
            new Date().getFullYear();
    </script>

</body>
</html>
