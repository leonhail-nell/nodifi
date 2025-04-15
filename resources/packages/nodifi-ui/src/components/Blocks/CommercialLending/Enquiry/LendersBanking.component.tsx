import KeyboardReturn from '@mui/icons-material/KeyboardReturn';
import {
  Autocomplete,
  FilterOptionsState,
  ListItemButton,
  ListItemText,
  Stack,
  TextField,
  Typography,
  createFilterOptions,
} from '@mui/material';
import { memo, useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { conductRatingOptions } from '../../../../constants';
import { useCommercialLenders } from '../../../../hooks';
import { LendersBankingSchemaType } from '../../../../schemas/LendersBanking.schema';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../../../Forms/MaskedNumberField.component';

type LenderOptionType = {
  label: string;
  value: string;
};

const LenderOption = memo(({ option, ...props }: { option: LenderOptionType }) => {
  const isCustomLenderOption = option.value === 'other';

  return (
    <ListItemButton {...props}>
      <ListItemText primary={option.label} />
      {isCustomLenderOption && (
        <Stack spacing={1} direction={'row'}>
          <ListItemText primary={'Use Custom'} primaryTypographyProps={{ variant: 'button', color: 'info.main' }} />
          <KeyboardReturn color={'info'} sx={{ marginTop: 0.5 }} />
        </Stack>
      )}
    </ListItemButton>
  );
});

export type LendersBanking = {
  lendersBanking: LendersBankingSchemaType;
};

export const LendersBanking = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<{ lendersBanking: LendersBankingSchemaType }>();
  const { data: lenders } = useCommercialLenders();

  const filter = createFilterOptions<LenderOptionType>();
  const filterOptions = useCallback(
    (options: LenderOptionType[], params: FilterOptionsState<LenderOptionType>) => {
      const filtered = filter(options, params);

      if (params.inputValue !== '') {
        filtered.push({
          value: 'other',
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
        <LayoutGridItem breakPoints={{ xs: 12, md: 8 }}>
          <FieldWrapper
            data-testid={'lenders-primary-bank'}
            fieldId={'primaryBank'}
            label={'Primary Bank'}
            tooltip={'Nominate the lender(s) where the client has their main business trading accounts and facilities.'}
            error={!!errors?.lendersBanking?.primaryBank}
            errorMessage={errors?.lendersBanking?.primaryBank?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'lendersBanking.primaryBank'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={lenders ?? []}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    renderOption={(props, option) => <LenderOption {...props} key={option.value} option={option} />}
                    filterOptions={(options, params) => filterOptions(options, params)}
                    selectOnFocus
                    clearOnBlur
                    filterSelectedOptions
                    openOnFocus={false}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12, md: 4 }}>
          <FieldWrapper
            fieldId={'yearsWithPrimaryBank'}
            label={'Tenure with Primary Bank'}
            tooltip={'Number of consecutive years the client has banked with their primary lender.'}
            error={!!errors?.lendersBanking?.yearsWithPrimaryBank}
            errorMessage={errors?.lendersBanking?.yearsWithPrimaryBank?.message}
            renderField={(error) => (
              <MaskedNumberField
                id={'yearsWithPrimaryBank'}
                name={'lendersBanking.yearsWithPrimaryBank'}
                control={control}
                error={error}
                maxValue={100}
                suffix={'years'}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            data-testid={'lenders-other-lenders-multi'}
            fieldId={'otherLenders'}
            label={'Other Lenders'}
            tooltip={'Nominate any other lenders for the business outside their primary lender.'}
            error={!!errors?.lendersBanking?.otherLenders}
            errorMessage={errors?.lendersBanking?.otherLenders?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'lendersBanking.otherLenders'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'otherLenders'}
                    ChipProps={{ size: 'small' }}
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value ?? []}
                    isOptionEqualToValue={(option, value) => option.label === value.label}
                    options={lenders ?? []}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    renderOption={(props, option) => <LenderOption {...props} key={option.value} option={option} />}
                    filterOptions={(options, params) => filterOptions(options, params)}
                    multiple
                    selectOnFocus
                    clearOnBlur
                    filterSelectedOptions
                    openOnFocus={false}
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
          error={!!errors?.lendersBanking?.financialConduct}
          errorMessage={errors?.lendersBanking?.financialConduct?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'lendersBanking.financialConduct'}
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
          error={!!errors?.lendersBanking?.atoConduct}
          errorMessage={errors?.lendersBanking?.atoConduct?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'lendersBanking.atoConduct'}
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
