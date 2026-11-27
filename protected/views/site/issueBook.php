
<h2 class="mb-4">Issue Books</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <?php $form = $this->beginWidget('CActiveForm', array(
            'id' => 'issue-book-form',
            'enableClientValidation' => true,
            'clientOptions' => array(
                'validateOnSubmit' => true,
            ),
        )); ?>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'member_id', array(
                'class' => 'form-label'
            )); ?>

            <?php
            $memberList = CHtml::listData(
                $members,
                'id',
                'full_name'
            );

            echo $form->dropDownList(
                $model,
                'member_id',
                $memberList,
                array(
                    'class' => 'form-select',
                    'prompt' => 'Select Member'
                )
            );
            ?>

            <?php echo $form->error($model, 'member_id', array(
                'class' => 'text-danger'
            )); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Select Books (Maximum 4)</label>

            <div class="border rounded p-3">

                <?php if (!empty($books)): ?>

                    <?php foreach ($books as $book): ?>

                        <div class="form-check mb-2">

                            <input
                                type="checkbox"
                                class="form-check-input book-checkbox"
                                name="book_ids[]"
                                value="<?php echo $book->id; ?>"
                                id="book_<?php echo $book->id; ?>"
                            >

                            <label
                                class="form-check-label"
                                for="book_<?php echo $book->id; ?>"
                            >
                                <?php echo CHtml::encode($book->title); ?>
                                (<?php echo $book->available_quantity; ?> available)
                            </label>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="text-danger mb-0">
                        No books are currently available.
                    </p>

                <?php endif; ?>

            </div>

            <small class="text-muted" id="book-count">
    0 of 4 books selected
</small>

<div class="text-danger" id="book-limit-error"></div>

<?php echo $form->error($model, 'book_id', array(
    'class' => 'text-danger'
)); ?>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'issue_date', array(
                'class' => 'form-label'
            )); ?>

            <?php echo $form->dateField($model, 'issue_date', array(
                'class' => 'form-control',
                'value' => date('Y-m-d')
            )); ?>

            <?php echo $form->error($model, 'issue_date', array(
                'class' => 'text-danger'
            )); ?>
        </div>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'due_date', array(
                'class' => 'form-label'
            )); ?>

            <?php echo $form->dateField($model, 'due_date', array(
                'class' => 'form-control'
            )); ?>

            <?php echo $form->error($model, 'due_date', array(
                'class' => 'text-danger'
            )); ?>
        </div>

        <button type="submit" class="btn btn-primary">
            Issue Books
        </button>

        <a href="<?php echo $this->createUrl('site/dashboard'); ?>"
           class="btn btn-secondary">
            Cancel
        </a>

        <?php $this->endWidget(); ?>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkboxes = document.querySelectorAll('.book-checkbox');
    const countText = document.getElementById('book-count');
    const errorText = document.getElementById('book-limit-error');

    checkboxes.forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            const selected = document.querySelectorAll(
                '.book-checkbox:checked'
            );

            if (selected.length > 4) {
                this.checked = false;
                errorText.textContent = 'You can select a maximum of 4 books.';
            } else {
                errorText.textContent = '';
            }

            const currentCount = document.querySelectorAll(
                '.book-checkbox:checked'
            ).length;

            countText.textContent = currentCount + ' of 4 books selected';

        });

    });

});
</script>
