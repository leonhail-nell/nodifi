import { paths } from '@/routes/paths';
import { AddQuoteSelector, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const AddQuote = () => {
  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={paths.quotes.href()} />

        <PageTitle title="Add Quote"></PageTitle>
      </PageHeader>
      <PageContent>
        <AddQuoteSelector />
      </PageContent>
    </PageContainer>
  );
};

export default AddQuote;
