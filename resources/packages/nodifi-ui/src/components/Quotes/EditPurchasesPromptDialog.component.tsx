import { Divider, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { useNavigate } from 'react-router';
import { useGetSecurities, useValidatedParams } from '../../hooks';
import { QuotePurchaseTotals } from '../../types';
import { BaseDialog, BaseDialogProps } from '../common/BaseDialog/BaseDialog.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

interface EditPurchasesPromptDialogProps extends BaseDialogProps {
  title: string;

  isForLenderComparison?: boolean;
  onClose: () => void;
  purchaseRelevantValues: QuotePurchaseTotals;
}

export const EditPurchasesPromptDialog = ({
  title,
  isForLenderComparison = false,
  onClose,
  purchaseRelevantValues,
  ...rest
}: EditPurchasesPromptDialogProps) => {
  const { application } = useValidatedParams(['application']);
  const {
    data: purchases,
    isLoading: isPurchasesLoading,
    isSuccess: isPurchasesSuccess,
  } = useGetSecurities(application);

  const {
    gstFreeAmount,
    purchaseAmount,
    purchaseAmountExGst,
    cashDeposit,
    tradeInAmount,
    payoutAmount,
    type,
    amountRequired,
  } = purchaseRelevantValues;

  const navigate = useNavigate();

  return (
    <BaseDialog
      onClose={onClose}
      title={title}
      primaryAction={{
        text: 'Edit Purchases',
        onClick: () => navigate(paths.applications.application.purchases.href(application)),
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
          <Typography variant="body2">
            {isForLenderComparison ? 'Lender Comparison Loan Requirements' : 'Loan Calculator Funding Requirements'}
          </Typography>

          <Stack divider={<Divider sx={{ borderColor: 'grey.300' }} />} spacing={1} mt={1} mx={-3}>
            {type === EnumsApplicationsProductType.RentalOperatingLease && (
              <Stack direction="row" px={3}>
                <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                  <Typography>Cost of Goods Ex GST</Typography>
                  <Typography textAlign={'right'}>{purchaseAmountExGst}</Typography>
                </LayoutGrid>
              </Stack>
            )}

            {type !== EnumsApplicationsProductType.LeaseNovatedLease && (
              <>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Cost of Goods Inc GST</Typography>
                    <Typography textAlign={'right'}>{purchaseAmount}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Cash Deposit</Typography>
                    <Typography textAlign={'right'}>{cashDeposit}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Trade in Amount</Typography>
                    <Typography textAlign={'right'}>{tradeInAmount}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Payout Amount</Typography>
                    <Typography textAlign={'right'}>{payoutAmount}</Typography>
                  </LayoutGrid>
                </Stack>
              </>
            )}

            {type === EnumsApplicationsProductType.LeaseNovatedLease && (
              <>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>Cost of Goods (Subject to GST)</Typography>
                    <Typography textAlign={'right'}>{purchaseAmountExGst}</Typography>
                  </LayoutGrid>
                </Stack>
                <Stack direction="row" px={3}>
                  <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={1} flexGrow={1}>
                    <Typography>GST Free Amount</Typography>
                    <Typography textAlign={'right'}>{gstFreeAmount}</Typography>
                  </LayoutGrid>
                </Stack>
              </>
            )}

            <Stack px={3}>
              <LayoutGrid breakPoints={{ xs: 12 }}>
                <Typography variant="body2" textAlign={'right'}>
                  {amountRequired}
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
