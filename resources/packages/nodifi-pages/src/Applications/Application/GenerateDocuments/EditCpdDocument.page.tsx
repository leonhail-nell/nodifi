import { EditCpdDocumentContent, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useLocation } from 'react-router-dom';

const EditCpdDocument = () => {
  const location = useLocation();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={location.state?.backNavigation.label ?? 'Application Summary'}
          to={location.state?.backNavigation.path ?? '../loan-details'}
        />
        <PageTitle title={'CPD Document'} />
      </PageHeader>

      <PageContent spacing={3}>
        <EditCpdDocumentContent />
      </PageContent>
    </PageContainer>
  );
};

export default EditCpdDocument;
