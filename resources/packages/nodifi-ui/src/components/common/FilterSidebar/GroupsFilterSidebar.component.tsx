import { Checkbox, FormControlLabel, Stack, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { useQueryStates } from 'nuqs';
import { useCallback } from 'react';
import { DateFormat } from '../../../constants';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { FilterSidebar } from './FilterSidebar.component';
import { groupsQueryState } from './GroupsFilterSidebar.config';

// Re-export for consumers
export { groupsFilterSerializer, type GroupsFilterState } from './GroupsFilterSidebar.config';

export interface GroupsFilterErrors extends Record<string, string | undefined> {
  createdFrom?: string;
  createdTo?: string;
  showArchived?: string;
}

interface GroupsFilterSidebarProps {
  isOpen: boolean;
  onOpenChange: (open: boolean) => void;
  errors?: GroupsFilterErrors;
}

export const GroupsFilterSidebar = ({ isOpen, onOpenChange, errors }: GroupsFilterSidebarProps) => {
  const [filters, setFilters] = useQueryStates(groupsQueryState);

  const handleClearFilters = useCallback(() => {
    setFilters({
      createdFrom: null,
      createdTo: null,
      showArchived: null,
    });
  }, [setFilters]);

  return (
    <FilterSidebar isOpen={isOpen} onOpenChange={onOpenChange} title="Filters" onClearFilters={handleClearFilters}>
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
