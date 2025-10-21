import {
  NavigationBack,
  NewApplicationQuoteSelector,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@nodifi/ui';

const NewApplicationQuote = () => {
  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to="../" />

        <PageTitle title="Add Quote"></PageTitle>
      </PageHeader>

      <PageContent>
        <NewApplicationQuoteSelector />
      </PageContent>
    </PageContainer>
  );
};

export default NewApplicationQuote;
