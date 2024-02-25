import { EquifaxFilters, EquifaxReportTypes, EquifaxUsers, FieldWrapper, TypeOfEquifaxReportTypes } from '@/components';
import { DateFormat, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button, MenuItem, Popover, Select, Stack } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { ReactElement, useCallback } from 'react';

const EquifaxFilterFields = {
  reportType: 'reportType',
  user: 'user',
  dateFrom: 'dateFrom',
  dateTo: 'dateTo',
};
export interface EquifaxReportIndexFilterProps {
  filters: EquifaxFilters;
  onChange: (filters: EquifaxFilters) => void;
  anchorEl?: HTMLElement;
}
export const EquifaxReportIndexFilter = ({
  filters,
  onChange,
  anchorEl,
}: EquifaxReportIndexFilterProps): ReactElement => {
  const [, close, isOpen] = useModal(Modal.EquifaxReportFilterPopover);

  const handleHideFilter = useCallback(() => {
    close();
  }, [close]);

  const applyFilter = useCallback(
    (type: string, value: TypeOfEquifaxReportTypes | string | null) => {
      onChange({
        ...filters,
        [type]: value,
      });
    },
    [filters, onChange]
  );

  const clearFilters = useCallback(() => {
    onChange({
      reportType: EquifaxReportTypes.AllReports,
      user: EquifaxUsers.AllUsers,
      dateFrom: undefined,
      dateTo: undefined,
    });
    close();
  }, [onChange, close]);

  return (
    <Popover
      anchorEl={anchorEl}
      open={isOpen}
      onClose={handleHideFilter}
      anchorOrigin={{
        vertical: 'bottom',
        horizontal: 'left',
      }}
    >
      <Stack direction="column" sx={{ p: 4, width: 340 }}>
        <FieldWrapper
          fieldId="equifaxReportTypeFilter"
          label="Report Type"
          renderField={() => (
            <Select
              value={filters.reportType}
              onChange={(e) => {
                applyFilter(EquifaxFilterFields.reportType, e.target.value);
              }}
            >
              {Object.values(EquifaxReportTypes).map((type) => (
                <MenuItem value={type} key={type}>
                  {type}
                </MenuItem>
              ))}
            </Select>
          )}
        />
        <FieldWrapper
          fieldId="equifaxUserFilter"
          label="User"
          renderField={() => (
            <Select
              value={filters.user}
              onChange={(e) => {
                applyFilter(EquifaxFilterFields.user, e.target.value);
              }}
            >
              {Object.values(EquifaxUsers).map((type) => (
                <MenuItem value={type} key={type}>
                  {type}
                </MenuItem>
              ))}
            </Select>
          )}
        />
        <FieldWrapper
          fieldId="equifaxDateFromFilter"
          label="Start"
          renderField={() => (
            <DesktopDatePicker
              format={DateFormat.DAY_MONTH_YEAR}
              value={filters.dateFrom ?? null}
              disableFuture
              disableHighlightToday
              maxDate={filters.dateTo}
              onChange={(date: string | null) => {
                applyFilter(EquifaxFilterFields.dateFrom, date);
              }}
            />
          )}
        />
        <FieldWrapper
          fieldId="equifaxDateToFilter"
          label="End"
          renderField={() => (
            <DesktopDatePicker
              format={DateFormat.DAY_MONTH_YEAR}
              disableFuture
              disableHighlightToday
              minDate={filters.dateFrom}
              value={filters.dateTo ?? null}
              onChange={(date: string | null) => {
                applyFilter(EquifaxFilterFields.dateTo, date);
              }}
            />
          )}
        />
        <Stack direction="row" justifyContent="flex-end" alignItems="center" spacing={1}>
          <Button variant="contained" onClick={clearFilters}>
            Clear Filters
          </Button>
        </Stack>
      </Stack>
    </Popover>
  );
};
