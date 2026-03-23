@extends('layouts.admin')

@section('title', 'Acceso Admin · Reforma Ley UAEMéx')

@section('content')
<div id="screen-login">

  <!-- Decorative left -->
  <div class="al-deco">
    <div class="al-deco-geo"></div>
    <div class="al-grid"></div>

    <div class="al-brand">
      <div class="al-brand-ico">🛡️</div>
      <div class="al-brand-name">
        <small>UAEMéx — Admin</small>
        Reforma a la Ley
      </div>
    </div>

    <div class="al-content">
      <div class="al-tag">Acceso restringido</div>
      <h1>Panel de<br>Control<br><em>Admin</em></h1>
      <p>Gestión centralizada de aportaciones, estadísticas, reportes y configuración del sistema de consulta pública.</p>
    </div>

    <div class="al-stats">
      <div><div class="al-stat-n">{{ \App\Models\Aportacion::count() }}</div><div class="al-stat-l">Aportaciones</div></div>
      <div><div class="al-stat-n">{{ \App\Models\User::where('role', '!=', 'admin')->count() }}</div><div class="al-stat-l">Usuarios</div></div>
      <div><div class="al-stat-n">8</div><div class="al-stat-l">Ejes activos</div></div>
    </div>
  </div>

  <!-- Form right -->
  <div class="al-form-side">
    <button class="al-theme-btn" onclick="toggleTheme()"><span id="ti-login">🌙</span></button>

    <div class="al-form">
      <div class="shield-wrap">🛡️</div>
      <div class="al-eyebrow">Panel de administración</div>
      <div class="al-title">Iniciar sesión</div>
      <p class="al-sub">Credenciales exclusivas para administradores UAEMéx</p>

      @if(session('status'))
        <div class="alert-box" style="background: var(--rose-soft); border-color: var(--rose); color: var(--rose);">
          <span style="font-size:16px;flex-shrink:0">⚠️</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert-box" style="background: var(--rose-soft); border-color: var(--rose); color: var(--rose);">
          <span style="font-size:16px;flex-shrink:0">⚠️</span>
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf
        <label class="field-lbl">Correo institucional</label>
        <input type="email" name="email" class="field-inp" placeholder="admin@uaemex.mx" required value="{{ old('email') }}">

        <div id="password-field" style="margin-top: 16px;">
          <label class="field-lbl">Contraseña (opcional para Office 365)</label>
          <input type="password" name="password" class="field-inp" placeholder="••••••••">
          <p style="font-size: 10px; color: var(--tx3); margin-top: 4px;">* Deje la contraseña vacía para iniciar sesión con Office 365</p>
        </div>

        <button type="submit" class="btn-login-admin" style="margin-top: 24px;">
          🔐 &nbsp;Ingresar al panel
        </button>
      </form>
      
      <p class="login-note">Sesión auditada · UAEMéx — Dirección de Tecnologías de la Información</p>
      
      <div style="margin-top: 24px; text-align: center;">
        <a href="{{ route('home') }}" style="font-size: 12px; color: var(--tx3); text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px;">
          <span>←</span> Volver al inicio
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
