import { quotes as paths } from '@nodifi/paths/shared/quotes.paths';
import { CreateQuoteContent, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const CreateQuote = () => {
  return (
    <PageContainer size="sm" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label="Quotes" to={paths.quotes.href()} />}
          title="New Lender Comparison Wizard"
        />
      </PageHeader>

      <PageContent>
        <CreateQuoteContent />
      </PageContent>
    </PageContainer>
  );
};

export default CreateQuote;
