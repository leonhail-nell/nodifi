<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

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
 * @method static self isAntenna(int|string $value = null)
 * @method static self isApartment(int|string $value = null)
 * @method static self isAutomatedTellerMachine(int|string $value = null)
 * @method static self isAutomaticTeller(int|string $value = null)
 * @method static self isBarbecue(int|string $value = null)
 * @method static self isBoatshed(int|string $value = null)
 * @method static self isBuilding(int|string $value = null)
 * @method static self isBungalow(int|string $value = null)
 * @method static self isCage(int|string $value = null)
 * @method static self isCarpark(int|string $value = null)
 * @method static self isCarspace(int|string $value = null)
 * @method static self isClub(int|string $value = null)
 * @method static self isCondominium(int|string $value = null)
 * @method static self isCoolroom(int|string $value = null)
 * @method static self isCottage(int|string $value = null)
 * @method static self isDuplex(int|string $value = null)
 * @method static self isFactory(int|string $value = null)
 * @method static self isFlat(int|string $value = null)
 * @method static self isGarage(int|string $value = null)
 * @method static self isHall(int|string $value = null)
 * @method static self isHouse(int|string $value = null)
 * @method static self isKiosk(int|string $value = null)
 * @method static self isLease(int|string $value = null)
 * @method static self isLobby(int|string $value = null)
 * @method static self isLoft(int|string $value = null)
 * @method static self isLot(int|string $value = null)
 * @method static self isMaisonette(int|string $value = null)
 * @method static self isMarineBerth(int|string $value = null)
 * @method static self isOffice(int|string $value = null)
 * @method static self isPenthouse(int|string $value = null)
 * @method static self isReserve(int|string $value = null)
 * @method static self isRoom(int|string $value = null)
 * @method static self isShed(int|string $value = null)
 * @method static self isShop(int|string $value = null)
 * @method static self isShowroom(int|string $value = null)
 * @method static self isSign(int|string $value = null)
 * @method static self isSite(int|string $value = null)
 * @method static self isStall(int|string $value = null)
 * @method static self isStore(int|string $value = null)
 * @method static self isStrataUnit(int|string $value = null)
 * @method static self isStudioStudioApartment(int|string $value = null)
 * @method static self isSubstation(int|string $value = null)
 * @method static self isSuite(int|string $value = null)
 * @method static self isTenancy(int|string $value = null)
 * @method static self isTower(int|string $value = null)
 * @method static self isTownhouse(int|string $value = null)
 * @method static self isUnit(int|string $value = null)
 * @method static self isVault(int|string $value = null)
 * @method static self isVilla(int|string $value = null)
 * @method static self isWard(int|string $value = null)
 * @method static self isWarehouse(int|string $value = null)
 * @method static self isWorkshop(int|string $value = null)
 */
class UnitType extends Enum
{
    protected static function values(): array
    {
        return [
            'antenna' => 'Antenna',
            'apartment' => 'Apartment',
            'automated' => 'Automated Teller Machine',
            'automatic' => 'Automatic Teller',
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
            'marine' => 'Marine Berth',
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
            'strata' => 'Strata Unit',
            'studio' => 'Studio / Studio Apartment',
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
