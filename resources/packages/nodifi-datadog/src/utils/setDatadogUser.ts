import { datadogRum } from '@datadog/browser-rum';
import { t } from '@nodifi/i18n';

interface SetDatadogUserInterface {
  currentUser?: App.Data.UserData | null;
}

export const setDatadogUser = ({ currentUser }: SetDatadogUserInterface) => {
  if (currentUser && currentUser.id !== null && datadogRum.getUser().id === undefined) {
    datadogRum.setUser({
      id: currentUser.id,
      name: currentUser.username,
      email: currentUser.email,
      group: currentUser?.defaultGroup?.name,
      crm: currentUser?.defaultGroup?.crm ? t(currentUser.defaultGroup.crm, { ns: 'crm' }) : 'N/A',
    });
  } else if (!currentUser || (currentUser.id === null && datadogRum.getUser().id !== undefined)) {
    datadogRum.clearUser();
  }
};
