
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo CHtml::encode($this->pageTitle); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo Yii::app()->baseUrl; ?>/css/custom.css">
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-xxl library-navbar navbar-dark">

    <div class="container-fluid">

        <!-- Logo -->
        <?php echo CHtml::link(
            '<i class="bi bi-book-half"></i> College Library',
            array('/site/index'),
            array(
                'class' => 'navbar-brand fw-bold',
                'encode' => false
            )
        ); ?>

        <!-- Hamburger Button -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#libraryNavbar"
                aria-controls="libraryNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="libraryNavbar">

            <?php $this->widget('zii.widgets.CMenu', array(

                'items' => array(

                    array(
                        'label' => 'Home',
                        'url' => array('/site/index'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Dashboard',
                        'url' => array('/site/dashboard'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Browse Books',
                        'url' => array('/site/books'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Issue Book',
                        'url' => array('/site/issueBook'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Issued Books',
                        'url' => array('/site/issues'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Overdue Books',
                        'url' => array('/site/overdueBooks'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Fine Management',
                        'url' => array('/site/fines'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Categories',
                        'url' => array('/site/categories'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Members',
                        'url' => array('/site/members'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Register Member',
                        'url' => array('/site/createMember'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'About',
                        'url' => array('/site/page', 'view' => 'about'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                    array(
                        'label' => 'Contact',
                        'url' => array('/site/contact'),
                        'linkOptions' => array('class' => 'nav-link')
                    ),

                ),

                'htmlOptions' => array(
                    'class' => 'navbar-nav ms-auto'
                ),

                'itemCssClass' => 'nav-item',

            )); ?>

            <!-- Login / Logout -->
            <?php if (Yii::app()->user->isGuest): ?>

                <?php echo CHtml::link(
                    'Login',
                    array('/site/login'),
                    array('class' => 'btn btn-login')
                ); ?>

            <?php else: ?>

                <?php echo CHtml::link(
                    'Logout',
                    array('/site/logout'),
                    array('class' => 'btn btn-logout')
                ); ?>

            <?php endif; ?>

        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container-fluid py-4">

    <?php echo $content; ?>

</main>



<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
