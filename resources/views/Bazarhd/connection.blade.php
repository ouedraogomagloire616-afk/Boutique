<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("Connexion/Inscription")</title>
  <style>
    :root {
  --bg:#0c0c0f; --surface:#16161d; --surface2:#1e1e28; --border:#2a2a38;
  --accent:#ff6b35; --accent2:#ffd60a; --green:#22c55e; --red:#ef4444;
  --blue:#3b82f6; --purple:#a78bfa; --text:#f0f0f5; --muted:#6b6b80; --card:#1a1a24;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden;}

/* ── SCROLLBAR ── */
::-webkit-scrollbar{width:6px;} ::-webkit-scrollbar-track{background:var(--bg);}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px;}

/* ── NAV ── */
nav{position:sticky;top:0;z-index:100;display:flex;align-items:center;justify-content:space-between;
  padding:0 1.5rem;height:60px;background:rgba(12,12,15,.92);backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);}
.logo{font-family:'Syne',sans-serif;font-weight:800;font-size:1.3rem;color:var(--accent);}
.logo span{color:var(--accent2);}

/* ── AUTH ── */
#page-auth{display:flex;align-items:center;justify-content:center;min-height:calc(100vh - 60px);padding:2rem;}
.auth-box{background:var(--surface);border:1px solid var(--border);border-radius:20px;
  padding:2.5rem;width:100%;max-width:420px;animation:fadeUp .4s;}
.auth-box h2{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;margin-bottom:.4rem;}
.auth-box p{color:var(--muted);font-size:.88rem;margin-bottom:1.8rem;}
.auth-tabs{display:flex;gap:.25rem;background:var(--surface2);border-radius:10px;padding:3px;margin-bottom:1.5rem;}
.auth-tab{flex:1;padding:.5rem;border-radius:7px;border:none;background:transparent;color:var(--muted);
  font-family:'DM Sans',sans-serif;font-size:.85rem;font-weight:500;cursor:pointer;transition:all .2s;text-align:center;}
.auth-tab.active{background:var(--accent);color:#fff;}
.role-select{display:flex;gap:.6rem;margin-bottom:1.2rem;}
.role-opt{flex:1;padding:.8rem;border-radius:10px;border:1px solid var(--border);background:var(--surface2);
  cursor:pointer;text-align:center;transition:all .2s;}
.role-opt.selected{border-color:var(--accent);background:rgba(255,107,53,.1);}
.role-opt .r-icon{font-size:1.5rem;margin-bottom:.3rem;}
.role-opt .r-label{font-size:.8rem;font-weight:600;}

/* ── FORM ── */
.form-group{margin-bottom:.9rem;}
.form-group label{display:block;font-size:.78rem;color:var(--muted);margin-bottom:.35rem;font-weight:500;}
.form-group input,.form-group select,.form-group textarea{width:100%;background:var(--surface2);
  border:1px solid var(--border);border-radius:10px;padding:.6rem .9rem;
  color:var(--text);font-family:'DM Sans',sans-serif;font-size:.88rem;outline:none;transition:border-color .2s;}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:var(--accent);}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:.8rem;}

/* ── BUTTONS ── */
.btn{padding:.65rem 1.2rem;border-radius:10px;border:none;cursor:pointer;
  font-family:'DM Sans',sans-serif;font-weight:600;font-size:.88rem;transition:all .2s;}
.btn-primary{background:var(--accent);color:#fff;}
.btn-primary:hover{opacity:.85;}
.btn-secondary{background:transparent;border:1px solid var(--border);color:var(--muted);}
.btn-secondary:hover{border-color:var(--text);color:var(--text);}
.btn-block{width:100%;display:block;padding:.75rem;}

/* ── PAYMENT MODAL (mot de passe oublié) ── */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);
  backdrop-filter:blur(6px);z-index:200;align-items:center;justify-content:center;padding:1rem;}
.modal-overlay.open{display:flex;}
.modal{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:1.8rem;
  width:100%;max-width:440px;animation:fadeUp .3s;max-height:90vh;overflow-y:auto;}
.modal h3{font-family:'Syne',sans-serif;font-size:1.15rem;font-weight:800;margin-bottom:1.3rem;}
.modal-footer{display:flex;gap:.6rem;margin-top:1.3rem;}
.phone-input{display:flex;gap:.4rem;}
.phone-prefix{background:var(--surface2);border:1px solid var(--border);border-radius:10px;
  padding:.6rem .8rem;color:var(--muted);font-size:.88rem;white-space:nowrap;display:flex;align-items:center;}

/* ── TOAST ── */
#toast{position:fixed;bottom:2rem;left:50%;transform:translateX(-50%) translateY(10px);
  background:var(--surface);border:1px solid var(--green);color:var(--text);
  padding:.75rem 1.3rem;border-radius:12px;font-size:.85rem;font-weight:500;
  opacity:0;transition:all .3s;pointer-events:none;z-index:999;white-space:nowrap;}
#toast.show{transform:translateX(-50%) translateY(0);opacity:1;}

@keyframes fadeUp{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}

@media(max-width:600px){
  nav{padding:0 .8rem;}
  #page-auth{padding:1rem;}
}

  </style>
</head>
<body>
    <!-- ══════ NAV ══════ -->
<nav>
  <div class="logo">Angel<span>Store</span></div>
</nav>

<!-- ══════ AUTH ══════ -->
<div id="page-auth">
  <div class="auth-box">
    <h2>Bienvenue 👋</h2>
    <p>Connectez-vous ou créez un compte pour continuer.</p>
    <div class="auth-tabs">
      <button class="auth-tab active" onclick="switchAuth('login')">Connexion</button>
      <button class="auth-tab" onclick="switchAuth('register')">Inscription</button>
    </div>
    <div id="authForm"></div>
  </div>
</div>
<!-- ══════ MODAL (mot de passe oublié) ══════ -->
<div class="modal-overlay" id="modal" onclick="closeModalOutside(event)">
  <div class="modal" id="modalContent"></div>
</div>
<!-- TOAST -->
<div id="toast"></div>

<script>
// ═══════════════════════════════════════════════
// HELPERS
// ═══════════════════════════════════════════════
function showToast(msg, color='var(--green)'){
  const t = document.getElementById('toast');
  t.textContent = msg; t.style.borderColor = color;
  t.classList.add('show'); setTimeout(()=>t.classList.remove('show'), 2600);
}

function closeModal(){ document.getElementById('modal').classList.remove('open'); }
function closeModalOutside(e){ if(e.target===document.getElementById('modal')) closeModal(); }

function openModal(type){
  const mc = document.getElementById('modalContent');
  if(type === 'forgotPwd') renderForgotModal(mc);
  document.getElementById('modal').classList.add('open');
}

// ═══════════════════════════════════════════════
// AUTH
// ═══════════════════════════════════════════════
let authMode = 'login', authRole = 'buyer';

function switchAuth(mode){
  authMode = mode;
  document.querySelectorAll('.auth-tab').forEach((t,i) =>
    t.classList.toggle('active', ['login','register'][i] === mode));
  renderAuthForm();
}

function renderAuthForm(){
  const f = document.getElementById('authForm');
  if(authMode === 'login'){
    f.innerHTML = `
      <div class="form-group"><label>Email</label><input type="email" id="aEmail" placeholder="email@exemple.com" ></div>
      <div class="form-group"><label>Mot de passe</label><input type="password" id="aPwd" placeholder="********" ></div>
      <div style="display:flex;justify-content:flex-end;margin-bottom:1rem">
        <span style="font-size:.78rem;color:var(--accent);cursor:pointer" onclick="openModal('forgotPwd')">Mot de passe oublié ?</span>
      </div>
      <button class="btn btn-primary btn-block" onclick="doLogin()"> Se connecter</button>
      <p style="text-align:center;font-size:.8rem;color:var(--muted);margin-top:.9rem">
        Pas encore de compte ? <span style="color:var(--accent);cursor:pointer" onclick="switchAuth('register')">S'inscrire</span>
      </p>`;
  } else {
    f.innerHTML = `
      <p style="font-size:.8rem;color:var(--muted);margin-bottom:.7rem">Vous êtes :</p>
      <div class="role-select">
        <div class="role-opt ${authRole==='buyer'?'selected':''}" onclick="selectRole('buyer',this)">
          <div class="r-icon">🛍</div><div class="r-label">Acheteur</div>
        </div>
        <div class="role-opt ${authRole==='seller'?'selected':''}" onclick="selectRole('seller',this)">
          <div class="r-icon">🏪</div><div class="r-label">Vendeur</div>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Prénom</label><input type="text" id="aFirst" placeholder="Prénom"></div>
        <div class="form-group"><label>Nom</label><input type="text" id="aLast" placeholder="Nom"></div>
      </div>
      <div class="form-group"><label>Email</label><input type="email" id="aEmail" placeholder="email@exemple.com"></div>
      <div class="form-group"><label>Téléphone</label>
        <div class="phone-input">
          <div class="phone-prefix">BF +226</div>
          <input type="tel" id="aPhone" placeholder="00 00 00 00" style="flex:1">
        </div>
      </div>
      <div class="form-group"><label>Mot de passe</label><input type="password" id="aPwd" placeholder="Min. 8 caractères"></div>
      ${authRole==='seller'?`<div class="form-group"><label>Nom de la boutique</label><input type="text" id="aShop" placeholder="Ex: NomShop"></div>`:''}
      <button class="btn btn-primary btn-block" onclick="doRegister()">Créer mon compte</button>`;
  }
}

function selectRole(role, el){
  authRole = role;
  document.querySelectorAll('.role-opt').forEach(x => x.classList.remove('selected'));
  el.classList.add('selected');
  renderAuthForm();
}

function doLogin(){
  const email = document.getElementById('aEmail').value;
  const pwd   = document.getElementById('aPwd').value;
  if(!email || !pwd){ showToast('⚠ Remplissez tous les champs','var(--red)'); return; }
  showToast('✓ Connexion réussie ! Bienvenue 👋');
  // Redirection vers l'application principale après connexion
  setTimeout(() => { location.href = 'application'; }, 1000);
}

function doRegister(){
  const first = document.getElementById('aFirst')?.value || '';
  const last  = document.getElementById('aLast')?.value  || '';
  const email = document.getElementById('aEmail')?.value || '';
  if(!first || !last || !email){ showToast('⚠ Remplissez tous les champs','var(--red)'); return; }
  showToast('✓ Compte créé ! Bienvenue '+first+' 🎉');
  setTimeout(() => { location.href = 'application'; }, 1000);
}

// ═══════════════════════════════════════════════
// MOT DE PASSE OUBLIÉ
// ═══════════════════════════════════════════════
function renderForgotModal(mc){
  mc.innerHTML = `
    <h3>🔑 Mot de passe oublié</h3>
    <p style="color:var(--muted);font-size:.83rem;margin-bottom:1.2rem">Entrez votre email, nous vous enverrons un lien de réinitialisation.</p>
    <div class="form-group"><label>Email</label><input type="email" id="fEmail" placeholder="email@exemple.com"></div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Annuler</button>
      <button class="btn btn-primary" style="flex:1" onclick="sendReset()">Envoyer</button>
    </div>`;
}

function sendReset(){ closeModal(); showToast('📧 Lien envoyé sur votre email !'); }

// ── Init ──
renderAuthForm();
</script>
</body>
@yield("content")
</html>