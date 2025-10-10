import { Autocomplete, TextField } from '@mui/material';
import { CalculatorsFinancialScorecardsEnumsPeriodType } from '@nodifi/types';
import { calculateYearsToAdd, generateYearOptions } from '@nodifi/utils';
import { format } from 'date-fns';
import { useCallback, useEffect } from 'react';
import { Controller, useFieldArray, useFormContext, useFormState } from 'react-hook-form';
import { DEFAULT_START_YEAR, NumberOfPeriodsOptions, defaultFinancialScorecardItem } from '../../constants';
import { FinancialScorecardFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const FinancialScorecardDescription = () => {
  const { control, register, getValues, setValue } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  const { errors } = useFormState({ control });

  const {
    fields: periods,
    remove: removePeriodField,
    append: appendPeriodField,
  } = useFieldArray({
    control,
    name: 'input.periods',
  });

  const toYearOptions = generateYearOptions(DEFAULT_START_YEAR);

  const handleAppendingPeriods = useCallback(
    (yearsToAdd: string[]) => {
      const existingPeriodState = getValues('input.collectedPeriods');

      yearsToAdd.forEach((year) => {
        appendPeriodField(
          existingPeriodState?.[year] ?? {
            ...defaultFinancialScorecardItem,
            year,
          },
          { shouldFocus: false }
        );
      });
    },
    [getValues, appendPeriodField]
  );

  const handleRemoveAndCachePeriods = useCallback(
    (removeLength: number) => {
      const indexesToRemove = Array.from({ length: removeLength }, (_, i) => periods.length - i - 1);

      indexesToRemove.forEach((index) => {
        const periodToCache = getValues(`input.periods.${index}`);
        setValue('input.collectedPeriods', {
          ...getValues('input.collectedPeriods'),
          [periodToCache.year]: periodToCache,
        });
      });

      removePeriodField(indexesToRemove);
    },
    [getValues, periods.length, removePeriodField, setValue]
  );

  const handleNumberOfPeriods = useCallback(
    (value: string) => {
      if (periods.length > Number(value)) {
        handleRemoveAndCachePeriods(periods.length - Number(value));
        return;
      }

      handleAppendingPeriods(
        calculateYearsToAdd(
          periods.at(periods.length - 1)?.year ?? getValues('input.toYear'),
          Number(value) - periods.length,
          true
        )
      );
    },
    [getValues, handleAppendingPeriods, handleRemoveAndCachePeriods, periods]
  );

  const handleToYear = useCallback(
    (value: string) => {
      handleRemoveAndCachePeriods(periods.length);
      handleAppendingPeriods(calculateYearsToAdd(value, Number(getValues('input.numberOfPeriods'))));
    },
    [getValues, handleAppendingPeriods, handleRemoveAndCachePeriods, periods.length]
  );

  useEffect(() => {
    if (getValues('input.periods').length === 0) {
      appendPeriodField(defaultFinancialScorecardItem);
    }
  }, [periods.length, getValues, appendPeriodField]);

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, md: 4 }}>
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
                options={Object.values(CalculatorsFinancialScorecardsEnumsPeriodType)}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                disableClearable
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
                disableClearable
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
                disableClearable
              />
            )}
          />
        )}
      />
    </LayoutGrid>
  );
};
