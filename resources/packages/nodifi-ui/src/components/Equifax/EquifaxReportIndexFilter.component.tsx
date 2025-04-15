import { Button, MenuItem, Popover, Select, Stack } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { EquifaxEnumsReportType } from '@nodifi/types';
import { format } from 'date-fns';
import { ReactElement, useCallback, useEffect, useState } from 'react';
import {
  DateFormat,
  EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
  EQUIFAX_FILTER_USER_DEFAULT_VALUE,
  Modal,
} from '../../constants';
import { useDefaultGroupUsers, useModal } from '../../hooks';
import { EquifaxFilters } from '../../types';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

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
  const [users, setUsers] = useState<App.Data.UserData[]>([]);

  const { data: usersData, isSuccess } = useDefaultGroupUsers();

  const handleHideFilter = useCallback(() => {
    close();
  }, [close]);

  const applyFilter = useCallback(
    (type: string, value: string | null) => {
      onChange({
        ...filters,
        [type]: value,
      });
    },
    [filters, onChange]
  );

  const clearFilters = useCallback(() => {
    onChange({
      reportType: EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
      user: EQUIFAX_FILTER_USER_DEFAULT_VALUE,
      dateFrom: undefined,
      dateTo: undefined,
    });
    close();
  }, [onChange, close]);

  useEffect(() => {
    if (!isSuccess) return;
    setUsers(usersData || []);
  }, [usersData, setUsers, isSuccess]);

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
              <MenuItem value={EQUIFAX_FILTER_REPORT_DEFAULT_VALUE}>All Reports</MenuItem>
              {[
                EquifaxEnumsReportType.ScoreSeeker,
                EquifaxEnumsReportType.Apply,
                EquifaxEnumsReportType.PpsrSearch,
                EquifaxEnumsReportType.CompanyBeneficialOwnership,
                EquifaxEnumsReportType.CompanyFileCurrent,
              ].map((type) => (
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
              <MenuItem value={EQUIFAX_FILTER_USER_DEFAULT_VALUE}>All Users</MenuItem>
              {users.map((user) => (
                <MenuItem value={user.id} key={user.id}>
                  {user.name}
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
                applyFilter(EquifaxFilterFields.dateFrom, date ? format(date, 'yyyy-MM-dd') : null);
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
                applyFilter(EquifaxFilterFields.dateTo, date ? format(date, 'yyyy-MM-dd') : null);
              }}
            />
          )}
        />
        <Stack direction="row" justifyContent="flex-end" alignItems="center" spacing={1}>
          <Button variant="light" onClick={clearFilters}>
            Clear Filters
          </Button>
        </Stack>
      </Stack>
    </Popover>
  );
};
