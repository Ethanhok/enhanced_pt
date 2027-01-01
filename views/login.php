<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - The CACAO BAR</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Cloudflare Turnstile JS -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body class="bg-light">

<div class="min-vh-100 d-flex flex-column justify-content-center align-items-center p-3">
    <!-- 登录卡片：延续首页 shadow + border-0 + border-start border-5 border-dark 风格 -->
    <div class="card shadow border-0 border-start border-5 border-dark" style="max-width: 440px; width: 100%;">
        <div class="card-body p-4 p-sm-5">
            <!-- 品牌标题 -->
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock fs-1 text-dark mb-2 d-inline-block"></i>
                <h2 class="mb-1 text-dark fw-bold">The CACAO BAR</h2>
                <p class="text-muted small mb-0">Premium Dark Chocolate Bar Management System</p>
            </div>

            <!-- 错误提示框 -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- 登录表单：对齐你的 index.php?url= 路由写法 -->
            <form action="<?php echo defined('BASE_URL') ? BASE_URL : '../'; ?>index.php?url=logincontroller/authenticate" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label text-dark small fw-semibold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-dark">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="name@example.com"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label text-dark small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-dark">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                    </div>
                </div>

                <!-- Cloudflare Turnstile Widget-->
                <div class="mb-4 d-flex justify-content-center">
                    <div class="cf-turnstile" data-sitekey="1x00000000000000000000AA" data-theme="light"></div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center text-muted small mt-3">
        &copy; <?php echo date('Y'); ?> The CACAO BAR. All rights reserved.
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>