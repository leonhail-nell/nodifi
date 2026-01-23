import { Autocomplete, MenuItem, Select, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { format } from 'date-fns';
import { ReactElement, useCallback } from 'react';
import { ApplicationStatusFilterOptions, DashboardFilterFields, DateFormat } from '../../constants';
import { useAccessibleUsers } from '../../hooks';
import { DashboardFiltersType } from '../../types';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { FiltersPopup } from '../Tables/FiltersPopup.component';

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
  const { data: users } = useAccessibleUsers({ enabled: showUserFilter, canOwnApplications: true });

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

  return (
    <FiltersPopup onClear={onClear} filter={filter}>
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
              {users?.data?.map((user) => (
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
    </FiltersPopup>
  );
};
