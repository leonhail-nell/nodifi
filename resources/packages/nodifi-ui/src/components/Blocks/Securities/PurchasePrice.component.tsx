import { Divider, FormHelperText, FormLabel, InputAdornment, Stack, TextField, Typography } from '@mui/material';
import currency from 'currency.js';
import { useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { PurchasePriceSchemaType, SecuritiesEditFormSchemaType } from '../../../schemas';
import { formatCurrency } from '../../../utils';
import { CurrencyField } from '../../Forms/CurrencyField.component';

export type PurchasePrice = {
  purchasePrice: PurchasePriceSchemaType;
};

export const PurchasePrice = () => {
  const { control, register, watch, setValue } = useFormContext<SecuritiesEditFormSchemaType>();

  const purchasePrice = watch('purchasePrice.purchasePrice');
  const cashDeposit = watch('purchasePrice.cashDeposit');
  const tradeInAmount = watch('purchasePrice.tradeInAmount');
  const payoutAmount = watch('purchasePrice.payoutAmount');

  const amountRequired = useMemo(
    () => currency(purchasePrice).subtract(cashDeposit).subtract(tradeInAmount).add(payoutAmount),
    [purchasePrice, cashDeposit, tradeInAmount, payoutAmount]
  );

  const amountRequiredError = useMemo(
    () => (amountRequired.value < 0 ? 'Amount Required required cannot be negative' : ''),
    [amountRequired]
  );

  useEffect(() => {
    if (tradeInAmount === '') {
      setValue('purchasePrice.tradeInDescription', '');
    }

    if (payoutAmount === '') {
      setValue('purchasePrice.payoutTo', '');
    }
  }, [tradeInAmount, payoutAmount, setValue]);

  return (
    <Stack spacing={1}>
      <Typography variant="h3">Purchase Price</Typography>

      <Stack spacing={1} divider={<Divider />}>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Purchase Price</FormLabel>

          <CurrencyField
            id="purchasePrice"
            name="purchasePrice.purchasePrice"
            control={control}
            sx={{ flexBasis: 270 }}
            decimalScale={2}
          />
        </Stack>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Cash Deposit</FormLabel>

          <CurrencyField
            id="cashDeposit"
            name="purchasePrice.cashDeposit"
            control={control}
            sx={{ flexBasis: 270 }}
            decimalScale={2}
          />
        </Stack>
        <Stack spacing={1}>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Trade In Amount</FormLabel>

            <CurrencyField
              id="tradeInAmount"
              name="purchasePrice.tradeInAmount"
              control={control}
              sx={{ flexBasis: 270 }}
              decimalScale={2}
            />
          </Stack>

          {!!tradeInAmount && (
            <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
              <TextField
                id="tradeInDescription"
                InputProps={{
                  startAdornment: <InputAdornment position="start">Trade In Description</InputAdornment>,
                  inputProps: { style: { textAlign: 'right' } },
                }}
                {...register('purchasePrice.tradeInDescription')}
                sx={{ flexBasis: 560 }}
              />
            </Stack>
          )}
        </Stack>
        <Stack spacing={1}>
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <FormLabel sx={{ flexShrink: 0, flexBasis: 130 }}>Payout Amount</FormLabel>

            <CurrencyField
              id="payoutAmount"
              name="purchasePrice.payoutAmount"
              control={control}
              sx={{ flexBasis: 270 }}
              decimalScale={2}
            />
          </Stack>

          {!!payoutAmount && (
            <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
              <TextField
                id="payoutTo"
                InputProps={{
                  startAdornment: <InputAdornment position="start">Payout To</InputAdornment>,
                  inputProps: { style: { textAlign: 'right' } },
                }}
                {...register('purchasePrice.payoutTo')}
                sx={{ flexBasis: 560 }}
              />
            </Stack>
          )}
        </Stack>
        <Stack flexDirection={'row'} justifyContent={'space-between'} alignItems={'center'} mt={1}>
          <Typography variant={'body2'} sx={{ flexShrink: 0, flexBasis: 130 }}>
            Amount Required
          </Typography>

          <Stack>
            <Typography id="amountRequired" variant={'body2'} textAlign={'right'}>
              {formatCurrency(amountRequired)}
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
