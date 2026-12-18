<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set Password · Falah School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5" style="max-width: 480px">
        <section class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 mb-2">Set or reset password</h1>
                <p class="text-secondary mb-4">Enter your school admin email if email delivery is enabled.</p>
                <div class="alert alert-info small">If email delivery is not configured, ask your platform admin to generate a one-time setup link for you.</div>
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('school-admin.password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email address</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Send password link</button>
                </form>
                <div class="text-center mt-3"><a href="{{ route('school-admin.login') }}">Back to login</a></div>
            </div>
        </section>
    </main>
</body>
</html>
