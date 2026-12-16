@php
    $bn = fn($n) => strtr((string) $n, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']);
    $first   = $product->variants->first();
    $price   = $first->sale_price    ?? $product->sale_price;
    $regular = $first->regular_price ?? $product->regular_price;
    $off     = $regular > $price ? round(($regular - $price) / $regular * 100) : 0;
    $uom     = $product->uom->name ?? '';
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $product->name }} | ঘরে বসে অর্ডার করুন</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--g:#15803D;--gd:#166534;--gl:#F0FDF4;--red:#DC2626;--text:#111827;--muted:#6B7280;--line:#E5E7EB;--bg:#F9FAFB;--white:#fff}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Hind Siliguri',system-ui,sans-serif;background:var(--white);color:var(--text);line-height:1.65;font-size:16px;-webkit-text-size-adjust:100%}
a{color:inherit;text-decoration:none}
img{max-width:100%}
.wrap{width:100%;max-width:1100px;margin:10px auto;padding:0 20px}
:focus-visible{outline:3px solid rgba(21,128,61,.45);outline-offset:2px}
.order{ background: #df4a00 !important;}
/* header */
.nav{background:var(--white);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:20}
.nav .wrap{display:flex;justify-content:space-between;align-items:center;height:62px;margin:0 auto}
.logo-area img{height:44px;width:auto;display:block}
.call{display:inline-flex;align-items:center;gap:6px;font-weight:600;font-size:15px;color:var(--g);border:1px solid var(--g);padding:7px 14px;border-radius:8px}

/* hero */
.hero{background:var(--bg);padding:28px 0 44px}
.hero .wrap{display:grid;gap:26px;align-items:center}
.pic{max-width:440px;width:100%;margin:0 auto}
.pic .main{background:var(--white);border:1px solid var(--line);border-radius:16px;aspect-ratio:1/1;display:grid;place-items:center;overflow:hidden}
.pic .main img{width:100%;height:100%;object-fit:contain}
.thumbs{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}
.thumbs img{width:64px;height:64px;object-fit:cover;border:2px solid var(--line);border-radius:10px;cursor:pointer;background:#fff}
.thumbs img.on{border-color:var(--g)}
.badge{display:inline-block;background:var(--gl);color:var(--gd);border:1px solid #BBF7D0;font-weight:600;font-size:14px;padding:3px 12px;border-radius:999px;margin-bottom:12px}
h1{font-size:clamp(26px,6vw,38px);line-height:1.25;font-weight:700;margin-bottom:10px}
.lead{color:var(--muted);font-size:clamp(16px,3.8vw,18px);margin-bottom:18px}
.price{display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap}
.price .now{font-size:34px;font-weight:700;color:var(--red)}
.price .old{font-size:19px;color:var(--muted);text-decoration:line-through}
.price .off{background:#FEE2E2;color:var(--red);font-weight:600;font-size:14px;padding:2px 10px;border-radius:6px}
.btn{display:flex;align-items:center;justify-content:center;width:100%;background:var(--g);color:#fff;font:600 17px 'Hind Siliguri',sans-serif;border:0;border-radius:10px;padding:14px 24px;cursor:pointer;transition:background .15s;box-shadow:0 1px 2px rgba(0,0,0,.08)}
.btn:hover{background:var(--gd)}
.btn:disabled{opacity:.6;cursor:not-allowed}
.hero .btn{display:inline-flex;width:auto;min-width:230px}
.perks{list-style:none;display:grid;gap:6px;margin-top:18px;color:var(--muted);font-size:15px}
.perks li::before{content:"✓";color:var(--g);font-weight:700;margin-right:8px}

/* sections */
section{padding:48px 0}
h2{font-size:clamp(23px,5.2vw,30px);line-height:1.3;text-align:center;margin-bottom:6px}
.sub{text-align:center;color:var(--muted);margin-bottom:28px}
.feats{display:grid;gap:14px}
.feat{border:1px solid var(--line);border-radius:14px;padding:20px;background:var(--white)}
.feat .ic{width:44px;height:44px;border-radius:10px;background:var(--gl);color:var(--g);display:grid;place-items:center;font-size:21px;margin-bottom:10px}
.feat h3{font-size:18px;margin-bottom:2px}
.feat p{color:var(--muted);font-size:15px}
.alt{background:var(--bg)}
.desc{max-width:800px;margin:0 auto;font-size:16px;overflow-wrap:break-word}
.desc img{height:auto}
.steps{list-style:none;display:grid;gap:12px;counter-reset:s}
.steps li{counter-increment:s;display:flex;gap:14px;align-items:center;background:var(--white);border:1px solid var(--line);border-radius:12px;padding:14px 16px}
.steps li::before{content:counter(s);flex:none;width:34px;height:34px;border-radius:50%;background:var(--g);color:#fff;display:grid;place-items:center;font-weight:600}

/* form */
.card{background:var(--white);border:1px solid var(--line);border-radius:16px;padding:24px 20px;max-width:560px;margin:0 auto;box-shadow:0 10px 30px rgba(17,24,39,.07)}
.card .sub{margin-bottom:20px}
.field{margin-bottom:16px}
label.l{display:block;font-weight:600;font-size:15px;margin-bottom:6px}
label em{color:var(--red);font-style:normal}
input[type=text],input[type=tel],input[type=number],textarea{width:100%;font:400 16px 'Hind Siliguri',sans-serif;color:var(--text);padding:12px 14px;border:1px solid #D1D5DB;border-radius:10px;background:var(--white);-webkit-appearance:none;appearance:none}
textarea{resize:vertical;min-height:90px}
input::placeholder,textarea::placeholder{color:#9CA3AF}
input:focus,textarea:focus{outline:0;border-color:var(--g);box-shadow:0 0 0 3px rgba(21,128,61,.18)}
.field.bad input,.field.bad textarea{border-color:var(--red)}
.msg{display:none;color:var(--red);font-size:14px;margin-top:5px}
.field.bad .msg{display:block}
.alert{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;border-radius:10px;padding:10px 14px;margin-bottom:16px;font-size:15px}

/* options (variant / delivery) */
.opts{display:flex;flex-wrap:wrap;gap:8px}
.opt{position:relative;display:inline-block}
.opt input{position:absolute;opacity:0;width:100%;height:100%;left:0;top:0;margin:0;cursor:pointer}
.opt span{display:inline-block;border:1.5px solid var(--line);border-radius:999px;padding:6px 16px;font-weight:600;cursor:pointer;background:#fff;transition:.15s}
.opt input:checked + span{border-color:var(--g);background:var(--g);color:#fff}
.opt input:focus-visible + span{outline:3px solid rgba(21,128,61,.45);outline-offset:2px}

.qty{display:inline-flex;align-items:center;border:1px solid #D1D5DB;border-radius:10px;overflow:hidden}
.qty button{width:42px;height:44px;border:0;background:var(--bg);font-size:20px;cursor:pointer}
.qty input{width:56px;text-align:center;border:0;border-radius:0;padding:10px 0}

.summary{background:var(--gl);border:1px solid #BBF7D0;border-radius:12px;padding:14px 16px;margin-bottom:16px;font-size:15px}
.summary div{display:flex;justify-content:space-between;padding:2px 0}
.summary .tot{font-weight:700;font-size:18px;border-top:1px dashed #86EFAC;margin-top:6px;padding-top:8px}
.cod{text-align:center;color:var(--muted);font-size:14px;margin-top:12px}

/* faq */
.faq{max-width:700px;margin:0 auto}
details{border:1px solid var(--line);border-radius:12px;padding:14px 16px;margin-bottom:10px;background:var(--white)}
summary{font-weight:600;cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:10px}
summary::-webkit-details-marker{display:none}
summary::after{content:"+";color:var(--g);font-size:22px;line-height:1}
details[open] summary::after{content:"−"}
details p{color:var(--muted);margin-top:8px;font-size:15px}

footer{background:#111827;color:#9CA3AF;text-align:center;padding:24px 20px 92px;font-size:14px}
.float{position:fixed;left:0;right:0;bottom:0;z-index:30;background:var(--white);border-top:1px solid var(--line);padding:10px 16px calc(10px + env(safe-area-inset-bottom))}
.float .btn{padding:12px}

@media(min-width:780px){
  .hero{padding:28px 0 36px}
  .hero .wrap{grid-template-columns:.9fr 1.1fr;gap:56px}
  .feats,.steps{grid-template-columns:repeat(3,1fr)}
  .steps li{flex-direction:column;text-align:center}
  .card{padding:34px}
  .float{display:none}
  footer{padding-bottom:24px}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body>

<header class="nav">
  <div class="wrap">
    <a href="{{ route('home') }}" class="logo-area">
      <img src="{{ asset(file_exists($settings->logo) ? $settings->logo : 'frontend/images/logo/logo.jpg') }}" alt="{{ $settings->app_name }}">
    </a>
    <a class="call" target="_blank" href="https://wa.me/8801577720969?text=Hello%20I%20want%20to%20contact%20you">📞 01577720969</a>
  </div>
</header>

<main>
<div class="hero">
  <div class="wrap">
    <div class="pic">
      <div class="main">
        <img id="mainImg" src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}">
      </div>
      @if($product->images->count())
      <div class="thumbs">
        <img class="on" src="{{ asset($product->thumbnail) }}" alt="" onclick="swapImg(this)">
        @foreach($product->images->take(4) as $img)
          <img src="{{ asset($img->image) }}" alt="" onclick="swapImg(this)">
        @endforeach
      </div>
      @endif
    </div>

    <div>
      <span class="badge">সীমিত সময়ের অফার</span>
      <h1>{{ $product->name }}</h1>
      <div class="lead">
        @if($product->short_description) {!! $product->short_description !!}
        @else ১০০% অরিজিনাল পণ্য। হাতে পেয়ে দেখে টাকা দিন। @endif
      </div>
      <div class="price">
        <span class="now" id="heroNow">৳ {{ $bn(number_format($price)) }}</span>
        <span class="old" id="heroOld" style="{{ $off ? '' : 'display:none' }}">৳ {{ $bn(number_format($regular)) }}</span>
        <span class="off" id="heroOff" style="{{ $off ? '' : 'display:none' }}">{{ $bn($off) }}% ছাড়</span>
      </div>
      <a href="#order" class="btn order">অর্ডার করুন</a>
      <ul class="perks">
        <li>সারা বাংলাদেশে ক্যাশ অন ডেলিভারি</li>
        <li>৭ দিনের মধ্যে রিটার্ন সুবিধা</li>
      </ul>
    </div>
  </div>
</div>

<section>
  <div class="wrap">
    <h2>কেন আমাদের থেকে কিনবেন?</h2>
    <p class="sub">হাজারো গ্রাহকের আস্থার কারণ</p>
    <div class="feats">
      <div class="feat"><div class="ic">★</div><h3>প্রিমিয়াম কোয়ালিটি</h3><p>পাঠানোর আগে প্রতিটি পণ্য যাচাই করা হয়।</p></div>
      <div class="feat"><div class="ic">৳</div><h3>সাশ্রয়ী দাম</h3><p>সরাসরি আপনার কাছে, তাই দাম কম।</p></div>
      <div class="feat"><div class="ic">☎</div><h3>দ্রুত সাপোর্ট</h3><p>যেকোনো প্রশ্নে ফোন করুন, আমরা সাহায্য করব।</p></div>
    </div>
  </div>
</section>

@if(trim(strip_tags($product->description)) !== '')
<section class="alt">
  <div class="wrap">
    <h2>পণ্যের বিবরণ</h2>
    <p class="sub">{{ $product->name }}</p>
    <div class="desc">{!! $product->description !!}</div>
  </div>
</section>
@endif

<section>
  <div class="wrap">
    <h2>অর্ডার করবেন যেভাবে</h2>
    <p class="sub">মাত্র ৩টি ধাপ</p>
    <ol class="steps">
      <li>নিচের ফর্মে নাম, মোবাইল ও ঠিকানা দিন</li>
      <li>আমরা ফোন করে অর্ডার কনফার্ম করব</li>
      <li>পণ্য হাতে পেয়ে টাকা পরিশোধ করুন</li>
    </ol>
  </div>
</section>

<section id="order" class="alt">
  <div class="wrap">
    <div class="card">
      <h2>অর্ডার ফর্ম</h2>
      <p class="sub">তথ্য দিন, আমরা ফোনে কনফার্ম করব</p>

      @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
      @endif

      <form id="orderForm" method="POST" action="{{ route('landing.order', $product->id) }}" novalidate>
        @csrf

        @if($product->variants->count())
        @php $selectedVariant = (int) old('variant_id', $first->id); @endphp
        <div class="field">
          <label class="l">সাইজ / ভ্যারিয়েন্ট <em>*</em></label>
          <div class="opts">
            @foreach($product->variants as $v)
              <label class="opt" for="variant_{{ $v->id }}">
                <input type="radio" id="variant_{{ $v->id }}" name="variant_id" value="{{ $v->id }}"
                       data-price="{{ $v->sale_price }}" data-regular="{{ $v->regular_price }}"
                       {{ $selectedVariant == $v->id ? 'checked' : '' }}>
                <span>{{ $v->variant }} {{ $uom }}</span>
              </label>
            @endforeach
          </div>
        </div>
        @else
          <input type="hidden" id="noVariant" data-price="{{ $product->sale_price }}" data-regular="{{ $product->regular_price }}">
        @endif

        <div class="field">
          <label class="l">পরিমাণ</label>
          <div class="qty">
            <button type="button" id="minus" aria-label="কমান">−</button>
            <input type="number" name="qty" id="qty" value="{{ old('qty', 1) }}" min="1" max="20" inputmode="numeric">
            <button type="button" id="plus" aria-label="বাড়ান">+</button>
          </div>
        </div>

        <div class="field {{ $errors->has('name') ? 'bad' : '' }}">
          <label class="l" for="name">নাম <em>*</em></label>
          <input id="name" name="name" type="text" placeholder="আপনার নাম" maxlength="100" autocomplete="name" value="{{ old('name') }}" required>
          <p class="msg">{{ $errors->first('name') ?: 'অনুগ্রহ করে আপনার নাম দিন।' }}</p>
        </div>

        <div class="field {{ $errors->has('phone') ? 'bad' : '' }}">
          <label class="l" for="phone">মোবাইল নম্বর <em>*</em></label>
          <input id="phone" name="phone" type="tel" inputmode="numeric" placeholder="01XXXXXXXXX" maxlength="11" autocomplete="tel" value="{{ old('phone') }}" required>
          <p class="msg">{{ $errors->first('phone') ?: 'সঠিক ১১ সংখ্যার মোবাইল নম্বর দিন (যেমন 017XXXXXXXX)।' }}</p>
        </div>

        <div class="field {{ $errors->has('address') ? 'bad' : '' }}">
          <label class="l" for="address">ঠিকানা <em>*</em></label>
          <textarea id="address" name="address" placeholder="বাসা/রোড নং, এলাকা, থানা, জেলা" autocomplete="street-address" required>{{ old('address') }}</textarea>
          <p class="msg">{{ $errors->first('address') ?: 'পুরো ঠিকানা লিখুন।' }}</p>
        </div>

        <div class="field">
          <label class="l">ডেলিভারি এলাকা</label>
          <div class="opts">
            <label class="opt"><input type="radio" name="delivery_area" value="inside" data-charge="60" {{ old('delivery_area', 'inside') === 'inside' ? 'checked' : '' }}><span>ঢাকার ভেতরে (৳৬০)</span></label>
            <label class="opt"><input type="radio" name="delivery_area" value="outside" data-charge="120" {{ old('delivery_area') === 'outside' ? 'checked' : '' }}><span>ঢাকার বাইরে (৳১২০)</span></label>
          </div>
        </div>

        <div class="field">
          <label class="l" for="note">নোট (ঐচ্ছিক)</label>
          <textarea id="note" name="note" placeholder="কালার, সাইজ বা অন্য কোনো কথা থাকলে লিখুন">{{ old('note') }}</textarea>
        </div>

        <div class="summary">
          <div><span>পণ্যের দাম</span><span id="sSub">৳ ০</span></div>
          <div><span>ডেলিভারি চার্জ</span><span id="sDel">৳ ০</span></div>
          <div class="tot"><span>সর্বমোট</span><span id="sTot">৳ ০</span></div>
        </div>

        <button type="submit" class="btn" id="submitBtn">অর্ডার কনফার্ম করুন</button>
        <p class="cod">পণ্য হাতে পেয়ে টাকা দিন। কোনো অগ্রিম পেমেন্ট নেই।</p>
      </form>
    </div>
  </div>
</section>

<section>
  <div class="wrap">
    <h2>সাধারণ প্রশ্ন</h2>
    <p class="sub">অর্ডারের আগে যা জানতে চান</p>
    <div class="faq">
      <details><summary>ডেলিভারি কতদিনে পাব?</summary><p>ঢাকার ভেতরে ১-২ দিন, ঢাকার বাইরে ২-৪ দিনের মধ্যে।</p></details>
      <details><summary>ডেলিভারি চার্জ কত?</summary><p>ঢাকায় ৳৬০, ঢাকার বাইরে ৳১২০।</p></details>
      <details><summary>পণ্য পছন্দ না হলে কী করব?</summary><p>৭ দিনের মধ্যে আমাদের জানালে রিটার্ন বা এক্সচেঞ্জ করা যাবে।</p></details>
    </div>
  </div>
</section>
</main>

<footer>© {{ date('Y') }} {{ $settings->app_name ?? 'আমাদের শপ' }}। সর্বস্বত্ব সংরক্ষিত।</footer>
<div class="float"><a href="#order" class="btn order">অর্ডার করুন</a></div>

<script>
function swapImg(el){
  document.getElementById('mainImg').src = el.src;
  document.querySelectorAll('.thumbs img').forEach(function(i){ i.classList.remove('on'); });
  el.classList.add('on');
}

(function(){
  var form = document.getElementById('orderForm');
  var qty  = document.getElementById('qty');
  var bnMap = '০১২৩৪৫৬৭৮৯';
  function bn(n){ return String(Math.round(n)).replace(/\d/g, function(d){ return bnMap[d]; }); }
  function money(n){ return '৳ ' + bn(n).replace(/\B(?=(?:[০-৯]{3})+(?![০-৯]))/g, ','); }

  function current(){
    var v = form.querySelector('input[name=variant_id]:checked');
    var src = v || document.getElementById('noVariant') || form.querySelector('input[name=variant_id]');
    return {
      price:   parseFloat(src.dataset.price) || 0,
      regular: parseFloat(src.dataset.regular) || 0
    };
  }

  function update(){
    var c = current();
    var q = Math.max(1, Math.min(parseInt(qty.value) || 1, 20));
    qty.value = q;

    var del = parseFloat(form.querySelector('input[name=delivery_area]:checked').dataset.charge);
    var sub = c.price * q;

    document.getElementById('sSub').textContent = money(sub);
    document.getElementById('sDel').textContent = money(del);
    document.getElementById('sTot').textContent = money(sub + del);

    // hero price sync
    document.getElementById('heroNow').textContent = money(c.price);
    var hasOff = c.regular > c.price;
    document.getElementById('heroOld').style.display = hasOff ? '' : 'none';
    document.getElementById('heroOff').style.display = hasOff ? '' : 'none';
    if (hasOff){
      document.getElementById('heroOld').textContent = money(c.regular);
      document.getElementById('heroOff').textContent = bn((c.regular - c.price) / c.regular * 100) + '% ছাড়';
    }
  }

  form.addEventListener('change', update);
  qty.addEventListener('input', update);
  document.getElementById('plus').onclick  = function(){ qty.value = (parseInt(qty.value) || 1) + 1; update(); };
  document.getElementById('minus').onclick = function(){ qty.value = (parseInt(qty.value) || 1) - 1; update(); };

  var phone = document.getElementById('phone');
  phone.addEventListener('input', function(){ phone.value = phone.value.replace(/\D/g, ''); });

  function setBad(el, bad){ el.closest('.field').classList.toggle('bad', bad); }

  form.addEventListener('submit', function(e){
    var f = form.elements, ok = true, first = null;
    [
      [f.name,    f.name.value.trim().length > 0],
      [f.phone,   /^01[3-9]\d{8}$/.test(f.phone.value)],
      [f.address, f.address.value.trim().length >= 8]
    ].forEach(function(c){
      setBad(c[0], !c[1]);
      if (!c[1]){ ok = false; if (!first) first = c[0]; }
    });
    if (!ok){ e.preventDefault(); first.focus(); return; }

    var btn = document.getElementById('submitBtn');   // double submit rodh
    btn.disabled = true;
    btn.textContent = 'অপেক্ষা করুন...';
  });

  form.addEventListener('input', function(e){
    if (e.target.closest('.field.bad')) setBad(e.target, false);
  });

  // kono variant checked na thakle prothom ta auto select
  var firstVariant = form.querySelector('input[name=variant_id]');
  if (firstVariant && !form.querySelector('input[name=variant_id]:checked')) {
    firstVariant.checked = true;
  }
  update();
})();
</script>
</body>
</html>