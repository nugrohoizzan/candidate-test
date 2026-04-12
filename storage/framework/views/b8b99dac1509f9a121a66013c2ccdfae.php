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
<div class="min-h-screen bg-gray-50 pt-16 flex justify-center">

    <div class="w-[1200px]">

        
        <div class="flex justify-between items-start px-6 py-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Suppliers
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Manage timber suppliers and material sourcing.
                </p>
            </div>

            <a href="<?php echo e(route('suppliers.create')); ?>"
               class="flex items-center gap-2 bg-[#3F7A5C] hover:bg-[#35694e] text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm">
                + Add Supplier
            </a>
        </div>

        
        <div class="flex justify-between items-center px-6 mb-6">

            <div class="relative w-[320px]">
                <input type="text"
                       placeholder="Search suppliers by name..."
                       class="w-full pl-10 pr-3 py-2 rounded-lg border border-gray-300 shadow-sm text-sm focus:outline-none focus:ring-1 focus:ring-gray-400">
                <span class="absolute left-3 top-2.5 text-gray-400 text-sm">
                    🔍
                </span>
            </div>

            <div class="flex gap-2">
                <button class="flex items-center gap-2 border px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                    ⚙️ Filter
                </button>

                <a href="<?php echo e(route('suppliers.exportAll')); ?>"
                   class="flex items-center gap-2 border px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                    ⬇ Export
                </a>
            </div>

        </div>

        
        <div class="px-6 pb-8">
            <div class="bg-white border rounded-xl shadow-sm overflow-hidden">

                <table class="w-full">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-6 py-4 text-left">Name</th>
                            <th class="px-6 py-4 text-left">Total Layups</th>
                            <th class="px-6 py-4 text-left">Created At</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50 transition">

                            
                            <td class="px-6 py-4 flex items-center gap-4">

                                <?php
                                    $colors = [
                                        'bg-red-100 text-red-600',
                                        'bg-green-100 text-green-600',
                                        'bg-blue-100 text-blue-600',
                                        'bg-yellow-100 text-yellow-600',
                                        'bg-purple-100 text-purple-600'
                                    ];
                                    $color = $colors[$supplier->id % count($colors)];
                                    $initials = strtoupper(substr($supplier->name,0,2));
                                ?>

                                <div class="w-10 h-10 flex items-center justify-center rounded-full <?php echo e($color); ?> font-bold text-sm">
                                    <?php echo e($initials); ?>

                                </div>

                                <div>
                                    <div class="font-semibold text-gray-800 text-sm">
                                        <?php echo e($supplier->name); ?>

                                    </div>
                                    <div class="text-xs text-gray-500">
                                        ID: SUP-<?php echo e($supplier->created_at->format('Y')); ?>-<?php echo e($supplier->id); ?>

                                    </div>
                                </div>

                            </td>

                            
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?php echo e($supplier->layups_count ?? $supplier->layups->count()); ?>

                            </td>

                            
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?php echo e($supplier->created_at->format('M d, Y')); ?>

                            </td>

                            
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">

                                    <a href="<?php echo e(route('suppliers.layups.index', $supplier->id)); ?>"
                                       class="text-green-600 hover:underline text-sm">
                                        View
                                    </a>

                                    <a href="<?php echo e(route('suppliers.edit', $supplier->id)); ?>"
                                       class="text-blue-500 hover:underline text-sm">
                                        Edit
                                    </a>

                                    <form action="<?php echo e(route('suppliers.destroy', $supplier->id)); ?>"
                                          method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="text-red-500 hover:underline text-sm">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>

                
                <div class="flex justify-between items-center px-6 py-4 border-t text-sm text-gray-600">
                    <div>
                        Showing <?php echo e($suppliers->count()); ?> results
                    </div>

                    <div class="flex gap-2">
                        <button class="border px-3 py-1 rounded hover:bg-gray-100">‹</button>
                        <button class="border px-3 py-1 rounded hover:bg-gray-100">›</button>
                    </div>
                </div>

            </div>
        </div>

    </div>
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
<?php endif; ?><?php /**PATH E:\PENTING\CLT_TOOLBOX\candidate-test\resources\views/suppliers/index.blade.php ENDPATH**/ ?>