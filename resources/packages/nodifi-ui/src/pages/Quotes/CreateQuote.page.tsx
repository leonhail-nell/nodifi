import {
  CreateQuoteContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';

export const CreateQuote = () => {
  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Quotes" to={'../'} />
        <PageTitle title="New Lender Comparison Wizard" />
      </PageHeader>

      <PageContent>
        <CreateQuoteContent />
      </PageContent>
    </PageContainer>
  );
};
export default CreateQuote;
