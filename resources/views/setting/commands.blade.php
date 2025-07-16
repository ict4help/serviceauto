<div class="row justify-content-center">
    <div class="col-12">
        <div class="card p-4 mb-4 border-left-secondary shadow">
            <div class="h4 p-2 text-secondary text-center border-bottom border-danger">Artisan Commands</div>
            <div class="row">
                <div class="col-sm-12 mb-2">
                    <form action="{{ route('cacheclear') }}" method="post" enctype="multipart/form-data" class="inline no-change-detection">
                        @csrf
                        <label class="form-label" for="cacheClear">Cache & Lang Cache Clear:</label>
                        <button type="submit" class="btn btn-sm btn-secondary form-control">Action</button>
                    </form>
                </div>
                <div class="col-sm-12 mb-2">
                    <form action="{{ route('configclear') }}" method="post" enctype="multipart/form-data" class="inline no-change-detection">
                        @csrf
                        <label class="form-label" for="configClear">Config Clear:</label>
                        <button type="submit" class="btn btn-sm btn-secondary form-control">Action</button>
                    </form>
                </div>
                <div class="col-sm-12 mb-2">
                    <form action="{{ route('viewclear') }}" method="post" enctype="multipart/form-data" class="inline no-change-detection">
                        @csrf
                        <label class="form-label" for="configClear">Views Clear:</label>
                        <button type="submit" class="btn btn-sm btn-secondary form-control">Action</button>
                    </form>
                </div>
                <div class="col-sm-12 mb-2">
                    <form action="{{ route('composer-dump-autoload') }}" method="post" enctype="multipart/form-data" class="inline no-change-detection">
                        @csrf
                        <label class="form-label" for="composerDumpAutoload">Dump-Autoload:</label>
                        <button type="submit" class="btn btn-sm btn-secondary form-control">Action</button>
                    </form>
                </div>
                <div class="col-sm-12 mb-2">
                    <form action="{{ route('routeclear') }}" method="post" enctype="multipart/form-data" class="inline no-change-detection">
                        @csrf
                        <label class="form-label" for="routeClear">Route Clear:</label>
                        <button type="submit" class="btn btn-sm btn-secondary form-control">Action</button>
                    </form>
                </div>
                <div class="col-sm-12 mb-2">
                    <form action="{{ route('keygenerate') }}" method="post" enctype="multipart/form-data" class="inline no-change-detection">
                        @csrf
                        <label class="form-label" for="keyGenerate">Key Generate:</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Keygenerate_Information') }}"></i></span>
                        <div class="input-group">
                            <button type="submit" class="btn btn-sm btn-secondary form-control" style="height: 2rem">Action</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>