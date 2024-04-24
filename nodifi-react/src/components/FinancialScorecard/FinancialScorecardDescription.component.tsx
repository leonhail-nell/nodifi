import { NumberOfPeriodsOptions, defaultFinancialScorecardItem } from '@/constants';
import { useExistingBusinesses } from '@/hooks';
import { CalculatorsFinancialScorecardEnumsPeriodType } from '@/types/enums';
import { generateYearOptions } from '@/utils';
import { Autocomplete, ListItem, ListItemText, TextField, createFilterOptions } from '@mui/material';
import { addYears, format } from 'date-fns';
import { memo, useCallback, useEffect } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { FieldWrapper } from '../Forms';
import { LayoutGrid, LayoutGridItem } from '../common';
import { FinancialScorecardFormSchemaType } from './FinancialScorecard.schema';

const ExistingBusinessOption = memo(
  ({ option, ...props }: { option: App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData }) => (
    <ListItem {...props} disablePadding>
      <ListItemText primary={option.name} />
    </ListItem>
  )
);

export const FinancialScorecardDescription = () => {
  const { application } = useParams();

  const { data: businessOptions } = useExistingBusinesses(application);

  const {
    control,
    formState: { errors },
    register,
    getValues,
  } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  const {
    fields: periods,
    append: appendPeriodField,
    remove: removePeriodField,
    update: updatePeriodField,
  } = useFieldArray({
    control,
    name: 'input.periods',
  });

  const toYearOptions = generateYearOptions();

  const filter = createFilterOptions<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData>();

  const updatePeriodFieldAtIndex = useCallback(
    ({ toYear, numberOfPeriods }: { toYear?: string; numberOfPeriods?: string }) => {
      const startYear =
        Number(toYear || getValues('input.toYear')) - Number(numberOfPeriods || getValues('input.numberOfPeriods')) + 1;

      getValues('input.periods').forEach((_, index) => {
        updatePeriodField(index, {
          ...defaultFinancialScorecardItem,
          year: format(addYears(startYear.toString(), index), 'yyyy'),
        });
      });
    },
    [updatePeriodField, getValues]
  );

  const handleNumberOfPeriods = useCallback(
    (value: string | null) => {
      Array.from({ length: Number(value) - getValues('input.periods').length }, () => {
        appendPeriodField(
          {
            ...defaultFinancialScorecardItem,
          },
          {
            shouldFocus: false,
          }
        );
      });

      if (getValues('input.periods').length > Number(value)) {
        Array.from({ length: periods.length - Number(value) }, (_, index) => {
          removePeriodField(periods.length - index - 1);
        });
      }

      updatePeriodFieldAtIndex({ numberOfPeriods: value || '1' });
    },
    [appendPeriodField, removePeriodField, updatePeriodFieldAtIndex, getValues, periods.length]
  );

  const handleToYear = useCallback(
    (value: string | null) => {
      updatePeriodFieldAtIndex({ toYear: value || format(new Date(), 'yyyy') });
    },
    [updatePeriodFieldAtIndex]
  );

  useEffect(() => {
    if (getValues('input.periods').length === 0) {
      Array.from({ length: Number(getValues('input.numberOfPeriods')) - periods.length }, () => {
        appendPeriodField(defaultFinancialScorecardItem);
      });
    }
  }, [periods.length, appendPeriodField, getValues]);

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, md: 4 }}>
      {!!application && (
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'existingBusiness'}
            label={'Entity'}
            error={!!errors.input?.businessId}
            errorMessage={errors.input?.businessId?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'input.businessId'}
                render={({ field: { value, onChange, ref, ...field } }) => (
                  <Autocomplete
                    id={'existingBusiness'}
                    getOptionLabel={(option) => option.name}
                    isOptionEqualToValue={(option, value) => option.id === value.id}
                    value={businessOptions?.find((business) => business.id === value) ?? null}
                    onChange={(_, selected) => {
                      onChange(selected?.id ?? '');
                    }}
                    renderOption={(props, option) => (
                      <ExistingBusinessOption key={option.id} {...props} option={option} />
                    )}
                    options={businessOptions || []}
                    {...field}
                    filterOptions={(options, params) => filter(options, params)}
                    renderInput={(params) => <TextField {...params} error={error} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>
      )}

      <LayoutGridItem breakPoints={{ xs: 12 }}>
        <FieldWrapper
          fieldId="input.description"
          label="Description"
          error={!!errors.input?.description}
          errorMessage={errors.input?.description?.message}
          renderField={(error) => (
            <TextField error={error} id={'description'} {...register('input.description')} multiline rows={2} />
          )}
        />
      </LayoutGridItem>
      <FieldWrapper
        fieldId="financialPeriodType"
        label="Financial Period Type"
        error={!!errors.input?.periodType}
        errorMessage={errors.input?.periodType?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="input.periodType"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="financialPeriodType"
                onChange={(_, data) => onChange(data)}
                value={value ?? null}
                options={Object.values(CalculatorsFinancialScorecardEnumsPeriodType)}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId="numberOfPeriods"
        label={'Number of Financial Periods'}
        error={!!errors.input?.numberOfPeriods}
        errorMessage={errors.input?.numberOfPeriods?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name={'input.numberOfPeriods'}
            render={({ field: { value, onChange, ref, ...field } }) => (
              <Autocomplete
                id="numberOfPeriods"
                onChange={(_, selected) => {
                  handleNumberOfPeriods(selected);
                  onChange(selected);
                }}
                value={NumberOfPeriodsOptions.find((period) => period === value)}
                options={NumberOfPeriodsOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId="toYear"
        label="To Year"
        error={!!errors.input?.toYear}
        errorMessage={errors.input?.toYear?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name={'input.toYear'}
            render={({ field: { value, onChange, ref, ...field } }) => (
              <Autocomplete
                id="toYear"
                defaultValue={format(new Date(), 'yyyy')}
                onChange={(_, selected) => {
                  handleToYear(selected);
                  onChange(selected);
                }}
                value={toYearOptions.find((year) => year === value)}
                options={toYearOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
    </LayoutGrid>
  );
};
