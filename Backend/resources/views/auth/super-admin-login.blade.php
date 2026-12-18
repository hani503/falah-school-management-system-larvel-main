<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Super Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{
  --sc-slate:#46566B; --sc-slate-dark:#2F3B4D; --sc-cyan:#2FB8E6; --sc-red:#E5566A;
  --field-bg:#F3F5FA; --muted:#A3ADBD;
  --photo:url('{{ asset('assets/img/admin-login.png') }}');
}
*{box-sizing:border-box;margin:0}
body{min-height:100vh;display:grid;place-items:center;padding:24px;background:#E9EEF3;font-family:'Poppins',system-ui,sans-serif;color:var(--sc-slate-dark)}

.card{position:relative;width:min(1080px,100%);min-height:620px;background:#fff;border-radius:22px;overflow:hidden;box-shadow:0 20px 60px rgba(47,59,77,.15)}

.nav{position:absolute;top:0;left:0;right:0;z-index:3;display:flex;align-items:center;padding:28px 40px}
.brand{display:inline-flex;align-items:center;gap:12px;color:var(--sc-slate-dark);text-decoration:none}
.logo{height:34px;width:auto;display:block}
.brand-name{font-size:.95rem;font-weight:600;letter-spacing:-.01em}

.photo{position:absolute;top:0;right:0;bottom:0;width:58%;z-index:1;
  background:var(--photo) center/cover no-repeat,linear-gradient(160deg,#cfe8f3,#7fb7cc 55%,#2c5d6e);
  -webkit-mask:url("data:image/svg+xml;utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' preserveAspectRatio='none'%3E%3Cpath d='M42 0 L100 0 L100 100 L2 100 C10 90 30 82 34 66 C38 50 52 50 53 36 C54 22 36 18 40 8 C41 5 41 2 42 0 Z'/%3E%3C/svg%3E") center/100% 100% no-repeat;
  mask:url("data:image/svg+xml;utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' preserveAspectRatio='none'%3E%3Cpath d='M42 0 L100 0 L100 100 L2 100 C10 90 30 82 34 66 C38 50 52 50 53 36 C54 22 36 18 40 8 C41 5 41 2 42 0 Z'/%3E%3C/svg%3E") center/100% 100% no-repeat}

.dash{position:absolute;top:0;bottom:0;right:0;width:58%;height:100%;z-index:2;pointer-events:none;overflow:visible}
.dash path{fill:none;stroke:#D5DBE6;stroke-width:1.4;stroke-dasharray:7 7;vector-effect:non-scaling-stroke}

.form-side{position:relative;z-index:3;width:min(430px,100%);padding:150px 40px 56px}
.eyebrow{font-size:.78rem;font-weight:600;letter-spacing:.04em;color:var(--sc-slate);opacity:.75;margin-bottom:12px}
h1{font-size:2.5rem;font-weight:700;line-height:1.15;letter-spacing:-.02em}
.dot{color:var(--sc-cyan)}
.sub{margin:26px 0 22px;font-size:.88rem;color:var(--muted)}
.sub a{color:var(--sc-cyan);text-decoration:none;font-weight:500}
.sub a:hover{text-decoration:underline}

.error{display:none;background:#fdecef;color:#b3283e;border-radius:10px;padding:.6rem .9rem;font-size:.82rem;margin-bottom:14px}
.error.show{display:block}

.field{position:relative;margin-bottom:14px;background:var(--field-bg);border:2px solid transparent;border-radius:14px;padding:9px 48px 9px 18px;transition:.2s}
.field label{display:block;font-size:.68rem;color:var(--muted);line-height:1.2}
.field input{width:100%;border:0;background:none;outline:0;font:inherit;font-size:.9rem;font-weight:600;color:var(--sc-slate-dark);padding:2px 0}
.field input::placeholder{color:#8a96a5}
.field>i,.field .eye{position:absolute;right:16px;top:50%;transform:translateY(-50%);color:#8e9bb0;font-size:1rem}
.eye{border:0;background:none;cursor:pointer;padding:4px}
.eye:hover{color:var(--sc-slate-dark)}
.field:focus-within{background:#fff;border-color:var(--sc-cyan);box-shadow:0 4px 18px rgba(47,184,230,.18)}
.field:focus-within label{color:var(--sc-cyan)}
.field.invalid{border-color:var(--sc-red);background:#fff}

.remember{display:flex;align-items:center;gap:.6rem;width:max-content;margin:.2rem 0 1.3rem;font-size:.82rem;color:var(--sc-slate);cursor:pointer}
.remember input{position:absolute;opacity:0}
.remember .dot{width:18px;height:18px;border-radius:50%;border:2px solid #c7d0dd;background:#fff;display:grid;place-items:center}
.remember input:checked+.dot{border-color:var(--sc-cyan);background:var(--sc-cyan)}
.remember input:checked+.dot::after{content:"";width:7px;height:7px;border-radius:50%;background:#fff}
.remember input:focus-visible+.dot{outline:3px solid rgba(47,184,230,.35);outline-offset:2px}

.actions{display:flex;gap:16px;margin-top:30px}
.btn{flex:1;display:grid;place-items:center;height:48px;border:0;border-radius:24px;font:inherit;font-size:.85rem;font-weight:500;cursor:pointer;text-decoration:none;transition:.2s}
.btn-soft{background:var(--field-bg);color:var(--muted)}
.btn-soft:hover{color:var(--sc-slate-dark)}
.btn-main{background:var(--sc-cyan);color:#fff;font-weight:600;box-shadow:0 10px 24px rgba(47,184,230,.35)}
.btn-main:hover{background:#22a3cc}
.btn:focus-visible{outline:3px solid var(--sc-slate);outline-offset:2px}
.btn[aria-disabled="true"]{cursor:default;opacity:.75}
.btn[disabled]{opacity:.7;cursor:wait}

@media (max-width:900px){
  .photo,.dash{display:none}
  .card{min-height:0}
  .nav{position:static;padding:24px 28px}
  .form-side{padding:30px 28px 44px;margin:0 auto}
  h1{font-size:2rem}
}
</style>
</head>
<body>
<main class="card">
  <header class="nav">
    <a href="{{ route('home') }}" class="brand">
      <img src="{{ asset('assets/img/logo.svg') }}" alt="Falah School Management System" class="logo">
      <span class="brand-name">Falah School Management System</span>
    </a>
  </header>

  <div class="photo" aria-hidden="true"></div>
  <svg class="dash" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
    <path d="M35,0 C34,2 34,5 33,8 C29,18 47,22 46,36 C45,50 31,50 27,66 C23,82 3,90 -5,100"/>
  </svg>

  <section class="form-side">
    <p class="eyebrow">SUPER ADMIN</p>
    <h1>Welcome back<span class="dot">.</span></h1>
    <p class="sub">Not an admin? <a href="{{ route('home') }}">Go to website</a></p>

    @if ($errors->any())
      <div class="error show" role="alert">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('super-admin.login.submit') }}">
      @csrf
      <div class="field @error('email') invalid @enderror">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="username" value="{{ old('email') }}" required autofocus>
        <i class="bi bi-envelope-fill"></i>
      </div>

      <div class="field @error('password') invalid @enderror">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
        <button type="button" id="eye" class="eye" aria-label="Show password"><i class="bi bi-eye-fill"></i></button>
      </div>

      <label class="remember">
        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
        <span class="dot"></span>
        Remember me
      </label>

      <div class="actions">
        <span class="btn btn-soft" aria-disabled="true">Forgot password</span>
        <button type="submit" class="btn btn-main">Login</button>
      </div>
    </form>
  </section>
</main>

<script>
const $ = (id) => document.getElementById(id);
$('eye').onclick = () => {
  const show = $('password').type === 'password';
  $('password').type = show ? 'text' : 'password';
  $('eye').innerHTML = `<i class="bi ${show ? 'bi-eye-slash-fill' : 'bi-eye-fill'}"></i>`;
  $('eye').setAttribute('aria-label', show ? 'Hide password' : 'Show password');
};
</script>
</body>
</html>
