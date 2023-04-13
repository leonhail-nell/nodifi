<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self access()
 * @method static self alley()
 * @method static self alleyway()
 * @method static self amble()
 * @method static self anchorage()
 * @method static self approach()
 * @method static self arcade()
 * @method static self artery()
 * @method static self avenue()
 * @method static self bank()
 * @method static self basin()
 * @method static self beach()
 * @method static self bend()
 * @method static self block()
 * @method static self boulevard()
 * @method static self brace()
 * @method static self brae()
 * @method static self break()
 * @method static self bridge()
 * @method static self broadway()
 * @method static self brow()
 * @method static self bypass()
 * @method static self byway()
 * @method static self causeway()
 * @method static self centre()
 * @method static self centreway()
 * @method static self chase()
 * @method static self circle()
 * @method static self circlet()
 * @method static self circuit()
 * @method static self circus()
 * @method static self close()
 * @method static self colonnade()
 * @method static self common()
 * @method static self concourse()
 * @method static self copse()
 * @method static self corner()
 * @method static self corso()
 * @method static self court()
 * @method static self courtyard()
 * @method static self cove()
 * @method static self crescent()
 * @method static self crossing()
 * @method static self crossroad()
 * @method static self crossway()
 * @method static self cruiseway()
 * @method static self culdesac()
 * @method static self cutting()
 * @method static self dale()
 * @method static self dell()
 * @method static self deviation()
 * @method static self dip()
 * @method static self distributor()
 * @method static self drive()
 * @method static self driveway()
 * @method static self edge()
 * @method static self elbow()
 * @method static self end()
 * @method static self entrance()
 * @method static self esplanade()
 * @method static self estate()
 * @method static self expressway()
 * @method static self extension()
 * @method static self fairway()
 * @method static self firetrail()
 * @method static self flat()
 * @method static self follow()
 * @method static self footway()
 * @method static self foreshore()
 * @method static self formation()
 * @method static self freeway()
 * @method static self front()
 * @method static self frontage()
 * @method static self gap()
 * @method static self garden()
 * @method static self gardens()
 * @method static self gate()
 * @method static self gates()
 * @method static self glade()
 * @method static self glen()
 * @method static self grange()
 * @method static self green()
 * @method static self ground()
 * @method static self grove()
 * @method static self gully()
 * @method static self heights()
 * @method static self highroad()
 * @method static self highway()
 * @method static self hill()
 * @method static self interchange()
 * @method static self intersection()
 * @method static self junction()
 * @method static self key()
 * @method static self landing()
 * @method static self lane()
 * @method static self laneway()
 * @method static self lees()
 * @method static self line()
 * @method static self link()
 * @method static self little()
 * @method static self lookout()
 * @method static self loop()
 * @method static self lower()
 * @method static self mall()
 * @method static self meander()
 * @method static self mew()
 * @method static self mews()
 * @method static self motorway()
 * @method static self mount()
 * @method static self nook()
 * @method static self outlook()
 * @method static self parade()
 * @method static self park()
 * @method static self parklands()
 * @method static self parkway()
 * @method static self part()
 * @method static self pass()
 * @method static self path()
 * @method static self piazza()
 * @method static self place()
 * @method static self plateau()
 * @method static self plaza()
 * @method static self pocket()
 * @method static self point()
 * @method static self port()
 * @method static self promenade()
 * @method static self quad()
 * @method static self quadrangle()
 * @method static self quadrant()
 * @method static self quay()
 * @method static self quays()
 * @method static self ramble()
 * @method static self ramp()
 * @method static self range()
 * @method static self reach()
 * @method static self reserve()
 * @method static self rest()
 * @method static self retreat()
 * @method static self ride()
 * @method static self ridge()
 * @method static self ridgeway()
 * @method static self ring()
 * @method static self rise()
 * @method static self river()
 * @method static self riverway()
 * @method static self riviera()
 * @method static self road()
 * @method static self roads()
 * @method static self roadside()
 * @method static self roadway()
 * @method static self ronde()
 * @method static self rosebowl()
 * @method static self rotary()
 * @method static self round()
 * @method static self route()
 * @method static self row()
 * @method static self rue()
 * @method static self run()
 * @method static self siding()
 * @method static self slope()
 * @method static self sound()
 * @method static self spur()
 * @method static self square()
 * @method static self stairs()
 * @method static self statehighway()
 * @method static self steps()
 * @method static self street()
 * @method static self strip()
 * @method static self terrace()
 * @method static self thoroughfare()
 * @method static self tollway()
 * @method static self top()
 * @method static self tor()
 * @method static self towers()
 * @method static self track()
 * @method static self trail()
 * @method static self trailer()
 * @method static self triangle()
 * @method static self trunkway()
 * @method static self turn()
 * @method static self underpass()
 * @method static self upper()
 * @method static self vale()
 * @method static self viaduct()
 * @method static self view()
 * @method static self vista()
 * @method static self wade()
 * @method static self walk()
 * @method static self walkway()
 * @method static self way()
 * @method static self wharf()
 * @method static self wynd()
 * @method static self yard()
 * @method static bool isAccess(int|string $value = null)
 * @method static bool isAlley(int|string $value = null)
 * @method static bool isAlleyway(int|string $value = null)
 * @method static bool isAmble(int|string $value = null)
 * @method static bool isAnchorage(int|string $value = null)
 * @method static bool isApproach(int|string $value = null)
 * @method static bool isArcade(int|string $value = null)
 * @method static bool isArtery(int|string $value = null)
 * @method static bool isAvenue(int|string $value = null)
 * @method static bool isBank(int|string $value = null)
 * @method static bool isBasin(int|string $value = null)
 * @method static bool isBeach(int|string $value = null)
 * @method static bool isBend(int|string $value = null)
 * @method static bool isBlock(int|string $value = null)
 * @method static bool isBoulevard(int|string $value = null)
 * @method static bool isBrace(int|string $value = null)
 * @method static bool isBrae(int|string $value = null)
 * @method static bool isBreak(int|string $value = null)
 * @method static bool isBridge(int|string $value = null)
 * @method static bool isBroadway(int|string $value = null)
 * @method static bool isBrow(int|string $value = null)
 * @method static bool isBypass(int|string $value = null)
 * @method static bool isByway(int|string $value = null)
 * @method static bool isCauseway(int|string $value = null)
 * @method static bool isCentre(int|string $value = null)
 * @method static bool isCentreway(int|string $value = null)
 * @method static bool isChase(int|string $value = null)
 * @method static bool isCircle(int|string $value = null)
 * @method static bool isCirclet(int|string $value = null)
 * @method static bool isCircuit(int|string $value = null)
 * @method static bool isCircus(int|string $value = null)
 * @method static bool isClose(int|string $value = null)
 * @method static bool isColonnade(int|string $value = null)
 * @method static bool isCommon(int|string $value = null)
 * @method static bool isConcourse(int|string $value = null)
 * @method static bool isCopse(int|string $value = null)
 * @method static bool isCorner(int|string $value = null)
 * @method static bool isCorso(int|string $value = null)
 * @method static bool isCourt(int|string $value = null)
 * @method static bool isCourtyard(int|string $value = null)
 * @method static bool isCove(int|string $value = null)
 * @method static bool isCrescent(int|string $value = null)
 * @method static bool isCrossing(int|string $value = null)
 * @method static bool isCrossroad(int|string $value = null)
 * @method static bool isCrossway(int|string $value = null)
 * @method static bool isCruiseway(int|string $value = null)
 * @method static bool isCuldesac(int|string $value = null)
 * @method static bool isCutting(int|string $value = null)
 * @method static bool isDale(int|string $value = null)
 * @method static bool isDell(int|string $value = null)
 * @method static bool isDeviation(int|string $value = null)
 * @method static bool isDip(int|string $value = null)
 * @method static bool isDistributor(int|string $value = null)
 * @method static bool isDrive(int|string $value = null)
 * @method static bool isDriveway(int|string $value = null)
 * @method static bool isEdge(int|string $value = null)
 * @method static bool isElbow(int|string $value = null)
 * @method static bool isEnd(int|string $value = null)
 * @method static bool isEntrance(int|string $value = null)
 * @method static bool isEsplanade(int|string $value = null)
 * @method static bool isEstate(int|string $value = null)
 * @method static bool isExpressway(int|string $value = null)
 * @method static bool isExtension(int|string $value = null)
 * @method static bool isFairway(int|string $value = null)
 * @method static bool isFiretrail(int|string $value = null)
 * @method static bool isFlat(int|string $value = null)
 * @method static bool isFollow(int|string $value = null)
 * @method static bool isFootway(int|string $value = null)
 * @method static bool isForeshore(int|string $value = null)
 * @method static bool isFormation(int|string $value = null)
 * @method static bool isFreeway(int|string $value = null)
 * @method static bool isFront(int|string $value = null)
 * @method static bool isFrontage(int|string $value = null)
 * @method static bool isGap(int|string $value = null)
 * @method static bool isGarden(int|string $value = null)
 * @method static bool isGardens(int|string $value = null)
 * @method static bool isGate(int|string $value = null)
 * @method static bool isGates(int|string $value = null)
 * @method static bool isGlade(int|string $value = null)
 * @method static bool isGlen(int|string $value = null)
 * @method static bool isGrange(int|string $value = null)
 * @method static bool isGreen(int|string $value = null)
 * @method static bool isGround(int|string $value = null)
 * @method static bool isGrove(int|string $value = null)
 * @method static bool isGully(int|string $value = null)
 * @method static bool isHeights(int|string $value = null)
 * @method static bool isHighroad(int|string $value = null)
 * @method static bool isHighway(int|string $value = null)
 * @method static bool isHill(int|string $value = null)
 * @method static bool isInterchange(int|string $value = null)
 * @method static bool isIntersection(int|string $value = null)
 * @method static bool isJunction(int|string $value = null)
 * @method static bool isKey(int|string $value = null)
 * @method static bool isLanding(int|string $value = null)
 * @method static bool isLane(int|string $value = null)
 * @method static bool isLaneway(int|string $value = null)
 * @method static bool isLees(int|string $value = null)
 * @method static bool isLine(int|string $value = null)
 * @method static bool isLink(int|string $value = null)
 * @method static bool isLittle(int|string $value = null)
 * @method static bool isLookout(int|string $value = null)
 * @method static bool isLoop(int|string $value = null)
 * @method static bool isLower(int|string $value = null)
 * @method static bool isMall(int|string $value = null)
 * @method static bool isMeander(int|string $value = null)
 * @method static bool isMew(int|string $value = null)
 * @method static bool isMews(int|string $value = null)
 * @method static bool isMotorway(int|string $value = null)
 * @method static bool isMount(int|string $value = null)
 * @method static bool isNook(int|string $value = null)
 * @method static bool isOutlook(int|string $value = null)
 * @method static bool isParade(int|string $value = null)
 * @method static bool isPark(int|string $value = null)
 * @method static bool isParklands(int|string $value = null)
 * @method static bool isParkway(int|string $value = null)
 * @method static bool isPart(int|string $value = null)
 * @method static bool isPass(int|string $value = null)
 * @method static bool isPath(int|string $value = null)
 * @method static bool isPiazza(int|string $value = null)
 * @method static bool isPlace(int|string $value = null)
 * @method static bool isPlateau(int|string $value = null)
 * @method static bool isPlaza(int|string $value = null)
 * @method static bool isPocket(int|string $value = null)
 * @method static bool isPoint(int|string $value = null)
 * @method static bool isPort(int|string $value = null)
 * @method static bool isPromenade(int|string $value = null)
 * @method static bool isQuad(int|string $value = null)
 * @method static bool isQuadrangle(int|string $value = null)
 * @method static bool isQuadrant(int|string $value = null)
 * @method static bool isQuay(int|string $value = null)
 * @method static bool isQuays(int|string $value = null)
 * @method static bool isRamble(int|string $value = null)
 * @method static bool isRamp(int|string $value = null)
 * @method static bool isRange(int|string $value = null)
 * @method static bool isReach(int|string $value = null)
 * @method static bool isReserve(int|string $value = null)
 * @method static bool isRest(int|string $value = null)
 * @method static bool isRetreat(int|string $value = null)
 * @method static bool isRide(int|string $value = null)
 * @method static bool isRidge(int|string $value = null)
 * @method static bool isRidgeway(int|string $value = null)
 * @method static bool isRing(int|string $value = null)
 * @method static bool isRise(int|string $value = null)
 * @method static bool isRiver(int|string $value = null)
 * @method static bool isRiverway(int|string $value = null)
 * @method static bool isRiviera(int|string $value = null)
 * @method static bool isRoad(int|string $value = null)
 * @method static bool isRoads(int|string $value = null)
 * @method static bool isRoadside(int|string $value = null)
 * @method static bool isRoadway(int|string $value = null)
 * @method static bool isRonde(int|string $value = null)
 * @method static bool isRosebowl(int|string $value = null)
 * @method static bool isRotary(int|string $value = null)
 * @method static bool isRound(int|string $value = null)
 * @method static bool isRoute(int|string $value = null)
 * @method static bool isRow(int|string $value = null)
 * @method static bool isRue(int|string $value = null)
 * @method static bool isRun(int|string $value = null)
 * @method static bool isSiding(int|string $value = null)
 * @method static bool isSlope(int|string $value = null)
 * @method static bool isSound(int|string $value = null)
 * @method static bool isSpur(int|string $value = null)
 * @method static bool isSquare(int|string $value = null)
 * @method static bool isStairs(int|string $value = null)
 * @method static bool isStatehighway(int|string $value = null)
 * @method static bool isSteps(int|string $value = null)
 * @method static bool isStreet(int|string $value = null)
 * @method static bool isStrip(int|string $value = null)
 * @method static bool isTerrace(int|string $value = null)
 * @method static bool isThoroughfare(int|string $value = null)
 * @method static bool isTollway(int|string $value = null)
 * @method static bool isTop(int|string $value = null)
 * @method static bool isTor(int|string $value = null)
 * @method static bool isTowers(int|string $value = null)
 * @method static bool isTrack(int|string $value = null)
 * @method static bool isTrail(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isTriangle(int|string $value = null)
 * @method static bool isTrunkway(int|string $value = null)
 * @method static bool isTurn(int|string $value = null)
 * @method static bool isUnderpass(int|string $value = null)
 * @method static bool isUpper(int|string $value = null)
 * @method static bool isVale(int|string $value = null)
 * @method static bool isViaduct(int|string $value = null)
 * @method static bool isView(int|string $value = null)
 * @method static bool isVista(int|string $value = null)
 * @method static bool isWade(int|string $value = null)
 * @method static bool isWalk(int|string $value = null)
 * @method static bool isWalkway(int|string $value = null)
 * @method static bool isWay(int|string $value = null)
 * @method static bool isWharf(int|string $value = null)
 * @method static bool isWynd(int|string $value = null)
 * @method static bool isYard(int|string $value = null)
 */
class StreetType extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'access' => 'Access',
            'alley' => 'Alley',
            'alleyway' => 'Alleyway',
            'amble' => 'Amble',
            'anchorage' => 'Anchorage',
            'approach' => 'Approach',
            'arcade' => 'Arcade',
            'artery' => 'Artery',
            'avenue' => 'Avenue',
            'bank' => 'Bank',
            'basin' => 'Basin',
            'beach' => 'Beach',
            'bend' => 'Bend',
            'block' => 'Block',
            'boulevard' => 'Boulevard',
            'brace' => 'Brace',
            'brae' => 'Brae',
            'break' => 'Break',
            'bridge' => 'Bridge',
            'broadway' => 'Broadway',
            'brow' => 'Brow',
            'bypass' => 'Bypass',
            'byway' => 'Byway',
            'causeway' => 'Causeway',
            'centre' => 'Centre',
            'centreway' => 'Centreway',
            'chase' => 'Chase',
            'circle' => 'Circle',
            'circlet' => 'Circlet',
            'circuit' => 'Circuit',
            'circus' => 'Circus',
            'close' => 'Close',
            'colonnade' => 'Colonnade',
            'common' => 'Common',
            'concourse' => 'Concourse',
            'copse' => 'Copse',
            'corner' => 'Corner',
            'corso' => 'Corso',
            'court' => 'Court',
            'courtyard' => 'Courtyard',
            'cove' => 'Cove',
            'crescent' => 'Crescent',
            'crossing' => 'Crossing',
            'crossroad' => 'Crossroad',
            'crossway' => 'Crossway',
            'cruiseway' => 'Cruiseway',
            'cul-De-Sac' => 'Cul-de-sac',
            'cutting' => 'Cutting',
            'dale' => 'Dale',
            'dell' => 'Dell',
            'deviation' => 'Deviation',
            'dip' => 'Dip',
            'distributor' => 'Distributor',
            'drive' => 'Drive',
            'driveway' => 'Driveway',
            'edge' => 'Edge',
            'elbow' => 'Elbow',
            'end' => 'End',
            'entrance' => 'Entrance',
            'esplanade' => 'Esplanade',
            'estate' => 'Estate',
            'expressway' => 'Expressway',
            'extension' => 'Extension',
            'fairway' => 'Fairway',
            'firetrail' => 'FireTrail',
            'flat' => 'Flat',
            'follow' => 'Follow',
            'footway' => 'Footway',
            'foreshore' => 'Foreshore',
            'formation' => 'Formation',
            'freeway' => 'Freeway',
            'front' => 'Front',
            'frontage' => 'Frontage',
            'gap' => 'Gap',
            'garden' => 'Garden',
            'gardens' => 'Gardens',
            'gate' => 'Gate',
            'gates' => 'Gates',
            'glade' => 'Glade',
            'glen' => 'Glen',
            'grange' => 'Grange',
            'green' => 'Green',
            'ground' => 'Ground',
            'grove' => 'Grove',
            'gully' => 'Gully',
            'heights' => 'Heights',
            'highroad' => 'Highroad',
            'highway' => 'Highway',
            'hill' => 'Hill',
            'interchange' => 'Interchange',
            'intersection' => 'Intersection',
            'junction' => 'Junction',
            'key' => 'Key',
            'landing' => 'Landing',
            'lane' => 'Lane',
            'laneway' => 'Laneway',
            'lees' => 'Lees',
            'line' => 'Line',
            'link' => 'Link',
            'little' => 'Little',
            'lookout' => 'Lookout',
            'loop' => 'Loop',
            'lower' => 'Lower',
            'mall' => 'Mall',
            'meander' => 'Meander',
            'mew' => 'Mew',
            'mews' => 'Mews',
            'motorway' => 'Motorway',
            'mount' => 'Mount',
            'nook' => 'Nook',
            'outlook' => 'Outlook',
            'parade' => 'Parade',
            'park' => 'Park',
            'parklands' => 'Parklands',
            'parkway' => 'Parkway',
            'part' => 'Part',
            'pass' => 'Pass',
            'path' => 'Path',
            'piazza' => 'Piazza',
            'place' => 'Place',
            'plateau' => 'Plateau',
            'plaza' => 'Plaza',
            'pocket' => 'Pocket',
            'point' => 'Point',
            'port' => 'Port',
            'promenade' => 'Promenade',
            'quad' => 'Quad',
            'quadrangle' => 'Quadrangle',
            'quadrant' => 'Quadrant',
            'quay' => 'Quay',
            'quays' => 'Quays',
            'ramble' => 'Ramble',
            'ramp' => 'Ramp',
            'range' => 'Range',
            'reach' => 'Reach',
            'reserve' => 'Reserve',
            'rest' => 'Rest',
            'retreat' => 'Retreat',
            'ride' => 'Ride',
            'ridge' => 'Ridge',
            'ridgeway' => 'Ridgeway',
            'ring' => 'Ring',
            'rise' => 'Rise',
            'river' => 'River',
            'riverway' => 'Riverway',
            'riviera' => 'Riviera',
            'road' => 'Road',
            'roads' => 'Roads',
            'roadside' => 'Roadside',
            'roadway' => 'Roadway',
            'ronde' => 'Ronde',
            'rosebowl' => 'Rosebowl',
            'rotary' => 'Rotary',
            'round' => 'Round',
            'route' => 'Route',
            'row' => 'Row',
            'rue' => 'Rue',
            'run' => 'Run',
            'siding' => 'Siding',
            'slope' => 'Slope',
            'sound' => 'Sound',
            'spur' => 'Spur',
            'square' => 'Square',
            'stairs' => 'Stairs',
            'statehighway' => 'StateHighway',
            'steps' => 'Steps',
            'street' => 'Street',
            'strip' => 'Strip',
            'terrace' => 'Terrace',
            'thoroughfare' => 'Thoroughfare',
            'tollway' => 'Tollway',
            'top' => 'Top',
            'tor' => 'Tor',
            'towers' => 'Towers',
            'track' => 'Track',
            'trail' => 'Trail',
            'trailer' => 'Trailer',
            'triangle' => 'Triangle',
            'trunkway' => 'Trunkway',
            'turn' => 'TURN',
            'underpass' => 'Underpass',
            'upper' => 'Upper',
            'vale' => 'Vale',
            'viaduct' => 'Viaduct',
            'view' => 'View',
            'vista' => 'Vista',
            'wade' => 'Wade',
            'walk' => 'Walk',
            'walkway' => 'Walkway',
            'way' => 'Way',
            'wharf' => 'Wharf',
            'wynd' => 'Wynd',
            'yard' => 'Yard',
        ];
    }
}
