


<div class="col-lg-4 col-md-4 col-sm-8 col-12" style="padding-right: 0;">
    <a class="dashboard-stat dashboard-stat-v2" style="background-color: #8e44ad; color: #fff; min-height: 300px; display: flex; flex-direction: column; justify-content: space-between; width: 100%; box-sizing: border-box;" href="{{env('APP_URL')}}/admin/real-estate/projects">
        <div class="visual">
            <i class="far fa-file-alt" style="opacity: .1;"></i>
        </div>
        <div class="details" style="flex-grow: 1; display: flex; flex-direction: column; justify-content: space-around; padding: 10px 0; width: 100%;">
            <div class="number">
                <span data-counter="counterup" data-value="{{ $totalProjects }}">0</span>
            </div>
            <div class="desc">Total Projects</div>
            <div class="number">
                <span data-counter="counterup" data-value="{{ $activeProjects }}">0</span>
            </div>
            <div class="desc">Active Projects</div>
            <div class="number">
                <span data-counter="counterup" data-value="{{ $inactiveProjects }}">0</span>
            </div>
            <div class="desc">Inactive Projects</div>
        </div>
    </a>
</div>