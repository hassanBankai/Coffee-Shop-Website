<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::CUSTOMER_MODEL;

class AuthController
{
    // GET ?page=login: shows the login form
    public function showLogin()
    {
        if (isset($_SESSION['customer'])) {
            header('Location: ?page=home');
            exit;
        }

        $this->renderForm();
    }

    // POST ?page=login: checks the email and password
    public function login()
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->renderForm('Please enter your email and password.', $email);
            return;
        }

        $customer = (new CustomerModel())->findByEmail($email);

        // The same message for a wrong email and a wrong password
        if (!$customer || !password_verify($password, $customer['password'])) {
            $this->renderForm('Incorrect email or password.', $email);
            return;
        }

        // A new session id prevents session fixation. The password is never stored in the session.
        session_regenerate_id(true);
        $_SESSION['customer'] = [
            'id' => $customer['id'],
            'name' => $customer['name'],
            'email' => $customer['email'],
        ];

        header('Location: ?page=home');
        exit;
    }

    // GET ?page=signup: shows the sign up form
    public function showSignup()
    {
        if (isset($_SESSION['customer'])) {
            header('Location: ?page=home');
            exit;
        }

        $this->renderSignupForm();
    }

    // POST ?page=signup: validates the form, saves the customer and logs them in
    public function signup()
    {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $old = ['name' => $name, 'phone' => $phone, 'email' => $email];

        // The browser checks the form too, but the server never trusts the browser
        $error = null;
        if ($name === '' || mb_strlen($name) > 255) {
            $error = 'Please enter your name.';
        } elseif (!preg_match('/^\+?[0-9 ]{7,15}$/', $phone)) {
            $error = 'Please enter a valid phone number (7 to 15 digits).';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } elseif (empty($_POST['terms'])) {
            $error = 'Please agree to the Terms & Conditions.';
        }

        if ($error) {
            $this->renderSignupForm($error, $old);
            return;
        }

        try {
            $id = (new CustomerModel())->create($name, $phone, $email, password_hash($password, PASSWORD_DEFAULT));
        } catch (mysqli_sql_exception $e) {
            // 1062 = duplicate entry: this email is already registered
            if ($e->getCode() === 1062) {
                $this->renderSignupForm('An account with this email already exists.', $old);
                return;
            }
            throw $e;
        }

        session_regenerate_id(true);
        $_SESSION['customer'] = ['id' => $id, 'name' => $name, 'email' => $email];

        header('Location: ?page=home');
        exit;
    }

    // ?page=logout
    public function logout()
    {
        session_destroy();

        header('Location: ?page=home');
        exit;
    }

    // Shows the login page with an optional error and the email the user typed
    private function renderForm($error = null, $oldEmail = '')
    {
        $content = dirname(__DIR__, 2) . Dir::LOGIN;
        require dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }

    // Shows the sign up page with an optional error and the values the user typed
    private function renderSignupForm($error = null, $old = [])
    {
        $content = dirname(__DIR__, 2) . Dir::SIGNUP;
        require dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }
}
