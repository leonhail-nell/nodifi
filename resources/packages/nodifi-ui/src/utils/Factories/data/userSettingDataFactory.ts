import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.UserSettingData> {
  protected override definition() {
    return {
      bid: faker.datatype.boolean(),
      b2b: faker.datatype.boolean(),
      assister: faker.datatype.boolean(),
      lockedRate: Number(faker.commerce.price({ min: 0, max: 2 })),
      lockedDiscount: Number(faker.commerce.price({ min: 0, max: 2 })),
      canSubmitAppOwn: faker.datatype.boolean(),
      canSubmitAppOthers: faker.datatype.boolean(),
      canSelectAppOwnerOwn: faker.datatype.boolean(),
      canSelectAppOwnerOthers: faker.datatype.boolean(),
      attachToUsersOnApplicationsCreated: faker.datatype.boolean(),
      attachToUsersOnApplicationsUpdated: faker.datatype.boolean(),
      canSelectApplication: faker.datatype.boolean(),
      canSelectQuote: faker.datatype.boolean(),
      canSelectTnf: faker.datatype.boolean(),
      canSelectScenario: faker.datatype.boolean(),
      canSelectAppConsumerAsset: faker.datatype.boolean(),
      canSelectAppConsumerPersonal: faker.datatype.boolean(),
      canSelectAppCommercialAsset: faker.datatype.boolean(),
      canSelectAppCommercialFunding: faker.datatype.boolean(),
      canSelectAppInspector: faker.datatype.boolean(),
      canSelectIntegrations: faker.datatype.boolean(),
      canSelectCreditPapers: faker.datatype.boolean(),
      assetBroker: faker.datatype.boolean(),
      internal: faker.datatype.boolean(),
      canViewGroups: faker.datatype.boolean(),
      canExecuteReferralHubAgreement: faker.datatype.boolean(),
    };
  }

  public toolsAccess() {
    return this.afterCreate((obj) => {
      return {
        ...obj,
        canSelectQuote: true,
      };
    });
  }
}

export const UserSettingDataFactory = new Factory();
