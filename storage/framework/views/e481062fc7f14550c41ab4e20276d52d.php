

<?php $__env->startSection('title', 'Register'); ?>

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
            width: 400px;
            padding: 35px 30px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(15px);
            border-radius: 22px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, .35);
            text-align: center;
            color: #fff;
            animation: fadeIn .6s ease-out;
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

        .auth-info {
            margin-top: 18px;
            font-size: 14px;
            opacity: .9;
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

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="auth-page">

        <div class="auth-bg">
            <img src="<?php echo e(asset('bupati/istana.png')); ?>" alt="Background Kantor">
        </div>

        <div class="auth-overlay"></div>

        <div class="auth-card">

            <div class="auth-logo">
                <img src="<?php echo e(asset('img/logo-prokopim.png')); ?>" alt="Logo Prokopim">
            </div>

            <h2>Register Admin</h2>

            
            <?php if(session('error')): ?>
                <div class="auth-error error"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            
            <?php if(session('success')): ?>
                <div class="auth-error success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <input type="text" name="name" placeholder="Nama Lengkap" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit">Daftar Admin</button>
            </form>

            <p class="auth-info">
                Sudah punya akun?
                <a href="<?php echo e(route('login')); ?>" style="color:#00f2fe; text-decoration:underline;">
                    Login di sini
                </a>
            </p>

        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/auth/register.blade.php ENDPATH**/ ?>