import { datadogRum } from '@datadog/browser-rum';

interface SetDatadogUserInterface {
  currentUser?: App.Data.UserData | null;
}

export const setDatadogUser = ({ currentUser }: SetDatadogUserInterface) => {
  if (currentUser && currentUser.id !== null && datadogRum.getUser().id === undefined) {
    datadogRum.setUser({
      id: currentUser.id,
      name: currentUser.username,
      email: currentUser.email,
    });
  } else if (!currentUser || (currentUser.id === null && datadogRum.getUser().id !== undefined)) {
    datadogRum.clearUser();
  }
};
