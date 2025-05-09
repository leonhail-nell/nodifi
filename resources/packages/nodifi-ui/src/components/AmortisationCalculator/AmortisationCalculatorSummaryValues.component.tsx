import CreateOutlined from '@mui/icons-material/CreateOutlined';
import { Box, Divider, IconButton, Stack, Typography } from '@mui/material';
import Grid from '@mui/material/Grid2';
import { useMemo } from 'react';
import { KeyValue, LayoutGrid } from '../../components';
import { ProductType, TypeOfProductType } from '../../constants';
import { itemExists } from '../../utils';

interface AmortisationCalculatorSummaryValuesProps {
  type: TypeOfProductType;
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
  regularRepayment: string;
  totalRepayments: string;
  totalInterestPayable: string;
  showRegularRepaymentAdjustment?: boolean;
  showRegularRepayment?: boolean;
  onEditRegularRepayment?: () => void;
}

export const AmortisationCalculatorSummaryValues = ({
  type,
  showEffectiveRate = true,
  effectiveRate,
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
  regularRepayment,
  totalRepayments,
  totalInterestPayable,
  onEditRegularRepayment,
  showRegularRepaymentAdjustment,
  showRegularRepayment = true,
}: AmortisationCalculatorSummaryValuesProps) => {
  const regularRepaymentLabel = useMemo(() => {
    switch (type) {
      case ProductType.RentalOperatingLease:
        return 'Regular Repayment (Ex GST)';
      default:
        return 'Regular Repayment';
    }
  }, [type]);

  return (
    <Box width={'100%'}>
      {itemExists(
        [
          ProductType.ChattelMortgageSSA,
          ProductType.ConsumerLoan,
          ProductType.PersonalLoan,
          ProductType.RentalOperatingLease,
          ProductType.InsurancePremiumFunding,
        ],
        type
      ) ? (
        <Grid container columnSpacing={2} rowSpacing={2}>
          {itemExists(
            [ProductType.ChattelMortgageSSA, ProductType.RentalOperatingLease, ProductType.InsurancePremiumFunding],
            type
          ) &&
            showEffectiveRate && (
              <Grid size={{ xs: 4 }}>
                <KeyValue keyText={'Effective Rate'} valueText={effectiveRate} />
              </Grid>
            )}

          {itemExists(
            [ProductType.ChattelMortgageSSA, ProductType.RentalOperatingLease, ProductType.InsurancePremiumFunding],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Amount Financed Ex Brokerage'} valueText={amountFinancedExBrokerage} />
            </Grid>
          )}

          {itemExists(
            [ProductType.ChattelMortgageSSA, ProductType.RentalOperatingLease, ProductType.InsurancePremiumFunding],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Amount Financed Inc Brokerage'} valueText={amountFinancedIncBrokerage} />
            </Grid>
          )}

          {itemExists([ProductType.ConsumerLoan, ProductType.PersonalLoan], type) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Total Amount Financed'} valueText={totalAmountFinanced} />
            </Grid>
          )}

          {itemExists(
            [
              ProductType.ChattelMortgageSSA,
              ProductType.ConsumerLoan,
              ProductType.PersonalLoan,
              ProductType.RentalOperatingLease,
              ProductType.InsurancePremiumFunding,
            ],
            type
          ) &&
            showRegularRepayment && (
              <Grid size={{ xs: 4 }}>
                <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
                  <KeyValue keyText={regularRepaymentLabel} valueText={regularRepayment} />

                  {showRegularRepaymentAdjustment && (
                    <IconButton size={'small'} onClick={onEditRegularRepayment} color="info">
                      <CreateOutlined />
                    </IconButton>
                  )}
                </Stack>
              </Grid>
            )}

          {itemExists(
            [
              ProductType.ChattelMortgageSSA,
              ProductType.ConsumerLoan,
              ProductType.PersonalLoan,
              ProductType.RentalOperatingLease,
              ProductType.InsurancePremiumFunding,
            ],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Total Repayments'} valueText={totalRepayments} />
            </Grid>
          )}

          {itemExists(
            [ProductType.ChattelMortgageSSA, ProductType.RentalOperatingLease, ProductType.InsurancePremiumFunding],
            type
          ) && (
            <Grid size={{ xs: 4 }}>
              <KeyValue keyText={'Total Interest Payable'} valueText={totalInterestPayable} />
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

                <Stack direction={'row'} alignItems={'center'}>
                  {showRegularRepaymentAdjustment && (
                    <IconButton size={'small'} onClick={onEditRegularRepayment} color="info">
                      <CreateOutlined />
                    </IconButton>
                  )}

                  <Typography>{repaymentExGst}</Typography>
                </Stack>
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
