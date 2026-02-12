

<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .auth-page {
            position: relative;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .auth-bg {
            position: absolute;
            inset: 0;
            z-index: -2;
        }

        .auth-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .auth-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            z-index: -1;
        }

        .auth-card {
            width: 380px;
            padding: 35px 30px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(15px);
            border-radius: 22px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, .35);
            text-align: center;
            color: #fff;
        }

        .auth-logo img {
            width: 90px;
            margin-bottom: 12px;
        }

        .auth-card h2 {
            margin-bottom: 20px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 13px 16px;
            margin-bottom: 15px;
            border-radius: 14px;
            border: none;
            outline: none;
        }

        .remember-admin {
            margin-top: 14px;
        }

        .remember-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            user-select: none;
            font-size: 14px;
            font-weight: 500;
            color: #1f2937;
        }

        .remember-wrapper input {
            display: none;
        }

        .checkmark {
            width: 18px;
            height: 18px;
            border: 2px solid #c62828;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .checkmark::after {
            content: "✓";
            font-size: 12px;
            color: #fff;
            display: none;
        }

        .remember-wrapper input:checked+.checkmark {
            background: #c62828;
        }

        .remember-wrapper input:checked+.checkmark::after {
            display: block;
        }

        .auth-card button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .auth-error {
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .auth-error.error {
            background: rgba(239, 68, 68, .25);
            color: #ef4444;
        }

        .auth-error.success {
            background: rgba(16, 185, 129, .25);
            color: #10b981;
        }
    </style>

    <div class="auth-page">

        <div class="auth-bg">
            <img src="<?php echo e(asset('bupati/istana.png')); ?>">
        </div>

        <div class="auth-overlay"></div>

        <div class="auth-card">

            <div class="auth-logo">
                <img src="<?php echo e(asset('img/logo-prokopim.png')); ?>">
            </div>

            <h2>Login</h2>

            
            <?php if(session('error')): ?>
                <div class="auth-error error"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php if(session('success')): ?>
                <div class="auth-error success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                
                <div class="form-group remember-admin">
                    <label class="remember-wrapper">
                        <input type="checkbox" name="remember_admin">
                        <span class="checkmark"></span>
                        <span>Remember Me <small>(Admin)</small></span>
                    </label>
                </div>

                <button type="submit">Login</button>
            </form>

            <p style="margin-top:18px;font-size:14px">
                Belum punya akun?
                <a href="<?php echo e(route('register')); ?>" style="color:#00f2fe">Daftar</a>
            </p>
        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/auth/login.blade.php ENDPATH**/ ?>