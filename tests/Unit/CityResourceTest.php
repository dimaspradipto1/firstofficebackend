<?php

namespace Tests\Unit;

use App\Http\Resources\Api\CityResource;
use App\Models\City;
use Illuminate\Http\Request;
use Tests\TestCase;

class CityResourceTest extends TestCase
{
    public function test_it_omits_office_spaces_count_when_relation_count_is_not_loaded(): void
    {
        $city = new City([
            'id' => 1,
            'name' => 'Bandung',
            'slug' => 'bandung',
            'photo' => 'cities/bandung.jpg',
        ]);

        $resource = (new CityResource($city))->resolve(new Request());

        $this->assertArrayNotHasKey('officeSpaces_count', $resource);
    }
}
