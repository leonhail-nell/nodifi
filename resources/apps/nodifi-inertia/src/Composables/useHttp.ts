import type { Axios } from 'axios';
import { route } from 'momentum-trail';
import { getCurrentInstance } from 'vue';

interface PrivacyDisclosurePayload {
  first_name?: string;
  last_name?: string;
  email?: string;
  phone?: string;
}

type PrintApplicationData = {
  'application-id': string;
  file: string;
};

interface PrintApplicationPayload {
  data: PrintApplicationData;
}

export function useHttp(): {
  http: Axios;
  getAccessibleUsers: (filter?: string, groupId?: string) => Promise<App.Data.UserListData[]>;
  getAccessibleGroups: (user?: string, filter?: string) => Promise<App.Data.Groups.GroupListData[]>;
  getApplicationStatuses: () => Promise<App.Data.Applications.ApplicationStatusData>;
  getLenders: () => Promise<App.Data.LenderData[]>;
  getLenderFlow: (guid: string) => Promise<{ message?: string; flow?: string }>;
  getApplicationPrivacy: (guid: string) => Promise<{ message: string }>;
  sendPrivacyDisclosure: (
    application: string,
    person: string,
    payload: PrivacyDisclosurePayload
  ) => Promise<{ status: number }>;
  printApplication: (payload: PrintApplicationPayload) => Promise<{ status: number; data: { 'file-url': string } }>;
} {
  const vm = getCurrentInstance();
  const http = vm?.appContext.config.globalProperties.$http;

  if (http === undefined) {
    throw new Error('Failed to initialise http client!');
  }

  const getAccessibleUsers = async (filter = '', groupId?: string) => {
    return (
      await http.get(route('api.v2.accessible-users'), {
        params: {
          filter,
          groupId,
        },
      })
    ).data;
  };

  const getAccessibleGroups = async (user?: string, filter?: string) => {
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

  const getApplicationPrivacy = async (guid: string) => {
    return (await http.post(route('api.v2.applications.valid-credit-license', guid))).data;
  };

  const sendPrivacyDisclosure = async (application: string, person: string, payload: PrivacyDisclosurePayload) => {
    return await http.post(route('api.v2.people.privacy-disclosures.store', { application, person }), payload);
  };

  const printApplication = async (payload: PrintApplicationPayload) => {
    return await http.post(route('api.v2.run-service', { serviceName: 'make-file' }), payload);
  };

  const getLenderFlow = async (guid: string) => {
    return (await http.post(route('api.v2.run-service', { serviceName: 'lender-flow' }), { application: guid })).data;
  };

  return {
    http,
    getAccessibleUsers,
    getAccessibleGroups,
    getApplicationStatuses,
    getApplicationPrivacy,
    sendPrivacyDisclosure,
    getLenders,
    getLenderFlow,
    printApplication,
  };
}
