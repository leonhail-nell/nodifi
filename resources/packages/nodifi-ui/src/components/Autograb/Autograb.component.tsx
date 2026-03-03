import { maskitoParseNumber } from '@maskito/kit';
import Search from '@mui/icons-material/Search';
import {
  Autocomplete,
  Button,
  CircularProgress,
  FormLabel,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
} from '@mui/material';
import { EnumsAuState } from '@nodifi/types';
import { useCallback, useEffect, useMemo, useRef, useState, type MutableRefObject } from 'react';
import {
  useAutograbFacets,
  useAutograbRegoSearch,
  useAutograbSearchVehicles,
  useAutograbValuation,
  useAutograbVehicle,
  useAutograbVinSearch,
} from '../../hooks';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { AutograbPlaceholder } from './AutograbPlaceholder.component';
import { AutograbVehicleCard } from './AutograbVehicleCard.component';
import { AutograbVehicleSelector } from './AutograbVehicleSelector.component';

const SearchModes = {
  makeModel: 'make-model',
  vin: 'vin',
  rego: 'rego',
} as const;

type SearchMode = (typeof SearchModes)[keyof typeof SearchModes];

interface AutograbProps {
  onSelected?: (vehicle?: App.Autograb.Data.VehicleData | null) => void;
  onChangeKilometers?: (kilometers: number) => void;
  enableVinSearch?: boolean;
  enableRegoSearch?: boolean;
}

export const Autograb = ({
  onSelected,
  onChangeKilometers,
  enableVinSearch = false,
  enableRegoSearch = false,
}: AutograbProps) => {
  const showToggle = enableVinSearch || enableRegoSearch;
  const [searchMode, setSearchMode] = useState<SearchMode>(SearchModes.makeModel);
  const stateOptions = useMemo(() => Object.values(EnumsAuState), []);

  // Make/Model state
  const [make, setMake] = useState<string | null>(null);
  const [model, setModel] = useState<string | null>(null);
  const [badge, setBadge] = useState<string | null>(null);
  const [year, setYear] = useState<string | null>(null);

  // VIN state
  const [vin, setVin] = useState('');

  // Rego state
  const [rego, setRego] = useState('');
  const [regoState, setRegoState] = useState<string | null>(null);

  // Shared state
  const [selectedVehicleId, setSelectedVehicleId] = useState<string | null>(null);
  const [actualKilometers, setActualKilometers] = useState<string>('0');
  const kmsInitialised = useRef(false);
  const baseValuation = useRef<App.Autograb.Data.ValuationPredictionData | null>(
    null
  ) as MutableRefObject<App.Autograb.Data.ValuationPredictionData | null>;

  // Make/Model hooks
  const years = useAutograbFacets('year');
  const makes = useAutograbFacets('make', { year }, !!year);
  const models = useAutograbFacets('model', { year, make }, !!year && !!make);
  const badges = useAutograbFacets('badge', { year, make, model }, !!year && !!make && !!model);
  const searchResults = useAutograbSearchVehicles({ year, make, model, badge }, !!year && !!make && !!model && !!badge);

  // VIN/Rego hooks (triggered via refetch on button click)
  const vinSearch = useAutograbVinSearch(vin);
  const regoSearch = useAutograbRegoSearch(rego, regoState ?? '');
  const [isSearching, setIsSearching] = useState(false);

  // Shared hooks — vehicleDetail is used for display in ALL modes
  const vehicleDetail = useAutograbVehicle(selectedVehicleId);
  const valuation = useAutograbValuation(selectedVehicleId, maskitoParseNumber(actualKilometers) || undefined);

  const handleSearchModeChange = useCallback((_e: React.MouseEvent<HTMLElement>, value: SearchMode | null) => {
    if (!value) return;
    setSearchMode(value);
    setMake(null);
    setModel(null);
    setBadge(null);
    setYear(null);
    setVin('');
    setRego('');
    setRegoState(null);
    setSelectedVehicleId(null);
    setActualKilometers('0');
    kmsInitialised.current = false;
    baseValuation.current = null;
  }, []);

  const handleSetYear = useCallback((value: string | null) => {
    setYear(value);
    setMake(null);
    setModel(null);
    setBadge(null);
    setSelectedVehicleId(null);
  }, []);

  const handleSetMake = useCallback((value: string | null) => {
    setMake(value);
    setModel(null);
    setBadge(null);
    setSelectedVehicleId(null);
  }, []);

  const handleSetModel = useCallback((value: string | null) => {
    setModel(value);
    setBadge(null);
    setSelectedVehicleId(null);
  }, []);

  const handleSetBadge = useCallback((value: string | null) => {
    setBadge(value);
    setSelectedVehicleId(null);
  }, []);

  const handleSelectVehicle = useCallback((vehicle: App.Autograb.Data.VehicleData) => {
    setSelectedVehicleId(vehicle.id);
    setActualKilometers('0');
    kmsInitialised.current = false;
    baseValuation.current = null;
  }, []);

  const handleVinSearch = useCallback(async () => {
    setIsSearching(true);
    setSelectedVehicleId(null);
    const result = await vinSearch.refetch();
    if (result.data?.id) {
      setSelectedVehicleId(result.data.id);
      setActualKilometers('0');
      kmsInitialised.current = false;
      baseValuation.current = null;
    }
    setIsSearching(false);
  }, [vinSearch]);

  const handleRegoSearch = useCallback(async () => {
    setIsSearching(true);
    setSelectedVehicleId(null);
    const result = await regoSearch.refetch();
    if (result.data?.id) {
      setSelectedVehicleId(result.data.id);
      setActualKilometers('0');
      kmsInitialised.current = false;
      baseValuation.current = null;
    }
    setIsSearching(false);
  }, [regoSearch]);

  useEffect(() => {
    if (valuation.data && !kmsInitialised.current) {
      baseValuation.current = valuation.data;

      if (valuation.data.kms) {
        setActualKilometers(String(valuation.data.kms));
      }

      kmsInitialised.current = true;
    }
  }, [valuation.data]);

  useEffect(() => {
    onSelected?.(vehicleDetail.data);
  }, [onSelected, vehicleDetail.data]);

  useEffect(() => {
    if (onChangeKilometers) {
      onChangeKilometers(maskitoParseNumber(actualKilometers) ?? 0);
    }
  }, [actualKilometers, onChangeKilometers]);

  const vehicleIsLoaded = selectedVehicleId && vehicleDetail.isSuccess && vehicleDetail.data;

  return (
    <LayoutGrid spacing={4} breakPoints={{ xs: 12, md: 6 }}>
      <Stack display={'flex'} direction={'column'} flex={1}>
        {showToggle && (
          <ToggleButtonGroup
            value={searchMode}
            exclusive
            onChange={handleSearchModeChange}
            fullWidth
            size={'small'}
            sx={{ marginBottom: 2 }}
          >
            <ToggleButton value={SearchModes.makeModel}>Make / Model</ToggleButton>
            {enableVinSearch && <ToggleButton value={SearchModes.vin}>VIN</ToggleButton>}
            {enableRegoSearch && <ToggleButton value={SearchModes.rego}>Registration</ToggleButton>}
          </ToggleButtonGroup>
        )}

        {searchMode === SearchModes.makeModel && (
          <>
            <FieldWrapper
              fieldId="year"
              label="Year"
              renderField={(error) => (
                <Autocomplete
                  id="year"
                  value={year}
                  disabled={!years.isSuccess}
                  options={years.data?.map((f) => f.value) ?? []}
                  size={'small'}
                  onChange={(_e, option) => handleSetYear(option)}
                  isOptionEqualToValue={(option, value) => option === value}
                  renderInput={(params) => <TextField {...params} error={error} />}
                />
              )}
            />
            <FieldWrapper
              fieldId="make"
              label="Manufacturer"
              renderField={(error) => (
                <Autocomplete
                  id="make"
                  value={make}
                  options={makes.data?.map((f) => f.value) ?? []}
                  disabled={!makes.isSuccess || !year}
                  size={'small'}
                  onChange={(_e, option) => handleSetMake(option)}
                  isOptionEqualToValue={(option, value) => option === value}
                  renderInput={(params) => <TextField {...params} error={error} />}
                />
              )}
            />
            <FieldWrapper
              fieldId="model"
              label="Model"
              renderField={(error) => (
                <Autocomplete
                  id="model"
                  value={model}
                  options={models.data?.map((f) => f.value) ?? []}
                  disabled={!models.isSuccess || !make}
                  onChange={(_e, option) => handleSetModel(option)}
                  size={'small'}
                  isOptionEqualToValue={(option, value) => option === value}
                  renderInput={(params) => <TextField {...params} error={error} />}
                />
              )}
            />
            <FieldWrapper
              fieldId="badge"
              label="Badge"
              renderField={(error) => (
                <Autocomplete
                  id="badge"
                  value={badge}
                  options={badges.data?.map((f) => f.value) ?? []}
                  disabled={!badges.isSuccess || !model}
                  onChange={(_e, option) => handleSetBadge(option)}
                  size={'small'}
                  isOptionEqualToValue={(option, value) => option === value}
                  renderInput={(params) => <TextField {...params} error={error} />}
                />
              )}
            />
            <FormLabel sx={{ marginBottom: 0.5 }}>Select Vehicle</FormLabel>
            <AutograbVehicleSelector
              selectedVehicleId={selectedVehicleId}
              vehicles={searchResults.data}
              handleSelectVehicle={handleSelectVehicle}
            />
          </>
        )}

        {searchMode === SearchModes.vin && (
          <>
            <FieldWrapper
              fieldId="vin"
              label="VIN"
              renderField={(error) => (
                <TextField
                  id="vin"
                  value={vin}
                  onChange={(e) => setVin(e.target.value.toUpperCase())}
                  size={'small'}
                  placeholder={'Enter 17-character VIN'}
                  error={error}
                  inputProps={{ maxLength: 17 }}
                />
              )}
            />
            <Button
              variant={'contained'}
              size={'small'}
              disabled={vin.length !== 17 || isSearching}
              startIcon={isSearching ? <CircularProgress size={16} /> : <Search />}
              onClick={handleVinSearch}
            >
              Search
            </Button>
          </>
        )}

        {searchMode === SearchModes.rego && (
          <>
            <FieldWrapper
              fieldId="rego"
              label="Registration"
              renderField={(error) => (
                <TextField
                  id="rego"
                  value={rego}
                  onChange={(e) => setRego(e.target.value.toUpperCase())}
                  size={'small'}
                  placeholder={'Enter registration number'}
                  error={error}
                />
              )}
            />
            <FieldWrapper
              fieldId="regoState"
              label="State"
              renderField={(error) => (
                <Autocomplete
                  id="regoState"
                  value={regoState}
                  options={stateOptions}
                  size={'small'}
                  onChange={(_e, option) => setRegoState(option)}
                  isOptionEqualToValue={(option, value) => option === value}
                  renderInput={(params) => <TextField {...params} error={error} placeholder={'Select state'} />}
                />
              )}
            />
            <Button
              variant={'contained'}
              size={'small'}
              disabled={!rego || !regoState || isSearching}
              startIcon={isSearching ? <CircularProgress size={16} /> : <Search />}
              onClick={handleRegoSearch}
            >
              Search
            </Button>
          </>
        )}
      </Stack>
      {vehicleIsLoaded && vehicleDetail.data ? (
        <AutograbVehicleCard
          vehicle={vehicleDetail.data}
          valuation={valuation.data}
          baseValuation={baseValuation.current ?? undefined}
          valuationIsLoading={valuation.isFetching}
          actualKilometers={actualKilometers}
          setActualKilometers={setActualKilometers}
        />
      ) : (
        <AutograbPlaceholder />
      )}
    </LayoutGrid>
  );
};
