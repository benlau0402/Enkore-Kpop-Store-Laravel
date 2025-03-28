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

                    {{-- Password Section --}}
                    <br>
                    <br>
                    <tr>
                        <td colspan="2" style="padding-top: 20px;">
                            <h3 style="margin-bottom: 10px;">Change Password (Optional)</h3>
                            <p style="color: #555; font-size: 0.9em; margin-bottom: 10px;">
                                If you do not wish to change your password, leave these fields blank.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td>Current Password:</td>
                        <td>
                            <input name="current_password" type="password">
                            {{-- never display the hashed password; user re-enters it here. --}}
                        </td>
                    </tr>

                    <tr>
                        <td>New Password:</td>
                        <td>
                            <input name="new_password" type="password">
                        </td>
                    </tr>
                    
                    <tr>
                        <td>Confirm New Password:</td>
                        <td>
                            <input name="new_password_confirmation" type="password">
                        </td>
                    </tr>
                </table>
                <button type="submit" style="margin-top: 15px;">Update</button>
            </form>
        </div>
    </div>
</article>

<x-footer />