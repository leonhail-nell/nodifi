import { EditCpdDocumentContent, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useLocation } from 'react-router';

const EditCpdDocument = () => {
  const location = useLocation();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label={location.state?.backNavigation.label ?? 'Application Summary'}
              to={location.state?.backNavigation.path ?? '../loan-details'}
            />
          }
          title={'CPD Document'}
        />
      </PageHeader>

      <PageContent spacing={3}>
        <EditCpdDocumentContent />
      </PageContent>
    </PageContainer>
  );
};

export default EditCpdDocument;
