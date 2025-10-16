<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- CSS Dependencies -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
     <script src="https://cdn.tailwindcss.com"></script>
<script src="https://kit.fontawesome.com/a2e8b3f97f.js" crossorigin="anonymous"></script>

    <style>
        /* =====================================
           GLOBAL STYLES
        ===================================== */
        :root {
            --primary-color: #5A6EF0;
            --primary-hover: #4F61D9;
            --text-color: #333;
            --text-light: #777;
            --sidebar-bg: #fff;
            --main-bg: #F4F6FA;
            --card-bg: #fff;
            --border-color: #E6E9F0;
            --font-family: 'Inter', 'Segoe UI', sans-serif;
            --transition: all 0.25s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--main-bg);
            color: var(--text-color);
            line-height: 1.6;
           
        }

        a {
            color: var(--primary-color);
            text-decoration: none;
            transition: var(--transition);
        }

        a:hover {
            color: var(--primary-hover);
        }

        /* =====================================
           LAYOUT STRUCTURE
        ===================================== */
        .dashboard-container {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        /* =====================================
           SIDEBAR
        ===================================== */
        .sidebar {
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-header img {
            height: 45px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 15px 0;
            overflow-y: auto;
        }

        .sidebar-nav ul {
            list-style: none;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: var(--text-color);
            font-size: 15px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: var(--transition);
        }

        .nav-item a i {
            font-size: 18px;
            margin-right: 12px;
            opacity: 0.8;
        }

        .nav-item a:hover {
            background: #F4F6FF;
            color: var(--primary-color);
        }

        .nav-item.active a {
            background: #EEF1FF;
            color: var(--primary-color);
            border-left: 3px solid var(--primary-color);
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 15px 25px;
            border-top: 1px solid var(--border-color);
            font-size: 13px;
            color: var(--text-light);
            text-align: center;
            background-color: #fafafa;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */
        .main-content {
            display: flex;
            flex-direction: column;
        }

        .main-header {
            background: var(--card-bg);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .main-header h2 {
            font-size: 20px;
            font-weight: 600;
            color: #222;
        }

        .user-info {
            display: flex;
            align-items: center;
            font-size: 14px;
        }

        .user-avatar {
            margin-left: 15px;
            width: 35px;
            height: 35px;
            background: #E8ECFF;
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* =====================================
           MAIN BODY CONTENT
        ===================================== */
        .socials-table-section {
            padding: 30px;
            flex-grow: 1;
        }

        .table-header-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .create-btn {
            background: var(--primary-color);
            color: #fff;
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            transition: var(--transition);
        }

        .create-btn:hover {
            background: var(--primary-hover);
        }

        .create-btn i {
            margin-right: 6px;
        }

        /* =====================================
           CARD & TABLE
        ===================================== */
        .table-card {
            background: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.03);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead th {
            text-transform: uppercase;
            background: #F9FAFC;
            padding: 15px 20px;
            color: var(--text-light);
            font-weight: 600;
            border-bottom: 1px solid var(--border-color);
        }

        tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
        }

        tbody tr:hover {
            background: #FAFBFF;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            background: #E7F8EC;
            color: #3CB043;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            margin-left: 5px;
        }

        .edit-btn {
            background: #E8ECFF;
            color: var(--primary-color);
        }

        .edit-btn:hover {
            background: #D9E0FF;
        }

        .delete-btn {
            background: #FFE8E8;
            color: #E04444;
        }

        .delete-btn:hover {
            background: #FFD5D5;
        }

        /* =====================================
           CLEAN FOOTER (REMOVED BLUE)
        ===================================== */
        .main-footer {
            background: #FFFFFF;
            color: #888;
            padding: 12px 30px;
            text-align: right;
            font-size: 13px;
            border-top: 1px solid var(--border-color);
        }

        /* =====================================
           RESPONSIVE DESIGN
        ===================================== */
        @media (max-width: 992px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: -260px;
                height: 100vh;
                z-index: 999;
                transition: var(--transition);
            }

            .sidebar.active {
                left: 0;
            }

            .main-header {
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="" alt="Logo">
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="nav-item active"><a href="{{route('dashboard')}}"><i class="ri-dashboard-fill"></i> Dashboard</a></li>
                    <li class="nav-item"><a href="{{route('contact.index')}}"><i class="ri-question-fill"></i> Inquiries</a></li>
                    <li class="nav-item"><a href="{{route('countries.index')}}"><i class="ri-global-line"></i> Countries</a></li>
                    <li class="nav-item"><a href="{{route('courses.index')}}"><i class="ri-book-open-line"></i> Courses</a></li>
                    <li class="nav-item"><a href="{{route('branches.index')}}"><i class="ri-building-2-line"></i> Branches</a></li>
                    <li class="nav-item"><a href="{{route('blogs.index')}}"><i class="ri-file-text-line"></i> Blogs</a></li>
                    <li class="nav-item"><a href="{{route('pages.index')}}"><i class="ri-pages-line"></i> Pages</a></li>
                    <li class="nav-item"><a href="{{route('teams.index')}}"><i class="ri-team-line"></i> Teams</a></li>
                    <li class="nav-item"><a href="{{route('services.index')}}"><i class="ri-tools-line"></i> Services</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <p>&copy; 2025 Helpful</p>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <header class="main-header">
                <h2>@yield('header')</h2>
            
            </header>

            <section class="socials-table-section">
                @yield('main')
            </section>

            <footer class="main-footer">
                <p>© 2025 Helpful. All rights reserved.</p>
            </footer>
        </main>
    </div>
</body>
</html>
