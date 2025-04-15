import { usePaginated } from '../../usePaginated';

export const useCreditPapers = (
  page: number = 1,
  rows: number = 15,
  application?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return usePaginated<App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperListData>(
    `applications/${application}/forms/credit-papers`,
    ['applications', application, 'forms', 'credit-papers', page, rows],
    page,
    rows,
    options
  );
};
