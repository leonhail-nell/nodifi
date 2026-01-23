import { Autocomplete, InputAdornment, Stack, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsListProduct, EnumsApplicationsListStatus } from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import { format } from 'date-fns';
import { ReactElement, useCallback, useMemo, useState } from 'react';
import { NumericFormat } from 'react-number-format';
import { DateFormat } from '../../constants';
import { useAccessibleUsers, useDebounce, useLenders } from '../../hooks';
import { ApplicationFilter } from '../../hooks/useApplications';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { FiltersPopup } from '../Tables/FiltersPopup.component';

type ApplicationFiltersProps = {
  filter: ApplicationFilter;
  onChange: (data: ApplicationFilter) => void;
  onClear?: () => void;
  showUserFilter: boolean;
};

export const ApplicationFilters = ({
  filter,
  onChange,
  onClear,
  showUserFilter,
}: ApplicationFiltersProps): ReactElement => {
  const [accessibleUserSearch, setAccessibleUserSearch] = useState<string>('');
  const debouncedUserSearchFilter = useDebounce(accessibleUserSearch, 400);

  const { data: assignees, isFetching: isFetchingAssignees } = useAccessibleUsers({
    enabled: showUserFilter,
    canOwnApplications: true,
    filter: debouncedUserSearchFilter,
  });
  const { data: lenders, isFetching: isFetchingLenders } = useLenders({ includeOther: true });
  const [selectedUsers, setSelectedUser] = useState<App.Data.UserListData[]>();
  const [minLoanAmount, setMinLoanAmount] = useState<string | null>(null);
  const [maxLoanAmount, setMaxLoanAmount] = useState<string | null>(null);

  const handleChangeFilters = useCallback(
    (type: string, value: string[] | string | null) => {
      onChange({
        ...filter,
        [type]: {
          active: value !== null && value.length > 0,
          value: value,
        },
      });
    },
    [onChange, filter]
  );

  const handleClearFilters = useCallback(() => {
    setMinLoanAmount(null);
    setMaxLoanAmount(null);
    onClear?.();
  }, [onClear]);

  const ApplicationFilterFields = {
    ownerUserFilter: 'ownerUserFilter',
    product: 'product',
    statuses: 'statuses',
    lenders: 'lenders',
    requiredLoanAmountMin: 'requiredLoanAmountMin',
    requiredLoanAmountMax: 'requiredLoanAmountMax',
    createdFrom: 'dateFrom',
    createdTo: 'dateTo',
  } as const;

  const isAmountInvalid = useMemo((): boolean => {
    return maxLoanAmount !== null && Number(minLoanAmount) > Number(maxLoanAmount);
  }, [maxLoanAmount, minLoanAmount]);

  const formatDateSelector = useCallback((value: Date | null) => (value ? format(value, 'yyyy-MM-dd') : null), []);

  return (
    <FiltersPopup onClear={handleClearFilters} filter={filter}>
      {showUserFilter && (
        <FieldWrapper
          fieldId={'assignTo'}
          label={'Assigned To'}
          renderField={(_, id) => (
            <Autocomplete
              id={id}
              slotProps={{ chip: { size: 'small' } }}
              value={selectedUsers?.filter((value) => filter.ownerUserFilter.value?.includes(value.id)) || []}
              onChange={(_, val) => {
                setSelectedUser(val);
                handleChangeFilters(
                  ApplicationFilterFields.ownerUserFilter,
                  val?.map((value) => value?.id).filter(Boolean) || []
                );
              }}
              onInputChange={(_, newInputValue) => {
                setAccessibleUserSearch(newInputValue);
              }}
              isOptionEqualToValue={(option, value) => option.id === value.id}
              options={assignees?.data ?? []}
              getOptionLabel={(option) => option.name}
              renderInput={(params) => <TextField {...params} />}
              loading={isFetchingAssignees}
              filterOptions={(x) => x}
              multiple
              selectOnFocus
              clearOnBlur={false}
              freeSolo={false}
              openOnFocus
              filterSelectedOptions
            />
          )}
        />
      )}

      <FieldWrapper
        fieldId={'product'}
        label={'Product'}
        renderField={(_, id) => (
          <Autocomplete
            id={id}
            slotProps={{ chip: { size: 'small' } }}
            value={Object.values(EnumsApplicationsListProduct).filter((value) => filter.product.value.includes(value))}
            onChange={(_, val) => handleChangeFilters(ApplicationFilterFields.product, val)}
            isOptionEqualToValue={(option, value) => option === value}
            options={Object.values(EnumsApplicationsListProduct) ?? []}
            renderInput={(params) => <TextField {...params} />}
            multiple
            selectOnFocus
            filterSelectedOptions
            openOnFocus={false}
          />
        )}
      />
      <FieldWrapper
        fieldId={'statuses'}
        label={'Current Status'}
        renderField={(_, id) => (
          <Autocomplete
            id={id}
            slotProps={{ chip: { size: 'small' } }}
            value={Object.entries(EnumsApplicationsListStatus).filter(
              ([, value]) => filter.statuses.value.includes(value) && value !== EnumsApplicationsListStatus.Draft
            )}
            onChange={(_, val) =>
              handleChangeFilters(ApplicationFilterFields.statuses, val.map(([, value]) => value) ?? [])
            }
            isOptionEqualToValue={(option, value) => option[1] === value[1]}
            options={
              Object.entries(EnumsApplicationsListStatus).filter(
                ([, value]) => value !== EnumsApplicationsListStatus.Draft
              ) ?? []
            }
            getOptionLabel={(option) => t(`status.${option[1]}`, { ns: 'applications' })}
            renderInput={(params) => <TextField {...params} />}
            multiple
            selectOnFocus
            filterSelectedOptions
            openOnFocus={false}
          />
        )}
      />
      <FieldWrapper
        fieldId={'lenders'}
        label={'Lender'}
        renderField={(_, id) => (
          <Autocomplete
            id={id}
            slotProps={{ chip: { size: 'small' } }}
            value={lenders?.filter((value) => filter.lenders.value.includes(String(value.id)))}
            onChange={(_, val) =>
              handleChangeFilters(ApplicationFilterFields.lenders, val.map((value) => String(value.id)) || [])
            }
            isOptionEqualToValue={(option, value) => option.id === value.id}
            options={lenders ?? []}
            getOptionLabel={(option) => option.name}
            renderInput={(params) => <TextField {...params} />}
            loading={isFetchingLenders}
            multiple
            selectOnFocus
            filterSelectedOptions
            openOnFocus={false}
          />
        )}
      />

      <FieldWrapper
        fieldId={'requiredLoanAmount'}
        label={'Required Amount'}
        renderField={() => (
          <Stack direction={'row'} justifyContent={'space-evenly'} spacing={1} alignItems={'center'}>
            <NumericFormat
              customInput={TextField}
              placeholder={'0.00'}
              decimalScale={2}
              allowNegative={false}
              thousandSeparator
              onChange={(value) => {
                const newLoanAmount = removeNonNumeric(value.target.value);
                setMinLoanAmount(newLoanAmount);
                if (!maxLoanAmount || Number(newLoanAmount) <= Number(maxLoanAmount)) {
                  handleChangeFilters(ApplicationFilterFields.requiredLoanAmountMin, newLoanAmount);
                }
              }}
              error={isAmountInvalid}
              value={minLoanAmount || ''}
              slotProps={{
                htmlInput: {
                  style: { textAlign: 'right' },
                },
                input: {
                  startAdornment: <InputAdornment position={'start'}>$</InputAdornment>,
                },
              }}
            />
            -
            <NumericFormat
              customInput={TextField}
              placeholder={'0.00'}
              decimalScale={2}
              allowNegative={false}
              thousandSeparator
              onChange={(value) => {
                const newLoanAmount = removeNonNumeric(value.target.value);
                setMaxLoanAmount(newLoanAmount);
                if (!minLoanAmount || Number(minLoanAmount) <= Number(newLoanAmount)) {
                  handleChangeFilters(ApplicationFilterFields.requiredLoanAmountMax, newLoanAmount);
                }
              }}
              error={isAmountInvalid}
              value={maxLoanAmount || ''}
              slotProps={{
                htmlInput: {
                  style: { textAlign: 'right' },
                },
                input: {
                  startAdornment: <InputAdornment position={'start'}>$</InputAdornment>,
                },
              }}
            />
          </Stack>
        )}
      />
      <FieldWrapper
        fieldId={'createdFrom'}
        label={'Created From'}
        renderField={() => (
          <DesktopDatePicker
            value={filter.dateFrom.value ? new Date(filter.dateFrom.value) : null}
            onChange={(value, valid) =>
              !valid.validationError &&
              handleChangeFilters(ApplicationFilterFields.createdFrom, formatDateSelector(value))
            }
            format={DateFormat.DAY_MONTH_YEAR}
            maxDate={filter.dateTo.value ? new Date(filter.dateTo.value) : new Date()}
          />
        )}
      />
      <FieldWrapper
        fieldId={'createdTo'}
        label={'Created To'}
        renderField={() => (
          <DesktopDatePicker
            value={filter.dateTo.value ? new Date(filter.dateTo.value) : null}
            onChange={(value, valid) =>
              !valid.validationError &&
              handleChangeFilters(ApplicationFilterFields.createdTo, formatDateSelector(value))
            }
            format={DateFormat.DAY_MONTH_YEAR}
            minDate={filter.dateFrom.value ? new Date(filter.dateFrom.value) : null}
            maxDate={new Date()}
          />
        )}
      />
    </FiltersPopup>
  );
};
