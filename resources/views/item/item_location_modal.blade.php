<!-- Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="groupModalLabel">{{ __('general.Location') }} | {{ __('general.Create') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form enctype="multipart/form-data" method="POST" action="{{ route('itemLocation.store') }}">
        @csrf
            
        <div class="text-start">
            <div class="row">
                <div class="col-sm-12 mb-2">
                <label class="input-itemlocation mb-1" for="itemLocationName">{{ __('general.Name') }}</label>
                <input type="text" name="name" id="itemLocationName" class="form-control" aria-label="itemLocationName" required>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-itemlocation mb-1" for="statusItemLocation">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItemLocation" aria-label="statusItemLocation" required>
                    @php $status1 = ['Active', 'Inactive']; @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $itemlocation->status === $status ? 'selected' : '' }}>{{ __('general.' .$status) }}</option>
                    @endforeach            
                </select>
            </div>

            </div>
        </div>

                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        </form>
      </div>
    </div>
  </div>
</div>
