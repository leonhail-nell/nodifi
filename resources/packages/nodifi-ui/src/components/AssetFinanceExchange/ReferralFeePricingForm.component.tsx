import { MenuItem, Select, Stack, Typography } from '@mui/material';
import { EnumsReferralHubsReferralHubFeeType } from '@nodifi/types';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { ReferralFeePricingMethodOptions, ReferralPercentageFeeDefault, ReferralPlatFeeDefault } from '../../constants';
import { ReferralFeePricingFormSchemaType, ReferralFeePricingSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { FinanceAmountTable } from './FinanceAmountTable.component';
import { PercentageAmount } from './PercentageAmount.component';

export const ReferralFeePricingForm = ({
  referralFee,
  parentIndex,
}: {
  parentIndex: number;
  referralFee: ReferralFeePricingSchemaType;
}) => {
  const {
    control,
    watch,
    setValue,
    formState: { errors },
  } = useFormContext<{ referralFeePricing: ReferralFeePricingFormSchemaType }>();

  const feeType = watch(`referralFeePricing.${parentIndex}.feeType`);
  const loanType = watch(`referralFeePricing.${parentIndex}.loanType`);

  const setFields = useCallback(
    (feeType: string | null) => {
      const isFlatFee = feeType === EnumsReferralHubsReferralHubFeeType.FlatFee;
      const feeKey = isFlatFee ? 'flatFee' : 'percentageFee';
      const hasFlatFee = referralFee.flatFee.length;
      const hasPercentageFee = referralFee.percentageFee.length;
      const feeValue = isFlatFee
        ? hasFlatFee
          ? referralFee.flatFee
          : ReferralPlatFeeDefault
        : hasPercentageFee
          ? referralFee.percentageFee
          : ReferralPercentageFeeDefault;

      if (hasFlatFee) {
        setValue(`referralFeePricing.${parentIndex}.percentageFee`, []);
      }

      if (hasPercentageFee) {
        setValue(`referralFeePricing.${parentIndex}.flatFee`, []);
      }

      setValue(`referralFeePricing.${parentIndex}.${feeKey}`, feeValue);
    },
    [setValue, parentIndex, referralFee]
  );

  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>{loanType}</Typography>

      <FieldWrapper
        fieldId={'feeType'}
        label={'Pricing Method'}
        error={!!errors?.referralFeePricing?.[parentIndex]?.feeType}
        errorMessage={errors?.referralFeePricing?.[parentIndex]?.feeType?.message}
        renderField={(error, id) => (
          <Controller
            control={control}
            name={`referralFeePricing.${parentIndex}.feeType`}
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Select
                inputProps={{ id: id, ref: ref }}
                onChange={(e) => {
                  onChange(e.target.value ?? null);
                  setFields(e.target.value);
                }}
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

      {feeType === EnumsReferralHubsReferralHubFeeType.FlatFee ? (
        <FinanceAmountTable parentIndex={parentIndex} />
      ) : (
        <PercentageAmount parentIndex={parentIndex} />
      )}
    </Stack>
  );
};
