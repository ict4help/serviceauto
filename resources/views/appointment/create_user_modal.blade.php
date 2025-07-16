<!-- Modal -->
<div class="modal fade" id="createAppointmentModal" tabindex="-1" aria-labelledby="createAppointmentModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-scrollable">
		<div class="modal-content">
			<form enctype="multipart/form-data" method="POST" action="{{ route('appointment.store') }}">
				@csrf
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="createAppointmentModalLabel"><i class="bi bi-calendar3-fill"></i> {{ __('general.Appointment')}} |  {{ $date ?? '' }}</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">			
				<div class="shadow p-2 text-start px-4">
				    <div class="text-start">
				        <div class="row">
				        	<div class="col-sm-12 mb-4" id="clientVechicle">
				                <label class="input-group mb-1" for="companyID">{{ __('general.Company') }}</label>
				                <select class="form-select" name="company_id" id="companyID" aria-label="companyID" required="true">
				                    <option value="" disabled selected>{{ __('general.Select') }}</option>
				                    @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
				                </select>
				            </div>
				            
				            <div class="col-sm-12 mb-4">
				                <label class="input-group mb-1" for="appointmentDate">{{ __('general.Date') }}</label>
				                <input type="text" name="appointment_date" value="{{ $date ?? '' }}" id="appointmentDate" class="form-control" aria-label="appointmentDate" disabled>
				            </div>

				            <div class="col-sm-12 mb-4">
				                <label class="input-group mb-1" for="appointmentTime">{{ __('general.Time') }}</label>
				                <input type="time" class="form-control" name="appointment_time" id="appointmentTime" aria-label="appointmentTime" disabled>
				            </div>

				            <div class="col-sm-12 mb-4">
				                <label class="input-group mb-1" for="appointmentTimeEnd">{{ __('general.Time') }} {{ __('general.End') }}</label>
				                <input type="time" class="form-control" name="appointment_time_end" id="appointmentTimeEnd" aria-label="appointmentTimeEnd" disabled>
				            </div>

				            <div class="col-sm-12 mb-4">
				                <label class="input-group mb-1" for="clientID">{{ __('general.Client') }}</label>
				                <select class="form-select" name="client_id" id="clientID" aria-label="clientID" disabled>
				                    <option value="" disabled selected>{{ __('Select...') }}</option>
				                    @foreach($clients as $client) <option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach
				                </select>
				            </div>
				            
				            <div class="col-sm-12 mb-4" id="clientVechicle">
				                <label class="input-group mb-1" for="vehicleID">{{ __('general.Vehicle') }}</label>
				                <select class="form-select" name="vehicle_id" id="vehicleID" aria-label="vehicleID" disabled="true">
				                    <option value="">{{ __('Select an option...') }}</option>
				                </select>
				            </div>

				            <div class="col-sm-12 mb-4">
				                <label class="input-group mb-1" for="mechanicID">{{ __('general.Mechanic') }}</label>
				                <select class="form-select" name="mechanic_id" id="mechanicID" aria-label="mechanicID" disabled>
				                    <option value="" disabled selected>{{ __('Select...') }}</option>
				                    @foreach($mechanics as $mechanic) <option value="{{ $mechanic->id }}">{{ $mechanic->name }}</option>@endforeach
				                </select>
				            </div>

				            <div class="col-sm-12 mb-4">
		                        <label class="input-group mb-1" for="statusAppointment">{{ __('general.Status') }}</label>
		                        <select class="form-select" name="status" id="statusAppointment" aria-label="statusAppointment" disabled="true">
		                            <option value="Active">{{ __('general.Active') }}</option>
		                            <option value="Inactive">{{ __('general.Inactive') }}</option>
		                        </select>
		                    </div>		            

				            <div class="col-sm-12 mb-4">
		                        <label class="input-group mb-1" for="appointmentNote">{{ __('general.Notes') }}</label>
		                        <textarea type="textarea" name="note" maxlength="1000" id="appointmentNote" class="form-control" aria-label="appointmentNote" rows="7" disabled></textarea>
		                    </div>
				        </div>
				    </div>
				</div>
			</div>
			<div class="modal-footer">
				<!-- <button type="submit" class="btn btn-sm btn-success" name="submit">{{ __('general.Submit') }}</button> -->
				<button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">{{ __('general.Cancel') }}</button>
			</div>
			</form>
		</div>
	</div>
</div>