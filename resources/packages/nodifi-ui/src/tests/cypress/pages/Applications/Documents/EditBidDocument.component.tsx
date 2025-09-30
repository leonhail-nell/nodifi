import {
  EditBidDocumentContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../../../components';

export const EditBidDocument = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Application Summary" to={'../loan-details'} />

        <PageTitle title={'BID Document'} />
      </PageHeader>

      <PageContent>
        <EditBidDocumentContent />
      </PageContent>
    </PageContainer>
  );
};
export default EditBidDocument;
