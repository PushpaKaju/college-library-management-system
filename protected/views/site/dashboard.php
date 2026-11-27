
<div class="container mt-4">

    <h2 class="mb-4">Library Dashboard</h2>

    <p class="text-muted">
        Welcome to the College Library Management System.
    </p>

    <div class="row g-4">

        <!-- Total Book Titles -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Book Titles</h6>
                    <h2 class="text-primary">
                        <?php echo CHtml::encode($totalBooks); ?>
                    </h2>
                    <p class="mb-0">Different books in the library</p>
                </div>
            </div>
        </div>

        <!-- Total Copies -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Copies</h6>
                    <h2 class="text-success">
                        <?php echo CHtml::encode($totalCopies); ?>
                    </h2>
                    <p class="mb-0">Total physical book copies</p>
                </div>
            </div>
        </div>

        <!-- Available Copies -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Available Copies</h6>
                    <h2 class="text-warning">
                        <?php echo CHtml::encode($availableCopies); ?>
                    </h2>
                    <p class="mb-0">Books currently available</p>
                </div>
            </div>
        </div>

        <!-- Issued Copies -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Issued Copies</h6>
                    <h2 class="text-info">
                        <?php echo CHtml::encode($issuedCopies); ?>
                    </h2>
                    <p class="mb-0">Books currently issued</p>
                </div>
            </div>
        </div>

        <!-- Total Members -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Registered Members</h6>
                    <h2 class="text-success">
                        <?php echo CHtml::encode($totalMembers); ?>
                    </h2>
                    <p class="mb-0">Total library members</p>
                </div>
            </div>
        </div>

        <!-- Overdue Books -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Overdue Books</h6>
                    <h2 class="text-danger">
                        <?php echo CHtml::encode($overdueBooks); ?>
                    </h2>
                    <p class="mb-0">Books past their due date</p>
                </div>
            </div>
        </div>

        <!-- Unpaid Fines -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Unpaid Fines</h6>
                    <h2 class="text-danger">
                        Rs. <?php echo number_format($unpaidFines, 2); ?>
                    </h2>
                    <p class="mb-0">Total pending fine payments</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card shadow-sm mt-4">

        <div class="card-body">

            <h5 class="mb-3">Quick Actions</h5>

            <?php echo CHtml::link(
                'Browse Books',
                array('site/books'),
                array('class'=>'btn btn-primary me-2')
            ); ?>

            <?php echo CHtml::link(
                'Add New Book',
                array('site/createBook'),
                array('class'=>'btn btn-success')
            ); ?>

        </div>

    </div>

</div>
