import { FieldWrapper, LayoutGrid, LayoutGridItem } from '@/components';
import { NumberOfPeriodsOptions, defaultFinancialScorecardItem } from '@/constants';
import { FinancialScorecardFormSchemaType } from '@/schemas';
import { CalculatorsFinancialScorecardsEnumsPeriodType } from '@/types/enums';
import { calculateYearsToAdd, generateYearOptions } from '@/utils';
import { Autocomplete, TextField } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useEffect } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const FinancialScorecardDescription = () => {
  const { application } = useParams();

  const {
    control,
    formState: { errors },
    register,
    getValues,
    setValue,
    watch,
  } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  const {
    fields: periods,
    remove: removePeriodField,
    append: appendPeriodField,
    prepend: prependPeriodField,
  } = useFieldArray({
    control,
    name: 'input.periods',
  });

  const business = watch('input.selectedBusiness');

  const toYearOptions = generateYearOptions();

  const handlePrependingPeriods = useCallback(
    (yearsToAdd: string[]) => {
      const existingPeriodState = getValues('input.collectedPeriods');

      yearsToAdd.forEach((year) => {
        prependPeriodField(
          existingPeriodState?.[year] ?? {
            ...defaultFinancialScorecardItem,
            year,
          }
        );
      });
    },
    [getValues, prependPeriodField]
  );

  const handleRemoveAndCachePeriods = useCallback(
    (removeLength: number) => {
      const indexesToRemove = Array.from({ length: removeLength }, (_, index) => index);
      indexesToRemove.forEach((index) => {
        const periodToCache = getValues(`input.periods.${index}`);
        setValue('input.collectedPeriods', {
          ...getValues('input.collectedPeriods'),
          [periodToCache.year]: periodToCache,
        });
      });

      removePeriodField(indexesToRemove);
    },
    [getValues, removePeriodField, setValue]
  );

  const handleNumberOfPeriods = useCallback(
    (value: string) => {
      if (periods.length > Number(value)) {
        handleRemoveAndCachePeriods(periods.length - Number(value));
        return;
      }

      handlePrependingPeriods(
        calculateYearsToAdd(periods.at(0)?.year ?? getValues('input.toYear'), Number(value) - periods.length, true)
      );
    },
    [getValues, handlePrependingPeriods, handleRemoveAndCachePeriods, periods]
  );

  const handleToYear = useCallback(
    (value: string) => {
      handleRemoveAndCachePeriods(periods.length);
      handlePrependingPeriods(calculateYearsToAdd(value, Number(getValues('input.numberOfPeriods'))));
    },
    [getValues, handlePrependingPeriods, handleRemoveAndCachePeriods, periods.length]
  );

  useEffect(() => {
    if (getValues('input.periods').length === 0) {
      appendPeriodField(defaultFinancialScorecardItem);
    }
  }, [periods.length, getValues, appendPeriodField]);

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, md: 4 }}>
      {!!application && (
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'existingBusiness'}
            label={'Entity'}
            error={!!errors.input?.selectedBusiness}
            errorMessage={errors.input?.selectedBusiness?.message}
            renderField={(error) => <TextField value={business?.name} error={error} disabled />}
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
