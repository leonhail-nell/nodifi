import { Stack, Typography } from '@mui/material';
import { useParams } from 'react-router-dom';
import { useGetOrganisationDocuments } from '../../hooks';
import { ContentExplorer } from '../ContentExplorer.component';

export const OrganisationDocuments = () => {
  const { organisation } = useParams();
  const { data, isSuccess } = useGetOrganisationDocuments(organisation, { throwOnError: true });

  return (
    <Stack>
      {isSuccess && data.folderId ? (
        <Stack>
          <ContentExplorer boxFolderId={data.folderId} boxToken={data.token} showLogo={true} canUpload={true} />
        </Stack>
      ) : (
        <Stack spacing={1}>
          <Typography variant={'body2'}>
            Your document file folders are still being set up. Please refresh the page in a few minutes.
          </Typography>
          <Typography>If this message persists, please contact support.</Typography>
        </Stack>
      )}
    </Stack>
  );
};
