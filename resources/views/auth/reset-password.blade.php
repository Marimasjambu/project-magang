<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Kursus - Build Tech Borneo</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/css/style.auth.css') }}">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
</head>

<body>
    @include('fragment.alert')
    <div class="form-container sign-in-form">
        <div class="form-box sign-in-box">
            <h2>Reset Password</h2>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <!-- Token untuk validasi -->
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email Field -->
                <div class="field">
                    <i class="uil uil-envelope"></i>
                    <input type="email" placeholder="Email" name="email" value="{{ old('email', $email ?? '') }}"
                        required autofocus readonly>
                </div>


                <!-- New Password Field -->
                <div class="field">
                    <i class="uil uil-lock-alt"></i>
                    <input type="password" class="password-input" placeholder="New Password" name="password" required>
                    <div class="eye-btn"><i class="uil uil-eye-slash"></i></div>
                </div>

                <!-- Confirm New Password Field -->
                <div class="field">
                    <i class="uil uil-lock-alt"></i>
                    <input type="password" placeholder="Confirm New Password" name="password_confirmation" required>
                </div>

                <!-- Submit Button -->
                <input type="submit" class="submit-btn" value="Reset Password">
            </form>
        </div>
    </div>

    <script>
        const textInputs = document.querySelectorAll("input");

        textInputs.forEach(textInput => {
            textInput.addEventListener("focus", () => {
                let parent = textInput.parentNode;
                parent.classList.add("active");
            });

            textInput.addEventListener("blur", () => {
                let parent = textInput.parentNode;
                parent.classList.remove("active");
            });
        });

        const passwordInput = document.querySelector(".password-input");
        const eyeBtn = document.querySelector(".eye-btn");

        eyeBtn.addEventListener("click", () => {
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeBtn.innerHTML = "<i class='uil uil-eye'></i>";
            } else {
                passwordInput.type = "password";
                eyeBtn.innerHTML = "<i class='uil uil-eye-slash'></i>";
            }
        });
    </script>
</body>

</html>
