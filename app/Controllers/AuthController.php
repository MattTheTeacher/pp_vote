<?php

class AuthController extends BaseController
{
    private User $userModel;

    public function __construct(Database $db, array $config)
    {
        parent::__construct($db, $config);
        $this->userModel = new User($db);
    }

    public function loginForm(): void
    {
        if (is_logged_in()) {
            redirect('index.php?page=proposals');
        }

        

        $this->view('auth/login', [
            'title' => 'Login',
            'errors' => [],
            'old' => ['email' => '']
        ]);
    }

    public function showLogin(): void
        {
            $this->loginForm();
        }


    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];
        if ($email === '') $errors['email'] = 'Email is required.';
        if ($password === '') $errors['password'] = 'Password is required.';

        if ($errors) {
            $this->view('auth/login', ['title'=>'Login', 'errors'=>$errors, 'old'=>['email'=>$email]]);
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors['general'] = 'Invalid email or password.';
            $this->view('auth/login', ['title'=>'Login', 'errors'=>$errors, 'old'=>['email'=>$email]]);
            return;
        }

        // Store minimal user info in session (no password_hash)
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];

        $_SESSION['flash'] = 'Logged in successfully.';
        redirect('index.php?page=proposals');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        $_SESSION['flash'] = 'Logged out.';
        redirect('index.php?page=home');
    }

    // Optional helper page to create the first admin user (run once)
    public function seedAdmin(): void
    {
        // Very simple guard so students don't leave it open by accident
        $key = $_GET['key'] ?? '';
        if ($key !== 'SEED') {
            http_response_code(403);
            echo "Forbidden. Append ?page=seed-admin&key=SEED to run once.";
            exit;
        }

        $name = 'Admin';
        $email = 'admin@ppvote.test';
        $password = 'Password123!';

        $existing = $this->userModel->findByEmail($email);
        if ($existing) {
            echo "Admin already exists. You can now login with {$email}";
            exit;
        }

        $this->userModel->create($name, $email, $password);
        echo "Admin created. Login email: {$email} password: {$password}";
        exit;
    }
}
