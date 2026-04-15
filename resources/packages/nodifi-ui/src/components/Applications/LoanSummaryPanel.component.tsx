import Edit from '@mui/icons-material/Edit';
import { Button, Stack } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsLenderSlug, NodifiEnumValuesFrequency } from '@nodifi/types';
import { StyledCard } from '../Cards/StyledCard.component';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { LenderLogo } from '../common/LenderLogo.component';

type LoanSummaryPanelProps = {
  onEdit?: () => void;
  lenderDetails?: App.Enablement.Data.Responses.LenderDetailsData;
  bidSent?: boolean;
  isSecured?: boolean;
};

export const LoanSummaryPanel = ({ onEdit, lenderDetails, bidSent, isSecured = false }: LoanSummaryPanelProps) => {
  return (
    <StyledCard sx={(theme) => ({ backgroundColor: theme.palette.grey[50], width: '100%', padding: theme.spacing(2) })}>
      <Stack spacing={2}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <LenderLogo name={lenderDetails?.lender?.name} slug={lenderDetails?.lender?.slug} />

          {!bidSent && (
            <Button
              variant={'text'}
              color={'info'}
              startIcon={<Edit fontSize={'small'} />}
              data-testid={'editLoanSummaryPanel'}
              onClick={onEdit}
            >
              Edit
            </Button>
          )}
        </Stack>

        <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 6, md: 2 }}>
          <KeyValue
            keyText={'Lender'}
            valueText={
              lenderDetails?.lender?.slug === EnumsLenderSlug.Other && lenderDetails?.otherLenderName
                ? lenderDetails.otherLenderName
                : lenderDetails?.lender?.name
            }
          />

          <KeyValue keyText={'Required Loan Amount'} valueText={lenderDetails?.totalAmountFinanced.currency} />

          <LayoutGridItem breakPoints={{ xs: 6, md: 3 }}>
            <KeyValue
              keyText={'Regular Repayment (Ex AKF)'}
              valueText={`${lenderDetails?.regularRepayment?.currency} /${t(lenderDetails?.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySingularSuffix' })}`}
            />
          </LayoutGridItem>

          <KeyValue
            keyText={'Term'}
            valueText={
              lenderDetails?.paymentTerm
                ? `${lenderDetails?.paymentTerm} ${t(lenderDetails?.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' })}`
                : null
            }
          />

          {isSecured && <KeyValue keyText={'Balloon'} valueText={lenderDetails?.balloon?.amount.currency} />}
        </LayoutGrid>
      </Stack>
    </StyledCard>
  );
};
