<x-guest-layout>

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
@endpush

<style>
*,*::before,*::after{box-sizing:border-box}

:root{
  --bg:#f8fafc;
  --card:rgba(255,255,255,.92);
  --border:rgba(0,0,0,.1);
  --border-h:rgba(0,0,0,.25);
  --cyan:#0ea5e9;
  --teal:#10b981;
  --blue:#3b82f6;
  --text:#0f172a;
  --sub:rgba(71,85,105,.8);
  --label:rgba(15,23,42,.75);
  --inp:rgba(255,255,255,.9);
  --fh:'Plus Jakarta Sans','Outfit',sans-serif;
  --fm:'Fira Code',monospace;
}
.dark {
  --bg:#040d18;
  --card:rgba(7,22,38,.92);
  --border:rgba(0,200,255,.15);
  --border-h:rgba(0,200,255,.45);
  --cyan:#00c8ff;
  --teal:#00ffd5;
  --blue:#0a6ebd;
  --text:#ddeeff;
  --sub:rgba(160,210,240,.6);
  --label:rgba(0,200,255,.75);
  --inp:rgba(0,25,50,.7);
}

body{
  min-height:100vh;font-family:var(--fh);
  background:var(--bg);color:var(--text);
  overflow-x:hidden;
}

#pr-cv{position:fixed;inset:0;z-index:0;pointer-events:none}
.pr-noise{position:fixed;inset:0;z-index:1;pointer-events:none;opacity:.028;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  background-size:180px}
.pr-grid{position:fixed;inset:0;z-index:1;pointer-events:none;
  background-image:linear-gradient(rgba(0,200,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(0,200,255,.025) 1px,transparent 1px);
  background-size:50px 50px}
.pr-g1{position:fixed;top:-20%;left:-15%;width:clamp(300px,70vw,700px);height:clamp(300px,70vw,700px);
  background:radial-gradient(circle,rgba(0,90,180,.4) 0%,transparent 65%);z-index:1;animation:pr-breathe 9s ease-in-out infinite}
.pr-g2{position:fixed;bottom:-20%;right:-10%;width:clamp(250px,60vw,600px);height:clamp(250px,60vw,600px);
  background:radial-gradient(circle,rgba(100,0,160,.35) 0%,transparent 65%);z-index:1;animation:pr-breathe 11s ease-in-out infinite reverse}
@keyframes pr-breathe{0%,100%{transform:scale(1)}50%{transform:scale(1.15) translateY(-18px)}}

#pr-ptcl{position:fixed;inset:0;z-index:2;pointer-events:none;overflow:hidden}
.pr-pt{position:absolute;border-radius:50%;background:var(--cyan);animation:pr-floatUp linear infinite}
@keyframes pr-floatUp{0%{transform:translateY(110vh);opacity:0}8%{opacity:.7}90%{opacity:.3}100%{transform:translateY(-8vh);opacity:0}}

.pr-topbar{
  position:fixed;top:0;left:0;right:0;z-index:20;
  display:flex;align-items:center;justify-content:space-between;
  padding:clamp(10px,2vw,16px) clamp(16px,4vw,28px);
  background:linear-gradient(to bottom,rgba(4,13,24,.8),transparent);
}
.pr-topbar-logo{font-size:clamp(9px,1.8vw,12px);font-weight:700;color:rgba(0,200,255,.45);
  letter-spacing:2px;text-transform:uppercase;font-family:var(--fm)}
.pr-status{display:flex;align-items:center;gap:7px}
.pr-dot{width:7px;height:7px;border-radius:50%;background:var(--teal);
  box-shadow:0 0 8px var(--teal);animation:pr-blink 2s ease-in-out infinite}
@keyframes pr-blink{0%,100%{box-shadow:0 0 6px var(--teal)}50%{box-shadow:0 0 16px var(--teal),0 0 28px rgba(0,255,213,.3)}}
.pr-dot-txt{font-size:10px;color:var(--teal);font-family:var(--fm);opacity:.7;letter-spacing:.8px}

.pr-page{
  position:relative;z-index:10;min-height:100vh;
  display:flex;align-items:center;justify-content:center;
  padding:clamp(72px,14vw,90px) clamp(16px,5vw,40px) clamp(32px,6vw,50px);
  animation:pr-fadeUp .7s ease both;
}
@keyframes pr-fadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}

.pr-wrap{width:100%;max-width:520px;display:flex;flex-direction:column;align-items:center;gap:clamp(18px,3vw,26px)}
.pr-brand{display:flex;flex-direction:column;align-items:center;gap:clamp(10px,2vw,13px);
  animation:pr-slideD .6s cubic-bezier(.34,1.56,.64,1) .1s both}
@keyframes pr-slideD{from{opacity:0;transform:translateY(-28px) scale(.85)}to{opacity:1;transform:none}}

.pr-lw{position:relative;width:clamp(60px,14vw,76px);height:clamp(60px,14vw,76px)}
.pr-ring{position:absolute;border-radius:26px;border:1.5px solid transparent;
  background:linear-gradient(135deg,var(--cyan),var(--teal),transparent) border-box;
  -webkit-mask:linear-gradient(#fff 0 0) padding-box,linear-gradient(#fff 0 0);
  -webkit-mask-composite:destination-out;mask-composite:exclude}
.pr-r1{inset:-7px;border-radius:28px;animation:pr-spin 9s linear infinite}
.pr-r2{inset:-13px;border-radius:33px;opacity:.35;animation:pr-spin 15s linear infinite reverse}
@keyframes pr-spin{to{transform:rotate(360deg)}}
.pr-lic{width:100%;height:100%;border-radius:20px;
  background:linear-gradient(135deg,#7c3aed 0%,#3b1fa3 55%,#1a0f6b 100%);
  display:flex;align-items:center;justify-content:center;
  font-size:clamp(24px,5vw,32px);
  box-shadow:0 0 40px rgba(124,58,237,.55),0 8px 28px rgba(0,0,0,.5);
  position:relative;overflow:hidden}
.pr-lic::before{content:'';position:absolute;inset:0;
  background:conic-gradient(transparent 0deg,rgba(255,255,255,.12) 50deg,transparent 110deg);
  animation:pr-sheen 4s linear infinite}
@keyframes pr-sheen{to{transform:rotate(360deg)}}
.pr-bn{font-size:clamp(18px,4vw,25px);font-weight:800;
  background:linear-gradient(130deg,var(--cyan) 0%,#fff 45%,var(--teal) 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:.3px}

.pr-card{
  width:100%;background:var(--card);
  border:1px solid var(--border);border-radius:clamp(18px,3vw,28px);
  padding:clamp(28px,5vw,48px) clamp(22px,5vw,44px) clamp(24px,4vw,40px);
  backdrop-filter:blur(32px);-webkit-backdrop-filter:blur(32px);
  box-shadow:0 0 80px rgba(0,100,200,.28),0 0 160px rgba(0,200,255,.08),0 32px 64px rgba(0,0,0,.5);
  position:relative;overflow:hidden;
  animation:pr-cardIn .75s cubic-bezier(.34,1.2,.64,1) .2s both;
}
@keyframes pr-cardIn{from{opacity:0;transform:scale(.93) translateY(16px)}to{opacity:1;transform:none}}
.pr-card::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;
  background:linear-gradient(90deg,transparent,var(--cyan) 30%,var(--teal) 70%,transparent);opacity:.55}

.pr-ck{position:absolute;width:18px;height:18px;opacity:.45}
.pr-ck-tl{top:12px;left:12px;border-top:2px solid var(--cyan);border-left:2px solid var(--cyan);border-radius:3px 0 0 0}
.pr-ck-tr{top:12px;right:12px;border-top:2px solid var(--teal);border-right:2px solid var(--teal);border-radius:0 3px 0 0}
.pr-ck-bl{bottom:12px;left:12px;border-bottom:2px solid var(--cyan);border-left:2px solid var(--cyan);border-radius:0 0 0 3px}
.pr-ck-br{bottom:12px;right:12px;border-bottom:2px solid var(--teal);border-right:2px solid var(--teal);border-radius:0 0 3px 0}

.pr-ch{text-align:left;margin-bottom:clamp(20px,4vw,28px)}
.pr-ch-t{font-size:clamp(20px,4.5vw,28px);font-weight:800;
  display:flex;align-items:center;gap:9px;margin-bottom:7px;letter-spacing:-.4px}
.pr-wv{display:inline-block;animation:pr-wva 2.5s ease-in-out infinite;transform-origin:70% 70%}
@keyframes pr-wva{0%,60%,100%{transform:rotate(0)}15%,35%{transform:rotate(20deg)}25%{transform:rotate(-6deg)}45%{transform:rotate(10deg)}55%{transform:rotate(-3deg)}}
.pr-ch-s{font-size:clamp(12px,2.5vw,13.5px);color:var(--sub);font-weight:300}

.pr-alert-danger{
  padding:12px 14px;border-radius:10px;margin-bottom:18px;
  background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);
  color:#fca5a5;font-size:12px;
}

.pr-grid-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:clamp(14px,3vw,18px)}
.pr-span-2{grid-column:span 2}
.pr-fg{margin-bottom:clamp(14px,3vw,18px)}
.pr-fg:nth-child(1){animation:pr-fx .5s ease .38s both}
.pr-fg:nth-child(2){animation:pr-fx .5s ease .46s both}
.pr-fg:nth-child(3){animation:pr-fx .5s ease .52s both}
.pr-fg:nth-child(4){animation:pr-fx .5s ease .58s both}
.pr-fg:nth-child(5){animation:pr-fx .5s ease .64s both}
.pr-fg:nth-child(6){animation:pr-fx .5s ease .7s both}
.pr-fg:nth-child(7){animation:pr-fx .5s ease .76s both}
.pr-fg:nth-child(8){animation:pr-fx .5s ease .82s both}
@keyframes pr-fx{from{opacity:0;transform:translateX(-13px)}to{opacity:1;transform:none}}

.pr-lr{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;flex-wrap:wrap;gap:4px}
.pr-label{font-size:clamp(9px,2vw,10.5px);font-weight:700;letter-spacing:1.4px;
  text-transform:uppercase;color:var(--label);font-family:var(--fm);display:block}
.pr-fl{font-size:clamp(11px,2.3vw,12.5px);font-weight:500;color:var(--cyan);
  text-decoration:none;transition:color .2s;white-space:nowrap}
.pr-fl:hover{color:#fff}

.pr-iw{position:relative}
.pr-ii{position:absolute;left:14px;top:50%;transform:translateY(-50%);
  font-style:normal;font-size:14px;color:rgba(0,200,255,.35);transition:color .3s;pointer-events:none}

.pr-input{
  width:100%;
  padding:clamp(12px,2vw,15px) 44px clamp(12px,2vw,15px) 44px;
  background:var(--inp);border:1px solid var(--border);border-radius:12px;
  color:var(--text);font-family:var(--fh);font-size:15px;
  outline:none;-webkit-appearance:none;appearance:none;
  transition:border .25s,box-shadow .25s,background .25s;
}
.pr-input::placeholder{color:rgba(130,170,200,.28);font-size:13.5px}
.pr-input:focus{border-color:var(--cyan);background:rgba(0,45,85,.6);
  box-shadow:0 0 0 3px rgba(0,200,255,.12),0 0 22px rgba(0,200,255,.09)}
.pr-iw:focus-within .pr-ii{color:var(--cyan)}
.pr-input.is-invalid{border-color:rgba(239,68,68,.5)!important}

.pr-eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);
  background:none;border:none;color:rgba(0,200,255,.35);cursor:pointer;
  font-size:15px;padding:6px;transition:color .2s;line-height:1;
  -webkit-tap-highlight-color:transparent}
.pr-eye:hover{color:var(--cyan)}

.pr-terms{
  display:flex;align-items:flex-start;gap:10px;
  margin-bottom:clamp(16px,3.5vw,22px);cursor:pointer;
  animation:pr-fx .5s ease .88s both
}
.pr-terms input[type=checkbox]{display:none}
.pr-cc{width:17px;height:17px;min-width:17px;border:1.5px solid var(--border-h);
  border-radius:5px;background:var(--inp);display:flex;align-items:center;justify-content:center;
  transition:all .22s;flex-shrink:0;margin-top:2px}
.pr-terms input:checked+.pr-cc{background:linear-gradient(135deg,var(--cyan),var(--blue));
  border-color:var(--cyan);box-shadow:0 0 10px rgba(0,200,255,.4)}
.pr-cc svg{opacity:0;transform:scale(0);transition:all .2s cubic-bezier(.34,1.56,.64,1)}
.pr-terms input:checked+.pr-cc svg{opacity:1;transform:scale(1)}
.pr-clb{font-size:clamp(12px,2.5vw,13.5px);color:var(--sub);user-select:none;line-height:1.5}

.pr-btn{
  width:100%;padding:clamp(13px,2.5vw,16px);
  background:linear-gradient(130deg,var(--cyan) 0%,var(--blue) 50%,var(--teal) 100%);
  border:none;border-radius:13px;color:#fff;font-family:var(--fh);
  font-size:clamp(13px,2.5vw,15px);font-weight:800;letter-spacing:1.2px;text-transform:uppercase;
  cursor:pointer;position:relative;overflow:hidden;
  transition:transform .25s,box-shadow .25s;
  box-shadow:0 4px 28px rgba(0,110,200,.55),0 0 45px rgba(0,200,255,.22);
  animation:pr-fx .5s ease .94s both;-webkit-tap-highlight-color:transparent;
}
.pr-btn::before{content:'';position:absolute;inset:0;
  background:conic-gradient(transparent 0deg,rgba(255,255,255,.18) 50deg,transparent 110deg);
  animation:pr-sheen 3.5s linear infinite}
.pr-btn-inner{position:relative;z-index:2;display:flex;align-items:center;justify-content:center;gap:8px}
.pr-btn:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 30px rgba(0,110,200,.6),0 0 50px rgba(0,200,255,.3)}
.pr-btn:active:not(:disabled){transform:translateY(0)}
.pr-btn:disabled{opacity:.7;cursor:not-allowed}

.pr-cf{text-align:center;font-size:clamp(12px,2.5vw,13.5px);color:var(--sub);animation:pr-fx .5s ease 1s both}
.pr-cl2{color:var(--cyan);text-decoration:none;font-weight:600;transition:color .2s}
.pr-cl2:hover{color:var(--teal)}

.pr-spin-svg{animation:pr-rotate .8s linear infinite}
@keyframes pr-rotate{to{transform:rotate(360deg)}}

@media(max-width:640px){
  .pr-grid-fields{grid-template-columns:1fr}
  .pr-span-2{grid-column:span 1}
}
@media(max-width:480px){
  .pr-card{border-left:none;border-right:none;border-radius:0;
    width:calc(100% + 32px);margin-left:-16px;margin-right:-16px}
  .pr-wrap{gap:16px}
}
@media(min-width:768px){
  .pr-card{transition:transform .3s ease}
}
@keyframes pr-shake{
  0%,100%{transform:translateX(0)}
  18%{transform:translateX(-9px)}36%{transform:translateX(9px)}
  54%{transform:translateX(-6px)}72%{transform:translateX(6px)}90%{transform:translateX(-3px)}
}
</style>

<canvas id="pr-cv"></canvas>
<div class="pr-noise"></div>
<div class="pr-grid"></div>
<div class="pr-g1"></div>
<div class="pr-g2"></div>
<div id="pr-ptcl"></div>

<header class="pr-topbar">
  <div class="pr-topbar-logo">PAK&nbsp;RENTALS</div>
  <div class="pr-status">
    <button x-data="{ isDark: document.documentElement.classList.contains('dark') }"
            @click="isDark = !isDark; localStorage.theme = isDark ? 'dark' : 'light'; document.documentElement.classList.toggle('dark', isDark)"
            class="mr-4 text-[var(--cyan)] hover:text-[var(--text)] transition-colors"
            type="button" title="Toggle Theme">
        <svg x-show="!isDark" style="display:none" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        <svg x-show="isDark" style="display:none" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    </button>
    <div class="pr-dot"></div>
    <span class="pr-dot-txt">ONLINE</span>
  </div>
</header>

<main class="pr-page">
  <div class="pr-wrap">
    <div class="pr-brand">
      <a href="{{ route('home') }}" class="no-underline flex flex-col items-center gap-3">
        <div class="pr-lw">
          <div class="pr-ring pr-r1"></div>
          <div class="pr-ring pr-r2"></div>
          <div class="pr-lic">&#x1F3E0;</div>
        </div>
        <div class="pr-bn">Pak Rentals</div>
      </a>
    </div>

    <div class="pr-card" id="pr-card">
      <div class="pr-ck pr-ck-tl"></div><div class="pr-ck pr-ck-tr"></div>
      <div class="pr-ck pr-ck-bl"></div><div class="pr-ck pr-ck-br"></div>

      <div class="pr-ch">
        <div class="pr-ch-t">Create account <span class="pr-wv">&#x1F680;</span></div>
        <p class="pr-ch-s">Sign up with the same secure Pak Rentals experience</p>
      </div>

      @if ($errors->any())
      <div class="pr-alert-danger">
        <p class="font-bold mb-1">Please fix the following:</p>
        <ul style="padding-left:16px;list-style:disc;margin-top:4px">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <form method="POST" action="{{ route('register') }}"
            x-data="{ loading: false, showPassword: false, showConfirmPassword: false }"
            @submit="loading = true">
        @csrf

        <div class="pr-grid-fields">
          <div class="pr-fg pr-span-2">
            <div class="pr-lr">
              <label class="pr-label" for="name">Full Name</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x1F464;</i>
              <input id="name" type="text" name="name"
                     value="{{ old('name') }}"
                     required autofocus autocomplete="name"
                     placeholder="Muhammad Ahmed"
                     class="pr-input {{ $errors->has('name') ? 'is-invalid' : '' }}">
            </div>
          </div>

          <div class="pr-fg pr-span-2">
            <div class="pr-lr">
              <label class="pr-label" for="email">Email Address</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x2709;</i>
              <input id="email" type="email" name="email"
                     value="{{ old('email') }}"
                     required autocomplete="username"
                     placeholder="you@example.com"
                     class="pr-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
            </div>
          </div>

          <div class="pr-fg">
            <div class="pr-lr">
              <label class="pr-label" for="phone">Phone Number</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x260E;</i>
              <input id="phone" type="text" name="phone"
                     value="{{ old('phone') }}"
                     required autocomplete="tel"
                     placeholder="+92 300 0000000"
                     class="pr-input {{ $errors->has('phone') ? 'is-invalid' : '' }}">
            </div>
          </div>

          <div class="pr-fg">
            <div class="pr-lr">
              <label class="pr-label" for="city">City</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x1F4CD;</i>
              <input id="city" type="text" name="city"
                     value="{{ old('city') }}"
                     required autocomplete="address-level2"
                     placeholder="Bahawalpur"
                     class="pr-input {{ $errors->has('city') ? 'is-invalid' : '' }}">
            </div>
          </div>

          <div class="pr-fg">
            <div class="pr-lr">
              <label class="pr-label" for="tehsil">Tehsil</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x1F5FA;</i>
              <input id="tehsil" type="text" name="tehsil"
                     value="{{ old('tehsil') }}"
                     autocomplete="address-level3"
                     placeholder="Hasilpur"
                     class="pr-input {{ $errors->has('tehsil') ? 'is-invalid' : '' }}">
            </div>
          </div>

          <div class="pr-fg">
            <div class="pr-lr">
              <label class="pr-label" for="cnic">CNIC</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x1F4C4;</i>
              <input id="cnic" type="text" name="cnic"
                     value="{{ old('cnic') }}"
                     placeholder="12345-1234567-1"
                     class="pr-input {{ $errors->has('cnic') ? 'is-invalid' : '' }}">
            </div>
          </div>

          <div class="pr-fg">
            <div class="pr-lr">
              <label class="pr-label" for="password">Password</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x1F512;</i>
              <input id="password"
                     :type="showPassword ? 'text' : 'password'"
                     name="password"
                     required autocomplete="new-password"
                     placeholder="Minimum 8 characters"
                     class="pr-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
              <button type="button" class="pr-eye" @click="showPassword = !showPassword" aria-label="Toggle password">
                <span x-show="!showPassword">&#x1F441;</span>
                <span x-show="showPassword" x-cloak>&#x1F648;</span>
              </button>
            </div>
          </div>

          <div class="pr-fg">
            <div class="pr-lr">
              <label class="pr-label" for="password_confirmation">Confirm Password</label>
            </div>
            <div class="pr-iw">
              <i class="pr-ii">&#x1F513;</i>
              <input id="password_confirmation"
                     :type="showConfirmPassword ? 'text' : 'password'"
                     name="password_confirmation"
                     required autocomplete="new-password"
                     placeholder="Repeat your password"
                     class="pr-input">
              <button type="button" class="pr-eye" @click="showConfirmPassword = !showConfirmPassword" aria-label="Toggle confirmation password">
                <span x-show="!showConfirmPassword">&#x1F441;</span>
                <span x-show="showConfirmPassword" x-cloak>&#x1F648;</span>
              </button>
            </div>
          </div>
        </div>

        @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
        <label class="pr-terms">
          <input id="terms" type="checkbox" name="terms" required>
          <div class="pr-cc">
            <svg width="10" height="7" viewBox="0 0 10 7" fill="none">
              <path d="M1 3.5L3.5 6L9 1" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <span class="pr-clb">
            I agree to the
            <a href="{{ route('terms.show') }}" target="_blank" class="pr-cl2">Terms of Service</a>
            and
            <a href="{{ route('policy.show') }}" target="_blank" class="pr-cl2">Privacy Policy</a>
          </span>
        </label>
        @endif

        <button type="submit" class="pr-btn" :disabled="loading">
          <div class="pr-btn-inner">
            <span x-show="!loading" class="flex items-center gap-2">Create Account <span>&rarr;</span></span>
            <span x-show="loading" x-cloak class="flex items-center gap-2">
              <svg class="pr-spin-svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,.25)" stroke-width="3"/>
                <path d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" fill="white"/>
              </svg>
              Creating...
            </span>
          </div>
        </button>
      </form>

      <div class="pr-cf">
        Already have an account?
        <a href="{{ route('login') }}" class="pr-cl2">Sign in &rarr;</a>
      </div>
    </div>
  </div>
</main>

<script>
const cv=document.getElementById('pr-cv'),ctx=cv.getContext('2d');
let W,H,orbs=[];
function rs(){W=cv.width=window.innerWidth;H=cv.height=window.innerHeight}
class Orb{
  constructor(){this.init()}
  init(){this.x=Math.random()*W;this.y=Math.random()*H;
    this.vx=(Math.random()-.5)*.35;this.vy=(Math.random()-.5)*.35;
    this.r=100+Math.random()*220;this.a=.02+Math.random()*.05;
    this.c=Math.random()>.5?'0,110,200':'0,200,255'}
  step(){this.x+=this.vx;this.y+=this.vy;
    if(this.x<-this.r||this.x>W+this.r||this.y<-this.r||this.y>H+this.r)this.init()}
  draw(){const g=ctx.createRadialGradient(this.x,this.y,0,this.x,this.y,this.r);
    g.addColorStop(0,`rgba(${this.c},${this.a})`);g.addColorStop(1,`rgba(${this.c},0)`);
    ctx.beginPath();ctx.arc(this.x,this.y,this.r,0,Math.PI*2);ctx.fillStyle=g;ctx.fill()}
}
function loop(){ctx.clearRect(0,0,W,H);
  orbs.forEach(o=>{o.step();o.draw()});requestAnimationFrame(loop)}
rs();orbs=Array.from({length:7},()=>new Orb());loop();
window.addEventListener('resize',rs);

const pc=document.getElementById('pr-ptcl');
for(let i=0;i<16;i++){
  const p=document.createElement('div');p.className='pr-pt';
  const s=.8+Math.random()*2.5;
  p.style.cssText=`width:${s}px;height:${s}px;left:${Math.random()*100}%;opacity:${.1+Math.random()*.4};animation-duration:${10+Math.random()*22}s;animation-delay:${Math.random()*-28}s;background:${Math.random()>.55?'#00ffd5':'#00c8ff'}`;
  pc.appendChild(p);
}

const card=document.getElementById('pr-card');
if(window.innerWidth>=768){
  document.addEventListener('mousemove',e=>{
    const r=card.getBoundingClientRect();
    const cx=e.clientX-r.left,cy=e.clientY-r.top;
    if(cx>0&&cx<r.width&&cy>0&&cy<r.height){
      card.style.transform=`perspective(1100px) rotateY(${(cx/r.width-.5)*7}deg) rotateX(${-(cy/r.height-.5)*7}deg)`;
    }else{card.style.transform=''}
  });
}

@if($errors->any())
  card.style.animation='pr-shake .45s ease';
  setTimeout(()=>card.style.animation='',500);
@endif
</script>

</x-guest-layout>
