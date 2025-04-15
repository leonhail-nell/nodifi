import { useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { useCookie } from './useCookie';
import { useCurrentUser } from './useCurrentUser';

const DataDogCookie = '_dd_s';

export const useBugReport = () => {
  const { data } = useCurrentUser();
  const sessionId = useCookie(DataDogCookie)('id');
  const { application } = useParams();

  const bugReportUrl = useMemo(() => {
    const params = new URLSearchParams({
      'Contact Name': data?.user.name ?? '',
      'Contact Email': data?.user.email ?? '',
      'Contact Mobile': data?.user.phone ?? '',
      Group: data?.user.defaultGroup?.id ?? '',
      'Application Id': application ?? '',
      'Session Id': sessionId ?? '',
    });

    return `https://forms.clickup.com/36826178/f/133v22-377676/4PVO4LHKMFMJ7921IX?${params.toString()}`;
  }, [application, data?.user, sessionId]);

  return { bugReportUrl };
};
