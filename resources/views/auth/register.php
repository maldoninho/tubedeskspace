<?php /** @var TubeDeskSpace\Infrastructure\Security\CsrfToken $csrf */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Criar conta — Tube Deskspace</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
    <style>
    :root{
        --bg:#0a0b0f; --surface:#14161f; --surface-2:#1a1d28;
        --border:#2a2d38; --border-hover:#3a3d48;
        --text:#e8eaed; --text-muted:#9ca0a8; --text-faint:#5f6370;
        --primary:#7c5cff; --primary-2:#5b8def;
        --error:#ff6b7a; --success:#4ade80;
        --radius-md:10px;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    html{-webkit-font-smoothing:antialiased}
    body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text);min-height:100dvh;overflow-x:hidden}

    .auth-shell{display:grid;grid-template-columns:1fr;min-height:100dvh}
    @media(min-width:1024px){.auth-shell{grid-template-columns:1fr 1fr}}

    .auth-brand{display:none;position:relative;padding:56px 64px;background:linear-gradient(160deg,#0f1117 0%,#13111e 50%,#0f1117 100%);overflow:hidden}
    @media(min-width:1024px){.auth-brand{display:flex;flex-direction:column;justify-content:space-between}}
    .auth-brand::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(124,92,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(124,92,255,.06) 1px,transparent 1px);background-size:40px 40px;pointer-events:none}
    .auth-brand::after{content:'';position:absolute;width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(124,92,255,.12) 0%,transparent 70%);top:50%;left:50%;transform:translate(-50%,-50%);pointer-events:none}

    .brand-header{position:relative;z-index:2;display:flex;align-items:center;gap:12px}
    .brand-logo{width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#7c5cff,#5b8def);display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(124,92,255,.4);flex-shrink:0}
    .brand-logo svg{width:22px;height:22px;color:#fff}
    .brand-name{font-size:17px;font-weight:700;letter-spacing:-.01em;color:var(--text)}

    .brand-body{position:relative;z-index:2;flex:1;display:flex;flex-direction:column;justify-content:center;padding:48px 0}
    .brand-badge{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;background:rgba(124,92,255,.1);border:1px solid rgba(124,92,255,.25);border-radius:99px;font-size:12px;font-weight:500;color:#b8a8ff;width:fit-content;margin-bottom:28px}
    .brand-badge-dot{width:6px;height:6px;border-radius:50%;background:#7c5cff;animation:pulse 2s ease-in-out infinite}
    @keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}
    .brand-title{font-size:clamp(2rem,3.5vw,2.8rem);font-weight:800;line-height:1.1;letter-spacing:-.03em;margin-bottom:16px;background:linear-gradient(170deg,#fff 40%,#8880a8 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .brand-desc{font-size:16px;color:var(--text-muted);line-height:1.6;max-width:380px}
    .brand-footer{position:relative;z-index:2;font-size:12px;color:var(--text-faint);display:flex;align-items:center;justify-content:space-between;padding-top:24px;border-top:1px solid rgba(255,255,255,.05)}

    .auth-form-side{display:flex;align-items:center;justify-content:center;padding:40px 24px;background:var(--bg)}
    @media(min-width:1024px){.auth-form-side{padding:56px 48px}}
    .auth-form-wrap{width:100%;max-width:392px}

    .mobile-logo{display:flex;align-items:center;gap:10px;margin-bottom:36px;justify-content:center}
    .mobile-logo .brand-logo{width:34px;height:34px;border-radius:8px}
    .mobile-logo .brand-logo svg{width:18px;height:18px}
    .mobile-logo .brand-name{font-size:15px}
    @media(min-width:1024px){.mobile-logo{display:none}}

    .form-head{margin-bottom:28px}
    .form-title{font-size:26px;font-weight:700;letter-spacing:-.02em;margin-bottom:6px;color:var(--text)}
    .form-subtitle{font-size:14px;color:var(--text-muted);line-height:1.5}

    .alert{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border-radius:10px;font-size:13px;margin-bottom:20px}
    .alert-error{background:rgba(255,107,122,.08);border:1px solid rgba(255,107,122,.25);color:#ffb3bc}
    .alert-success{background:rgba(74,222,128,.08);border:1px solid rgba(74,222,128,.25);color:#a7f3c5}
    .alert svg{flex-shrink:0;width:15px;height:15px;margin-top:1px}

    /* ═══════════════════════════════════════════════════════════════
       CAMPOS — SOLUÇÃO DEFINITIVA DO ÍCONE ENCAVALADO
       Usa display:grid no wrapper para ancorar ícone em coluna fixa,
       impossível do texto sobrepor o ícone.
       ═══════════════════════════════════════════════════════════════ */
    .field{margin-bottom:16px}
    .field-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px}
    .field-label{font-size:13px;font-weight:500;color:var(--text);display:block}
    .field-link{font-size:12px;color:var(--primary-2);text-decoration:none;font-weight:500}
    .field-link:hover{color:#85a5f2;text-decoration:underline}

    /* Wrapper com posição relativa simples */
    .input-wrap{
        position:relative !important;
        width:100% !important;
        display:block !important;
    }

    /* Input com padding-left forte em pixel exato */
    .auth-form-wrap .input-wrap input.input{
        display:block !important;
        width:100% !important;
        height:46px !important;
        padding:0 16px 0 44px !important;
        background:var(--surface) !important;
        border:1px solid var(--border) !important;
        border-radius:var(--radius-md) !important;
        color:var(--text) !important;
        font-size:14px !important;
        font-family:inherit !important;
        line-height:46px !important;
        box-sizing:border-box !important;
        outline:none !important;
        transition:border-color .2s,background .2s,box-shadow .2s !important;
    }
    .auth-form-wrap .input-wrap input.input::placeholder{color:var(--text-faint) !important;opacity:1 !important}
    .auth-form-wrap .input-wrap input.input:hover{border-color:var(--border-hover) !important}
    .auth-form-wrap .input-wrap input.input:focus{
        background:var(--surface-2) !important;
        border-color:var(--primary) !important;
        box-shadow:0 0 0 3px rgba(124,92,255,.15) !important;
    }

    /* Campo com botão à direita (senha) */
    .auth-form-wrap .input-wrap.has-suffix input.input{
        padding-right:46px !important;
    }

    /* Ícone — ancorado via position absolute no centro vertical exato */
    .auth-form-wrap .input-wrap .input-icon{
        position:absolute !important;
        left:14px !important;
        top:50% !important;
        transform:translateY(-50%) !important;
        width:16px !important;
        height:16px !important;
        color:var(--text-faint) !important;
        pointer-events:none !important;
        z-index:2 !important;
        display:block !important;
    }
    .auth-form-wrap .input-wrap:focus-within .input-icon{color:var(--primary) !important}

    /* Botão toggle senha */
    .auth-form-wrap .input-wrap .input-suffix{
        position:absolute !important;
        right:6px !important;
        top:50% !important;
        transform:translateY(-50%) !important;
        width:34px !important;
        height:34px !important;
        background:transparent !important;
        border:none !important;
        border-radius:8px !important;
        color:var(--text-faint) !important;
        cursor:pointer !important;
        display:flex !important;
        align-items:center !important;
        justify-content:center !important;
        padding:0 !important;
        z-index:2 !important;
        transition:color .2s,background .2s !important;
    }
    .auth-form-wrap .input-wrap .input-suffix:hover{color:var(--text) !important;background:rgba(255,255,255,.05) !important}
    .auth-form-wrap .input-wrap .input-suffix svg{width:16px !important;height:16px !important;display:block !important}

    /* Força barra */
    .strength{display:flex;gap:4px;margin-top:8px}
    .s-bar{flex:1;height:3px;background:var(--border);border-radius:2px;transition:background .3s}
    .s-bar.w1{background:#ff6b7a}.s-bar.w2{background:#ffa94d}.s-bar.w3,.s-bar.w4{background:#4ade80}
    .s-label{font-size:11px;color:var(--text-faint);margin-top:6px;text-transform:uppercase;letter-spacing:.06em;font-weight:500}

    /* Checkbox */
    .checkbox-wrap{display:flex;align-items:center;gap:9px;cursor:pointer;margin-bottom:24px;user-select:none;position:relative}
    .checkbox-wrap input{position:absolute;opacity:0;pointer-events:none}
    .cb-box{width:17px;height:17px;border:1.5px solid var(--border);border-radius:5px;background:var(--surface);transition:all .18s;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .cb-box svg{width:10px;height:10px;color:#fff;opacity:0;transform:scale(.4);transition:all .15s}
    .checkbox-wrap input:checked ~ .cb-box{background:var(--primary);border-color:var(--primary)}
    .checkbox-wrap input:checked ~ .cb-box svg{opacity:1;transform:scale(1)}
    .cb-label{font-size:13px;color:var(--text-muted)}

    /* Submit */
    .btn-submit{width:100%;height:46px;background:linear-gradient(135deg,#7c5cff,#5b8def);color:#fff;border:none;border-radius:var(--radius-md);font-size:14px;font-weight:600;font-family:inherit;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:opacity .2s,transform .15s,box-shadow .2s;box-shadow:0 4px 20px rgba(124,92,255,.35);margin-bottom:24px}
    .btn-submit:hover{opacity:.92;transform:translateY(-1px)}
    .btn-submit svg{width:16px;height:16px}

    .form-footer{text-align:center;font-size:14px;color:var(--text-muted)}
    .form-footer a{color:var(--primary-2);font-weight:600;text-decoration:none}
    .form-footer a:hover{text-decoration:underline}
    .legal{margin-top:28px;text-align:center;font-size:11px;color:var(--text-faint);line-height:1.7}
    .legal a{color:var(--text-faint);text-decoration:underline}
</style>
</head>
<body>
<div class="auth-shell">

    <aside class="auth-brand">
        <div class="brand-header">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h11M4 17h7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="18.5" cy="16.5" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M17.2 16.5l1 1 2-2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <span class="brand-name">Tube Deskspace</span>
        </div>

        <div class="brand-body">
            <div class="brand-badge"><span class="brand-badge-dot"></span>Early access</div>
            <h1 class="brand-title">Organize sua produção de conteúdo.</h1>
            <p class="brand-desc">Crie sua conta e comece a usar a plataforma gratuitamente. Sem compromisso.</p>
        </div>

        <div class="brand-footer">
            <span>© 2026 Tube Deskspace</span>
            <span>v1.0</span>
        </div>
    </aside>

    <main class="auth-form-side">
        <div class="auth-form-wrap">

            <div class="mobile-logo">
                <div class="brand-logo">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 7h16M4 12h11M4 17h7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="18.5" cy="16.5" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M17.2 16.5l1 1 2-2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <span class="brand-name">Tube Deskspace</span>
            </div>

            <div class="form-head">
                <h2 class="form-title">Crie sua conta</h2>
                <p class="form-subtitle">Leva menos de 1 minuto. É gratuito.</p>
            </div>

            <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                <span><?= e($error) ?></span>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('/registrar') ?>">
                <?= $csrf->field() ?>

                <div class="field">
                    <label class="field-label" for="name">Nome</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <input class="input" type="text" id="name" name="name"
                               placeholder="Seu nome" required autocomplete="name"
                               value="<?= e($old['name'] ?? '') ?>">
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="email">E-mail</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M3 7l9 6 9-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        <input class="input" type="email" id="email" name="email"
                               placeholder="voce@email.com" required autocomplete="email"
                               value="<?= e($old['email'] ?? '') ?>">
                    </div>
                </div>

                <div class="field">
                    <label class="field-label" for="password">Senha</label>
                    <div class="input-wrap has-suffix">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none"><rect x="4" y="11" width="16" height="10" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 11V7a4 4 0 018 0v4" stroke="currentColor" stroke-width="1.8"/></svg>
                        <input class="input" type="password" id="password" name="password"
                               placeholder="Mínimo 8 caracteres" required autocomplete="new-password" data-pwd>
                        <button type="button" class="input-suffix" data-toggle aria-label="Mostrar senha">
                            <svg data-eye viewBox="0 0 24 24" fill="none"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/></svg>
                            <svg data-eye-off style="display:none" viewBox="0 0 24 24" fill="none"><path d="M2 2l20 20M6.7 6.7C3.5 8.7 2 12 2 12s3.5 7 10 7c1.8 0 3.4-.4 4.8-1.1M9.9 4.2C10.6 4.1 11.3 4 12 4c6.5 0 10 8 10 8s-1.1 2.1-2.9 4.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                    <div class="strength" id="strength-bars">
                        <span class="s-bar"></span><span class="s-bar"></span>
                        <span class="s-bar"></span><span class="s-bar"></span>
                    </div>
                    <div class="s-label" id="strength-label">Força da senha</div>
                </div>

                <div class="field" style="margin-bottom:24px">
                    <label class="field-label" for="pc">Confirmar senha</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none"><rect x="4" y="11" width="16" height="10" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 11V7a4 4 0 018 0v4" stroke="currentColor" stroke-width="1.8"/></svg>
                        <input class="input" type="password" id="pc"
                               name="password_confirmation" placeholder="Repita a senha"
                               required autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Criar conta
                    <svg viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>

            <div class="form-footer">Já tem conta? <a href="<?= url('/entrar') ?>">Entrar</a></div>
            <div class="legal">Ao criar a conta você concorda com os <a href="#">Termos</a> e <a href="#">Privacidade</a></div>
        </div>
    </main>
</div>

<script>
document.querySelectorAll('[data-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = btn.closest('.input-wrap').querySelector('input');
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        btn.querySelector('[data-eye]').style.display = isPass ? 'none' : '';
        btn.querySelector('[data-eye-off]').style.display = isPass ? '' : 'none';
    });
});

const pwd = document.querySelector('[data-pwd]');
const bars = document.querySelectorAll('#strength-bars .s-bar');
const lbl = document.getElementById('strength-label');
if (pwd) {
    pwd.addEventListener('input', () => {
        const v = pwd.value;
        let s = 0;
        if (v.length >= 8) s++;
        if (v.length >= 12) s++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
        if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) s++;
        bars.forEach((b, i) => b.className = 's-bar' + (i < s ? ' w' + s : ''));
        lbl.textContent = ['Força da senha','Fraca','Razoável','Boa','Forte'][s];
    });
}
</script>
</body>
</html>
