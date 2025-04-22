import Calculate from '@mui/icons-material/CalculateOutlined';
import LockOpen from '@mui/icons-material/LockOpen';
import { Alert, InputAdornment, Stack, Typography } from '@mui/material';
import { EnumsApplicationsProductType } from '@nodifi/types';
import currency from 'currency.js';
import { Control, Controller, UseFormSetValue, UseFormWatch, useWatch } from 'react-hook-form';
import {
  AmortisationCalculatorSummaryValues,
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
} from '../../../components';
import { EditLoanSpecificDetailsSchemaType } from '../../../schemas';
import { isNumber } from '../../../utils';

interface LoanRepaymentsSummaryProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>;
  calculations?: App.Enablement.Data.Responses.CalculatedLoanDetailsData;
}

export const LoanRepaymentsSummary = ({ control, watch, calculations }: LoanRepaymentsSummaryProps) => {
  const isRegularRepaymentAdjusted = watch('isRegularRepaymentAdjusted');

  const wholesaleRate = useWatch({ control, name: 'loanRate' });

  const netBrokerage = useWatch({ control, name: 'brokerage.amountExGst' });

  const productType = watch('productType');

  return (
    <>
      <Stack spacing={2}>
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }} alignItems={'center'}>
          <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
            <FieldWrapper
              fieldId={'regularRepaymentExAfk'}
              label={'Regular Repayment (ex AKF)'}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'regularRepayment'}
                  error={error}
                  decimalScale={2}
                  disabled={!isRegularRepaymentAdjusted}
                  endAdornment={
                    productType !== EnumsApplicationsProductType.BusinessFunding && (
                      <Controller
                        control={control}
                        name="isRegularRepaymentAdjusted"
                        render={({ field: { onChange, value } }) => (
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
                        )}
                      />
                    )
                  }
                  placeholder={'0.00'}
                />
              )}
            />
          </LayoutGridItem>

          <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
            <FieldWrapper
              fieldId={'monthlyRepayment'}
              label={'Monthly Repayment (inc AKF)'}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'monthlyRepayment'}
                  error={error}
                  decimalScale={2}
                  disabled={true}
                  placeholder={'0.00'}
                />
              )}
            />
          </LayoutGridItem>

          {productType === EnumsApplicationsProductType.BusinessFunding && (
            <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
              <FieldWrapper
                label="Total Amount Financed"
                fieldId="totalAmountFinanced"
                renderField={() => (
                  <CurrencyField name="totalAmountFinanced" control={control} allowNegative disabled decimalScale={2} />
                )}
              />
            </LayoutGridItem>
          )}
        </LayoutGrid>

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
            effectiveRate={
              isNumber(calculations?.amortisationOutput?.effectiveRate)
                ? `${calculations?.amortisationOutput.effectiveRate.toFixed(2)}%`
                : '-'
            }
            amountFinancedExBrokerage={calculations?.amortisationOutput?.amountFinancedExBrokerage.currency ?? '-'}
            amountFinancedIncBrokerage={calculations?.amortisationOutput?.amountFinancedIncBrokerage.currency ?? '-'}
            regularRepayment={calculations?.amortisationOutput?.regularPayment.currency ?? '-'}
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
            showRegularRepaymentAdjustment={false}
            showRegularRepayment={
              productType !== EnumsApplicationsProductType.ConsumerLoan &&
              productType !== EnumsApplicationsProductType.PersonalLoan
            }
          />
        )}
      </Stack>
    </>
  );
};
