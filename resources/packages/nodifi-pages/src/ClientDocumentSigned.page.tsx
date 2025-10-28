import { Stack, Typography } from '@mui/material';
import { PageContainer, PageContent } from '@nodifi/ui';

const ClientDocumentSigned = () => {
  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageContent>
        <Stack height={'100%'} spacing={2} justifyContent={'center'} alignItems={'center'}>
          <Typography variant={'h3'}>Thank You!</Typography>
          <Typography>This document has already been signed. You may now close this window.</Typography>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default ClientDocumentSigned;
