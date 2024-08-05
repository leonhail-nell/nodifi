import { CurrencyField, LayoutGrid, LayoutGridItem, ToggleButtonField } from '@/components';
import { AmortisationCalculatorType, TypeOfAmortisationCalculatorType } from '@/constants';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { itemExists } from '@/utils';
import { Divider, FormHelperText, Stack, ToggleButton, Typography } from '@mui/material';
import currency from 'currency.js';
import { useCallback, useMemo } from 'react';
import { Control, UseFormTrigger, useFormState, useWatch } from 'react-hook-form';

export type AmortisationCalculatorFundingRequirementsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  type: TypeOfAmortisationCalculatorType;
  trigger: UseFormTrigger<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorFundingRequirements = ({
  control,
  type,
  trigger,
}: AmortisationCalculatorFundingRequirementsProps) => {
  const { errors } = useFormState({ control });

  const [purchaseAmount, cashDeposit, tradeInAmount, payoutAmount] = useWatch({
    control,
    name: ['purchaseAmount', 'cashDeposit', 'tradeInAmount', 'payoutAmount'],
  });

  const amountRequired = useMemo(
    () => currency(Number(purchaseAmount) - Number(cashDeposit) - Number(tradeInAmount) + Number(payoutAmount)),
    [cashDeposit, payoutAmount, purchaseAmount, tradeInAmount]
  );

  const handlePurchaseDetailsBlur = useCallback(() => {
    if (amountRequired.format()) {
      trigger('purchaseAmount');
    }
  }, [amountRequired, trigger]);

  return (
    <Stack divider={<Divider />} spacing={2}>
      {itemExists([AmortisationCalculatorType.RentalOperatingLease], type) && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'purchaseAmount'} variant="body2">
            Cost of Goods Ex GST
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <CurrencyField
              fullWidth
              id={'purchaseAmountExGst'}
              control={control}
              name={'purchaseAmountExGst'}
              decimalScale={2}
              onBlur={() => handlePurchaseDetailsBlur()}
              error={!!errors.purchaseAmountExGst}
              placeholder={'0.00'}
              maxValue={799_999_999}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([AmortisationCalculatorType.RentalOperatingLease], type) && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'cashDeposit'} variant="body2">
            Is GST Exempt
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <ToggleButtonField control={control} name={'isGstExempt'} id={'isGstExempt'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          </LayoutGridItem>
        </LayoutGrid>
      )}

      <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
        <Typography component={'label'} htmlFor={'purchaseAmount'} variant="body2">
          Cost of Goods Inc GST
        </Typography>

        <LayoutGridItem breakPoints={{ xs: 4 }}>
          <CurrencyField
            fullWidth
            id={'purchaseAmount'}
            control={control}
            name={'purchaseAmount'}
            decimalScale={2}
            onBlur={() => handlePurchaseDetailsBlur()}
            placeholder={'0.00'}
            maxValue={799_999_999}
          />
        </LayoutGridItem>
      </LayoutGrid>

      {itemExists([AmortisationCalculatorType.LeaseNovatedLease], type) && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'gstFreeAmount'} variant="body2">
            GST Free Amount
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <CurrencyField
              fullWidth
              id={'gstFreeAmount'}
              control={control}
              name={'gstFreeAmount'}
              decimalScale={2}
              onBlur={() => handlePurchaseDetailsBlur()}
              placeholder={'0.00'}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists(
        [
          AmortisationCalculatorType.ChattelMortgageSSA,
          AmortisationCalculatorType.ConsumerLoan,
          AmortisationCalculatorType.RentalOperatingLease,
        ],
        type
      ) && (
        <LayoutGrid columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'cashDeposit'} variant="body2">
            Cash Deposit
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <CurrencyField
              fullWidth
              id={'cashDeposit'}
              control={control}
              name={'cashDeposit'}
              decimalScale={2}
              onBlur={() => handlePurchaseDetailsBlur()}
              placeholder={'0.00'}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists(
        [
          AmortisationCalculatorType.ChattelMortgageSSA,
          AmortisationCalculatorType.ConsumerLoan,
          AmortisationCalculatorType.RentalOperatingLease,
        ],
        type
      ) && (
        <LayoutGrid columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'tradeInAmount'} variant="body2">
            Trade in Amount
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <CurrencyField
              fullWidth
              id={'tradeInAmount'}
              control={control}
              name={'tradeInAmount'}
              decimalScale={2}
              onBlur={() => handlePurchaseDetailsBlur()}
              placeholder={'0.00'}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists(
        [
          AmortisationCalculatorType.ChattelMortgageSSA,
          AmortisationCalculatorType.ConsumerLoan,
          AmortisationCalculatorType.RentalOperatingLease,
        ],
        type
      ) && (
        <LayoutGrid columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'payoutAmount'} variant="body2">
            Payout Amount
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <CurrencyField
              fullWidth
              id={'payoutAmount'}
              control={control}
              name={'payoutAmount'}
              decimalScale={2}
              onBlur={() => handlePurchaseDetailsBlur()}
              placeholder={'0.00'}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([AmortisationCalculatorType.LeaseNovatedLease], type) && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'isCarLoan'} variant="body2">
            Is Car Loan?
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <ToggleButtonField control={control} name={'isCarLoan'} id={'isCarLoan'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([AmortisationCalculatorType.LeaseNovatedLease], type) && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'lctApplies'} variant="body2">
            LCT Applies
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <ToggleButtonField control={control} name={'lctApplies'} id={'lctApplies'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([AmortisationCalculatorType.LeaseNovatedLease], type) && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'fuelEfficient'} variant="body2">
            Fuel Efficient
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <ToggleButtonField control={control} name={'fuelEfficient'} id={'fuelEfficient'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists(
        [
          AmortisationCalculatorType.ChattelMortgageSSA,
          AmortisationCalculatorType.ConsumerLoan,
          AmortisationCalculatorType.RentalOperatingLease,
        ],
        type
      ) && (
        <Stack direction={'row-reverse'} justifyContent={'space-between'} alignItems={'center'}>
          <Stack alignItems={'flex-end'}>
            <Typography variant="body2">{amountRequired.format()}</Typography>

            {errors.purchaseAmount && (
              <FormHelperText error sx={{ marginTop: 0.5, mx: 0 }}>
                {errors.purchaseAmount.message}
              </FormHelperText>
            )}
          </Stack>
        </Stack>
      )}
    </Stack>
  );
};
