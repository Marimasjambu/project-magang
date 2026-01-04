<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | Kursus - CodeWorshipper</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/css/style.auth.css') }}">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
</head>

<body>
    @include('fragment.alert')
    <div class="form-container sign-in-form">
        <div class="form-box sign-in-box">
            <h2>Lupa Kata Sandi</h2>

            @if (session('status'))
                <div class="alert alert-success">
                    Email reset password telah dikirim!<br>
                    Silakan cek kotak masuk email Anda dan ikuti tautan untuk mengatur ulang kata sandi.
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="field">
                    <i class="uil uil-envelope"></i>
                    <input type="email" placeholder="Masukkan email Anda" name="email" value="{{ old('email') }}"
                        required>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 20px;">
                    <input type="submit" class="submit-btn" value="Kirim Tautan"
                        style="width: auto; padding: 6px 12px; font-size: 13px;">

                    <a href="{{ route('login') }}" class="submit-btn"
                        style="width: auto; padding: 6px 12px; font-size: 13px; text-decoration: none;">
                        Kembali
                    </a>
                </div>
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
    </script>
</body>

</html>
