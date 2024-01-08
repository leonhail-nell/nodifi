import { formatCurrency } from '@/utils';
import { Divider, FormHelperText, FormLabel, InputAdornment, Stack, TextField, Typography } from '@mui/material';
import currency from 'currency.js';
import { useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { CurrencyField } from '../../../Forms';

export const PurchasePrice = () => {
  const { control, register, watch } = useForm<{
    purchasePrice: string;
    cashDeposit: string;
    tradeInAmount: string;
    tradeInDescription: string;
    payoutAmount: string;
    payoutTo: string;
    amountRequired: string;
  }>({
    defaultValues: {
      purchasePrice: '',
      cashDeposit: '',
      tradeInAmount: '',
      tradeInDescription: '',
      payoutAmount: '',
      payoutTo: '',
      amountRequired: '',
    },
  });

  const purchasePrice = watch('purchasePrice');
  const cashDeposit = watch('cashDeposit');
  const tradeInAmount = watch('tradeInAmount');
  const payoutAmount = watch('payoutAmount');

  const amountRequired = useMemo(
    () =>
      Number(formatCurrency(purchasePrice)) -
      Number(formatCurrency(cashDeposit)) -
      Number(formatCurrency(tradeInAmount)) +
      Number(formatCurrency(payoutAmount)),
    [purchasePrice, cashDeposit, tradeInAmount, payoutAmount]
  );

  const amountRequiredError = useMemo(
    () => (amountRequired < 0 ? 'Amount Required required cannot be negative' : ''),
    [amountRequired]
  );

  return (
    <Stack spacing={1}>
      <Typography variant="h3">Purchase Price</Typography>

      <Stack spacing={1} divider={<Divider />}>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Purchase Price</FormLabel>

          <CurrencyField id="purchasePrice" name="purchasePrice" control={control} sx={{ flexBasis: 270 }} />
        </Stack>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Cash Deposit</FormLabel>

          <CurrencyField id="cashDeposit" name="cashDeposit" control={control} sx={{ flexBasis: 270 }} />
        </Stack>
        <Stack spacing={1}>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Trade In Amount</FormLabel>

            <CurrencyField id="tradeInAmount" name="tradeInAmount" control={control} sx={{ flexBasis: 270 }} />
          </Stack>

          <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
            <TextField
              id="tradeInDescription"
              InputProps={{
                startAdornment: <InputAdornment position="start">Trade In Description</InputAdornment>,
                inputProps: { style: { textAlign: 'right' } },
              }}
              {...register('tradeInDescription')}
              sx={{ flexBasis: 560 }}
            />
          </Stack>
        </Stack>
        <Stack spacing={1}>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Payout Amount</FormLabel>

            <CurrencyField id="payoutAmount" name="payoutAmount" control={control} sx={{ flexBasis: 270 }} />
          </Stack>
          <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
            <TextField
              id="payoutTo"
              InputProps={{
                startAdornment: <InputAdornment position="start">Payout To</InputAdornment>,
                inputProps: { style: { textAlign: 'right' } },
              }}
              {...register('payoutTo')}
              sx={{ flexBasis: 560 }}
            />
          </Stack>
        </Stack>
        <Stack flexDirection={'row'} justifyContent={'space-between'} alignItems={'center'} mt={1}>
          <Typography variant={'body2'} sx={{ flexShrink: 0, flexBasis: 130 }}>
            Amount Required
          </Typography>

          <Stack>
            <Typography id="amountRequired" variant={'body2'} textAlign={'right'}>
              {currency(amountRequired).format()}
            </Typography>

            <FormHelperText error sx={{ textAlign: 'right' }}>
              {amountRequiredError || ' '}
            </FormHelperText>
          </Stack>
        </Stack>
      </Stack>
    </Stack>
  );
};
