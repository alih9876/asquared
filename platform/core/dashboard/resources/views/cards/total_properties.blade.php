


<div class="col-lg-4 col-md-4 col-sm-8 col-12" style="padding-right: 0;">
    <a class="dashboard-stat dashboard-stat-v2" style="background-color: #e7505a; color: #fff; min-height: 300px; display: flex; flex-direction: column; justify-content: space-between; width: 100%; box-sizing: border-box;" href="{{env('APP_URL')}}/admin/real-estate/properties">
        <div class="visual">
            <i class="far fa-file-alt" style="opacity: .1;"></i>
        </div>
        <div class="details" style="flex-grow: 1; display: flex; flex-direction: column; justify-content: space-around; padding: 10px 0; width: 100%;">
            <div class="number">
                <span data-counter="counterup" data-value="{{ $totalProperties }}">0</span>
            </div>
            <div class="desc">Total Properties</div>
            <div class="number">
                <span data-counter="counterup" data-value="{{ $activeProperties }}">0</span>
            </div>
            <div class="desc">Active Properties</div>
            <div class="number">
                <span data-counter="counterup" data-value="{{ $inactiveProperties }}">0</span>
            </div>
            <div class="desc">Inactive Properties</div>
        </div>
    </a>
</div>
