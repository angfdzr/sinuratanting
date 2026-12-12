<div class="container-fluid bg-dark px-5 d-none d-lg-block">
    <div class="row gx-0">
        <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <small class="me-3 text-light"><i
                        class="fa fa-map-marker-alt me-2"></i>{{ $dataContact->address }}</small>
                <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>{{ $dataContact->main_phone }}</small>
                <small class="text-light"><i class="fa fa-envelope-open me-2"></i>{{ $dataContact->email }}</small>
            </div>
        </div>
        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                @foreach ($dataSosmed as $item)
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="{{ $item->link }}"
                        target="_blank" rel="noopener noreferrer">
                        <i class="{{ $item->icon }} fw-normal"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
