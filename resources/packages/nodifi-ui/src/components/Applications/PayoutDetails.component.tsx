import { Stack, Typography } from '@mui/material';
import { Control, useFormState } from 'react-hook-form';
import { DateFormat } from '../../constants';
import { EditLoanPayoutSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type PayoutDetailsProps = {
  control: Control<EditLoanPayoutSchemaType>;
};

export const PayoutDetails = ({ control }: PayoutDetailsProps) => {
  const { errors } = useFormState({ control });

  return (
    <Stack spacing={2}>
      <Typography variant={'h6'}>Payout</Typography>

      <LayoutGrid container spacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
        <FieldWrapper
          fieldId={'payoutQuote'}
          label={'Payout Quote'}
          error={!!errors.quotedPayoutAmount}
          errorMessage={errors.quotedPayoutAmount?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'quotedPayoutAmount'}
              error={error}
              decimalScale={2}
              placeholder={'0.00'}
            />
          )}
        />

        <FieldWrapper
          fieldId={'quotedPayoutExpiryDate'}
          label={'Payout Expiry'}
          error={!!errors.quotedPayoutExpiryDate}
          errorMessage={errors.quotedPayoutExpiryDate?.message}
          renderField={(error, id) => (
            <DatePickerField
              id={id}
              control={control}
              name={'quotedPayoutExpiryDate'}
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />

        <FieldWrapper
          fieldId={'actualPayoutAmount'}
          label={'Actual Payout Amount'}
          error={!!errors.actualPayoutAmount}
          errorMessage={errors.actualPayoutAmount?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'actualPayoutAmount'}
              error={error}
              decimalScale={2}
              placeholder={'0.00'}
            />
          )}
        />

        <FieldWrapper
          fieldId={'actualPayoutDate'}
          label={'Actual Payout Date'}
          error={!!errors.actualPayoutDate}
          errorMessage={errors.actualPayoutDate?.message}
          renderField={(error, id) => (
            <DatePickerField
              id={id}
              control={control}
              name={'actualPayoutDate'}
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
