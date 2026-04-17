import { Box, Divider, Stack, Typography } from '@mui/material';
import Grid from '@mui/material/Grid';
import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { itemExists } from '@nodifi/utils';

import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

interface AmortisationCalculatorSummaryValuesProps {
  type: TypeOfEnumsApplicationsProductType;
  showEffectiveRate?: boolean;
  effectiveRate: string;
  amountFinancedExBrokerage: string;
  amountFinancedIncBrokerage: string;
  totalBalancePayable: string;
  claimableGst: string;
  totalAmountFinancedExBrokerage: string;
  netBrokerage: string;
  totalAmountFinancedIncBrokerage: string;
  baseInterestRate: string;
  effectiveInterestRate: string;
  repaymentExGst: string;
  repaymentGstAmount: string;
  repaymentTotalIncGst: string;
  luxuryCarTax: string;
  nonClaimableGst: string;
  gstAmount: string;
  totalAmountFinanced: string;
  totalRepayments: string;
  totalInterestPayable: string;
}

export const AmortisationCalculatorSummaryValues = ({
  type,
  amountFinancedExBrokerage,
  amountFinancedIncBrokerage,
  totalAmountFinanced,
  totalBalancePayable,
  claimableGst,
  totalAmountFinancedExBrokerage,
  netBrokerage,
  totalAmountFinancedIncBrokerage,
  baseInterestRate,
  effectiveInterestRate,
  repaymentExGst,
  repaymentGstAmount,
  repaymentTotalIncGst,
  luxuryCarTax,
  nonClaimableGst,
  gstAmount,
  totalRepayments,
  totalInterestPayable,
}: AmortisationCalculatorSummaryValuesProps) => {
  return (
    <Box width={'100%'}>
      {itemExists(
        [
          EnumsApplicationsProductType.ChattelMortgageSSA,
          EnumsApplicationsProductType.ConsumerLoan,
          EnumsApplicationsProductType.PersonalLoan,
          EnumsApplicationsProductType.RentalOperatingLease,
          EnumsApplicationsProductType.InsurancePremiumFunding,
          EnumsApplicationsProductType.InvestmentCommercialProperty,
        ],
        type
      ) ? (
        <Grid container columnSpacing={2} rowSpacing={2}>
          {itemExists([EnumsApplicationsProductType.RentalOperatingLease], type) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Regular Repayment (Inc GST)'} valueText={repaymentTotalIncGst} />
            </Grid>
          )}
          {itemExists(
            [
              EnumsApplicationsProductType.ChattelMortgageSSA,
              EnumsApplicationsProductType.RentalOperatingLease,
              EnumsApplicationsProductType.InsurancePremiumFunding,
              EnumsApplicationsProductType.InvestmentCommercialProperty,
            ],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Amount Financed Ex Brokerage'} valueText={amountFinancedExBrokerage} />
            </Grid>
          )}

          {itemExists(
            [
              EnumsApplicationsProductType.ChattelMortgageSSA,
              EnumsApplicationsProductType.RentalOperatingLease,
              EnumsApplicationsProductType.InsurancePremiumFunding,
              EnumsApplicationsProductType.InvestmentCommercialProperty,
            ],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Amount Financed Inc Brokerage'} valueText={amountFinancedIncBrokerage} />
            </Grid>
          )}

          {itemExists([EnumsApplicationsProductType.ConsumerLoan, EnumsApplicationsProductType.PersonalLoan], type) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Total Amount Financed'} valueText={totalAmountFinanced} />
            </Grid>
          )}

          {itemExists(
            [
              EnumsApplicationsProductType.ChattelMortgageSSA,
              EnumsApplicationsProductType.ConsumerLoan,
              EnumsApplicationsProductType.PersonalLoan,
              EnumsApplicationsProductType.RentalOperatingLease,
              EnumsApplicationsProductType.InsurancePremiumFunding,
              EnumsApplicationsProductType.InvestmentCommercialProperty,
            ],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Total Repayments'} valueText={totalRepayments} />
            </Grid>
          )}

          {itemExists(
            [
              EnumsApplicationsProductType.ChattelMortgageSSA,
              EnumsApplicationsProductType.RentalOperatingLease,
              EnumsApplicationsProductType.InsurancePremiumFunding,
              EnumsApplicationsProductType.InvestmentCommercialProperty,
            ],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Total Interest Payable'} valueText={totalInterestPayable} />
            </Grid>
          )}
          {itemExists([EnumsApplicationsProductType.RentalOperatingLease], type) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Repayment ExGST'} valueText={repaymentExGst} />
            </Grid>
          )}
        </Grid>
      ) : (
        <LayoutGrid columnSpacing={18} breakPoints={{ xs: 6 }}>
          <Stack spacing={1}>
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Total Balance Payable</Typography>

              <Typography>{totalBalancePayable}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>- Claimable GST</Typography>

              <Typography>{claimableGst}</Typography>
            </Stack>

            <Divider />

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Total Amount Financed (Ex Brokerage)</Typography>

              <Typography>{totalAmountFinancedExBrokerage}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>+ Net Brokerage</Typography>

              <Typography>{netBrokerage}</Typography>
            </Stack>

            <Divider />

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Total Amount Financed (Inc Brokerage)</Typography>

              <Typography>{totalAmountFinancedIncBrokerage}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Base Interest Rate %</Typography>

              <Typography>{baseInterestRate}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Effective Rate %</Typography>

              <Typography>{effectiveInterestRate}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} width={'100%'}>
                <Typography>Repayment (Ex GST)</Typography>
                <Typography>{repaymentExGst}</Typography>
              </Stack>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Repayment GST Amount</Typography>

              <Typography>{repaymentGstAmount}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Repayment Total (Inc GST)</Typography>

              <Typography>{repaymentTotalIncGst}</Typography>
            </Stack>
          </Stack>

          <Stack spacing={1}>
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Luxury Car Tax</Typography>

              <Typography>{luxuryCarTax}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>Non-Claimable GST</Typography>

              <Typography>{nonClaimableGst}</Typography>
            </Stack>

            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Typography>GST Amount</Typography>

              <Typography>{gstAmount}</Typography>
            </Stack>
          </Stack>
        </LayoutGrid>
      )}
    </Box>
  );
};
