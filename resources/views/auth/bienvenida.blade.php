@extends('layouts.app')

@section('title', 'Bienvenida · Reforma Ley UAEMéx')

@section('content')
<!-- WELCOME -->
<div id="screen-welcome" style="display: flex; flex-direction: column; min-height: 100vh; height: auto; overflow-x: hidden;">
  <div class="wl-geo">
    <div class="wl-geo-circle"></div>
  </div>
  <div class="wl-grid"></div>

    <div class="wl-topbar" style="padding: 16px 48px;">
      <div class="wl-logo" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); padding: 4px 14px; border-radius: 12px; backdrop-filter: blur(8px);">
        <div class="wl-logo-icon" style="background:none; border:none; padding:0; height:auto; width:auto;">
          <img src="https://ri.uaemex.mx/bitstream/handle/20.500.11799/66757/positivo%20color%20vertical%202%20li%cc%81neas.png?sequence=1&isAllowed=y" alt="UAEMéx" style="height: 36px; width: auto;">
        </div>
        <div class="wl-logo-name" style="font-family:'Outfit',sans-serif; font-weight:500; font-size:16px; letter-spacing:1px; color:white; margin-left:12px;">
          UAEMéx
        </div>
      </div>
    <div style="display:flex; align-items:center; gap:16px;">
      <div style="color:rgba(255,255,255,.4); font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; border:1px solid rgba(255,255,255,.15); padding:7px 18px; border-radius:30px; font-family:'Outfit',sans-serif;">CONSULTA PÚBLICA · 2026</div>
    </div>
  </div>

  <div class="wl-body" style="padding: 20px 48px;">
    <div class="wl-center">
      <div class="wl-kicker" style="color:var(--c-gold); font-size:11px; font-weight:600; letter-spacing:3px; margin-bottom: 16px;">PLATAFORMA DE PARTICIPACIÓN UNIVERSITARIA</div>
      <h1 style="margin-bottom:16px;">
        <span class="outline" style="font-size:90px; line-height:0.8; opacity:0.8;">Reforma</span>
        <span style="font-size:70px; display:block; margin:-8px 0;">a la</span>
        <em style="font-size:80px; color:var(--c-gold); font-family:'Cormorant Garamond',serif;">Ley</em>
      </h1>
      <div class="wl-sub-brand" style="font-size:18px; font-style:italic; opacity:0.5; margin-bottom:24px;">Universidad Autónoma del Estado de México</div>
      <p style="font-size:15px; line-height:1.5; opacity:0.7; max-width:540px; margin: 0 auto 24px;">Participa activamente en la renovación de la Ley universitaria. Tu voz como miembro de la comunidad UAEMéx construye el futuro institucional.</p>
      <a href="{{ route('login') }}" class="wl-cta" style="margin-top:10px; text-decoration:none;">
        Comenzar participación
        <div class="wl-cta-arrow">→</div>
      </a>
    </div>
  </div>

  <div class="wl-footer" style="justify-content: center; padding: 16px 48px;">
    <span class="wl-footer-txt">Universidad Autónoma del Estado de México · © 2026</span>
  </div>
</div>
@endsection
