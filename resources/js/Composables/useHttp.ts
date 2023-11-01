import type { Axios } from 'axios';
import { route } from 'momentum-trail';
import { getCurrentInstance } from 'vue';

export function useHttp(): {
  http: Axios;
  getAccessibleUsers: (filter?: string, groupId?: number) => Promise<App.Data.UserListData[]>;
  getAccessibleGroups: (user?: number, filter?: string) => Promise<App.Data.Groups.GroupListData[]>;
  getApplicationStatuses: () => Promise<App.Data.Applications.ApplicationStatusData>;
  getLenders: () => Promise<App.Data.LenderData[]>;
} {
  const vm = getCurrentInstance();
  const http = vm?.appContext.config.globalProperties.$http;

  if (http === undefined) {
    throw new Error('Failed to initialise http client!');
  }

  const getAccessibleUsers = async (filter = '', groupId?: number) => {
    return (
      await http.get(route('api.v2.accessible-users'), {
        params: {
          filter,
          groupId,
        },
      })
    ).data;
  };

  const getAccessibleGroups = async (user?: number, filter?: string) => {
    return (
      await http.get(route('api.v2.accessible-groups'), {
        params: {
          user,
          filter,
        },
      })
    ).data;
  };

  const getApplicationStatuses = async () => {
    return (await http.get(route('api.v2.application-status-map'))).data;
  };

  const getLenders = async () => {
    return (await http.get(route('api.v2.application-lenders'))).data;
  };

  return {
    http,
    getAccessibleUsers,
    getAccessibleGroups,
    getApplicationStatuses,
    getLenders,
  };
}
