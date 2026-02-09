import { Button, Stack, Typography } from '@mui/material';
import { applications } from '@nodifi/paths/shared/applications.paths';
import {
  ContentExplorer,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationType,
  useGetApplicationFiles,
} from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router';

const Documents = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { data, isLoading, isSuccess } = useGetApplicationFiles(application);
  const { isCommercial } = useApplicationType();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title={'Documents'}
          endAdornment={
            !isCommercial && (
              <Button
                variant={'contained'}
                color={'primary'}
                onClick={() =>
                  navigate(applications.applications.application.documents.generate.href(application || ''))
                }
              >
                Generate Document
              </Button>
            )
          }
        />
      </PageHeader>
      <PageContent isLoading={isLoading}>
        {isSuccess && data.boxReady ? (
          <Stack>
            <ContentExplorer boxFolderId={data.boxFolder} boxToken={data.boxToken} showLogo={true} canUpload={true} />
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
