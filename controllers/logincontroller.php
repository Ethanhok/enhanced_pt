<?php
require_once 'models/staffmodel.php';

class LoginController {
    private $staffModel;

    public function __construct() {
        $this->staffModel = new StaffModel();
    }

    // 显示登录页面：index.php?url=logincontroller
    public function index() {
        // 如果已经登录，直接跳回首页
        if (isset($_SESSION['staff'])) {
            header("Location: " . BASE_URL . "index.php?url=homecontroller");
            exit;
        }
        require_once 'views/login.php';
    }

    // 处理登录表单提交：index.php?url=logincontroller/authenticate
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

// 1. 验证 Cloudflare Turnstile (CAPTCHA)
            $turnstileResponse = $_POST['cf-turnstile-response'] ?? '';
            if (empty($turnstileResponse)) {
                $error = "Please complete the CAPTCHA verification.";
                require_once 'views/login.php';
                return;
            }

            // 官方测试 Secret Key
            $secretKey = "1x0000000000000000000000000000000AA";
            $verifyUrl = "https://challenges.cloudflare.com/turnstile/v0/siteverify";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $verifyUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                'secret'   => $secretKey,
                'response' => $turnstileResponse,
                'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
            ]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response, true);
            if (empty($result['success'])) {
                $error = "CAPTCHA verification failed. Please try again.";
                require_once 'views/login.php';
                return;
            }

            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $staff = $this->staffModel->getByEmail($email);

            // 比对邮箱是否存在，以及 MD5 加密后的密码是否一致
            if ($staff && md5($password) === $staff['fld_staff_password']) {
                // 拦截已被软删除（Inactive）的员工账号
                if (isset($staff['fld_staff_status']) && $staff['fld_staff_status'] === 'Inactive') {
                    $error = "This account has been deactivated. Please contact an administrator.";
                    require_once 'views/login.php';
                    return;
                }
                // 登录成功，把用户信息存入 Session
                $_SESSION['staff'] = [
                    'fld_staff_num'   => $staff['fld_staff_num'],
                    'fld_staff_name'  => $staff['fld_staff_name'],
                    'fld_staff_email' => $staff['fld_staff_email'],
                    'fld_staff_role'  => $staff['fld_staff_role'],
                    'fld_staff_status' => $staff['fld_staff_status'] ?? 'Active',
                ];

                header("Location: " . BASE_URL . "index.php");
                exit;
            } else {
                // 登录失败，带着错误提示重新显示登录页
                $error = "Invalid email or password.";
                require_once 'views/login.php';
            }
        } else {
            header("Location: " . BASE_URL . "index.php?url=logincontroller");
            exit;
        }
    }

    // 退出登录：index.php?url=logincontroller/logout
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: " . BASE_URL . "index.php");
        exit;
    }
}