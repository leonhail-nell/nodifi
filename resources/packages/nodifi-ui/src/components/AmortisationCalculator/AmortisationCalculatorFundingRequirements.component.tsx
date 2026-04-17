import { Divider, FormHelperText, Stack, ToggleButton, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { itemExists } from '@nodifi/utils';
import currency from 'currency.js';
import { useCallback, useMemo } from 'react';
import { Control, UseFormSetValue, UseFormTrigger, useFormState, useWatch } from 'react-hook-form';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

type AmortisationCalculatorFundingRequirementsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  type: TypeOfEnumsApplicationsProductType;
  trigger: UseFormTrigger<AmortisationCalculatorFormSchemaType>;
  setValue: UseFormSetValue<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorFundingRequirements = ({
  control,
  type,
  trigger,
  setValue,
}: AmortisationCalculatorFundingRequirementsProps) => {
  const { errors } = useFormState({ control });

  const [purchaseAmount, cashDeposit, tradeInAmount, payoutAmount, financedPolicies, isCarLoan] = useWatch({
    control,
    name: [
      'purchaseAmount',
      'cashDeposit',
      'tradeInAmount',
      'payoutAmount',
      'financedPolicies',
      'isCarLoan',
      'lctApplies',
    ],
  });

  const amountRequired = useMemo(
    () =>
      currency(
        Number(purchaseAmount) -
          Number(cashDeposit) -
          Number(tradeInAmount) +
          Number(payoutAmount) +
          Number(financedPolicies)
      ),
    [cashDeposit, financedPolicies, payoutAmount, purchaseAmount, tradeInAmount]
  );

  const handlePurchaseDetailsBlur = useCallback(() => {
    if (amountRequired.format()) {
      trigger('purchaseAmount');
    }
  }, [amountRequired, trigger]);

  const handleChangeIsCarLoan = useCallback(() => {
    setValue('lctApplies', false);
    setValue('fuelEfficient', false);
  }, [setValue]);

  const handleCostOfGoodsExGst = useCallback(
    (value: string) => {
      setValue('purchaseAmount', (Number(value || 0) * 1.1).toFixed(2));
    },
    [setValue]
  );

  const handleCostOfGoodsIncGst = useCallback(
    (value: string) => {
      if (itemExists([EnumsApplicationsProductType.RentalOperatingLease], type)) {
        setValue('purchaseAmountExGst', ((Number(value || 0) / 11) * 10).toFixed(2));
      }
    },
    [setValue, type]
  );

  return (
    <Stack divider={<Divider />} spacing={2}>
      {itemExists([EnumsApplicationsProductType.RentalOperatingLease], type) && (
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
              onChange={handleCostOfGoodsExGst}
              error={!!errors.purchaseAmountExGst}
              placeholder={'0.00'}
              maxValue={799_999_999}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([EnumsApplicationsProductType.RentalOperatingLease], type) && (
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
          {t(`purchaseAmountLabel.${type}`, { ns: 'amortisationCalculator' })}
        </Typography>

        <LayoutGridItem breakPoints={{ xs: 4 }}>
          <CurrencyField
            fullWidth
            id={'purchaseAmount'}
            control={control}
            name={'purchaseAmount'}
            decimalScale={2}
            onBlur={() => handlePurchaseDetailsBlur()}
            onChange={handleCostOfGoodsIncGst}
            placeholder={'0.00'}
            maxValue={799_999_999}
          />
        </LayoutGridItem>
      </LayoutGrid>

      {itemExists([EnumsApplicationsProductType.LeaseNovatedLease], type) && (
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
          EnumsApplicationsProductType.ChattelMortgageSSA,
          EnumsApplicationsProductType.ConsumerLoan,
          EnumsApplicationsProductType.RentalOperatingLease,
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
          EnumsApplicationsProductType.ChattelMortgageSSA,
          EnumsApplicationsProductType.ConsumerLoan,
          EnumsApplicationsProductType.RentalOperatingLease,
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
          EnumsApplicationsProductType.ChattelMortgageSSA,
          EnumsApplicationsProductType.ConsumerLoan,
          EnumsApplicationsProductType.RentalOperatingLease,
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

      {itemExists(
        [
          EnumsApplicationsProductType.ChattelMortgageSSA,
          EnumsApplicationsProductType.ConsumerLoan,
          EnumsApplicationsProductType.LeaseNovatedLease,
          EnumsApplicationsProductType.RentalOperatingLease,
        ],
        type
      ) && (
        <LayoutGrid columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'financedPolicies'} variant="body2">
            Financed Policies
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <CurrencyField
              fullWidth
              id={'financedPolicies'}
              control={control}
              name={'financedPolicies'}
              decimalScale={2}
              onBlur={() => handlePurchaseDetailsBlur()}
              placeholder={'0.00'}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([EnumsApplicationsProductType.LeaseNovatedLease], type) && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'isCarLoan'} variant="body2">
            Is Car Loan?
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <ToggleButtonField control={control} name={'isCarLoan'} id={'isCarLoan'} onChange={handleChangeIsCarLoan}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([EnumsApplicationsProductType.LeaseNovatedLease], type) && isCarLoan && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'lctApplies'} variant="body2">
            LCT Applies?
          </Typography>

          <LayoutGridItem breakPoints={{ xs: 4 }}>
            <ToggleButtonField control={control} name={'lctApplies'} id={'lctApplies'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          </LayoutGridItem>
        </LayoutGrid>
      )}

      {itemExists([EnumsApplicationsProductType.LeaseNovatedLease], type) && isCarLoan && (
        <LayoutGrid container columnSpacing={2} alignItems={'center'} breakPoints={{ xs: 8 }}>
          <Typography component={'label'} htmlFor={'fuelEfficient'} variant="body2">
            Fuel Efficient?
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
          EnumsApplicationsProductType.ChattelMortgageSSA,
          EnumsApplicationsProductType.ConsumerLoan,
          EnumsApplicationsProductType.RentalOperatingLease,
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
