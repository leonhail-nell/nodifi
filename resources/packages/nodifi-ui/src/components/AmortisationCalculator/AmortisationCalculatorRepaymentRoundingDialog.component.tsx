import { BaseDialog, BaseDialogProps, CurrencyField, FieldWrapper } from '@/components';
import { Stack, Typography } from '@mui/material';
import { useForm } from 'react-hook-form';
import {AmortisationCalculatorType, TypeOfAmortisationCalculatorType} from "@/constants";
import {useMemo} from "react";

export interface AmortisationCalculatorRepaymentRoundingDialogProps extends BaseDialogProps {
  type: TypeOfAmortisationCalculatorType;
  regularRepayment?: string;
  onClose: () => void;
  onSave: (regularRepayment: string) => void;
}

export const AmortisationCalculatorRepaymentRoundingDialog = ({
  type,
  regularRepayment = '',
  actions,
  onSave,
  onClose,
  ...rest
}: AmortisationCalculatorRepaymentRoundingDialogProps) => {
  const regularRepaymentLabel = useMemo(() => {
      switch (type) {
        case AmortisationCalculatorType.RentalOperatingLease:
          return 'Regular Repayment (Ex GST)';
        default:
          return 'Regular Repayment';
      }
  }, [type]);

  const { control, handleSubmit } = useForm<{ regularRepayment: string }>({
    defaultValues: {
      regularRepayment: '',
    },
    values: {
      regularRepayment,
    },
  });

  const handleSave = () => {
    handleSubmit(
      (data) => {
        onSave(data.regularRepayment);
      },
      (errors) => console.error('Form errors:', errors)
    )();
  };

  return (
    <BaseDialog
      onClose={onClose}
      title={'Edit Regular Repayment'}
      actions={actions}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'text',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: onClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      {...rest}
    >
      <Stack spacing={2}>
        <Typography>Set a custom regular repayment amount to be used in the calculator.</Typography>

        <FieldWrapper
          fieldId={'regularRepayment'}
          label={regularRepaymentLabel}
          disableHelperText
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              name={'regularRepayment'}
              control={control}
              error={error}
              decimalScale={2}
              placeholder="0.00"
            />
          )}
        />

        <Typography sx={{ color: (theme) => theme.palette.warning.main }}>
          <b>Warning:</b> Manual adjustments will impact the interest payable per payment, but not the principal. Please
          refer to the financier amortisation schedule for the official schedule.
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
