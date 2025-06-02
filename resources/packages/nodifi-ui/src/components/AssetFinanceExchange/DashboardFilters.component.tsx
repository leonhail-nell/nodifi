import FilterList from '@mui/icons-material/FilterList';
import { Autocomplete, Button, MenuItem, Popover, Select, Stack, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { format } from 'date-fns';
import { MouseEvent, ReactElement, useCallback, useMemo, useRef, useState } from 'react';
import { ApplicationStatusFilterOptions, DashboardFilterFields, DateFormat } from '../../constants';
import { useAccessibleUsers } from '../../hooks';
import { DashboardFiltersType } from '../../types';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type DashboardFiltersProps = {
  referralHubs: App.ReferralHubs.Data.ReferralHubData[];
  filter: DashboardFiltersType;
  onChange: (data: DashboardFiltersType) => void;
  onClear: () => void;
  showUserFilter: boolean;
  disablePartnerFilter?: boolean;
};

export const DashboardFilters = ({
  referralHubs,
  filter,
  onChange,
  onClear,
  showUserFilter,
  disablePartnerFilter,
}: DashboardFiltersProps): ReactElement => {
  const { data: users } = useAccessibleUsers({ enabled: showUserFilter });

  const showFilterPopover = useRef(false);
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const handleShowFilterPopover = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
    showFilterPopover.current = true;
  }, []);

  const handleHideFilterPopover = useCallback(() => {
    setAnchorEl(null);
    showFilterPopover.current = false;
  }, []);

  const formatDateSelector = useCallback(
    (value: string | null) => (value ? format(new Date(value), 'yyyy-MM-dd') : null),
    []
  );

  const handleChangeFilter = useCallback(
    (type: string, value: string[] | string | null) =>
      onChange({
        ...filter,
        [type]: {
          active: true,
          value: value,
        },
      }),

    [onChange, filter]
  );

  const activeFiltersCount = useMemo(
    () => Object.values(filter).filter((property) => property.active).length,
    [filter]
  );

  return (
    <Stack id="ActiveFilter">
      <Button variant="text" color="inherit" onClick={handleShowFilterPopover}>
        <Stack direction="row" spacing={1} alignItems="center">
          <FilterList fontSize="small" />
          <Typography variant="small">{activeFiltersCount} Active Filters</Typography>
        </Stack>
      </Button>

      <Popover
        id="hidden-popover"
        anchorEl={anchorEl}
        open={showFilterPopover.current}
        onClose={handleHideFilterPopover}
        anchorOrigin={{
          vertical: 'bottom',
          horizontal: 'left',
        }}
        sx={{
          p: 4,
          '& > .MuiPaper-root': {
            borderRadius: '8px',
          },
        }}
      >
        <Stack sx={{ p: 4, width: 340 }}>
          <FieldWrapper
            fieldId="dateFrom"
            label={'Date From'}
            renderField={() => (
              <DesktopDatePicker
                value={filter.dateFrom.value}
                onChange={(value) => handleChangeFilter(DashboardFilterFields.dateFrom, formatDateSelector(value))}
                format={DateFormat.DAY_MONTH_YEAR}
              />
            )}
          />
          <FieldWrapper
            fieldId="dateTo"
            label={'Date To'}
            renderField={() => (
              <DesktopDatePicker
                value={filter.dateTo.value}
                onChange={(value) => handleChangeFilter(DashboardFilterFields.dateTo, formatDateSelector(value))}
                format={DateFormat.DAY_MONTH_YEAR}
              />
            )}
          />
          {showUserFilter && (
            <FieldWrapper
              fieldId="user"
              label="Submitted By"
              renderField={() => (
                <Select
                  value={filter.user.value}
                  onChange={(e) => handleChangeFilter(DashboardFilterFields.user, e.target.value)}
                >
                  <MenuItem value={'all'}>All</MenuItem>
                  {users?.map((user) => (
                    <MenuItem key={user.id} value={user.id}>
                      {user.name}
                    </MenuItem>
                  ))}
                </Select>
              )}
            />
          )}
          {!disablePartnerFilter && (
            <FieldWrapper
              fieldId="partner"
              label="Partner"
              renderField={() => (
                <Select
                  value={filter.referralHub.value}
                  onChange={(e) => handleChangeFilter(DashboardFilterFields.referralHub, e.target.value)}
                >
                  <MenuItem value={'all'}>All</MenuItem>
                  {referralHubs.map((referralHub) => (
                    <MenuItem key={referralHub.id} value={referralHub.id}>
                      {referralHub.name}
                    </MenuItem>
                  ))}
                </Select>
              )}
            />
          )}
          <FieldWrapper
            fieldId="statuses"
            label="Current Status"
            renderField={() => (
              <Autocomplete
                id={'statuses'}
                ChipProps={{ size: 'small' }}
                value={ApplicationStatusFilterOptions.filter((value) => filter.statuses.value.includes(value.value))}
                onChange={(_, val) =>
                  handleChangeFilter(
                    DashboardFilterFields.statuses,
                    val.map((v) => v.value)
                  )
                }
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={ApplicationStatusFilterOptions ?? []}
                renderInput={(params) => <TextField {...params} />}
                multiple
                selectOnFocus
                filterSelectedOptions
                openOnFocus={false}
                limitTags={3}
              />
            )}
          />
          <Stack direction="row" justifyContent="flex-end" alignItems="center" spacing={1}>
            <Button variant="contained" onClick={onClear}>
              Clear Filters
            </Button>
          </Stack>
        </Stack>
      </Popover>
    </Stack>
  );
};
