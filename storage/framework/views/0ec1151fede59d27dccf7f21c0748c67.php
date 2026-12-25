<?php $__env->startSection('title', 'ប្រតិបត្តិការ'); ?>
<?php $__env->startSection('page-title', 'គ្រប់គ្រងប្រតិបត្តិការ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" class="form-control form-control-sm" style="width:160px"
               placeholder="ស្វែងរក..." value="<?php echo e(request('search')); ?>">
        <select name="type" class="form-select form-select-sm" style="width:120px">
            <option value="">ប្រភេទទាំងអស់</option>
            <option value="income" <?php if(request('type') === 'income'): echo 'selected'; endif; ?>>ចំណូល</option>
            <option value="expense" <?php if(request('type') === 'expense'): echo 'selected'; endif; ?>>ចំណាយ</option>
        </select>
        <select name="category_id" class="form-select form-select-sm" style="width:150px">
            <option value="">ប្រភេទទាំងអស់</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cat->id); ?>" <?php if(request('category_id') == $cat->id): echo 'selected'; endif; ?>><?php echo e($cat->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <input type="date" name="from" class="form-control form-control-sm" style="width:140px" value="<?php echo e(request('from')); ?>">
        <input type="date" name="to" class="form-control form-control-sm" style="width:140px" value="<?php echo e(request('to')); ?>">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        <?php if(request()->hasAny(['search','type','category_id','from','to'])): ?>
            <a href="<?php echo e(route('transactions.index')); ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></a>
        <?php endif; ?>
    </form>
    <a href="<?php echo e(route('transactions.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> បង្កើតប្រតិបត្តិការ
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">ចំណងជើង</th>
                    <th>ប្រភេទ</th>
                    <th>Category</th>
                    <th>កាលបរិច្ឆេទ</th>
                    <th class="text-end">ចំនួន</th>
                    <th class="text-end pe-3">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3">
                            <a href="<?php echo e(route('transactions.show', $tx)); ?>" class="text-decoration-none text-dark fw-medium">
                                <?php echo e($tx->title); ?>

                            </a>
                        </td>
                        <td>
                            <span class="badge <?php echo e($tx->type === 'income' ? 'badge-income' : 'badge-expense'); ?>">
                                <?php echo e($tx->type === 'income' ? 'ចំណូល' : 'ចំណាយ'); ?>

                            </span>
                        </td>
                        <td><?php echo e($tx->category->name ?? '-'); ?></td>
                        <td><?php echo e($tx->transaction_date->format('d/m/Y')); ?></td>
                        <td class="text-end fw-semibold <?php echo e($tx->type === 'income' ? 'text-income' : 'text-expense'); ?>">
                            <?php echo e($tx->type === 'income' ? '+' : '-'); ?>$<?php echo e(number_format($tx->amount, 2)); ?>

                        </td>
                        <td class="text-end pe-3">
                            <a href="<?php echo e(route('transactions.edit', $tx)); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('transactions.destroy', $tx)); ?>" method="POST" class="d-inline"
                                  onsubmit="return confirm('តើអ្នកពិតជាចង់លុបមែនទេ?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">មិនទាន់មានប្រតិបត្តិការ</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($transactions->hasPages()): ?>
        <div class="card-footer bg-white"><?php echo e($transactions->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\@development\@dev_hean-sophea\expense-tracking-system\expense-tracker\resources\views/transactions/index.blade.php ENDPATH**/ ?>