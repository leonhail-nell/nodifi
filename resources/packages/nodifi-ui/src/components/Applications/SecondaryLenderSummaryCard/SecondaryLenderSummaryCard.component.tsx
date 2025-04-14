import { KeyValue, LayoutGrid, LenderLogo, StyledCard } from '@/components';
import Edit from '@mui/icons-material/Edit';
import { Button, Stack } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesFrequency } from '@nodifi/types';

type SecondaryLenderSummaryCardProps = {
  onEdit?: () => void;
  lenderDetails?: App.Enablement.Data.Responses.BidSecondaryLenderData;
  bidSent?: boolean;
  isSecured?: boolean;
};

export const SecondaryLenderSummaryCard = ({
  onEdit,
  lenderDetails,
  bidSent,
  isSecured,
}: SecondaryLenderSummaryCardProps) => {
  return (
    <StyledCard sx={(theme) => ({ backgroundColor: theme.palette.grey[50], width: '100%', padding: theme.spacing(2) })}>
      <Stack spacing={2}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <LenderLogo lenderDetails={lenderDetails} />

          {!bidSent && (
            <Button
              data-testid={'secondary-lender-edit'}
              variant={'text'}
              color={'info'}
              startIcon={<Edit fontSize={'small'} />}
              onClick={onEdit}
            >
              Edit
            </Button>
          )}
        </Stack>

        <LayoutGrid container spacing={2} breakPoints={{ xs: 6, md: 2 }}>
          <KeyValue keyText={'Lender'} valueText={lenderDetails?.lender?.name} />

          <KeyValue keyText={'Required Loan Amount'} valueText={lenderDetails?.requiredLoanAmount?.currency} />

          <KeyValue keyText={'Payment /mth (Inc AKF)'} valueText={lenderDetails?.monthlyRepayment?.currency} />

          <KeyValue
            keyText={'Term'}
            valueText={
              lenderDetails?.loanTerm
                ? `${lenderDetails?.loanTerm} ${t(NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' })}`
                : null
            }
          />

          {isSecured && <KeyValue keyText={'Balloon'} valueText={lenderDetails?.balloon?.currency} />}
        </LayoutGrid>
      </Stack>
    </StyledCard>
  );
};
