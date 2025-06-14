

{{-- <div class="col-md-6 col-sm-6 col-12 widget_item">
    <div class="portlet light bordered portlet-no-padding">
        <div class="portlet-title">
            <div class="caption">
                <i class="fas fa-history font-dark" style="font-weight: 700;"></i>
                <span class="caption-subject font-dark">Popular Projects</span>
            </div>
        </div>
        <div class="portlet-body widget-content scroll-table">
            @if ($roleUserCounts->count() > 0)
                <div class="table-scroll-container" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-striped">
                        <thead style="position: sticky; top: 0; background-color: #f8f8f8; z-index: 1;">
                            <tr>
                                <th>Role Name</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roleUserCounts as $roleCount)
                                <tr>
                                    <td>{{ $roleCount->role_name }}</td>
                                    <td>{{ $roleCount->user_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                 @include('core/dashboard::partials.no-data')
            @endif
        </div>
    </div>
</div> --}}



<div class="col-md-6 col-sm-6 col-12 widget_item">
    <div class="portlet light bordered portlet-no-padding">
        <div class="portlet-title">
            <div class="caption">
                <i class="fas fa-history font-dark" style="font-weight: 700;"></i>
                <span class="caption-subject font-dark">Popular Projects</span>
            </div>
        </div>
        <div class="portlet-body widget-content scroll-table">
            @if ($popularProjects->count() > 0)
                <div class="table-scroll-container" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-striped">
                        <thead style="position: sticky; top: 0; background-color: #f8f8f8; z-index: 1;">
                            <tr>
                                <th>Project Name</th>
                                <th>No. Of Leads</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($popularProjects as $project)
                                <tr>
                                    <td>{{ $project->name }}</td>
                                    <td>{{ $project->consult_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                @include('core/dashboard::partials.no-data')
            @endif
        </div>
    </div>
</div>

