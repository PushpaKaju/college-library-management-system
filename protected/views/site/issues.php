
<h2 class="mb-4">Book Issue Records</h2>

<div class="mb-3">
    <a href="<?php echo $this->createUrl('site/issueBook'); ?>"
       class="btn btn-primary">
        Issue New Book
    </a>
</div>

<?php if (Yii::app()->user->hasFlash('success')): ?>
    <div class="alert alert-success">
        <?php echo Yii::app()->user->getFlash('success'); ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Member</th>
                <th>Book</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($issues)): ?>

                <?php foreach ($issues as $issue): ?>

                    <tr>
                        <td><?php echo CHtml::encode($issue->id); ?></td>

                        <td>
                            <?php echo CHtml::encode($issue->member->full_name); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($issue->book->title); ?>
                        </td>

                        <td><?php echo CHtml::encode($issue->issue_date); ?></td>

                        <td><?php echo CHtml::encode($issue->due_date); ?></td>

                        <td>
                            <?php echo $issue->return_date
                                ? CHtml::encode($issue->return_date)
                                : 'Not Returned'; ?>
                        </td>

                        <td>
                            <?php if ($issue->status === 'Issued'): ?>
                                <span class="badge bg-warning text-dark">
                                    Issued
                                </span>
                            <?php else: ?>
                                <span class="badge bg-success">
                                    Returned
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
    <?php if ($issue->status === 'Issued'): ?>

        <?php echo CHtml::beginForm(
            array('site/returnBook', 'id' => $issue->id),
            'post',
            array('style' => 'display:inline;')
        ); ?>

        <button type="submit"
                class="btn btn-sm btn-success"
                onclick="return confirm('Are you sure you want to return this book?');">
            Return Book
        </button>

        <?php echo CHtml::endForm(); ?>

    <?php else: ?>

        <span class="text-success">Completed</span>

    <?php endif; ?>
</td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="text-center">
                        No book issue records found.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>
</div>
