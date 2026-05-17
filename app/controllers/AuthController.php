<?php

/**
 * Authentication controller for login, registration, and logout.
 *
 * Manages user sessions, input validation, and secure password
 * handling for both customer and admin accounts.
 */
class AuthController
{
    /** @var User User model instance */
    private User $userModel;

    /**
     * Initialize the controller with required models.
     */
    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Display the login form.
     *
     * @return void
     */
    public function loginForm(): void
    {
        if (isLoggedIn()) {
            redirect('/');
        }
        $pageTitle = 'Login';
        renderView('auth/login', compact('pageTitle'));
    }

    /**
     * Process the login form submission.
     *
     * @return void
     */
    public function login(): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request. Please try again.');
            redirect('/login');
        }

        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            setFlash('error', 'Please fill in all fields.');
            redirect('/login');
        }

        $user = $this->userModel->authenticate($username, $password);

        if ($user) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            setFlash('success', 'Welcome back, ' . sanitize($user['full_name']) . '!');

            if ($user['role'] === 'admin') {
                redirect('/admin');
            } else {
                redirect('/menu');
            }
        } else {
            setFlash('error', 'Invalid username or password.');
            redirect('/login');
        }
    }

    /**
     * Display the registration form.
     *
     * @return void
     */
    public function registerForm(): void
    {
        if (isLoggedIn()) {
            redirect('/');
        }
        $pageTitle = 'Register';
        renderView('auth/register', compact('pageTitle'));
    }

    /**
     * Process the registration form submission.
     *
     * @return void
     */
    public function register(): void
    {
        if (!validateCsrf()) {
            setFlash('error', 'Invalid request. Please try again.');
            redirect('/register');
        }

        $data = [
            'username'  => sanitize($_POST['username'] ?? ''),
            'email'     => sanitize($_POST['email'] ?? ''),
            'password'  => $_POST['password'] ?? '',
            'full_name' => sanitize($_POST['full_name'] ?? ''),
            'phone'     => sanitize($_POST['phone'] ?? ''),
            'address'   => sanitize($_POST['address'] ?? ''),
        ];
        $confirmPassword = $_POST['confirm_password'] ?? '';

        setOldInput($data);

        if (empty($data['username']) || empty($data['email']) || empty($data['password']) || empty($data['full_name'])) {
            setFlash('error', 'Please fill in all required fields.');
            redirect('/register');
        }

        if (strlen($data['username']) < 3) {
            setFlash('error', 'Username must be at least 3 characters.');
            redirect('/register');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            redirect('/register');
        }

        if (strlen($data['password']) < 6) {
            setFlash('error', 'Password must be at least 6 characters.');
            redirect('/register');
        }

        if ($data['password'] !== $confirmPassword) {
            setFlash('error', 'Passwords do not match.');
            redirect('/register');
        }

        if ($this->userModel->findByUsername($data['username'])) {
            setFlash('error', 'Username is already taken.');
            redirect('/register');
        }

        if ($this->userModel->findByEmail($data['email'])) {
            setFlash('error', 'Email is already registered.');
            redirect('/register');
        }

        if ($this->userModel->create($data)) {
            clearOldInput();
            setFlash('success', 'Registration successful! Please login.');
            redirect('/login');
        } else {
            setFlash('error', 'Registration failed. Please try again.');
            redirect('/register');
        }
    }

    /**
     * Log the user out and destroy the session.
     *
     * @return void
     */
    public function logout(): void
    {
        session_destroy();
        session_start();
        setFlash('success', 'You have been logged out.');
        redirect('/login');
    }
}
