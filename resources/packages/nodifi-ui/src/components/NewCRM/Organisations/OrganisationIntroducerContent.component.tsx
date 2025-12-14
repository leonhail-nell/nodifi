import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import { IconButton, Stack, Typography } from '@mui/material';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { NewCrmInsights } from '../NewCrmInsights.component';
import { IntroducerApplicationsTable } from './IntroducerApplicationsTable.component';
import { IntroducerContactsTable } from './IntroducerContactsTable.component';
import { IntroducerLoansTable } from './IntroducerLoansTable.component';

export const OrganisationIntroducerContent = () => {
  const data = {
    agreementType: 'Private - Test',
    introducerCategory: 'Other - Retail Sales',
    referralPortal: 'Active',
    accountsPayable: {
      accountName: 'Test Account',
      bsb: '123-456',
      accountNumber: '12345678',
      primaryAccountsEmail: 'accounts@winebrothers.au',
      secondaryAccountsEmail: 'secondary@winebrothers.au',
    },
  };

  return (
    <Stack spacing={3}>
      <NewCrmInsights />

      <Typography variant={'h4'}>Business Details</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <LocationOnOutlined />
          </IconButton>
          <KeyValue keyText={'Agreement Type'} valueText={data.agreementType} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <LocalPhoneOutlined />
          </IconButton>
          <KeyValue keyText={'Introducer Category'} valueText={data.introducerCategory} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <LocalPhoneOutlined />
          </IconButton>
          <KeyValue keyText={'Referral Portal'} valueText={data.referralPortal} />
        </Stack>
      </LayoutGrid>

      <Stack>
        <Typography variant={'body2'} color={'textSecondary'}>
          Accounts Payable
        </Typography>
        <LayoutGrid container breakPoints={{ xs: 12, sm: 3, md: 2 }}>
          <KeyValue keyText={'Account Name'} valueText={data.accountsPayable.accountName} />
          <KeyValue keyText={'BSB'} valueText={data.accountsPayable.bsb} />
          <KeyValue keyText={'Account Number'} valueText={data.accountsPayable.accountNumber} />
          <KeyValue keyText={'Primary Accounts Email'} valueText={data.accountsPayable.primaryAccountsEmail} />
          <KeyValue keyText={'Secondary Accounts Email'} valueText={data.accountsPayable.secondaryAccountsEmail} />
        </LayoutGrid>
      </Stack>

      <IntroducerContactsTable />
      <IntroducerApplicationsTable />
      <IntroducerLoansTable />
    </Stack>
  );
};
