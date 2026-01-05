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
        <PageTitle startAdornment={<NavigationBack to="../" />} title="Add Quote" />
      </PageHeader>

      <PageContent>
        <NewApplicationQuoteSelector />
      </PageContent>
    </PageContainer>
  );
};

export default NewApplicationQuote;
