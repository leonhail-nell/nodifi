import BusinessOutlinedIcon from '@mui/icons-material/BusinessOutlined';
import EditOutlinedIcon from '@mui/icons-material/EditOutlined';
import EmailOutlinedIcon from '@mui/icons-material/EmailOutlined';
import LocalPhoneOutlinedIcon from '@mui/icons-material/LocalPhoneOutlined';
import { Alert, Box, Chip, IconButton, Stack, Typography, styled } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import {
  ApplicationsTable,
  AssetFinanceExchangeLogo,
  IconTile,
  KeyValue,
  LayoutGrid,
  LayoutGridItem,
  LoansTable,
  NewCrmHeading,
  NewCrmTabs,
  PageAlert,
  PageContainer,
  PageContent,
  PageHeader,
  useValidatedParams,
} from '@nodifi/ui';
import { useNavigate } from 'react-router';

const StyledChip = styled(Chip)(() => ({
  borderRadius: 4,
}));

const Introducer = () => {
  const { individual } = useValidatedParams('individual');
  const navigate = useNavigate();

  const applications: App.Crm.Individuals.Data.Responses.ApplicationRowData[] = [
    {
      id: '123',
      description: '$10,000 Business Funding',
      assignedTo: 'Judy Thompson',
      status: 'Submitted',
      lender: 'plenti',
      lastUpdated: '01/01/2024',
      productType: 'chattel-mortgage-ssa',
    },
  ];

  const loans: App.Crm.Individuals.Data.Responses.LoanRowData[] = [
    {
      id: '123',
      description: '$10,000 Business Funding',
      assignedTo: 'Judy Thompson',
      productType: 'chattel-mortgage-ssa',
      lender: 'plenti',
      startDate: '01/01/2020',
      maturityDate: '01/01/2024',
    },
  ];

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <Stack spacing={1}>
          <PageAlert severity="error" label={'Introducer is no longer active'} />
        </Stack>
        <Alert icon={false}>
          <Stack direction={'row'} alignItems={'center'}>
            <Box component={'img'} width={98} src={AssetFinanceExchangeLogo} loading={'lazy'} />
          </Stack>
        </Alert>
        <Stack spacing={1}>
          <Typography variant={'h4'}>Insights</Typography>
          <Box borderRadius={1} border={(theme) => `1px solid ${theme.palette.grey[300]}`} py={2}>
            <LayoutGrid container spacing={2}>
              <LayoutGridItem breakPoints={{ sm: 6, md: 4 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Number of Referrals
                </Typography>
                <Typography variant="h3">{'55'} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 4 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Total Lending
                </Typography>
                <Typography variant="h3">{'55'} </Typography>
              </LayoutGridItem>
              <LayoutGridItem breakPoints={{ sm: 6, md: 4 }} textAlign={'center'}>
                <Typography variant="body2" color="text.secondary">
                  Total Commission
                </Typography>
                <Typography variant="h3">{'55'} </Typography>
              </LayoutGridItem>
            </LayoutGrid>
          </Box>
        </Stack>

        <Stack spacing={2}>
          <Typography variant={'h4'}>Introducer Details</Typography>
          <LayoutGrid breakPoints={{ xs: 12, sm: 4 }}>
            <Stack spacing={1} direction={'row'} alignItems={'center'}>
              <IconTile
                icon={BusinessOutlinedIcon}
                bgColour={'grey.200'}
                iconColour={'primary'}
                width={'32px'}
                height={'32px'}
                iconSize="small"
              />
              <KeyValue keyText={'Organisation'} valueText={'Ultimo Accounting'} />
            </Stack>
            <Stack spacing={1} direction={'row'} alignItems={'center'}>
              <IconTile
                icon={LocalPhoneOutlinedIcon}
                bgColour={'grey.200'}
                iconColour={'primary'}
                width={'32px'}
                height={'32px'}
                iconSize="small"
              />
              <KeyValue keyText={'Phone'} valueText={'0400 123 456'} />
            </Stack>
            <Stack spacing={1} direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Stack spacing={1} direction={'row'} alignItems={'center'}>
                <IconTile
                  icon={EmailOutlinedIcon}
                  bgColour={'grey.200'}
                  iconColour={'primary'}
                  width={'32px'}
                  height={'32px'}
                  iconSize="small"
                />
                <KeyValue keyText={'Email'} valueText={'judy@ultimo.accounting'} />
              </Stack>
              <IconButton onClick={() => navigate(paths.individuals.individual.introducer.edit.href(individual))}>
                <EditOutlinedIcon color="primary" />
              </IconButton>
            </Stack>
          </LayoutGrid>
          <Stack direction={'row'} spacing={1}>
            <StyledChip label={'Introducer'} variant="info" size="small" />
            <StyledChip label={'Support'} variant="info" size="small" />
            <StyledChip label={'Principal Agreement Holder'} variant="info" size="small" />
            <StyledChip label={'Portal Access: Enabled'} variant="success" size="small" />
          </Stack>
        </Stack>
        {applications.length > 0 && <ApplicationsTable applications={applications} />}
        {loans.length > 0 && <LoansTable loans={loans} />}
      </PageContent>
    </PageContainer>
  );
};

export default Introducer;
