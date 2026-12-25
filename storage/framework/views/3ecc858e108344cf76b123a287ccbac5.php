<?php $__env->startSection('title', 'ប្រភេទ'); ?>
<?php $__env->startSection('page-title', 'គ្រប់គ្រងប្រភេទ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" class="form-control form-control-sm" style="width:180px"
               placeholder="ស្វែងរក..." value="<?php echo e(request('search')); ?>">
        <select name="type" class="form-select form-select-sm" style="width:140px">
            <option value="">ប្រភេទទាំងអស់</option>
            <option value="income" <?php if(request('type') === 'income'): echo 'selected'; endif; ?>>ចំណូល</option>
            <option value="expense" <?php if(request('type') === 'expense'): echo 'selected'; endif; ?>>ចំណាយ</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        <?php if(request()->hasAny(['search','type'])): ?>
            <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></a>
        <?php endif; ?>
    </form>
    <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> បង្កើតប្រភេទ
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">#</th>
                    <th>ឈ្មោះ</th>
                    <th>ប្រភេទ</th>
                    <th>ចំនួនប្រតិបត្តិការ</th>
                    <th class="text-end pe-3">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3"><?php echo e($categories->firstItem() + $loop->index); ?></td>
                        <td class="fw-medium"><?php echo e($category->name); ?></td>
                        <td>
                            <span class="badge <?php echo e($category->type === 'income' ? 'badge-income' : 'badge-expense'); ?>">
                                <?php echo e($category->type === 'income' ? 'ចំណូល' : 'ចំណាយ'); ?>

                            </span>
                        </td>
                        <td><?php echo e($category->transactions_count); ?></td>
                        <td class="text-end pe-3">
                            <a href="<?php echo e(route('categories.edit', $category)); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('categories.destroy', $category)); ?>" method="POST" class="d-inline"
                                  onsubmit="return confirm('តើអ្នកពិតជាចង់លុបប្រភេទនេះមែនទេ?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" <?php echo e($category->transactions_count > 0 ? 'disabled title=មានប្រតិបត្តិការ' : ''); ?>>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">មិនទាន់មានប្រភេទ</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($categories->hasPages()): ?>
        <div class="card-footer bg-white"><?php echo e($categories->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\@development\@dev_hean-sophea\expense-tracking-system\expense-tracker\resources\views/categories/index.blade.php ENDPATH**/ ?>