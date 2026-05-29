{{-- resources/views/admin/roles/index.blade.php --}}
@foreach($roles as $role)
<tr>
    <td>{{ $role->name }}</td>
    <td>{{ $role->description }}</td>
    <td>{{ $role->users_count ?? 0 }} user</td>
    <td>
        <div class="btn-group">
            <!-- Link untuk atur permissions -->
            <a href="{{ route('admin.roles.permissions.edit', $role->id) }}" 
               class="btn btn-sm btn-warning">
                <i class="fas fa-user-shield"></i> Atur Hak Akses
            </a>
            
            <!-- Atau tambah di User Management -->
        </div>
    </td>
</tr>
@endforeach