<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?php echo e(env('APP_NAME')); ?>  </title>
    <link rel="apple-touch-icon" sizes="76x76" href="<?php echo e(asset('')); ?>admin-assets/assets/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('')); ?>admin-assets/assets/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('')); ?>admin-assets/assets/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?php echo e(asset('')); ?>admin-assets/assets/img/favicon/site.webmanifest">
    <link rel="mask-icon" href="<?php echo e(asset('')); ?>admin-assets/assets/img/favicon/safari-pinned-tab.svg" color="#ac772b">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700' rel='stylesheet' type='text/css'>
    <link href="<?php echo e(asset('admin-assets/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('admin-assets/assets/css/plugins.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('admin-assets/assets/css/users/login-3.css')); ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-assets/plugins/jqvalidation/custom-jqBootstrapValidation.css')); ?>">
    <link href="<?php echo e(asset('admin-assets/plugins/notification/toastr/toastr.min.css')); ?>" rel="stylesheet" type="text/css" />

    <style type="text/css">
        .invalid-feedback{
            color: red;
            display: block;
        }
        .form-login .btn{
            margin-top: 30px;
        }
        #email-error, #password-error{
            position: absolute;
            top: 5px;
            right: 0;
            font-size: 10px;
            margin: 0;
            color: red;
        }
        .form-login{
            background: #AFB3B7 !important;
        }
        .btn-gradient-dark{
            background: #2D4A53;
        }
        label {
            color: #000;
        }
        .form-login .form-control {
            border: 1px solid #F8F8F8;
            border-radius: 5px;
        }
        .btn{
            padding: 10px 14px !important;
            font-size: 1rem;
            line-height: 1.5;
        }
        .btn-gradient-dark:not(:disabled):not(.disabled).active, .btn-gradient-dark:not(:disabled):not(.disabled):active, .show>.btn-gradient-dark.dropdown-toggle,
        .btn-gradient-dark:hover, .btn-gradient-dark:focus, .btn-gradient-dark:active {
            color: #FFF !important;
            background: #256D5E;
            box-shadow: none;
        }
    </style>

</head>
<!-- <body class="login" style="background: url('<?php echo e(asset('')); ?>admin-assets/assets/img/bg_art.jpg'); background-size: 100% 100%; background-position: center; background-repeat: no-repeat;"> -->
<body class="login" style="background: #0D1F23;">

    <form method="POST" class="form-login" action="<?php echo e(route('admin.check_login')); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admin" value="1">
        <div class="row">
            <div class="col-md-12 text-center mb-3">
                <img alt="logo" src="<?php echo e(asset('')); ?>admin-assets/assets/img/logo.png" style="height: 35px;" class="theme-logo">
            </div>
            <div class="col-md-12">
                <h4 class="text-center  mb-3 text-dark h4">Admin Panel</h4>
                <div class="position-relative">
                    <label for="inputEmail" class="text-black">Email</label>
                    <input id="email" type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="email" value="<?php echo e(is_null(old('email')) ? 'admin@admin.com': old('email')); ?>" required autocomplete="email" autofocus>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="invalid-feedback" role="alert">
                            <strong><?php echo e($message); ?></strong>
                        </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="position-relative"> 
                    <label for="inputPassword" class="text-black">Password</label>
                                <input id="password" type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="password" required autocomplete="current-password">
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($message); ?></strong>
                                    </span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>        
                </div>
                
                <button type="submit" class="btn btn-gradient-dark btn-rounded btn-block">Sign in</button>
            </div>

        </div>
    </form>

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="<?php echo e(asset('admin-assets/assets/js/libs/jquery-3.1.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-assets/bootstrap/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-assets/bootstrap/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-assets/plugins/jqvalidation/jqBootstrapValidation-1.3.7.min.js')); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.js"></script>
    <script src="<?php echo e(asset('admin-assets/plugins/notification/toastr/toastr.min.js')); ?>"></script>
    <script>
        // Toaster options
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "rtl": false,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": 300,
            "hideDuration": 1000,
            "timeOut": 2000,
            "extendedTimeOut": 1000,
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }

        $(document).ready(function() {
        <?php if(\Session::has('error') && \Session::get('error') != null): ?>
            toastr["error"]("<?php echo e(\Session::get('error')); ?>");
        <?php endif; ?>

        })
        $(".form-login").submit(function(e) {
            e.preventDefault();
        }).validate({
            rules: {
                username: {
                    required: true,
                    email: true
                },
                password: "required"
            },
            messages: {
                username: {
                    required: "Password field is required",
                    email: "Please enter valid email address"
                },
                password: "User name field is required"
            },
            submitHandler: function(form) {
                $.ajax({
                    type:'POST',
                    url: "<?php echo e(route("admin.check_login")); ?>",
                    data:{
                        '_token': $('input[name=_token]').val(),
                        'email': $("#email").val(),
                        'password': $("#password").val(),
                    },
                    success: function(response) {
                        if(response.success){
                            toastr["success"](response.message);
                            setTimeout(function(){
                                window.location.href = "<?php echo e(route("admin.dashboard")); ?>";
                            }, 1000);

                        } else {
                            toastr["error"](response.message);
                        }
                    }
                });
            }
        });
    </script>

    <!-- END GLOBAL MANDATORY SCRIPTS -->
</body>
</html>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/login.blade.php ENDPATH**/ ?>