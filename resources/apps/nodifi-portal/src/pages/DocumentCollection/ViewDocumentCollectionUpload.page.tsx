import { paths } from '@/routes/paths';
import { Button, Stack } from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import {
  DocumentCollectionEntityIdentificationItems,
  DocumentCollectionEntityIncomeItems,
  DocumentCollectionIndividualIdentificationItems,
  DocumentCollectionIndividualIncomeItems,
  DocumentCollectionType,
  DocumentCollectionTypeOptions,
  DocumentCollectionUploadTable,
  KeyOfDocumentCollectionType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useDocumentCollectionClientExperienceDetails,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const ViewDocumentCollectionUpload = () => {
  const { hashId, documentType, subject } = useParams();

  const navigate = useNavigate();

  const { data: clientExperienceDetails, refetch: refetchDocumentCollectionClientExperienceDetails } =
    useDocumentCollectionClientExperienceDetails(hashId, {
      useErrorBoundary: true,
    });

  const selectedSubject = useMemo(
    () => clientExperienceDetails?.existingRequest.subjects.find((s) => s.id === subject),
    [clientExperienceDetails, subject]
  );

  const currentDocumentType = useMemo(() => {
    return DocumentCollectionTypeOptions.find((option) => option.value === documentType);
  }, [documentType]);

  const documentTypeHasRequests = useMemo((): Record<KeyOfDocumentCollectionType, boolean> => {
    if (!selectedSubject) {
      return {
        [DocumentCollectionType.identification]: false,
        [DocumentCollectionType.income]: false,
        [DocumentCollectionType.custom]: false,
      };
    }
    return {
      [DocumentCollectionType.identification]: selectedSubject.requestedDocuments.some((doc) =>
        [
          ...(selectedSubject.isForBusiness
            ? DocumentCollectionEntityIdentificationItems
            : DocumentCollectionIndividualIdentificationItems),
        ].find((option) => option === doc.type)
      ),
      [DocumentCollectionType.income]: selectedSubject.requestedDocuments.some((doc) =>
        [
          ...(selectedSubject.isForBusiness
            ? DocumentCollectionEntityIncomeItems
            : DocumentCollectionIndividualIncomeItems),
        ].find((option) => option === doc.type)
      ),
      [DocumentCollectionType.custom]: selectedSubject.requestedDocuments.some(
        (doc) => doc.type === DocumentCollectionEnumsDocumentType.Custom
      ),
    };
  }, [selectedSubject]);

  const nextDocumentType = useMemo(() => {
    const currentType = currentDocumentType?.value || DocumentCollectionType.identification;

    const nextTypeMap: Record<KeyOfDocumentCollectionType, KeyOfDocumentCollectionType | undefined> = {
      [DocumentCollectionType.identification]: documentTypeHasRequests.income
        ? DocumentCollectionType.income
        : documentTypeHasRequests.custom
          ? DocumentCollectionType.custom
          : undefined,
      [DocumentCollectionType.income]: documentTypeHasRequests.custom ? DocumentCollectionType.custom : undefined,
      [DocumentCollectionType.custom]: undefined,
    };

    return DocumentCollectionTypeOptions.find((option) => option.value === nextTypeMap[currentType]);
  }, [currentDocumentType, documentTypeHasRequests]);

  if (!hashId || !documentType || !subject || !selectedSubject || !currentDocumentType) {
    return;
  }

  return (
    <PageContainer size={subject ? 'md' : 'sm'} sx={{ px: 3 }}>
      <PageHeader mt={{ xs: 0, md: 3 }}>
        <NavigationBack
          sx={{
            display: { xs: 'none', md: 'flex' },
          }}
          buttonProps={{
            onClick: () => {
              refetchDocumentCollectionClientExperienceDetails();
              navigate(paths.documentCollection.request.href(hashId));
            },
          }}
        />
        <PageTitle title={selectedSubject.name} subtitle={currentDocumentType.label} />
      </PageHeader>
      <PageContent>
        <Stack spacing={2}>
          <DocumentCollectionUploadTable
            hashId={hashId}
            subject={selectedSubject}
            documentType={currentDocumentType.value}
          />
          {!!nextDocumentType && (
            <Stack alignItems={'center'} display={{ xs: 'none', md: 'flex' }}>
              <Button
                color="info"
                variant={'light'}
                onClick={() =>
                  navigate(paths.documentCollection.request.subjects.href(hashId, subject, nextDocumentType.value))
                }
                sx={{ maxWidth: 560, width: '100%' }}
              >
                {`Next - ${nextDocumentType.label}`}
              </Button>
            </Stack>
          )}
        </Stack>
      </PageContent>

      {!!nextDocumentType && (
        <PageActions
          sx={{ top: 'auto', bottom: 0, zIndex: 999, boxShadow: '0px 5px 0px 5px white', display: { md: 'none' } }}
          primaryAction={{
            text: `Next - ${nextDocumentType.label}`,
            onClick: () =>
              navigate(paths.documentCollection.request.subjects.href(hashId, subject, nextDocumentType.value)),
            buttonProps: {
              variant: 'text',
              fullWidth: true,
            },
          }}
        />
      )}
    </PageContainer>
  );
};

export default ViewDocumentCollectionUpload;
