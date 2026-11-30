<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Area;
use App\Models\AreaTranslation;
use App\Models\Carrier;
use App\Models\CarrierRange;
use App\Models\CarrierRangePrice;
use App\Models\City;
use App\Models\CityTranslation;
use App\Models\Country;
use App\Models\Division;
use App\Models\DivisionTranslation;
use App\Models\District;
use App\Models\DistrictTranslation;
use App\Models\State;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SetupShippingApiController extends SetupApiController
{
    public function countriesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Country::query();
        if ($search = $request->query('search')) {
            $q->where('name', 'like', "%{$search}%");
        }
        $items = $q->orderByDesc('status')->orderBy('name')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function countryStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $rules = ['status' => 'required|boolean'];
        if ($this->tableHasColumn('countries', 'name')) {
            $rules['name'] = 'nullable|string|max:255';
        }
        $data = $request->validate($rules);

        $country = Country::findOrFail($id);
        $country->status = (int) $data['status'];
        if (!empty($data['name']) && $this->tableHasColumn('countries', 'name')) {
            $country->name = $data['name'];
        }
        $country->save();

        if (!$country->status) {
            $this->deactivateCountryChildren($country);
        }

        return $this->ok($country, 'Country updated');
    }

    public function countriesBulkStatus(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'status' => 'required|boolean',
            'scope' => 'nullable|string|in:page,all',
            'ids' => 'nullable|array',
            'ids.*' => 'integer',
            'search' => 'nullable|string|max:255',
        ]);

        $status = (int) $data['status'];
        $scope = $data['scope'] ?? 'page';
        $ids = $this->resolveBulkIds(
            $scope,
            $data['ids'] ?? [],
            function () use ($data) {
                $q = Country::query();
                if (!empty($data['search'])) {
                    $q->where('name', 'like', '%'.$data['search'].'%');
                }

                return $q->pluck('id')->all();
            }
        );

        $countries = Country::whereIn('id', $ids)->get();
        foreach ($countries as $country) {
            $country->status = $status;
            $country->save();
            if (!$status) {
                $this->deactivateCountryChildren($country);
            }
        }

        return $this->ok(['updated' => $countries->count(), 'scope' => $scope], 'Countries status updated');
    }

    protected function deactivateCountryChildren(Country $country): void
    {
        if (get_setting('has_state') == 1) {
            foreach ($country->states as $state) {
                $state->status = 0;
                $state->save();
                foreach ($state->cities as $city) {
                    $city->status = 0;
                    $city->save();
                    foreach ($city->areas as $area) {
                        $area->status = 0;
                        $area->save();
                    }
                }
            }
        } else {
            foreach ($country->cities as $city) {
                $city->status = 0;
                $city->save();
                foreach ($city->areas as $area) {
                    $area->status = 0;
                    $area->save();
                }
            }
        }
    }

    protected function resolveBulkIds(string $scope, array $ids, callable $allIdsResolver): array
    {
        if ($scope === 'all') {
            $resolved = $allIdsResolver();

            return array_values(array_unique(array_map('intval', $resolved)));
        }

        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (count($ids) === 0) {
            abort(422, 'Select at least one record.');
        }

        return $ids;
    }

    public function statesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = State::query();
        $countryId = $request->query('country_id');
        if ($countryId) {
            // Admin location manager: always show the selected country's states
            $q->where('country_id', $countryId);
        } else {
            // International "all": prefer active countries, but never hide orphans of active ones
            $q->whereHas('country');
        }
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        $items = $q->with('country')->orderBy('name')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function stateStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|integer|exists:countries,id',
        ]);

        $state = new State();
        $state->forceFill([
            'name' => $data['name'],
            'country_id' => $data['country_id'],
            'status' => 1,
        ])->save();

        return $this->ok($state->load('country'), 'State created', 201);
    }

    public function stateUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $state = State::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|integer|exists:countries,id',
        ]);
        $state->forceFill($data)->save();

        return $this->ok($state->load('country'), 'State updated');
    }

    public function stateDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        State::destroy($id);

        return $this->ok(null, 'State deleted');
    }

    public function stateStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['status' => 'required|boolean']);
        $state = State::findOrFail($id);
        $state->status = (int) $data['status'];
        $state->save();

        if (!$state->status) {
            foreach ($state->cities as $city) {
                $city->status = 0;
                $city->save();
                foreach ($city->areas as $area) {
                    $area->status = 0;
                    $area->save();
                }
            }
        }

        return $this->ok($state, 'State status updated');
    }

    public function statesBulkStatus(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'status' => 'required|boolean',
            'scope' => 'nullable|string|in:page,all',
            'ids' => 'nullable|array',
            'ids.*' => 'integer',
            'search' => 'nullable|string|max:255',
            'country_id' => 'nullable|integer',
        ]);

        $status = (int) $data['status'];
        $scope = $data['scope'] ?? 'page';
        $ids = $this->resolveBulkIds(
            $scope,
            $data['ids'] ?? [],
            function () use ($data) {
                $q = State::query();
                if (!empty($data['country_id'])) {
                    $q->where('country_id', $data['country_id']);
                }
                if (!empty($data['search'])) {
                    $q->where('name', 'like', '%'.$data['search'].'%');
                }

                return $q->pluck('id')->all();
            }
        );

        $states = State::whereIn('id', $ids)->get();
        foreach ($states as $state) {
            $state->status = $status;
            $state->save();
            if (!$status) {
                foreach ($state->cities as $city) {
                    $city->status = 0;
                    $city->save();
                    foreach ($city->areas as $area) {
                        $area->status = 0;
                        $area->save();
                    }
                }
            }
        }

        return $this->ok(['updated' => $states->count(), 'scope' => $scope], 'States status updated');
    }

    public function citiesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = City::query();
        if ($request->query('country_id')) {
            $q->where('country_id', $request->query('country_id'));
        } else {
            $q->whereHas('country');
        }
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        if ($request->query('state_id')) {
            $q->where('state_id', $request->query('state_id'));
        }
        $items = $q->with(['country', 'state'])->orderBy('name')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function cityStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'state_id' => 'nullable|integer|exists:states,id',
            'country_id' => 'nullable|integer|exists:countries,id',
        ]);

        $city = new City();
        $city->name = $data['name'];
        $city->cost = $data['cost'] ?? 0;
        $city->status = 1;
        $city->state_id = $data['state_id'] ?? null;
        if (!empty($data['country_id'])) {
            $city->country_id = $data['country_id'];
        } elseif (!empty($data['state_id'])) {
            $city->country_id = State::findOrFail($data['state_id'])->country_id;
        } else {
            return $this->fail('country_id or state_id is required');
        }
        $city->save();

        return $this->ok($city->load(['country', 'state']), 'City created', 201);
    }

    public function cityUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $city = City::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'state_id' => 'nullable|integer|exists:states,id',
            'country_id' => 'nullable|integer|exists:countries,id',
            'lang' => 'nullable|string|max:10',
        ]);

        $lang = $data['lang'] ?? env('DEFAULT_LANGUAGE', 'en');
        if ($lang === env('DEFAULT_LANGUAGE', 'en')) {
            $city->name = $data['name'];
        }
        if (!empty($data['country_id']) && empty($data['state_id']) && $data['country_id'] != $city->country_id) {
            $city->state_id = null;
        } elseif (array_key_exists('state_id', $data)) {
            $city->state_id = $data['state_id'];
        }
        if (!empty($data['country_id'])) {
            $city->country_id = $data['country_id'];
        } elseif ($city->state_id) {
            $city->country_id = State::findOrFail($city->state_id)->country_id;
        }
        if (array_key_exists('cost', $data)) {
            $city->cost = $data['cost'];
        }
        $city->save();

        CityTranslation::updateOrCreate(
            ['lang' => $lang, 'city_id' => $city->id],
            ['name' => $data['name']]
        );

        return $this->ok($city, 'City updated');
    }

    public function cityDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $city = City::findOrFail($id);
        $city->city_translations()->delete();
        $city->delete();

        return $this->ok(null, 'City deleted');
    }

    public function cityStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['status' => 'required|boolean']);
        $city = City::findOrFail($id);
        $city->status = (int) $data['status'];
        $city->save();

        if (!$city->status) {
            foreach ($city->areas as $area) {
                $area->status = 0;
                $area->save();
            }
        }

        return $this->ok($city, 'City status updated');
    }

    public function citiesBulkStatus(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'status' => 'required|boolean',
            'scope' => 'nullable|string|in:page,all',
            'ids' => 'nullable|array',
            'ids.*' => 'integer',
            'search' => 'nullable|string|max:255',
            'country_id' => 'nullable|integer',
        ]);

        $status = (int) $data['status'];
        $scope = $data['scope'] ?? 'page';
        $ids = $this->resolveBulkIds(
            $scope,
            $data['ids'] ?? [],
            function () use ($data) {
                $q = City::query();
                if (!empty($data['country_id'])) {
                    $q->where('country_id', $data['country_id']);
                }
                if (!empty($data['search'])) {
                    $q->where('name', 'like', '%'.$data['search'].'%');
                }

                return $q->pluck('id')->all();
            }
        );

        $cities = City::whereIn('id', $ids)->get();
        foreach ($cities as $city) {
            $city->status = $status;
            $city->save();
            if (!$status) {
                foreach ($city->areas as $area) {
                    $area->status = 0;
                    $area->save();
                }
            }
        }

        return $this->ok(['updated' => $cities->count(), 'scope' => $scope], 'Cities status updated');
    }

    public function areasIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Area::query()->whereNotNull('city_id');
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        if ($request->query('city_id')) {
            $q->where('city_id', $request->query('city_id'));
        }
        if ($request->query('state_id')) {
            $q->where(function ($qq) use ($request) {
                $qq->where('state_id', $request->query('state_id'))
                    ->orWhereHas('city', fn ($cq) => $cq->where('state_id', $request->query('state_id')));
            });
        }
        if ($request->query('country_id')) {
            $countryId = $request->query('country_id');
            $q->where(function ($qq) use ($countryId) {
                $qq->where('country_id', $countryId)
                    ->orWhereHas('city', fn ($cq) => $cq->where('country_id', $countryId));
            });
        }

        $items = $q->with(['city.country', 'city.state'])->orderBy('name')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function areaStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'city_id' => 'required|integer|exists:cities,id',
        ]);

        $city = City::findOrFail($data['city_id']);
        $area = new Area();
        $area->forceFill([
            'name' => $data['name'],
            'cost' => $data['cost'] ?? 0,
            'status' => 1,
            'city_id' => $city->id,
            'state_id' => $city->state_id,
            'country_id' => $city->country_id,
            'district_id' => null,
        ])->save();

        return $this->ok($area->load('city'), 'Area created', 201);
    }

    public function areaUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $area = Area::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'city_id' => 'required|integer|exists:cities,id',
            'lang' => 'nullable|string|max:10',
        ]);

        $city = City::findOrFail($data['city_id']);
        $lang = $data['lang'] ?? env('DEFAULT_LANGUAGE', 'en');
        if ($lang === env('DEFAULT_LANGUAGE', 'en')) {
            $area->name = $data['name'];
        }
        $area->city_id = $city->id;
        $area->state_id = $city->state_id;
        $area->country_id = $city->country_id;
        if (array_key_exists('cost', $data)) {
            $area->cost = $data['cost'];
        }
        $area->save();

        AreaTranslation::updateOrCreate(
            ['lang' => $lang, 'area_id' => $area->id],
            ['name' => $data['name']]
        );

        return $this->ok($area->load('city'), 'Area updated');
    }

    public function areaDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $area = Area::findOrFail($id);
        $area->area_translations()->delete();
        $area->delete();

        return $this->ok(null, 'Area deleted');
    }

    public function areaStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['status' => 'required|boolean']);
        $area = Area::findOrFail($id);
        $area->status = (int) $data['status'];
        $area->save();

        return $this->ok($area, 'Area status updated');
    }

    public function areasBulkStatus(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'status' => 'required|boolean',
            'scope' => 'nullable|string|in:page,all',
            'ids' => 'nullable|array',
            'ids.*' => 'integer',
            'search' => 'nullable|string|max:255',
            'country_id' => 'nullable|integer',
        ]);

        $status = (int) $data['status'];
        $scope = $data['scope'] ?? 'page';
        $ids = $this->resolveBulkIds(
            $scope,
            $data['ids'] ?? [],
            function () use ($data) {
                $q = Area::query()->whereNotNull('city_id');
                if (!empty($data['country_id'])) {
                    $q->where('country_id', $data['country_id']);
                }
                if (!empty($data['search'])) {
                    $q->where('name', 'like', '%'.$data['search'].'%');
                }

                return $q->pluck('id')->all();
            }
        );

        $updated = Area::whereIn('id', $ids)->update(['status' => $status]);

        return $this->ok(['updated' => $updated, 'scope' => $scope], 'Areas status updated');
    }

    public function divisionsIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Division::query();
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        $items = $q->orderByDesc('status')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function divisionStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name',
        ]);

        $division = Division::create(['name' => $data['name']]);

        return $this->ok($division, 'Division created', 201);
    }

    public function divisionUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $division = Division::findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('divisions', 'name')->ignore($division->id)],
            'lang' => 'nullable|string|max:10',
        ]);

        $lang = $data['lang'] ?? env('DEFAULT_LANGUAGE', 'en');
        if ($lang === env('DEFAULT_LANGUAGE', 'en')) {
            $division->name = $data['name'];
        }
        $division->save();

        DivisionTranslation::updateOrCreate(
            ['lang' => $lang, 'division_id' => $division->id],
            ['name' => $data['name']]
        );

        return $this->ok($division, 'Division updated');
    }

    public function divisionDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        Division::findOrFail($id)->delete();

        return $this->ok(null, 'Division deleted');
    }

    public function divisionStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['status' => 'required|boolean']);
        $division = Division::findOrFail($id);
        $division->status = (int) $data['status'];
        $division->save();

        return $this->ok($division, 'Division status updated');
    }

    public function districtsIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = District::query();
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        if ($request->query('division_id')) {
            $q->where('division_id', $request->query('division_id'));
        }
        $items = $q->orderBy('name')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function districtStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:districts,name',
            'postal_code' => 'nullable|string|max:50',
            'division_id' => 'required|integer|exists:divisions,id',
        ]);

        $district = District::create($data);

        return $this->ok($district, 'District created', 201);
    }

    public function districtUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $district = District::findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('districts', 'name')->ignore($district->id)],
            'postal_code' => 'nullable|string|max:50',
            'division_id' => 'required|integer|exists:divisions,id',
            'lang' => 'nullable|string|max:10',
        ]);

        $lang = $data['lang'] ?? env('DEFAULT_LANGUAGE', 'en');
        if ($lang === env('DEFAULT_LANGUAGE', 'en')) {
            $district->name = $data['name'];
        }
        $district->postal_code = $data['postal_code'] ?? $district->postal_code;
        $district->division_id = $data['division_id'];
        $district->save();

        DistrictTranslation::updateOrCreate(
            ['lang' => $lang, 'district_id' => $district->id],
            ['name' => $data['name']]
        );

        return $this->ok($district, 'District updated');
    }

    public function districtDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        District::findOrFail($id)->delete();

        return $this->ok(null, 'District deleted');
    }

    public function zonesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Zone::query()->with(['areas.city', 'cities']);
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        $items = $q->orderBy('name')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function zoneStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'nullable|integer|in:0,1',
            'city_ids' => 'nullable|array',
            'city_ids.*' => 'integer|exists:cities,id',
            'area_ids' => 'nullable|array',
            'area_ids.*' => 'integer|exists:areas,id',
        ]);

        $zone = Zone::create([
            'name' => $data['name'],
            'cost' => $data['cost'] ?? 0,
            'status' => $data['status'] ?? 1,
            'parent_zone_id' => null,
            'advanced_payment' => 0,
        ]);

        $this->syncZoneLocations($zone, $data['city_ids'] ?? [], $data['area_ids'] ?? []);

        return $this->ok($zone->load(['areas.city', 'cities']), 'Zone created', 201);
    }

    public function zoneUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $zone = Zone::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'nullable|integer|in:0,1',
            'city_ids' => 'nullable|array',
            'city_ids.*' => 'integer|exists:cities,id',
            'area_ids' => 'nullable|array',
            'area_ids.*' => 'integer|exists:areas,id',
        ]);

        $zone->update([
            'name' => $data['name'],
            'cost' => array_key_exists('cost', $data) ? ($data['cost'] ?? 0) : $zone->cost,
            'status' => $data['status'] ?? $zone->status,
        ]);

        $this->syncZoneLocations($zone, $data['city_ids'] ?? [], $data['area_ids'] ?? []);

        return $this->ok($zone->fresh(['areas.city', 'cities']), 'Zone updated');
    }

    public function zoneDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $zone = Zone::findOrFail($id);
        if ($this->tableHasColumn('countries', 'zone_id')) {
            Country::where('zone_id', $zone->id)->update(['zone_id' => 0]);
        }
        if ($this->tableHasColumn('divisions', 'zone_id')) {
            Division::where('zone_id', $zone->id)->update(['zone_id' => null]);
        }
        $zone->areas()->detach();
        if (method_exists($zone, 'cities')) {
            $zone->cities()->detach();
        }
        $zone->subZones()->delete();
        $zone->delete();

        return $this->ok(null, 'Zone deleted');
    }

    public function zoneStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['status' => 'required|boolean']);
        $zone = Zone::findOrFail($id);
        $zone->status = (int) $data['status'];
        $zone->save();

        return $this->ok($zone, 'Zone status updated');
    }

    protected function syncZoneLocations(Zone $zone, array $cityIds, array $areaIds): void
    {
        $cityIds = array_values(array_unique(array_map('intval', $cityIds)));
        $areaIds = array_values(array_unique(array_map('intval', $areaIds)));

        if (method_exists($zone, 'cities')) {
            $zone->cities()->sync($cityIds);
        }

        // When cities are selected, also include all their areas unless already chosen.
        if (count($cityIds)) {
            $fromCities = Area::whereIn('city_id', $cityIds)->pluck('id')->all();
            $areaIds = array_values(array_unique(array_merge($areaIds, $fromCities)));
        }

        $zone->areas()->sync($areaIds);
    }

    public function carriersIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $carriers = Carrier::with(['carrier_ranges', 'carrier_range_prices'])
            ->paginate((int) $request->query('per_page', 15));

        $carriers->getCollection()->transform(function ($carrier) {
            $carrier->logo_url = !empty($carrier->logo) ? uploaded_asset($carrier->logo) : null;

            return $carrier;
        });

        $shippingType = get_setting('shipping_type') ?: 'flat_rate';
        // Zones for carrier pricing only when method is carrier-wise
        $zones = collect();
        if ($shippingType === 'carrier_wise_shipping') {
            $zones = Zone::query()
                ->where('status', 1)
                ->withCount(['areas', 'cities'])
                ->orderBy('name')
                ->get()
                ->filter(function ($zone) {
                    return ((int) ($zone->areas_count ?? 0) + (int) ($zone->cities_count ?? 0)) > 0;
                })
                ->values();
        }

        return response()->json([
            'result' => true,
            'data' => $carriers,
            'meta' => [
                'zones' => $zones,
                'shipping_type' => $shippingType,
                'has_zones' => $zones->count() > 0,
                'zone_pricing' => $shippingType === 'carrier_wise_shipping' && $zones->count() > 0,
            ],
        ]);
    }

    protected function syncCarrierRanges(Carrier $carrier, Request $request): void
    {
        $freeShipping = !empty($request->input('free_shipping')) || !empty($request->input('shipping_type'));

        if ($this->tableHasColumn('carriers', 'free_shipping')) {
            $carrier->free_shipping = $freeShipping ? 1 : 0;
            $carrier->save();
        } elseif ($this->tableHasColumn('carriers', 'status')) {
            // no-op
        }

        $carrier->carrier_ranges()->delete();
        $carrier->carrier_range_prices()->delete();

        if ($freeShipping) {
            return;
        }

        $delimiter1 = $request->input('delimiter1', []);
        $delimiter2 = $request->input('delimiter2', []);
        $zones = $request->input('zones', []);
        $carrierPrice = $request->input('carrier_price', []);
        $basePrices = $request->input('base_price', []);
        $billingType = $request->input('billing_type', 'weight_based');

        if (!is_array($delimiter1) || count($delimiter1) === 0) {
            return;
        }

        for ($i = 0; $i < count($delimiter1); $i++) {
            $carrier_range = CarrierRange::create([
                'carrier_id' => $carrier->id,
                'billing_type' => $billingType,
                'delimiter1' => $delimiter1[$i],
                'delimiter2' => $delimiter2[$i] ?? $delimiter1[$i],
            ]);

            if (is_array($zones) && count($zones) > 0) {
                foreach ($zones as $zoneId) {
                    $price = $carrierPrice[$zoneId][$i] ?? ($carrierPrice[$zoneId] ?? 0);
                    CarrierRangePrice::create([
                        'carrier_id' => $carrier->id,
                        'carrier_range_id' => $carrier_range->id,
                        'zone_id' => $zoneId,
                        'price' => $price,
                    ]);
                }
            } else {
                // Carrier-only pricing (no zones)
                CarrierRangePrice::create([
                    'carrier_id' => $carrier->id,
                    'carrier_range_id' => $carrier_range->id,
                    'zone_id' => null,
                    'price' => is_array($basePrices) ? ($basePrices[$i] ?? 0) : ($basePrices ?: 0),
                ]);
            }
        }
    }

    public function citiesBulkCost(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'cost' => 'required|numeric|min:0',
            'scope' => 'nullable|string|in:page,all',
            'ids' => 'nullable|array',
            'ids.*' => 'integer',
            'search' => 'nullable|string|max:255',
            'country_id' => 'nullable|integer',
        ]);

        $scope = $data['scope'] ?? 'page';
        $ids = $this->resolveBulkIds(
            $scope,
            $data['ids'] ?? [],
            function () use ($data) {
                $q = City::query();
                if (!empty($data['country_id'])) {
                    $q->where('country_id', $data['country_id']);
                }
                if (!empty($data['search'])) {
                    $q->where('name', 'like', '%'.$data['search'].'%');
                }

                return $q->pluck('id')->all();
            }
        );

        $updated = City::whereIn('id', $ids)->update(['cost' => $data['cost']]);

        return $this->ok(['updated' => $updated, 'scope' => $scope], 'Cities cost updated');
    }

    public function areasBulkCost(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'cost' => 'required|numeric|min:0',
            'scope' => 'nullable|string|in:page,all',
            'ids' => 'nullable|array',
            'ids.*' => 'integer',
            'search' => 'nullable|string|max:255',
            'country_id' => 'nullable|integer',
        ]);

        $scope = $data['scope'] ?? 'page';
        $ids = $this->resolveBulkIds(
            $scope,
            $data['ids'] ?? [],
            function () use ($data) {
                $q = Area::query()->whereNotNull('city_id');
                if (!empty($data['country_id'])) {
                    $q->where('country_id', $data['country_id']);
                }
                if (!empty($data['search'])) {
                    $q->where('name', 'like', '%'.$data['search'].'%');
                }

                return $q->pluck('id')->all();
            }
        );

        $updated = Area::whereIn('id', $ids)->update(['cost' => $data['cost']]);

        return $this->ok(['updated' => $updated, 'scope' => $scope], 'Areas cost updated');
    }

    public function carrierStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'carrier_name' => 'required_without:name|nullable|string|max:255',
            'name' => 'required_without:carrier_name|nullable|string|max:255',
            'transit_time' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
            'free_shipping' => 'nullable|boolean',
            'shipping_type' => 'nullable',
            'status' => 'nullable|boolean',
        ]);

        $carrier = new Carrier();
        $carrier->name = $data['carrier_name'] ?? $data['name'];
        $carrier->transit_time = $data['transit_time'] ?? null;
        $carrier->logo = $data['logo'] ?? null;
        if ($this->tableHasColumn('carriers', 'status') && array_key_exists('status', $data)) {
            $carrier->status = (int) $data['status'];
        }
        $carrier->free_shipping = !empty($data['free_shipping']) || !empty($data['shipping_type']) ? 1 : 0;
        $carrier->save();

        $this->syncCarrierRanges($carrier, $request);

        $carrier = $carrier->load(['carrier_ranges', 'carrier_range_prices']);
        $carrier->logo_url = !empty($carrier->logo) ? uploaded_asset($carrier->logo) : null;

        return $this->ok($carrier, 'Carrier created', 201);
    }

    public function carrierUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $carrier = Carrier::findOrFail($id);
        $data = $request->validate([
            'carrier_name' => 'required_without:name|nullable|string|max:255',
            'name' => 'required_without:carrier_name|nullable|string|max:255',
            'transit_time' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
            'free_shipping' => 'nullable|boolean',
            'shipping_type' => 'nullable',
            'status' => 'nullable|boolean',
        ]);

        if (isset($data['carrier_name']) || isset($data['name'])) {
            $carrier->name = $data['carrier_name'] ?? $data['name'];
        }
        if (array_key_exists('transit_time', $data)) {
            $carrier->transit_time = $data['transit_time'];
        }
        if (array_key_exists('logo', $data)) {
            $carrier->logo = $data['logo'];
        }
        if ($this->tableHasColumn('carriers', 'status') && array_key_exists('status', $data)) {
            $carrier->status = (int) $data['status'];
        }
        $carrier->free_shipping = !empty($data['free_shipping']) || !empty($data['shipping_type']) ? 1 : 0;
        $carrier->save();

        $this->syncCarrierRanges($carrier, $request);

        $carrier = $carrier->load(['carrier_ranges', 'carrier_range_prices']);
        $carrier->logo_url = !empty($carrier->logo) ? uploaded_asset($carrier->logo) : null;

        return $this->ok($carrier, 'Carrier updated');
    }

    public function carrierDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $carrier = Carrier::findOrFail($id);
        $carrier->carrier_ranges()->delete();
        $carrier->carrier_range_prices()->delete();
        $carrier->delete();

        return $this->ok(null, 'Carrier deleted');
    }

    public function carrierStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['status' => 'required|boolean']);
        $carrier = Carrier::findOrFail($id);
        if ($this->tableHasColumn('carriers', 'status')) {
            $carrier->status = (int) $data['status'];
            $carrier->save();
        }

        return $this->ok($carrier, 'Carrier status updated');
    }

    public function carriersBulkStatus(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'status' => 'required|boolean',
            'scope' => 'nullable|string|in:page,all',
            'ids' => 'nullable|array',
            'ids.*' => 'integer',
            'search' => 'nullable|string|max:255',
        ]);

        if (!$this->tableHasColumn('carriers', 'status')) {
            return $this->fail('Carrier status column not available.', 422);
        }

        $status = (int) $data['status'];
        $scope = $data['scope'] ?? 'page';
        $ids = $this->resolveBulkIds(
            $scope,
            $data['ids'] ?? [],
            function () use ($data) {
                $q = Carrier::query();
                if (!empty($data['search'])) {
                    $q->where('name', 'like', '%'.$data['search'].'%');
                }

                return $q->pluck('id')->all();
            }
        );

        $updated = Carrier::whereIn('id', $ids)->update(['status' => $status]);

        return $this->ok(['updated' => $updated, 'scope' => $scope], 'Carriers status updated');
    }
}