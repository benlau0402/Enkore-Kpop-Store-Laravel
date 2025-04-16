<table class="table table-bordered">
  <thead>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Address</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($customers as $customer)
    <tr>
      <td>{{ $customer->name }}</td>
      <td>{{ $customer->email }}</td>
      <td>{{ $customer->phone }}</td>
      <td>{{ $customer->address }}</td>
      <td>
        <button class="btn btn-primary btn-sm" onclick="openEditForm('{{ $customer->id }}', '{{ $customer->name }}', '{{ $customer->email }}', '{{ $customer->phone }}', '{{ $customer->address }}')"> Edit </button>
        <form action="{{ route('users.destroy', $customer->id) }}" method="POST" style="display:inline;">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')"> Delete </button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@if ($customers instanceof \Illuminate\Pagination\LengthAwarePaginator)
<div class="mt-3 d-flex justify-content-end">
  {!! $customers->withQueryString()->links('pagination::bootstrap-4') !!}
</div>
@endif