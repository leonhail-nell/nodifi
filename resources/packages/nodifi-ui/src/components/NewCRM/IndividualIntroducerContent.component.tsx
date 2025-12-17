import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import EditOutlined from '@mui/icons-material/EditOutlined';
import EmailOutlined from '@mui/icons-material/EmailOutlined';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import { Chip, IconButton, Stack, Typography } from '@mui/material';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { IndividualIntroducerApplicationsTable } from './IndividualIntroducerApplicationsTable.component';
import { IndividualIntroducerLoansTable } from './IndividualIntroducerLoansTable.component';
import { NewCrmInsights } from './NewCrmInsights.component';

export const IndividualIntroducerContent = () => {
  const data = {
    organisation: 'Test Organisation Pty Ltd',
    phone: '0400 123 456',
    email: 'judy@ultimo.accounting',
    roles: ['Client', 'Supplier', 'Introducer'],
  };

  return (
    <Stack spacing={3}>
      <NewCrmInsights />
      <Stack spacing={1}>
        <Typography variant={'h4'}>Introducer Details</Typography>
        <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            <IconButton color={'grey'}>
              <BusinessOutlined />
            </IconButton>
            <KeyValue keyText={'Organisation'} valueText={data.organisation} />
          </Stack>
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            <IconButton color={'grey'}>
              <LocalPhoneOutlined />
            </IconButton>
            <KeyValue keyText={'Phone'} valueText={data.phone} />
          </Stack>
          <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
            <Stack direction={'row'} spacing={1} alignItems={'center'}>
              <IconButton color={'grey'}>
                <EmailOutlined />
              </IconButton>
              <KeyValue keyText={'Email'} valueText={data.email} />
            </Stack>
            <EditOutlined fontSize={'small'} color={'info'} />
          </Stack>
        </LayoutGrid>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          {data.roles.map((role) => (
            <Chip label={role} variant="info" size="small" key={role} sx={{ borderRadius: 2 }} />
          ))}
        </Stack>
      </Stack>
      <IndividualIntroducerApplicationsTable />
      <IndividualIntroducerLoansTable />
    </Stack>
  );
};
