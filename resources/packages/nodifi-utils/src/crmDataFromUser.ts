import { EnumsCrm } from '@nodifi/types';

export const crmDataFromUser = (userData?: App.Data.UserData) => {
  return {
    isMyCRM: userData?.defaultGroup?.crm === EnumsCrm.MyCRM,
    isNodifiCRM: userData?.defaultGroup?.crm === EnumsCrm.NodifiCRM,
    isCRM: userData?.defaultGroup?.crm === EnumsCrm.MyCRM || userData?.defaultGroup?.crm === EnumsCrm.NodifiCRM,
    isNewCRM: userData?.defaultGroup?.crm === EnumsCrm.NewCRM,
  };
};
