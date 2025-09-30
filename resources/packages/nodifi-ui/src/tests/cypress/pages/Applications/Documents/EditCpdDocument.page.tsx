import {
  EditCpdDocumentContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../../../components';

export const EditCpdDocument = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Application Summary" to={'../loan-details'} />

        <PageTitle title={'CPD Document'} />
      </PageHeader>

      <PageContent spacing={3}>
        <EditCpdDocumentContent />
      </PageContent>
    </PageContainer>
  );
};
export default EditCpdDocument;
