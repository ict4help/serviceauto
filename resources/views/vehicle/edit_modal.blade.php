<!-- Shared Vehicle Edit Modal -->
<div class="modal fade" id="editVehicleModal" tabindex="-1" aria-labelledby="editVehicleLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-scrollable">
		<div class="modal-content">
			<form enctype="multipart/form-data" method="POST" id="editVehicleForm" action="{{ route('vehicle.update', $vehicle->id) }}">
				@csrf
				@method('PUT')
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="editVehicleLabel">
						<i class="bi bi-car-front-fill"></i> {{ __('general.Vehicle') }} | {{ __('general.Edit') }}
					</h1>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="shadow p-2 text-start px-4">
						<div class="row">
							<div class="col-sm-12 mb-4">
								<label class="input-group mb-1" for="clientID">{{ __('general.Client') }}</label>
								<select class="form-select" name="client_id" id="clientID" required>
									@foreach(App\Models\User::active()->role('Client')->get() as $client)
										<option value="{{ $client->id }}"
											@if($client->id == $vehicle->clientName->id) selected @endif>
											{{ $client->name }} - {{ $client->username }}
										</option>
									@endforeach
								</select>
							</div>
							<div class="col-sm-6 mb-2">
								<label class="input-group mb-1" for="vehicleBrand">{{ __('general.Brand') }}</label>
								<input type="text" maxlength="45" name="brand" id="vehicleBrand" class="form-control" required placeholder="max. 45 char.">
							</div>
							<div class="col-sm-6 mb-2">
								<label class="input-group mb-1" for="vehicleModel">{{ __('general.Model') }}</label>
								<input type="text" maxlength="45" name="model" id="vehicleModel" class="form-control" required placeholder="max. 45 char.">
							</div>
							<div class="col-sm-6 mb-4">
								<label class="input-group mb-1" for="vehicleYear">{{ __('general.Year') }}</label>
								<input type="number" maxlength="4" name="year" id="vehicleYear" class="form-control" required placeholder="max. 4 char.">
							</div>
							<div class="col-sm-6 mb-4">
								<label class="input-group mb-1" for="vehicleVIN">{{ __('general.VIN') }}</label>
								<input type="text" maxlength="45" name="vin" id="vehicleVIN" class="form-control" required placeholder="max. 45 char.">
							</div>
							<div class="col-sm-6 mb-4">
								<label class="input-group mb-1" for="vehiclePlate">{{ __('general.Plate') }}</label>
								<input type="text" maxlength="45" name="plate" id="vehiclePlate" class="form-control" required placeholder="max. 45 char.">
							</div>
							<div class="col-sm-6 mb-4">
								<label class="input-group mb-1" for="vehicleStatus">{{ __('general.Status') }}</label>
								<select class="form-select" name="status" id="vehicleStatus" required>
									@php
				                        $status1 = ['Active', 'Inactive'];
				                    @endphp
				                    @foreach ($status1 as $status)
				                        <option value="{{ $status }}" {{ $vehicle->status === $status ? 'selected' : '' }}>
				                            {{ __('general.' . $status) }}
				                        </option>
				                    @endforeach 
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-sm btn-success">{{ __('general.Submit') }}</button>
					<button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">{{ __('general.Cancel') }}</button>
				</div>
			</form>
		</div>
	</div>
</div>
