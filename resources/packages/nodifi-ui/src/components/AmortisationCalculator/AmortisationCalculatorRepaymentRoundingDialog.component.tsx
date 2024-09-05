import { BaseDialog, BaseDialogProps } from '@/components';
import { Add, Remove } from '@mui/icons-material';
import { Divider, IconButton, Stack, Typography } from '@mui/material';
import currency from 'currency.js';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';

export interface AmortisationCalculatorRepaymentRoundingDialogProps extends BaseDialogProps {
  repayment: number;
  regularRepaymentAdjustment: string;
  onClose: () => void;
  onSave: (adjustment: number) => void;
}

export const AmortisationCalculatorRepaymentRoundingDialog = ({
  repayment,
  regularRepaymentAdjustment,
  actions,
  onSave,
  onClose,
  ...rest
}: AmortisationCalculatorRepaymentRoundingDialogProps) => {
  const { watch, setValue, handleSubmit } = useForm<{ adjustment: number }>({
    defaultValues: {
      adjustment: Number(regularRepaymentAdjustment),
    },
  });

  const handleSave = () => {
    handleSubmit(
      (data) => {
        onSave(data.adjustment);
      },
      (errors) => console.error('Form errors:', errors)
    )();
  };

  const adjustment = watch('adjustment');

  const handleIncrement = useCallback(() => {
    setValue('adjustment', adjustment - 0.01);
  }, [adjustment, setValue]);

  const handleDecrement = useCallback(() => {
    setValue('adjustment', adjustment + 0.01);
  }, [adjustment, setValue]);

  return (
    <BaseDialog
      onClose={onClose}
      title={'Regular Repayment Rounding'}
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
        <Typography>Adjust the regular repayment by -/+ 5 cents to match lender systems.</Typography>

        <Stack spacing={1}>
          <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
            <Typography>Regular Repayment</Typography>

            <Typography>{currency(repayment).format()}</Typography>
          </Stack>

          <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
            <Typography>Rounding Adjustment</Typography>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} spacing={1}>
              <IconButton size={'small'} disabled={adjustment <= -0.05} onClick={handleIncrement}>
                <Remove />
              </IconButton>

              <Typography sx={{ userSelect: 'none' }}>{currency(adjustment).format()}</Typography>

              <IconButton size={'small'} disabled={adjustment >= 0.05} onClick={handleDecrement}>
                <Add />
              </IconButton>
            </Stack>
          </Stack>

          <Divider />

          <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
            <Typography>Adjusted Repayment</Typography>

            <Typography>{currency(repayment + adjustment).format()}</Typography>
          </Stack>
        </Stack>
      </Stack>
    </BaseDialog>
  );
};
