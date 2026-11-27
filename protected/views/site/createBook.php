
<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add New Book</h4>
                </div>

                <div class="card-body">

                    <?php $form = $this->beginWidget('CActiveForm'); ?>

                    <div class="mb-3">
                        <?php echo $form->labelEx($model, 'title', array('class'=>'form-label')); ?>
                        <?php echo $form->textField($model, 'title', array(
                            'class'=>'form-control',
                            'placeholder'=>'Enter book title'
                        )); ?>
                        <?php echo $form->error($model, 'title', array('class'=>'text-danger')); ?>
                    </div>

                    <div class="mb-3">
                        <?php echo $form->labelEx($model, 'author', array('class'=>'form-label')); ?>
                        <?php echo $form->textField($model, 'author', array(
                            'class'=>'form-control',
                            'placeholder'=>'Enter author name'
                        )); ?>
                        <?php echo $form->error($model, 'author', array('class'=>'text-danger')); ?>
                    </div>

                    <div class="mb-3">
                        <?php echo $form->labelEx($model, 'isbn', array('class'=>'form-label')); ?>
                        <?php echo $form->textField($model, 'isbn', array(
                            'class'=>'form-control',
                            'placeholder'=>'Enter ISBN'
                        )); ?>
                        <?php echo $form->error($model, 'isbn', array('class'=>'text-danger')); ?>
                    </div>

                    <div class="mb-3">

    <?php echo $form->labelEx($model, 'category_id', array('class'=>'form-label')); ?>

    <?php
    $categoryList = CHtml::listData(
        $categories,
        'id',
        'name'
    );

    echo $form->dropDownList(
        $model,
        'category_id',
        $categoryList,
        array(
            'class'=>'form-select',
            'prompt'=>'Select Category'
        )
    );
    ?>

    <?php echo $form->error($model, 'category_id', array('class'=>'text-danger')); ?>

</div>

                    <div class="mb-3">
                        <?php echo $form->labelEx($model, 'publisher', array('class'=>'form-label')); ?>
                        <?php echo $form->textField($model, 'publisher', array(
                            'class'=>'form-control',
                            'placeholder'=>'Enter publisher'
                        )); ?>
                    </div>

                    <div class="mb-3">
                        <?php echo $form->labelEx($model, 'publication_year', array('class'=>'form-label')); ?>
                        <?php echo $form->textField($model, 'publication_year', array(
                            'class'=>'form-control',
                            'placeholder'=>'Enter publication year'
                        )); ?>
                    </div>

                    <div class="mb-3">
                        <?php echo $form->labelEx($model, 'quantity', array('class'=>'form-label')); ?>
                        <?php echo $form->textField($model, 'quantity', array(
                            'class'=>'form-control',
                            'placeholder'=>'Enter total quantity',
                            'value'=>1
                        )); ?>
                        <?php echo $form->error($model, 'quantity', array('class'=>'text-danger')); ?>
                    </div>

                    <div class="d-flex gap-2">

                        <?php echo CHtml::submitButton('Save Book', array(
                            'class'=>'btn btn-primary'
                        )); ?>

                        <?php echo CHtml::link('Cancel', array('site/books'), array(
                            'class'=>'btn btn-secondary'
                        )); ?>

                    </div>

                    <?php $this->endWidget(); ?>

                </div>
            </div>

        </div>
    </div>

</div>
