<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kursus - CodeWorshipper</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/css/style.auth.css') }}">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
</head>

<body>
    @include('fragment.alert')
    <div class="form-container sign-in-form">
        <div class="form-box sign-in-box">
            <h2>Login</h2>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="field">
                    <i class="uil uil-user"></i>
                    <input type="text" name="login" placeholder="NIS atau Email" value="{{ old('login') }}"
                        required>
                </div>

                <div class="field password-field" style="position:relative;">
                    <i class="uil uil-lock-alt"></i>
                    <input type="password" class="password-input" name="password" placeholder="Kata Sandi" required
                        style="padding-right:40px;">
                    <button type="button" class="eye-btn" tabindex="-1" aria-label="Lihat Password"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; outline:none; cursor:pointer; padding:0;">
                        <i class="uil uil-eye-slash"></i>
                    </button>
                </div>

                <div class="forget-link">
                    <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 10px; justify-content: space-between;">
                    <input type="submit" class="submit-btn" value="Login"
                        style="width: auto; padding: 6px 12px; font-size: 13px;">
                    <a href="/" class="submit-btn"
                        style="width: auto; padding: 6px 12px; font-size: 13px; text-decoration: none; text-align: center;">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <style>
        .field.password-field input {
            padding-right: 40px;
        }

        .eye-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 0;
            color: #888;
        }

        .eye-btn:focus i,
        .eye-btn:hover i {
            color: #007bff;
        }

        .field.active input,
        .field input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }
    </style>

    <script>
        document.querySelectorAll("input[type='text'], input[type='email'], input[type='password']").forEach(textInput => {
            textInput.addEventListener("focus", () => {
                textInput.parentNode.classList.add("active");
            });
            textInput.addEventListener("blur", () => {
                textInput.parentNode.classList.remove("active");
            });
        });

        
        const passwordInput = document.querySelector(".password-input");
        const eyeBtn = document.querySelector(".eye-btn");
        eyeBtn.addEventListener("click", function (e) {
            e.preventDefault();
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeBtn.querySelector('i').classList.remove('uil-eye-slash');
                eyeBtn.querySelector('i').classList.add('uil-eye');
            } else {
                passwordInput.type = "password";
                eyeBtn.querySelector('i').classList.remove('uil-eye');
                eyeBtn.querySelector('i').classList.add('uil-eye-slash');
            }
        });
    </script>
</body>

</html>
