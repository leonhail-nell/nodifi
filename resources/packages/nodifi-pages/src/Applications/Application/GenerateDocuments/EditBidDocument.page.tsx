import { EditBidDocumentContent, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useLocation } from 'react-router-dom';

const EditBidDocument = () => {
  const location = useLocation();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={location.state?.backNavigation.label ?? 'Application Summary'}
          to={location.state?.backNavigation.path ?? '../loan-details'}
        />
        <PageTitle title={'BID Document'} />
      </PageHeader>

      <PageContent>
        <EditBidDocumentContent />
      </PageContent>
    </PageContainer>
  );
};

export default EditBidDocument;
