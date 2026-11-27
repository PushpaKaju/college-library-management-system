
<?php
/* @var $this SiteController */

$this->pageTitle = 'Home - ' . Yii::app()->name;
?>

<!-- Hero Section -->
<div class="p-5 mb-4 rounded-4 text-white shadow"
     style="background: linear-gradient(120deg, #14213d, #1d3557);">

    <div class="container-fluid py-4">

        <h1 class="display-5 fw-bold">
            Welcome to College Library
        </h1>

        <p class="col-md-8 fs-5 mt-3">
            Your gateway to knowledge, learning, and discovery.
            Explore our collection of books and enjoy easy library services
            through the College Library Management System.
        </p>

        <?php echo CHtml::link(
            'Browse Books',
            array('/site/books'),
            array('class' => 'btn btn-warning btn-lg mt-3 me-2')
        ); ?>

        <?php if (Yii::app()->user->isGuest): ?>

            <?php echo CHtml::link(
                'Login',
                array('/site/login'),
                array('class' => 'btn btn-outline-light btn-lg mt-3')
            ); ?>

        <?php else: ?>

            <?php echo CHtml::link(
                'Dashboard',
                array('/site/dashboard'),
                array('class' => 'btn btn-outline-light btn-lg mt-3')
            ); ?>

        <?php endif; ?>

    </div>
</div>


<!-- Introduction Section -->
<div class="row align-items-center g-4 mb-5">

    <div class="col-md-12">

        <h2 class="mb-3">About Our Library</h2>

        <p class="text-muted">
            The College Library Management System provides an organized
            platform for managing books, library members, book borrowing,
            returns, overdue records, and fine payments.
        </p>

        <p class="text-muted">
            Our goal is to make library management easier, faster,
            and more efficient for students, teachers, and library staff.
        </p>

        <?php echo CHtml::link(
            'Learn More',
            array('/site/page', 'view' => 'about'),
            array('class' => 'btn btn-primary')
        ); ?>

    </div>

</div>


<!-- Library Features -->
<h2 class="text-center mb-4">Our Library Services</h2>

<div class="row g-4 mb-5">

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center p-4">

                <i class="bi bi-book-half display-4 text-primary"></i>

                <h5 class="mt-3">Book Management</h5>

                <p class="text-muted">
                    Browse and explore books available in the library.
                </p>

                <?php echo CHtml::link(
                    'Browse Books',
                    array('/site/books'),
                    array('class' => 'btn btn-outline-primary')
                ); ?>

            </div>
        </div>
    </div>


    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center p-4">

                <i class="bi bi-arrow-left-right display-4 text-success"></i>

                <h5 class="mt-3">Book Borrowing</h5>

                <p class="text-muted">
                    Manage book issuing and returning activities.
                </p>

                <?php echo CHtml::link(
                    'Issue Book',
                    array('/site/issueBook'),
                    array('class' => 'btn btn-outline-success')
                ); ?>

            </div>
        </div>
    </div>


    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center p-4">

                <i class="bi bi-people display-4 text-warning"></i>

                <h5 class="mt-3">Member Management</h5>

                <p class="text-muted">
                    Maintain student and teacher library membership records.
                </p>

                <?php echo CHtml::link(
                    'View Members',
                    array('/site/members'),
                    array('class' => 'btn btn-outline-warning')
                ); ?>

            </div>
        </div>
    </div>

</div>


<!-- Contact Section -->
<div class="text-center bg-light rounded-4 p-5 mb-4">

    <h3>Need Help?</h3>

    <p class="text-muted">
        Have questions or need assistance? Get in touch with our library.
    </p>

    <?php echo CHtml::link(
        'Contact Us',
        array('/site/contact'),
        array('class' => 'btn btn-primary')
    ); ?>

</div>
