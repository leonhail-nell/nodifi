<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self antenna()
 * @method static self apartment()
 * @method static self automatedTellerMachine()
 * @method static self automaticTeller()
 * @method static self barbecue()
 * @method static self boatshed()
 * @method static self building()
 * @method static self bungalow()
 * @method static self cage()
 * @method static self carpark()
 * @method static self carspace()
 * @method static self club()
 * @method static self condominium()
 * @method static self coolroom()
 * @method static self cottage()
 * @method static self duplex()
 * @method static self factory()
 * @method static self flat()
 * @method static self garage()
 * @method static self hall()
 * @method static self house()
 * @method static self kiosk()
 * @method static self lease()
 * @method static self lobby()
 * @method static self loft()
 * @method static self lot()
 * @method static self maisonette()
 * @method static self marineBerth()
 * @method static self office()
 * @method static self penthouse()
 * @method static self reserve()
 * @method static self room()
 * @method static self shed()
 * @method static self shop()
 * @method static self showroom()
 * @method static self sign()
 * @method static self site()
 * @method static self stall()
 * @method static self store()
 * @method static self strataUnit()
 * @method static self studioStudioApartment()
 * @method static self substation()
 * @method static self suite()
 * @method static self tenancy()
 * @method static self tower()
 * @method static self townhouse()
 * @method static self unit()
 * @method static self vault()
 * @method static self villa()
 * @method static self ward()
 * @method static self warehouse()
 * @method static self workshop()
 *
 * @method static bool isAntenna(int|string $value = null)
 * @method static bool isApartment(int|string $value = null)
 * @method static bool isAutomatedTellerMachine(int|string $value = null)
 * @method static bool isAutomaticTeller(int|string $value = null)
 * @method static bool isBarbecue(int|string $value = null)
 * @method static bool isBoatshed(int|string $value = null)
 * @method static bool isBuilding(int|string $value = null)
 * @method static bool isBungalow(int|string $value = null)
 * @method static bool isCage(int|string $value = null)
 * @method static bool isCarpark(int|string $value = null)
 * @method static bool isCarspace(int|string $value = null)
 * @method static bool isClub(int|string $value = null)
 * @method static bool isCondominium(int|string $value = null)
 * @method static bool isCoolroom(int|string $value = null)
 * @method static bool isCottage(int|string $value = null)
 * @method static bool isDuplex(int|string $value = null)
 * @method static bool isFactory(int|string $value = null)
 * @method static bool isFlat(int|string $value = null)
 * @method static bool isGarage(int|string $value = null)
 * @method static bool isHall(int|string $value = null)
 * @method static bool isHouse(int|string $value = null)
 * @method static bool isKiosk(int|string $value = null)
 * @method static bool isLease(int|string $value = null)
 * @method static bool isLobby(int|string $value = null)
 * @method static bool isLoft(int|string $value = null)
 * @method static bool isLot(int|string $value = null)
 * @method static bool isMaisonette(int|string $value = null)
 * @method static bool isMarineBerth(int|string $value = null)
 * @method static bool isOffice(int|string $value = null)
 * @method static bool isPenthouse(int|string $value = null)
 * @method static bool isReserve(int|string $value = null)
 * @method static bool isRoom(int|string $value = null)
 * @method static bool isShed(int|string $value = null)
 * @method static bool isShop(int|string $value = null)
 * @method static bool isShowroom(int|string $value = null)
 * @method static bool isSign(int|string $value = null)
 * @method static bool isSite(int|string $value = null)
 * @method static bool isStall(int|string $value = null)
 * @method static bool isStore(int|string $value = null)
 * @method static bool isStrataUnit(int|string $value = null)
 * @method static bool isStudioStudioApartment(int|string $value = null)
 * @method static bool isSubstation(int|string $value = null)
 * @method static bool isSuite(int|string $value = null)
 * @method static bool isTenancy(int|string $value = null)
 * @method static bool isTower(int|string $value = null)
 * @method static bool isTownhouse(int|string $value = null)
 * @method static bool isUnit(int|string $value = null)
 * @method static bool isVault(int|string $value = null)
 * @method static bool isVilla(int|string $value = null)
 * @method static bool isWard(int|string $value = null)
 * @method static bool isWarehouse(int|string $value = null)
 * @method static bool isWorkshop(int|string $value = null)
 */
class UnitType extends Enum
{
    protected static function values(): array
    {
        return [
            'antenna' => 'Antenna',
            'apartment' => 'Apartment',
            'automatedTellerMachine' => 'Automated Teller Machine',
            'automaticTeller' => 'Automatic Teller',
            'barbecue' => 'Barbecue',
            'boatshed' => 'Boatshed',
            'building' => 'Building',
            'bungalow' => 'Bungalow',
            'cage' => 'Cage',
            'carpark' => 'Carpark',
            'carspace' => 'Carspace',
            'club' => 'Club',
            'condominium' => 'Condominium',
            'coolroom' => 'Coolroom',
            'cottage' => 'Cottage',
            'duplex' => 'Duplex',
            'factory' => 'Factory',
            'flat' => 'Flat',
            'garage' => 'Garage',
            'hall' => 'Hall',
            'house' => 'House',
            'kiosk' => 'Kiosk',
            'lease' => 'Lease',
            'lobby' => 'Lobby',
            'loft' => 'Loft',
            'lot' => 'Lot',
            'maisonette' => 'Maisonette',
            'marineBerth' => 'Marine Berth',
            'office' => 'Office',
            'penthouse' => 'Penthouse',
            'reserve' => 'Reserve',
            'room' => 'Room',
            'shed' => 'Shed',
            'shop' => 'Shop',
            'showroom' => 'Showroom',
            'sign' => 'Sign',
            'site' => 'Site',
            'stall' => 'Stall',
            'store' => 'Store',
            'strataUnit' => 'Strata Unit',
            'studioStudioApartment' => 'Studio / Studio Apartment',
            'substation' => 'Substation',
            'suite' => 'Suite',
            'tenancy' => 'Tenancy',
            'tower' => 'Tower',
            'townhouse' => 'Townhouse',
            'unit' => 'Unit',
            'vault' => 'Vault',
            'villa' => 'Villa',
            'ward' => 'Ward',
            'warehouse' => 'Warehouse',
            'workshop' => 'Workshop',
        ];
    }
}
