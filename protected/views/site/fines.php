
<h2>Fine Management</h2>

<h3 class="mt-4 mb-3">Student-wise Fine Summary</h3>

<div class="table-responsive">

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>Member ID</th>
                <th>Student Name</th>
                <th>Fine Records</th>
                <th>Total Fine (Rs.)</th>
                <th>Paid Amount (Rs.)</th>
                <th>Unpaid Amount (Rs.)</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($fineSummary)): ?>

                <tr>
                    <td colspan="6" class="text-center">
                        No fine records found.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($fineSummary as $summary): ?>

                    <tr>
                        <td>
                            <?php echo CHtml::encode($summary['member_id']); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($summary['full_name']); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($summary['fine_records']); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($summary['total_fine'], 2); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($summary['paid_amount'], 2); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($summary['unpaid_amount'], 2); ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

</div>

<hr>

<h3 class="mt-4 mb-3">Individual Fine Records</h3>


<p>View all overdue book fines and their payment status.</p>

<table class="table table-bordered table-striped">

    <thead class="table-dark">
        <tr>
            <th>Fine ID</th>
            <th>Member Name</th>
            <th>Book Title</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Overdue Days</th>
            <th>Fine Amount (Rs.)</th>
            <th>Payment Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        <?php if (empty($fines)): ?>

            <tr>
                <td colspan="8" class="text-center">
                    No fine records found.
                </td>
            </tr>

        <?php else: ?>

            <?php foreach ($fines as $fine): ?>

                <tr>
                    <td><?php echo CHtml::encode($fine->id); ?></td>

                    <td>
                        <?php echo CHtml::encode($fine->issue->member->full_name); ?>
                    </td>

                    <td>
                        <?php echo CHtml::encode($fine->issue->book->title); ?>
                    </td>

                    <td>
                        <?php echo CHtml::encode($fine->issue->due_date); ?>
                    </td>

                    <td>
                        <?php echo CHtml::encode($fine->issue->return_date); ?>
                    </td>

                    <td><?php echo CHtml::encode($fine->overdue_days); ?></td>

                    <td>
                        Rs. <?php echo number_format($fine->fine_amount, 2); ?>
                    </td>

                    <td>
                        <?php if ($fine->payment_status === 'Paid'): ?>
                            <span class="badge bg-success">Paid</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Unpaid</span>
                        <?php endif; ?>
                    </td>
                    <td>
    <?php if ($fine->payment_status === 'Unpaid'): ?>

        <?php echo CHtml::beginForm(
            array('site/markFinePaid', 'id' => $fine->id),
            'post'
        ); ?>

        <button type="submit" class="btn btn-success btn-sm">
            Mark as Paid
        </button>

        <?php echo CHtml::endForm(); ?>

    <?php else: ?>

        <span class="text-success">Completed</span>

    <?php endif; ?>
</td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>

</table>
