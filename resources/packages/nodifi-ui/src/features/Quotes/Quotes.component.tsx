import { EditQuoteTemplatePage, QuoteResultsPage, QuoteWizardPage } from '@/pages';
import { CreateQuote } from '@/pages/Quotes/CreateQuote.page';
import { QuotesIndex } from '@/pages/Quotes/QuotesIndex.page';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Quotes = (): ReactElement => {
  return (
    <Routes>
      <Route path="/quotes" element={<QuotesIndex />} />
      <Route path="/quotes/create" element={<CreateQuote />} />
      <Route path="/quotes/wizard" element={<QuoteWizardPage />} />
      <Route path="/quotes/create/template" element={<EditQuoteTemplatePage />} />
      <Route path="/quotes/:id/edit" element={<EditQuoteTemplatePage />} />
      <Route path="/quotes/:id" element={<QuoteResultsPage />} />
    </Routes>
  );
};
