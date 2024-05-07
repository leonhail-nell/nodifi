import { usePaginated } from '@/hooks/common/usePaginated';
import { TypeOfEnumsApplicationsApplicationList } from '@/types/enums';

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
    ['useApplications', applicationList, page, rows],
    page,
    rows
  );
};
