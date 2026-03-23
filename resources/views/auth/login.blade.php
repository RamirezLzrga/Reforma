@extends('layouts.app')

@section('title', 'Iniciar Sesión · UAEMéx')

@section('content')
<!-- LOGIN -->
<div id="screen-login" style="display: grid; min-height: 100vh; height: auto; overflow-x: hidden;">
  <div class="lp-left" style="justify-content: center; text-align: center; align-items: center; position: relative;">
    <div class="wl-geo">
      <div class="wl-geo-circle"></div>
    </div>
    <div class="wl-grid"></div>
    <div class="lp-badge" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); padding: 12px 24px; border-radius: 16px; backdrop-filter: blur(8px); display: inline-flex; align-items: center; position: absolute; top: 48px; z-index: 2;">
      <div class="lp-badge-icon" style="background:none; border:none; padding:0; height:auto; width:auto; display: flex; align-items: center;">
        <img src="https://ri.uaemex.mx/bitstream/handle/20.500.11799/66757/positivo%20color%20vertical%202%20li%cc%81neas.png?sequence=1&isAllowed=y" alt="UAEMéx" style="height: 48px; width: auto;">
      </div>
      <div class="lp-badge-txt" style="font-family:'Outfit',sans-serif; font-weight:600; font-size:14px; line-height:1.1; letter-spacing:1px; color:white; margin-left:20px; text-transform: uppercase; text-align: left;">
        Universidad Autónoma<br>del Estado de México
      </div>
    </div>
    <div class="lp-content" style="position: relative; z-index: 2;">
      <div style="color:var(--c-gold); font-size:11px; font-weight:600; letter-spacing:3px; margin-bottom: 24px; text-transform: uppercase;">PLATAFORMA DE PARTICIPACIÓN UNIVERSITARIA</div>
      <h1 style="font-size:84px; margin-bottom:16px; line-height: 0.9; font-weight: 600;">Tu voz<em style="font-size:68px; opacity:0.6; display: block; margin-top: 8px; font-family:'Cormorant Garamond',serif; color: var(--c-gold);">importa</em></h1>
      <p style="font-size:17px; opacity:0.7; margin: 0 auto; max-width: 440px; line-height: 1.6;">Únase a la consulta ciudadana universitaria y contribuya a la renovación de la Ley de la UAEMéx.</p>
    </div>
  </div>

  <div class="lp-right" style="background: var(--c-surface); display: flex; align-items: center; justify-content: center; padding: 48px; position: relative;">
    <div class="lf-box" style="width: 100%; max-width: 380px;">
      <div style="color:var(--c-accent); font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom: 8px;">ACCESO AL SISTEMA</div>
      <div class="lf-title" style="margin-bottom:8px; font-family:'Cormorant Garamond',serif; font-size:42px; font-weight: 600; color: var(--c-text);">Iniciar sesión</div>
      <p style="font-size:14px; color:var(--c-text3); margin-bottom:32px;">Ingrese sus credenciales institucionales para participar en la consulta.</p>
      
      @if(session('status'))
          <div style="background: var(--c-danger-bg); color: var(--c-danger); padding: 12px; border-radius: var(--r-sm); margin-bottom: 20px; font-size: 13px; border: 1px solid rgba(192,54,42,.1);">
              {{ session('status') }}
          </div>
      @endif

      <form action="{{ route('login') }}" method="POST" id="loginForm">
        @csrf
        <div class="fg" style="margin-bottom:32px;">
          <label class="lf-label" style="font-size:12px; color:var(--c-text2); margin-bottom:12px;">Correo institucional</label>
          <input type="email" name="email" class="lf-input" placeholder="usuario@uaemex.mx" style="height:48px; border-radius:var(--r-md); border-color:var(--c-border2);" autocomplete="off" required>
        </div>

        <button type="submit" class="btn-microsoft" style="width:100%; height:52px; border-radius:var(--r-md); border:1.5px solid var(--c-accent); background:var(--c-surface); color:var(--c-text); font-weight:600; font-size:15px; display:flex; align-items:center; justify-content:center; gap:12px; transition:all var(--t); cursor:pointer; margin-bottom:16px;">
          <svg width="20" height="20" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="1" y="1" width="9" height="9" fill="#F25022"/>
            <rect x="11" y="1" width="9" height="9" fill="#7FBA00"/>
            <rect x="11" y="11" width="9" height="9" fill="#FFB900"/>
            <rect x="1" y="11" width="9" height="9" fill="#00A4EF"/>
          </svg>
          Iniciar sesión con Microsoft
        </button>
      </form>

      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
        <div style="flex: 1; height: 1px; background: var(--c-border);"></div>
        <span style="font-size: 11px; color: var(--c-text3); text-transform: uppercase; letter-spacing: 1px;">O</span>
        <div style="flex: 1; height: 1px; background: var(--c-border);"></div>
      </div>

      <a href="{{ route('admin.login') }}" style="width:100%; height:48px; border-radius:var(--r-md); border:1px solid var(--c-gold); background:transparent; color:var(--c-gold); font-weight:600; font-size:14px; display:flex; align-items:center; justify-content:center; gap:10px; text-decoration:none; transition:all 0.3s ease;">
        <span>🔐</span> Acceso Administrativo
      </a>

      <div style="margin-top:32px; text-align:center;">
        <a href="{{ route('bienvenida') }}" class="lf-back" style="justify-content:center; text-decoration:none;">
          <span>←</span> Volver al inicio
        </a>
      </div>

      <p class="lf-note">UAEMéx © 2026</p>
    </div>
  </div>
</div>
@endsection
