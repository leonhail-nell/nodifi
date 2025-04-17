import { Typography } from '@mui/material';
import { PageContainer, PageContent, PageHeader, PageTitle, TaxInvoice } from '@nodifi/ui';
import { ReactElement } from 'react';

interface TaxInvoiceRequestProps {
  application: string;
}

export const TaxInvoiceRequest = ({ application }: TaxInvoiceRequestProps): ReactElement => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title={'Tax Invoice Request'} />
        <Typography>Configure the tax invoice request then copy the content into an email to the dealer.</Typography>
      </PageHeader>
      <PageContent>
        <TaxInvoice application={application} />
      </PageContent>
    </PageContainer>
  );
};
