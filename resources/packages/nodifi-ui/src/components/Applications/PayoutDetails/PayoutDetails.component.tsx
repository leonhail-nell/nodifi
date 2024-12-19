import {
  CurrencyField,
  DatePickerField,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  TextEditorField,
} from '@/components';
import { DateFormat } from '@/constants';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { Stack, Typography } from '@mui/material';
import { Control, Controller, useFormState } from 'react-hook-form';

type PayoutDetailsProps = {
  control: Control<EditLoanSpecificDetailsSchemaType>;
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
          error={!!errors.payout?.payoutQuote}
          errorMessage={errors.payout?.payoutQuote?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'payout.payoutQuote'}
              error={error}
              decimalScale={2}
              placeholder={'0.00'}
            />
          )}
        />

        <FieldWrapper
          fieldId={'payoutQuoteExpiry'}
          label={'Payout Expiry'}
          error={!!errors.payout?.payoutQuote}
          errorMessage={errors.payout?.payoutQuote?.message}
          renderField={(error, id) => (
            <DatePickerField
              id={id}
              control={control}
              name={'payout.payoutQuoteExpiry'}
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />

        <FieldWrapper
          fieldId={'actualPayoutAmount'}
          label={'Actual Payout Amount'}
          error={!!errors.payout?.actualPayoutAmount}
          errorMessage={errors.payout?.actualPayoutAmount?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'payout.actualPayoutAmount'}
              error={error}
              decimalScale={2}
              placeholder={'0.00'}
            />
          )}
        />

        <FieldWrapper
          fieldId={'actualPayoutAmount'}
          label={'Actual Payout Date'}
          error={!!errors.payout?.actualPayoutDate}
          errorMessage={errors.payout?.actualPayoutDate?.message}
          renderField={(error, id) => (
            <DatePickerField
              id={id}
              control={control}
              name={'payout.actualPayoutDate'}
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'lenderNotes'}
            label={'Lender Notes'}
            error={!!errors.lenderNotes}
            errorMessage={errors.lenderNotes?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'lenderNotes'}
                render={({ field: { onChange, onBlur, ref, ...field } }) => (
                  <TextEditorField
                    {...field}
                    ref={ref}
                    error={error}
                    editable={true}
                    onChange={onChange}
                    onBlur={onBlur}
                    sx={(theme) => ({
                      minHeight: theme.spacing(25),
                    })}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
