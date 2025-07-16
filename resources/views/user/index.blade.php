@extends('layouts.app')

@section('content')

<title>{{ __('general.User') }}  {{ __('general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-people-fill"></i> {{ __('general.Users')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end">
            <a href="{{route('user.create')}}">
                <span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }}</b>
            </a>
        </button>
    </div><hr>

    <div class="p-3">
        <table id="exampleUser" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($users) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.UserName') }}</th>
                    <th>{{ __('general.Email') }}</th>
                    <th>{{ __('general.Role') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($users) > 0)
                    @foreach ($users as $user)                        
                        <tr data-entry-id="{{ $user->id }}">
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ __('general.' . $user->role_id) }}</td>
                            <td>{{ __('general.' . $user->status) }}</td>
                            <td>{!! $user->createduserName['name'] ?? 'System'!!}</td>
                            <td>{!! $user->updateduserName['name'] ?? 'System'!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('user.show',[$user->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('user.edit',[$user->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconview }}"></div></img></a>
                                    <form method="POST" action="{{ route('user.destroy',[$user->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                </div>
                            </td>
                        </tr>                                                               
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('javascripts')
<script type="text/javascript" >

    $('#exampleUser').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 50, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    order: [[1, 'asc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-user-btn');

    editButtons.forEach(btn => {
        new bootstrap.Tooltip(btn); // We added this to show the tooltip Edit on the button because is already one data-bs-toggle="modal" and can't be used twice with data-bs-toggle="tooltip"

        btn.addEventListener('click', function () {
            // Set form action
            document.getElementById('editUserForm').action = this.dataset.route;

            // Set input values
            document.getElementById('userName').value = this.dataset.name;
            document.getElementById('userUserName').value = this.dataset.username;
            document.getElementById('userEmail').value = this.dataset.email;
            document.getElementById('userPassword').value = this.dataset.password;
            document.getElementById('roleId').value = this.dataset.role_id;
            document.getElementById('userStatus').value = this.dataset.status;
        });
    });
});
</script>

<!-- Prevent typing space under input field -->
<!-- This is for one element -->
<!-- <script>
  document.getElementById('userPassword').addEventListener('keypress', function (e) {
    if (e.key === ' ') {
      e.preventDefault();
    }
  });
</script> -->
<script>
  ['userUserName', 'userEmail', 'userPassword'].forEach(function(id) {
    document.getElementById(id).addEventListener('keypress', function(e) {
      if (e.key === ' ') {
        e.preventDefault();
      }
    });
  });
</script>

<!-- <script>
// Open the modal and avoid autofill the password in the input - autocomplete="new-password" gets ignored on modal
const modalEl = document.getElementById('editUserModal');
modalEl.addEventListener('shown.bs.modal', () => {
    const passwordInput = document.getElementById('userPassword');
    if (passwordInput) {
        passwordInput.value = ''; // Clear autofill
    }
});
</script> -->

<script>
// Block edit specific users on modal and open the modal manually
document.addEventListener("DOMContentLoaded", function () {
    // Block modal for specific usernames
    const blockedUsernames = ["admin", "user", "office", "client", "mechanic"];
    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    const blockedUserAlert = @json(__('general.Edit_Blocked_User'));

    document.querySelectorAll(".edit-user-btn").forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const username = this.getAttribute("data-username")?.toLowerCase();

            if (blockedUsernames.includes(username)) {
                const message = blockedUserAlert.replace(':username', username);
                alert(message);
                // alert(`You cannot edit the "${username}" user.`);
                return;
            }

            // Manually show the modal
            editModal.show();
        });
    });
    document.getElementById('editUserModal')?.addEventListener('shown.bs.modal', () => {
        // Clear password autofill on modal show
        const passwordInput = document.getElementById('userPassword');
        if (passwordInput) {
            passwordInput.value = '';
        }
    });
});
</script>



@endsection