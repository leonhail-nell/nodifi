import Calculate from '@mui/icons-material/CalculateOutlined';
import LockOpen from '@mui/icons-material/LockOpen';
import { Alert, InputAdornment, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { isNumber } from '@nodifi/utils';
import currency from 'currency.js';
import { useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useFormState, UseFormWatch, useWatch } from 'react-hook-form';
import { EditLoanSpecificDetailsSchemaType } from '../../../schemas';
import { AmortisationCalculatorSummaryValues } from '../../AmortisationCalculator/AmortisationCalculatorSummaryValues.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../../Forms/PercentageField.component';

interface LoanRepaymentsSummaryProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>;
  calculations?: App.Enablement.Data.Responses.CalculatedLoanDetailsData;
}

export const LoanRepaymentsSummary = ({ control, watch, calculations }: LoanRepaymentsSummaryProps) => {
  const { errors } = useFormState({ control });

  const isRegularRepaymentAdjusted = watch('isRegularRepaymentAdjusted');

  const wholesaleRate = useWatch({ control, name: 'baseRate' });

  const netBrokerage = useWatch({ control, name: 'brokerage.amountExGst' });

  const productType = watch('productType');

  const paymentFrequency = watch('paymentFrequency');

  const isEffectiveRateAdjusted = watch('isEffectiveRateAdjusted');

  const showBusinessRates = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.ConsumerLoan &&
      productType !== EnumsApplicationsProductType.PersonalLoan,
    [productType]
  );

  const regularRepaymentLabel = useMemo(
    () =>
      productType === EnumsApplicationsProductType.LeaseNovatedLease ||
      productType === EnumsApplicationsProductType.RentalOperatingLease
        ? 'Regular Repayment (Ex GST & AKF)'
        : 'Regular Repayment (Ex AKF)',
    [productType]
  );

  const monthlyRepaymentIncAkfLabel = useMemo(
    () =>
      productType === EnumsApplicationsProductType.LeaseNovatedLease
        ? 'Monthly Repayment (Inc GST & AKF)'
        : 'Monthly Repayment (Inc AKF)',
    [productType]
  );

  return (
    <>
      <Stack spacing={2}>
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }} alignItems={'center'}>
          <LayoutGridItem size={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId={'regularRepaymentExAfk'}
              label={regularRepaymentLabel}
              tooltip={
                "Unlock to enter a manual value. When set to 'calculate', the value will automatically populate based on the loan details."
              }
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'regularRepayment'}
                  error={error}
                  decimalScale={2}
                  disabled={!isRegularRepaymentAdjusted}
                  allowNegative={true}
                  endAdornment={
                    productType !== EnumsApplicationsProductType.BusinessFunding && (
                      <Controller
                        control={control}
                        name="isRegularRepaymentAdjusted"
                        render={({ field: { onChange, value } }) => (
                          <>
                            <InputAdornment position={'end'}>
                              /{t(paymentFrequency, { ns: 'frequencySingularSuffix' })}
                            </InputAdornment>
                            <InputAdornment position={'end'} onClick={() => onChange(!value)}>
                              {value ? (
                                <>
                                  <Calculate /> Calculate
                                </>
                              ) : (
                                <>
                                  <LockOpen /> Unlock
                                </>
                              )}
                            </InputAdornment>
                          </>
                        )}
                      />
                    )
                  }
                  placeholder={'0.00'}
                />
              )}
            />
          </LayoutGridItem>

          {showBusinessRates && (
            <LayoutGridItem size={{ xs: 12, sm: 4 }}>
              <FieldWrapper
                fieldId={'loanRate'}
                label={'Effective Rate'}
                tooltip={
                  <Stack spacing={2}>
                    <p>
                      Unlock to enter a manual value. When set to 'calculate', the value will automatically populate
                      based on the loan details.
                    </p>
                    <p>Please note; When unlocked the calculated repayment will not change.</p>
                  </Stack>
                }
                error={!!errors.loanRate}
                errorMessage={errors.loanRate?.message}
                renderField={(error, id) => (
                  <PercentageField
                    id={id}
                    control={control}
                    name={'loanRate'}
                    fixedDecimalScale={true}
                    allowNegative={true}
                    error={error}
                    disabled={!isEffectiveRateAdjusted}
                    slotProps={{
                      htmlInput: {
                        style: { textAlign: 'right' },
                      },
                      input: {
                        endAdornment: (
                          <Controller
                            control={control}
                            name="isEffectiveRateAdjusted"
                            render={({ field: { onChange, value } }) => (
                              <InputAdornment position={'end'} onClick={() => onChange(!value)}>
                                <Stack direction="row" spacing={1} sx={{ alignItems: 'center' }}>
                                  %
                                  {productType !== EnumsApplicationsProductType.BusinessFunding && (
                                    <Stack direction="row" sx={{ alignItems: 'center' }}>
                                      {isEffectiveRateAdjusted ? (
                                        <>
                                          <Calculate /> Calculate
                                        </>
                                      ) : (
                                        <>
                                          <LockOpen /> Unlock
                                        </>
                                      )}
                                    </Stack>
                                  )}
                                </Stack>
                              </InputAdornment>
                            )}
                          />
                        ),
                      },
                    }}
                  />
                )}
              />
            </LayoutGridItem>
          )}

          <LayoutGridItem size={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId={'monthlyRepayment'}
              label={monthlyRepaymentIncAkfLabel}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'monthlyRepayment'}
                  error={error}
                  decimalScale={2}
                  disabled={true}
                  allowNegative={true}
                  placeholder={'0.00'}
                />
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>

        {productType === EnumsApplicationsProductType.BusinessFunding && (
          <Alert severity="info">
            <Typography>
              Due to the nature of Cash Flow Lending, it's difficult to accurately calculate repayments that work for
              all lenders and products. As such, you will need to manually input the repayment and effective rate
              values.
            </Typography>
          </Alert>
        )}

        {productType !== EnumsApplicationsProductType.BusinessFunding && (
          <Typography variant="h6">Calculated Values</Typography>
        )}

        {calculations && !calculations.isAmortisationSuccessful && (
          <Alert severity="error">
            <Typography>
              We could not calculate repayments using the given loan details. Please check the values and try again.
            </Typography>
          </Alert>
        )}

        {calculations && calculations.productType !== EnumsApplicationsProductType.BusinessFunding && (
          <AmortisationCalculatorSummaryValues
            type={calculations?.productType}
            showEffectiveRate={false}
            effectiveRate={
              isNumber(calculations?.amortisationOutput?.effectiveRate)
                ? `${calculations?.amortisationOutput.effectiveRate.toFixed(2)}%`
                : '-'
            }
            amountFinancedExBrokerage={calculations?.amortisationOutput?.amountFinancedExBrokerage.currency ?? '-'}
            amountFinancedIncBrokerage={calculations?.amortisationOutput?.amountFinancedIncBrokerage.currency ?? '-'}
            totalRepayments={calculations?.amortisationOutput?.totalRepayments.currency ?? '-'}
            totalInterestPayable={calculations?.amortisationOutput?.totalInterestPayable.currency ?? '-'}
            totalAmountFinanced={calculations?.amortisationOutput?.totalAmountFinanced.currency ?? '-'}
            totalBalancePayable={calculations?.amortisationOutput?.totalBalancePayable.currency ?? '-'}
            claimableGst={calculations?.amortisationOutput?.claimableGst.currency ?? '-'}
            totalAmountFinancedExBrokerage={
              calculations?.amortisationOutput?.totalAmountFinancedExBrokerage.currency ?? '-'
            }
            netBrokerage={netBrokerage ? currency(netBrokerage).format() : '-'}
            totalAmountFinancedIncBrokerage={
              calculations?.amortisationOutput?.totalAmountFinancedIncBrokerage.currency ?? '-'
            }
            baseInterestRate={wholesaleRate ? `${wholesaleRate}%` : '-'}
            effectiveInterestRate={
              isNumber(calculations?.amortisationOutput?.effectiveInterestRate)
                ? `${calculations?.amortisationOutput.effectiveInterestRate.toFixed(2)}%`
                : '-'
            }
            repaymentExGst={calculations?.amortisationOutput?.repaymentExGst.currency ?? '-'}
            repaymentGstAmount={calculations?.amortisationOutput?.repaymentGstAmount.currency ?? '-'}
            repaymentTotalIncGst={calculations?.amortisationOutput?.repaymentTotalIncGst.currency ?? '-'}
            luxuryCarTax={calculations?.amortisationOutput?.luxuryCarTax.currency ?? '-'}
            nonClaimableGst={calculations?.amortisationOutput?.nonClaimableGst.currency ?? '-'}
            gstAmount={calculations?.amortisationOutput?.gstAmount.currency ?? '-'}
          />
        )}
      </Stack>
    </>
  );
};
