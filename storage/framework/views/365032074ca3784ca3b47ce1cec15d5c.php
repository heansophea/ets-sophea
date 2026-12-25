<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'ប្រព័ន្ធតាមដានចំណូល និងចំណាយ'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --income-color: #198754;
            --expense-color: #dc3545;
            --primary-color: #0d6efd;
        }
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background-color: #f4f6f9;
            min-height: 100vh;
        }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #1e293b;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.3s ease;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            margin: 0.15rem 0.75rem;
            padding: 0.65rem 1rem;
            font-weight: 500;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: var(--primary-color);
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.5rem;
        }
        .stat-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: transform 0.15s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .text-income { color: var(--income-color) !important; }
        .text-expense { color: var(--expense-color) !important; }
        .bg-income-soft { background: rgba(25,135,84,0.12); }
        .bg-expense-soft { background: rgba(220,53,69,0.12); }
        .bg-primary-soft { background: rgba(13,110,253,0.12); }
        .bg-warning-soft { background: rgba(255,193,7,0.15); }
        .table th { font-weight: 600; font-size: 0.85rem; color: #64748b; }
        .badge-income { background: rgba(25,135,84,0.15); color: #198754; }
        .badge-expense { background: rgba(220,53,69,0.15); color: #dc3545; }
        .card { border: none; border-radius: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        .btn { font-weight: 500; border-radius: 0.5rem; }
        .form-control, .form-select { border-radius: 0.5rem; }
        .page-title { font-weight: 600; color: #1e293b; }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                z-index: 1035;
            }
            .sidebar-overlay.show { display: block; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar d-flex flex-column" id="sidebar">
        <div class="p-3 border-bottom border-secondary">
            <a href="<?php echo e(route('dashboard')); ?>" class="d-flex align-items-center text-decoration-none text-white">
                <i class="bi bi-wallet2 fs-4 me-2"></i>
                <span class="fw-semibold">Expense Tracker</span>
            </a>
        </div>
        <nav class="nav flex-column py-3 flex-grow-1">
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="<?php echo e(route('transactions.index')); ?>" class="nav-link <?php echo e(request()->routeIs('transactions.*') ? 'active' : ''); ?>">
                <i class="bi bi-arrow-left-right me-2"></i> ប្រតិបត្តិការ
            </a>
            <a href="<?php echo e(route('categories.index')); ?>" class="nav-link <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>">
                <i class="bi bi-tags me-2"></i> ប្រភេទ
            </a>
            <a href="<?php echo e(route('reports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                <i class="bi bi-bar-chart-line me-2"></i> របាយការណ៍
            </a>
        </nav>
        <div class="p-3 border-top border-secondary">
            <div class="d-flex align-items-center text-white mb-2">
                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;">
                    <i class="bi bi-person"></i>
                </div>
                <div class="small">
                    <div class="fw-medium"><?php echo e(auth()->user()->name); ?></div>
                    <div class="text-secondary" style="font-size:0.75rem;"><?php echo e(auth()->user()->email); ?></div>
                </div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> ចាកចេញ
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="page-title h5 mb-0"><?php echo $__env->yieldContent('page-title'); ?></h1>
            </div>
            <div class="text-muted small d-none d-md-block">
                <i class="bi bi-calendar3 me-1"></i> <?php echo e(now()->translatedFormat('d F Y')); ?>

            </div>
        </header>

        <main class="p-3 p-md-4">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH F:\@development\@dev_hean-sophea\expense-tracking-system\expense-tracker\resources\views/layouts/app.blade.php ENDPATH**/ ?>