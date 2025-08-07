import { paths } from '@/routes/paths';
import { Stack, Typography } from '@mui/material';
import {
  DocumentCollectionSubjectsList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitleMeta,
  useDocumentCollectionClientExperienceDetails,
} from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const ViewDocumentCollectionRequest = () => {
  const { hashId } = useParams();
  const navigate = useNavigate();

  const { data: clientExperienceDetails, isSuccess } = useDocumentCollectionClientExperienceDetails(hashId, {
    useErrorBoundary: true,
  });

  if (!isSuccess || !hashId) {
    return;
  }

  return (
    <PageContainer size={'sm'} sx={{ px: 3 }}>
      <PageHeader mt={{ xs: 0, md: 3 }}>
        <Typography variant="h2">Document Upload</Typography>
        <PageTitleMeta showAppName={false}>
          <title>{`Document Collection | ${clientExperienceDetails.groupName}`}</title>
        </PageTitleMeta>
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <DocumentCollectionSubjectsList
            subjects={clientExperienceDetails.existingRequest.subjects}
            onClick={(type, subject) => navigate(paths.documentCollection.request.subjects.href(hashId, subject, type))}
          />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default ViewDocumentCollectionRequest;
