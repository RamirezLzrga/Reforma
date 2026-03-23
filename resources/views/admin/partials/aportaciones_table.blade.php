@forelse($all_aportaciones as $ap)
<tr>
    <td class="td-mono">{{ substr($ap->_id, -6) }}</td>
    <td class="td-bold">{{ $ap->user_name }}</td>
    <td><span class="badge {{ $ap->sector == 'Alumnado' ? 'badge-teal' : ($ap->sector == 'Profesorado' ? 'badge-navy' : 'badge-gold') }}">{{ $ap->sector }}</span></td>
    <td>{{ $ap->tipo_solicitud }}</td>
    <td style="color:var(--tx2)">{{ $ap->eje_tematico ?? ($ap->articulo ? 'Art. '.$ap->articulo : 'General') }}</td>
    <td style="color:var(--tx3)">{{ $ap->created_at->format('d/m/Y') }}</td>
    <td>
        @php
            $status = $ap->status ?? 'Pendiente';
            $badgeClass = 'badge-violet'; // Default para Pendiente
            if($status == 'Aprobada') $badgeClass = 'badge-teal';
            if($status == 'Rechazada') $badgeClass = 'badge-rose';
        @endphp
        <span class="badge {{ $badgeClass }}">{{ $status }}</span>
    </td>
    <td>
        <div style="display:flex;gap:5px">
            @if(($ap->status ?? 'Pendiente') !== 'Aprobada')
                <button class="btn btn-success btn-sm" onclick="updateStatus('{{ $ap->_id }}', 'Aprobada')" title="Aprobar">✓</button>
            @endif
            <button class="btn btn-danger btn-sm" onclick="confirmDelete('{{ $ap->_id }}')" title="Eliminar">🗑️</button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" style="text-align: center; padding: 48px 24px;">
        <div class="empty">
            <div class="empty-ico">🔍</div>
            <div class="empty-title">Sin resultados</div>
            <div class="empty-sub">No encontramos aportaciones que coincidan con tu búsqueda.</div>
        </div>
    </td>
</tr>
@endforelse
