<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Inventory System'); ?> - <?php echo e(config('app.name', 'Laravel')); ?></title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa;
        }

        .wrapper {
            position: relative;
            width: 100%;
            align-items: stretch;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #1e3a5f;
            color: #fff;
            transition: transform 0.3s ease;
            z-index: 1040;
            overflow-y: auto;
        }

        .sidebar.hidden {
            transform: translateX(calc(-1 * var(--sidebar-width)));
        }

        .sidebar .sidebar-header {
            padding: 20px;
            background: #152a45;
        }

        .sidebar ul.components {
            padding: 20px 0;
        }

        .sidebar ul li a {
            padding: 15px 20px;
            font-size: 1em;
            display: block;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar ul li a:hover {
            background: #152a45;
            color: #4fc3f7;
        }

        .sidebar ul li.active > a {
            background: #152a45;
            color: #4fc3f7;
        }

        .sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
            margin-left: 0; /* Start with full width by default */
        }

        .content.sidebar-visible {
            margin-left: var(--sidebar-width);
        }

        .content.full-width {
            margin-left: 0;
        }

        .navbar {
            padding: 15px 20px;
            background: #fff;
            border: none;
            border-radius: 0;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
            margin-left: 0 !important; /* Force navbar to always use full width */
            width: 100% !important;
            position: relative;
            z-index: 1030; /* Ensure navbar stays above sidebar */
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,.05);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .stat-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .stat-card.warning {
            background: linear-gradient(135deg, #fc4a1a 0%, #f7b733 100%);
        }

        .stat-card.danger {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        }

        .table-actions {
            white-space: nowrap;
        }

        .badge-stock {
            font-size: 0.85em;
        }

        .badge-stock.low {
            background-color: #dc3545;
        }

        .badge-stock.normal {
            background-color: #198754;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(calc(-1 * var(--sidebar-width)));
            }
            .sidebar:not(.hidden) {
                transform: translateX(0);
            }
            .content {
                margin-left: 0;
            }
            .content:not(.full-width) {
                margin-left: 0;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar hidden">
            <div class="sidebar-header">
                <h4><i class="bi bi-box-seam"></i> Inventory System</h4>
            </div>

            <ul class="list-unstyled components">
                <li class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>

                <?php if(Auth::user()->hasAnyRole(['admin', 'super_admin', 'supply_officer'])): ?>
                <li class="<?php echo e(request()->routeIs('personnel.*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('personnel.index')); ?>"><i class="bi bi-people"></i> Personnel</a>
                </li>
                <li class="<?php echo e(request()->routeIs('ict-equipment.*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('ict-equipment.index')); ?>"><i class="bi bi-laptop"></i> ICT Equipment</a>
                </li>
                <li class="<?php echo e(request()->routeIs('office-supplies.*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('office-supplies.index')); ?>"><i class="bi bi-box"></i> Office Supplies</a>
                </li>
                <li class="<?php echo e(request()->routeIs('assignments.*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('assignments.index')); ?>"><i class="bi bi-arrow-left-right"></i> Assignments</a>
                </li>
                <?php endif; ?>

                <li class="<?php echo e(request()->routeIs('requests.my') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('requests.my')); ?>"><i class="bi bi-clipboard-list"></i> My Requests</a>
                </li>

                <?php if(Auth::user()->hasAnyRole(['admin', 'super_admin', 'supply_officer'])): ?>
                <li class="<?php echo e(request()->routeIs('requests.index') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('requests.index')); ?>"><i class="bi bi-clipboard-check"></i> All Requests</a>
                </li>
                <?php endif; ?>

                <?php if(Auth::user()->hasAnyRole(['admin', 'super_admin'])): ?>
                <li>
                    <a href="#adminSubmenu" data-bs-toggle="collapse" class="dropdown-toggle">
                        <i class="bi bi-gear"></i> Administration
                    </a>
                    <ul class="collapse list-unstyled <?php echo e(request()->routeIs('admin.*') ? 'show' : ''); ?>" id="adminSubmenu">
                        <li class="<?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
                            <a href="<?php echo e(route('admin.users')); ?>"><i class="bi bi-person-gear"></i> User Management</a>
                        </li>
                        <li class="<?php echo e(request()->routeIs('admin.reports*') ? 'active' : ''); ?>">
                            <a href="<?php echo e(route('admin.reports')); ?>"><i class="bi bi-graph-up"></i> Reports</a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if(Auth::user()->hasRole('super_admin')): ?>
                <li class="<?php echo e(request()->routeIs('super-admin.*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('super-admin.settings')); ?>"><i class="bi bi-shield-gear"></i> System Settings</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- Page Content -->
        <div class="content">
            <nav class="navbar">
                <div class="container-fluid">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="sidebarCollapse">
                        <i class="bi bi-list"></i>
                    </button>

                    <div class="dropdown">
                        <a class="dropdown-toggle text-decoration-none text-dark" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo e(Auth::user()?->name ?? 'Guest'); ?>

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider"></hr></li>
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Flash Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <?php echo e(session('warning')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Main Content -->
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Initialize sidebar state
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const content = document.querySelector('.content');
            
            // Start with sidebar hidden
            sidebar.classList.add('hidden');
            content.classList.remove('sidebar-visible');
        });

        // Sidebar toggle
        document.getElementById('sidebarCollapse').addEventListener('click', function () {
            const sidebar = document.querySelector('.sidebar');
            const content = document.querySelector('.content');
            const navbar = document.querySelector('.navbar');
            
            if (sidebar.classList.contains('hidden')) {
                // Show sidebar
                sidebar.classList.remove('hidden');
                content.classList.add('sidebar-visible');
                // Ensure navbar stays aligned with content
                navbar.style.marginLeft = 'var(--sidebar-width)';
            } else {
                // Hide sidebar
                sidebar.classList.add('hidden');
                content.classList.remove('sidebar-visible');
                // Ensure navbar stays full width
                navbar.style.marginLeft = '0';
            }
        });

        // Initialize DataTables
        $(document).ready(function() {
            $('.datatable').DataTable({
                responsive: true,
                pageLength: 25,
            });
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>