import { Typography } from '@mui/material';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, TaxInvoice } from '@nodifi/ui';
import { useParams } from 'react-router';

const TaxInvoiceRequest = () => {
  const { application } = useParams();

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack label="Documents" to={'../'} />} title={'Tax Invoice Request'} />
        <Typography>Configure the tax invoice request then copy the content into an email to the dealer.</Typography>
      </PageHeader>
      <PageContent>
        <TaxInvoice application={application} />
      </PageContent>
    </PageContainer>
  );
};

export default TaxInvoiceRequest;
