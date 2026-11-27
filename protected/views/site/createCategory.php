<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add New Category</h4>
                </div>

                <div class="card-body">

                    <?php $form = $this->beginWidget('CActiveForm'); ?>

                    <div class="mb-3">

                        <?php echo $form->label(
                            $model,
                            'name',
                            array('class'=>'form-label')
                        ); ?>

                        <?php echo $form->textField(
                            $model,
                            'name',
                            array(
                                'class'=>'form-control',
                                'placeholder'=>'Enter category name'
                            )
                        ); ?>

                        <?php echo $form->error(
                            $model,
                            'name',
                            array('class'=>'text-danger')
                        ); ?>

                    </div>

                    <div class="mb-3">

                        <?php echo $form->labelEx(
                            $model,
                            'description',
                            array('class'=>'form-label')
                        ); ?>

                        <?php echo $form->textArea(
                            $model,
                            'description',
                            array(
                                'class'=>'form-control',
                                'rows'=>4,
                                'placeholder'=>'Enter category description'
                            )
                        ); ?>

                    </div>

                    <?php echo CHtml::submitButton(
                        'Save Category',
                        array('class'=>'btn btn-primary')
                    ); ?>

                    <?php echo CHtml::link(
                        'Cancel',
                        array('site/categories'),
                        array('class'=>'btn btn-secondary')
                    ); ?>

                    <?php $this->endWidget(); ?>

                </div>
            </div>

        </div>
    </div>

</div>