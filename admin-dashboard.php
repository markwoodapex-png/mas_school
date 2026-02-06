<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>High-Level Admin Portal | IBIS School</title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --sidebar-width: 280px;
            --topbar-height: 80px;
            --bg-light: #f4f7f1;
            --accent-green-light: #d8e6c4;
        }

        body {
            background-color: var(--bg-light);
            display: flex;
            min-height: 100vh;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
        }

        /* Sidebar Styling */
        .dashboard-sidebar {
            width: var(--sidebar-width);
            background: var(--imperial-navy);
            color: white;
            display: flex;
            flex-direction: column;
            transition: var(--transition-elite);
            z-index: 1000;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 2.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid var(--imperial-gold);
            background: white;
            padding: 2px;
        }

        .sidebar-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--imperial-gold);
            letter-spacing: 1px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 2.5rem 1rem;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .nav-link-dash {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            padding: 1.2rem 1.5rem;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .nav-link-dash svg {
            width: 22px;
            height: 22px;
            fill: currentColor;
            opacity: 0.6;
        }

        .nav-link-dash:hover,
        .nav-link-dash.active {
            color: white;
            background: rgba(132, 177, 59, 0.1);
        }

        .nav-link-dash.active {
            background: rgba(132, 177, 59, 0.15);
            color: var(--imperial-gold);
        }

        .nav-link-dash.active::after {
            content: '';
            position: absolute;
            right: 1.5rem;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--imperial-gold);
            box-shadow: 0 0 10px var(--imperial-gold);
        }

        .nav-link-dash:hover svg,
        .nav-link-dash.active svg {
            fill: var(--imperial-gold);
            opacity: 1;
        }

        .nav-link-dash.logout {
            margin-top: auto;
            color: #ff6b6b;
            background: rgba(255, 107, 107, 0.05);
        }

        .nav-link-dash.logout:hover {
            background: rgba(255, 107, 107, 0.1);
            color: #ff4d4d;
        }

        /* Main Content Container */
        .dashboard-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            position: relative;
        }

        /* Top Bar Styling */
        .topbar {
            height: var(--topbar-height);
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .dashboard-title-area h2 {
            font-size: 1.4rem;
            color: var(--imperial-navy);
            font-weight: 700;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .admin-avatar {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: var(--imperial-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--imperial-navy);
            font-weight: 700;
            font-size: 1.2rem;
            box-shadow: 0 5px 15px rgba(132, 177, 59, 0.2);
        }

        /* Content Area */
        .content-area {
            padding: 4rem;
            max-width: 1600px;
            width: 100%;
            margin: 0 auto;
        }

        .dashboard-section {
            display: none;
            animation: sectionFadeIn 0.6s ease;
        }

        .dashboard-section.active {
            display: block;
        }

        @keyframes sectionFadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-header {
            margin-bottom: 3.5rem;
        }

        .section-header h1 {
            font-size: 2.8rem;
            color: var(--imperial-navy);
            margin-bottom: 0.8rem;
            font-family: 'Playfair Display', serif;
        }

        .section-header p {
            color: var(--imperial-gray);
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .stat-dash-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(132, 177, 59, 0.05);
            transition: all 0.3s ease;
        }

        .stat-dash-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            border-color: var(--imperial-gold);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 15px;
            background: var(--imperial-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .stat-icon svg {
            width: 26px;
            height: 26px;
            fill: var(--imperial-gold);
        }

        .stat-dash-card h3 {
            font-size: 1rem;
            color: var(--imperial-gray);
            margin-bottom: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 2.4rem;
            font-weight: 800;
            color: var(--imperial-navy);
        }

        /* Content List Table Style */
        .data-table-container {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.03);
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .table-heading h2 {
            font-size: 1.6rem;
            color: var(--imperial-navy);
            font-family: 'Playfair Display', serif;
        }

        .action-btn {
            background: var(--imperial-accent);
            color: var(--imperial-navy);
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition-elite);
        }

        .action-btn:hover {
            background: var(--imperial-gold);
            color: white;
        }

        .record-list {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .record-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 2rem;
            background: #fafafa;
            border-radius: 14px;
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .record-row:hover {
            background: white;
            border-color: var(--imperial-gold);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
            transform: scale(1.01);
        }

        .record-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .record-initial {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--accent-green-light);
            color: var(--imperial-navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .record-status {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff4e5;
            color: #ff9800;
        }

        .status-active {
            background: #e6f7ef;
            color: #2e7d32;
        }

        @media (max-width: 1400px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .dashboard-sidebar {
                position: fixed;
                left: -100%;
                height: 100%;
            }

            .dashboard-sidebar.active {
                left: 0;
            }

            .topbar {
                padding: 0 2rem;
            }

            .content-area {
                padding: 2rem;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-header">
            <img src="images/logo.jpeg" alt="Logo" class="sidebar-logo">
            <span class="sidebar-title">IBIS</span>
        </div>

        <nav class="sidebar-nav">
            <a href="#" class="nav-link-dash active" onclick="switchSection('students')">
                <svg>
                    <use href="#icon-user" />
                </svg>
                <span>Students</span>
            </a>
            <a href="#" class="nav-link-dash" onclick="switchSection('teachers')">
                <svg>
                    <use href="#icon-academy" />
                </svg>
                <span>Teachers</span>
            </a>
            <a href="#" class="nav-link-dash" onclick="switchSection('admissions')">
                <svg>
                    <use href="#icon-edit" />
                </svg>
                <span>Admissions</span>
            </a>
            <a href="#" class="nav-link-dash" onclick="switchSection('announcements')">
                <svg>
                    <use href="#icon-mail" />
                </svg>
                <span>Announcements</span>
            </a>
            <a href="#" class="nav-link-dash" onclick="switchSection('setting')">
                <svg>
                    <use href="#icon-shield" />
                </svg>
                <span>Setting</span>
            </a>

            <a href="index.php" class="nav-link-dash logout">
                <svg>
                    <path
                        d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z" />
                </svg>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="dashboard-main">
        <!-- Top Bar -->
        <header class="topbar">
            <div class="dashboard-title-area">
                <h2 id="topbar-title">Student Management</h2>
            </div>

            <div class="admin-profile">
                <div class="profile-info" style="text-align: right;">
                    <p style="font-weight: 700; color: var(--imperial-navy); font-size: 0.95rem;">Principal Office</p>
                    <p style="font-size: 0.75rem; color: var(--imperial-gray);">admin@ibis.edu.pk</p>
                </div>
                <div class="admin-avatar">A</div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="content-area">

            <!-- SECTION: STUDENTS -->
            <div id="students" class="dashboard-section active">
                <div class="section-header">
                    <h1>Scholar Records.</h1>
                    <p>Overseeing the academic excellence of IBIS students.</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-dash-card">
                        <div class="stat-icon"><svg>
                                <use href="#icon-user" />
                            </svg></div>
                        <h3>Total Scholars</h3>
                        <div class="stat-number">124</div>
                    </div>
                    <div class="stat-dash-card">
                        <div class="stat-icon"><svg>
                                <use href="#icon-sparkle" />
                            </svg></div>
                        <h3>GPA Average</h3>
                        <div class="stat-number">3.8</div>
                    </div>
                    <div class="stat-dash-card">
                        <div class="stat-icon"><svg>
                                <use href="#icon-academy" />
                            </svg></div>
                        <h3>Attendance</h3>
                        <div class="stat-number">98%</div>
                    </div>
                    <div class="stat-dash-card">
                        <div class="stat-icon"><svg>
                                <use href="#icon-shield" />
                            </svg></div>
                        <h3>Compliance</h3>
                        <div class="stat-number">100%</div>
                    </div>
                </div>

                <div class="data-table-container">
                    <div class="table-heading">
                        <h2>Top Performing Scholars</h2>
                        <a href="#" class="action-btn">Export Report</a>
                    </div>
                    <div class="record-list">
                        <div class="record-row">
                            <div class="record-info">
                                <div class="record-initial">MA</div>
                                <div>
                                    <p style="font-weight: 700;">Muhammad Ali</p>
                                    <p style="font-size: 0.8rem; color: #888;">Grade 6 — Academic Excellence</p>
                                </div>
                            </div>
                            <div class="record-status status-active">Honors</div>
                        </div>
                        <div class="record-row">
                            <div class="record-info">
                                <div class="record-initial">SK</div>
                                <div>
                                    <p style="font-weight: 700;">Sara Khan</p>
                                    <p style="font-size: 0.8rem; color: #888;">Grade 4 — English Mastery</p>
                                </div>
                            </div>
                            <div class="record-status status-active">Top Tier</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION: TEACHERS -->
            <div id="teachers" class="dashboard-section">
                <div class="section-header">
                    <h1>Faculty Dashboard.</h1>
                    <p>Manage IBIS's elite institutional educators.</p>
                </div>
                <div class="data-table-container">
                    <div class="table-heading">
                        <h2>Active Faculty Members</h2>
                    </div>
                    <div class="record-list">
                        <div class="record-row">
                            <div class="record-info">
                                <div class="record-initial">SA</div>
                                <div>
                                    <p style="font-weight: 700;">Ms. Samreen Ali</p>
                                    <p style="font-size: 0.8rem; color: #888;">English & Humanities — Senior Faculty</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION: ADMISSIONS -->
            <div id="admissions" class="dashboard-section">
                <div class="section-header">
                    <h1>Admissions Pipeline.</h1>
                    <p>Review new student inquiries and waitlists.</p>
                </div>
                <div class="data-table-container">
                    <div class="table-heading">
                        <h2>Pending Inquiries</h2>
                    </div>
                    <div class="record-list">
                        <div class="record-row">
                            <div class="record-info">
                                <div class="record-initial">ZS</div>
                                <div>
                                    <p style="font-weight: 700;">Zainab Sheikh</p>
                                    <p style="font-size: 0.8rem; color: #888;">Applied for Grade 6</p>
                                </div>
                            </div>
                            <div class="record-status status-pending">In Review</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION: ANNOUNCEMENTS -->
            <div id="announcements" class="dashboard-section">
                <div class="section-header">
                    <h1>Campus Bulletins.</h1>
                    <p>Broadcast essential notices to the IBIS community.</p>
                </div>
                <div class="data-table-container">
                    <div class="table-heading">
                        <h2>Latest Notices</h2>
                    </div>
                    <div class="record-list">
                        <p style="color: #666; font-style: italic;">No active announcements.</p>
                    </div>
                </div>
            </div>

            <!-- SECTION: SETTING -->
            <div id="setting" class="dashboard-section">
                <div class="section-header">
                    <h1>Portal Settings.</h1>
                    <p>Configure institutional access and portal preferences.</p>
                </div>
                <div class="data-table-container">
                    <p>Account Security — Branding — User Management</p>
                </div>
            </div>

        </div>
    </main>

    <!-- Essential SVG Icons -->
    <svg style="display:none">
        <symbol id="icon-user" viewBox="0 0 24 24">
            <path
                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
        </symbol>
        <symbol id="icon-academy" viewBox="0 0 24 24">
            <path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z" />
        </symbol>
        <symbol id="icon-edit" viewBox="0 0 24 24">
            <path
                d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
        </symbol>
        <symbol id="icon-mail" viewBox="0 0 24 24">
            <path
                d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
        </symbol>
        <symbol id="icon-shield" viewBox="0 0 24 24">
            <path
                d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 2.18l7 3.12v4.7c0 4.54-3.12 8.79-7 9.88-3.88-1.09-7-5.34-7-9.88v-4.7l7-3.12z" />
        </symbol>
        <symbol id="icon-sparkle" viewBox="0 0 24 24">
            <path d="M11.5 3L13 8H18L14 11L15.5 16L11.5 13L7.5 16L9 11L5 8H10L11.5 3Z" />
            <path d="M20 10L21 12H23L21.5 13.5L22 15.5L20 14.5L18 15.5L18.5 13.5L17 12H19L20 10Z" />
        </symbol>
    </svg>

    <script>
        function switchSection(sectionId) {
            // Remove active class from all links
            document.querySelectorAll('.nav-link-dash').forEach(link => {
                link.classList.remove('active');
            });

            // Add active class to clicked link
            event.currentTarget.classList.add('active');

            // Hide all sections
            document.querySelectorAll('.dashboard-section').forEach(section => {
                section.classList.remove('active');
            });

            // Show target section
            document.getElementById(sectionId).classList.add('active');

            // Update TopBar title
            const titles = {
                'students': 'Student Management',
                'teachers': 'Faculty Directory',
                'admissions': 'Enrollment Pipeline',
                'announcements': 'Campus Notices',
                'setting': 'Portal Configuration'
            };
            document.getElementById('topbar-title').innerText = titles[sectionId];
        }
    </script>
</body>

</html>