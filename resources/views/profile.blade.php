<x-header />

<article>
    <div class="profile-con">
        <div class="profile-con-sec1">
            <h1>Profile</h1>

            {{-- Show success message if any --}}
            @if(session('success'))
                <div style="color: green; text-align: center; margin-bottom: 10px;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Show error messages if any --}}
            @if ($errors->any())
                <div style="color: red; text-align: center; margin-bottom: 10px;">
                    <ul style="list-style: none; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                         @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <table>
                    <tr>
                        <td>Name:</td>
                        <td>
                            <input name="name" type="text" value="{{ old('name', $user->name) }}">
                        </td>
                    </tr>

                    <tr>
                        <td>Email:</td>
                        <td>
                            <input name="email" type="email" value="{{ old('email', $user->email) }}">
                        </td>
                    </tr>

                    <tr>
                        <td>Phone Number:</td>
                        <td>
                            <input name="phone" type="text" value="{{ old('phone', $user->phone) }}">
                        </td>
                    </tr>

                    <tr>
                        <td>Address:</td>
                        <td>
                            <input name="address" type="text" value="{{ old('address', $user->address) }}">
                        </td>
                    </tr>
                </table>
                <button type="submit">Update</button>
            </form>
        </div>
    </div>
</article>

<x-footer />