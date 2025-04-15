import { TypeOfEnumsApplicationsApplicationList } from '@nodifi/types';
import { usePaginated } from './usePaginated';

export const useApplications = (
  page: number = 1,
  rows: number = 10,
  applicationList?: TypeOfEnumsApplicationsApplicationList
) => {
  let path = 'applications';

  if (applicationList) {
    path += `?type=${applicationList}`;
  }

  return usePaginated<App.Data.Applications.ApplicationListData>(
    path,
    ['applications', applicationList, page, rows],
    page,
    rows
  );
};
