<?php
// app/controllers/AuthController.php
declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    private User $user;

    public function __construct() {
        $this->user = new User();
    }

    public function login(): void {
        $this->view('auth/login', ['csrf'=>$this->csrfToken()]);
    }

    public function register(): void {
        $this->view('auth/register', ['csrf'=>$this->csrfToken()]);
    }

    public function doRegister(): void {
        $this->verifyCsrf();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || $pass === '') {
            $this->view('auth/register', ['error'=>'All fields required', 'csrf'=>$this->csrfToken()]);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/register', ['error'=>'Invalid email', 'csrf'=>$this->csrfToken()]);
            return;
        }
        if ($this->user->findByEmail($email)) {
            $this->view('auth/register', ['error'=>'Email already exists', 'csrf'=>$this->csrfToken()]);
            return;
        }

        $this->user->create($name, $email, $pass);
        $this->redirect("index.php?url=auth/login");
    }

    public function doLogin(): void {
        $this->verifyCsrf();

        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';

        $user = $this->user->findByEmail($email);
        if (!$user || !password_verify($pass, $user['password'])) {
            $this->view('auth/login', ['error'=>'Invalid email or password', 'csrf'=>$this->csrfToken()]);
            return;
        }

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        $this->redirect("index.php?url=home/index");
    }

    public function logout(): void {
        session_destroy();
        $this->redirect("index.php?url=auth/login");
    }
}
