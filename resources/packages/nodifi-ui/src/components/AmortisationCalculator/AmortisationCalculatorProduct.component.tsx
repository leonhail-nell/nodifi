import { Autocomplete, Box, TextField } from '@mui/material';
import { EnumsApplicationsProductType, EnumsLenderSlug, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { itemExists } from '@nodifi/utils';
import { useMemo } from 'react';
import { Control, Controller, UseFormRegister, useFormState, UseFormWatch } from 'react-hook-form';
import { amortisationCalculatorProductOptions, personalLoanReasonOptions } from '../../constants';
import { useFeatureAccess } from '../../hooks/useFeatureAccess';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

type AmortisationCalculatorDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  lenders?: App.Data.LenderData[];
  type: TypeOfEnumsApplicationsProductType;
  onLenderChange?: (value: string) => void;
  onChangeType: (value: TypeOfEnumsApplicationsProductType) => void;
  showLenderDropdown: boolean;
  disableLoanFields: boolean;
  register: UseFormRegister<AmortisationCalculatorFormSchemaType>;
  watch: UseFormWatch<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorProduct = ({
  control,
  lenders,
  type,
  onChangeType,
  onLenderChange,
  showLenderDropdown,
  disableLoanFields,
  register,
  watch,
}: AmortisationCalculatorDetailsProps) => {
  const { errors } = useFormState({ control });
  const { isAccessible } = useFeatureAccess();
  const productOptions = useMemo(
    () =>
      amortisationCalculatorProductOptions({
        commercialInvestmentEnabled: isAccessible('commercialInvestmentProduct'),
      }),
    [isAccessible]
  );

  const selectedLender = watch('lender');
  const isOtherLender = useMemo(
    () => lenders?.find((lender) => lender.slug === selectedLender)?.slug === EnumsLenderSlug.Other,
    [lenders, selectedLender]
  );

  return (
    <Box width={'100%'}>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 6, md: 4 }}>
        <FieldWrapper
          fieldId={'product'}
          label={'Product'}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'type'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChangeType(data?.value);
                    onChange(data?.value);
                  }}
                  disabled={disableLoanFields}
                  disableClearable
                  value={productOptions.find((o) => o.value === value) ?? productOptions[0]}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={productOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
        {itemExists([EnumsApplicationsProductType.PersonalLoan], type) && (
          <FieldWrapper
            fieldId={'loanReason'}
            label={'Personal Loan Reason'}
            error={!!errors.loanReason}
            errorMessage={errors.loanReason?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'loanReason'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={personalLoanReasonOptions?.find((option) => option.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value?.value}
                    options={personalLoanReasonOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        )}

        {showLenderDropdown && (
          <FieldWrapper
            fieldId={'lender'}
            label={'Lender'}
            error={!!errors.lender}
            errorMessage={errors.lender?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'lender'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    onChange={(_, data) => {
                      onChange(data?.slug ?? null);
                      onLenderChange?.(data?.slug ?? '');
                    }}
                    getOptionLabel={(option) => option.name}
                    value={lenders?.find((lender) => String(lender.slug) === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.slug === value?.slug}
                    options={lenders ?? []}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        )}

        {showLenderDropdown && isOtherLender && (
          <FieldWrapper
            fieldId={'otherLenderName'}
            label={'Other Lender Name'}
            error={!!errors.otherLenderName}
            errorMessage={errors.otherLenderName?.message}
            renderField={(error) => <TextField id={'otherLenderName'} error={error} {...register('otherLenderName')} />}
          />
        )}
      </LayoutGrid>
    </Box>
  );
};
