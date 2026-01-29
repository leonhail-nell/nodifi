import { Autocomplete, Checkbox, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsListProduct, EnumsApplicationsListStatus } from '@nodifi/types';
import { useQueryStates } from 'nuqs';
import { useCallback, useMemo, useState } from 'react';
import { DateFormat } from '../../../constants';
import { useDebounce, useLenders } from '../../../hooks';
import { useAccessibleUsers } from '../../../hooks/useAccessibleUsers';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { dealsQueryState } from './DealsFilterSidebar.config';
import { FilterSidebar } from './FilterSidebar.component';

// Re-export for consumers
export { dealsFilterSerializer, type DealsFilterState } from './DealsFilterSidebar.config';

export interface DealsFilterErrors extends Record<string, string | undefined> {
  ownerUserFilter?: string;
  product?: string;
  lenders?: string;
  statuses?: string;
  dateFrom?: string;
  dateTo?: string;
  archived?: string;
}

interface DealsFilterSidebarProps {
  isOpen: boolean;
  onOpenChange: (open: boolean) => void;
  errors?: DealsFilterErrors;
}

export const DealsFilterSidebar = ({ isOpen, onOpenChange, errors }: DealsFilterSidebarProps) => {
  const [inputValue, setInputValue] = useState('');
  const debounced = useDebounce(inputValue, 200);

  const { data: usersData, isLoading: usersLoading } = useAccessibleUsers({
    canOwnApplications: true,
    filter: debounced,
  });

  const { data: lendersData, isLoading: lendersLoading } = useLenders();

  const [filters, setFilters] = useQueryStates(dealsQueryState);

  // Memoize enum options to maintain referential stability
  const productOptions = useMemo(
    () =>
      Object.values(EnumsApplicationsListProduct).map((v) => ({
        id: v,
        label: v,
      })),
    []
  );

  const statusOptions = useMemo(
    () =>
      Object.values(EnumsApplicationsListStatus).map((v) => ({
        id: v,
        label: t(`status.${v}`, { ns: 'applications' }),
      })),
    []
  );

  // Reconstruct labels for enum values from URL
  // This ensures selected values show translated labels
  const productValue = useMemo(() => {
    if (!filters.product) return [];

    return filters.product.map((opt) => {
      const match = productOptions.find((po) => po.id === opt.id);
      return match || opt;
    });
  }, [filters.product, productOptions]);

  const statusValue = useMemo(() => {
    if (!filters.statuses) return [];

    return filters.statuses.map((opt) => {
      const match = statusOptions.find((so) => so.id === opt.id);
      return match || opt;
    });
  }, [filters.statuses, statusOptions]);

  const handleClearFilters = useCallback(() => {
    setFilters({
      ownerUserFilter: null,
      product: null,
      lenders: null,
      statuses: null,
      dateFrom: null,
      dateTo: null,
      archived: null,
    });
  }, [setFilters]);

  const assignedToOptions = useMemo(() => {
    if (!usersData?.data) return [];

    return usersData.data.map((user) => ({
      id: user.id,
      label: user.name,
    }));
  }, [usersData]);

  const lenderOptions = useMemo(() => {
    if (!lendersData) return [];

    return lendersData.map((lender) => ({
      id: String(lender.id),
      label: lender.name,
    }));
  }, [lendersData]);

  return (
    <FilterSidebar isOpen={isOpen} onOpenChange={onOpenChange} title="Filters" onClearFilters={handleClearFilters}>
      <FieldWrapper
        fieldId={'assigned-to-filter'}
        label={'Assigned To'}
        error={!!errors?.ownerUserFilter}
        errorMessage={errors?.ownerUserFilter}
        renderField={(fieldError, id) => (
          <Autocomplete
            id={id}
            multiple={true}
            value={filters.ownerUserFilter ?? []}
            onChange={(_, v) => {
              setFilters({ ownerUserFilter: v.length > 0 ? v : null });
              setInputValue('');
            }}
            inputValue={inputValue}
            onInputChange={(_, newInputValue, reason) => {
              if (reason === 'reset') return;
              setInputValue(newInputValue);
            }}
            disableCloseOnSelect
            options={assignedToOptions}
            loading={usersLoading}
            disabled={usersLoading}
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
        fieldId={'product-filter'}
        label={'Product'}
        error={!!errors?.product}
        errorMessage={errors?.product}
        renderField={(fieldError, id) => (
          <Autocomplete
            id={id}
            multiple={true}
            value={productValue}
            onChange={(_, v) => {
              setFilters({ product: v.length > 0 ? v : null });
            }}
            disableCloseOnSelect
            options={productOptions}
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
        fieldId={'lender-filter'}
        label={'Lender'}
        error={!!errors?.lenders}
        errorMessage={errors?.lenders}
        renderField={(fieldError, id) => (
          <Autocomplete
            id={id}
            multiple={true}
            value={filters.lenders ?? []}
            onChange={(_, v) => {
              setFilters({ lenders: v.length > 0 ? v : null });
            }}
            loading={lendersLoading}
            disableCloseOnSelect
            options={lenderOptions}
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
        fieldId={'status-filter'}
        label={'Status'}
        error={!!errors?.statuses}
        errorMessage={errors?.statuses}
        renderField={(fieldError, id) => (
          <Autocomplete
            id={id}
            multiple={true}
            value={statusValue}
            onChange={(_, v) => {
              setFilters({ statuses: v.length > 0 ? v : null });
            }}
            disableCloseOnSelect
            options={statusOptions}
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
        error={!!errors?.dateFrom || !!errors?.dateTo}
        errorMessage={errors?.dateFrom || errors?.dateTo}
        renderField={(fieldError) => (
          <Stack direction="row" spacing={1} alignItems="center">
            <DesktopDatePicker
              value={filters.dateFrom}
              onChange={(date) => {
                setFilters({ dateFrom: date });
              }}
              format={DateFormat.DAY_MONTH_YEAR}
              maxDate={filters.dateTo ?? new Date()}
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
              value={filters.dateTo}
              onChange={(date) => {
                setFilters({ dateTo: date });
              }}
              format={DateFormat.DAY_MONTH_YEAR}
              minDate={filters.dateFrom ?? undefined}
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
            checked={filters.archived ?? false}
            onChange={(_, checked) => setFilters({ archived: checked || null })}
          />
        }
      />
    </FilterSidebar>
  );
};
