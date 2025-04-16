<table class="table table-bordered">
  <thead>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($staffs as $staff)
    <tr>
      <td>{{ $staff->name }}</td>
      <td>{{ $staff->email }}</td>
      <td>{{ $staff->phone }}</td>
      <td>{{ $staff->role }}</td>
      <td>
        <button class="btn btn-primary btn-sm" onclick="openEditForm('{{ $staff->id }}', '{{ $staff->name }}', '{{ $staff->email }}', '{{ $staff->phone }}', '{{ $staff->address }}', '{{ $staff->role }}')"> Edit </button>
        <form action="{{ route('users.destroy', $staff->id) }}" method="POST" style="display:inline;">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')"> Delete </button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@if ($staffs instanceof \Illuminate\Pagination\LengthAwarePaginator)
<div class="mt-3 d-flex justify-content-end">
  {!! $staffs->withQueryString()->links('pagination::bootstrap-4') !!}
</div>
@endif