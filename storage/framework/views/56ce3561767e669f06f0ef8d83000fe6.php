<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-income-soft text-income">
                    <i class="bi bi-arrow-down-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">ចំណូលសរុប</div>
                    <div class="fs-5 fw-semibold text-income">$<?php echo e(number_format($totalIncome, 2)); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-expense-soft text-expense">
                    <i class="bi bi-arrow-up-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">ចំណាយសរុប</div>
                    <div class="fs-5 fw-semibold text-expense">$<?php echo e(number_format($totalExpense, 2)); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-soft text-primary">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <div class="text-muted small">សមតុល្យ</div>
                    <div class="fs-5 fw-semibold <?php echo e($balance >= 0 ? 'text-income' : 'text-expense'); ?>">
                        $<?php echo e(number_format($balance, 2)); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-soft text-warning">
                    <i class="bi bi-list-check"></i>
                </div>
                <div>
                    <div class="text-muted small">ប្រតិបត្តិការ</div>
                    <div class="fs-5 fw-semibold"><?php echo e($totalTransactions); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white border-0 pt-3 px-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">ចំណូល និងចំណាយប្រចាំខែ (<?php echo e($year); ?>)</h6>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white border-0 pt-3 px-3">
                <h6 class="mb-0 fw-semibold">សេចក្តីសង្ខេបខែនេះ</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">ចំណូល</span>
                    <span class="fw-semibold text-income">$<?php echo e(number_format($monthlyIncome, 2)); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">ចំណាយ</span>
                    <span class="fw-semibold text-expense">$<?php echo e(number_format($monthlyExpense, 2)); ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-semibold">សមតុល្យ</span>
                    <span class="fw-semibold <?php echo e($monthlyBalance >= 0 ? 'text-income' : 'text-expense'); ?>">
                        $<?php echo e(number_format($monthlyBalance, 2)); ?>

                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white border-0 pt-3 px-3">
                <h6 class="mb-0 fw-semibold">ការបែងចែកចំណាយតាមប្រភេទ</h6>
            </div>
            <div class="card-body">
                <?php if($expenseByCategory->isEmpty()): ?>
                    <p class="text-muted text-center mb-0">មិនទាន់មានទិន្នន័យចំណាយ</p>
                <?php else: ?>
                    <canvas id="categoryChart" height="220"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white border-0 pt-3 px-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">ប្រតិបត្តិការថ្មីៗ</h6>
                <a href="<?php echo e(route('transactions.index')); ?>" class="btn btn-sm btn-outline-primary">មើលទាំងអស់</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">ចំណងជើង</th>
                                <th>ប្រភេទ</th>
                                <th>កាលបរិច្ឆេទ</th>
                                <th class="text-end pe-3">ចំនួន</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-3">
                                        <a href="<?php echo e(route('transactions.show', $tx)); ?>" class="text-decoration-none text-dark">
                                            <?php echo e($tx->title); ?>

                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo e($tx->type === 'income' ? 'badge-income' : 'badge-expense'); ?>">
                                            <?php echo e($tx->category->name ?? '-'); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($tx->transaction_date->format('d/m/Y')); ?></td>
                                    <td class="text-end pe-3 fw-semibold <?php echo e($tx->type === 'income' ? 'text-income' : 'text-expense'); ?>">
                                        <?php echo e($tx->type === 'income' ? '+' : '-'); ?>$<?php echo e(number_format($tx->amount, 2)); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">មិនទាន់មានប្រតិបត្តិការ</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const monthlyData = <?php echo json_encode($monthlyChart, 15, 512) ?>;
const labels = monthlyData.map(i => i.month);
const incomeData = monthlyData.map(i => parseFloat(i.income));
const expenseData = monthlyData.map(i => parseFloat(i.expense));

new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            { label: 'ចំណូល', data: incomeData, backgroundColor: 'rgba(25,135,84,0.7)', borderRadius: 4 },
            { label: 'ចំណាយ', data: expenseData, backgroundColor: 'rgba(220,53,69,0.7)', borderRadius: 4 }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true } }
    }
});

<?php if($expenseByCategory->isNotEmpty()): ?>
const catLabels = <?php echo json_encode($expenseByCategory->pluck('category.name'), 15, 512) ?>;
const catData = <?php echo json_encode($expenseByCategory->pluck('total'), 15, 512) ?>;
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels,
        datasets: [{
            data: catData,
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1','#20c997']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    }
});
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\@development\@dev_hean-sophea\expense-tracking-system\expense-tracker\resources\views/dashboard/index.blade.php ENDPATH**/ ?>