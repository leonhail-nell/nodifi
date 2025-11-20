import CheckCircleOutlineOutlined from '@mui/icons-material/CheckCircleOutlineOutlined';
import Edit from '@mui/icons-material/Edit';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { Box, Button, Stack, Typography } from '@mui/material';
import { marked } from 'marked';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LenderLogo } from '../common/LenderLogo.component';
import dealsData from './DealsOpportunitySummaryMockData.json';
import { SummaryContactsTable } from './SummaryContactsTable.component';

const StyledIcon = ({ icon }: { icon: JSX.Element }) => {
  return (
    <Box sx={(theme) => ({ backgroundColor: theme.palette.grey[50], padding: 1, borderRadius: 2, maxHeight: 40 })}>
      {icon}
    </Box>
  );
};

export const DealsOpportunitySummaryContent = () => {
  const { data } = dealsData;

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Opportunity Summary</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledIcon icon={<PlaceOutlined fontSize={'small'} />} />
          <KeyValue keyText={'Estimated Settlement Date'} valueText={data.estimatedSettlementDate} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledIcon icon={<CheckCircleOutlineOutlined />} />
          <KeyValue keyText={'First Approval Date'} valueText={data.firstApprovalDate} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledIcon icon={<MonetizationOnOutlined />} />
          <KeyValue keyText={'Total Commission'} valueText={data.totalCommission} />
        </Stack>
      </LayoutGrid>

      <Typography variant={'h4'}>Loan Details Summary</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 3, md: 2 }}>
        {data.loanDetailsSummary.lender && (
          <LenderLogo
            slug={data.loanDetailsSummary.lender}
            name={data.loanDetailsSummary.lender}
            maxWidth={200}
            maxHeight={25}
          />
        )}
        <KeyValue keyText={'Required Amount'} valueText={data.loanDetailsSummary.requiredAmount} />
        <KeyValue keyText={'Total Amount Financed'} valueText={data.loanDetailsSummary.totalAmountFinance} />
        <KeyValue keyText={'Regular Repayment (ex AKF)'} valueText={data.loanDetailsSummary.regularRepayment} />
        <KeyValue keyText={'Loan Term'} valueText={data.loanDetailsSummary.loanTerm} />
        <KeyValue keyText={'Balloon Value'} valueText={data.loanDetailsSummary.balloon} />
      </LayoutGrid>

      <Typography variant={'h4'}>Latest Note</Typography>
      <Stack direction={'row'} spacing={2}>
        <StyledIcon icon={<StickyNote2Outlined />} />

        <Stack sx={{ maxWidth: '70%' }}>
          <Typography variant={'body2'}>Note Heading</Typography>
          <Typography>
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin vehicula est risus, at ornare felis. Lorem
            ipsum dolor sit amet, consectetur adipiscing elit. Proin vehicula est risus, at ornare felis. Lorem ipsum
            dolor sit amet, consectetur adipiscing elit. Proin vehicula est risus, at ornare felis. Lorem ipsum dolor
            sit amet, consectetur adipiscing elit. Proin vehicula est risus, at ornare felis.
          </Typography>
        </Stack>
        <Stack sx={{ maxWidth: '30%' }}>
          <Typography>{data.owner.name}</Typography>
          <Typography variant={'small'}>{data.owner.date}</Typography>
        </Stack>
      </Stack>

      <SummaryContactsTable data={data.tableData} />

      <Stack direction={'row'} alignContent={'center'} justifyContent={'space-between'}>
        <Typography variant={'h4'}>Conditions</Typography>
        <Button variant={'text'} color={'primary'} startIcon={<Edit fontSize={'small'} />}>
          Edit
        </Button>
      </Stack>
      <Box
        dangerouslySetInnerHTML={{ __html: marked.parse(data.conditions ?? '') }}
        sx={{ whiteSpace: 'break-spaces' }}
      />

      <Typography variant={'h4'}>Key Dates</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <KeyValue keyText={'Created Date'} valueText={data.keyDates.createdAt} />
        <KeyValue keyText={'Closed Date'} valueText={data.keyDates.closeDate} />
        <KeyValue keyText={'Last Updated Date'} valueText={data.keyDates.updatedAt} />
      </LayoutGrid>
    </Stack>
  );
};
