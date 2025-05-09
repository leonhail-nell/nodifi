import { Divider, Stack, Typography } from '@mui/material';
import currency from 'currency.js';
import { useMemo } from 'react';
import { Control, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { ProductType } from '../../constants';
import { useGetSecurities } from '../../hooks';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { BaseDialog, BaseDialogProps } from '../common/BaseDialog/BaseDialog.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

interface EditPurchasesPromptDialogProps extends BaseDialogProps {
  title: string;
  control: Control<AmortisationCalculatorFormSchemaType>;
  onClose: () => void;
}

export const EditPurchasesPromptDialog = ({ title, onClose, control, ...rest }: EditPurchasesPromptDialogProps) => {
  const { application } = useParams();
  const {
    data: purchases,
    isLoading: isPurchasesLoading,
    isSuccess: isPurchasesSuccess,
  } = useGetSecurities(application);

  const [
    gstFreeAmount,
    purchaseAmount,
    purchaseAmountExGst,
    cashDeposit,
    tradeInAmount,
    payoutAmount,
    financedPolicies,
    type,
  ] = useWatch({
    control,
    name: [
      'gstFreeAmount',
      'purchaseAmount',
      'purchaseAmountExGst',
      'cashDeposit',
      'tradeInAmount',
      'payoutAmount',
      'financedPolicies',
      'type',
    ],
  });

  const amountRequired = useMemo(
    () =>
      currency(
        Number(purchaseAmount) -
          Number(cashDeposit) -
          Number(tradeInAmount) +
          Number(payoutAmount) +
          Number(financedPolicies) +
          Number(gstFreeAmount)
      ),
    [cashDeposit, financedPolicies, payoutAmount, purchaseAmount, tradeInAmount, gstFreeAmount]
  );

  const navigate = useNavigate();

  return (
    <BaseDialog
      onClose={onClose}
      title={title}
      primaryAction={{
        text: 'Edit Purchases',
        onClick: () => navigate('../../purchases'),
        buttonProps: {
          variant: 'text',
          color: 'primary',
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
        <Typography>
          Loan details will be updated without affecting the purchases. Please update the application purchases to
          ensure the calculated loan details values align with the quote.
        </Typography>
        <Typography>Do you want to make any changes to the purchases?</Typography>
        <Stack pb={2}>
          <Typography variant="body2">Loan Calculator Funding Requirements</Typography>

          <Stack divider={<Divider sx={{ borderColor: 'grey.300' }} />} spacing={1} mt={1} mx={-3}>
            {type === ProductType.RentalOperatingLease && (
              <Stack direction="row" px={3}>
                <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                  <Typography>Cost of Goods Ex GST</Typography>
                  <Typography textAlign={'right'}>{currency(Number(purchaseAmountExGst)).format()}</Typography>
                </LayoutGrid>
              </Stack>
            )}

            {type !== ProductType.LeaseNovatedLease && (
              <>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Cost of Goods Inc GST</Typography>
                    <Typography textAlign={'right'}>{currency(Number(purchaseAmount)).format()}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Cash Deposit</Typography>
                    <Typography textAlign={'right'}>{currency(Number(cashDeposit)).format()}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Trade in Amount</Typography>
                    <Typography textAlign={'right'}>{currency(Number(tradeInAmount)).format()}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Payout Amount</Typography>
                    <Typography textAlign={'right'}>{currency(Number(payoutAmount)).format()}</Typography>
                  </LayoutGrid>
                </Stack>
              </>
            )}

            {type === ProductType.LeaseNovatedLease && (
              <>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Cost of Goods (Subject to GST)</Typography>
                    <Typography textAlign={'right'}>{currency(Number(purchaseAmountExGst)).format()}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>GST Free Amount</Typography>
                    <Typography textAlign={'right'}>{currency(Number(gstFreeAmount)).format()}</Typography>
                  </LayoutGrid>
                </Stack>
              </>
            )}

            <Stack px={3}>
              <LayoutGrid breakPoints={{ xs: 12 }}>
                <Typography variant="body2" textAlign={'right'}>
                  {amountRequired.format()}
                </Typography>
              </LayoutGrid>
            </Stack>
          </Stack>
        </Stack>

        {!isPurchasesLoading && isPurchasesSuccess && (
          <Stack>
            <Typography variant="body2">Application Purchases</Typography>
            <Stack divider={<Divider sx={{ borderColor: 'grey.300' }} />} spacing={1} mt={1} mx={-3}>
              {purchases.assets.map((purchase) => (
                <Stack key={purchase.id} direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>{purchase.displayName}</Typography>
                    <Typography textAlign={'right'}>{purchase.purchasePrice?.currency}</Typography>
                  </LayoutGrid>
                </Stack>
              ))}
              <Stack px={3}>
                <LayoutGrid breakPoints={{ xs: 12 }}>
                  <Typography variant="body2" textAlign={'right'}>
                    {purchases.summary.totalAssets.currency}
                  </Typography>
                </LayoutGrid>
              </Stack>
            </Stack>
          </Stack>
        )}
      </Stack>
    </BaseDialog>
  );
};
