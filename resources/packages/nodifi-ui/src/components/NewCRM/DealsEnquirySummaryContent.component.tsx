import AddShoppingCartOutlined from '@mui/icons-material/AddShoppingCartOutlined';
import AttachMoneyOutlined from '@mui/icons-material/AttachMoneyOutlined';
import BeachAccessOutlined from '@mui/icons-material/BeachAccessOutlined';
import Edit from '@mui/icons-material/Edit';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { Box, Button, Stack, Typography } from '@mui/material';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import dealsData from './DealsEquirySummaryMockData.json';
import { SummaryContactsTable } from './SummaryContactsTable.component';

const StyledIcon = ({ icon }: { icon: JSX.Element }) => {
  return (
    <Box sx={(theme) => ({ backgroundColor: theme.palette.grey[50], padding: 1, borderRadius: 2, maxHeight: 40 })}>
      {icon}
    </Box>
  );
};

export const DealsEnquirySummaryContent = () => {
  const { data } = dealsData;

  return (
    <Stack spacing={2}>
      <Stack direction={'row'} alignContent={'center'} justifyContent={'space-between'}>
        <Typography variant={'h4'}>Enquiry Summary</Typography>
        <Button variant={'text'} color={'primary'} startIcon={<Edit fontSize={'small'} />}>
          Edit
        </Button>
      </Stack>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledIcon icon={<AddShoppingCartOutlined fontSize={'small'} />} />
          <KeyValue keyText={'Lead Purpose'} valueText={data.leadPurpose} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledIcon icon={<AttachMoneyOutlined />} />
          <KeyValue keyText={'Enquiry Amount'} valueText={data.EnquiryAmount} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledIcon icon={<BeachAccessOutlined />} />
          <KeyValue keyText={'Loan Type'} valueText={data.loanType} />
        </Stack>
      </LayoutGrid>

      <Stack spacing={1} direction={'row'}>
        <Stack sx={{ width: '50%' }} spacing={1}>
          <Typography variant={'body2'} color={'textSecondary'}>
            Other Lead Information
          </Typography>
          <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <KeyValue keyText={'Original Lead Source'} valueText={data.otherLeadsInformation.originalLeadSource} />
            <KeyValue keyText={'Best Time to Contact'} valueText={data.otherLeadsInformation.bestTimeToContact} />
            <KeyValue keyText={'Number of Attempts'} valueText={data.otherLeadsInformation.numberOfAttempts} />
          </LayoutGrid>
        </Stack>
        <Stack sx={{ width: '50%' }} spacing={1}>
          <Typography variant={'body2'} color={'textSecondary'}>
            Key Dates
          </Typography>
          <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <KeyValue keyText={'Created Date'} valueText={data.keyDates.createdAt} />
            <KeyValue keyText={'Closed Date'} valueText={data.keyDates.closeDate} />
            <KeyValue keyText={'Last Updated Date'} valueText={data.keyDates.updatedAt} />
          </LayoutGrid>
        </Stack>
      </Stack>

      <Typography variant={'h4'}>Latest Note</Typography>
      <Stack direction={'row'} spacing={2}>
        <StyledIcon icon={<StickyNote2Outlined />} />

        <Stack sx={{ maxWidth: '70%' }}>
          <Typography variant={'body2'}>Note Heading</Typography>
          <Typography>{data.note}</Typography>
        </Stack>
        <Stack sx={{ maxWidth: '30%' }}>
          <Typography>{data.owner.name}</Typography>
          <Typography variant={'small'}>{data.owner.date}</Typography>
        </Stack>
      </Stack>

      <SummaryContactsTable data={data.tableData} />
    </Stack>
  );
};
