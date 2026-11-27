<div class="container mt-4">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Library Books</h2>
            <p class="text-muted">Manage and browse library books.</p>
        </div>

        <?php echo CHtml::link(
            '+ Add New Book',
            array('site/createBook'),
            array('class'=>'btn btn-primary')
        ); ?>
    </div>

    <!-- Success Message -->
    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success">
            <?php echo CHtml::encode(Yii::app()->user->getFlash('success')); ?>
        </div>
    <?php endif; ?>

    <!-- Search Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <?php echo CHtml::beginForm(array('site/books'), 'get'); ?>

            <div class="input-group">

                <?php echo CHtml::textField('search', $search, array(
                    'class'=>'form-control',
                    'placeholder'=>'Search by title, author, or category...'
                )); ?>

                <?php echo CHtml::submitButton('Search', array(
                    'class'=>'btn btn-primary'
                )); ?>

                <?php echo CHtml::link('Reset', array('site/books'), array(
                    'class'=>'btn btn-secondary'
                )); ?>

            </div>

            <?php echo CHtml::endForm(); ?>

        </div>
    </div>

    <!-- Books Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Available</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($books)): ?>

                            <?php foreach ($books as $book): ?>

                                <tr>
                                    <td><?php echo CHtml::encode($book->id); ?></td>
                                    <td><?php echo CHtml::encode($book->title); ?></td>
                                    <td><?php echo CHtml::encode($book->author); ?></td>

                                    <td>
    <span class="badge bg-info text-dark">
        <?php echo CHtml::encode(
            $book->category ? $book->category->name : 'No Category'
        ); ?>
    </span>
</td>
                                    <td><?php echo CHtml::encode($book->quantity); ?></td>
                                    <td><?php echo CHtml::encode($book->available_quantity); ?></td>

                                    <td>
                                        <?php echo CHtml::link(
                                            'Edit',
                                            array('site/updateBook', 'id'=>$book->id),
                                            array('class'=>'btn btn-sm btn-warning')
                                        ); ?>

                                        <?php echo CHtml::beginForm(
                                            array('site/deleteBook', 'id'=>$book->id),
                                            'post',
                                            array('style'=>'display:inline;')
                                        ); ?>

                                        <?php echo CHtml::submitButton('Delete', array(
                                            'class'=>'btn btn-sm btn-danger',
                                            'confirm'=>'Are you sure you want to delete this book?'
                                        )); ?>

                                        <?php echo CHtml::endForm(); ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No books found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
                <?php
$this->widget('CLinkPager', array(
    'pages' => $pages,
));
?>

            </div>
        </div>
    </div>
<?php
$this->widget('CLinkPager', array(
    'pages' => $pages,
    'header' => '',

    'firstPageLabel' => 'First',
    'prevPageLabel' => 'Previous',
    'nextPageLabel' => 'Next',
    'lastPageLabel' => 'Last',

    'htmlOptions' => array(
        'class' => 'pagination justify-content-center mt-3'
    ),

    'selectedPageCssClass' => 'active',
    'hiddenPageCssClass' => 'disabled',

    'internalPageCssClass' => 'page-item',

    'cssFile' => false,
));
?>

</div>