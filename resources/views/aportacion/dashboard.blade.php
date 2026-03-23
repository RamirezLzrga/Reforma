@extends('layouts.app')

@section('title', 'Panel de Aportaciones · UAEMéx')

@section('content')
@php
    $nameParts = explode(' ', Auth::user()->name);
    $initials = strtoupper(substr($nameParts[0], 0, 1));
    if (count($nameParts) > 1) {
        $initials .= strtoupper(substr($nameParts[count($nameParts) - 1], 0, 1));
    }
@endphp

<!-- APP -->
<div id="screen-app" style="display: block;">
<div class="app-shell">

  <header class="topbar">
    <div class="tb-brand" style="border-right:none; width:auto; padding-right:32px;">
      <button class="tb-icon-btn mobile-only" onclick="toggleSidebar()" style="margin-right: 12px; display: none;">☰</button>
      <div class="tb-brand-icon" style="background:none; border:none; padding:0; height:auto; width:auto;">
        <img src="https://ri.uaemex.mx/bitstream/handle/20.500.11799/66757/positivo%20color%20vertical%202%20li%cc%81neas.png?sequence=1&isAllowed=y" alt="UAEMéx" style="height: 38px; width: auto;">
      </div>
      <div class="tb-brand-name" style="font-family:'Outfit',sans-serif; font-weight:500; font-size:15px; letter-spacing:1px; margin-left:12px;">UAEMéx</div>
    </div>
    <div class="tb-center">
    </div>
    <div class="tb-right">
      <button class="tb-icon-btn" onclick="toggleTheme()" title="Cambiar tema"><span id="ti-app">🌙</span></button>
      <div class="tb-user-btn" onclick="toggleDD(event)">
        <div class="tb-avatar">
          @if(Auth::user()->photo)
            <img src="{{ Auth::user()->photo }}" alt="{{ Auth::user()->name }}" style="width: 100%; height: 100%; object-fit: cover;">
          @else
            {{ $initials }}
          @endif
        </div>
        <span class="tb-user-name">{{ Auth::user()->name }}</span>
        <span class="tb-caret">▾</span>
        <div class="user-dd" id="userDD">
          <div class="dd-head">
            <div class="dd-name">{{ Auth::user()->name }}</div>
            <div class="dd-role">{{ Auth::user()->sector }}</div>
          </div>
          <div class="dd-item" onclick="goV('mis')"><span>📋</span> Mis aportaciones</div>
          <div class="dd-item red" onclick="doLogout()"><span>🚪</span> Cerrar sesión</div>
        </div>
      </div>
    </div>
  </header>

  <nav class="sidebar">
    <div class="sb-section">
      <div class="sb-label">Aportaciones</div>
      <div class="sb-item {{ ($activeSection ?? 'nueva') === 'nueva' ? 'on' : '' }}" id="sbi-nueva" onclick="goV('nueva')"><span class="sb-icon">✏️</span> Nueva aportación</div>
      <div class="sb-item {{ ($activeSection ?? '') === 'articulo' ? 'on' : '' }}" id="sbi-art" onclick="goV('art')"><span class="sb-icon">📄</span> Por artículo</div>
      <div class="sb-item {{ ($activeSection ?? '') === 'tematico' ? 'on' : '' }}" id="sbi-tema" onclick="goV('tema')"><span class="sb-icon">🗂️</span> Por eje temático</div>
    </div>
    <div class="sb-sep"></div>
    <div class="sb-section">
      <div class="sb-label">Mis registros</div>
      <div class="sb-item" id="sbi-mis" onclick="goV('mis')"><span class="sb-icon">📋</span> Mis aportaciones<span class="sb-badge" id="badge-total">0</span></div>
      <div class="sb-item" id="sbi-mis-art" onclick="goV('mis-art')"><span class="sb-icon">⚖️</span> Por artículo<span class="sb-badge" id="badge-art">0</span></div>
      <div class="sb-item" id="sbi-mis-tema" onclick="goV('mis-tema')"><span class="sb-icon">📊</span> Por temática<span class="sb-badge" id="badge-tema">0</span></div>
    </div>
    <div class="sb-sep"></div>
  </nav>

  <main class="main">

    <!-- NUEVA -->
    <div class="view {{ ($activeSection ?? 'nueva') === 'nueva' ? 'on' : '' }}" id="view-nueva">
      <div class="pg-head">
        <div>
          <div class="pg-crumb"><span>Aportaciones</span><span style="opacity:.4">/</span><span style="color:var(--c-accent)">Nueva aportación</span></div>
          <div class="pg-title">Nueva aportación</div>
          <div class="pg-sub">Propuesta general no vinculada a un artículo específico</div>
        </div>
      </div>
      <div class="card">
        <div class="card-top">
          <div class="card-tag"><div class="card-tag-dot"></div><span class="card-tag-label">Formulario de registro</span></div>
          <button class="btn btn-primary" onclick="saveAportacion('nueva')">+ Guardar</button>
        </div>
        <div class="two-pane">
          <div class="pane-left">
            <div class="fg">
              <label class="fl">Tipo de solicitud <span class="req">*</span></label>
              <select class="fs" id="nueva-tipo">
                  <option value="nueva">Nueva aportación</option>
              </select>
            </div>
            <div class="hint-box"><strong>¿Cuándo usarlo?</strong>Cuando desee añadir contenido o disposición que no existe aún en la Ley universitaria vigente.</div>
          </div>
          <div class="pane-right">
            <div class="fg">
              <label class="fl">Propuesta <span class="req">*</span></label>
              <textarea class="fta" id="nueva-propuesta" placeholder="Redacte aquí su propuesta de nueva disposición legal..."></textarea>
            </div>
          </div>
        </div>
        <div class="upload-section">
          <div class="upload-section-title">📎 Documento de respaldo <span style="font-weight:400;color:var(--c-text3)">(opcional)</span></div>
          <div class="upload-zone" onclick="toast('Seleccione un archivo PDF o DOCX')">
            <div class="upload-zone-icon">☁️</div>
            <p><strong>Haga clic</strong> o arrastre un archivo aquí · PDF, DOCX · Máx. 10 MB</p>
          </div>
        </div>
        <div class="save-bar">
          <div class="req-note">⚠ Campos con * son obligatorios</div>
          <button class="btn btn-primary" id="btn-save-nueva" onclick="saveAportacion('nueva')">+ Guardar</button>
        </div>
      </div>
    </div>

    <!-- POR ARTÍCULO -->
    <div class="view {{ ($activeSection ?? '') === 'articulo' ? 'on' : '' }}" id="view-art">
      <div class="pg-head">
        <div>
          <div class="pg-crumb"><span>Aportaciones</span><span style="opacity:.4">/</span><span style="color:var(--c-accent)">Por artículo</span></div>
          <div class="pg-title">Aportación por artículo</div>
          <div class="pg-sub">Modifique o derogue artículos específicos de la Ley</div>
        </div>
      </div>
      <div class="card">
        <div class="card-top">
          <div class="card-tag"><div class="card-tag-dot"></div><span class="card-tag-label">Por artículo</span></div>
          <button class="btn btn-primary" onclick="saveAportacion('articulo')">+ Guardar</button>
        </div>
        <div class="two-pane">
          <div class="pane-left">
            <div class="fg">
              <label class="fl">Solicitud <span class="req">*</span></label>
              <select class="fs" id="art-tipo" onchange="onArtTipo(this.value)">
                <option value="">— Seleccionar —</option>
                <option value="modificacion">Modificación de artículo</option>
                <option value="derogacion">Derogación del artículo</option>
              </select>
            </div>
            <div class="fg hidden" id="art-num-row">
              <label class="fl">Artículo</label>
              <select class="fs" id="art-num" onchange="updateArtPreview(this.value)">
                <option value="">— Seleccionar —</option>
                @for($i=1; $i<=46; $i++)
                    <option value="{{ $i }}">Artículo {{ $i }}º</option>
                @endfor
              </select>
            </div>
          </div>
          <div class="pane-right">
            <div id="art-empty" style="text-align:center;padding:44px 16px;color:var(--c-text3)">
              <div style="font-size:36px;opacity:.2;margin-bottom:10px">📄</div>
              <div style="font-size:13px">Seleccione un tipo de solicitud para continuar</div>
            </div>
            <div class="hidden" id="art-prev-block">
              <div class="fg">
                <label class="fl">Texto vigente</label>
                <div class="art-prev">
                  <div class="art-prev-head"><span class="art-prev-chip" id="art-chip">Art. -º</span><span class="art-prev-lbl">Ley de la UAEMéx</span></div>
                  <div class="art-prev-body" id="art-prev-txt">Seleccione un artículo para visualizar su contenido...</div>
                </div>
              </div>
            </div>
            <div class="hidden" id="art-field-block">
              <div class="fg">
                <label class="fl" id="art-field-lbl">Propuesta <span class="req">*</span></label>
                <textarea class="fta" id="art-propuesta" placeholder="Redacte el texto propuesto..."></textarea>
              </div>
            </div>
          </div>
        </div>
        <div class="upload-section">
          <div class="upload-section-title">📎 Documento de respaldo</div>
          <div class="upload-zone" onclick="toast('Seleccione un archivo')">
            <div class="upload-zone-icon">☁️</div>
            <p><strong>Haga clic</strong> o arrastre un archivo · PDF, DOCX · Máx. 10 MB</p>
          </div>
        </div>
        <div class="save-bar">
          <div class="req-note">⚠ Campos con * son obligatorios</div>
          <button class="btn btn-primary" id="btn-save-art" onclick="saveAportacion('articulo')">+ Guardar</button>
        </div>
      </div>
    </div>

    <!-- POR EJE TEMÁTICO -->
    <div class="view {{ ($activeSection ?? '') === 'tematico' ? 'on' : '' }}" id="view-tema">
      <div class="pg-head">
        <div>
          <div class="pg-crumb"><span>Aportaciones</span><span style="opacity:.4">/</span><span style="color:var(--c-accent)">Por eje temático</span></div>
          <div class="pg-title">Aportación por eje temático</div>
          <div class="pg-sub">Seleccione el eje y presente su propuesta</div>
        </div>
      </div>
      <div class="card">
        <div class="card-top">
          <div class="card-tag"><div class="card-tag-dot"></div><span class="card-tag-label">Por eje temático</span></div>
          <button class="btn btn-primary" onclick="saveAportacion('tematico')">+ Guardar</button>
        </div>
        <div style="padding:22px 24px;border-bottom:1px solid var(--c-border)">
          <label class="fl" style="margin-bottom:12px">Eje temático <span class="req">*</span></label>
          <div class="theme-grid">
            <div class="theme-chip" data-tema="Autonomía y Gobernanza" onclick="selTheme(this)"><span class="theme-chip-icon">🏛️</span>Autonomía y Gobernanza</div>
            <div class="theme-chip" data-tema="Derechos e Inclusión" onclick="selTheme(this)"><span class="theme-chip-icon">🤝</span>Derechos e Inclusión</div>
            <div class="theme-chip" data-tema="Régimen Académico" onclick="selTheme(this)"><span class="theme-chip-icon">🎓</span>Régimen Académico</div>
            <div class="theme-chip" data-tema="Investigación y Ciencia" onclick="selTheme(this)"><span class="theme-chip-icon">🔬</span>Investigación y Ciencia</div>
            <div class="theme-chip" data-tema="Vinculación Social" onclick="selTheme(this)"><span class="theme-chip-icon">🌐</span>Vinculación Social</div>
            <div class="theme-chip" data-tema="Transparencia" onclick="selTheme(this)"><span class="theme-chip-icon">📊</span>Transparencia</div>
            <div class="theme-chip" data-tema="Sustentabilidad" onclick="selTheme(this)"><span class="theme-chip-icon">🌿</span>Sustentabilidad</div>
            <div class="theme-chip" data-tema="Seguridad y Bienestar" onclick="selTheme(this)"><span class="theme-chip-icon">🛡️</span>Seguridad y Bienestar</div>
          </div>
        </div>
        <div class="two-pane">
          <div class="pane-left">
            <div class="fg">
              <label class="fl">Solicitud <span class="req">*</span></label>
              <select class="fs" id="tema-tipo" onchange="onTemaTipo(this.value)">
                <option value="">— Seleccionar —</option>
                <option value="nueva">Nueva aportación</option>
                <option value="modificacion">Modificación de artículo</option>
                <option value="derogacion">Derogación del artículo</option>
              </select>
            </div>
            <div class="fg hidden" id="tema-art-num-row">
              <label class="fl">Artículo relacionado</label>
              <select class="fs" id="tema-art-num" onchange="updateTemaArtPreview(this.value)">
                <option value="">— Seleccionar —</option>
              </select>
            </div>
          </div>
          <div class="pane-right">
            <div class="hidden" id="tema-art-preview-box">
                <div class="fg">
                    <label class="fl">Texto vigente</label>
                    <div class="art-prev">
                        <div class="art-prev-head"><span class="art-prev-chip">Art. -º</span><span class="art-prev-lbl">Ley de la UAEMéx</span></div>
                        <div class="art-prev-body" id="tema-art-preview-text">Seleccione un artículo para visualizar su contenido...</div>
                    </div>
                </div>
            </div>
            <div class="fg">
              <label class="fl" id="tema-lbl">Propuesta <span class="req">*</span></label>
              <textarea class="fta" id="tema-propuesta" placeholder="Redacte su propuesta aquí..."></textarea>
            </div>
          </div>
        </div>
        <div class="upload-section">
          <div class="upload-section-title">📎 Documento de respaldo</div>
          <div class="upload-zone" onclick="toast('Seleccione un archivo')">
            <div class="upload-zone-icon">☁️</div>
            <p><strong>Haga clic</strong> o arrastre un archivo · PDF, DOCX · Máx. 10 MB</p>
          </div>
        </div>
        <div class="save-bar">
          <div class="req-note">⚠ Campos con * son obligatorios</div>
          <button class="btn btn-primary" id="btn-save-tema" onclick="saveAportacion('tematico')">+ Guardar</button>
        </div>
      </div>
    </div>

    <!-- MIS APORTACIONES GENERALES (NUEVA APORTACIÓN) -->
    <div class="view" id="view-mis">
      <div class="pg-head">
        <div>
          <div class="pg-crumb"><span>Mis registros</span><span style="opacity:.4">/</span><span style="color:var(--c-accent)">Mis aportaciones</span></div>
          <div class="pg-title">Mis aportaciones</div>
          <div class="pg-sub">Historial de registros realizados en "Nueva aportación"</div>
        </div>
        <div style="display:flex; gap:10px;">
            <button class="btn btn-ghost" onclick="refreshList()">↻ Actualizar</button>
            <button class="btn btn-primary" onclick="goV('nueva')">+ Nueva</button>
        </div>
      </div>
      <div class="card">
        <div class="report-band">
          <div class="report-id">📋 &nbsp;Aportaciones Generales <span class="count-pill" id="count-total">0 registros</span></div>
        </div>
        <div class="search-row">
          <div class="search-bar-inner">
            <span style="font-size:12px;color:var(--c-text3)">🔍</span>
            <input type="text" id="search-mis" placeholder="Buscar en mis aportaciones..." onkeyup="filterRealTime('mis')">
          </div>
        </div>
        <div id="list-mis">
            <div class="empty-state">
              <div class="empty-state-icon">📋</div>
              <div class="empty-state-title">Sin registros aún</div>
              <div class="empty-state-sub">Sus aportaciones generales aparecerán aquí una vez que las guarde</div>
              <button class="btn btn-primary" onclick="goV('nueva')">Registrar mi primera aportación</button>
            </div>
        </div>
      </div>
    </div>

    <!-- MIS APORTACIONES ARTÍCULO -->
    <div class="view" id="view-mis-art">
      <div class="pg-head">
        <div>
          <div class="pg-crumb"><span>Mis registros</span><span style="opacity:.4">/</span><span style="color:var(--c-accent)">Por artículo</span></div>
          <div class="pg-title">Mis aportaciones por artículo</div>
          <div class="pg-sub">Historial de propuestas registradas por artículo específico</div>
        </div>
        <button class="btn btn-primary" onclick="goV('art')">+ Nueva</button>
      </div>
      <div class="card">
        <div class="report-band">
          <div class="report-id">⚖️ &nbsp;Informe de Reformas <span class="count-pill" id="count-art">0 registros</span></div>
          <button class="btn btn-ghost" style="height:32px;font-size:12px" onclick="refreshList()">↻ Actualizar</button>
        </div>
        <div class="search-row">
          <div class="search-bar-inner">
            <span style="font-size:12px;color:var(--c-text3)">🔍</span>
            <input type="text" id="search-art" placeholder="Buscar en mis reformas..." onkeyup="filterRealTime('art')">
          </div>
        </div>
        <div id="list-art">
            <div class="empty-state">
              <div class="empty-state-icon">📋</div>
              <div class="empty-state-title">Sin registros aún</div>
              <div class="empty-state-sub">Sus aportaciones por artículo aparecerán aquí una vez guardadas</div>
              <button class="btn btn-primary" onclick="goV('art')">Registrar primera aportación</button>
            </div>
        </div>
      </div>
    </div>

    <!-- MIS APORTACIONES TEMÁTICA -->
    <div class="view" id="view-mis-tema">
      <div class="pg-head">
        <div>
          <div class="pg-crumb"><span>Mis registros</span><span style="opacity:.4">/</span><span style="color:var(--c-accent)">Por temática</span></div>
          <div class="pg-title">Mis aportaciones por temática</div>
          <div class="pg-sub">Historial de propuestas por eje temático</div>
        </div>
        <button class="btn btn-primary" onclick="goV('tema')">+ Nueva</button>
      </div>
      <div class="card">
        <div class="report-band">
          <div class="report-id">📊 &nbsp;Informe Temático <span class="count-pill" id="count-tema">0 registros</span></div>
          <button class="btn btn-ghost" style="height:32px;font-size:12px" onclick="refreshList()">↻ Actualizar</button>
        </div>
        <div class="search-row">
          <div class="search-bar-inner">
            <span style="font-size:12px;color:var(--c-text3)">🔍</span>
            <input type="text" id="search-tema" placeholder="Buscar en mis ejes temáticos..." onkeyup="filterRealTime('tema')">
          </div>
        </div>
        <div id="list-tema">
            <div class="empty-state">
              <div class="empty-state-icon">📊</div>
              <div class="empty-state-title">Sin registros aún</div>
              <div class="empty-state-sub">Sus aportaciones temáticas aparecerán aquí una vez guardadas</div>
              <button class="btn btn-primary" onclick="goV('tema')">Registrar primera aportación</button>
            </div>
        </div>
      </div>
    </div>

    <!-- AVISO PRIVACIDAD -->
    <div class="view" id="view-priv">
      <div class="pg-head">
        <div>
          <div class="pg-crumb"><span>Legal</span><span style="opacity:.4">/</span><span style="color:var(--c-accent)">Aviso de privacidad</span></div>
          <div class="pg-title">Aviso de privacidad</div>
          <div class="pg-sub">Tratamiento de datos personales · UAEMéx</div>
        </div>
        <button class="btn btn-ghost" onclick="toast('Descargando PDF...')">💾 Descargar</button>
      </div>
      <div class="card">
        <div class="pdf-chrome">
          <button class="pdf-btn">☰</button>
          <button class="pdf-btn">🔖</button>
          <div style="width:1px;height:20px;background:var(--c-border);margin:0 4px"></div>
          <button class="pdf-btn">‹</button>
          <div class="pdf-page-ctrl"><input class="pdf-pg-input" value="1"> / 8</div>
          <button class="pdf-btn">›</button>
          <div style="width:1px;height:20px;background:var(--c-border);margin:0 4px"></div>
          <button class="pdf-btn">−</button>
          <button class="pdf-btn">+</button>
          <div class="pdf-spacer"></div>
          <button class="pdf-btn">🔎</button>
          <button class="pdf-btn">🖨️</button>
          <button class="pdf-btn">💾</button>
        </div>
        <div class="pdf-body">
          <div class="pdf-page-doc">
            <div class="pdf-crest">
              <img src="https://ri.uaemex.mx/bitstream/handle/20.500.11799/66757/positivo%20color%20vertical%202%20li%cc%81neas.png?sequence=1&isAllowed=y" alt="UAEMéx" style="height: 80px; width: auto; display: block; margin: 0 auto;">
            </div>
            <div class="pdf-inst">Universidad Autónoma del Estado de México</div>
            <div class="pdf-divider-gold"></div>
            <div class="pdf-doc-title">AVISO DE PRIVACIDAD INTEGRAL</div>
            <div class="pdf-sec"><h3>I. Denominación del responsable</h3><p>Universidad Autónoma del Estado de México, en adelante la Universidad.</p></div>
            <div class="pdf-sec"><h3>II. Nombre y cargo del administrador</h3><ul><li>Nombre: M. en D. Hugo Edgar Chaparro Campos.</li><li>Cargo: Director.</li><li>Área: Dirección de Transparencia Universitaria.</li></ul></div>
            <div class="pdf-sec"><h3>III. Sistema de datos personales</h3><ul><li>Sistema de Datos Personales de la Universidad.</li></ul></div>
            <div class="pdf-sec"><h3>IV. Finalidad del tratamiento</h3><p>Los datos recabados serán utilizados para los fines propios de la consulta pública sobre la Reforma a la Ley de la UAEMéx, en apego a la normatividad vigente en materia de protección de datos personales.</p></div>
            <div class="pdf-foot">Página 1 de 8 · Dirección de Transparencia Universitaria · UAEMéx 2026</div>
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
const ARTICLES = {
    '1': 'La Universidad Autónoma del Estado de México es un organismo público descentralizado del Estado de México, establecida por esta Ley con personalidad jurídica y patrimonio propios, dotada de plena autonomía en su régimen interior en todo lo concerniente a sus aspectos académico, técnico, de gobierno, administrativo y económico. El Instituto Científico y Literario Autónomo del Estado de México es el antecedente de esta Universidad, que constituye una comunidad académica dedicada al logro del objeto y fines que le son asignados por la presente Ley, conforme a los principios del Artículo 3 de la Constitución Política de los Estados Unidos Mexicanos.',
    '2': 'La Universidad tiene por objeto generar, estudiar, preservar, transmitir y extender el conocimiento universal y estar al servicio de la sociedad, a fin de contribuir al logro de nuevas y mejores formas de existencia y convivencia humana, y para promover una conciencia universal, humanista, nacional, libre, justa y democrática. La Universidad tiene por fines impartir la educación media superior y superior; llevar a cabo la investigación humanística, científica y tecnológica; difundir y extender los avances del humanismo, la ciencia, la tecnología, el arte y otras manifestaciones de la cultura.',
    '3': 'La Universidad ejercerá su autonomía en los términos de la fracción VIII del Artículo 3 de la Constitución Política de los Estados Unidos Mexicanos. La Universidad y su comunidad observarán la presente Ley, el Estatuto Universitario, reglamentos y demás disposiciones internas expedidas por sus órganos de gobierno. El Estatuto Universitario señalará la forma, modalidades y procedimientos de aprobación y modificación de éste y de la reglamentación derivada.',
    '4': 'La Universidad y sus órganos de gobierno y académicos, se abstendrán de realizar todo acto que implique militancia partidista o religiosa que comprometa la autonomía, el prestigio o el cumplimiento del objeto o fines de la Institución.',
    '5': 'La Universidad asegurará las libertades de cátedra y de investigación, basadas en el libre pensamiento destinado a la comprensión y entendimiento de la realidad, de la naturaleza propia del hombre, de la sociedad y de las relaciones entre éstos.',
    '6': 'Para el adecuado cumplimiento de su objeto y fines, la Universidad adoptará las formas y modalidades de organización y funcionamiento de su academia, gobierno y administración, que considere convenientes.',
    '7': 'La Universidad organizará su actividad académica a través de organismos académicos, centros universitarios, centros universitarios de investigación, institutos de investigación, planteles de la escuela preparatoria y demás formas que se determinen conforme a su objeto y fines.',
    '8': 'La Universidad y sus organismos académicos, realizarán investigación científica, humanística y tecnológica, la que deberá vincularse a la docencia y a la difusión y extensión de la cultura.',
    '9': 'La Universidad desarrollará las funciones de difusión y extensión de la cultura, a fin de promover y difundir en la comunidad universitaria y en la sociedad en general, los valores humanísticos, científicos, tecnológicos, artísticos y todas las manifestaciones de la cultura.',
    '10': 'La Universidad contará con un sistema de planeación y evaluación institucional, a fin de garantizar el cumplimiento de su objeto y fines, así como el uso eficiente de sus recursos.',
    '11': 'Son órganos de gobierno de la Universidad: I. El Consejo Universitario. II. El Rector. III. Los Consejos de Gobierno. IV. Los Directores de los organismos académicos, centros universitarios y planteles de la escuela preparatoria. V. Los demás que se determinen en el Estatuto Universitario y reglamentación derivada.',
    '12': 'El Consejo Universitario es la máxima autoridad de la Universidad, siendo sus resoluciones obligatorias para ésta y la comunidad universitaria, y no podrán ser revocadas o modificadas sino por el propio Consejo.',
    '13': 'El Consejo Universitario se integra por: I. El Rector, quien lo presidirá. II. Los Directores de los organismos académicos, centros universitarios y planteles de la escuela preparatoria. III. Un representante profesor y un representante alumno, por cada organismo académico, centro universitario y plantel de la escuela preparatoria. IV. Un representante del personal administrativo de la Universidad.',
    '14': 'El Rector es el representante legal de la Universidad y su máxima autoridad ejecutiva. Durará en su cargo cuatro años y no podrá ser reelecto para el periodo inmediato.',
    '15': 'Para ser Rector se requiere: I. Ser mexicano por nacimiento. II. Tener más de treinta y cinco años de edad al momento de la elección. III. Poseer grado académico superior al de licenciatura. IV. Haberse distinguido en su especialidad, gozar de estimación general como persona honorable y haber demostrado interés por los asuntos universitarios.',
    '16': 'Los Consejos de Gobierno son los órganos de gobierno de los organismos académicos, centros universitarios y planteles de la escuela preparatoria, en los términos que señale el Estatuto Universitario.',
    '17': 'Los Directores son las autoridades ejecutivas en sus respectivos organismos académicos, centros universitarios y planteles de la escuela preparatoria.',
    '18': 'La Universidad contará con una Defensoría de los Derechos Universitarios, encargada de la protección y difusión de los derechos de los integrantes de la comunidad universitaria.',
    '19': 'La comunidad universitaria se integra por: I. Las autoridades universitarias. II. El personal académico. III. Los alumnos. IV. El personal administrativo.',
    '20': 'El personal académico se integra por quienes realizan funciones de docencia, investigación, difusión y extensión de la cultura.',
    '21': 'Los alumnos son quienes están inscritos en alguno de los programas educativos que imparte la Universidad, previo cumplimiento de los requisitos de ingreso.',
    '22': 'El personal administrativo es quien presta sus servicios a la Universidad en funciones de apoyo a las actividades académicas y de gobierno.',
    '23': 'La Universidad establecerá los sistemas de ingreso, promoción y permanencia de su personal académico, basados en la evaluación de sus méritos y desempeño.',
    '24': 'Los derechos y obligaciones de los integrantes de la comunidad universitaria se regirán por la presente Ley, el Estatuto Universitario y reglamentación derivada.',
    '25': 'El patrimonio de la Universidad se constituye por: I. Los bienes y derechos que actualmente le pertenecen y los que en el futuro adquiera. II. Los subsidios y aportaciones que reciba de los gobiernos federal, estatal y municipal. III. Los ingresos que obtenga por los servicios que preste y por las actividades que realice. IV. Las donaciones, legados y demás bienes que reciba de personas físicas o morales.',
    '26': 'Los ingresos de la Universidad y los bienes de su patrimonio destinados directamente a su objeto y fines, no estarán sujetos a contribuciones estatales o municipales.',
    '27': 'La Universidad administrará libremente su patrimonio conforme a las disposiciones legales aplicables y a su propia reglamentación.',
    '28': 'La Universidad presentará anualmente su informe de actividades y cuenta pública ante la Legislatura del Estado, por conducto del Rector.',
    '29': 'Las relaciones de trabajo entre la Universidad y su personal académico y administrativo, se regirán por el apartado A del Artículo 123 de la Constitución Política de los Estados Unidos Mexicanos y la Ley Federal del Trabajo.',
    '30': 'La Universidad promoverá la constitución de asociaciones y sindicatos de su personal académico y administrativo, de conformidad con la legislación aplicable.',
    '31': 'La Universidad contará con un Órgano Interno de Control, dotado de autonomía técnica y de gestión para decidir sobre su funcionamiento y resoluciones.',
    '32': 'El Órgano Interno de Control tendrá a su cargo la fiscalización de los ingresos y egresos de la Universidad, así como la vigilancia del patrimonio universitario.',
    '33': 'El titular del Órgano Interno de Control será designado por la Legislatura del Estado, con el voto de las dos terceras partes de sus miembros presentes.',
    '34': 'Para ser titular del Órgano Interno de Control se requiere cumplir con los requisitos que señale la presente Ley y demás disposiciones aplicables.',
    '35': 'El titular del Órgano Interno de Control durará en su cargo cuatro años y podrá ser designado por un periodo inmediato posterior.',
    '36': 'El Órgano Interno de Control contará con el personal técnico y administrativo necesario para el cumplimiento de sus funciones, conforme a su presupuesto.',
    '37': 'La Universidad y sus órganos de gobierno colaborarán con el Órgano Interno de Control para el desempeño de sus atribuciones.',
    '38': 'Las responsabilidades administrativas de los servidores públicos de la Universidad serán sancionadas conforme a la legislación aplicable.',
    '39': 'La Universidad promoverá la cultura de la legalidad, la transparencia y la rendición de cuentas en todas sus actividades.',
    '40': 'La Universidad establecerá las bases para garantizar el acceso a la información pública gubernamental, conforme a la ley de la materia.',
    '41': 'El Estatuto Universitario determinará las sanciones por faltas a la disciplina y responsabilidad universitaria, así como los procedimientos para su aplicación.',
    '42': 'Las notificaciones a la Universidad se realizarán en el domicilio legal de ésta, por conducto de su representante legal.',
    '43': 'Los términos y plazos establecidos en la presente Ley y reglamentación derivada, se computarán conforme a lo que señale el Estatuto Universitario.',
    '44': 'La presente Ley es de interés público y su observancia es obligatoria para todos los integrantes de la comunidad universitaria.',
    '45': 'Las reformas a la presente Ley se sujetarán al procedimiento establecido en la Constitución Política del Estado Libre y Soberano de México.',
    '46': 'El titular del Órgano Interno de Control en la Universidad Autónoma del Estado de México será sancionado por la Legislatura del Estado, en términos de la Ley de Responsabilidades Administrativas del Estado de México y Municipios.'
};

const axesMapping = {
    'Autonomía y Gobernanza': ['1', '3', '6', '10', '11', '12', '20', '21', '22', '40', '46'],
    'Derechos e Inclusión': ['2', '14', '16', '26', '37', '39', '41'],
    'Régimen Académico': ['1', '4', '5', '15', '18', '19', '25', '32', '33'],
    'Investigación y Ciencia': ['4', '5', '18', '34'],
    'Vinculación Social': ['2', '27', '31', '35'],
    'Transparencia': ['28', '29', '42', '43'],
    'Sustentabilidad': ['2', '31'],
    'Seguridad y Bienestar': ['14', '39']
};

const ALL_VIEWS = ['nueva', 'art', 'tema', 'mis', 'mis-art', 'mis-tema', 'priv'];
const SB_IDS = { nueva: 'sbi-nueva', art: 'sbi-art', tema: 'sbi-tema', 'mis': 'sbi-mis', 'mis-art': 'sbi-mis-art', 'mis-tema': 'sbi-mis-tema', priv: 'sbi-priv' };

function goV(n) {
    closeDD();
    clearAllErrors();
    ALL_VIEWS.forEach(v => {
        document.getElementById('view-' + v)?.classList.toggle('on', v === n);
        document.getElementById(SB_IDS[v])?.classList.toggle('on', v === n);
    });
    if (n === 'mis' || n === 'mis-art' || n === 'mis-tema') refreshList();
}

function doLogout() {
    closeDD();
    fetch('{{ route("logout") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    }).then(() => window.location.href = '{{ route("bienvenida") }}');
}

function toggleDD(e) { e.stopPropagation(); document.getElementById('userDD').classList.toggle('open'); }
function closeDD() { document.getElementById('userDD')?.classList.remove('open'); }
document.addEventListener('click', closeDD);

function onArtTipo(val) {
    const show = (id, y) => document.getElementById(id)?.classList.toggle('hidden', !y);
    show('art-num-row', val === 'modificacion' || val === 'derogacion');
    show('art-prev-block', val === 'modificacion' || val === 'derogacion');
    show('art-field-block', !!val);
    show('art-empty', !val);
    const lbl = document.getElementById('art-field-lbl');
    const ta = document.getElementById('art-propuesta');
    if (val === 'derogacion') {
        lbl.innerHTML = 'Motivos de la derogación <span class="req">*</span>';
        ta.placeholder = 'Indique los motivos para derogar este artículo...';
    } else if (val === 'modificacion') {
        lbl.innerHTML = 'Texto propuesto <span class="req">*</span>';
        ta.placeholder = 'Redacte el texto sustituto del artículo...';
    } else {
        lbl.innerHTML = 'Propuesta <span class="req">*</span>';
        ta.placeholder = 'Redacte su propuesta...';
    }
}

function updateArtPreview(val) {
    document.getElementById('art-prev-txt').textContent = ARTICLES[val] || 'Seleccione un artículo para visualizar su contenido...';
    document.getElementById('art-chip').textContent = val ? 'Art. ' + val + 'º' : 'Art. -º';
}

function onTemaTipo(val) {
    const show = (id, y) => document.getElementById(id)?.classList.toggle('hidden', !y);
    show('tema-art-num-row', val === 'modificacion' || val === 'derogacion');
    show('tema-art-preview-box', val === 'modificacion' || val === 'derogacion');
    document.getElementById('tema-lbl').innerHTML = (val === 'derogacion' ? 'Motivos de la derogación' : 'Propuesta') + ' <span class="req">*</span>';
    
    if (selectedTema) filterArticlesByTheme(selectedTema);
}

let selectedTema = '';
function selTheme(el) {
    document.querySelectorAll('.theme-chip').forEach(c => c.classList.remove('on'));
    el.classList.add('on');
    selectedTema = el.getAttribute('data-tema');
    const val = document.getElementById('tema-tipo').value;
    if (val === 'modificacion' || val === 'derogacion') filterArticlesByTheme(selectedTema);
}

function filterArticlesByTheme(tema) {
    const select = document.getElementById('tema-art-num');
    const ids = axesMapping[tema] || [];
    select.innerHTML = '<option value="">— Seleccionar —</option>';
    ids.forEach(id => {
        const opt = document.createElement('option');
        opt.value = id; opt.textContent = 'Artículo ' + id + 'º';
        select.appendChild(opt);
    });
}

function updateTemaArtPreview(val) {
    const txt = ARTICLES[val] || 'Seleccione un artículo para visualizar su contenido...';
    document.getElementById('tema-art-preview-text').textContent = txt;
    const chip = document.querySelector('#tema-art-preview-box .art-prev-chip');
    if (chip) chip.textContent = val ? 'Art. ' + val + 'º' : 'Art. -º';
}

async function saveAportacion(type) {
    let data = { _token: document.querySelector('meta[name="csrf-token"]').content };
    let isValid = true;
    clearAllErrors();

    if (type === 'nueva') {
        data.tipo_solicitud = 'nueva';
        const el = document.getElementById('nueva-propuesta');
        data.propuesta = el.value.trim();
        if (!data.propuesta) {
            showError(el, 'La propuesta es obligatoria.');
            isValid = false;
        } else if (data.propuesta.length < 10) {
            showError(el, 'La propuesta debe tener al menos 10 caracteres.');
            isValid = false;
        }
    } else if (type === 'articulo') {
        const elTipo = document.getElementById('art-tipo');
        const elNum = document.getElementById('art-num');
        const elProp = document.getElementById('art-propuesta');
        
        data.tipo_solicitud = elTipo.value;
        data.articulo = elNum.value;
        data.propuesta = elProp.value.trim();
        
        if (!data.tipo_solicitud) {
            showError(elTipo, 'Seleccione un tipo de solicitud.');
            isValid = false;
        }
        if (!data.articulo && (data.tipo_solicitud === 'modificacion' || data.tipo_solicitud === 'derogacion')) {
            showError(elNum, 'Debe seleccionar un artículo.');
            isValid = false;
        }
        if (!data.propuesta) {
            showError(elProp, 'La propuesta o motivos es obligatoria.');
            isValid = false;
        } else if (data.propuesta.length < 10) {
            showError(elProp, 'La propuesta debe tener al menos 10 caracteres.');
            isValid = false;
        }
    } else if (type === 'tematico') {
        const elTipo = document.getElementById('tema-tipo');
        const elNum = document.getElementById('tema-art-num');
        const elProp = document.getElementById('tema-propuesta');
        
        data.tipo_solicitud = elTipo.value;
        data.eje_tematico = selectedTema;
        data.articulo = elNum.value;
        data.propuesta = elProp.value.trim();
        
        if (!selectedTema) {
            const chips = document.querySelector('.theme-grid');
            showError(chips, 'Debe seleccionar un eje temático.');
            isValid = false;
        }
        if (!data.tipo_solicitud) {
            showError(elTipo, 'Seleccione un tipo de solicitud.');
            isValid = false;
        }
        if (!data.articulo && (data.tipo_solicitud === 'modificacion' || data.tipo_solicitud === 'derogacion')) {
            showError(elNum, 'Debe seleccionar un artículo relacionado.');
            isValid = false;
        }
        if (!data.propuesta) {
            showError(elProp, 'La propuesta o motivos es obligatoria.');
            isValid = false;
        } else if (data.propuesta.length < 10) {
            showError(elProp, 'La propuesta debe tener al menos 10 caracteres.');
            isValid = false;
        }
    }

    if (!isValid) { 
        toast('✕ Por favor, complete los campos resaltados.'); 
        return; 
    }

    // Deshabilitar botón para evitar doble envío
    const btn = event.target.closest('button');
    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span>⏳</span> Guardando...';

    try {
        const url = editingId ? `/aportacion/${editingId}` : '/aportacion';
        const method = editingId ? 'PUT' : 'POST';
        const resp = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(data)
        });
        const res = await resp.json();
        if (res.success) {
            toast('✓ ' + res.message);
            cancelEdit();
            refreshList();
        } else {
            // Manejar errores de validación del servidor
            if (res.errors) {
                Object.keys(res.errors).forEach(key => {
                    // Mapear errores de backend a inputs de frontend
                    let inputId = '';
                    if (key === 'propuesta') {
                        inputId = type === 'nueva' ? 'nueva-propuesta' : (type === 'articulo' ? 'art-propuesta' : 'tema-propuesta');
                    } else if (key === 'articulo') {
                        inputId = type === 'articulo' ? 'art-num' : 'tema-art-num';
                    } else if (key === 'tipo_solicitud') {
                        inputId = type === 'articulo' ? 'art-tipo' : 'tema-tipo';
                    }
                    
                    if (inputId) showError(document.getElementById(inputId), res.errors[key][0]);
                });
                toast('✕ Error de validación en el servidor.');
            } else {
                toast('✕ ' + res.message);
            }
        }
    } catch (e) { 
        toast('✕ Error de conexión con el servidor'); 
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalContent;
    }
}

function showError(el, msg) {
    if (!el) return;
    el.classList.add('is-invalid');
    const fb = document.createElement('div');
    fb.className = 'invalid-feedback';
    fb.textContent = msg;
    el.parentNode.appendChild(fb);
    
    // Si es la cuadrícula de temas, resaltar los chips
    if (el.classList.contains('theme-grid')) {
        document.querySelectorAll('.theme-chip').forEach(c => c.classList.add('is-invalid'));
    }
}

function clearAllErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
}

let editingId = null;
function cancelEdit() {
    editingId = null;
    document.getElementById('nueva-propuesta').value = '';
    document.getElementById('art-propuesta').value = '';
    document.getElementById('tema-propuesta').value = '';
    document.getElementById('art-tipo').value = '';
    document.getElementById('tema-tipo').value = '';
    onArtTipo('');
    onTemaTipo('');
    document.querySelectorAll('.btn-primary').forEach(btn => { if (btn.textContent.includes('Actualizar')) btn.innerHTML = '+ Guardar'; });
}

async function refreshList() {
    try {
        const resp = await fetch('/mis-aportaciones');
        const data = await resp.json();
        
        // Filtrado por categoría
        const misGenerales = data.filter(a => !a.articulo && !a.eje_tematico);
        const arts = data.filter(a => a.articulo && !a.eje_tematico);
        const temas = data.filter(a => a.eje_tematico);
        
        // Actualizar badges y contadores
        document.getElementById('badge-total').textContent = misGenerales.length;
        document.getElementById('count-total').textContent = misGenerales.length + ' registros';
        
        document.getElementById('badge-art').textContent = arts.length;
        document.getElementById('count-art').textContent = arts.length + ' registros';
        
        document.getElementById('badge-tema').textContent = temas.length;
        document.getElementById('count-tema').textContent = temas.length + ' registros';

        // Renderizar listas
        renderList('list-mis', misGenerales, '📋', 'Sus aportaciones generales aparecerán aquí');
        renderList('list-art', arts, '⚖️', 'Sus aportaciones por artículo aparecerán aquí');
        renderList('list-tema', temas, '📊', 'Sus aportaciones por temática aparecerán aquí');
    } catch (e) { console.error(e); }
}

function renderList(id, items, icon, emptyMsg) {
    const container = document.getElementById(id);
    if (items.length === 0) {
        container.innerHTML = `<div class="empty-state"><div class="empty-state-icon">${icon}</div><div class="empty-state-title">Sin registros aún</div><div class="empty-state-sub">${emptyMsg}</div></div>`;
        return;
    }
    let html = '';
    items.forEach(a => {
        html += `<div class="card" style="margin: 12px 24px; padding: 16px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div style="font-size:11px; color:var(--c-accent); font-weight:700; text-transform:uppercase; margin-bottom:4px;">${a.tipo_solicitud} ${a.articulo ? '· Art. ' + a.articulo : ''} ${a.eje_tematico ? '· ' + a.eje_tematico : ''}</div>
                    <div style="font-size:13px; color:var(--c-text2); line-height:1.5;">${a.propuesta}</div>
                </div>
                <div style="display:flex; gap:8px;">
                    <button class="btn btn-ghost" style="padding:0 8px;" onclick="editAportacion('${a._id}', '${a.articulo ? 'articulo' : (a.eje_tematico ? 'tematico' : 'nueva')}', '${a.tipo_solicitud}', '${a.articulo || ''}', '${a.eje_tematico || ''}', '${a.propuesta.replace(/'/g, "\\'")}')">✎</button>
                </div>
            </div>
        </div>`;
    });
    container.innerHTML = html;
}

function editAportacion(id, type, solicitud, art, tema, propuesta) {
    editingId = id;
    if (tema) {
        goV('tema');
        selectedTema = tema;
        document.querySelectorAll('.theme-chip').forEach(c => c.classList.toggle('on', c.getAttribute('data-tema') === tema));
        document.getElementById('tema-tipo').value = solicitud;
        onTemaTipo(solicitud);
        setTimeout(() => {
            document.getElementById('tema-art-num').value = art || '';
            updateTemaArtPreview(art);
        }, 100);
        document.getElementById('tema-propuesta').value = propuesta;
    } else if (art) {
        goV('art');
        document.getElementById('art-tipo').value = solicitud;
        onArtTipo(solicitud);
        document.getElementById('art-num').value = art;
        updateArtPreview(art);
        document.getElementById('art-propuesta').value = propuesta;
    } else {
        goV('nueva');
        document.getElementById('nueva-tipo').value = solicitud;
        document.getElementById('nueva-propuesta').value = propuesta;
    }
    document.querySelectorAll('.btn-primary').forEach(btn => { if (btn.textContent.includes('Guardar')) btn.innerHTML = '✓ Actualizar'; });
    toast('Modo edición activado');
}

function filterRealTime(type) {
    const q = document.getElementById('search-' + type).value.toLowerCase();
    const container = document.getElementById('list-' + type);
    const cards = container.querySelectorAll('.card');
    let visibleCount = 0;

    // Eliminar mensaje previo de "no resultados" si existe
    const oldMsg = container.querySelector('.no-results-msg');
    if (oldMsg) oldMsg.remove();

    cards.forEach(c => {
        const text = c.textContent.toLowerCase();
        const isMatch = text.includes(q);
        c.style.display = isMatch ? 'block' : 'none';
        if (isMatch) visibleCount++;
    });

    // Si no hay resultados y hay texto en el buscador, mostrar mensaje
    if (visibleCount === 0 && q.length > 0 && cards.length > 0) {
        const msg = document.createElement('div');
        msg.className = 'empty-state no-results-msg';
        msg.innerHTML = `
            <div class="empty-state-icon">🔍</div>
            <div class="empty-state-title">No se encontraron resultados</div>
            <div class="empty-state-sub">No hay aportaciones que coincidan con "${q}"</div>
        `;
        container.appendChild(msg);
    }

    // Actualizar el contador de la vista actual
    const countEl = document.getElementById('count-' + (type === 'mis' ? 'total' : type));
    if (countEl) {
        const displayTotal = (visibleCount === 0 && q.length > 0) ? 0 : cards.length;
        countEl.innerHTML = `${visibleCount} de ${displayTotal} registros`;
    }
}

function doLogout() {
    fetch('{{ route('logout') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.redirect) {
            window.location.href = data.redirect;
        }
    })
    .catch(error => {
        console.error('Error logout:', error);
        window.location.href = '{{ route('bienvenida') }}';
    });
}

function filterGlobal(val) {
    const q = val.toLowerCase();
    
    if (q.length > 0 && !document.getElementById('view-mis').classList.contains('on')) {
        goV('mis');
    }

    ['mis', 'art', 'tema'].forEach(type => {
        const container = document.getElementById('list-' + type);
        const cards = container.querySelectorAll('.card');
        let visibleCount = 0;
        
        const oldMsg = container.querySelector('.no-results-msg');
        if (oldMsg) oldMsg.remove();

        cards.forEach(c => {
            const text = c.textContent.toLowerCase();
            const isMatch = text.includes(q);
            c.style.display = isMatch ? 'block' : 'none';
            if (isMatch) visibleCount++;
        });

        if (visibleCount === 0 && q.length > 0 && cards.length > 0) {
            const msg = document.createElement('div');
            msg.className = 'empty-state no-results-msg';
            msg.innerHTML = `
                <div class="empty-state-icon">🔍</div>
                <div class="empty-state-title">No se encontraron resultados</div>
                <div class="empty-state-sub">No hay aportaciones que coincidan con "${q}"</div>
            `;
            container.appendChild(msg);
        }

        const countEl = document.getElementById('count-' + (type === 'mis' ? 'total' : type));
        if (countEl) {
            const displayTotal = (visibleCount === 0 && q.length > 0) ? 0 : cards.length;
            countEl.innerHTML = `${visibleCount} de ${displayTotal} registros`;
        }
    });
}

// Inicialización
refreshList();
</script>
@endsection
