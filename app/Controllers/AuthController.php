<?php
namespace app\Controllers;

use app\Core\Controller;

class AuthController extends Controller {
    public function login() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $userModel = new \app\Models\User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user['email'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'] ?? 'Vendedor';
                $_SESSION['user_branch'] = $user['branch'] ?? 1; // Default to 1 if not set
                
                // Fetch and store permissions
                $_SESSION['user_permissions'] = $userModel->getPermissions($user['id']);
                
                $this->redirect('/dashboard');
            } else {
                $error = "Credenciales incorrectas";
            }
        }
        
        $this->render('auth/login', [
            'title' => 'Inicia sesión | FactuRix',
            'error' => $error,
            'scripts' => ['https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js', 'login-particles', 'login'],
            'styles' => ['auth'],
            'noLayout' => true
        ]);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'send_otp') {
                $email = $_POST['email'] ?? '';
                $otp = sprintf("%06d", mt_rand(0, 999999));
                $_SESSION['registration_otp'] = $otp;
                $_SESSION['registration_email'] = $email;
                
                $mailService = new \app\Services\MailService();
                $success = $mailService->sendOTP($email, $otp);
                
                header('Content-Type: application/json');
                echo json_encode(['success' => $success]);
                exit;
            }

            if ($action === 'register_user') {
                ob_clean();
                header('Content-Type: application/json');
                $userModel = new \app\Models\User();
                
                // Server-side validation
                if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password'])) {
                    echo json_encode(['success' => false, 'message' => 'Faltan campos requeridos (Nombre, Email o Contraseña).']);
                    exit;
                }

                // Normalization (extra safety)
                $_POST['name'] = ucfirst(strtolower($_POST['name']));
                $_POST['last_name'] = ucfirst(strtolower($_POST['last_name']));
                $_POST['company_name'] = ucfirst(strtolower($_POST['company_name'] ?? ''));

                // Duplicate checks
                if ($userModel->findByEmail($_POST['email'])) {
                    echo json_encode(['success' => false, 'message' => 'Este correo electrónico ya se encuentra registrado.']);
                    exit;
                }

                if (!empty($_POST['ruc']) && $userModel->findByRuc($_POST['ruc'])) {
                    echo json_encode(['success' => false, 'message' => 'Este RUC ya se encuentra registrado.']);
                    exit;
                }

                try {
                    $userId = $userModel->create($_POST);
                    
                    if ($userId) {
                        $_SESSION['user'] = $_POST['email'];
                        $_SESSION['user_name'] = $_POST['name'];
                        $_SESSION['user_id'] = $userId;
                        $_SESSION['user_role'] = $_POST['role'] ?? 'Vendedor';
                        $_SESSION['user_branch'] = $_POST['branch'] ?? 1;
                        $_SESSION['user_permissions'] = $userModel->getPermissions($userId);
                        echo json_encode(['success' => true]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'No se pudo crear el usuario. Inténtalo de nuevo.']);
                    }
                } catch (\Exception $e) {
                    echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
                }
                exit;
            }
        }
        $this->render('auth/register', [
            'title' => 'Registro | FactuRix',
            'noLayout' => true,
            'scripts' => ['https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js', 'login-particles', 'auth-register'],
            'styles' => ['auth']
        ]);
    }

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            
            require_once __DIR__ . '/../Core/Database.php';
            $db = \app\Core\Database::getInstance()->getConnection();
            
            // Check if user exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                $stmt = $db->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
                $stmt->execute([$token, $expires, $user['id']]);
                
                $mailService = new \app\Services\MailService();
                $success = $mailService->sendPasswordRecovery($email, $token);
                
                header('Content-Type: application/json');
                echo json_encode(['success' => $success]);
                exit;
            }
            
            // Still return success for security (don't leak email existance)
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
    }

    public function resetPasswordView() {
        $token = $_GET['token'] ?? '';
        
        if (!$token) {
            $this->redirect('/login');
        }
        
        require_once __DIR__ . '/../Core/Database.php';
        $db = \app\Core\Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("SELECT email FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $this->render('auth/invalid-link', [
                'title' => 'Enlace inválido | FactuRix',
                'noLayout' => true,
                'styles' => ['auth']
            ]);
            exit;
        }
        
        $this->render('auth/reset-password', [
            'title' => 'Nueva contraseña | FactuRix',
            'noLayout' => true,
            'email' => $user['email'],
            'token' => $token,
            'scripts' => ['auth-reset-password'],
            'styles' => ['auth']
        ]);
    }

    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (!$token || !$password) {
                $this->redirect('/login');
            }
            
            require_once __DIR__ . '/../Core/Database.php';
            $db = \app\Core\Database::getInstance()->getConnection();
            
            $stmt = $db->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch();
            
            if ($user) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
                $stmt->execute([$hashedPassword, $user['id']]);
                
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            }
            
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Token inválido o expirado.']);
            exit;
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }
}
