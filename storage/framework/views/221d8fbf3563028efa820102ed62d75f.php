<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="p-6">
        <h2 class="text-xl mb-4">
            Layups - <?php echo e($supplier->name); ?>

        </h2>

        <div class="flex justify-between mb-4">
            <a href="<?php echo e(route('suppliers.layups.create', $supplier->id)); ?>"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                + Create Layup
            </a>

            <div class="flex gap-2 items-center">
                <a href="<?php echo e(route('suppliers.export', $supplier->id)); ?>"
                   class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded">
                    Export
                </a>

                <form action="<?php echo e(route('suppliers.import', $supplier->id)); ?>"
                      method="POST"
                      enctype="multipart/form-data"
                      class="flex gap-2 items-center">
                    <?php echo csrf_field(); ?>
                    <input type="file" name="file" class="border p-1 rounded" required>
                    <select name="mode" class="border p-1 rounded">
                        <option value="skip">Skip</option>
                        <option value="overwrite">Overwrite</option>
                        <option value="duplicate">Duplicate</option>
                    </select>
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                        Import
                    </button>
                </form>

                <form action="<?php echo e(route('suppliers.importCsv', $supplier->id)); ?>"
                      method="POST"
                      enctype="multipart/form-data"
                      class="flex gap-2 items-center">
                    <?php echo csrf_field(); ?>
                    <input type="file" name="file" class="border p-1 rounded" required>
                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                        Import CSV
                    </button>
                </form>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('conflicts')): ?>
<div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
<?php $__currentLoopData = session('conflicts'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="mb-3 border p-3 bg-white">
<div class="font-bold"><?php echo e($c['layup']); ?> - Layer <?php echo e($c['layer_order']); ?></div>

<table class="w-full mt-2 border">
<tr class="bg-gray-100">
<th class="p-2">Field</th>
<th class="p-2">Existing</th>
<th class="p-2">Incoming</th>
</tr>
<tr>
<td class="p-2">Thickness</td>
<td class="p-2"><?php echo e($c['existing']['thickness']); ?></td>
<td class="p-2"><?php echo e($c['incoming']['thickness']); ?></td>
</tr>
<tr>
<td class="p-2">Width</td>
<td class="p-2"><?php echo e($c['existing']['width']); ?></td>
<td class="p-2"><?php echo e($c['incoming']['width']); ?></td>
</tr>
<tr>
<td class="p-2">Angle</td>
<td class="p-2"><?php echo e($c['existing']['angle']); ?></td>
<td class="p-2"><?php echo e($c['incoming']['angle']); ?></td>
</tr>
</table>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Layers</th>
                    <th class="p-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $layups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="p-2 border"><?php echo e($layup->id); ?></td>
                        <td class="p-2 border"><?php echo e($layup->name); ?></td>
                        <td class="p-2 border"><?php echo e($layup->layers->count()); ?></td>
                        <td class="p-2 border">
                            <a href="<?php echo e(route('suppliers.layups.layers.index', [$supplier->id, $layup->id])); ?>"
                               class="text-green-600 mr-2">
                                Layers
                            </a>

                            <a href="<?php echo e(route('suppliers.layups.edit', [$supplier->id, $layup->id])); ?>"
                               class="text-blue-500 mr-2">
                                Edit
                            </a>

                            <form action="<?php echo e(route('suppliers.layups.destroy', [$supplier->id, $layup->id])); ?>"
                                  method="POST"
                                  class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="text-red-500">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center p-4">
                            No layups found
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH E:\PENTING\CLT_TOOLBOX\candidate-test\resources\views/layups/index.blade.php ENDPATH**/ ?>