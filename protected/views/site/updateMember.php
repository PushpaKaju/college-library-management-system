
<h2 class="mb-4">Edit Library Member</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <?php $form = $this->beginWidget('CActiveForm', array(
            'id' => 'member-update-form',
            'enableClientValidation' => true,
            'clientOptions' => array(
                'validateOnSubmit' => true,
            ),
        )); ?>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'full_name', array('class'=>'form-label')); ?>
            <?php echo $form->textField($model, 'full_name', array(
                'class'=>'form-control',
                'placeholder'=>'Enter full name'
            )); ?>
            <?php echo $form->error($model, 'full_name', array('class'=>'text-danger')); ?>
        </div>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'member_type', array('class'=>'form-label')); ?>
            <?php echo $form->dropDownList($model, 'member_type', array(
                'Student'=>'Student',
                'Teacher'=>'Teacher'
            ), array(
                'class'=>'form-select',
                'prompt'=>'Select Member Type'
            )); ?>
            <?php echo $form->error($model, 'member_type', array('class'=>'text-danger')); ?>
        </div>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'email', array('class'=>'form-label')); ?>
            <?php echo $form->textField($model, 'email', array(
                'class'=>'form-control',
                'placeholder'=>'Enter email address'
            )); ?>
            <?php echo $form->error($model, 'email', array('class'=>'text-danger')); ?>
        </div>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'phone', array('class'=>'form-label')); ?>
            <?php echo $form->textField($model, 'phone', array(
                'class'=>'form-control',
                'placeholder'=>'Enter phone number'
            )); ?>
            <?php echo $form->error($model, 'phone', array('class'=>'text-danger')); ?>
        </div>

        <div class="mb-3">
            <?php echo $form->labelEx($model, 'address', array('class'=>'form-label')); ?>
            <?php echo $form->textField($model, 'address', array(
                'class'=>'form-control',
                'placeholder'=>'Enter address'
            )); ?>
            <?php echo $form->error($model, 'address', array('class'=>'text-danger')); ?>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Member
        </button>

        <a href="<?php echo $this->createUrl('site/members'); ?>"
           class="btn btn-secondary">
            Cancel
        </a>

        <?php $this->endWidget(); ?>

    </div>
</div>
