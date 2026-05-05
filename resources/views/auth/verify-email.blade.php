<x-guest-layout>
{{-- Google Fonts --}}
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

.pr-wrap{width:100%;max-width:440px;display:flex;flex-direction:column;align-items:center;gap:clamp(18px,3vw,26px)}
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
  background:linear-gradient(135deg,#0ea5e9 0%,#0369a1 100%);
  display:flex;align-items:center;justify-content:center;
  font-size:clamp(24px,5vw,32px);
  box-shadow:0 0 40px rgba(14,165,233,.4),0 8px 28px rgba(0,0,0,.5);
  position:relative;overflow:hidden}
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
  display:flex;align-items:center;gap:9px;margin-bottom:7px;letter-spacing:-.4px;color:var(--text)}
.pr-ch-s{font-size:clamp(12px,2.5vw,13.5px);color:var(--sub);font-weight:300}

.pr-alert-danger{
  padding:12px 14px;border-radius:10px;margin-bottom:18px;
  background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);
  color:#fca5a5;font-size:12px;
}
.pr-alert-success{
  padding:12px 14px;border-radius:10px;margin-bottom:18px;
  background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);
  color:#6ee7b7;font-size:13px;
}

.pr-label{font-size:clamp(9px,2vw,10.5px);font-weight:700;letter-spacing:1.4px;
  text-transform:uppercase;color:var(--label);font-family:var(--fm);display:block;margin-bottom:12px}

.pr-otp-input{
  width:clamp(38px,8vw,52px);height:clamp(48px,10vw,64px);
  background:var(--inp);border:1px solid var(--border);border-radius:12px;
  color:var(--text);font-family:var(--fh);font-size:22px;font-weight:800;
  text-align:center;outline:none;transition:all .25s;
}
.pr-otp-input:focus{border-color:var(--cyan);background:rgba(0,45,85,.6);
  box-shadow:0 0 0 3px rgba(0,200,255,.12)}

.pr-btn{
  width:100%;padding:clamp(13px,2.5vw,16px);
  background:linear-gradient(130deg,var(--cyan) 0%,var(--blue) 50%,var(--teal) 100%);
  border:none;border-radius:13px;color:#fff;font-family:var(--fh);
  font-size:clamp(13px,2.5vw,15px);font-weight:800;letter-spacing:1.2px;text-transform:uppercase;
  cursor:pointer;position:relative;overflow:hidden;
  transition:transform .25s,box-shadow .25s;
  box-shadow:0 4px 28px rgba(0,110,200,.55),0 0 45px rgba(0,200,255,.22);
  animation:pr-fx .5s ease .58s both;
}
@keyframes pr-fx{from{opacity:0;transform:translateX(-13px)}to{opacity:1;transform:none}}
.pr-btn::before{content:'';position:absolute;inset:0;
  background:conic-gradient(transparent 0deg,rgba(255,255,255,.18) 50deg,transparent 110deg);
  animation:pr-sheen 3.5s linear infinite}
@keyframes pr-sheen{to{transform:rotate(360deg)}}
.pr-btn-inner{position:relative;z-index:2;display:flex;align-items:center;justify-content:center;gap:8px}

.pr-footer{margin-top:24px;text-align:center;animation:pr-fx .5s ease .7s both;
  display:flex;flex-direction:column;gap:12px}
.pr-cl2{color:var(--cyan);text-decoration:none;font-weight:600;font-size:13px;transition:color .2s}
.pr-cl2:hover{color:var(--teal)}

.pr-spin-svg{animation:pr-rotate .8s linear infinite}
@keyframes pr-rotate{to{transform:rotate(360deg)}}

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
    <div class="pr-dot"></div>
    <span class="pr-dot-txt">REGISTRATION</span>
  </div>
</header>

<main class="pr-page">
    <div class="pr-wrap">
        <div class="pr-brand">
            <a href="{{ route('home') }}" class="no-underline flex flex-col items-center gap-3">
                <div class="pr-lw">
                    <div class="pr-ring pr-r1"></div>
                    <div class="pr-ring pr-r2"></div>
                    <div class="pr-lic">📧</div>
                </div>
                <div class="pr-bn">Email Verification</div>
            </a>
        </div>

        <div class="pr-card" id="pr-card">
            <div class="pr-ck pr-ck-tl"></div><div class="pr-ck pr-ck-tr"></div>
            <div class="pr-ck pr-ck-bl"></div><div class="pr-ck pr-ck-br"></div>

            <div class="pr-ch">
                <div class="pr-ch-t">Verify Account</div>
                <p class="pr-ch-s">Please verify your email address by entering <br> the <strong>6-digit code</strong> we sent to you.</p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="pr-alert-success">
                    ✅ A new verification code has been sent!
                </div>
            @endif

            @if ($errors->any())
            <div class="pr-alert-danger">
                @foreach ($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('verification.otp.verify') }}" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                
                <div style="margin-bottom:28px">
                    <label class="pr-label">Verification Code</label>
                    <div style="display:flex;justify-content:space-between;gap:8px" x-data="{
                        otp: ['', '', '', '', '', ''],
                        handleInput(e, index) {
                            const val = e.target.value;
                            if (!/^\d*$/.test(val)) { e.target.value = this.otp[index]; return; }
                            this.otp[index] = val.slice(-1);
                            e.target.value = this.otp[index];
                            if (this.otp[index] && index < 5) {
                                this.$nextTick(() => this.$refs['input' + (index + 1)].focus());
                            }
                            this.sync();
                        },
                        handleKeydown(e, index) {
                            if (e.key === 'Backspace' && !this.otp[index] && index > 0) {
                                this.$nextTick(() => this.$refs['input' + (index - 1)].focus());
                            }
                        },
                        handlePaste(e) {
                            const pasteData = e.clipboardData.getData('text').slice(0, 6);
                            if (!/^\d+$/.test(pasteData)) return;
                            pasteData.split('').forEach((char, i) => {
                                if (i < 6) {
                                    this.otp[i] = char;
                                    this.$refs['input' + i].value = char;
                                }
                            });
                            this.sync();
                            const nextIndex = Math.min(pasteData.length, 5);
                            this.$refs['input' + nextIndex].focus();
                        },
                        sync() {
                            this.$refs.hiddenInput.value = this.otp.join('');
                        }
                    }">
                        @for($i = 0; $i < 6; $i++)
                        <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" 
                               x-ref="input{{ $i }}"
                               @input="handleInput($event, {{ $i }})"
                               @keydown="handleKeydown($event, {{ $i }})"
                               @paste.prevent="handlePaste($event)"
                               class="pr-otp-input" required autofocus="{{ $i === 0 }}">
                        @endfor
                        <input type="hidden" name="otp" x-ref="hiddenInput">
                    </div>
                </div>

                <button type="submit" class="pr-btn" :disabled="loading">
                    <div class="pr-btn-inner">
                        <span x-show="!loading">Verify Account &rarr;</span>
                        <span x-show="loading" x-cloak class="flex items-center gap-2">
                            <svg class="pr-spin-svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,.25)" stroke-width="3"/>
                                <path d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" fill="white"/>
                            </svg>
                            Verifying...
                        </span>
                    </div>
                </button>
            </form>

            <div class="pr-footer">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="pr-cl2" style="background:none;border:none;cursor:pointer;padding:0">
                        Resend Verification Code
                    </button>
                </form>

                <div style="display:flex;justify-content:center;gap:20px;margin-top:10px">
                    <a href="{{ route('profile.portal') }}" class="pr-cl2" style="font-size:11px;opacity:.6">Edit Profile</a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="pr-cl2" style="background:none;border:none;cursor:pointer;padding:0;font-size:11px;opacity:.6">
                            Sign Out
                        </button>
                    </form>
                </div>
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
