import { EditBidDocumentContent, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useLocation } from 'react-router';

const EditBidDocument = () => {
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
          title={'BID Document'}
        />
      </PageHeader>

      <PageContent>
        <EditBidDocumentContent />
      </PageContent>
    </PageContainer>
  );
};

export default EditBidDocument;
