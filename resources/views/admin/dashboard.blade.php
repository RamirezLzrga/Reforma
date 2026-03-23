@extends('layouts.admin')

@section('title', 'Panel Admin · Reforma Ley UAEMéx')

@section('content')
<div id="screen-app" style="display: block;">
<div class="app-grid">

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="tb-brand">
      <div class="tb-brand-ico">🛡️</div>
      <div class="tb-brand-name">
        <small>Panel Admin</small>
        Reforma · UAEMéx
      </div>
    </div>
    <div class="tb-mid">
      <div class="tb-search">
        <span class="tb-search-icon">🔍</span>
        <input type="text" id="search-global" placeholder="Buscar aportaciones, usuarios, ejes..." onkeyup="globalSearch(this.value)">
      </div>
      <div class="admin-pill">
        <div class="admin-pill-dot"></div>
        Administrador
      </div>
    </div>
    <div class="tb-right">
      <button class="tb-ico" onclick="toggleTheme()"><span id="ti-app">🌙</span></button>
      <button class="tb-ico" onclick="toast('Sin notificaciones nuevas')">
        🔔
        <div class="notif-dot"></div>
      </button>
      <div class="tb-user" onclick="toggleDD(event)">
        <div class="tb-av">{{ substr(Auth::user()->name, 0, 2) }}</div>
        <span class="tb-uname">{{ Auth::user()->name }}</span>
        <span class="tb-caret">▾</span>
        <div class="udd" id="userDD">
          <div class="udd-head">
            <div class="udd-name">{{ Auth::user()->name }}</div>
            <div class="udd-role">Dirección de Transparencia · UAEMéx</div>
          </div>
          <div class="udd-item" onclick="goV('config')">⚙️ &nbsp;Configuración</div>
          <div class="udd-item" onclick="toast('Exportando log de auditoría...')">📋 &nbsp;Log de auditoría</div>
          <div class="udd-item" onclick="toast('Perfil de administrador')">👤 &nbsp;Mi perfil</div>
          <form action="{{ route('admin.logout') }}" method="POST" id="logout-form">
            @csrf
            <div class="udd-item red" onclick="document.getElementById('logout-form').submit()">🚪 &nbsp;Cerrar sesión</div>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- SIDEBAR -->
  <nav class="sidebar">
    <div class="sb-sec">
      <div class="sb-lbl">Principal</div>
      <div class="sb-item on" id="sbi-dash" onclick="goV('dash')"><span class="sb-icon">📊</span>Dashboard</div>
      <div class="sb-item" id="sbi-stats" onclick="goV('stats')"><span class="sb-icon">📈</span>Estadísticas</div>
    </div>
    <div class="sb-sep"></div>
    <div class="sb-sec">
      <div class="sb-lbl">Gestión</div>
      <div class="sb-item" id="sbi-aport" onclick="goV('aport')"><span class="sb-icon">📝</span>Aportaciones<span class="sb-badge">{{ number_format($stats['total']) }}</span></div>
      <div class="sb-item" id="sbi-users" onclick="goV('users')"><span class="sb-icon">👥</span>Usuarios<span class="sb-badge">{{ number_format($stats['users']) }}</span></div>
      <div class="sb-item" id="sbi-temas" onclick="goV('temas')"><span class="sb-icon">📁</span>Ejes temáticos<span class="sb-badge">{{ count($stats['by_eje']) }}</span></div>
      <div class="sb-item" id="sbi-articulos" onclick="goV('articulos')"><span class="sb-icon">📄</span>Artículos</div>
    </div>
    <div class="sb-sep"></div>
    <div class="sb-sec">
      <div class="sb-lbl">Reportes</div>
      <div class="sb-item" id="sbi-reports" onclick="goV('reports')"><span class="sb-icon">📋</span>Generar reportes</div>
      <div class="sb-item" id="sbi-export" onclick="goV('export')"><span class="sb-icon">💾</span>Exportar datos</div>
    </div>
    <div class="sb-sep"></div>
    <div class="sb-sec">
      <div class="sb-lbl">Sistema</div>
      <div class="sb-item" id="sbi-config" onclick="goV('config')"><span class="sb-icon">⚙️</span>Configuración</div>
    </div>
  </nav>

  <!-- ════ MAIN ════ -->
  <main class="main">

    <!-- ─── DASHBOARD ─── -->
    <div class="view on" id="view-dash">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Panel Admin</span><span class="pg-crumb-sep">/</span><span>Dashboard</span></div>
          <div class="pg-title">Dashboard</div>
          <div class="pg-sub">Resumen ejecutivo del proceso de consulta pública · Actualizado hoy</div>
        </div>
        <div class="pg-actions">
          <button class="btn btn-ghost" onclick="location.reload()">↻ Actualizar</button>
          <button class="btn btn-navy" onclick="toast('Generando reporte PDF ejecutivo...')">📥 Reporte rápido</button>
        </div>
      </div>

      <div class="stats-row cols3">
        <div class="stat-card">
          <div class="stat-card-stripe stripe-navy"></div>
          <div class="stat-ico">📄</div>
          <div class="stat-val">{{ number_format($stats['total']) }}</div>
          <div class="stat-lbl">Total aportaciones</div>
          <div class="stat-trend trend-up">↑ +12% esta semana</div>
        </div>
        <div class="stat-card">
          <div class="stat-card-stripe stripe-teal"></div>
          <div class="stat-ico">👥</div>
          <div class="stat-val">{{ number_format($stats['users']) }}</div>
          <div class="stat-lbl">Usuarios registrados</div>
          <div class="stat-trend trend-up">↑ +8% este mes</div>
        </div>
        <div class="stat-card">
          <div class="stat-card-stripe stripe-gold"></div>
          <div class="stat-ico">📁</div>
          <div class="stat-val">{{ count($stats['by_eje'] ?? []) }}</div>
          <div class="stat-lbl">Ejes activos</div>
          <div class="stat-trend trend-neu">Sin cambios</div>
        </div>
      </div>

      <div class="chart-grid c2-1 mb16">
        <div class="chart-card">
          <div class="chart-head">
            <div><div class="chart-title">Aportaciones por semana</div><div class="chart-sub">Últimas 8 semanas · barras comparativas</div></div>
            <div class="chart-actions"><button class="btn btn-ghost btn-sm" onclick="toast('Descargando imagen...')">↓ PNG</button></div>
          </div>
          <div class="chart-wrap h280"><canvas id="cWeekly"></canvas></div>
        </div>
        <div class="chart-card">
          <div class="chart-head"><div><div class="chart-title">Por sector</div><div class="chart-sub">Distribución actual</div></div></div>
          <div class="chart-wrap h280"><canvas id="cSector"></canvas></div>
        </div>
      </div>

      <div class="chart-grid c1-1">
        <div class="chart-card">
          <div class="chart-head"><div><div class="chart-title">Por eje temático</div><div class="chart-sub">Participación relativa</div></div></div>
          <div class="chart-wrap h220"><canvas id="cTemas"></canvas></div>
        </div>
        <div class="chart-card">
          <div class="chart-head"><div><div class="chart-title">Tipo de solicitud</div><div class="chart-sub">Nueva · Modificación · Derogación</div></div></div>
          <div class="chart-wrap h220"><canvas id="cTipo"></canvas></div>
        </div>
      </div>
    </div>

    <!-- ─── ESTADÍSTICAS ─── -->
    <div class="view" id="view-stats">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Panel Admin</span><span class="pg-crumb-sep">/</span><span>Estadísticas</span></div>
          <div class="pg-title">Estadísticas detalladas</div>
          <div class="pg-sub">Análisis cuantitativo de la participación ciudadana universitaria</div>
        </div>
        <div class="pg-actions">
          <div style="display:flex;gap:5px">
            <button class="btn btn-ghost btn-sm">7d</button>
            <button class="btn btn-navy btn-sm">30d</button>
            <button class="btn btn-ghost btn-sm">90d</button>
            <button class="btn btn-ghost btn-sm">Todo</button>
          </div>
          <button class="btn btn-navy" onclick="toast('Exportando estadísticas...')">📥 Exportar</button>
        </div>
      </div>

      <div class="stats-row cols3">
        @php
            $sectorOrder = ['Administrativo' => '💼', 'Alumnado' => '🎓', 'Profesorado' => '📚'];
        @endphp
        @foreach($sectorOrder as $sector => $icon)
        @php $count = $stats['by_sector'][$sector] ?? 0; @endphp
        <div class="stat-card">
            <div class="stat-card-stripe stripe-{{ $sector == 'Alumnado' ? 'teal' : ($sector == 'Profesorado' ? 'navy' : 'gold') }}"></div>
            <div class="stat-ico">{{ $icon }}</div>
            <div class="stat-val">{{ number_format($count) }}</div>
            <div class="stat-lbl">{{ $sector }}</div>
            <div class="stat-trend trend-up" style="color: var(--teal)">{{ $stats['total'] > 0 ? round(($count / $stats['total']) * 100, 1) : 0 }}% del total</div>
        </div>
        @endforeach
      </div>

      <div class="chart-card">
        <div class="chart-head"><div><div class="chart-title">Participación acumulada</div><div class="chart-sub">Últimos 30 días</div></div></div>
        <div class="chart-wrap h300"><canvas id="cDaily"></canvas></div>
      </div>
    </div>

    <!-- ─── APORTACIONES ─── -->
    <div class="view" id="view-aport">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Gestión</span><span class="pg-crumb-sep">/</span><span>Aportaciones</span></div>
          <div class="pg-title">Todas las aportaciones</div>
          <div class="pg-sub">{{ $stats['total'] }} registros totales — con filtrado, búsqueda y exportación</div>
        </div>
        <div class="pg-actions">
          <button class="btn btn-ghost" onclick="toast('Exportando CSV...')">📥 CSV</button>
          <button class="btn btn-ghost" onclick="toast('Exportando Excel...')">📊 Excel</button>
          <button class="btn btn-navy" onclick="toast('Generando reporte PDF...')">📄 PDF</button>
        </div>
      </div>
      <div class="card">
        <div class="filter-bar">
          <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <div class="search-box"><span style="color:var(--tx3);font-size:12px">🔍</span><input type="text" id="search-ap" placeholder="Buscar por nombre, eje, tipo..." onkeyup="doSearch('ap')"></div>
            <div class="filter-selects">
              <select class="fsel" id="filter-ap-sector" onchange="doSearch('ap')"><option>Todos los sectores</option><option>Alumnado</option><option>Profesorado</option><option>Administrativo</option></select>
            </div>
          </div>
          <button class="btn btn-ghost btn-sm" onclick="clearSearch('ap')">↻ Limpiar</button>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead><tr><th>ID</th><th>Usuario</th><th>Sector</th><th>Tipo</th><th>Eje / Artículo</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody id="tbl-aport">
                @include('admin.partials.aportaciones_table')
            </tbody>
          </table>
        </div>
        <div style="padding: 15px 22px; border-top: 1px solid var(--bdr);" id="pagination-ap">
            {{ $all_aportaciones->links('vendor.pagination.admin') }}
        </div>
      </div>
    </div>

    <!-- ─── USUARIOS ─── -->
    <div class="view" id="view-users">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Gestión</span><span class="pg-crumb-sep">/</span><span>Usuarios</span></div>
          <div class="pg-title">Usuarios registrados</div>
          <div class="pg-sub">{{ $stats['users'] }} cuentas en el sistema</div>
        </div>
      </div>
      <div class="card">
        <div class="filter-bar">
          <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <div class="search-box"><span style="color:var(--tx3);font-size:12px">🔍</span><input type="text" id="search-us" placeholder="Buscar por nombre, correo, sector..." oninput="doSearch('us')"></div>
          </div>
          <button class="btn btn-ghost btn-sm" onclick="clearSearch('us')">↻ Limpiar</button>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead><tr><th>Nombre</th><th>Sector</th><th>Correo</th><th>Fecha Registro</th><th>Estado</th></tr></thead>
            <tbody id="tbl-users">
                @include('admin.partials.users_table')
            </tbody>
          </table>
        </div>
        <div style="padding: 15px 22px; border-top: 1px solid var(--bdr);" id="pagination-us">
            {{ $all_users->links('vendor.pagination.admin') }}
        </div>
      </div>
    </div>

    <!-- ─── EJES TEMÁTICOS ─── -->
    <div class="view" id="view-temas">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Gestión</span><span class="pg-crumb-sep">/</span><span>Ejes temáticos</span></div>
          <div class="pg-title">Ejes temáticos</div>
          <div class="pg-sub">Monitoreo y estadísticas por eje de participación</div>
        </div>
      </div>
      <div class="stats-row cols4">
        @foreach($stats['by_eje'] as $eje => $count)
         <div class="stat-card">
             <div class="stat-card-stripe stripe-{{ ['navy', 'teal', 'gold', 'rose', 'violet'][$loop->index % 5] }}"></div>
             <div class="stat-ico">🗂️</div>
             <div class="stat-val">{{ number_format($count['total'] ?? 0) }}</div>
             <div class="stat-lbl">{{ $eje }}</div>
             <div class="stat-trend trend-up">↑ {{ $count['top_sector'] ?? 'Activo' }}</div>
         </div>
         @endforeach
      </div>
      <div class="chart-card">
        <div class="chart-head"><div><div class="chart-title">Aportaciones por eje temático — comparativa horizontal</div><div class="chart-sub">Total de aportaciones recibidas por cada eje</div></div><button class="btn btn-ghost btn-sm" onclick="toast('Descargando gráfica...')">↓ PNG</button></div>
        <div class="chart-wrap h450"><canvas id="cTemasHoriz"></canvas></div>
      </div>
    </div>

    <!-- ─── ARTÍCULOS ─── -->
    <div class="view" id="view-articulos">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Gestión</span><span class="pg-crumb-sep">/</span><span>Artículos</span></div>
          <div class="pg-title">Artículos de la Ley</div>
          <div class="pg-sub">Aportaciones recibidas por artículo específico</div>
        </div>
      </div>
      <div class="chart-grid c1-1 mb16">
        <div class="chart-card">
          <div class="chart-head"><div><div class="chart-title">Top artículos más referenciados</div><div class="chart-sub">Por número de aportaciones</div></div></div>
          <div class="chart-wrap h220"><canvas id="cArts"></canvas></div>
        </div>
        <div class="chart-card">
          <div class="chart-head"><div><div class="chart-title">Tipo de solicitud por artículo</div><div class="chart-sub">Nueva · Modificación · Derogación</div></div></div>
          <div class="chart-wrap h220"><canvas id="cArts2"></canvas></div>
        </div>
      </div>

      <div class="card mb22">
        <div class="card-hd">
          <div class="card-tag"><div class="card-dot"></div><span class="card-lbl">Artículos con más aportaciones</span></div>
          <div style="display:flex;gap:5px">
            <button class="btn btn-ghost btn-sm on" id="btn-art-all" onclick="filterArtTable('all')">Todos</button>
            <button class="btn btn-ghost btn-sm" id="btn-art-nueva" onclick="filterArtTable('nueva')">Nuevas</button>
            <button class="btn btn-ghost btn-sm" id="btn-art-modificacion" onclick="filterArtTable('modificacion')">Modificaciones</button>
            <button class="btn btn-ghost btn-sm" id="btn-art-derogacion" onclick="filterArtTable('derogacion')">Derogaciones</button>
          </div>
        </div>
        <div class="tbl-wrap">
          <table id="tbl-articulos-stats">
            <thead>
              <tr>
                <th>Artículo</th>
                <th>Descripción resumida</th>
                <th style="text-align:center" class="col-nueva">Nuevas</th>
                <th style="text-align:center" class="col-modificacion">Modificaciones</th>
                <th style="text-align:center" class="col-derogacion">Derogaciones</th>
                <th style="text-align:center" class="col-total">Total</th>
                <th style="text-align:center">Ver</th>
              </tr>
            </thead>
            <tbody>
              @foreach($stats['by_articulo'] as $id => $data)
              <tr data-nuevas="{{ $data['nuevas'] }}" data-modificacions="{{ $data['modificaciones'] }}" data-derogacions="{{ $data['derogaciones'] }}" data-total="{{ $data['total'] }}">
                <td class="td-bold">{{ $data['label'] }}</td>
                <td style="color:var(--tx3)">{{ $data['desc'] }}</td>
                <td style="text-align:center" class="col-nueva">{{ number_format($data['nuevas']) }}</td>
                <td style="text-align:center" class="col-modificacion">{{ number_format($data['modificaciones']) }}</td>
                <td style="text-align:center" class="col-derogacion">{{ number_format($data['derogaciones']) }}</td>
                <td style="text-align:center" class="td-bold col-total">{{ number_format($data['total']) }}</td>
                <td style="text-align:center">
                  <button class="btn btn-navy btn-sm" onclick="globalSearch('{{ $data['label'] }}')">🔍</button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ─── REPORTES ─── -->
    <div class="view" id="view-reports">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Reportes</span><span class="pg-crumb-sep">/</span><span>Generar reportes</span></div>
          <div class="pg-title">Generar reportes</div>
          <div class="pg-sub">Descargue reportes en distintos formatos y con diferentes niveles de detalle</div>
        </div>
      </div>
      <div class="report-grid">
        <div class="report-tile rt-navy" onclick="toast('Generando reporte completo PDF...')"><div class="report-ico">📄</div><div class="report-title">Reporte completo</div><div class="report-desc">Todas las aportaciones con detalle completo: sector, eje, tipo, texto y fecha de registro.</div><div class="report-cta cta-navy">📥 Descargar PDF →</div></div>
        <div class="report-tile rt-teal" onclick="toast('Generando estadísticas Excel...')"><div class="report-ico">📊</div><div class="report-title">Estadísticas Excel</div><div class="report-desc">Tablas dinámicas y gráficas con estadísticas por sector, eje y período de tiempo.</div><div class="report-cta cta-teal">📥 Descargar Excel →</div></div>
        <div class="report-tile rt-gold" onclick="toast('Generando reporte por eje...')"><div class="report-ico">🗂️</div><div class="report-title">Por eje temático</div><div class="report-desc">Desglose de aportaciones agrupadas y resumidas por cada uno de los 8 ejes temáticos.</div><div class="report-cta cta-gold">📥 Descargar PDF →</div></div>
      </div>
    </div>

    <!-- ─── EXPORTAR ─── -->
    <div class="view" id="view-export">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Reportes</span><span class="pg-crumb-sep">/</span><span>Exportar datos</span></div>
          <div class="pg-title">Exportar datos</div>
          <div class="pg-sub">Configure y genere exportaciones personalizadas con filtros avanzados</div>
        </div>
      </div>
      <div class="card">
        <div class="card-hd"><div class="card-tag"><div class="card-dot"></div><span class="card-lbl">Configurar exportación</span></div></div>
        <div class="two-col">
          <div class="col-left">
            <div class="fg"><label class="fl">Formato de salida</label><select class="fs"><option>PDF</option><option>Excel (.xlsx)</option><option>CSV</option><option>JSON</option><option>Word (.docx)</option></select></div>
            <div class="fg"><label class="fl">Rango de fechas</label><select class="fs"><option>Últimos 7 días</option><option>Últimos 30 días</option><option>Todo el período</option></select></div>
            <button class="btn btn-navy btn-lg" style="width:100%;justify-content:center" onclick="toast('Generando exportación personalizada...')">📥 &nbsp;Generar y descargar</button>
          </div>
          <div class="col-right">
            <div style="font-size:10.5px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--tx2);margin-bottom:16px">Campos a incluir</div>
            <div style="display:flex;flex-direction:column;gap:0">
              <label style="display:flex;align-items:center;gap:9px;font-size:13px;color:var(--tx2);cursor:pointer;padding:9px 0;border-bottom:1px solid var(--bdr)"><input type="checkbox" checked style="accent-color:var(--navy)"> ID de aportación</label>
              <label style="display:flex;align-items:center;gap:9px;font-size:13px;color:var(--tx2);cursor:pointer;padding:9px 0;border-bottom:1px solid var(--bdr)"><input type="checkbox" checked style="accent-color:var(--navy)"> Nombre del usuario</label>
              <label style="display:flex;align-items:center;gap:9px;font-size:13px;color:var(--tx2);cursor:pointer;padding:9px 0;border-bottom:1px solid var(--bdr)"><input type="checkbox" checked style="accent-color:var(--navy)"> Sector</label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── CONFIGURACIÓN ─── -->
    <div class="view" id="view-config">
      <div class="pg-hd">
        <div>
          <div class="pg-crumb"><span>Sistema</span><span class="pg-crumb-sep">/</span><span>Configuración</span></div>
          <div class="pg-title">Configuración del sistema</div>
          <div class="pg-sub">Parámetros generales del proceso de consulta pública</div>
        </div>
        <button class="btn btn-navy" onclick="toast('Configuración guardada correctamente ✓')">💾 Guardar cambios</button>
      </div>

      <div class="two-col mb22">
        <div class="card">
          <div class="card-hd"><div class="card-tag"><div class="card-dot"></div><span class="card-lbl">Período de consulta</span></div></div>
          <div class="p22">
            <div class="fg"><label class="fl">Fecha de inicio</label><input type="text" class="fi" value="01 de marzo, 2026"></div>
            <div class="fg"><label class="fl">Fecha de cierre</label><input type="text" class="fi" value="31 de agosto, 2026"></div>
            <div class="fg"><label class="fl">Estado del sistema</label><select class="fs"><option selected>✅ Activo — Recibiendo aportaciones</option><option>⏸ Pausado temporalmente</option><option>🔒 Cerrado — Consulta finalizada</option></select></div>
          </div>
        </div>
        <div class="card">
          <div class="card-hd"><div class="card-tag"><div class="card-dot"></div><span class="card-lbl">Correo y notificaciones</span></div></div>
          <div class="p22">
            <div class="fg"><label class="fl">Correo de notificaciones</label><input type="text" class="fi" value="reforma@uaemex.mx"></div>
            <div class="fg"><label class="fl">Frecuencia de reportes automáticos</label><select class="fs"><option>Diario</option><option selected>Semanal</option><option>Mensual</option><option>Desactivado</option></select></div>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>
</div>
@endsection

@section('scripts')
<script>
/* ─── CHARTS INIT ─── */
function filterArtTable(type) {
  const tbl = document.getElementById('tbl-articulos-stats');
  if(!tbl) return;
  
  // Update buttons
  document.querySelectorAll('[id^="btn-art-"]').forEach(b => b.classList.remove('on'));
  const activeBtn = document.getElementById('btn-art-' + type);
  if(activeBtn) activeBtn.classList.add('on');

  // Update columns visibility
  const cols = ['nueva', 'modificacion', 'derogacion', 'total'];
  cols.forEach(c => {
    const els = tbl.querySelectorAll('.col-' + c);
    els.forEach(el => {
      if (type === 'all') el.style.display = '';
      else el.style.display = (c === type) ? '' : 'none';
    });
  });

  // Highlight chart dataset if possible
  if (window._C_Arts) {
    const chart = window._C_Arts;
    chart.data.datasets.forEach((ds, i) => {
      if (type === 'all') {
        ds.hidden = false;
      } else {
        const dsLabel = ds.label.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        const targetType = type === 'nueva' ? 'nuevas' : (type === 'modificacion' ? 'modificaciones' : 'derogaciones');
        ds.hidden = (dsLabel !== targetType && dsLabel !== type);
      }
    });
    chart.update();
  }
}

function initCharts(view){
  const dark = document.documentElement.getAttribute('data-theme') === 'dark';
  const navy=dark?'rgba(78,127,255,.75)':'rgba(15,31,61,.8)';
  const navyA=dark?'rgba(78,127,255,.12)':'rgba(15,31,61,.07)';
  const teal=dark?'rgba(45,212,191,.75)':'rgba(13,122,106,.75)';
  const gold=dark?'rgba(240,192,64,.75)':'rgba(196,154,30,.75)';
  const rose=dark?'rgba(252,110,110,.75)':'rgba(197,48,48,.75)';
  const violet='rgba(109,58,170,.75)';
  const noScale={scales:{}};

  if(view==='dash'){
    @php
        $weekLabels = array_keys($stats['by_week'] ?? []);
        $weekData = array_values($stats['by_week'] ?? []);
    @endphp
    mkChart('cWeekly','bar',{
        labels: {!! json_encode($weekLabels) !!},
        datasets:[{
            label: 'Total aportaciones',
            data: {!! json_encode($weekData) !!},
            backgroundColor:navy,
            borderRadius:6,
            borderSkipped:false
        }]
    }, {
        plugins: { legend: { display: false } },
        scales: {
            x: {
                ticks: {
                    maxRotation: 45,
                    minRotation: 45,
                    color: dark ? '#4a607e' : '#7a8aa8',
                    font: { size: 11, family: "'Plus Jakarta Sans',sans-serif" }
                }
            }
        }
    });
    
    mkChart('cSector','doughnut',{
        labels:['Alumnado','Profesorado','Administrativo'],
        datasets:[{
            data:[{{ $stats['by_sector']['Alumnado'] ?? 0 }}, {{ $stats['by_sector']['Profesorado'] ?? 0 }}, {{ $stats['by_sector']['Administrativo'] ?? 0 }}],
            backgroundColor:[navy,teal,gold],
            borderWidth:0,
            hoverOffset:7
        }]
    },{...noScale,plugins:{legend:{display:true,position:'bottom',labels:{color:dark?'#8ea4c8':'#3d4f6e',font:{size:11},padding:14,boxWidth:10}}}});
    
    @php
        // Mapa de lo que está en DB (ya consolidado por el controlador) -> lo que se muestra en gráfica
        $ejeOrder = [
            'General' => 'General',
            'Autonomía' => 'Autonomía',
            'Derechos Humanos' => 'Derechos',
            'Academia' => 'Académico',
            'Investigación' => 'Invest.',
            'Vinculación' => 'Vinc.',
            'Transparencia' => 'Transp.',
            'Sustentabilidad' => 'Sustent.',
            'Seguridad' => 'Segur.',
            'Gobierno' => 'Gobierno'
        ];
        
        $ejeLabels = [];
        $ejeData = [];
        $topSectors = [];
        $breakdowns = [];
        
        // Primero, consolidamos los datos si varios nombres de DB mapean al mismo nombre corto
        $consolidated = [];
        foreach ($stats['by_eje'] ?? [] as $fullName => $data) {
            $shortName = $ejeOrder[$fullName] ?? $fullName;
            if (!isset($consolidated[$shortName])) {
                $consolidated[$shortName] = ['total' => 0, 'top_sector' => 'N/A', 'top_count' => 0, 'breakdown' => []];
            }
            $consolidated[$shortName]['total'] += $data['total'];
            foreach ($data['breakdown'] as $sec => $cnt) {
                $consolidated[$shortName]['breakdown'][$sec] = ($consolidated[$shortName]['breakdown'][$sec] ?? 0) + $cnt;
            }
            // Recalcular top sector para el consolidado
            foreach ($consolidated[$shortName]['breakdown'] as $sec => $cnt) {
                if ($cnt > $consolidated[$shortName]['top_count']) {
                    $consolidated[$shortName]['top_count'] = $cnt;
                    $consolidated[$shortName]['top_sector'] = $sec;
                }
            }
        }

        // Definimos el orden visual de la gráfica (según la imagen)
        $visualOrder = ['General', 'Autonomía', 'Derechos', 'Académico', 'Invest.', 'Vinc.', 'Transp.', 'Sustent.', 'Segur.', 'Gobierno'];
        
        foreach ($visualOrder as $label) {
            $ejeLabels[] = $label;
            $data = $consolidated[$label] ?? ['total' => 0, 'top_sector' => 'N/A', 'breakdown' => []];
            $ejeData[] = $data['total'];
            $topSectors[] = $data['top_sector'];
            $breakdowns[] = $data['breakdown'];
        }
    @endphp
    mkChart('cTemas','bar',{
        labels: {!! json_encode($ejeLabels) !!},
        datasets:[{
            label: 'Total aportaciones',
            data: {!! json_encode($ejeData) !!},
            backgroundColor:[navy,teal,gold,violet,rose,teal,navy,rose],
            borderRadius:4,
            borderSkipped:false
        }]
    },{
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    afterLabel: function(context) {
                        const topSectors = {!! json_encode($topSectors) !!};
                        const breakdowns = {!! json_encode($breakdowns) !!};
                        const sector = topSectors[context.dataIndex];
                        const breakdown = breakdowns[context.dataIndex];
                        let txt = 'Sector predominante: ' + sector;
                        // Mostrar desglose en tooltip
                        if(breakdown) {
                          txt += '\n─── Desglose ───';
                          for(let s in breakdown) {
                            txt += '\n' + s + ': ' + breakdown[s].toLocaleString();
                          }
                        }
                        return txt;
                    }
                }
            }
        }
    });
    
    mkChart('cTipo','doughnut',{
        labels:['Nueva','Modificación','Derogación'],
        datasets:[{
            data:[{{ $stats['nueva'] }}, {{ $stats['modificacion'] }}, {{ $stats['derogacion'] }}],
            backgroundColor:[navy,teal,rose],
            borderWidth:0,
            hoverOffset:7
        }]
    },{...noScale,plugins:{legend:{display:true,position:'bottom',labels:{color:dark?'#8ea4c8':'#3d4f6e',font:{size:11},padding:14,boxWidth:10}}}});
  }
  if(view==='stats'){
    mkChart('cDaily','line',{labels:Array.from({length:30},(_,i)=>i+1+''),datasets:[{label:'Aportaciones',data:[12,18,9,24,31,28,15,22,34,28,19,41,38,25,33,47,52,44,38,56,49,61,58,43,67,72,58,64,78,89],borderColor:dark?'#4e7fff':'#0f1f3d',backgroundColor:navyA,fill:true,tension:.4,pointRadius:4,pointHoverRadius:6,borderWidth:2}]},{
        scales: {
            y: {
                beginAtZero: true,
                max: 90,
                ticks: { stepSize: 10 }
            }
        }
    });
  }
  if(view==='temas'){
    @php
        $ejeOrder = [
            'Autonomía' => 'Autonomía',
            'Derechos Humanos' => 'Derechos',
            'Academia' => 'Académico',
            'Investigación' => 'Invest.',
            'Vinculación' => 'Vinc.',
            'Transparencia' => 'Transp.',
            'Sustentabilidad' => 'Sustent.',
            'Seguridad' => 'Segur.',
            'Gobierno' => 'Gobierno'
        ];
        $ejeLabels = [];
        $ejeData = [];
        $topSectors = [];
        // Usar strings para los colores base que JavaScript entenderá después de renderizar
        $colorPalete = ['navy', 'teal', 'gold', 'violet', 'rose', 'rgba(52, 211, 153, 0.75)', 'rgba(251, 146, 60, 0.75)', 'rgba(167, 139, 250, 0.75)', 'rgba(244, 114, 182, 0.75)'];
        $barColors = [];
        $idx = 0;
        foreach ($ejeOrder as $fullName => $shortName) {
            if ($fullName === 'General') continue;
            $data = $stats['by_eje'][$fullName] ?? ['total' => 0, 'top_sector' => 'N/A'];
            // Mostrar todos los ejes, incluso los que tengan 0
            $ejeLabels[] = $shortName;
            $ejeData[] = $data['total'];
            $topSectors[] = $data['top_sector'];
            $barColors[] = $colorPalete[$idx % count($colorPalete)];
            $idx++;
        }
    @endphp
    mkChart('cTemasHoriz','bar',{labels: {!! json_encode($ejeLabels) !!},datasets:[{label: 'Total aportaciones', data: {!! json_encode($ejeData) !!},backgroundColor: {!! json_encode($barColors) !!}.map(c => {
        if(c==='navy') return navy;
        if(c==='teal') return teal;
        if(c==='gold') return gold;
        if(c==='violet') return violet;
        if(c==='rose') return rose;
        return c;
    }),borderRadius:5,borderSkipped:false}]},{
        indexAxis:'y',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    afterLabel: function(context) {
                        const topSectors = {!! json_encode($topSectors) !!};
                        return 'Sector predominante: ' + topSectors[context.dataIndex];
                    }
                }
            }
        },
        scales:{x:{grid:{color:dark?'rgba(255,255,255,.05)':'rgba(15,31,61,.06)'},ticks:{color:dark?'#4a607e':'#7a8aa8',font:{size:11}}},y:{grid:{display:false},ticks:{color:dark?'#8ea4c8':'#3d4f6e',font:{size:11}}}}
    });
  }
  if(view==='articulos'){
    @php
        $artLabels = [];
        $artNuevas = [];
        $artModif = [];
        $artDerog = [];
        foreach($stats['by_articulo'] as $id => $data) {
            $artLabels[] = $data['label'];
            $artNuevas[] = $data['nuevas'];
            $artModif[] = $data['modificaciones'];
            $artDerog[] = $data['derogaciones'];
        }
    @endphp
    window._C_Arts = mkChart('cArts','bar',{
        labels: {!! json_encode($artLabels) !!},
        datasets:[
            { label: 'Nuevas', data: {!! json_encode($artNuevas) !!}, backgroundColor: navy, borderRadius: 5 },
            { label: 'Modificaciones', data: {!! json_encode($artModif) !!}, backgroundColor: teal, borderRadius: 5 },
            { label: 'Derogaciones', data: {!! json_encode($artDerog) !!}, backgroundColor: rose, borderRadius: 5 }
        ]
    }, {
        scales: {
            x: { stacked: true },
            y: { stacked: true }
        },
        plugins: {
            legend: { display: true, position: 'bottom', labels: { color: dark ? '#8ea4c8' : '#3d4f6e', font: { size: 10 } } }
        }
    });
    mkChart('cArts2','doughnut',{labels:['Nueva aportación','Modificación','Derogación'],datasets:[{data:[{{ $stats['nueva'] }}, {{ $stats['modificacion'] }}, {{ $stats['derogacion'] }}],backgroundColor:[navy,teal,rose],borderWidth:0,hoverOffset:6}]},{...noScale,plugins:{legend:{display:true,position:'bottom',labels:{color:dark?'#8ea4c8':'#3d4f6e',font:{size:11},padding:14,boxWidth:10}}}});
  }
}

// Initial view
document.addEventListener('DOMContentLoaded', () => {
    goV('dash');
});
</script>
@endsection
