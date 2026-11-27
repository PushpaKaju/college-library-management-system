<div class="container mt-4">

    <h2 class="mb-4">Edit Category</h2>

    <?php $form = $this->beginWidget('CActiveForm'); ?>

    <div class="mb-3">
        <?php echo $form->label($model, 'name', array('class'=>'form-label')); ?>

        <?php echo $form->textField($model, 'name', array(
            'class'=>'form-control',
            'placeholder'=>'Enter category name'
        )); ?>

        <?php echo $form->error($model, 'name'); ?>
    </div>

    <div class="mb-3">
        <?php echo $form->label($model, 'description', array('class'=>'form-label')); ?>

        <?php echo $form->textArea($model, 'description', array(
            'class'=>'form-control',
            'rows'=>4,
            'placeholder'=>'Enter category description'
        )); ?>

        <?php echo $form->error($model, 'description'); ?>
    </div>

    <button type="submit" class="btn btn-primary">
        Update Category
    </button>

    <?php echo CHtml::link(
        'Cancel',
        array('categories'),
        array('class'=>'btn btn-secondary')
    ); ?>

    <?php $this->endWidget(); ?>

</div>