import { Button, Stack, Typography } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';
import { ContentExplorer, PageContainer, PageContent, PageContentActions } from '../../../../../components';
import { useApplicationType, useGetApplicationFiles } from '../../../../../hooks';

export const Documents = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { data, isLoading, isSuccess } = useGetApplicationFiles(application);
  const { isCommercial } = useApplicationType();

  return (
    <PageContainer>
      <PageContent spacing={2} paddingY={2} isLoading={isLoading}>
        {!isCommercial && (
          <PageContentActions>
            <Button variant={'contained'} color={'primary'} onClick={() => navigate('../generate-documents')}>
              Generate Document
            </Button>
          </PageContentActions>
        )}

        {isSuccess && data.boxReady ? (
          <Stack>
            <ContentExplorer boxFolderId={data.boxFolder} boxToken={data.boxToken} application={application} />
          </Stack>
        ) : (
          <Stack spacing={1}>
            <Typography variant={'body2'}>
              Your application file folders are still being set up. Please refresh the page in a few minutes.
            </Typography>
            <Typography>If this message persists, please contact support.</Typography>
          </Stack>
        )}
      </PageContent>
    </PageContainer>
  );
};
export default Documents;
