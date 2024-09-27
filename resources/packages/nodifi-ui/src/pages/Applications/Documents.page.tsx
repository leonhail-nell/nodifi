import { PageContainer, PageContent, PageContentActions, Resources } from '@/components';
import { Button } from '@mui/material';
import { useNavigate } from 'react-router-dom';

export const Documents = () => {
  const navigate = useNavigate();

  return (
    <PageContainer>
      <PageContent spacing={2} paddingY={2}>
        <PageContentActions>
          <Button variant={'contained'} color={'primary'} onClick={() => navigate('../generate-documents')}>
            Generate Document
          </Button>
        </PageContentActions>
        <Resources boxFolderId={'219624292607'} />
      </PageContent>
    </PageContainer>
  );
};
