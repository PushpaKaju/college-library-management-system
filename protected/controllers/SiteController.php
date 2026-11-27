<?php

class SiteController extends Controller
{

public function filters()
{
    return array(
        'accessControl',
    );
}

public function accessRules()
{
    return array(

        // Allow everyone to access these public pages
        array(
            'allow',
            'actions' => array(
                'index',
                'page',
                'contact',
                'login',
                'error',
                'captcha',
                'books',
            ),
            'users' => array('*'),
        ),

        // Allow logged-in users to access other pages
        array(
            'allow',
            'users' => array('@'),
        ),

        // Deny everyone else
        array(
            'deny',
            'users' => array('*'),
        ),

    );
}


public function actionIssues()
{
    $issues = BookIssue::model()->with('member', 'book')->findAll(array(
        'order' => 't.id DESC',
    ));

    $this->render('issues', array(
        'issues' => $issues,
    ));
}

	public function actionCategories()
{
    $categories = Category::model()->findAll();

    $this->render('categories', array(
        'categories' => $categories,
    ));
}
public function actionCreateCategory()
{
    $model = new Category;

    if (isset($_POST['Category'])) {

        $model->attributes = $_POST['Category'];

        if ($model->save()) {

            Yii::app()->user->setFlash(
                'success',
                'Category added successfully!'
            );

            $this->redirect(array('categories'));
        }
    }

    $this->render('createCategory', array(
        'model' => $model,
    ));
}
public function actionUpdateCategory($id)
{
    $model = Category::model()->findByPk($id);

    if ($model === null) {
        throw new CHttpException(404, 'Category not found.');
    }

    if (isset($_POST['Category'])) {
        $model->attributes = $_POST['Category'];

        if ($model->save()) {
            Yii::app()->user->setFlash(
                'success',
                'Category updated successfully!'
            );

            $this->redirect(array('categories'));
        }
    }

    $this->render('updateCategory', array(
        'model' => $model,
    ));
}
public function actionDeleteCategory($id)
{
    if (Yii::app()->request->isPostRequest) {

        $model = Category::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'Category not found.');
        }

        $model->delete();

        Yii::app()->user->setFlash(
            'success',
            'Category deleted successfully!'
        );

        $this->redirect(array('categories'));

    } else {
        throw new CHttpException(
            400,
            'Invalid request. Please try again.'
        );
    }
}

public function actionDashboard()
{
    // Total book titles
    $totalBooks = Book::model()->count();

    // Total copies
    $totalCopies = Yii::app()->db->createCommand()
        ->select('COALESCE(SUM(quantity), 0)')
        ->from('books')
        ->queryScalar();

    // Available copies
    $availableCopies = Yii::app()->db->createCommand()
        ->select('COALESCE(SUM(available_quantity), 0)')
        ->from('books')
        ->queryScalar();

    // Currently issued copies
    $issuedCopies = BookIssue::model()->count(
        'status = :status',
        array(':status' => 'Issued')
    );

    // Total registered members
    $totalMembers = Member::model()->count();

    // Currently overdue books
    $overdueBooks = BookIssue::model()->count(
        'status = :status AND due_date < :today',
        array(
            ':status' => 'Issued',
            ':today' => date('Y-m-d'),
        )
    );

    // Total unpaid fines
    $unpaidFines = Yii::app()->db->createCommand()
        ->select('COALESCE(SUM(fine_amount), 0)')
        ->from('fines')
        ->where('payment_status = :status', array(
            ':status' => 'Unpaid'
        ))
        ->queryScalar();

    $this->render('dashboard', array(
        'totalBooks' => $totalBooks,
        'totalCopies' => $totalCopies,
        'availableCopies' => $availableCopies,
        'issuedCopies' => $issuedCopies,
        'totalMembers' => $totalMembers,
        'overdueBooks' => $overdueBooks,
        'unpaidFines' => $unpaidFines,
    ));
}

	/**
	 * Declares class-based actions.
	 */
	public function actions()
	{
		return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
			// page action renders "static" pages stored under 'protected/views/site/pages'
			// They can be accessed via: index.php?r=site/page&view=FileName
			'page'=>array(
				'class'=>'CViewAction',
			),
		);
	}

	/**
	 * This is the default 'index' action that is invoked
	 * when an action is not explicitly requested by users.
	 */
	public function actionIndex()
	{
		// renders the view file 'protected/views/site/index.php'
		// using the default layout 'protected/views/layouts/main.php'
		$this->render('index');
	}
	/**
 * Displays the Browse Books page
 */
public function actionBooks()
{
    $search = '';

    if (isset($_GET['search'])) {
        $search = trim($_GET['search']);
    }

    $criteria = new CDbCriteria();

    if ($search !== '') {

        // Join books with categories
        $criteria->join = 'LEFT JOIN categories c ON c.id = t.category_id';

        // Search by book title
        $criteria->addSearchCondition('t.title', $search, true, 'OR');

        // Search by author
        $criteria->addSearchCondition('t.author', $search, true, 'OR');

        // Search by category name
        $criteria->addSearchCondition('c.name', $search, true, 'OR');
    }

    // Count matching books
    $count = Book::model()->count($criteria);

    // Create pagination
    $pages = new CPagination($count);
    $pages->pageSize = 5;
    $pages->applyLimit($criteria);

    // Get matching books
    $books = Book::model()->findAll($criteria);

    $this->render('books', array(
        'books' => $books,
        'search' => $search,
        'pages' => $pages,
    ));
}
/**
 * Adds a new book to the library
 */
/**
 * Adds a new book to the library
 */
public function actionCreateBook()
{
    $model = new Book;

    if (isset($_POST['Book'])) {
        $model->attributes = $_POST['Book'];
        $model->available_quantity = $model->quantity;

        if ($model->save()) {
            Yii::app()->user->setFlash(
                'success',
                'Book added successfully!'
            );

            $this->redirect(array('books'));
        }
    }

    $categories = Category::model()->findAll();

    $this->render('createBook', array(
        'model' => $model,
        'categories' => $categories,
    ));
}
/**
 * Updates an existing book
 */
public function actionUpdateBook($id)
{
    $model = Book::model()->findByPk($id);

    if ($model === null) {
        throw new CHttpException(404, 'Book not found.');
    }

    if (isset($_POST['Book'])) {
        $model->attributes = $_POST['Book'];

        // Calculate issued copies before updating availability.
        $issuedCopies = $model->quantity - $model->available_quantity;

        // Keep available quantity consistent with the new total.
        $model->available_quantity = $model->quantity - $issuedCopies;

        if ($model->save()) {
            Yii::app()->user->setFlash(
                'success',
                'Book updated successfully!'
            );

            $this->redirect(array('books'));
        }
    }

    $categories = Category::model()->findAll();

    $this->render('updateBook', array(
        'model' => $model,
        'categories' => $categories,
    ));
}
/**
 * Deletes an existing book
 */
public function actionDeleteBook($id)
{
    if (!Yii::app()->request->isPostRequest) {
        throw new CHttpException(400, 'Invalid request.');
    }

    $model = Book::model()->findByPk($id);

    if ($model === null) {
        throw new CHttpException(404, 'Book not found.');
    }

    if ($model->delete()) {
        Yii::app()->user->setFlash(
            'success',
            'Book deleted successfully!'
        );
    }

    $this->redirect(array('books'));
}
	/**
	 * This is the action to handle external exceptions.
	 */
	/**
 * This is the action to handle external exceptions.
 */
public function actionError()
{
    if ($error = Yii::app()->errorHandler->error) {
        if (Yii::app()->request->isAjaxRequest)
            echo $error['message'];
        else
            $this->render('error', $error);
    }
}

	/**
	 * Displays the contact page
	 */
	public function actionContact()
	{
		$model=new ContactForm;
		if(isset($_POST['ContactForm']))
		{
			$model->attributes=$_POST['ContactForm'];
			if($model->validate())
			{
				$name='=?UTF-8?B?'.base64_encode($model->name).'?=';
				$subject='=?UTF-8?B?'.base64_encode($model->subject).'?=';
				$headers="From: $name <{$model->email}>\r\n".
					"Reply-To: {$model->email}\r\n".
					"MIME-Version: 1.0\r\n".
					"Content-Type: text/plain; charset=UTF-8";

				// Email sending is not configured in local XAMPP.
// The form has been validated successfully.

Yii::app()->user->setFlash(
    'contact',
    'Your message has been validated successfully. Email sending is not configured in local development.'
);

$this->refresh();
			}
		}
		$this->render('contact',array('model'=>$model));
	}

	/**
	 * Displays the login page
	 */
	public function actionLogin()
	{
		$model=new LoginForm;

		// if it is ajax validation request
		if(isset($_POST['ajax']) && $_POST['ajax']==='login-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}

		// collect user input data
		if(isset($_POST['LoginForm']))
		{
			$model->attributes=$_POST['LoginForm'];
			// validate user input and redirect to the previous page if valid
			if($model->validate() && $model->login())
				$this->redirect(Yii::app()->user->returnUrl);
		}
		// display the login form
		$this->render('login',array('model'=>$model));
	}

	/**
	 * Logs out the current user and redirect to homepage.
	 */
	public function actionLogout()
	{
		Yii::app()->user->logout();
		$this->redirect(Yii::app()->homeUrl);
	}
    // Display all library members
public function actionMembers()
{
    $members = Member::model()->findAll();

    $this->render('members', array(
        'members' => $members,
    ));
}


// Register a new library member
public function actionCreateMember()
{
    $model = new Member;

    if (isset($_POST['Member'])) {

        $model->attributes = $_POST['Member'];

        if ($model->save()) {

            Yii::app()->user->setFlash(
                'success',
                'Member registered successfully!'
            );

            $this->redirect(array('members'));
        }
    }

    $this->render('createMember', array(
        'model' => $model,
    ));
}
// Update an existing library member
public function actionUpdateMember($id)
{
    $model = Member::model()->findByPk($id);

    if ($model === null) {
        throw new CHttpException(404, 'Member not found.');
    }

    if (isset($_POST['Member'])) {

        $model->attributes = $_POST['Member'];

        if ($model->save()) {

            Yii::app()->user->setFlash(
                'success',
                'Member updated successfully!'
            );

            $this->redirect(array('members'));
        }
    }

    $this->render('updateMember', array(
        'model' => $model,
    ));
}
// Delete a library member
public function actionDeleteMember($id)
{
    if (Yii::app()->request->isPostRequest) {

        $model = Member::model()->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'Member not found.');
        }

        $model->delete();

        Yii::app()->user->setFlash(
            'success',
            'Member deleted successfully!'
        );

        $this->redirect(array('members'));

    } else {
        throw new CHttpException(400, 'Invalid request. Please try again.');
    }
}



public function actionIssueBook()
{
    $model = new BookIssue;

    if (isset($_POST['BookIssue'])) {

        $model->attributes = $_POST['BookIssue'];

        // Get selected book IDs
        $selectedBooks = isset($_POST['book_ids'])
            ? $_POST['book_ids']
            : array();

        // Validate number of selected books
        if (!is_array($selectedBooks) ||
            count($selectedBooks) < 1 ||
            count($selectedBooks) > 4) {

            $model->addError(
                'book_id',
                'Please select between 1 and 4 books.'
            );

        } else {

            // Remove duplicate IDs
            $selectedBooks = array_unique($selectedBooks);

            $transaction = Yii::app()->db->beginTransaction();

            try {

                // Check member
                $member = Member::model()->findByPk($model->member_id);

                if ($member === null) {
                    throw new Exception('Please select a valid member.');
                }

                // Validate issue and due dates
                if (empty($model->issue_date) || empty($model->due_date)) {
                    throw new Exception('Please enter issue date and due date.');
                }

                if ($model->due_date < $model->issue_date) {
                    throw new Exception('Due date cannot be before issue date.');
                }

                foreach ($selectedBooks as $bookId) {

                    $book = Book::model()->findByPk((int)$bookId);

                    if ($book === null) {
                        throw new Exception('One of the selected books was not found.');
                    }

                    if ($book->available_quantity <= 0) {
                        throw new Exception(
                            $book->title . ' is not available.'
                        );
                    }

                    // Create a separate issue record for each book
                    $issue = new BookIssue;

                    $issue->member_id = $model->member_id;
                    $issue->book_id = $book->id;
                    $issue->issue_date = $model->issue_date;
                    $issue->due_date = $model->due_date;
                    $issue->status = 'Issued';
                    $issue->return_date = null;

                    if (!$issue->save()) {
                        throw new Exception(
                            'Could not save issue record for ' . $book->title
                        );
                    }

                    // Decrease available quantity
                    $book->available_quantity--;

                    if (!$book->save()) {
                        throw new Exception(
                            'Could not update quantity for ' . $book->title
                        );
                    }
                }

                $transaction->commit();

                Yii::app()->user->setFlash(
                    'success',
                    count($selectedBooks) . ' book(s) issued successfully!'
                );

                $this->redirect(array('issues'));

            } catch (Exception $e) {

                $transaction->rollback();

                $model->addError('book_id', $e->getMessage());
            }
        }
    }

    $members = Member::model()->findAll();

    $books = Book::model()->findAll(
        'available_quantity > 0'
    );

    $this->render('issueBook', array(
        'model' => $model,
        'members' => $members,
        'books' => $books,
    ));
}



public function actionReturnBook($id)
{
    if (!Yii::app()->request->isPostRequest) {
        throw new CHttpException(400, 'Invalid request.');
    }

    $issue = BookIssue::model()->findByPk($id);

    if ($issue === null) {
        throw new CHttpException(404, 'Issue record not found.');
    }

    if ($issue->status === 'Returned') {
        Yii::app()->user->setFlash(
            'error',
            'This book has already been returned.'
        );

        $this->redirect(array('issues'));
    }

    $transaction = Yii::app()->db->beginTransaction();

    try {

        $book = Book::model()->findByPk($issue->book_id);

        if ($book === null) {
            throw new Exception('Book not found.');
        }

        if ($book->available_quantity >= $book->quantity) {
            throw new Exception('Available quantity cannot exceed total quantity.');
        }

        // Set return details
        $issue->status = 'Returned';
        $issue->return_date = date('Y-m-d');

        if (!$issue->save()) {
            throw new Exception('Could not update issue record.');
        }

        // Increase available book quantity
        $book->available_quantity++;

        if (!$book->save()) {
            throw new Exception('Could not update book quantity.');
        }

        // Calculate overdue days
        $dueDate = new DateTime($issue->due_date);
        $returnDate = new DateTime($issue->return_date);

        if ($returnDate > $dueDate) {

            $overdueDays = $dueDate->diff($returnDate)->days;

            // Fine rate: Rs. 5 per overdue day
            $fineAmount = $overdueDays * 5;

            // Create fine record
            $fine = new Fine;

            $fine->issue_id = $issue->id;
            $fine->overdue_days = $overdueDays;
            $fine->fine_amount = $fineAmount;
            $fine->payment_status = 'Unpaid';

            if (!$fine->save()) {
                throw new Exception('Could not save fine record.');
            }
        }

        $transaction->commit();

        Yii::app()->user->setFlash(
            'success',
            'Book returned successfully!'
        );

    } catch (Exception $e) {

        $transaction->rollback();

        Yii::app()->user->setFlash(
            'error',
            'Unable to return the book: ' . $e->getMessage()
        );
    }

    $this->redirect(array('issues'));
}




public function actionOverdueBooks()
{
    $today = date('Y-m-d');

    // Get all overdue books
    $overdueBooks = BookIssue::model()
        ->with('member', 'book')
        ->findAll(
            't.status = :status AND t.due_date < :today',
            array(
                ':status' => 'Issued',
                ':today' => $today,
            )
        );

    // Get member-wise overdue summary
    $overdueSummary = Yii::app()->db->createCommand("
        SELECT
            m.id AS member_id,
            m.full_name,
            COUNT(i.id) AS overdue_books,
            SUM(DATEDIFF(CURDATE(), i.due_date)) AS total_days_overdue,
            SUM(DATEDIFF(CURDATE(), i.due_date) * 5) AS estimated_fine
        FROM book_issues i
        INNER JOIN members m
            ON i.member_id = m.id
        WHERE
            i.status = 'Issued'
            AND i.due_date < CURDATE()
        GROUP BY
            m.id,
            m.full_name
        ORDER BY
            estimated_fine DESC
    ")->queryAll();

    $this->render('overdueBooks', array(
        'overdueBooks' => $overdueBooks,
        'overdueSummary' => $overdueSummary,
    ));
}





public function actionFines()
{
    // Get all individual fine records
    $fines = Fine::model()->with(
        'issue.member',
        'issue.book'
    )->findAll(array(
        'order' => 't.id DESC',
    ));

    // Get all fine records grouped by member
    $fineSummary = Yii::app()->db->createCommand("
        SELECT
            m.id AS member_id,
            m.full_name,
            COUNT(f.id) AS fine_records,
            SUM(f.fine_amount) AS total_fine,
            SUM(
                CASE
                    WHEN f.payment_status = 'Paid'
                    THEN f.fine_amount
                    ELSE 0
                END
            ) AS paid_amount,
            SUM(
                CASE
                    WHEN f.payment_status = 'Unpaid'
                    THEN f.fine_amount
                    ELSE 0
                END
            ) AS unpaid_amount
        FROM fines f
        INNER JOIN book_issues i
            ON f.issue_id = i.id
        INNER JOIN members m
            ON i.member_id = m.id
        GROUP BY m.id, m.full_name
        ORDER BY total_fine DESC
    ")->queryAll();

    $this->render('fines', array(
        'fines' => $fines,
        'fineSummary' => $fineSummary,
    ));
}



public function actionMarkFinePaid($id)
{
    if (!Yii::app()->request->isPostRequest) {
        throw new CHttpException(400, 'Invalid request.');
    }

    $fine = Fine::model()->findByPk($id);

    if ($fine === null) {
        throw new CHttpException(404, 'Fine record not found.');
    }

    if ($fine->payment_status === 'Paid') {
        Yii::app()->user->setFlash(
            'error',
            'This fine has already been paid.'
        );
    } else {

        $fine->payment_status = 'Paid';
        $fine->payment_date = date('Y-m-d');

        if ($fine->save()) {
            Yii::app()->user->setFlash(
                'success',
                'Fine payment recorded successfully!'
            );
        } else {
            Yii::app()->user->setFlash(
                'error',
                'Unable to update fine payment.'
            );
        }
    }

    $this->redirect(array('fines'));
}

}