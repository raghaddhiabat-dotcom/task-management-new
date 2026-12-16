
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks | TaskFlow</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #0c1020;
            --panel: rgba(28, 34, 58, .85);
            --border: rgba(255, 255, 255, .1);
            --muted: #a5aec8;
            --pink: #ff809e;
            --purple: #a58cff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            color: #f5f6ff;
            background: var(--bg);
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 0% 10%,
                    rgba(255, 95, 125, .22), transparent 40%),
                radial-gradient(ellipse at 95% 30%,
                    rgba(117, 79, 255, .22), transparent 42%);
        }

        .sidebar {
            min-height: 100vh;
            padding: 32px 22px;
            background: rgba(19, 24, 42, .94);
            border-right: 1px solid var(--border);
        }

        .brand {
            color: white;
            text-decoration: none;
            font-size: 27px;
            font-weight: 800;
        }

        .brand span { color: var(--pink); }

        .side-link {
            display: block;
            margin-top: 9px;
            padding: 14px 17px;
            color: var(--muted);
            text-decoration: none;
            border-radius: 13px;
            transition: .2s;
        }

        .side-link:hover,
        .side-link.active {
            background: rgba(165, 140, 255, .15);
            color: #d6caff;
        }

        .main-content { padding: 42px 38px; }

        h1 {
            font-size: 35px;
            font-weight: 800;
        }

        .subtitle { color: var(--muted); }

        .glass-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 28px;
        }

        .search-input,
        .filter-select {
            width: 100%;
            padding: 13px 16px;
            color: white;
            background: rgba(255, 255, 255, .055);
            border: 1px solid var(--border);
            border-radius: 12px;
            outline: none;
        }

        .search-input:focus,
        .filter-select:focus {
            border-color: var(--purple);
        }

        .search-input::placeholder { color: var(--muted); }

        .filter-select option {
            background: #1a2035;
            color: white;
        }

        .task-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .task-table th {
            color: var(--muted);
            font-weight: 500;
            padding: 12px 16px;
            white-space: nowrap;
        }

        .task-table td {
            background: rgba(255, 255, 255, .045);
            padding: 19px 16px;
            vertical-align: middle;
        }

        .task-table td:first-child {
            border-radius: 12px 0 0 12px;
            font-weight: 650;
        }

        .task-table td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .badge-custom {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .high {
            background: rgba(255, 128, 158, .14);
            color: #fda4af;
        }

        .medium {
            background: rgba(251, 191, 36, .13);
            color: #fcd34d;
        }

        .low {
            background: rgba(96, 165, 250, .14);
            color: #93c5fd;
        }

        .completed {
            background: rgba(52, 211, 153, .13);
            color: #6ee7b7;
        }

        .in-progress {
            background: rgba(96, 165, 250, .14);
            color: #93c5fd;
        }

        .pending {
            background: rgba(251, 191, 36, .13);
            color: #fcd34d;
        }

        .count-label {
            color: var(--muted);
            font-size: 14px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
                padding: 20px;
            }

            .main-content { padding: 25px 15px; }
            .glass-card { padding: 16px; }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <aside class="col-md-3 col-lg-2 sidebar">
                <a href="/" class="brand">
                    Task<span>Flow.</span>
                </a>

                <p class="small mt-2 mb-4 subtitle">
                    TEAM WORKSPACE
                </p>

                <nav>
                    <a href="/dashboard" class="side-link">
                        ◈ &nbsp; Dashboard
                    </a>

                    <a href="/tasks" class="side-link active">
                        ☷ &nbsp; Tasks
                    </a>

                    <a href="/" class="side-link">
                        ⌂ &nbsp; Home
                    </a>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 main-content">

                <div class="mb-5">
                    <h1>Task Management</h1>
                    <p class="subtitle">
                        Organize, track, and manage your team's tasks.
                    </p>
                </div>

                <div class="glass-card">

                    <div class="row g-3 align-items-center mb-4">

                        <div class="col-md-7">
                            <input
                                type="text"
                                id="searchInput"
                                class="search-input"
                                placeholder="Search tasks..."
                                aria-label="Search tasks"
                            >
                        </div>

                        <div class="col-md-5">
                            <select
                                id="statusFilter"
                                class="filter-select"
                                aria-label="Filter tasks by status"
                            >
                                <option value="all">All Statuses</option>
                                <option value="completed">Completed</option>
                                <option value="in progress">In Progress</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>

                    </div>

                    <div class="table-responsive">
                        <table class="task-table">
                            <thead>
                                <tr>
                                    <th>Task Name</th>
                                    <th>Assigned To</th>
                                    <th>Priority</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody id="taskTableBody">

                                <tr data-status="completed">
                                    <td>Website Redesign</td>
                                    <td>Design Team</td>
                                    <td>
                                        <span class="badge-custom high">
                                            High
                                        </span>
                                    </td>
                                    <td>2026-12-01</td>
                                    <td>
                                        <span class="badge-custom completed">
                                            Completed
                                        </span>
                                    </td>
                                </tr>

                                <tr data-status="in progress">
                                    <td>Database Integration</td>
                                    <td>Development Team</td>
                                    <td>
                                        <span class="badge-custom medium">
                                            Medium
                                        </span>
                                    </td>
                                    <td>2026-12-05</td>
                                    <td>
                                        <span class="badge-custom in-progress">
                                            In Progress
                                        </span>
                                    </td>
                                </tr>

                                <tr data-status="pending">
                                    <td>System Testing</td>
                                    <td>QA Team</td>
                                    <td>
                                        <span class="badge-custom high">
                                            High
                                        </span>
                                    </td>
                                    <td>2026-12-10</td>
                                    <td>
                                        <span class="badge-custom pending">
                                            Pending
                                        </span>
                                    </td>
                                </tr>

                                <tr data-status="in progress">
                                    <td>Project Documentation</td>
                                    <td>Management Team</td>
                                    <td>
                                        <span class="badge-custom low">
                                            Low
                                        </span>
                                    </td>
                                    <td>2026-12-15</td>
                                    <td>
                                        <span class="badge-custom in-progress">
                                            In Progress
                                        </span>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <p id="taskCount" class="count-label mt-3 mb-0">
                        Showing 4 tasks
                    </p>

                    <p class="count-label mt-2 mb-0">
                        Demo tasks for project initialization.
                    </p>

                </div>
            </main>
        </div>
    </div>

    <script>
        const searchInput =
            document.getElementById('searchInput');

        const statusFilter =
            document.getElementById('statusFilter');

        const taskRows =
            document.querySelectorAll('#taskTableBody tr');

        const taskCount =
            document.getElementById('taskCount');

        function filterTasks() {
            const search =
                searchInput.value.toLowerCase().trim();

            const selectedStatus =
                statusFilter.value;

            let visibleCount = 0;

            taskRows.forEach(row => {
                const matchesSearch =
                    row.textContent.toLowerCase().includes(search);

                const matchesStatus =
                    selectedStatus === 'all' ||
                    row.dataset.status === selectedStatus;

                const visible =
                    matchesSearch && matchesStatus;

                row.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleCount++;
                }
            });

            taskCount.textContent =
                'Showing ' + visibleCount + ' tasks';
        }

        searchInput.addEventListener('input', filterTasks);
        statusFilter.addEventListener('change', filterTasks);
    </script>
</body>
</html>
