<form action="{{ route('public.projects')}}" method="post" id="ps-form">
   <div class="srow row">
    @csrf
    <div class="col-md-3 search">
        <input autocomplete="off" type="text" class="form-control fprojects" name="k" value="{{ request()->input('k') }}" placeholder="Community or Tower" id="txtkey">
        <i class="fas fa-search"></i>
        <div class="location-suggest">
                                    <ul id="location-list">
                                    </ul>
                                </div>
    </div>
        <div class="col-md-2 sdd" id="ptype">
            <label class="s-label">Project Type</label>
            
            <select name="type" id="filter-ptype" class="form-control">
                <option value="">Any</option>
                @foreach($categories as $id=>$category)
                <option value="{{ $id }}" @if (request()->input('property_type') ==  $id ) selected @endif > {{ $category }}</option>
               @endforeach
           </select>
           <i class="fas fa-chevron-down cv-down"></i>
       </div>
       <input type="hidden" name="sort_by"  id="sort_by" value="{{request()->input('sort_by')}}">
       <div class="col-md-2 sdd"  id="pbedroom">
        <label class="s-label">Bedrooms</label>
        <select name="bedrooms"  id="filter-pbedroom" class="form-control">
            <option value="">Any</option>
            <option @if (request()->input('bedrooms') == '0') selected @endif  value="0">Studio</option>
            <option @if (request()->input('bedrooms') == '1') selected @endif  value="1">1 Bedroom</option>
            <option @if (request()->input('bedrooms') == '2') selected @endif  value="2">2 Bedroom</option>
            <option @if (request()->input('bedrooms') == '3') selected @endif  value="3">3 Bedroom</option>
            <option  @if (request()->input('bedrooms') == '4') selected @endif value="4">4 Bedroom</option>
            <option @if (request()->input('bedrooms') == '5') selected @endif  value="5">5 Bedroom</option>
        </select>
        <i class="fas fa-chevron-down cv-down"></i>
    </div>
    <div class="col-md-2 sdd" id="ppossess">
        <label class="s-label">Posession Date</label>
        <select name="posession"  id="filter-ppossess" class="form-control">
            <option value="">Completed</option>
            @for($i = 2021; $i < 2029; $i++)
            <option value="{{ $i }}" @if (request()->input('posession') == $i) selected @endif>{{ $i }}</option>
            @endfor
             </select>
        <i class="fas fa-chevron-down cv-down"></i>
    </div>
    <div class="col-md-2 sdd" id="pprice">
        <label class="s-label">Starting Price</label>
        <select name="min_price" id="filter-pprice" class="form-control">

            <option value="">Any</option>
            <option @if (request()->input('min_price') == '250000') selected @endif value="250000">250,000 AED</option>
            <option @if (request()->input('min_price') == '500000') selected @endif value="500000">500,000 AED</option>
            <option @if (request()->input('min_price') == '750000') selected @endif value="750000">750,000 AED</option>
            <option @if (request()->input('min_price') == '1000000') selected @endif value="1000000">1000,000 AED</option>
            <option @if (request()->input('min_price') == '1500000') selected @endif value="1500000">1,500,000 AED</option>
            <option @if (request()->input('min_price') == '2000000') selected @endif value="2000000">2000,000 AED</option>
            <option @if (request()->input('min_price') == '3000000') selected @endif value="3000000">3000,000 AED</option>

            </select>
        <i class="fas fa-chevron-down cv-down"></i>
    </div>
    <div class="col-md-1">
        <input type="submit" name="search" value="Search" id="submit">
    </div>
</div>
</form>
<!-- <div class="search-box">
    <form action="{{ $type == 'property' ? route('public.properties') : route('public.projects') }}" method="get">
        <div class="form-group">
            <label for="keyword" class="control-label">{{ __('Keyword') }}</label>
            <div class="input-has-icon">
                
            </div>
        </div>
        @if ($type == 'property')
            <div class="form-group">
                <label for="select-type" class="control-label">{{ __('Type') }}</label>
                
            </div>
        @endif

        <div class="form-group">
            <label for="select-category" class="control-label">{{ __('Category') }}</label>
            
        </div>

        @if ($type == 'property')
            <div class="form-group">
                <label for="select-bedroom" class="control-label">{{ __('Number of bedrooms') }}</label>
                
            </div>
            <div class="form-group">
                <label for="select-bathroom" class="control-label">{{ __('Number of bathrooms') }}</label>
                <select name="bathroom" id="select-bathroom" class="form-control">
                    <option value="">Any</option>
                    @for($i = 1; $i < 5; $i++)
                        <option value="{{ $i }}" @if (request()->input('bathroom') == $i) selected @endif>{{ $i }} {{ $i == 1 ? __('room') : __('rooms') }}</option>
                    @endfor
                    <option value="5" @if (request()->input('bathroom') == 5) selected @endif>{{ __('5+ rooms') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label for="select-floor" class="control-label">{{ __('Number of floors') }}</label>
                <select name="floor" id="select-floor" class="form-control">
                    <option value="">Any</option>
                    @for($i = 1; $i < 5; $i++)
                        <option value="{{ $i }}" @if (request()->input('floor') == $i) selected @endif>{{ $i }} {{ $i == 1 ? __('floor') : __('floors') }}</option>
                    @endfor
                    <option value="5" @if (request()->input('floor') == 5) selected @endif>{{ __('5+ floors') }}</option>
                </select>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-6">
                        <label for="min_price" class="control-label">{{ __('Price from') }}</label>
                        <input type="number" name="min_price" class="form-control" id="min_price" value="{{ request()->input('min_price') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="max_price" class="control-label">{{ __('Price to') }}</label>
                        <input type="number" name="max_price" class="form-control" id="max_price" value="{{ request()->input('max_price') }}">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-6">
                        <label for="min_square" class="control-label">{{ __('Square from') }}</label>
                        <input type="number" name="min_square" class="form-control" id="min_square" value="{{ request()->input('min_square') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="max_square" class="control-label">{{ __('Square to') }}</label>
                        <input type="number" name="max_square" class="form-control" id="max_square" value="{{ request()->input('max_square') }}">
                    </div>
                </div>
            </div>
        @else
            <div class="form-group">
                <label for="select-blocks" class="control-label">{{ __('Number of blocks') }}</label>
                <select name="blocks" id="select-blocks" class="form-control">
                    <option value="">Any</option>
                    @for($i = 1; $i < 5; $i++)
                        <option value="{{ $i }}" @if (request()->input('blocks') == $i) selected @endif>{{ $i }} {{ $i == 1 ? __('block') : __('blocks') }}</option>
                    @endfor
                    <option value="5" @if (request()->input('blocks') == 5) selected @endif>{{ __('5+ blocks') }}</option>
                </select>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-6">
                        <label for="min_floor" class="control-label">{{ __('Floor from') }}</label>
                        <input type="number" name="min_floor" class="form-control" id="min_floor" value="{{ request()->input('min_floor') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="max_floor" class="control-label">{{ __('Floor to') }}</label>
                        <input type="number" name="max_floor" class="form-control" id="max_floor" value="{{ request()->input('max_floor') }}">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-6">
                        <label for="min_flat" class="control-label">{{ __('Flat from') }}</label>
                        <input type="number" name="min_flat" class="form-control" id="min_flat" value="{{ request()->input('min_flat') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="max_flat" class="control-label">{{ __('Flat to') }}</label>
                        <input type="number" name="max_flat" class="form-control" id="max_flat" value="{{ request()->input('max_flat') }}">
                    </div>
                </div>
            </div>
        @endif
        <div class="form-group text-center">
            <button type="submit" class="btn btn-primary btn-full">{{ __('Search') }}</button>
        </div>
    </form>
</div> -->
<script type="text/javascript">
    /*$(document).on('mouseover', '.sdd', function(){
        var filter=$(this).attr('id');
         var event;
     event = document.createEvent('MouseEvents');
     var filter = document.getElementById('filter-'+filter);
     event.initMouseEvent('mousedown', true, true, window);
     filter.dispatchEvent(event);
    });*/
</script>
