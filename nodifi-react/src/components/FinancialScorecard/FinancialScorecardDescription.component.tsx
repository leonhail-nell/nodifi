import { NumberOfPeriodsOptions, defaultFinancialScorecardItem } from '@/constants';
import { CalculatorsFinancialScorecardEnumsPeriodType } from '@/types/enums';
import { generateYearOptions } from '@/utils';
import { Autocomplete, MenuItem, Select, SelectChangeEvent, TextField } from '@mui/material';
import { addYears, format } from 'date-fns';
import { useCallback, useEffect } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';
import { FieldWrapper } from '../Forms';
import { LayoutGrid, LayoutGridItem } from '../common';
import { FinancialScorecardFormSchemaType } from './FinancialScorecard.schema';

export const FinancialScorecardDescription = () => {
  const {
    control,
    formState: { errors },
    register,
    getValues,
  } = useFormContext<FinancialScorecardFormSchemaType>();

  const {
    fields: periods,
    append: appendPeriodField,
    remove: removePeriodField,
    update: updatePeriodField,
  } = useFieldArray({
    control,
    name: 'periods',
  });

  const toYearOptions = generateYearOptions();

  const updatePeriodFieldAtIndex = useCallback(
    ({ toYear, numberOfPeriods }: { toYear?: string; numberOfPeriods?: string }) => {
      const startYear =
        Number(toYear || getValues('toYear')) - Number(numberOfPeriods || getValues('numberOfPeriods')) + 1;

      getValues('periods').forEach((_, index) => {
        updatePeriodField(index, {
          ...defaultFinancialScorecardItem,
          year: format(addYears(startYear.toString(), index), 'yyyy'),
        });
      });
    },
    [updatePeriodField, getValues]
  );

  const handleNumberOfPeriods = useCallback(
    (event: SelectChangeEvent<string>) => {
      Array.from({ length: Number(event.target.value) - getValues('periods').length }, () => {
        appendPeriodField(
          {
            ...defaultFinancialScorecardItem,
          },
          {
            shouldFocus: false,
          }
        );
      });

      if (getValues('periods').length > Number(event.target.value)) {
        Array.from({ length: periods.length - Number(event.target.value) }, (_, index) => {
          removePeriodField(periods.length - index - 1);
        });
      }

      updatePeriodFieldAtIndex({ numberOfPeriods: event.target.value });
    },
    [appendPeriodField, removePeriodField, updatePeriodFieldAtIndex, getValues, periods.length]
  );

  const handleToYear = useCallback(
    (event: SelectChangeEvent<string>) => {
      updatePeriodFieldAtIndex({ toYear: event.target.value });
    },
    [updatePeriodFieldAtIndex]
  );

  useEffect(() => {
    if (getValues('periods').length === 0) {
      Array.from({ length: Number(getValues('numberOfPeriods')) - periods.length }, () => {
        appendPeriodField(defaultFinancialScorecardItem);
      });
    }
  }, [periods.length, appendPeriodField, getValues]);

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, md: 4 }}>
      <LayoutGridItem breakPoints={{ xs: 12 }}>
        <FieldWrapper
          fieldId="description"
          label="Description"
          error={!!errors.description}
          errorMessage={errors.description?.message}
          renderField={(error) => (
            <TextField error={error} id={'description'} {...register('description')} multiline rows={2} />
          )}
        />
      </LayoutGridItem>
      <FieldWrapper
        fieldId="financialPeriodType"
        label="Financial Period Type"
        error={!!errors.periodType}
        errorMessage={errors.periodType?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="periodType"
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
        error={!!errors.numberOfPeriods}
        errorMessage={errors.numberOfPeriods?.message}
        renderField={(error) => (
          <Select
            id="numberOfPeriods"
            error={error}
            {...register('numberOfPeriods')}
            defaultValue={'1'}
            onChange={handleNumberOfPeriods}
          >
            {NumberOfPeriodsOptions.map((item) => (
              <MenuItem value={item}>{item}</MenuItem>
            ))}
          </Select>
        )}
      />
      <FieldWrapper
        fieldId="toYear"
        label="To Year"
        error={!!errors.toYear}
        errorMessage={errors.toYear?.message}
        renderField={(error) => (
          <Select
            id="toYear"
            error={error}
            {...register('toYear')}
            defaultValue={format(new Date(), 'yyyy')}
            onChange={handleToYear}
          >
            {toYearOptions.map((item) => (
              <MenuItem value={item}>{item}</MenuItem>
            ))}
          </Select>
        )}
      />
    </LayoutGrid>
  );
};
