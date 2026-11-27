
<h2 class="mb-4">Library Members</h2>

<div class="mb-3">
    <a href="<?php echo $this->createUrl('site/createMember'); ?>"
       class="btn btn-primary">
        + Register New Member
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Member Type</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($members)): ?>

                        <?php foreach ($members as $member): ?>
                            <tr>
                                <td><?php echo CHtml::encode($member->id); ?></td>
                                <td><?php echo CHtml::encode($member->full_name); ?></td>
                                <td><?php echo CHtml::encode($member->member_type); ?></td>
                                <td><?php echo CHtml::encode($member->email); ?></td>
                                <td><?php echo CHtml::encode($member->phone); ?></td>
                                <td><?php echo CHtml::encode($member->address); ?></td>
                                <td><?php echo CHtml::encode($member->created_at); ?></td>
                                <td>
    <a href="<?php echo $this->createUrl('site/updateMember', array('id'=>$member->id)); ?>"
       class="btn btn-sm btn-warning">
        Edit
    </a>

    <?php echo CHtml::beginForm(
        $this->createUrl('site/deleteMember', array('id'=>$member->id)),
        'post',
        array('style'=>'display:inline;')
    ); ?>

        <button type="submit"
                class="btn btn-sm btn-danger"
                onclick="return confirm('Are you sure you want to delete this member?');">
            Delete
        </button>

    <?php echo CHtml::endForm(); ?>
</td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                No members registered yet.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>
