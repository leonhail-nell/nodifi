import { Autocomplete, Checkbox, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { t } from '@nodifi/i18n';
import { CrmEnumsTaggedRole, NodifiEnumKindsBusiness } from '@nodifi/types';
import { useQueryStates } from 'nuqs';
import { useCallback, useMemo, useState } from 'react';
import { DateFormat } from '../../../constants';
import { useDebounce, useGetIndividuals } from '../../../hooks';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { FilterSidebar } from './FilterSidebar.component';
import { organisationsQueryState } from './OrganisationsFilterSidebar.config';

// Re-export for consumers
export { organisationsFilterSerializer, type OrganisationsFilterState } from './OrganisationsFilterSidebar.config';

export interface OrganisationsFilterErrors extends Record<string, string | undefined> {
  primaryContact?: string;
  entityType?: string;
  role?: string;
  createdFrom?: string;
  createdTo?: string;
  showArchived?: string;
}

interface OrganisationsFilterSidebarProps {
  isOpen: boolean;
  onOpenChange: (open: boolean) => void;
  errors?: OrganisationsFilterErrors;
}

const entityTypeOptions = [
  { id: NodifiEnumKindsBusiness.Company, label: t(NodifiEnumKindsBusiness.Company, { ns: 'kinds' }) },
  { id: NodifiEnumKindsBusiness.Partnership, label: t(NodifiEnumKindsBusiness.Partnership, { ns: 'kinds' }) },
  { id: NodifiEnumKindsBusiness.Trust, label: t(NodifiEnumKindsBusiness.Trust, { ns: 'kinds' }) },
];

const roleOptions = Object.values(CrmEnumsTaggedRole).map((v) => ({
  id: v,
  label: v,
}));

export const OrganisationsFilterSidebar = ({ isOpen, onOpenChange, errors }: OrganisationsFilterSidebarProps) => {
  const [inputValue, setInputValue] = useState('');
  const debounced = useDebounce(inputValue, 200);

  const { data: individualsData, isLoading: individualsLoading } = useGetIndividuals({
    filter: debounced,
  });

  const [filters, setFilters] = useQueryStates(organisationsQueryState);

  // Reconstruct labels for enum values from URL
  const entityTypeValue = useMemo(() => {
    if (!filters.entityType) return [];

    return filters.entityType.map((opt) => {
      const match = entityTypeOptions.find((eto) => eto.id === opt.id);
      return match || opt;
    });
  }, [filters.entityType]);

  const roleValue = useMemo(() => {
    if (!filters.role) return [];

    return filters.role.map((opt) => {
      const match = roleOptions.find((ro) => ro.id === opt.id);
      return match || opt;
    });
  }, [filters.role]);

  const handleClearFilters = useCallback(() => {
    setFilters({
      primaryContact: null,
      entityType: null,
      role: null,
      createdFrom: null,
      createdTo: null,
      showArchived: null,
    });
  }, [setFilters]);

  const primaryContactOptions = useMemo(() => {
    if (!individualsData?.data) return [];

    return individualsData.data.map((individual) => ({
      id: individual.id,
      label: individual.name,
    }));
  }, [individualsData]);

  return (
    <FilterSidebar isOpen={isOpen} onOpenChange={onOpenChange} title="Filters" onClearFilters={handleClearFilters}>
      <FieldWrapper
        fieldId={'primary-contact-filter'}
        label={'Primary Contact'}
        error={!!errors?.primaryContact}
        errorMessage={errors?.primaryContact}
        renderField={(fieldError, id) => (
          <Autocomplete
            id={id}
            multiple={true}
            value={filters.primaryContact ?? []}
            onChange={(_, v) => {
              setFilters({ primaryContact: v.length > 0 ? v : null });
              setInputValue('');
            }}
            inputValue={inputValue}
            onInputChange={(_, newInputValue, reason) => {
              if (reason === 'reset') return;
              setInputValue(newInputValue);
            }}
            disableCloseOnSelect
            options={primaryContactOptions}
            loading={individualsLoading}
            disabled={individualsLoading}
            filterOptions={(x) => x}
            isOptionEqualToValue={(option, value) => option.id === value.id}
            getOptionLabel={(option) => option.label}
            renderInput={(params) => <TextField {...params} error={!!fieldError} />}
            slotProps={{ chip: { size: 'small' } }}
            selectOnFocus
            filterSelectedOptions
            limitTags={2}
          />
        )}
      />

      <FieldWrapper
        fieldId={'entity-type-filter'}
        label={'Entity Type'}
        error={!!errors?.entityType}
        errorMessage={errors?.entityType}
        renderField={(fieldError, id) => (
          <Autocomplete
            id={id}
            multiple={true}
            value={entityTypeValue}
            onChange={(_, v) => {
              setFilters({ entityType: v.length > 0 ? v : null });
            }}
            disableCloseOnSelect
            options={entityTypeOptions}
            isOptionEqualToValue={(option, value) => option.id === value.id}
            getOptionLabel={(option) => option.label}
            renderInput={(params) => <TextField {...params} error={!!fieldError} />}
            slotProps={{ chip: { size: 'small' } }}
            selectOnFocus
            filterSelectedOptions
            limitTags={2}
          />
        )}
      />

      <FieldWrapper
        fieldId={'role-filter'}
        label={'Role'}
        error={!!errors?.role}
        errorMessage={errors?.role}
        renderField={(fieldError, id) => (
          <Autocomplete
            id={id}
            multiple={true}
            value={roleValue}
            onChange={(_, v) => {
              setFilters({ role: v.length > 0 ? v : null });
            }}
            disableCloseOnSelect
            options={roleOptions}
            isOptionEqualToValue={(option, value) => option.id === value.id}
            getOptionLabel={(option) => option.label}
            renderInput={(params) => <TextField {...params} error={!!fieldError} />}
            slotProps={{ chip: { size: 'small' } }}
            selectOnFocus
            filterSelectedOptions
            limitTags={2}
          />
        )}
      />

      <FieldWrapper
        fieldId={'created-filter'}
        label={'Created'}
        error={!!errors?.createdFrom || !!errors?.createdTo}
        errorMessage={errors?.createdFrom || errors?.createdTo}
        renderField={(fieldError) => (
          <Stack direction="row" spacing={1} alignItems="center">
            <DesktopDatePicker
              value={filters.createdFrom}
              onChange={(date) => {
                setFilters({ createdFrom: date });
              }}
              format={DateFormat.DAY_MONTH_YEAR}
              maxDate={filters.createdTo ?? new Date()}
              slotProps={{
                textField: {
                  error: !!fieldError,
                  sx: { flex: 1 },
                },
              }}
            />

            <Typography variant="body1" color="text.secondary">
              -
            </Typography>

            <DesktopDatePicker
              value={filters.createdTo}
              onChange={(date) => {
                setFilters({ createdTo: date });
              }}
              format={DateFormat.DAY_MONTH_YEAR}
              minDate={filters.createdFrom ?? undefined}
              maxDate={new Date()}
              slotProps={{
                textField: {
                  error: !!fieldError,
                  sx: { flex: 1 },
                },
              }}
            />
          </Stack>
        )}
      />

      <FormControlLabel
        label="Show Archived"
        control={
          <Checkbox
            checked={filters.showArchived ?? false}
            onChange={(_, checked) => setFilters({ showArchived: checked || null })}
          />
        }
      />
    </FilterSidebar>
  );
};
