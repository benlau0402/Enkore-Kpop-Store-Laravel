<table class="table table-bordered">
  <thead>
    <tr>
      <th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($admins as $admin)
      @if ($admin->name !== 'SuperAdmin') <!-- Exclude SuperAdmin -->
        <tr>
          <td>{{ $admin->name }}</td>
          <td>{{ $admin->email }}</td>
          <td>{{ $admin->phone }}</td>
          <td>{{ $admin->address }}</td>
          <td>
            @if ($admin->id !== auth()->user()->id)
              <button class="btn btn-primary btn-sm" onclick="openEditForm('{{ $admin->id }}', '{{ $admin->name }}', '{{ $admin->email }}', '{{ $admin->phone }}', '{{ $admin->address }}')">✒</button>
              <form action="{{ route('users.destroy', $admin->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">🚮</button>
              </form>
            @else
              <span class="text-muted">N/A</span>
            @endif
          </td>
        </tr>
      @endif
    @endforeach
  </tbody>
</table>

@if ($admins instanceof \Illuminate\Pagination\LengthAwarePaginator)
  <div class="mt-3 d-flex justify-content-end">
    {!! $admins->withQueryString()->links('pagination::bootstrap-4') !!}
  </div>
@endif