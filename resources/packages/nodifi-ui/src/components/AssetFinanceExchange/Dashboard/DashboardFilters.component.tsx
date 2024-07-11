import { FieldWrapper } from '@/components';
import { ApplicationStatusFilterOptions, DashboardFilterFields, DateFormat } from '@/constants';
import { useAccessibleUsers, useGetReferralHubs } from '@/hooks';
import { DashboardFiltersType } from '@/types';
import { FilterList } from '@mui/icons-material';
import { Button, MenuItem, Popover, Select, Stack, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { MouseEvent, ReactElement, useCallback, useMemo, useRef, useState } from 'react';

export const DashboardFilters = ({
  filter,
  onChange,
  onClear,
}: {
  filter: DashboardFiltersType;
  onChange: (data: DashboardFiltersType) => void;
  onClear: () => void;
}): ReactElement => {
  const { items: partners } = useGetReferralHubs({ perPage: 10 });
  const { data: users } = useAccessibleUsers();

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

  const handleChangeFilter = useCallback(
    (type: string, value: string | null) =>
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
                onChange={(value) => handleChangeFilter(DashboardFilterFields.dateFrom, value)}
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
                onChange={(value) => handleChangeFilter(DashboardFilterFields.dateTo, value)}
                format={DateFormat.DAY_MONTH_YEAR}
              />
            )}
          />
          <FieldWrapper
            fieldId="user"
            label="Submitted By"
            renderField={() => (
              <Select
                value={filter.user.value}
                onChange={(e) => handleChangeFilter(DashboardFilterFields.user, e.target.value)}
              >
                <MenuItem value={'All Users'}>All Users</MenuItem>
                {users?.map((user) => (
                  <MenuItem key={user.id} value={user.id}>
                    {user.name}
                  </MenuItem>
                ))}
              </Select>
            )}
          />
          <FieldWrapper
            fieldId="partner"
            label="Partner"
            renderField={() => (
              <Select
                value={filter.referralHub.value}
                onChange={(e) => handleChangeFilter(DashboardFilterFields.referralHub, e.target.value)}
              >
                <MenuItem value={'All'}>All</MenuItem>
                {partners.map((referralHub) => (
                  <MenuItem key={referralHub.id} value={referralHub.id}>
                    {referralHub.name}
                  </MenuItem>
                ))}
              </Select>
            )}
          />
          <FieldWrapper
            fieldId="status"
            label="Current Status"
            renderField={() => (
              <Select
                value={filter.status.value}
                onChange={(e) => handleChangeFilter(DashboardFilterFields.status, e.target.value)}
              >
                {ApplicationStatusFilterOptions.map((status) => (
                  <MenuItem key={status.value} value={status.value}>
                    {status.label}
                  </MenuItem>
                ))}
              </Select>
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
