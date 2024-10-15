import { PageContainer, PageContent, PageHeader, PageTitle, TaxInvoice } from '@/components';
import { Typography } from '@mui/material';
import { ReactElement } from 'react';
import { TaxInvoiceRequestProps } from './TaxInvoiceRequest.types';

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
