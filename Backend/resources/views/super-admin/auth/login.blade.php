<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Super Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{
  --sc-slate:#46566B; --sc-slate-dark:#2F3B4D; --sc-cyan:#2FB8E6; --sc-gold:#EDC47C; --sc-red:#E5566A;
  --bg-image:url('{{ asset('assets/img/adminlogin-bg.jpg') }}');
  --bg-blur:3px;
  --overlay-left:.92;
  --overlay-right:.35;
}
*{box-sizing:border-box;margin:0}
html,body{height:100%}
body{font-family:'Poppins',system-ui,sans-serif;color:#fff;background:var(--sc-slate-dark)}

.stage{position:relative;min-height:100vh;min-height:100dvh;overflow:hidden;display:grid;grid-template-columns:minmax(320px,460px) 1fr;
  align-items:center;gap:4rem;padding:0 8vw}
.stage::before{content:"";position:absolute;inset:0;z-index:0;
  background:var(--bg-image) center center/cover no-repeat, linear-gradient(135deg,var(--sc-slate-dark),var(--sc-slate));
  filter:blur(var(--bg-blur));transform:scale(1.06);}
.stage::after{content:"";position:absolute;inset:0;z-index:1;
  background:linear-gradient(90deg,rgba(47,59,77,var(--overlay-left)) 0%,rgba(47,59,77,.7) 40%,rgba(47,59,77,var(--overlay-right)) 100%)}
.stage>*{position:relative;z-index:2}

h1{font-size:2.4rem;font-weight:600;margin-bottom:.4rem}
.lead{font-size:.8rem;font-weight:300;line-height:1.6;opacity:.85;max-width:340px;margin-bottom:1.8rem}

.field{display:flex;margin-bottom:1rem;border-radius:6px;overflow:hidden;background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.25)}
.field:focus-within{box-shadow:0 0 0 3px rgba(255,255,255,.35)}
.field input{flex:1;min-width:0;border:0;padding:.85rem 1rem;font:inherit;font-size:.85rem;color:var(--sc-slate-dark);outline:0}
.field input::placeholder{color:#8a96a5}
.field .ico{width:50px;display:grid;place-items:center;background:var(--sc-slate);color:#fff;border:0;font-size:1.05rem}
.field button.ico{cursor:pointer}
.field button.ico:hover{background:var(--sc-slate-dark)}

.remember{display:flex;align-items:center;gap:.7rem;font-size:.85rem;margin:.4rem 0 1.6rem;cursor:pointer;width:max-content}
.remember input{position:absolute;opacity:0}
.remember .dot{width:20px;height:20px;border-radius:50%;border:2px solid #fff;display:grid;place-items:center}
.remember input:checked+.dot{background:#fff}
.remember input:checked+.dot::after{content:"";width:8px;height:8px;border-radius:50%;background:var(--sc-slate-dark)}
.remember input:focus-visible+.dot{outline:2px solid var(--sc-gold);outline-offset:2px}

.btn-login{display:block;width:100%;padding:.8rem;border:0;border-radius:50px;background:var(--sc-cyan);color:var(--sc-slate-dark);
  font:inherit;font-weight:600;font-size:.95rem;cursor:pointer;transition:background .2s}
.btn-login:hover{background:#22a3cc}
.btn-login:focus-visible{outline:3px solid #fff;outline-offset:3px}

.links{display:flex;justify-content:space-between;margin-top:1.4rem;font-size:.8rem}
.links a{color:#fff;text-decoration:none;font-weight:500}
.links a:hover{text-decoration:underline}
.error{background:rgba(229,86,106,.9);border-radius:6px;padding:.6rem .9rem;font-size:.8rem;margin-bottom:1rem}
.field-error{color:#ffd7dd;font-size:.72rem;margin:-.4rem 0 .8rem .2rem}

.brand{justify-self:center;text-align:center}
.brand-logo{display:inline-flex;align-items:center;justify-content:center;padding:clamp(.9rem,2vw,1.4rem) clamp(1.2rem,3vw,2.2rem);
  background:#fff;border-radius:clamp(14px,2vw,22px);box-shadow:0 25px 60px rgba(0,0,0,.35)}
.brand-logo img{display:block;height:clamp(64px,8vw,104px);width:auto;max-width:100%}
.brand .sub{font-size:clamp(1.1rem,2.4vw,1.8rem);font-weight:300;margin-top:1.1rem;letter-spacing:.03em}

@media (max-width:820px){
  .stage{grid-template-columns:1fr;gap:2rem;padding:2.5rem 1.5rem;align-content:center}
  .brand{order:-1}
}
@media (prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<main class="stage">
  <section>
    <h1>Welcome!</h1>
    <p class="lead">Sign in to manage schools, plans, billing and the platform. This area is for platform administrators only.</p>

    @if ($errors->any())
      <div class="error" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('super-admin.login.submit') }}">
      @csrf
      <div class="field">
        <input type="email" name="email" id="email" placeholder="Email or username" autocomplete="username" value="{{ old('email') }}" required>
        <span class="ico"><i class="bi bi-person"></i></span>
      </div>
      <div class="field">
        <input type="password" name="password" id="pass" placeholder="Password" autocomplete="current-password" required>
        <button type="button" class="ico" id="eye" aria-label="Show password"><i class="bi bi-lock"></i></button>
      </div>
      <label class="remember"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}><span class="dot"></span>Remember me</label>
      <button class="btn-login" type="submit">Login</button>
      <div class="links">
        <a href="{{ route('home') }}">Back to website</a>
        <span style="opacity:.7">Forgot Password</span>
      </div>
    </form>
  </section>

  <aside class="brand" aria-hidden="true">
    <div class="brand-logo">
      <img src="{{ asset('assets/img/logo.svg') }}" alt="Falah School Management System">
    </div>
    <div class="sub">Multi School ERP</div>
  </aside>
</main>

<script>
const $ = id => document.getElementById(id);
$('eye').onclick = () => {
  const show = $('pass').type === 'password';
  $('pass').type = show ? 'text' : 'password';
  $('eye').innerHTML = `<i class="bi ${show ? 'bi-unlock' : 'bi-lock'}"></i>`;
  $('eye').setAttribute('aria-label', show ? 'Hide password' : 'Show password');
};
</script>
</body>
</html>
