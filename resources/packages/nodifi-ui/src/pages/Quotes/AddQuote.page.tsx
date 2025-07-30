import { AddQuoteSelector, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '../../components';

export const AddQuote = () => {
  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to="../" />

        <PageTitle title="Add Quote"></PageTitle>
      </PageHeader>
      <PageContent>
        <AddQuoteSelector />
      </PageContent>
    </PageContainer>
  );
};
export default AddQuote;
