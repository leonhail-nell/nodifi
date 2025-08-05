import { paths } from '@/routes/paths';
import { Stack } from '@mui/material';
import {
  DocumentCollectionSubjectsList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useDocumentCollectionClientExperienceDetails,
} from '@nodifi/ui';
import { Outlet, useNavigate, useParams } from 'react-router-dom';

const ViewDocumentCollectionRequest = () => {
  const { hashId, subject } = useParams();
  const navigate = useNavigate();

  const { data: clientExperienceDetails, isSuccess } = useDocumentCollectionClientExperienceDetails(hashId, {
    useErrorBoundary: true,
  });

  if (!isSuccess || !hashId) {
    return;
  }

  return subject ? (
    <Outlet />
  ) : (
    <PageContainer size={subject ? 'md' : 'sm'} sx={{ px: 3 }}>
      <PageHeader mt={{ xs: 0, md: 3 }}>
        <PageTitle title={'Document Upload'} />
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
