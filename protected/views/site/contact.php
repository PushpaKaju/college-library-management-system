
<?php
/* @var $this SiteController */
/* @var $model ContactForm */
/* @var $form CActiveForm */

$this->pageTitle = 'Contact Us - ' . Yii::app()->name;

$this->breadcrumbs = array(
    'Contact',
);
?>

<div class="container py-4">

    <!-- Page Heading -->
    <div class="text-center mb-4">
        <h1 class="fw-bold">Contact Us</h1>

        <p class="text-muted">
            Have a question about our library?
            Send us a message using the form below.
        </p>
    </div>

    <div class="row justify-content-center">

        <div class="col-lg-8 col-md-10">

            <div class="card shadow-sm">

                <div class="card-body p-4">

                    <?php if (Yii::app()->user->hasFlash('contact')): ?>

                        <div class="alert alert-success" role="alert">
                            <i class="bi bi-check-circle me-2"></i>

                            <?php
                            echo Yii::app()->user->getFlash('contact');
                            ?>
                        </div>

                    <?php else: ?>

                        <p class="text-muted mb-4">
                            Fields marked with
                            <span class="text-danger">*</span>
                            are required.
                        </p>

                        <?php
                        $form = $this->beginWidget('CActiveForm', array(
                            'id' => 'contact-form',
                            'enableClientValidation' => true,
                            'clientOptions' => array(
                                'validateOnSubmit' => true,
                            ),
                        ));
                        ?>

                        <?php
                        echo $form->errorSummary(
                            $model,
                            '',
                            '',
                            array('class' => 'alert alert-danger')
                        );
                        ?>

                        <!-- Name -->
                        <div class="mb-3">

                            <?php
                            echo $form->labelEx(
                                $model,
                                'name',
                                array('class' => 'form-label')
                            );
                            ?>

                            <?php
                            echo $form->textField(
                                $model,
                                'name',
                                array(
                                    'class' => 'form-control',
                                    'placeholder' => 'Enter your full name',
                                )
                            );
                            ?>

                            <?php echo $form->error($model, 'name'); ?>

                        </div>

                        <!-- Email -->
                        <div class="mb-3">

                            <?php
                            echo $form->labelEx(
                                $model,
                                'email',
                                array('class' => 'form-label')
                            );
                            ?>

                            <?php
                            echo $form->textField(
                                $model,
                                'email',
                                array(
                                    'class' => 'form-control',
                                    'placeholder' => 'Enter your email address',
                                )
                            );
                            ?>

                            <?php echo $form->error($model, 'email'); ?>

                        </div>

                        <!-- Subject -->
                        <div class="mb-3">

                            <?php
                            echo $form->labelEx(
                                $model,
                                'subject',
                                array('class' => 'form-label')
                            );
                            ?>

                            <?php
                            echo $form->textField(
                                $model,
                                'subject',
                                array(
                                    'class' => 'form-control',
                                    'placeholder' => 'Enter message subject',
                                    'maxlength' => 128,
                                )
                            );
                            ?>

                            <?php echo $form->error($model, 'subject'); ?>

                        </div>

                        <!-- Message -->
                        <div class="mb-3">

                            <?php
                            echo $form->labelEx(
                                $model,
                                'body',
                                array('class' => 'form-label')
                            );
                            ?>

                            <?php
                            echo $form->textArea(
                                $model,
                                'body',
                                array(
                                    'class' => 'form-control',
                                    'rows' => 6,
                                    'placeholder' => 'Write your message here...',
                                )
                            );
                            ?>

                            <?php echo $form->error($model, 'body'); ?>

                        </div>

                        <!-- CAPTCHA -->
                        <?php if (CCaptcha::checkRequirements()): ?>

                            <div class="mb-3">

                                <?php
                                echo $form->labelEx(
                                    $model,
                                    'verifyCode',
                                    array('class' => 'form-label')
                                );
                                ?>

                                <div class="mb-2">
                                    <?php $this->widget('CCaptcha'); ?>
                                </div>

                                <?php
                                echo $form->textField(
                                    $model,
                                    'verifyCode',
                                    array(
                                        'class' => 'form-control',
                                        'placeholder' => 'Enter the letters shown',
                                    )
                                );
                                ?>

                                <small class="text-muted">
                                    Enter the letters shown in the image.
                                    Letters are not case-sensitive.
                                </small>

                                <?php echo $form->error($model, 'verifyCode'); ?>

                            </div>

                        <?php endif; ?>

                        <!-- Submit Button -->
                        <div class="mt-4">

                            <?php
                            echo CHtml::submitButton(
                                'Send Message',
                                array(
                                    'class' => 'btn btn-primary btn-lg',
                                )
                            );
                            ?>

                        </div>

                        <?php $this->endWidget(); ?>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

</div>
