import {
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  LenderOptionType,
  LendersBankingSchemaType,
  MaskedNumberField,
} from '@/components';
import { conductRatingOptions } from '@/constants';
import { useLenders } from '@/hooks';
import { Autocomplete, FilterOptionsState, Stack, TextField, Typography, createFilterOptions } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export const LendersBanking = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<LendersBankingSchemaType>();
  const { data: lenders } = useLenders();

  const lenderOptions = useMemo(() => lenders?.map((l) => ({ label: l.name, value: l.slug })) ?? [], [lenders]);

  const filter = createFilterOptions<LenderOptionType>();
  const filterOptions = useCallback(
    (options: LenderOptionType[], params: FilterOptionsState<LenderOptionType>) => {
      const filtered = filter(options, params);

      if (params.inputValue !== '') {
        filtered.push({
          value: params.inputValue,
          label: params.inputValue,
        });
      }

      return filtered;
    },
    [filter]
  );

  return (
    <Stack spacing={2}>
      <Typography variant={'h6'}>Lenders and Banking</Typography>

      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <LayoutGridItem xs={12} md={8}>
          <FieldWrapper
            data-testid={'lenders-primary-bank'}
            fieldId={'primaryBank'}
            label={'Primary Bank'}
            tooltip={'Nominate the lender(s) where the client has their main business trading accounts and facilities.'}
            error={!!errors?.primaryBank}
            errorMessage={errors.primaryBank?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'primaryBank'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'primaryBank'}
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={lenderOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    filterOptions={(options, params) => filterOptions(options, params)}
                    selectOnFocus
                    clearOnBlur
                    filterSelectedOptions
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem xs={12} md={4}>
          <FieldWrapper
            fieldId={'tenureWithPrimaryBank'}
            label={'Tenure with Primary Bank'}
            tooltip={'Number of consecutive years the client has banked with their primary lender.'}
            error={!!errors?.tenureWithPrimaryBank}
            errorMessage={errors.tenureWithPrimaryBank?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'tenureWithPrimaryBank'}
                name={'tenureWithPrimaryBank'}
                control={control}
                error={error}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem xs={12}>
          <FieldWrapper
            data-testid={'lenders-other-lenders-multi'}
            fieldId={'otherLenders'}
            label={'Other Lenders'}
            tooltip={'Nominate any other lenders for the business outside their primary lender.'}
            error={!!errors?.otherLenders}
            errorMessage={errors.otherLenders?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'otherLenders'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'otherLenders'}
                    ChipProps={{ size: 'small' }}
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value ?? []}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={lenderOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    filterOptions={(options, params) => filterOptions(options, params)}
                    multiple
                    selectOnFocus
                    clearOnBlur
                    filterSelectedOptions
                    limitTags={3}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        <FieldWrapper
          fieldId={'financialConduct'}
          label={'Financial Conduct'}
          tooltip={
            "Describe the conduct of the client's accounts and loans (very poor, poor, average, good, excellent). For example, 'Excellent Conduct' would indicate no account overdrawings, no loan arrears and no late repayments on any facilities."
          }
          error={!!errors.financialConduct}
          errorMessage={errors.financialConduct?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'financialConduct'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'financialConduct'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={conductRatingOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={conductRatingOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'atoConduct'}
          label={'ATO Conduct'}
          tooltip={
            'Document the current ATO position. Are all payments up to date (GST, BAS etc) or do any payment plans exist?'
          }
          error={!!errors.atoConduct}
          errorMessage={errors.atoConduct?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'atoConduct'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'atoConduct'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={conductRatingOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={conductRatingOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
