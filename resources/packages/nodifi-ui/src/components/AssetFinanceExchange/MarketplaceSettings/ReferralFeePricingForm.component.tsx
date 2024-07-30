import { CurrencyField, FieldWrapper, FinanceAmountTable, PercentageField } from '@/components';
import { ReferralFeePricingMethodOptions } from '@/constants';
import { ReferralFeePricingFormSchemaType } from '@/schemas';
import { EnumsReferralHubsReferralHubFeeType, TypeOfEnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { MenuItem, Select, Stack, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export const ReferralFeePricingForm = ({
  referralHubLoanType,
}: {
  referralHubLoanType: Exclude<TypeOfEnumsReferralHubsReferralHubLoanType, 'Novated Lease'>;
}) => {
  const {
    control,
    watch,
    formState: { errors },
  } = useFormContext<{ referralFeePricing: ReferralFeePricingFormSchemaType }>();

  const pricingMethod = watch(`referralFeePricing.${referralHubLoanType}.pricingMethod`);

  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>{referralHubLoanType}</Typography>

      <FieldWrapper
        fieldId={'pricingMethod'}
        label={'Pricing Method'}
        error={!!errors?.referralFeePricing?.[referralHubLoanType]?.pricingMethod}
        errorMessage={errors?.referralFeePricing?.[referralHubLoanType]?.pricingMethod?.message}
        renderField={(error, id) => (
          <Controller
            control={control}
            name={`referralFeePricing.${referralHubLoanType}.pricingMethod`}
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Select
                inputProps={{ id: id, ref: ref }}
                onChange={(e) => onChange(e.target.value ?? null)}
                value={ReferralFeePricingMethodOptions.find((o) => o.value === value)?.value ?? null}
                error={error}
                {...field}
              >
                {ReferralFeePricingMethodOptions?.map((option) => (
                  <MenuItem key={option.value} value={option.value}>
                    {option.label}
                  </MenuItem>
                ))}
              </Select>
            )}
          />
        )}
      />

      {pricingMethod === EnumsReferralHubsReferralHubFeeType.FlatFee ? (
        <FinanceAmountTable referralHubLoanType={referralHubLoanType} />
      ) : (
        <Stack direction={'row'} spacing={2}>
          <FieldWrapper
            fieldId="percentageAmount"
            label={'Amount'}
            error={!!errors?.referralFeePricing?.[referralHubLoanType]?.percentageAmount}
            errorMessage={errors?.referralFeePricing?.[referralHubLoanType]?.percentageAmount?.message}
            disableHelperText
            renderField={(error, id) => (
              <PercentageField
                control={control}
                id={id}
                name={`referralFeePricing.${referralHubLoanType}.percentageAmount`}
                decimalScale={0}
                error={error}
              />
            )}
          />
          <FieldWrapper
            fieldId="upToMaximum"
            label={'Up to Maximum'}
            error={!!errors?.referralFeePricing?.[referralHubLoanType]?.upToMaximum}
            errorMessage={errors?.referralFeePricing?.[referralHubLoanType]?.upToMaximum?.message}
            disableHelperText
            renderField={(error, id) => (
              <CurrencyField
                control={control}
                id={id}
                name={`referralFeePricing.${referralHubLoanType}.upToMaximum`}
                decimalScale={0}
                placeholder="Unlimited"
                error={error}
              />
            )}
          />
        </Stack>
      )}
    </Stack>
  );
};
