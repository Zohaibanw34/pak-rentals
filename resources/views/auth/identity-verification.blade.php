<x-app-layout>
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
    body{min-height:100vh;font-family:var(--fh);background:var(--bg);color:var(--text);overflow-x:hidden}
    
    #pr-cv{position:fixed;inset:0;z-index:0;pointer-events:none}
    .pr-noise{position:fixed;inset:0;z-index:1;pointer-events:none;opacity:.028;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");background-size:180px}
    .pr-grid{position:fixed;inset:0;z-index:1;pointer-events:none;background-image:linear-gradient(rgba(0,200,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(0,200,255,.025) 1px,transparent 1px);background-size:50px 50px}
    .pr-g1{position:fixed;top:-20%;left:-15%;width:clamp(300px,70vw,700px);height:clamp(300px,70vw,700px);background:radial-gradient(circle,rgba(0,90,180,.4) 0%,transparent 65%);z-index:1;animation:pr-breathe 9s ease-in-out infinite}
    .pr-g2{position:fixed;bottom:-20%;right:-10%;width:clamp(250px,60vw,600px);height:clamp(250px,60vw,600px);background:radial-gradient(circle,rgba(100,0,160,.35) 0%,transparent 65%);z-index:1;animation:pr-breathe 11s ease-in-out infinite reverse}
    @keyframes pr-breathe{0%,100%{transform:scale(1)}50%{transform:scale(1.15) translateY(-18px)}}

    .pr-page{position:relative;z-index:10;min-height:calc(100vh - 64px);display:flex;align-items:center;justify-content:center;padding:clamp(40px,8vw,80px) 16px;animation:pr-fadeUp .7s ease both}
    @keyframes pr-fadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}

    .pr-wrap{width:100%;max-width:560px;display:flex;flex-direction:column;gap:30px}
    
    .pr-card{
      width:100%;background:var(--card);border:1px solid var(--border);border-radius:28px;
      padding:clamp(24px,5vw,44px);backdrop-filter:blur(32px);-webkit-backdrop-filter:blur(32px);
      box-shadow:0 0 80px rgba(0,100,200,.18),0 32px 64px rgba(0,0,0,.5);position:relative;overflow:hidden;
    }
    .pr-ck{position:absolute;width:18px;height:18px;opacity:.45}
    .pr-ck-tl{top:12px;left:12px;border-top:2px solid var(--cyan);border-left:2px solid var(--cyan);border-radius:3px 0 0 0}
    .pr-ck-tr{top:12px;right:12px;border-top:2px solid var(--teal);border-right:2px solid var(--teal);border-radius:0 3px 0 0}
    .pr-ck-bl{bottom:12px;left:12px;border-bottom:2px solid var(--cyan);border-left:2px solid var(--cyan);border-radius:0 0 0 3px}
    .pr-ck-br{bottom:12px;right:12px;border-bottom:2px solid var(--teal);border-right:2px solid var(--teal);border-radius:0 0 3px 0}

    .pr-ch{text-align:center;margin-bottom:30px}
    .pr-ch-t{font-size:clamp(22px,5vw,30px);font-weight:800;margin-bottom:8px;color:var(--text);letter-spacing:-.5px}
    .pr-ch-s{font-size:14px;color:var(--sub);font-weight:300;line-height:1.6}

    .pr-label{font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--label);font-family:var(--fm);display:block;margin-bottom:10px}
    .pr-input{width:100%;padding:14px 18px;background:var(--inp);border:1px solid var(--border);border-radius:12px;color:var(--text);font-family:var(--fh);font-size:15px;outline:none;transition:all .25s}
    .pr-input:focus{border-color:var(--cyan);background:rgba(0,45,85,.6);box-shadow:0 0 0 3px rgba(0,200,255,.12)}

    .pr-upload-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:30px}
    @media(max-width:480px){.pr-upload-grid{grid-template-columns:1fr}}

    .pr-up-box{position:relative;width:100%;aspect-ratio:3/2;background:var(--inp);border:2px dashed var(--border);border-radius:16px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;cursor:pointer;transition:all .3s ease;overflow:hidden}
    .pr-up-box:hover{border-color:var(--cyan);background:rgba(0,200,255,.05)}
    .pr-up-icon{font-size:32px;color:var(--sub)}
    .pr-up-text{font-size:12px;font-weight:600;color:var(--sub);text-transform:uppercase;letter-spacing:1px}
    .pr-up-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:2;display:none}

    .pr-btn{width:100%;padding:16px;background:linear-gradient(130deg,var(--cyan) 0%,var(--blue) 50%,var(--teal) 100%);border:none;border-radius:14px;color:#fff;font-size:14px;font-weight:800;text-transform:uppercase;letter-spacing:2px;cursor:pointer;transition:all .3s cubic-bezier(.34,1.56,.64,1);box-shadow:0 10px 24px rgba(0,200,255,.28);font-family:var(--fm)}
    .pr-btn:hover{transform:translateY(-3px) scale(1.01);box-shadow:0 15px 32px rgba(0,200,255,.45)}
    .pr-btn:disabled{opacity:.7;cursor:not-allowed;transform:none}

    .pr-status-pill{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px}
    .status-pending{background:rgba(234,179,8,.15);color:#facc15;border:1px solid rgba(234,179,8,.3)}
    .status-verified{background:rgba(16,185,129,.15);color:#34d399;border:1px solid rgba(16,185,129,.3)}
    </style>

    <div class="pr-noise"></div>
    <div class="pr-grid"></div>
    <div class="pr-g1"></div>
    <div class="pr-g2"></div>
    <canvas id="pr-cv"></canvas>

    <div class="pr-page">
        <div class="pr-wrap">
            <div class="pr-card" id="pr-card">
                <div class="pr-ck pr-ck-tl"></div><div class="pr-ck pr-ck-tr"></div>
                <div class="pr-ck pr-ck-bl"></div><div class="pr-ck pr-ck-br"></div>

                <div class="pr-ch">
                    <div style="margin-bottom:15px">
                        @if(Auth::user()->identity_verified_at)
                            <span class="pr-status-pill status-verified">🛡️ Verified Identity</span>
                        @else
                            <span class="pr-status-pill status-pending">⏳ Verification Pending</span>
                        @endif
                    </div>
                    <h2 class="pr-ch-t">CNIC Verification</h2>
                    <p class="pr-ch-s">To maintain trust in our marketplace, please provide <br> your CNIC details for secure identity verification.</p>
                </div>

                @if (session('status') == 'identity-submitted')
                    <div style="padding:16px;border-radius:12px;margin-bottom:24px;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.2);color:#6ee7b7;text-align:center;font-size:14px;animation:pr-fadeUp .5s ease">
                        ✅ Identity documents submitted successfully! Our team will review them shortly.
                    </div>
                @endif

                @if ($errors->any())
                <div style="padding:14px;border-radius:12px;margin-bottom:24px;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:#fca5a5;font-size:13px">
                    @foreach ($errors->all() as $error)
                        <p>⚠️ {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('identity.store') }}" enctype="multipart/form-data" x-data="{ loading: false }" @submit="loading = true">
                    @csrf
                    
                    <div style="margin-bottom:25px">
                        <label class="pr-label">CNIC Number (13 Digits)</label>
                        <input type="text" name="cnic_number" value="{{ old('cnic_number', Auth::user()->cnic) }}" 
                               required maxlength="13" class="pr-input" placeholder="3120212345678">
                    </div>

                    <div class="pr-upload-grid">
                        <div>
                            <label class="pr-label">CNIC Front Side</label>
                            <div class="pr-up-box" onclick="document.getElementById('cnic_front').click()">
                                <div class="pr-up-icon">🪪</div>
                                <div class="pr-up-text">Front View</div>
                                <img id="preview_front" class="pr-up-img" src="{{ Auth::user()->cnic_front_path ? Storage::url(Auth::user()->cnic_front_path) : '' }}" style="{{ Auth::user()->cnic_front_path ? 'display:block' : '' }}">
                                <input type="file" id="cnic_front" name="cnic_front" hidden accept="image/*" onchange="preview(this, 'preview_front')">
                            </div>
                        </div>

                        <div>
                            <label class="pr-label">CNIC Back Side</label>
                            <div class="pr-up-box" onclick="document.getElementById('cnic_back').click()">
                                <div class="pr-up-icon">🔙</div>
                                <div class="pr-up-text">Back View</div>
                                <img id="preview_back" class="pr-up-img" src="{{ Auth::user()->cnic_back_path ? Storage::url(Auth::user()->cnic_back_path) : '' }}" style="{{ Auth::user()->cnic_back_path ? 'display:block' : '' }}">
                                <input type="file" id="cnic_back" name="cnic_back" hidden accept="image/*" onchange="preview(this, 'preview_back')">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="pr-btn" :disabled="loading">
                        <span x-show="!loading">Submit For Review &rarr;</span>
                        <span x-show="loading" x-cloak class="flex items-center justify-center gap-2">
                            <svg style="animation:spin 1s linear infinite" width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="rgba(255,255,255,.2)" stroke-width="4"/>
                                <path d="M4 12a8 8 0 018-8" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
                            </svg>
                            Processing...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function preview(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(id);
                img.src = e.target.result;
                img.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Background Animation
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

    // Tilt Effect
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
    </script>

    <style>@keyframes spin{to{transform:rotate(360deg)}}</style>
</x-app-layout>
