<!-- Place this outside the modal to trap browser autofill -->
<input type="password" name="fake_password" style="display:none;">

<!-- Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="exampleUserEdit" aria-hidden="true">
	<div class="modal-dialog modal-dialog-scrollable">
		<div class="modal-content">
			<form enctype="multipart/form-data" method="POST" id="editUserForm" action="{{ route('user.update', $user->id) }}" autocomplete="off"><!-- We use autocomplete to avoid autofill the password in the input - autocomplete="new-password" gets ignored on modal -->
			    @csrf
			    @method('PUT')
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="exampleUserEdit"><i class="bi bi-people-fill"></i> {{ __('general.User')}} | {{ __('general.Edit') }}</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="shadow p-2 text-start px-4">
					    <div class="text-start">
					        <div class="row">
					            <div class="col-sm-6 mb-4">
					                <label class="input-group mb-1" for="userName">{{ __('general.Name') }}</label>
					                <input type="text" name="name" value="{{$user->name}}" minlength="6" maxlength="45" id="userName" class="form-control" aria-label="userName" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('general.Only_Letters_Allowed') }}" required>
					            </div>

					            <div class="col-sm-6 mb-4">
					                <label class="input-group mb-1" for="userUserName">{{ __('general.UserName') }}</label>
					                <input type="text" name="username" minlength="6" maxlength="10" value="{{$user->username}}" id="userUserName" class="form-control" aria-label="userUserName" pattern="^[a-z]+$" oninput="this.value = this.value.toLowerCase().replace(/[^a-z]/g, '')" placeholder="{{ __('general.One_Lower_Word_Only') }}" required>
					            </div>

					            <div class="col-sm-6 mb-4">
					                <label class="input-group mb-1" for="userEmail">{{ __('general.Email') }}</label>
					                <input type="text" name="email" minlength="6" maxlength="45" value="{{$user->email}}" id="userEmail" class="form-control" aria-label="userEmail" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" placeholder="{{ __('general.One_Lower_Word_Only') }}" required>
					            </div>

					            <div class="col-sm-6 mb-4">
					                <label class="input-group mb-1" for="userPassword">{{ __('general.Password') }}</label>
					                <input type="password" name="password" minlength="6" maxlength="20" id="userPassword" class="form-control" aria-label="userPassword" autocomplete="new-password" placeholder="{{ __('general.Leave_Blank') }}">
					            </div>

					            <div class="col-sm-6 mb-4">
					                <label class="input-group mb-1" for="roleId">{{ __('general.Role') }}</label>
					                <select class="form-select" name="role_id" id="roleId" aria-label="roleId" pattern="^\S+$" title="{{ __('general.One_Word') }}" required>
					                	@php
										    $roles = ['Admin', 'Office', 'Mechanic', 'Client', 'Vendor', 'User'];
										@endphp
					                	@foreach ($roles as $role)
								            <option value="{{ $role }}" {{ $user->role_id === $role ? 'selected' : '' }}>{{ __($role) }}</option>
								        @endforeach            
					                </select>
					            </div>

					            <div class="col-sm-6 mb-4">
					                <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
					                <select class="form-select" name="status" id="userStatus" aria-label="userStatus" required>
					                	@php
										    $status1 = ['Active', 'Inactive'];
										@endphp
					                	@foreach ($status1 as $status)
								            <option value="{{ $status }}" {{ $user->status === $status ? 'selected' : '' }}>{{ __('general.' . $status) }}</option>
								        @endforeach            
					                </select>
					            </div>
					        </div>
					    </div>
				            <!-- <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
				            <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->			    
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-sm btn-success" name="submit">{{ __('general.Submit') }}</button>
					<button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">{{ __('general.Cancel') }}</button>
				</div>
			</form>
		</div>
	</div>
</div>