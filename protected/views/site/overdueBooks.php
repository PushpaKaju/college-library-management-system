
<h2 class="mb-4">Overdue Books</h2>

<p class="text-muted">
    Books that have passed their due date and have not yet been returned.
</p>

<!-- Student-wise Overdue Summary -->
<h4 class="mt-4 mb-3">Student-wise Overdue Summary</h4>

<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped align-middle">

        <thead class="table-dark">
            <tr>
                <th>Member Name</th>
                <th>Overdue Books</th>
                <th>Total Days Overdue</th>
                <th>Estimated Fine</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($overdueSummary)): ?>

                <?php foreach ($overdueSummary as $summary): ?>

                    <tr>
                        <td>
                            <?php echo CHtml::encode($summary['full_name']); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($summary['overdue_books']); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($summary['total_days_overdue']); ?>
                            days
                        </td>

                        <td>
                            <span class="badge bg-warning text-dark">
                                Rs. <?php echo number_format($summary['estimated_fine'], 2); ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4" class="text-center">
                        No members with overdue books.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>
</div>


<!-- Individual Overdue Books -->
<h4 class="mb-3">Overdue Book Details</h4>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">

        <thead class="table-dark">
            <tr>
                <th>Issue Id</th>
                <th>Member Name</th>
                <th>Book Title</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Days Overdue</th>
                <th>Estimated Fine</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($overdueBooks)): ?>

                <?php foreach ($overdueBooks as $issue): ?>

                    <?php
                        $today = new DateTime(date('Y-m-d'));
                        $dueDate = new DateTime($issue->due_date);

                        $daysOverdue = $dueDate->diff($today)->days;
                        $estimatedFine = $daysOverdue * 5;
                    ?>

                    <tr>
                        <td>
                            <?php echo CHtml::encode($issue->id); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($issue->member->full_name); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($issue->book->title); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($issue->issue_date); ?>
                        </td>

                        <td>
                            <?php echo CHtml::encode($issue->due_date); ?>
                        </td>

                        <td>
                            <span class="badge bg-danger">
                                <?php echo $daysOverdue; ?> days
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-warning text-dark">
                                Rs. <?php echo number_format($estimatedFine, 2); ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="text-center">
                        No Overdue Books found.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>
</div>
