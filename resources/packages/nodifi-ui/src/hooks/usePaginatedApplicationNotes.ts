import { usePaginated } from './usePaginated';

export const usePaginatedApplicationNotes = (
  page: number = 1,
  rows: number = 15,
  application?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return usePaginated<App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData>(
    `partner-portal/referrals/${application}/notes`,
    ['partner-portal', 'referrals', application, 'notes', page, rows],
    page,
    rows,
    options
  );
};
