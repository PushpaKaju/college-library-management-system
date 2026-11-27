<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Book Categories</h2>
            <p class="text-muted">Manage your library book categories.</p>
        </div>

        <?php echo CHtml::link(
            '+ Add Category',
            array('site/createCategory'),
            array('class'=>'btn btn-primary')
        ); ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($categories)): ?>

                            <?php foreach ($categories as $category): ?>

                                <tr>
                                    <td><?php echo CHtml::encode($category->id); ?></td>
                                    <td><?php echo CHtml::encode($category->name); ?></td>
                                    <td><?php echo CHtml::encode($category->description); ?></td>
                                    <td>
    <?php
    echo CHtml::link(
        'Edit',
        array('updateCategory', 'id'=>$category->id),
        array('class'=>'btn btn-sm btn-primary')
    );
    ?>

    <?php
    echo CHtml::beginForm(
        array('deleteCategory', 'id'=>$category->id),
        'post',
        array('style'=>'display:inline;')
    );
    ?>

    <?php
    echo CHtml::submitButton('Delete', array(
        'class'=>'btn btn-sm btn-danger',
        'confirm'=>'Are you sure you want to delete this category?'
    ));
    ?>

    <?php echo CHtml::endForm(); ?>
</td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    No categories found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>