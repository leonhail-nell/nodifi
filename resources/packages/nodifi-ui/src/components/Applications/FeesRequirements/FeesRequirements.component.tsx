import { FeeFinancedRow, FieldWrapper, LayoutGrid } from '@/components';
import { SaleTypeOptions, loanReasonOptions } from '@/constants';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { formatCurrency } from '@/utils';
import { Autocomplete, Divider, MenuItem, Select, Stack, TextField, Typography } from '@mui/material';
import { useEffect, useState } from 'react';
import { Control, Controller, UseFormWatch, useFormState } from 'react-hook-form';

type FeesRequirementsProps = {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  isSecured: boolean;
  isPersonalLoan: boolean;
  initialTotalFinancedFees: number;
  initialTotalUpfrontFees: number;
};

export const FeesRequirements = ({
  control,
  watch,
  isSecured,
  isPersonalLoan,
  initialTotalFinancedFees,
  initialTotalUpfrontFees,
}: FeesRequirementsProps) => {
  const { errors } = useFormState({ control });
  const [totalFinancedFees, setTotalFinancedFees] = useState(initialTotalFinancedFees);
  const [totalUpfrontFees, setTotalUpfrontFees] = useState(initialTotalUpfrontFees);

  useEffect(() => {
    const subscription = watch((value, { name, type }) => {
      if (type === 'change' && name?.includes('feeRequirements.') && value.feeRequirements) {
        const {
          riskFee,
          establishmentFee,
          ppsrFee,
          otherBankFees,
          originationFee,
          riskFeeFinanced,
          establishmentFeeFinanced,
          ppsrFeeFinanced,
          otherBankFeesFinanced,
          originationFeeFinanced,
        } = value.feeRequirements;

        const totalCosts =
          Number(riskFee) + Number(establishmentFee) + Number(ppsrFee) + Number(otherBankFees) + Number(originationFee);

        const financedCosts =
          (riskFeeFinanced ? Number(riskFee) : 0) +
          (establishmentFeeFinanced ? Number(establishmentFee) : 0) +
          (ppsrFeeFinanced ? Number(ppsrFee) : 0) +
          (otherBankFeesFinanced ? Number(otherBankFees) : 0) +
          (originationFeeFinanced ? Number(originationFee) : 0);

        setTotalFinancedFees(financedCosts);
        setTotalUpfrontFees(totalCosts - financedCosts);
      }
    });

    return () => subscription.unsubscribe();
  }, [watch]);

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Fees and Requirements</Typography>

      {isSecured && (
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
          <FieldWrapper
            fieldId={'saleType'}
            label={'Sale Type'}
            error={!!errors.feeRequirements?.saleType}
            errorMessage={errors.feeRequirements?.saleType?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={`feeRequirements.saleType`}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Select
                    id={id}
                    inputRef={ref}
                    error={error}
                    onChange={(e) => onChange(e.target.value)}
                    value={value ?? ''}
                    {...field}
                  >
                    {SaleTypeOptions.map((option, index) => (
                      <MenuItem key={index} value={option.value}>
                        {option.label}
                      </MenuItem>
                    ))}
                  </Select>
                )}
              />
            )}
          />
        </LayoutGrid>
      )}

      {isPersonalLoan && (
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
          <FieldWrapper
            fieldId={'personalLoanReason'}
            label={'Personal Loan Reason'}
            error={!!errors.feeRequirements?.personalLoanReason}
            errorMessage={errors.feeRequirements?.personalLoanReason?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'feeRequirements.personalLoanReason'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={loanReasonOptions?.find((option) => option.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value?.value}
                    options={loanReasonOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGrid>
      )}

      <Typography variant={'h6'}>Fees (Inc GST)</Typography>

      <Stack spacing={2} divider={<Divider />}>
        <FeeFinancedRow
          control={control}
          currencyFieldName={'feeRequirements.originationFee'}
          checkboxFieldName={'feeRequirements.originationFeeFinanced'}
          fieldId={'originationFee'}
          label={'Origination Fee'}
        />

        <FeeFinancedRow
          control={control}
          currencyFieldName={'feeRequirements.lenderRebate'}
          fieldId={'lenderRebate'}
          label={'Lender Rebate'}
        />
      </Stack>

      <Typography variant={'h6'}>Bank Fees (Inc GST)</Typography>

      <Stack spacing={2} divider={<Divider />}>
        <FeeFinancedRow
          control={control}
          currencyFieldName={'feeRequirements.establishmentFee'}
          checkboxFieldName={'feeRequirements.establishmentFeeFinanced'}
          fieldId={'establishmentFee'}
          label={'Establishment Fee'}
        />

        <FeeFinancedRow
          control={control}
          currencyFieldName={'feeRequirements.riskFee'}
          checkboxFieldName={'feeRequirements.riskFeeFinanced'}
          fieldId={'riskFee'}
          label={'Risk Fee'}
        />

        <FeeFinancedRow
          control={control}
          currencyFieldName={'feeRequirements.ppsrFee'}
          checkboxFieldName={'feeRequirements.ppsrFeeFinanced'}
          fieldId={'ppsrFee'}
          label={'PPSR Fee'}
        />

        <FeeFinancedRow
          control={control}
          currencyFieldName={'feeRequirements.otherBankFees'}
          checkboxFieldName={'feeRequirements.otherBankFeesFinanced'}
          fieldId={'otherBankFees'}
          label={'Other Bank Fees'}
        />

        <LayoutGrid container columnSpacing={4} breakPoints={{ xs: 4 }} alignItems={'center'}>
          <Typography variant={'body2'}>Total Financed Fees (Inc GST)</Typography>

          <Typography variant={'body2'} justifyContent={'flex-end'} display={'flex'}>
            {formatCurrency(totalFinancedFees)}
          </Typography>
        </LayoutGrid>

        <LayoutGrid container columnSpacing={4} breakPoints={{ xs: 4 }} alignItems={'center'} marginBottom={2}>
          <Typography variant={'body2'}>Total Upfront Fees (Inc GST)</Typography>

          <Typography variant={'body2'} justifyContent={'flex-end'} display={'flex'}>
            {formatCurrency(totalUpfrontFees)}
          </Typography>
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
