import { usePaginated } from '@nodifi/ui';

export const useInteractions = (rowPerPage = 100, searchTerm?: string) => {
  const path = searchTerm ? `insights/interactions?filter=${encodeURIComponent(searchTerm)}` : 'insights/interactions';

  return usePaginated<App.Insights.Data.Responses.InteractionData>(
    path,
    ['insights', 'interactions', rowPerPage, searchTerm],
    1,
    rowPerPage
  );
};
