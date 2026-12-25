<?php $__env->startSection('title', 'របាយការណ៍'); ?>
<?php $__env->startSection('page-title', 'របាយការណ៍ហិរញ្ញវត្ថុ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex gap-2 align-items-center">
        <label class="form-label mb-0 small text-muted">ខែ/ឆ្នាំ:</label>
        <input type="month" name="month" class="form-control form-control-sm" style="width:160px"
               value="<?php echo e($month); ?>" onchange="this.form.submit()">
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-income-soft text-income"><i class="bi bi-arrow-down-circle"></i></div>
                <div>
                    <div class="text-muted small">ចំណូល (<?php echo e($incomeCount); ?> ប្រតិបត្តិការ)</div>
                    <div class="fs-5 fw-semibold text-income">$<?php echo e(number_format($incomeTotal, 2)); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-expense-soft text-expense"><i class="bi bi-arrow-up-circle"></i></div>
                <div>
                    <div class="text-muted small">ចំណាយ (<?php echo e($expenseCount); ?> ប្រតិបត្តិការ)</div>
                    <div class="fs-5 fw-semibold text-expense">$<?php echo e(number_format($expenseTotal, 2)); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-soft text-primary"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="text-muted small">សមតុល្យ</div>
                    <div class="fs-5 fw-semibold <?php echo e($balance >= 0 ? 'text-income' : 'text-expense'); ?>">
                        $<?php echo e(number_format($balance, 2)); ?>

                    </div>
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
            <div class="card-body p-0">
                <?php if($expenseByCategory->isEmpty()): ?>
                    <p class="text-muted text-center py-4 mb-0">មិនទាន់មានទិន្នន័យ</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">ប្រភេទ</th>
                                    <th>ចំនួន</th>
                                    <th class="text-end pe-3">សរុប</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $expenseByCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="ps-3"><?php echo e($item->category->name ?? '-'); ?></td>
                                        <td><?php echo e($item->count); ?></td>
                                        <td class="text-end pe-3 fw-semibold text-expense">
                                            $<?php echo e(number_format($item->total, 2)); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white border-0 pt-3 px-3">
                <h6 class="mb-0 fw-semibold">ប្រវត្តិប្រតិបត្តិការ</h6>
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
                            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-3"><?php echo e($tx->title); ?></td>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\@development\@dev_hean-sophea\expense-tracking-system\expense-tracker\resources\views/reports/index.blade.php ENDPATH**/ ?>