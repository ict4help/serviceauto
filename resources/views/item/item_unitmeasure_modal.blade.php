<!-- Modal -->
<div class="modal fade" id="unitMeasureModal" tabindex="-1" aria-labelledby="unitMeasureModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="unitMeasureModalLabel">{{ __('general.UnitMeasure') }} | {{ __('general.Create') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form enctype="multipart/form-data" method="POST" action="{{ route('itemUnitMeasure.store') }}">
        @csrf
            
        <div class="text-start">
            <div class="row">
                <div class="col-sm-6 mb-2">
                    <label class="input-group mb-1" for="unitMeasureName">{{ __('general.Name') }}</label>
                    <input type="text" name="name" id="unitMeasureName" class="form-control" aria-label="unitMeasureName" placeholder="{{ __('general.UnitOfMeasure') }}" required>
                </div>

                <div class="col-sm-6 mb-4">
                    <label class="input-group mb-1" for="unitMeasureStatus">{{ __('general.Status') }}</label>
                    <select class="form-select" name="status" id="unitMeasureStatus" aria-label="unitMeasureStatus" required>
                        <option value="Active">{{ __('general.Active') }}</option>
                        <option value="Inactive">{{ __('general.Inactive') }}</option>
                    </select>
                </div>
            </div>
        </div><hr>

                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
                <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
                <!-- <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->

        </form>
      </div>
    </div>
  </div>
</div>
