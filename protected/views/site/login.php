
<?php
/* @var $this SiteController */
/* @var $model LoginForm */
/* @var $form CActiveForm */

$this->pageTitle = Yii::app()->name . ' - Login';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0 rounded-4">

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">

                        <i class="bi bi-book-half text-primary"
                           style="font-size: 50px;"></i>

                        <h2 class="fw-bold mt-3">
                            Welcome Back!
                        </h2>

                        <p class="text-muted">
                            College Library Management System
                        </p>

                    </div>

                    <?php
                    $form = $this->beginWidget('CActiveForm', array(
                        'id' => 'login-form',
                        'enableClientValidation' => true,
                        'clientOptions' => array(
                            'validateOnSubmit' => true,
                        ),
                    ));
                    ?>

                    <div class="mb-3">

                        <?php echo $form->labelEx(
                            $model,
                            'username',
                            array('class' => 'form-label fw-semibold')
                        ); ?>

                        <?php echo $form->textField(
                            $model,
                            'username',
                            array(
                                'class' => 'form-control form-control-lg',
                                'placeholder' => 'Enter your username'
                            )
                        ); ?>

                        <?php echo $form->error(
                            $model,
                            'username',
                            array('class' => 'text-danger small')
                        ); ?>

                    </div>

                    <div class="mb-3">

                        <?php echo $form->labelEx(
                            $model,
                            'password',
                            array('class' => 'form-label fw-semibold')
                        ); ?>

                        <div class="input-group">

                            <?php echo $form->passwordField(
                                $model,
                                'password',
                                array(
                                    'class' => 'form-control form-control-lg',
                                    'placeholder' => 'Enter your password',
                                    'id' => 'loginPassword'
                                )
                            ); ?>

                            <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword()">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>

                        </div>

                        <?php echo $form->error(
                            $model,
                            'password',
                            array('class' => 'text-danger small')
                        ); ?>

                    </div>

                    <div class="mb-4">

                        <?php echo $form->checkBox(
                            $model,
                            'rememberMe',
                            array('class' => 'form-check-input')
                        ); ?>

                        <?php echo $form->label(
                            $model,
                            'rememberMe',
                            array('class' => 'form-check-label ms-1')
                        ); ?>

                        <?php echo $form->error(
                            $model,
                            'rememberMe',
                            array('class' => 'text-danger small')
                        ); ?>

                    </div>

                    <div class="d-grid">

                        <?php echo CHtml::submitButton(
                            'Login',
                            array(
                                'class' => 'btn btn-primary btn-lg rounded-3'
                            )
                        ); ?>

                    </div>

                    <?php $this->endWidget(); ?>

                    <div class="text-center mt-4">
                        <small class="text-muted">
                            College Library Management System
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
function togglePassword() {

    var password = document.getElementById("loginPassword");
    var icon = document.getElementById("eyeIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.className = "bi bi-eye-slash";
    } else {
        password.type = "password";
        icon.className = "bi bi-eye";
    }

}
</script>
