import { Stack } from '@mui/material';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { ReferralFeePricingFormSchemaType } from '../../schemas';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';

export const PercentageAmount = ({ parentIndex }: { parentIndex: number }) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<{ referralFeePricing: ReferralFeePricingFormSchemaType }>();

  const { fields } = useFieldArray({
    control,
    name: `referralFeePricing.${parentIndex}.percentageFee`,
  });

  return fields.map((field, index) => (
    <Stack key={field.id} direction={'row'} spacing={2}>
      <FieldWrapper
        fieldId="percentageAmount"
        label={'Amount'}
        error={!!errors?.referralFeePricing?.[parentIndex]?.percentageFee?.[index]?.amount}
        errorMessage={errors?.referralFeePricing?.[parentIndex]?.percentageFee?.[index]?.amount?.message}
        renderField={(error, id) => (
          <PercentageField
            control={control}
            id={id}
            name={`referralFeePricing.${parentIndex}.percentageFee.${index}.amount`}
            placeholder={'0'}
            decimalScale={0}
            error={error}
          />
        )}
      />
      <FieldWrapper
        fieldId="maximum"
        label={'Up to Maximum'}
        error={!!errors?.referralFeePricing?.[parentIndex]?.percentageFee?.[index]?.maximum}
        errorMessage={errors?.referralFeePricing?.[parentIndex]?.percentageFee?.[index]?.maximum?.message}
        renderField={(error, id) => (
          <CurrencyField
            control={control}
            id={id}
            name={`referralFeePricing.${parentIndex}.percentageFee.${index}.maximum`}
            decimalScale={0}
            placeholder="Unlimited"
            error={error}
          />
        )}
      />
    </Stack>
  ));
};
