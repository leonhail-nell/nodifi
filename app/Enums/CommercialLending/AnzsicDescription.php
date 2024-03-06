<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AnzsicDescription: string
{
    case Code0111 = 'Nursery production (under cover)';

    case Code0112 = 'Nursery production (outdoors)';

    case Code0113 = 'Turf growing';

    case Code0114 = 'Floriculture production (under cover)';

    case Code0115 = 'Floriculture production (outdoors)';

    case Code0121 = 'Mushroom growing';

    case Code0122 = 'Vegetable growing (under cover)';

    case Code0123 = 'Vegetable growing (outdoors)';

    case Code0131 = 'Grape growing';

    case Code0132 = 'Kiwifruit growing';

    case Code0133 = 'Berry fruit growing';

    case Code0134 = 'Apple and pear growing';

    case Code0135 = 'Stone fruit growing';

    case Code0136 = 'Citrus fruit growing';

    case Code0137 = 'Olive growing';

    case Code0139 = 'Other fruit and tree nut growing';

    case Code0141 = 'Sheep farming (specialised)';

    case Code0142 = 'Beef cattle farming (specialised)';

    case Code0143 = 'Beef cattle feedlots (specialised)';

    case Code0144 = 'Sheep-beef cattle farming';

    case Code0145 = 'Grain-sheep or grain-beef cattle farming';

    case Code0146 = 'Rice growing';

    case Code0149 = 'Other grain growing';

    case Code0151 = 'Sugar cane growing';

    case Code0152 = 'Cotton growing';

    case Code0159 = 'Other crop growing nec';

    case Code0160 = 'Dairy cattle farming';

    case Code0171 = 'Poultry farming (meat)';

    case Code0172 = 'Poultry farming (eggs)';

    case Code0180 = 'Deer farming';

    case Code0191 = 'Horse farming';

    case Code0192 = 'Pig farming';

    case Code0193 = 'Beekeeping';

    case Code0199 = 'Other livestock farming nec';

    case Code0201 = 'Offshore longline and rack aquaculture';

    case Code0202 = 'Offshore caged aquaculture';

    case Code0203 = 'Onshore aquaculture';

    case Code0301 = 'Forestry';

    case Code0302 = 'Logging';

    case Code0411 = 'Rock lobster and crab potting';

    case Code0412 = 'Prawn fishing';

    case Code0413 = 'Line fishing';

    case Code0414 = 'Fish trawling, seining and netting';

    case Code0419 = 'Other fishing';

    case Code0420 = 'Hunting and trapping';

    case Code0510 = 'Forestry support services';

    case Code0521 = 'Cotton ginning';

    case Code0522 = 'Shearing services';

    case Code0529 = 'Other agriculture and fishing support services';

    case Code0600 = 'Coal mining';

    case Code0700 = 'Oil and gas extraction';

    case Code0801 = 'Iron ore mining';

    case Code0802 = 'Bauxite mining';

    case Code0803 = 'Copper ore mining';

    case Code0804 = 'Gold ore mining';

    case Code0805 = 'Mineral sand mining';

    case Code0806 = 'Nickel ore mining';

    case Code0807 = 'Silver-lead-zinc ore mining';

    case Code0809 = 'Other metal ore mining';

    case Code0911 = 'Gravel and sand quarrying';

    case Code0919 = 'Other construction material mining';

    case Code0990 = 'Other non-metallic mineral mining and quarrying';

    case Code1011 = 'Petroleum exploration';

    case Code1012 = 'Mineral exploration';

    case Code1090 = 'Other mining support services';

    case Code1111 = 'Meat processing';

    case Code1112 = 'Poultry processing';

    case Code1113 = 'Cured meat and smallgoods mfg';

    case Code1120 = 'Seafood processing';

    case Code1131 = 'Milk and cream processing';

    case Code1132 = 'Ice cream mfg';

    case Code1133 = 'Cheese and other dairy product mfg';

    case Code1140 = 'Fruit and vegetable processing';

    case Code1150 = 'Oil and fat mfg';

    case Code1161 = 'Grain mill product mfg';

    case Code1162 = 'Cereal, pasta and baking mix mfg';

    case Code1171 = 'Bread mfg (factory based)';

    case Code1172 = 'Cake and pastry mfg (factory based)';

    case Code1173 = 'Biscuit mfg (factory based)';

    case Code1174 = 'Bakery product mfg (non-factory based)';

    case Code1181 = 'Sugar mfg';

    case Code1182 = 'Confectionary mfg';

    case Code1191 = 'Potato, corn and other crisp mfg';

    case Code1192 = 'Prepared animal and bird feed manufacturing';

    case Code1199 = 'Other food product manufacturing nec';

    case Code1211 = 'Soft drink, cordial and syrup mfg';

    case Code1212 = 'Beer mfg';

    case Code1213 = 'Spirit mfg';

    case Code1214 = 'Wine and other alcoholic beverage mfg';

    case Code1220 = 'Cigarette and tobacco product mfg';

    case Code1311 = 'Wool scouring';

    case Code1312 = 'Natural textile mfg';

    case Code1313 = 'Synthetic textile mfg';

    case Code1320 = 'Leather tanning, fur dressing and leather product mfg';

    case Code1331 = 'Textile floor covering mfg';

    case Code1332 = 'Rope, cordage and twine mfg';

    case Code1333 = 'Cut and sewn textile product mfg';

    case Code1334 = 'Textile finishing and other textile product mfg';

    case Code1340 = 'Knitted product mfg';

    case Code1351 = 'Clothing mfg';

    case Code1352 = 'Footwear mfg';

    case Code1411 = 'Log sawmilling';

    case Code1412 = 'Wood chipping';

    case Code1413 = 'Timber resawing and dressing';

    case Code1491 = 'Prefabricated wooden building mfg';

    case Code1492 = 'Wooden structural fitting and component mfg';

    case Code1493 = 'Veneer and plywood mfg';

    case Code1494 = 'Reconstituted wood product mfg';

    case Code1499 = 'Other wood product mfg nec';

    case Code1510 = 'Pulp, paper and paperboard mfg';

    case Code1521 = 'Corrugated paperboard and paperboard container mfg';

    case Code1522 = 'Paper bag mfg';

    case Code1523 = 'Paper stationery mfg';

    case Code1524 = 'Sanitary paper product mfg';

    case Code1529 = 'Other converted paper product mfg';

    case Code1611 = 'Printing';

    case Code1612 = 'Printing support services';

    case Code1620 = 'Reproduction of recorded media';

    case Code1701 = 'Petroleum refining and petroleum fuel mfg';

    case Code1709 = 'Other petroleum and coal product mfg';

    case Code1811 = 'Industrial gas mfg';

    case Code1812 = 'Basic organic chemical mfg';

    case Code1813 = 'Basic inorganic chemical mfg';

    case Code1821 = 'Synthetic resin and synthetic rubber mfg';

    case Code1829 = 'Other basic polymer mfg';

    case Code1831 = 'Fertiliser mfg';

    case Code1832 = 'Pesticide mfg';

    case Code1841 = 'Human pharmaceutical and medicinal product mfg';

    case Code1842 = 'Veterinary pharmaceutical and medicinal product mfg';

    case Code1851 = 'Cleaning compound mfg';

    case Code1852 = 'Cosmetic and toiletry preparation mfg';

    case Code1891 = 'Photographic chemical product mfg';

    case Code1892 = 'Explosive mfg';

    case Code1899 = 'other basic chemical product mfg nec';

    case Code1911 = 'Polymer film and sheet packaging material mfg';

    case Code1912 = 'Rigid and semi-rigid polymer product mfg';

    case Code1913 = 'Polymer foam product mfg';

    case Code1914 = 'Tyre mfg';

    case Code1915 = 'Adhesive mfg';

    case Code1916 = 'Paint and coatings mfg';

    case Code1919 = 'Other polymer product mfg';

    case Code1920 = 'Natural rubber product mfg';

    case Code2010 = 'Glass and glass product mfg';

    case Code2021 = 'Clay brick mfg';

    case Code2029 = 'Other ceramic product mfg';

    case Code2031 = 'Cement and lime mfg';

    case Code2032 = 'Plaster product mfg';

    case Code2033 = 'Ready-mixed concrete mfg';

    case Code2034 = 'Concrete product mfg';

    case Code2090 = 'Other non-metallic mineral product mfg';

    case Code2110 = 'Iron smelting and steel mfg';

    case Code2121 = 'Iron and steel casting';

    case Code2122 = 'Steel pipe and tube mfg';

    case Code2131 = 'Alumina production';

    case Code2132 = 'Aluminium smelting';

    case Code2133 = 'Copper, silver, lead and zinc smelting and refining';

    case Code2139 = 'Other basic non-ferrous metal mfg';

    case Code2141 = 'Non-ferrous metal casting';

    case Code2142 = 'Aluminium rolling, drawing, extruding';

    case Code2149 = 'Other basic non-ferrous metal product mfg';

    case Code2210 = 'Iron and steel forging';

    case Code2221 = 'Structural steel fabricating';

    case Code2222 = 'Prefabricated metal building mfg';

    case Code2223 = 'Architectural aluminium product mfg';

    case Code2224 = 'Metal roof and guttering mfg (except aluminium)';

    case Code2229 = 'Other structural metal product mfg';

    case Code2231 = 'Boiler, tank and other heavy gauge metal container mfg';

    case Code2239 = 'Other metal container mfg';

    case Code2240 = 'Sheet metal product mfg (except metal structural and container products)';

    case Code2291 = 'Spring and wire product mfg';

    case Code2292 = 'Nut, bolt, screw and rivet mfg';

    case Code2293 = 'Metal, coating and finishing';

    case Code2299 = 'Other fabricated metal product mfg nec';

    case Code2311 = 'Motor vehicle mfg';

    case Code2312 = 'Motor vehicle body and trailer mfg';

    case Code2313 = 'Automotive electrical component mfg';

    case Code2319 = 'Other motor vehicle parts mfg';

    case Code2391 = 'Shipbuilding and repair services';

    case Code2392 = 'Boatbuilding and repair services';

    case Code2393 = 'Railway rolling stock mfg and repair services';

    case Code2394 = 'Aircraft mfg and repair services';

    case Code2399 = 'Other transport equipment mfg nec';

    case Code2411 = 'Photographic, optical and opthalmic equipment mfg';

    case Code2412 = 'Medical and surgical equipment mfg';

    case Code2419 = 'Other professional and scientific equipment mfg';

    case Code2421 = 'Computer and electronic office equipment mfg';

    case Code2422 = 'Communication equipment mfg';

    case Code2429 = 'Other electronic equipment mfg';

    case Code2431 = 'Electric cable and wire mfg';

    case Code2432 = 'Electric lighting equipment mfg';

    case Code2439 = 'Other electrical equipment mfg';

    case Code2441 = 'Whiteware appliance mfg';

    case Code2449 = 'Other domestic appliance mfg';

    case Code2451 = 'Pump and compressor mfg';

    case Code2452 = 'Fixed space heating, cooling, ventilation equipment mfg';

    case Code2461 = 'Agricultural machinery and equipment mfg';

    case Code2462 = 'Mining and construction machinery mfg';

    case Code2463 = 'Machine tool and parts mfg';

    case Code2469 = 'Other specialised machinery and equipment mfg';

    case Code2491 = 'Lifting and material handling equipment mfg';

    case Code2499 = 'Other machinery and equipment mfg nec';

    case Code2511 = 'Wooden furniture and upholstered seat mfg';

    case Code2512 = 'Metal furniture mfg';

    case Code2513 = 'Mattress mfg';

    case Code2519 = 'Other furniture mfg';

    case Code2591 = 'Jewellery and silverware mfg';

    case Code2592 = 'Toy, sporting and recreational product mfg';

    case Code2599 = 'Other mfg nec';

    case Code2611 = 'Fossil fuel electricity generation';

    case Code2612 = 'Hydro-electricity generation';

    case Code2619 = 'Other electricity generation';

    case Code2620 = 'Electricity transmission';

    case Code2630 = 'Electricity distribution';

    case Code2640 = 'On-selling electricity and electricity market operation';

    case Code2700 = 'Gas supply';

    case Code2811 = 'Water supply';

    case Code2812 = 'Sewerage and drainage services';

    case Code2911 = 'Solid waste collection services';

    case Code2919 = 'Other waste collection services';

    case Code2921 = 'Waste treatment and disposal services';

    case Code2922 = 'Waste remediation and materials recovery services';

    case Code3011 = 'House construction';

    case Code3019 = 'Other residential building construction';

    case Code3020 = 'Non-residential building construction';

    case Code3101 = 'Road and bridge construction';

    case Code3109 = 'Other heavy and civil engineering construction';

    case Code3211 = 'Land development and subdivisions';

    case Code3212 = 'Site preparation services';

    case Code3221 = 'Concreting services';

    case Code3222 = 'Bricklaying services';

    case Code3223 = 'Roofing services';

    case Code3224 = 'Structural steel erection services';

    case Code3231 = 'Plumbing services';

    case Code3232 = 'Electrical services';

    case Code3233 = 'Air conditioning and heating services';

    case Code3234 = 'Fire and security alarm installation services';

    case Code3239 = 'Other building installation services';

    case Code3241 = 'Plastering and ceiling services';

    case Code3242 = 'Carpentry services';

    case Code3243 = 'Tiling and carpeting services';

    case Code3244 = 'Painting and decorating services';

    case Code3245 = 'Glazing services';

    case Code3291 = 'Landscape construction services';

    case Code3292 = 'Hire of construction machinery with operator';

    case Code3299 = 'Other construction services nec';

    case Code3311 = 'Wool wholesaling';

    case Code3312 = 'Cereal grain wholesaling';

    case Code3319 = 'Other agricultural product wholesaling';

    case Code3321 = 'Petroleum product wholesaling';

    case Code3322 = 'Metal and mineral wholesaling';

    case Code3323 = 'Industrial and agricultural chemical product wholesaling';

    case Code3331 = 'Timber wholesaling';

    case Code3332 = 'Plumbing goods wholesaling';

    case Code3339 = 'Other hardware goods wholesaling';

    case Code3411 = 'Agricultural and construction machinery wholesaling';

    case Code3419 = 'Other specialised industrial machinery and equipment wholesaling';

    case Code3491 = 'Professional and scientific goods wholesaling';

    case Code3492 = 'Computer and computer peripheral wholesaling';

    case Code3493 = 'Telecommunication goods wholesaling';

    case Code3494 = 'Other electrical and electronic goods wholesaling';

    case Code3499 = 'Other machinery and equipment wholesaling nec';

    case Code3501 = 'Car wholesaling';

    case Code3502 = 'Commercial vehicle wholesaling';

    case Code3503 = 'Trailer and other motor vehicle wholesaling';

    case Code3504 = 'Motor vehicle new parts wholesaling';

    case Code3505 = 'Motor vehicle dismantling and used parts wholesaling';

    case Code3601 = 'General line grocery wholesaling';

    case Code3602 = 'Meat, poultry and smallgoods wholesaling';

    case Code3603 = 'Dairy produce wholesaling';

    case Code3604 = 'Fish and seafood wholesaling';

    case Code3605 = 'Fruit and vegetable wholesaling';

    case Code3606 = 'Liquor and tobacco product wholesaling';

    case Code3609 = 'Other grocery wholesaling';

    case Code3711 = 'Textile product wholesaling';

    case Code3712 = 'Clothing and footwear wholesaling';

    case Code3720 = 'Pharmaceutical and toiletry goods wholesaling';

    case Code3731 = 'Furniture and floor coverings wholesaling';

    case Code3732 = 'Jewellery and watch wholesaling';

    case Code3733 = 'Kitchen and diningware wholesaling';

    case Code3734 = 'Toy and sporting goods wholesaling';

    case Code3735 = 'Book and magazine wholesaling';

    case Code3736 = 'Paper product wholesaling';

    case Code3739 = 'Other goods wholesaling nec';

    case Code3800 = 'Commission-based wholesaling';

    case Code3911 = 'Car retailing';

    case Code3912 = 'Motor cycle retailing';

    case Code3913 = 'Trailer and other motor vehicle retailing';

    case Code3921 = 'Motor vehicle parts retailing';

    case Code3922 = 'Tyre retailing';

    case Code4000 = 'Fuel retailing';

    case Code4110 = 'Supermarket and grocery stores';

    case Code4121 = 'Fresh meat, fish and poultry retailing';

    case Code4122 = 'Fruit and vegetable retailing';

    case Code4123 = 'Liquor retailing';

    case Code4129 = 'Other specialised food retailing';

    case Code4211 = 'Furniture retailing';

    case Code4212 = 'Floor coverings retailing';

    case Code4213 = 'Houseware retailing';

    case Code4214 = 'Manchester and other textile goods retailing';

    case Code4221 = 'Electrical, electronic and gas appliance retailing';

    case Code4222 = 'Computer and computer peripheral retailing';

    case Code4229 = 'Other electrical and electronic goods retailing';

    case Code4231 = 'Hardware and building supplies retailing';

    case Code4232 = 'Garden supplies retailing';

    case Code4241 = 'Sport and camping equipment retailing';

    case Code4242 = 'Entertainment media retailing';

    case Code4243 = 'Toy and game retailing';

    case Code4244 = 'Newspaper and book retailing';

    case Code4245 = 'Marine equipment retailing';

    case Code4251 = 'Clothing retailing';

    case Code4252 = 'Footwear retailing';

    case Code4253 = 'Watch and jewellery retailing';

    case Code4259 = 'Other personal accessory retailing';

    case Code4260 = 'Department stores';

    case Code4271 = 'Pharmaceutical, cosmetic and toiletry goods retailing';

    case Code4272 = 'Stationery goods retailing';

    case Code4273 = 'Antique and used goods retailing';

    case Code4274 = 'Flower retailing';

    case Code4279 = 'Other store-based retailing nec';

    case Code4310 = 'Non-store retailing';

    case Code4320 = 'Retail commission-based buying and/or selling';

    case Code4400 = 'Accommodation';

    case Code4511 = 'Cafes and restaurants';

    case Code4512 = 'Takeaway food services';

    case Code4513 = 'Catering services';

    case Code4520 = 'Pubs, tavern and bars';

    case Code4530 = 'Clubs (Hospitality)';

    case Code4610 = 'Road freight transport';

    case Code4621 = 'Interurban and rural bus transport';

    case Code4622 = 'Urban bus transport (including tramway)';

    case Code4623 = 'Taxi and other road transport';

    case Code4710 = 'Rail freight transport';

    case Code4720 = 'Rail passenger transport';

    case Code4810 = 'Water freight transport';

    case Code4820 = 'Water passenger transport';

    case Code4900 = 'Air and space transport';

    case Code5010 = 'Scenic and sightseeing transport';

    case Code5021 = 'Pipeline transport';

    case Code5029 = 'Other transport nec';

    case Code5101 = 'Postal services';

    case Code5102 = 'Courier pick-up and delivery services';

    case Code5211 = 'Stevedoring services';

    case Code5212 = 'Port and water transport terminal operations';

    case Code5219 = 'Other water transport support services';

    case Code5220 = 'Airport operations and other air transport support services';

    case Code5291 = 'Customs agency services';

    case Code5292 = 'Freight forwarding services';

    case Code5299 = 'Other transport support services nec';

    case Code5301 = 'Grain storage services';

    case Code5309 = 'Other warehousing and storage services';

    case Code5411 = 'Newspaper publishing';

    case Code5412 = 'Magazine and other periodical publishing';

    case Code5413 = 'Book publishing';

    case Code5414 = 'Directory and mailing list publishing';

    case Code5419 = 'Other publishing (except software, music and internet)';

    case Code5420 = 'Software publishing';

    case Code5511 = 'Motion picture and video production';

    case Code5512 = 'Motion picture and video distribution';

    case Code5513 = 'Motion picture exhibition';

    case Code5514 = 'Post-production services and other motion picture and video activities';

    case Code5521 = 'Music publishing';

    case Code5522 = 'Music and other sound recording activities';

    case Code5610 = 'Radio broadcasting';

    case Code5621 = 'Free-to-air television broadcasting';

    case Code5622 = 'Cable and other subscription broadcasting';

    case Code5700 = 'Internet publishing and broadcasting';

    case Code5801 = 'Wired telecommunications network operations';

    case Code5802 = 'Other telecommunications network operations';

    case Code5809 = 'Other telecommunications services';

    case Code5910 = 'Internet service providers and web search portals';

    case Code5921 = 'Data processing and web hosting services';

    case Code5922 = 'Electronic information storage services';

    case Code6010 = 'Libraries and archives';

    case Code6020 = 'Other information services';

    case Code6210 = 'Central banking';

    case Code6221 = 'Banking';

    case Code6222 = 'Building society operation';

    case Code6223 = 'Credit union operation';

    case Code6229 = 'Other depository financial intermediation';

    case Code6230 = 'Non-depository financing';

    case Code6240 = 'Financial asset investing';

    case Code6310 = 'Life insurance';

    case Code6321 = 'Health insurance';

    case Code6322 = 'General insurance';

    case Code6330 = 'Superannuation funds';

    case Code6411 = 'Financial asset broking services';

    case Code6419 = 'Other auxiliary finance and investment services';

    case Code6420 = 'Auxiliary insurance services';

    case Code6611 = 'Passenger car rental and hiring';

    case Code6619 = 'Other motor vehicle and transport equipment rental and hiring';

    case Code6620 = 'Farm animals and bloodstock leasing';

    case Code6631 = 'Heavy machinery and scaffolding rental and hiring';

    case Code6632 = 'Video and other electronic media rental and hiring';

    case Code6639 = 'Other goods and equipment rental and hiring nec';

    case Code6640 = 'Non-financial intangible assets (except copyrights) leasing';

    case Code6711 = 'Residential property operators';

    case Code6712 = 'Non-residential property operators';

    case Code6720 = 'Real estate services';

    case Code6910 = 'Scientific research services';

    case Code6921 = 'Architectural services';

    case Code6922 = 'Surveying and mapping services';

    case Code6923 = 'Engineering design and engineering consulting services';

    case Code6924 = 'Other specialised design services';

    case Code6925 = 'Scientific testing and analysis services';

    case Code6931 = 'Legal services';

    case Code6932 = 'Accounting services';

    case Code6940 = 'Advertising services';

    case Code6950 = 'Market research and statistical services';

    case Code6961 = 'Corporate head office management services';

    case Code6962 = 'Management advice and related consulting services';

    case Code6970 = 'Veterinary services';

    case Code6991 = 'Professional photographic services';

    case Code6999 = 'Other professional, scientific and technical services nec';

    case Code7000 = 'Computer system design and related services';

    case Code7211 = 'Employment placement and recruitment services';

    case Code7212 = 'Labour supply services';

    case Code7220 = 'Travel agency service and tour arrangement services';

    case Code7291 = 'Office administrative services';

    case Code7292 = 'Document preparation services';

    case Code7293 = 'Credit reporting and debt collection services';

    case Code7294 = 'Call centre operation';

    case Code7299 = 'Other administrative services nec';

    case Code7311 = 'Building and other industrial cleaning services';

    case Code7312 = 'Building pest control services';

    case Code7313 = 'Gardening services';

    case Code7320 = 'Packaging services';

    case Code7510 = 'Central government administration';

    case Code7520 = 'State government administration';

    case Code7530 = 'Local government administration';

    case Code7504 = 'Justice';

    case Code7551 = 'Domestic government representation';

    case Code7552 = 'Foreign government representation';

    case Code7600 = 'Defence';

    case Code7711 = 'Police services';

    case Code7712 = 'Investigation and security services';

    case Code7713 = 'Fire protection and other emergency services';

    case Code7714 = 'Correctional and detention services';

    case Code7719 = 'Other public order and safety services';

    case Code7720 = 'Regulatory services';

    case Code8010 = 'Preschool education';

    case Code8021 = 'Primary education';

    case Code8022 = 'Secondary education';

    case Code8023 = 'Combined primary and secondary education';

    case Code8024 = 'Special school education';

    case Code8101 = 'Technical and vocational education and training';

    case Code8102 = 'Higher education';

    case Code8211 = 'Sports and physical recreation instruction';

    case Code8212 = 'Arts education';

    case Code8219 = 'Adult, community and other education nec';

    case Code8220 = 'Educational support services';

    case Code8401 = 'Hospitals (except psychiatric hospitals)';

    case Code8402 = 'Psychiatric hospitals';

    case Code8511 = 'General practice medical services';

    case Code8512 = 'Specialist medical services';

    case Code8520 = 'Pathology and diagnostic imaging services';

    case Code8531 = 'Dental services';

    case Code8532 = 'Optometry and optical dispensing';

    case Code8533 = 'Physiotherapy services';

    case Code8534 = 'Chiropractic and osteopathic services';

    case Code8539 = 'Other allied health services';

    case Code8591 = 'Ambulance services';

    case Code8599 = 'Other health care services nec';

    case Code8601 = 'Aged care residential services';

    case Code8609 = 'Other residential care services';

    case Code8710 = 'Child care services';

    case Code8790 = 'Other social assistance services';

    case Code8910 = 'Museum operation';

    case Code8921 = 'Zoological and botanical gardens operation';

    case Code8922 = 'Nature reserves and conservation parks operation';

    case Code9001 = 'Performing arts operation';

    case Code9002 = 'Creative artists, musicians, writers and performers';

    case Code9003 = 'Performing arts venue operation';

    case Code9111 = 'Health and fitness centres and gymnasia operation';

    case Code9112 = 'Sports and physical recreation clubs and sports professionals';

    case Code9113 = 'Sports and physical recreation venues, grounds and facilities operation';

    case Code9114 = 'Sports and physical recreation administrative service';

    case Code9121 = 'Horse and dog racing administration and track operations';

    case Code9129 = 'Other horse and dog racing activities';

    case Code9131 = 'Amusement parks and centres operation';

    case Code9139 = 'Amusement and other recreational activities nec';

    case Code9201 = 'Casino operation';

    case Code9202 = 'Lottery operation';

    case Code9209 = 'Other gambling activities';

    case Code9411 = 'Automotive electrical services';

    case Code9412 = 'Automotive body, paint and interior repair';

    case Code9419 = 'Other automotive repair and maintenance';

    case Code9421 = 'Domestic appliance and repair and maintenance';

    case Code9422 = 'Electronic (except domestic appliance) and precision equipment repair and maintenance';

    case Code9429 = 'Other machinery and equipment repair maintenance';

    case Code9491 = 'Clothing and footwear repair';

    case Code9499 = 'Other repair and maintenance nec';

    case Code9511 = 'Hairdressing and beauty services';

    case Code9512 = 'Diet and weight reduction centre operation';

    case Code9520 = 'Funeral, crematorium and cemetery services';

    case Code9531 = 'Laundry and dry-cleaning services';

    case Code9532 = 'Photographic film processing';

    case Code9533 = 'Parking services';

    case Code9534 = 'Brothel keeping and prostitution services';

    case Code9539 = 'Other personal services nec';

    case Code9540 = 'Religious services';

    case Code9551 = 'Business and professional association services';

    case Code9552 = 'Labour association services';

    case Code9559 = 'Other interest group services nec';

    case Code9601 = 'Private households employing staff';

    case Code9602 = 'Undifferentiated goods-producing activities of private households for own use';

    case Code9603 = 'Undifferentiated service-producing activities of private households for own use';
}
