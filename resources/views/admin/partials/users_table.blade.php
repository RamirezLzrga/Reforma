@forelse($all_users as $u)
<tr>
    <td class="td-bold">{{ $u->name }}</td>
    <td><span class="badge {{ $u->sector == 'Alumnado' ? 'badge-teal' : ($u->sector == 'Profesorado' ? 'badge-navy' : 'badge-gold') }}">{{ $u->sector }}</span></td>
    <td style="color:var(--tx3);font-size:12px">{{ $u->email }}</td>
    <td style="color:var(--tx3)">{{ $u->created_at->format('d/m/Y') }}</td>
    <td><span class="badge badge-teal">Activo</span></td>
</tr>
@empty
<tr>
    <td colspan="5" style="text-align: center; padding: 48px 24px;">
        <div class="empty">
            <div class="empty-ico">👥</div>
            <div class="empty-title">Sin resultados</div>
            <div class="empty-sub">No encontramos usuarios que coincidan con tu búsqueda.</div>
        </div>
    </td>
</tr>
@endforelse
