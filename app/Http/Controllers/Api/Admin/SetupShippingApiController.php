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
        $items = $q->orderByDesc('status')->paginate((int) $request->query('per_page', 15));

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

        return $this->ok($country, 'Country updated');
    }

    public function statesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = State::whereHas('country', fn ($cq) => $cq->where('status', 1));
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        if ($request->query('country_id')) {
            $q->where('country_id', $request->query('country_id'));
        }
        $items = $q->orderByDesc('created_at')->paginate((int) $request->query('per_page', 15));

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

        $state = State::create($data);

        return $this->ok($state, 'State created', 201);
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
        $state->fill($data)->save();

        return $this->ok($state, 'State updated');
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

    public function citiesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = City::whereHas('country', fn ($cq) => $cq->where('status', 1));
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        if ($request->query('state_id')) {
            $q->where('state_id', $request->query('state_id'));
        }
        if ($request->query('country_id')) {
            $q->where('country_id', $request->query('country_id'));
        }
        $items = $q->orderByDesc('created_at')->paginate((int) $request->query('per_page', 15));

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
        $city->status = 0;
        $city->state_id = $data['state_id'] ?? null;
        if (!empty($data['country_id'])) {
            $city->country_id = $data['country_id'];
        } elseif (!empty($data['state_id'])) {
            $city->country_id = State::findOrFail($data['state_id'])->country_id;
        } else {
            return $this->fail('country_id or state_id is required');
        }
        $city->save();

        return $this->ok($city, 'City created', 201);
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

    public function areasIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Area::whereHas('city', fn ($cq) => $cq->where('status', 1));
        if ($request->query('search')) {
            $q->where('name', 'like', '%'.$request->query('search').'%');
        }
        if ($request->query('city_id')) {
            $q->where('city_id', $request->query('city_id'));
        }
        if ($request->query('state_id')) {
            $q->whereHas('city', fn ($cq) => $cq->where('state_id', $request->query('state_id')));
        }
        if ($request->query('country_id')) {
            $q->whereHas('city.country', fn ($cq) => $cq->where('id', $request->query('country_id')));
        }

        $items = $q->orderByDesc('created_at')->paginate((int) $request->query('per_page', 15));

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

        $area = Area::create([
            'name' => $data['name'],
            'cost' => $data['cost'] ?? 0,
            'status' => 0,
            'city_id' => $data['city_id'],
        ]);

        return $this->ok($area, 'Area created', 201);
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

        $lang = $data['lang'] ?? env('DEFAULT_LANGUAGE', 'en');
        if ($lang === env('DEFAULT_LANGUAGE', 'en')) {
            $area->name = $data['name'];
        }
        $area->city_id = $data['city_id'];
        if (array_key_exists('cost', $data)) {
            $area->cost = $data['cost'];
        }
        $area->save();

        AreaTranslation::updateOrCreate(
            ['lang' => $lang, 'area_id' => $area->id],
            ['name' => $data['name']]
        );

        return $this->ok($area, 'Area updated');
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

        $items = Zone::with(['parentZone', 'divisions', 'areas.city'])
            ->latest()
            ->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function zoneStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'nullable|integer|in:0,1',
            'parent_zone_id' => 'nullable|integer|exists:zones,id',
            'advanced_payment' => 'nullable|boolean',
            'division_ids' => 'nullable|array',
            'division_ids.*' => 'integer|exists:divisions,id',
            'area_ids' => 'nullable|array',
            'area_ids.*' => 'integer|exists:areas,id',
        ]);

        $zoneData = [
            'name' => $data['name'],
            'status' => $data['status'] ?? 1,
            'parent_zone_id' => $data['parent_zone_id'] ?? null,
            'advanced_payment' => !empty($data['advanced_payment']) ? 1 : 0,
        ];

        if (empty($data['parent_zone_id'])) {
            $zoneData['parent_zone_id'] = null;
            $zone = Zone::create($zoneData);
            if (!empty($data['division_ids'])) {
                foreach ($data['division_ids'] as $divisionId) {
                    Division::where('id', $divisionId)->update(['zone_id' => $zone->id]);
                }
            }
        } else {
            $zone = Zone::create($zoneData);
            if (!empty($data['area_ids'])) {
                $zone->areas()->sync($data['area_ids']);
            }
        }

        return $this->ok($zone->load(['divisions', 'areas']), 'Zone created', 201);
    }

    public function zoneUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $zone = Zone::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'nullable|integer|in:0,1',
            'parent_zone_id' => 'nullable|integer|exists:zones,id',
            'advanced_payment' => 'nullable|boolean',
            'division_ids' => 'nullable|array',
            'division_ids.*' => 'integer|exists:divisions,id',
            'area_ids' => 'nullable|array',
            'area_ids.*' => 'integer|exists:areas,id',
        ]);

        $zone->update([
            'name' => $data['name'],
            'status' => $data['status'] ?? $zone->status,
            'parent_zone_id' => $data['parent_zone_id'] ?? null,
            'advanced_payment' => array_key_exists('advanced_payment', $data) ? (int) (bool) $data['advanced_payment'] : $zone->advanced_payment,
        ]);

        if (!empty($data['parent_zone_id'])) {
            Division::where('zone_id', $zone->id)->update(['zone_id' => null]);
            $zone->areas()->sync($data['area_ids'] ?? []);
        } else {
            $zone->areas()->sync([]);
            Division::where('zone_id', $zone->id)->update(['zone_id' => null]);
            if (!empty($data['division_ids'])) {
                foreach ($data['division_ids'] as $divisionId) {
                    Division::where('id', $divisionId)->update(['zone_id' => $zone->id]);
                }
            }
        }

        return $this->ok($zone->fresh(['divisions', 'areas']), 'Zone updated');
    }

    public function zoneDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $zone = Zone::findOrFail($id);
        Country::where('zone_id', $zone->id)->update(['zone_id' => 0]);
        Division::where('zone_id', $zone->id)->update(['zone_id' => null]);
        $zone->areas()->detach();
        $zone->subZones()->delete();
        $zone->delete();

        return $this->ok(null, 'Zone deleted');
    }

    public function carriersIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $carriers = Carrier::with(['carrier_ranges', 'carrier_range_prices'])
            ->paginate((int) $request->query('per_page', 15));
        $zones = Zone::all();

        return response()->json([
            'result' => true,
            'data' => $carriers,
            'meta' => ['zones' => $zones],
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
        $billingType = $request->input('billing_type', 'weight');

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

            foreach ($zones as $zoneId) {
                $price = $carrierPrice[$zoneId][$i] ?? ($carrierPrice[$zoneId] ?? 0);
                CarrierRangePrice::create([
                    'carrier_id' => $carrier->id,
                    'carrier_range_id' => $carrier_range->id,
                    'zone_id' => $zoneId,
                    'price' => $price,
                ]);
            }
        }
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

        return $this->ok($carrier->load(['carrier_ranges', 'carrier_range_prices']), 'Carrier created', 201);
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

        return $this->ok($carrier->load(['carrier_ranges', 'carrier_range_prices']), 'Carrier updated');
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
}