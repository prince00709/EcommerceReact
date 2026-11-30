<form class="form-default" role="form" action="{{ route('addresses.update', $address_data->id) }}" method="POST">
    @csrf
    <div class="p-3">
        <!-- Address -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('Address')}}</label>
            </div>
            <div class="col-md-10">
                <textarea class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Address')}}" rows="2" name="address" required>{{ $address_data->address }}</textarea>
            </div>
        </div>

        @if (get_active_countries()->count() > 1)
        <!-- Country -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('Country')}}</label>
            </div>
            <div class="col-md-10">
                <div class="mb-3">
                    <select class="form-control aiz-selectpicker rounded-0" data-live-search="true" data-placeholder="{{ translate('Select your country')}}" name="country_id" id="edit_country" required>
                        <option value="">{{ translate('Select your country') }}</option>
                        @foreach (get_active_countries() as $key => $country)
                        <option value="{{ $country->id }}" @if($address_data->country_id == $country->id) selected @endif>
                            {{ $country->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        @elseif(get_active_countries()->count() == 1)
        <input type="hidden" name="country_id" value="{{get_active_countries()[0]->id }}">
        @endif

        <!-- Division -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('Division')}}</label>
            </div>
            <div class="col-md-10">
                <div class="mb-3">
                    <select class="form-control aiz-selectpicker rounded-0" data-live-search="true" data-placeholder="{{ translate('Select Division') }}" name="division_id" id="edit_division" onchange="loadEditDistricts()" required>
                        <option value="">{{ translate('Select Division') }}</option>
                        @foreach (\App\Models\Division::where('status', 1)->orderBy('name')->get() as $division)
                        <option value="{{ $division->id }}" @if($address_data->division_id == $division->id) selected @endif>{{ $division->getTranslation('name') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- District -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('District')}}</label>
            </div>
            <div class="col-md-10">
                <div class="mb-3">
                    <select class="form-control aiz-selectpicker rounded-0" data-live-search="true" data-placeholder="{{ translate('Select District') }}" name="district_id" id="edit_district" required>
                        <option value="">{{ translate('Select District') }}</option>
                        @if($address_data->division_id)
                            @foreach (\App\Models\District::where('division_id', $address_data->division_id)->orderBy('name')->get() as $district)
                            <option value="{{ $district->id }}" @if($address_data->district_id == $district->id) selected @endif>{{ $district->getTranslation('name') }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>

        @if (get_setting('has_state') == 1)
        <!-- State -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('State')}}</label>
            </div>
            <div class="col-md-10">
                <select class="form-control mb-3 aiz-selectpicker rounded-0" name="state_id" id="edit_state"  data-live-search="true" required>
                <option value="" disabled>{{ translate('Select State') }}</option>
                @foreach ($states as $key => $state)
                        <option value="{{ $state->id }}" @if($address_data->state_id == $state->id) selected @endif>
                            {{ $state->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        @endif
        
        @if (get_setting('google_map') == 1)
            <!-- Google Map -->
            <div class="row mt-3 mb-3">
                <input id="edit_searchInput" class="controls" type="text" placeholder="Enter a location">
                <div id="edit_map"></div>
                <ul id="geoData">
                    <li style="display: none;">Full Address: <span id="location"></span></li>
                    <li style="display: none;">Postal Code: <span id="postal_code"></span></li>
                    <li style="display: none;">Country: <span id="country"></span></li>
                    <li style="display: none;">Latitude: <span id="lat"></span></li>
                    <li style="display: none;">Longitude: <span id="lon"></span></li>
                </ul>
            </div>
            <!-- Longitude -->
            <div class="row">
                <div class="col-md-2" id="">
                    <label for="exampleInputuname">{{ translate('Longitude')}}</label>
                </div>
                <div class="col-md-10" id="">
                    <input type="text" class="form-control mb-3 rounded-0" id="edit_longitude" name="longitude" value="{{ $address_data->longitude }}" readonly="">
                </div>
            </div>
            <!-- Latitude -->
            <div class="row">
                <div class="col-md-2" id="">
                    <label for="exampleInputuname">{{ translate('Latitude')}}</label>
                </div>
                <div class="col-md-10" id="">
                    <input type="text" class="form-control mb-3 rounded-0" id="edit_latitude" name="latitude" value="{{ $address_data->latitude }}" readonly="">
                </div>
            </div>
        @endif

        <!-- Postal code -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('Postal code')}}</label>
            </div>
            <div class="col-md-10">
                <input type="text" class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Postal Code')}}" value="{{ $address_data->postal_code }}" name="postal_code" required>
            </div>
        </div>

        <!-- Email -->
        <div class="row mb-3">
            <div class="col-md-2">
                <label>{{ translate('Email')}}</label>
            </div>
            <div class="col-md-10">
                <input type="email" class="form-control rounded-0" placeholder="{{ translate('Your Email') }}" value="{{ $address_data->email }}" name="email">
            </div>
        </div>

        <!-- Phone -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('Phone')}}</label>
            </div>
            <div class="col-md-10">
                <input type="text" class="form-control mb-3 rounded-0" placeholder="{{ translate('+880')}}" value="{{ $address_data->phone }}" name="phone" required>
            </div>
        </div>

        <!-- Save button -->
        <div class="form-group text-right">
            <button type="submit" class="btn btn-primary rounded-0 w-150px">{{translate('Save')}}</button>
        </div>
    </div>
</form>

<script>
function loadEditDistricts() {
    var division_id = document.getElementById('edit_division').value;
    var district_select = document.getElementById('edit_district');
    var stored_district_id = '{{ $address_data->district_id }}';
    
    if (division_id == '') {
        district_select.innerHTML = '<option value="">{{ translate("Select District") }}</option>';
        $('[name="district_id"]').selectpicker('refresh');
        return;
    }
    
    // Make AJAX call to fetch districts
    $.ajax({
        type: 'POST',
        url: '{{ route("get-district") }}',
        data: {
            division_id: division_id,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            var districts = response;
            var html = '<option value="">{{ translate("Select District") }}</option>';
            
            $.each(districts, function(index, district) {
                var selected = (district.id == stored_district_id) ? 'selected' : '';
                html += '<option value="' + district.id + '" ' + selected + '>' + district.name + '</option>';
            });
            
            district_select.innerHTML = html;
            $('[name="district_id"]').selectpicker('refresh');
        }
    });
}

// Load districts on modal open if division is selected
$(document).ready(function() {
    var division_id = document.getElementById('edit_division').value;
    if (division_id != '') {
        loadEditDistricts();
    }
});
</script>