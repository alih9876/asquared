

  <div class="col-md-6 col-sm-6 col-12 widget_item" id="widget_audit_logs" data-url="http://localhost:8000/admin/audit-logs/widgets/activities">
              <div class="portlet light bordered portlet-no-padding ">
                  <div class="portlet-title">
                      <div class="caption">
                          <i class="fas fa-history font-dark" style="font-weight: 700;"></i>
                          <span class="caption-subject font-dark">Activities Logs</span>
                      </div>
                      {{-- <div class="tools">
          <a href="#" class="expand" data-toggle="tooltip" title="Collapse/Expand" data-state="collapse"></a>
          <a href="#" class="reload" data-toggle="tooltip" title="Reload"></a>
          <a href="#" class="fullscreen" data-toggle="tooltip" data-original-title="Full screen" title="Full screen"> </a>
          <a href="#" class="remove" data-toggle="tooltip" title="Hide"></a>
      </div>             --}}
    </div>
                  <div class="portlet-body  widget-content scroll-table ">
                        @if ($recentLogs->count() > 0)
    <div class="scroller">
        <ul class="item-list padding">
             @foreach ($recentLogs as $history)
                <li>
                    <span class="log-icon log-icon-{{ $history->type }}"></span>
                    <span>
                        @if ($history->user->id)
                            <a href="{{ route('user.profile.view', $history->user->id) }}">{{ $history->user->getFullName() }}</a>
                        @else
                            <span>{{ trans('plugins/audit-log::history.system') }}</span>
                        @endif
                        @if (Lang::has('plugins/audit-log::history.' . $history->action)) {{ trans('plugins/audit-log::history.' . $history->action) }} @else {{ $history->action }} @endif
                        @if ($history->module)
                            @if (Lang::has('plugins/audit-log::history.' . $history->module)) {{ trans('plugins/audit-log::history.' . $history->module) }} @else {{ $history->module }} @endif
                        @endif
                        @if ($history->reference_name)
                            @if (empty($history->user) || $history->user->getFullName() != $history->reference_name)
                                "{{ Str::limit($history->reference_name, 40) }}"
                            @endif
                        @endif
                        .
                    </span>
                    <span class="small italic">{{ Carbon\Carbon::parse($history->created_at)->diffForHumans() }} </span>
                    <span>(<a href="https://whatismyipaddress.com/ip/{{ $history->ip_address }}" target="_blank" title="{{ $history->ip_address }}">{{ $history->ip_address }}</a>)</span>
                </li>
             @endforeach
        </ul>
    </div>
@else
    @include('core/dashboard::partials.no-data')
@endif


                  </div>
              </div>
</div>


