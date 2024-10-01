import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, TaxInvoice } from '@/components';
import { Typography } from '@mui/material';
import { useParams } from 'react-router-dom';

export const TaxInvoiceRequestIndex = () => {
  const { application } = useParams();

  return (
    <PageContainer size={'md'}>
      <PageHeader>
        <NavigationBack label="Documents" to={'../'} />
        <PageTitle title={'Tax Invoice Request'} />
        <Typography>Configure the tax invoice request then copy the content into an email to the dealer.</Typography>
      </PageHeader>
      <PageContent>
        <TaxInvoice applicationGuid={application} />
      </PageContent>
    </PageContainer>
  );
};
